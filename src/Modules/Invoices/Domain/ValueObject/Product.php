<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\ValueObject;

final readonly class Product
{
    public function __construct(
        public string $name,
        public MoneyAmount $unitPrice
    ) {
        if (trim($this->name) === '') {
            throw new \InvalidArgumentException('Product name cannot be empty.');
        }

        if ($this->unitPrice->value() === 0) {
            throw new \InvalidArgumentException('Product unit price must be greater than zero');
        }
    }
}