<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\CashMovementController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome'); // public ana sayfa, sonra değiştirirsin
});

// Varsayılan dashboard artık admin dashboard'a yönlendirir
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes (prefix + name gruplaması)
Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Product Routes
        Route::resource('products', ProductController::class);

        // Category Routes
        Route::resource('categories', CategoryController::class)->except(['show']);

        // Contacts (Rehber) Routes - full CRUD
        Route::resource('contacts', ContactController::class)->except(['show']);
        Route::get('contacts-export/csv', [ContactController::class, 'exportCsv'])->name('contacts.export.csv');
        Route::get('contacts-export/excel', [ContactController::class, 'exportExcel'])->name('contacts.export.excel');
        Route::post('contacts-import', [ContactController::class, 'import'])->name('contacts.import');

        // Customers (Müşteriler) Routes - full CRUD + detail
        Route::resource('customers', CustomerController::class);
        Route::get('customers-export/csv', [CustomerController::class, 'exportCsv'])->name('customers.export.csv');
        Route::get('customers-export/excel', [CustomerController::class, 'exportExcel'])->name('customers.export.excel');
        Route::post('customers-import', [CustomerController::class, 'import'])->name('customers.import');

        // Sales
        Route::get('sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('sales/create', [SaleController::class, 'create'])->name('sales.create');
        Route::post('sales', [SaleController::class, 'store'])->name('sales.store');
        Route::delete('sales/{sale}', [SaleController::class, 'destroy'])->name('sales.destroy');
        Route::post('sales/day-closure', [SaleController::class, 'dayClosure'])->name('sales.dayClosure');
        Route::post('sales/cash-movement', [SaleController::class, 'addCashMovement'])->name('sales.addCashMovement');

        // Cash Movements
        Route::get('cash', [CashMovementController::class, 'index'])->name('cash.index');
        Route::post('cash', [CashMovementController::class, 'store'])->name('cash.store');
        Route::delete('cash/{cashMovement}', [CashMovementController::class, 'destroy'])->name('cash.destroy');

        // Service (Teknik Servis)
        Route::resource('service', ServiceController::class);
        Route::post('service/{service}/update-status', [ServiceController::class, 'updateStatus'])->name('service.updateStatus');

        // Staff Routes
        Route::resource('staff', StaffController::class)->except(['show']);
    });

require __DIR__.'/auth.php';
