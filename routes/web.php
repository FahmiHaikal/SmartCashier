<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::get('/login', [LoginController::class, 'showLoginForm']);
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', ProductController::class);

    // Categories
    Route::resource('categories', CategoryController::class);

    // Stock Management
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('/stock/{product}/adjust', [StockController::class, 'adjust'])->name('stock.adjust');
    Route::put('/stock/{product}', [StockController::class, 'update'])->name('stock.update');
    Route::get('/stock/{product}/history', [StockController::class, 'history'])->name('stock.history');
    Route::get('/stock-bulk', [StockController::class, 'bulk'])->name('stock.bulk');
    Route::post('/stock-bulk', [StockController::class, 'bulkUpdate'])->name('stock.bulk-update');
    Route::get('/stock-alerts', [StockController::class, 'alerts'])->name('stock.alerts');

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');
    Route::get('/transactions-export', [TransactionController::class, 'export'])->name('transactions.export');
    Route::get('/reports', [TransactionController::class, 'reports'])->name('transactions.reports');

    // POS
    Route::get('/pos', function () {
        return view('pos.index');
    })->name('pos');
});
