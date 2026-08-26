<?php

declare(strict_types=1);

namespace Modules\Invoices\Infrastructure\Repository;

use Modules\Invoices\Domain\Entity\Invoice;
use Modules\Invoices\Domain\Dto\InvoiceState;
use Modules\Invoices\Domain\Dto\InvoiceProductLineState;
use Modules\Invoices\Domain\Repository\InvoiceRepositoryInterface;
use Modules\Invoices\Domain\ValueObject\InvoiceId;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Events\Dispatcher;
use Ramsey\Uuid\Uuid;

final readonly class DbInvoiceRepository implements InvoiceRepositoryInterface
{
    public function __construct(
        private Dispatcher $eventDispatcher
    ) {}

    public function save(Invoice $invoice): void
    {
        $state = $invoice->toState();
        $events = $invoice->releaseEvents();

        DB::transaction(function () use ($state, $events) {
            $now = now()->toDateTimeString();
            DB::table('invoices')->upsert(
                [
                    'id' => $state->id,
                    'status' => $state->status,
                    'customer_name' => $state->customerName,
                    'customer_email' => $state->customerEmail,
                    'updated_at' => $now,
                    'created_at' => $now,
                ],
                ['id'],
                ['status', 'customer_name', 'customer_email', 'updated_at']
            );

            DB::table('invoice_product_lines')->where('invoice_id', $state->id)->delete();

            $linesData = array_map(
                static fn ($line) => [
                    'id' => Uuid::uuid4()->toString(),
                    'invoice_id' => $state->id,
                    'name' => $line->productName,
                    'price' => $line->unitPrice,
                    'quantity' => $line->quantity,
                    'created_at' => $now,
                ],
                $state->lines
            );

            if (!empty($linesData)) {
                DB::table('invoice_product_lines')->insert($linesData);
            }

            foreach ($events as $event) {
                $this->eventDispatcher->dispatch($event);
            }
        });
    }

    public function findById(InvoiceId $id): ?Invoice
    {
        $invoiceRow = DB::table('invoices')
            ->where('id', $id->value())
            ->first();

        if (!$invoiceRow) {
            return null;
        }

        $lineRows = DB::table('invoice_product_lines')
            ->where('invoice_id', $id->value())
            ->get();

        $linesState = $lineRows->map(
            static fn (object $line) => new InvoiceProductLineState(
                productName: $line->product_name,
                unitPrice: (int) $line->unit_price,
                quantity: (int) $line->quantity
            )
        )->toArray();

        $state = new InvoiceState(
            id: $invoiceRow->id,
            status: $invoiceRow->status,
            customerName: $invoiceRow->customer_name,
            customerEmail: $invoiceRow->customer_email,
            lines: $linesState
        );

        return Invoice::reconstitute($state);
    }
}