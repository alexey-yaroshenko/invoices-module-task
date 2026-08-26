<?php

declare(strict_types=1);

namespace Modules\Invoices\Application\Repository;

use Modules\Invoices\Application\Dto\InvoiceViewData;

interface InvoiceReadRepositoryInterface
{
    public function getById(string $id): ?InvoiceViewData;
}