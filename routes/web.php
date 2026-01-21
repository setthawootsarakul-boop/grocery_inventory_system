<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Category Routes
    Route::resource('categories', CategoryController::class);

    // Product Routes
    Route::resource('products', ProductController::class);

    // Stock Adjustment Routes
    Route::get('/stock/adjust/{product}', [StockController::class, 'create'])->name('stock.adjust');
    Route::post('/stock/store', [StockController::class, 'store'])->name('stock.store');
    Route::get('/stock/history', [StockController::class, 'history'])->name('stock.history');

    // Reports PDF
    Route::get('/reports/inventory', [ProductController::class, 'exportInventoryPdf'])->name('reports.inventory');
    Route::get('/reports/low-stock', [ProductController::class, 'exportLowStockPdf'])->name('reports.low-stock');
});

require __DIR__ . '/auth.php';
