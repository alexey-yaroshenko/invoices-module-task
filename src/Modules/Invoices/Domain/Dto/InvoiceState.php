<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\Dto;

final readonly class InvoiceState
{
    /**
     * @param array<int, InvoiceProductLineState> $lines
     */
    public function __construct(
        public string $id,
        public string $status,
        public string $customerName,
        public string $customerEmail,
        public array $lines,
    ) {}
}