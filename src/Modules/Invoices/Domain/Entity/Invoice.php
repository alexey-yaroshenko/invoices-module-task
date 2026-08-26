<?php

declare(strict_types=1);

namespace Modules\Invoices\Domain\Entity;

use Modules\Invoices\Domain\Event\DomainEventInterface;
use Modules\Invoices\Domain\Event\InvoiceCreated;
use Modules\Invoices\Domain\Event\InvoiceMarkedAsSending;
use Modules\Invoices\Domain\Event\InvoiceSentToClient;
use Modules\Invoices\Domain\Exception\EmptyInvoiceLinesException;
use Modules\Invoices\Domain\Exception\InvalidInvoiceStatusTransitionException;
use Modules\Invoices\Domain\Dto\InvoiceProductLineState;
use Modules\Invoices\Domain\Dto\InvoiceState;
use Modules\Invoices\Domain\ValueObject\Customer;
use Modules\Invoices\Domain\ValueObject\InvoiceId;
use Modules\Invoices\Domain\ValueObject\ProductLine;
use Modules\Invoices\Domain\ValueObject\InvoiceProductLines;
use Modules\Invoices\Domain\ValueObject\Status;
use Modules\Invoices\Domain\ValueObject\MoneyAmount;
use Modules\Invoices\Domain\ValueObject\Product;
use Modules\Invoices\Domain\ValueObject\Quantity;

class Invoice
{
    /** @var DomainEventInterface[] */
    private array $recordedEvents = [];

    private function __construct(
        private readonly InvoiceId $id,
        private Status $status,
        private readonly Customer $customer,
        private InvoiceProductLines $productLines
    ) {}

    public static function createDraft(
        Customer $customer,
        ?InvoiceProductLines $productLines = null,
        ?InvoiceId $id = null
    ): self {
        $invoice = new self(
            $id ?? InvoiceId::generate(),
            Status::DRAFT,
            $customer,
            $productLines ?? new InvoiceProductLines()
        );

        $invoice->recordEvent(new InvoiceCreated($invoice->id()->value()));

        return $invoice;
    }

    public static function reconstitute(InvoiceState $state): self
    {
        $lines = array_map(
            static fn (InvoiceProductLineState $line) => new ProductLine(
                new Product($line->productName, new MoneyAmount($line->unitPrice)),
                new Quantity($line->quantity)
            ),
            $state->lines
        );

        return new self(
            InvoiceId::fromString($state->id),
            Status::from($state->status),
            new Customer($state->customerName, $state->customerEmail),
            new InvoiceProductLines(...$lines)
        );
    }

    public function toState(): InvoiceState
    {
        return new InvoiceState(
            id: $this->id->value(),
            status: $this->status->value,
            customerName: $this->customer->name,
            customerEmail: $this->customer->email,
            lines: $this->productLines->toState()
        );
    }

    public function markAsSending(): void
    {
        if ($this->status->equals(Status::SENDING)) {
            return;
        }

        if (!$this->status->equals(Status::DRAFT)) {
            throw InvalidInvoiceStatusTransitionException::cannotSend($this->status->value);
        }

        if ($this->productLines->isEmpty()) {
            throw EmptyInvoiceLinesException::create();
        }

        $this->status = Status::SENDING;
        $this->recordEvent(new InvoiceMarkedAsSending($this->id()->value()));
    }

    public function markAsSentToClient(): void
    {
        if ($this->status->equals(Status::SENT_TO_CLIENT)) {
            return;
        }

        if (!$this->status->equals(Status::SENDING)) {
            throw InvalidInvoiceStatusTransitionException::cannotMarkSent($this->status->value);
        }

        $this->status = Status::SENT_TO_CLIENT;
        $this->recordEvent(new InvoiceSentToClient($this->id()->value()));
    }

    public function id(): InvoiceId
    {
        return $this->id;
    }

    private function recordEvent(DomainEventInterface $event): void
    {
        $this->recordedEvents[] = $event;
    }

    /**
     * @return DomainEventInterface[]
     */
    public function releaseEvents(): array
    {
        $events = $this->recordedEvents;
        $this->recordedEvents = [];

        return $events;
    }
}