<?php

namespace Tests\Unit\Invoices\Domain;

use Illuminate\Foundation\Testing\WithFaker;
use Modules\Invoices\Domain\Entity\Invoice;
use Modules\Invoices\Domain\Exception\EmptyInvoiceLinesException;
use Modules\Invoices\Domain\Exception\InvalidInvoiceStatusTransitionException;
use Modules\Invoices\Domain\Dto\InvoiceProductLineState;
use Modules\Invoices\Domain\Dto\InvoiceState;
use Modules\Invoices\Domain\ValueObject\Customer;
use Modules\Invoices\Domain\ValueObject\InvoiceId;
use Modules\Invoices\Domain\ValueObject\Status;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

final class InvoiceTest extends TestCase
{
    use WithFaker;

    protected function setUp(): void
    {
        $this->setUpFaker();
    }

    public function test_invoice_is_created_as_draft_with_domain_event(): void
    {
        // Arrange
        $customer = new Customer($this->faker->name(), $this->faker->email());
        $id = InvoiceId::generate();

        // Act
        $invoice = Invoice::createDraft($customer, id: $id);

        // Assert
        $this->assertTrue($invoice->id()->equals($id));
        
        $events = $invoice->releaseEvents();
        $this->assertCount(1, $events);
        $this->assertEquals($id->value(), $events[0]->invoiceId);
    }

    public function test_invoice_can_transition_from_draft_to_sending(): void
    {
        // Arrange
        $state = $this->createInvoiceState(Status::DRAFT->value, withProductLines: true);
        $invoice = Invoice::reconstitute($state);

        // Act
        $invoice->markAsSending();

        // Assert
        $this->assertEquals(Status::SENDING->value, $invoice->toState()->status);
        
        $events = $invoice->releaseEvents();
        $this->assertCount(1, $events);
    }

    public function test_invoice_cannot_transition_to_sending_without_product_lines(): void
    {
        // Arrange
        $state = $this->createInvoiceState(Status::DRAFT->value, withProductLines: false);
        $invoice = Invoice::reconstitute($state);

        // Assert
        $this->expectException(EmptyInvoiceLinesException::class);

        // Act
        $invoice->markAsSending();
    }

    public function test_invoice_can_transition_from_sending_to_sent_to_client(): void
    {
        // Arrange 
        $state = $this->createInvoiceState(Status::SENDING->value);
        $invoice = Invoice::reconstitute($state);

        // Act
        $invoice->markAsSentToClient();

        // Assert
        $this->assertEquals(Status::SENT_TO_CLIENT->value, $invoice->toState()->status);
    }

    public function test_invoice_cannot_transition_directly_from_draft_to_sent_to_client(): void
    {
        // Arrange
        $state = $this->createInvoiceState(Status::DRAFT->value);
        $invoice = Invoice::reconstitute($state);

        // Assert
        $this->expectException(InvalidInvoiceStatusTransitionException::class);

        // Act
        $invoice->markAsSentToClient();
    }

    public function test_mark_as_sending_is_idempotent_when_already_sending(): void
    {
        // Arrange
        $state = $this->createInvoiceState(Status::SENDING->value);
        $invoice = Invoice::reconstitute($state);

        // Act
        $invoice->markAsSending();

        // Assert
        $this->assertEquals(Status::SENDING->value, $invoice->toState()->status);
        $this->assertEmpty($invoice->releaseEvents());
    }

    private function createInvoiceState(string $status, bool $withProductLines = true): InvoiceState
    {
        $lines = [];
        if ($withProductLines) {
            $lines[] = new InvoiceProductLineState(
                productName: $this->faker->word(),
                unitPrice: 1000,
                quantity: 2
            );
        }

        return new InvoiceState(
            id: Uuid::uuid4()->toString(),
            status: $status,
            customerName: $this->faker->name(),
            customerEmail: $this->faker->email(),
            lines: $lines
        );
    }
}