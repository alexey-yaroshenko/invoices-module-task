<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\ValueObject;

use Modules\Invoices\Domain\Dto\InvoiceProductLineState;

final readonly class ProductLine
{
    public function __construct(
        public Product $product,
        public Quantity $quantity
    ) {}

    public function totalUnitPrice(): MoneyAmount
    {
        return $this->product->unitPrice->multiplyBy($this->quantity);
    }

    public function toState(): InvoiceProductLineState
    {
        return new InvoiceProductLineState(
            productName: $this->product->name,
            unitPrice: $this->product->unitPrice->value(),
            quantity: $this->quantity->value()
        );
    }
}