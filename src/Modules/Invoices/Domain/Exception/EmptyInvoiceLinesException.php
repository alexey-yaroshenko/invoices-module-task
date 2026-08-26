<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\Exception;

final class EmptyInvoiceLinesException extends InvoiceDomainException
{
    public static function create(): self
    {
        return new self("Invoice must contain at least one product line.");
    }
}