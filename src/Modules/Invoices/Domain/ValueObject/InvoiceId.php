<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\ValueObject;

use InvalidArgumentException;
use Ramsey\Uuid\Uuid;

final readonly class InvoiceId
{
    private string $value;

    public function __construct(string $value)
    {
        if (!Uuid::isValid($value)) {
            throw new InvalidArgumentException('Invalid InvoiceId UUID format.');
        }

        $this->value = $value;
    }

    public static function generate(): self
    {
        return new self(Uuid::uuid4()->toString());
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function uuid(): \Ramsey\Uuid\UuidInterface 
    {
        return Uuid::fromString($this->value);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}