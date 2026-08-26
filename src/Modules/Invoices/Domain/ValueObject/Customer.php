<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\ValueObject;

use InvalidArgumentException;

final readonly class Customer
{
    public function __construct(
        public string $name,
        public string $email
    ) {
        if (trim($this->name) === '') {
            throw new InvalidArgumentException('Customer name cannot be empty.');
        }

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid customer email address.');
        }
    }
}