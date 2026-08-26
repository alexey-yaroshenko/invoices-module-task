<?php

declare(strict_types=1);

namespace Modules\Invoices\Application\UseCase;

use Modules\Invoices\Domain\Repository\InvoiceRepositoryInterface;
use Modules\Invoices\Domain\ValueObject\InvoiceId;
use Modules\Invoices\Domain\Exception\InvoiceNotFoundException;
use Modules\Invoices\Application\Port\InvoiceSenderInterface;

final readonly class SendInvoice
{
    public function __construct(
        private InvoiceRepositoryInterface $repository,
        private InvoiceSenderInterface $sender
    ) {}

    public function execute(string $invoiceId, string $subject, string $message): void
    {
        $id = InvoiceId::fromString($invoiceId);

        $invoice = $this->repository->findById($id);

        if (!$invoice) {
            throw InvoiceNotFoundException::create();
        }

        $invoice->markAsSending();
        $this->repository->save($invoice);

        $state = $invoice->toState();

        $this->sender->sendInvoice(
            resourceId: $id->uuid(),
            email: $state->customerEmail,
            subject: $subject,
            message: $message
        );
    }
}