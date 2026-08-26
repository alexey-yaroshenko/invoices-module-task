<?php

declare(strict_types=1);

namespace Modules\Invoices\UI\Listeners;

use Modules\Invoices\Domain\ValueObject\InvoiceId;
use Modules\Invoices\Application\UseCase\MarkInvoiceAsSentToClient;
use Modules\Notifications\Api\Events\WebhookDeliveredEvent;

final readonly class ResourceDeliveredListener
{
    public function __construct(
        private MarkInvoiceAsSentToClient $useCase
    ) {}

    public function handle(WebhookDeliveredEvent $event): void
    {
        $this->useCase->execute(new InvoiceId($event->resourceId->value));
    }
}
