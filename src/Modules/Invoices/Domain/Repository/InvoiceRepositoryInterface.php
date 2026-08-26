<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\Repository;

use Modules\Invoices\Domain\Entity\Invoice;
use Modules\Invoices\Domain\ValueObject\InvoiceId;

interface InvoiceRepositoryInterface
{
    public function save(Invoice $invoice): void;
    
    public function findById(InvoiceId $id): ?Invoice;
}