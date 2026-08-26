<?php

namespace Modules\Invoices\DI;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Invoices\Domain\Repository\InvoiceRepositoryInterface;
use Modules\Invoices\Application\Repository\InvoiceReadRepositoryInterface;
use Modules\Invoices\Infrastructure\Repository\DbInvoiceRepository;
use Modules\Invoices\Infrastructure\Repository\DbInvoiceReadRepository;

final class InvoiceServiceProvider extends ServiceProvider
{
    public array $bindings = [
        InvoiceRepositoryInterface::class => DbInvoiceRepository::class,
        InvoiceReadRepositoryInterface::class => DbInvoiceReadRepository::class
    ];

    public function register(): void
    {
    }

    public function boot(): void
    {
        $this->registerRoutes();
    }

    private function registerRoutes(): void
    {
        Route::middleware('api')
            ->prefix('api')
            ->group(__DIR__ . '/../UI/Http/routes.php');
    }
}