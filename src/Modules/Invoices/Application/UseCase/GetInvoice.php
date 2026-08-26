<?php

declare(strict_types=1);

namespace Modules\Invoices\Application\UseCase;

use Modules\Invoices\Domain\Exception\InvoiceNotFoundException;
use Modules\Invoices\Application\Dto\InvoiceViewData;
use Modules\Invoices\Application\Repository\InvoiceReadRepositoryInterface;

final readonly class GetInvoice
{
    public function __construct(
        private InvoiceReadRepositoryInterface $readRepository
    ) {}

    public function execute(string $invoiceId): InvoiceViewData
    {
        $invoice = $this->readRepository->getById($invoiceId);

        if (!$invoice) {
            throw InvoiceNotFoundException::create();
        }

        return $invoice;
    }
}