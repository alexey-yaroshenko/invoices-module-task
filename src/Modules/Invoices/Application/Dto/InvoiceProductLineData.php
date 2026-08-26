<?php

declare(strict_types=1);

namespace Modules\Invoices\Application\Dto;

final readonly class InvoiceProductLineData
{
    public function __construct(
        public string $productName,
        public int $quantity,
        public int $unitPrice,
        public int $totalUnitPrice
    ) {}
}