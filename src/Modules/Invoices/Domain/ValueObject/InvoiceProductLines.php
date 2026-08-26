<?php

namespace Modules\Invoices\Domain\ValueObject;

final readonly class InvoiceProductLines
{
    /** @var array<int, ProductLine> */
    private array $lines;

    public function __construct(ProductLine ...$lines)
    {
        $this->lines = $lines;
    }

    public function isEmpty(): bool
    {
        return count($this->lines) === 0;
    }

    public function calculateTotalPrice(): MoneyAmount
    {
        $total = MoneyAmount::zero();

        foreach ($this->lines as $line) {
            $total = $total->add($line->totalUnitPrice());
        }

        return $total;
    }
    
    public function toState(): array
    {
        return array_map(
            static fn (ProductLine $line) => $line->toState(),
            $this->lines
        );
    }

    /**
     * @param array<int, array{product_name: string, unit_price: int, quantity: int}> $rawLines
     */
    public static function fromArray(array $rawLines): self
    {
        $lines = array_map(
            static fn (array $line) => new ProductLine(
                product: new Product($line['product_name'], new MoneyAmount((int) $line['unit_price'])),
                quantity: new Quantity((int) $line['quantity'])
            ),
            $rawLines
        );

        return new self(...$lines);
    }
}