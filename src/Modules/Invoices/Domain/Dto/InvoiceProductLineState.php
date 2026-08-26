<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\Dto;

final readonly class InvoiceProductLineState
{
    public function __construct(
        public string $productName,
        public int $unitPrice,
        public int $quantity,
    ) {}
}