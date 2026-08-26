<?php

declare(strict_types=1);

namespace Modules\Invoices\Application\Dto;

final readonly class InvoiceViewData
{
    /**
     * @param array<int, InvoiceProductLineData> $productLines
     */
    public function __construct(
        public string $id,
        public string $status,
        public string $customerName,
        public string $customerEmail,
        public array $productLines,
        public int $totalPrice
    ) {}
}