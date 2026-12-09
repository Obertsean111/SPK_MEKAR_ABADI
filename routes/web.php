<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\CalculationController;
use App\Http\Controllers\StockController;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:ppic,karyawan'])->group(function () {
    Route::get('/results', [CalculationController::class, 'results'])->name('results.index');
    Route::get('/results/{calculation}', [CalculationController::class, 'show'])->name('results.show');
    Route::get('/history', [CalculationController::class, 'history'])->name('calculation.history');

});

Route::middleware(['auth', 'role:ppic'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/products', ProductController::class)->except(['show']);
    Route::resource('/sales', SaleController::class)->except(['show']);
    Route::post('/sales/import', [SaleController::class, 'import'])->name('sales.import');
    Route::delete('/sales-bulk-delete', [SaleController::class, 'bulkDestroy'])->name('sales.bulkDestroy');
    Route::delete('/sales-delete-all', [SaleController::class, 'destroyAll'])->name('sales.destroyAll');
    Route::get('/stocks/template', [StockController::class, 'template'])->name('stocks.template');
    Route::post('/stocks/import', [StockController::class, 'import'])->name('stocks.import');
    Route::resource('/stocks', StockController::class)->except(['show']);
    Route::get('/criteria', [CriteriaController::class, 'index'])->name('criteria.index');
    Route::post('/criteria/order', [CriteriaController::class, 'updateOrder'])->name('criteria.order');

    Route::get('/calculation', [CalculationController::class, 'index'])->name('calculation.index');
    Route::post('/calculation/run', [CalculationController::class, 'run'])->name('calculation.run');

});
