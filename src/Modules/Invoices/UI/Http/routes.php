<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Invoices\UI\Http\InvoiceController;

Route::prefix('invoices')->as('invoices.')->group(function () {
    Route::get('{id}', [InvoiceController::class, 'show'])->name('show');
    Route::post('/', [InvoiceController::class, 'create'])->name('create');
    Route::post('{id}/send', [InvoiceController::class, 'send'])->name('send');
});