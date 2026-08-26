<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\Exception;

final class InvoiceNotFoundException extends InvoiceDomainException
{
    public static function create(): self
    {
        return new self("Invoice was not found.");
    }
}