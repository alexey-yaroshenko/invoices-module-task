<?php

declare(strict_types=1);

namespace Modules\Invoices\Application\UseCase;

use Modules\Invoices\Domain\Entity\Invoice;
use Modules\Invoices\Domain\Repository\InvoiceRepositoryInterface;
use Modules\Invoices\Domain\ValueObject\InvoiceProductLines;
use Modules\Invoices\Domain\ValueObject\Customer;
use Modules\Invoices\Domain\ValueObject\InvoiceId;

final readonly class CreateInvoice
{
    public function __construct(
        private InvoiceRepositoryInterface $repository
    ) {}

    /**
     * @param array<int, array{product_name: string, unit_price: int, quantity: int}> $lines
     */
    public function execute(string $customerName, string $customerEmail, array $lines): string
    {
        $invoiceId = InvoiceId::generate();

        $customer = new Customer(
            name: $customerName,
            email: $customerEmail
        );

        $productLineObjects = InvoiceProductLines::fromArray($lines);

        $invoice = Invoice::createDraft($customer, $productLineObjects, $invoiceId);

        $this->repository->save($invoice);

        return $invoiceId->value();
    }
}