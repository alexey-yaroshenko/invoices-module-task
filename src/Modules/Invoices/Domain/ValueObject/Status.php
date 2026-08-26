<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\ValueObject;

enum Status: string
{
    case DRAFT = 'draft';
    case SENDING = 'sending';
    case SENT_TO_CLIENT = 'sent-to-client';

    public function equals(self $status): bool
    {
        return $this === $status;
    }
}
