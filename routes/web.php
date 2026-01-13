<?php

use App\Http\Controllers\Dashboard\BankAccountController;
use App\Http\Controllers\Dashboard\CompanyController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\EntityController;
use App\Http\Controllers\Dashboard\InvoiceController;
use App\Http\Controllers\Dashboard\InvoicePaymentController;
use App\Http\Controllers\Dashboard\InvoicePdfController;
use App\Http\Controllers\Dashboard\PaymentController;
use App\Http\Controllers\Dashboard\PaymentPdfController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\SerieController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Middleware\LastActivity;
use Illuminate\Support\Facades\Route;

Route::redirect('/', 'dashboard');

Route::prefix('dashboard')
    ->name('dashboard.')
    ->middleware(['auth', LastActivity::class])
    ->group(function () {
        Route::get('/', DashboardController::class)->name('index');

        Route::resource('/users', UserController::class)
            ->only(['index', 'show', 'update']);

        Route::get('/perfil', [ProfileController::class, 'index'])
            ->name('profile.index');

        Route::put('/perfil', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::put('/empresa', [CompanyController::class, 'update'])
            ->name('empresa.update');

        // Pendiente
        Route::resource('/entidades', EntityController::class)
            ->parameter('entidades', 'entity');

        Route::resource('/facturas', InvoiceController::class)
            ->parameter('facturas', 'invoice');

        Route::resource('/facturas.pagos', InvoicePaymentController::class)
            ->parameters(['facturas' => 'invoice', 'pagos' => 'payment']);

        Route::get('/facturas/{invoice}/pdf', InvoicePdfController::class)
            ->name('facturas.pdf');

        Route::resource('/cuentas-bancarias', BankAccountController::class)
            ->parameter('cuentas-bancarias', 'bank_account')
            ->except(['show', 'create', 'edit']);

        Route::resource('/series', SerieController::class)
            ->except(['show', 'create', 'edit']);

        Route::resource('/pagos', PaymentController::class)
            ->except(['show', 'create', 'edit']);

        Route::get('/pagos/{payment}/pdf', PaymentPdfController::class)
            ->name('pagos.pdf');
    });

require __DIR__.'/auth.php';
