<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\Exception;

final class InvalidInvoiceStatusTransitionException extends InvoiceDomainException
{
    public static function cannotSend(string $currentStatus): self
    {
        return new self("Cannot send invoice in status [{$currentStatus}]. Only DRAFT invoices can be sent.");
    }

    public static function cannotMarkSent(string $currentStatus): self
    {
        return new self("Invoice can only be marked as sent-to-client from SENDING status. Current status: {$currentStatus}");
    }
}