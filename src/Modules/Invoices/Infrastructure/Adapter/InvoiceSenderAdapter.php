<?php

declare(strict_types=1);

namespace Modules\Invoices\Infrastructure\Adapter;

use Modules\Invoices\Application\Port\InvoiceSenderInterface;
use Modules\Notifications\Api\NotificationFacadeInterface;
use Modules\Notifications\Api\Dtos\NotifyData;
use Ramsey\Uuid\UuidInterface;

final readonly class InvoiceSenderAdapter implements InvoiceSenderInterface
{
    public function __construct(
        private NotificationFacadeInterface $notificationFacade
    ) {}

    public function sendInvoice(
        UuidInterface $resourceId,
        string $email,
        string $subject,
        string $message
    ): void {
        $data = new NotifyData(
            $resourceId,
            $email,
            $subject,
            $message,
        );

        $this->notificationFacade->notify($data);
    }
}
