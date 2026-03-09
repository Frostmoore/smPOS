<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CashSessionController;
use App\Http\Controllers\Api\CashMovementController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\FiscalController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\StoreController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — smPOS v1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->name('api.')->group(function () {

    // ── Auth (pubbliche) ───────────────────────────────────────────────
    Route::prefix('auth')->group(function () {
        Route::post('login',  [AuthController::class, 'login']);
        Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
        Route::get('me',      [AuthController::class, 'me'])->middleware('auth:sanctum');
    });

    // ── Rotte autenticate ──────────────────────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {

        // Users (admin only)
        Route::apiResource('users', UserController::class);

        // Stores
        Route::apiResource('stores', StoreController::class);
        Route::post('stores/{store}/operators',        [StoreController::class, 'attachOperator']);
        Route::delete('stores/{store}/operators/{user}', [StoreController::class, 'detachOperator']);

        // Categories (scoped per store)
        Route::apiResource('stores.categories', CategoryController::class)->shallow();

        // Products (scoped per store)
        Route::apiResource('stores.products', ProductController::class)->shallow();
        Route::get('products/search', [ProductController::class, 'search']);
        Route::get('products/barcode/{barcode}', [ProductController::class, 'findByBarcode']);

        // Customers (scoped per store)
        Route::apiResource('stores.customers', CustomerController::class)->shallow();

        // Cash Sessions
        Route::get('stores/{store}/cash-sessions',           [CashSessionController::class, 'index']);
        Route::post('stores/{store}/cash-sessions',          [CashSessionController::class, 'open']);
        Route::get('stores/{store}/cash-sessions/active',    [CashSessionController::class, 'active']);
        Route::get('cash-sessions/{session}',                [CashSessionController::class, 'show']);
        Route::post('cash-sessions/{session}/close',         [CashSessionController::class, 'close']);

        // Cash Movements
        Route::get('cash-sessions/{session}/movements',      [CashMovementController::class, 'index']);
        Route::post('cash-sessions/{session}/movements',     [CashMovementController::class, 'store']);

        // Sales
        Route::get('stores/{store}/sales',                   [SaleController::class, 'index']);
        Route::post('stores/{store}/sales',                  [SaleController::class, 'create']);
        Route::get('sales/{sale}',                           [SaleController::class, 'show']);
        Route::post('sales/{sale}/items',                    [SaleController::class, 'addItem']);
        Route::put('sales/{sale}/items/{item}',              [SaleController::class, 'updateItem']);
        Route::delete('sales/{sale}/items/{item}',           [SaleController::class, 'removeItem']);
        Route::put('sales/{sale}/discount',                  [SaleController::class, 'applyDiscount']);
        Route::post('sales/{sale}/pay',                      [SaleController::class, 'pay']);
        Route::post('sales/{sale}/refund',                   [SaleController::class, 'refund']);
        Route::post('sales/{sale}/cancel',                   [SaleController::class, 'cancel']);

        // Fiscal (mock SDI)
        Route::get('sales/{sale}/fiscal',                    [FiscalController::class, 'show']);
        Route::post('sales/{sale}/fiscal/send',              [FiscalController::class, 'send']);
        Route::get('stores/{store}/fiscal',                  [FiscalController::class, 'index']);

        // Reports
        Route::get('stores/{store}/reports/daily',           [ReportController::class, 'daily']);
        Route::get('stores/{store}/reports/monthly',         [ReportController::class, 'monthly']);
        Route::get('stores/{store}/reports/vat',             [ReportController::class, 'vatSummary']);
        Route::get('stores/{store}/reports/cash',            [ReportController::class, 'cashSummary']);
        Route::get('stores/{store}/reports/top-products',    [ReportController::class, 'topProducts']);
    });
});
