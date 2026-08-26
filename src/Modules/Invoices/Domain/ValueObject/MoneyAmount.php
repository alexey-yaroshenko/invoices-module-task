<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\ValueObject;

final readonly class MoneyAmount
{
    public function __construct(private int $value)
    {
        if ($this->value < 0) {
            throw new \InvalidArgumentException('Money amount must be positive or 0.');
        }
    }

    public static function zero(): self
    {
        return new self(0);
    }

    public function multiplyBy(Quantity $quantity): self
    {
        return new self($this->value * $quantity->value());
    }

    public function add(self $other): self
    {
        return new self($this->value + $other->value);
    }

    public function value(): int
    {
        return $this->value;
    }
}