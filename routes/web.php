<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\PosController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\StoreController;
use App\Http\Controllers\Web\CashController;
use App\Http\Controllers\Web\SaleController;
use App\Http\Controllers\Web\ReportController;
use Illuminate\Support\Facades\Route;

// ── Auth ──────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ── App (autenticata) ─────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // POS
    Route::get('/pos', [PosController::class, 'index'])->name('pos');

    // Prodotti
    Route::resource('products', ProductController::class);

    // Utenti (admin only)
    Route::resource('users', UserController::class);

    // Negozi
    Route::resource('stores', StoreController::class);

    // Cassa
    Route::get('/cash',                      [CashController::class, 'index'])->name('cash.index');
    Route::post('/cash/open',                [CashController::class, 'open'])->name('cash.open');
    Route::post('/cash/close',               [CashController::class, 'close'])->name('cash.close');
    Route::post('/cash/movement',            [CashController::class, 'movement'])->name('cash.movement');

    // Scontrini
    Route::resource('sales', SaleController::class)->only(['index', 'show']);

    // Report
    Route::get('/reports',         [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/daily',   [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
});
