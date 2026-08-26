<?php

declare(strict_types=1);

namespace Modules\Invoices\Application\UseCase;

use Modules\Invoices\Domain\Repository\InvoiceRepositoryInterface;
use Modules\Invoices\Domain\ValueObject\InvoiceId;
use Modules\Invoices\Domain\Exception\InvoiceNotFoundException;

final readonly class MarkInvoiceAsSentToClient
{
    public function __construct(
        private InvoiceRepositoryInterface $repository
    ) {}

    public function execute(InvoiceId $invoiceId): void
    {
        $invoice = $this->repository->findById($invoiceId);

        if (!$invoice) {
            throw InvoiceNotFoundException::create();
        }
        
        $invoice->markAsSentToClient();
        
        $this->repository->save($invoice);
    }
}