<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\Event;

final readonly class InvoiceSentToClient implements DomainEventInterface
{
    public function __construct(
        public string $invoiceId,
    ) {}
}