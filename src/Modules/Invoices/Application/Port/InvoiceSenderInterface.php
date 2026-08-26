<?php

declare(strict_types=1);

namespace Modules\Invoices\Application\Port;
use Ramsey\Uuid\UuidInterface;

interface InvoiceSenderInterface
{
    public function sendInvoice(
        UuidInterface $resourceId,
        string $email,
        string $subject,
        string $message
    ): void;
}