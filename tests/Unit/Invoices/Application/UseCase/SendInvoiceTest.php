<?php

namespace Tests\Unit\Invoices\Application\UseCase;

use Illuminate\Foundation\Testing\WithFaker;
use Modules\Invoices\Application\Port\InvoiceSenderInterface;
use Modules\Invoices\Application\UseCase\SendInvoice;
use Modules\Invoices\Domain\Entity\Invoice;
use Modules\Invoices\Domain\Exception\EmptyInvoiceLinesException;
use Modules\Invoices\Domain\Exception\InvalidInvoiceStatusTransitionException;
use Modules\Invoices\Domain\Exception\InvoiceNotFoundException;
use Modules\Invoices\Domain\Repository\InvoiceRepositoryInterface;
use Modules\Invoices\Domain\Dto\InvoiceProductLineState;
use Modules\Invoices\Domain\Dto\InvoiceState;
use Modules\Invoices\Domain\ValueObject\InvoiceId;
use Modules\Invoices\Domain\ValueObject\Status;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Ramsey\Uuid\Uuid;

final class SendInvoiceTest extends TestCase
{
    use WithFaker;

    private InvoiceRepositoryInterface&MockObject $repository;
    private InvoiceSenderInterface&MockObject $sender;
    private SendInvoice $useCase;

    protected function setUp(): void
    {
        $this->setUpFaker();

        $this->repository = $this->createMock(InvoiceRepositoryInterface::class);
        $this->sender = $this->createMock(InvoiceSenderInterface::class);

        $this->useCase = new SendInvoice(
            repository: $this->repository,
            sender: $this->sender
        );
    }

    public function test_successfully_sends_invoice(): void
    {
        // Arrange
        $invoiceState = $this->createInvoiceState(Status::DRAFT->value, withProductLines: true);
        $invoice = Invoice::reconstitute($invoiceState);

        $subject = $this->faker->sentence();
        $message = $this->faker->paragraph();

        // Assert
        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->with($this->callback(fn (InvoiceId $id) => $id->value() === $invoiceState->id))
            ->willReturn($invoice);

        $this->repository
            ->expects($this->once())
            ->method('save')
            ->with($this->callback(
                fn (Invoice $savedInvoice) => $savedInvoice->toState()->status === Status::SENDING->value
            ));

        $this->sender
            ->expects($this->once())
            ->method('sendInvoice')
            ->with(
                $invoiceState->id,
                $invoiceState->customerEmail,
                $subject,
                $message
            );

        // Act
        $this->useCase->execute($invoiceState->id, $subject, $message);
    }

    public function test_throws_exception_when_invoice_not_found(): void
    {
        // Arrange
        $nonExistentId = Uuid::uuid4()->toString();

        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->willReturn(null);

        // Assert
        $this->repository->expects($this->never())->method('save');
        $this->sender->expects($this->never())->method('sendInvoice');

        $this->expectException(InvoiceNotFoundException::class);

        // Act
        $this->useCase->execute($nonExistentId, 'Subject', 'Message');
    }

    public function test_does_not_save_or_send_if_invoice_has_no_product_lines(): void
    {
        // Arrange
        $invoiceState = $this->createInvoiceState(Status::DRAFT->value, withProductLines: false);
        $invoice = Invoice::reconstitute($invoiceState);

        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($invoice);

        // Assert
        $this->repository->expects($this->never())->method('save');
        $this->sender->expects($this->never())->method('sendInvoice');

        $this->expectException(EmptyInvoiceLinesException::class);

        // Act
        $this->useCase->execute($invoiceState->id, 'Subject', 'Message');
    }

    public function test_does_not_save_or_send_if_status_transition_is_invalid(): void
    {
        // Arrange
        $invoiceState = $this->createInvoiceState(Status::SENT_TO_CLIENT->value);
        $invoice = Invoice::reconstitute($invoiceState);

        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($invoice);

        // Assert
        $this->repository->expects($this->never())->method('save');
        $this->sender->expects($this->never())->method('sendInvoice');

        $this->expectException(InvalidInvoiceStatusTransitionException::class);

        // Act
        $this->useCase->execute($invoiceState->id, 'Subject', 'Message');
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