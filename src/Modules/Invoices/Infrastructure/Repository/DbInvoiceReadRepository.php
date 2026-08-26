<?php

namespace Modules\Invoices\Infrastructure\Repository;

use Modules\Invoices\Application\Dto\InvoiceProductLineData;
use Modules\Invoices\Application\Dto\InvoiceViewData;
use Modules\Invoices\Application\Repository\InvoiceReadRepositoryInterface;
use Illuminate\Support\Facades\DB;

final readonly class DbInvoiceReadRepository implements InvoiceReadRepositoryInterface
{
    public function getById(string $id): ?InvoiceViewData
    {
        $invoice = DB::table('invoices')->where('id', $id)->first();

        if (!$invoice) {
            return null;
        }

        $lines = DB::table('invoice_product_lines')
            ->where('invoice_id', $id)
            ->get();

        $productLines = [];
        $totalPrice = 0;

        foreach ($lines as $line) {
            $quantity = (int) $line->quantity;
            $unitPrice = (int) $line->price;
            $totalUnitPrice = $quantity * $unitPrice;

            $totalPrice += $totalUnitPrice;

            $productLines[] = new InvoiceProductLineData(
                productName: $line->name,
                quantity: $quantity,
                unitPrice: $unitPrice,
                totalUnitPrice: $totalUnitPrice
            );
        }

        return new InvoiceViewData(
            id: $invoice->id,
            status: $invoice->status,
            customerName: $invoice->customer_name,
            customerEmail: $invoice->customer_email,
            productLines: $productLines,
            totalPrice: $totalPrice
        );
    }
}