<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\cashController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\AdjustmentController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SocialMediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');
Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('profile/update', [ProfileController::class, 'update'])->name('profile.update');

Route::resource('users', UserController::class)->middleware('auth');

Route::resource('social-medias', SocialMediaController::class)->middleware('auth');


// Log Histories
Route::get('/log-histories', function () {
    return view('log-histories.index');
})->middleware(['auth'])->name('log-histories.index');


Route::resource('categories', CategoryController::class)->middleware('auth');
Route::resource('products', ProductController::class)->middleware('auth');

Route::get('/customers', function () {
    return view('customers.index');
})->name('customers.index');

Route::get('/suppliers', function () {
    return view('suppliers.index');
})->name('suppliers.index');

Route::get('/units', function () {
    return view('units.index');
})->name('units.index');

// Sales (POS)
Route::resource('sales', SaleController::class)->middleware('auth');

// Purchases
Route::resource('purchases', PurchaseController::class)->middleware('auth');

// Cash

Route::resource('cashes', CashController::class)->middleware('auth');

// Transactions
Route::resource('transactions', TransactionController::class);

Route::resource('stock-opname', StockOpnameController::class)->names('stock-opname');

Route::middleware(['auth'])->group(function () {
    Route::resource('adjustment', AdjustmentController::class)->except(['edit', 'update']);
});

// Master Data
Route::resource('customers', CustomerController::class)->middleware('auth');
Route::resource('suppliers', SupplierController::class)->middleware('auth');
require __DIR__.'/auth.php';


// Laporan Penjualan
Route::middleware(['auth'])->group(function () {
    // Sales Report
    Route::get('/reports/sales', [\App\Http\Controllers\SalesReportController::class, 'index'])->name('reports.sales');
    Route::get('/reports/sales/pdf', [\App\Http\Controllers\SalesReportController::class, 'printPdf'])->name('reports.sales.pdf');

    // Purchase Report
    Route::get('/reports/purchases', [\App\Http\Controllers\PurchaseReportController::class, 'index'])->name('reports.purchases');
    Route::get('/reports/purchases/pdf', [\App\Http\Controllers\PurchaseReportController::class, 'printPdf'])->name('reports.purchases.pdf');

    // Profit & Loss Report
// Laporan Laba Rugi (Dinamis)
    Route::get('/reports/profit-loss', [\App\Http\Controllers\ProfitLossReportController::class, 'index'])->name('reports.profit-loss');

    // Log Histories Report
    Route::get('/reports/log-histories', [\App\Http\Controllers\LogHistoryReportController::class, 'index'])->name('reports.log-histories');

});