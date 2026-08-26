<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\Event;

final readonly class InvoiceMarkedAsSending implements DomainEventInterface
{
    public function __construct(
        public string $invoiceId,
    ) {}
}