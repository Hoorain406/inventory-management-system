<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\StockMovementController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Authenticated (v1)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('products', ProductController::class);

    Route::get('/products/{product}/movements', [StockMovementController::class, 'index']);
    Route::post('/products/{product}/movements', [StockMovementController::class, 'store']);
    Route::get('/movements', [StockMovementController::class, 'index']);

    Route::get('/reports/low-stock', [ReportController::class, 'lowStock']);
    Route::get('/reports/movements', [ReportController::class, 'movementHistory']);

    // Example of an admin-only route using the role middleware directly
    Route::delete('/categories/{category}/force', [CategoryController::class, 'destroy'])
        ->middleware('role:admin');
});
