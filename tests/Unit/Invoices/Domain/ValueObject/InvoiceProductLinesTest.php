<?php

namespace Tests\Unit\Invoices\Domain\ValueObject;

use Modules\Invoices\Domain\ValueObject\InvoiceProductLines;
use Modules\Invoices\Domain\ValueObject\MoneyAmount;
use Modules\Invoices\Domain\ValueObject\Product;
use Modules\Invoices\Domain\ValueObject\ProductLine;
use Modules\Invoices\Domain\ValueObject\Quantity;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class InvoiceProductLinesTest extends TestCase
{
    public function test_is_empty_returns_true_when_no_lines_provided(): void
    {
        // Arrange
        $collection = new InvoiceProductLines();

        // Act
        $actual = $collection->isEmpty();

        // Assert
        $this->assertTrue($actual);
    }

    public function test_is_empty_returns_false_when_lines_exist(): void
    {
        // Arrange
        $line = self::createProductLine('PHPStorm License', 15000, 1);
        $collection = new InvoiceProductLines($line);

        // Act
        $actual = $collection->isEmpty();

        // Assert
        $this->assertFalse($actual);
    }

    /**
     * @param array<int, ProductLine> $lines
     */
    #[DataProvider('totalPriceDataProvider')]
    public function test_calculates_total_price_correctly(array $lines, int $expectedTotal): void
    {
        // Arrange
        $collection = new InvoiceProductLines(...$lines);

        // Act
        $actual = $collection->calculateTotalPrice();

        // Assert
        $this->assertEquals($expectedTotal, $actual->value());
    }

    public static function totalPriceDataProvider(): array
    {
        return [
            'empty_collection_returns_zero' => [
                'lines' => [],
                'expectedTotal' => 0,
            ],
            'single_line' => [
                'lines' => [
                    self::createProductLine('Domain .com', 1200, 2), // 2400
                ],
                'expectedTotal' => 2400,
            ],
            'multiple_lines' => [
                'lines' => [
                    self::createProductLine('Laravel Book', 2000, 2),  // 4000
                    self::createProductLine('PHP Sticker Set', 1500, 3), // 4500
                ],
                'expectedTotal' => 8500,
            ],
        ];
    }

    public function test_throws_exception_when_product_price_is_zero_via_factory(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Product unit price must be greater than zero');

        InvoiceProductLines::fromArray([
            [
                'product_name' => 'Free Promo Item',
                'unit_price' => 0,
                'quantity' => 1,
            ],
        ]);
    }

    /**
     * @param array<int, array{product_name: string, unit_price: int, quantity: int}> $rawLines
     */
    #[DataProvider('fromArrayDataProvider')]
    public function test_creates_instance_from_raw_array(array $rawLines, int $expectedTotal): void
    {
        // Arrange
        $collection = InvoiceProductLines::fromArray($rawLines);

        // Act
        $actual = $collection->calculateTotalPrice()->value();

        // Assert
        $this->assertEquals($expectedTotal, $actual);
    }

    public static function fromArrayDataProvider(): array
    {
        return [
            'valid_array_data' => [
                'rawLines' => [
                    ['product_name' => 'Domain .com', 'unit_price' => 1200, 'quantity' => 2],
                    ['product_name' => 'SSL Certificate', 'unit_price' => 5000, 'quantity' => 1],
                ],
                'expectedTotal' => 7400, // 2400 + 5000
            ],
        ];
    }

    public function test_converts_collection_to_state_array(): void
    {
        // Arrange
        $line1 = self::createProductLine('Hosting', 3000, 1);
        $line2 = self::createProductLine('VPS Upgrade', 2000, 2);

        $collection = new InvoiceProductLines($line1, $line2);

        // Act
        $actual = $collection->toState();

        // Assert
        $this->assertCount(2, $actual);
        $this->assertEquals('Hosting', $actual[0]->productName);
        $this->assertEquals(3000, $actual[0]->unitPrice);
        $this->assertEquals(1, $actual[0]->quantity);

        $this->assertEquals('VPS Upgrade', $actual[1]->productName);
        $this->assertEquals(2000, $actual[1]->unitPrice);
        $this->assertEquals(2, $actual[1]->quantity);
    }

    private static function createProductLine(string $name, int $unitPrice, int $quantity): ProductLine
    {
        return new ProductLine(
            product: new Product($name, new MoneyAmount($unitPrice)),
            quantity: new Quantity($quantity)
        );
    }
}