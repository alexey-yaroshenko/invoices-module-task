<?php


namespace Tests\Feature\Invoices\UI\Http;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

final class InvoiceControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    public function test_creates_invoice_successfully(): void
    {
        // Arrange
        $payload = [
            'customer_name' => $this->faker->name(),
            'customer_email' => $this->faker->safeEmail(),
            'lines' => [
                [
                    'product_name' => 'Laravel Consulting',
                    'unit_price' => 15000,
                    'quantity' => 2,
                ],
            ],
        ];

        // Act 
        $response = $this->postJson(route('invoices.create'), $payload);

        // Assert
        $response->assertCreated();
    }

    public function test_fails_validation_on_missing_customer_name(): void
    {
        $this->withoutExceptionHandling();
        $this->expectException(ValidationException::class);

        $payload = [
            'customer_email' => $this->faker->safeEmail(),
            'lines' => [['product_name' => 'Item', 'unit_price' => 100, 'quantity' => 1]],
        ];

        $this->postJson(route('invoices.create'), $payload);
    }
}