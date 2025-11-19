<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\OrderStatusController;
use App\Http\Controllers\Api\V1\InventoryController;
use App\Http\Controllers\Api\V1\ProductImportController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {

    // Public
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('refresh', [AuthController::class, 'refresh']);

    // Protected
    Route::middleware('auth:api')->group(function () {

        // Basic user endpoints
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);

        // Dashboards
        Route::middleware('role:Admin')->get('admin/dashboard', fn() => 'Admin Dashboard');
        Route::middleware('role:Vendor')->get('vendor/dashboard', fn() => 'Vendor Dashboard');
        Route::middleware('role:Customer')->get('customer/dashboard', fn() => 'Customer Dashboard');

        // PRODUCT ROUTES
        Route::get('/products/search', [ProductController::class, 'search']);
        Route::apiResource('products', ProductController::class);
        Route::post('/products/import', [ProductImportController::class, 'import']);

        // ORDER ROUTES
        Route::post('orders', [OrderController::class, 'store']);
        Route::get('orders', [OrderController::class, 'index']);
        Route::get('orders/{order}', [OrderController::class, 'show']);
        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel']);
        Route::put('orders/{order}/status', [OrderStatusController::class, 'update']);

        // INVENTORY ROUTES
        Route::post('variants/{variant}/stock', [InventoryController::class, 'addStock']);
        Route::get('inventory/{variant}', [InventoryController::class, 'show']);
    });
});
