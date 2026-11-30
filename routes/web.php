<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Product Routes
    Route::resource('products', ProductController::class)->except(['show']);

    // Stock In Routes
    Route::resource('stock_ins', StockInController::class)->only(['index', 'create', 'store', 'update', 'destroy']);

    // Stock Out Routes
    Route::resource('stock_outs', StockOutController::class)->only(['index', 'create', 'store', 'update', 'destroy']);

    // Inventory Report Routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');

    // Profit & Loss Report Routes
    Route::get('/reports/laba-rugi', [ReportController::class, 'labaRugi'])->name('reports.laba_rugi');
    Route::get('/reports/laba-rugi/pdf', [ReportController::class, 'labaRugiPdf'])->name('reports.laba_rugi_pdf');

    // Admin Account Management Routes
    Route::resource('admins', AdminController::class)->only(['index', 'store', 'update', 'destroy']);

    // User Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
