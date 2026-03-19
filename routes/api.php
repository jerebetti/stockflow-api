<?php
use App\Http\Controllers\Api\{AuthController, CategoryController, ProductController, StockMovementController};
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('auth/me',      [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    Route::get('dashboard',          [ProductController::class, 'dashboard']);
    Route::get('products/low-stock', [ProductController::class, 'lowStock']);
    Route::apiResource('products',   ProductController::class);
    Route::apiResource('categories', CategoryController::class)->except('show');

    Route::get( 'products/{product}/movements',  [StockMovementController::class, 'index']);
    Route::post('products/{product}/movements',  [StockMovementController::class, 'store']);
});
