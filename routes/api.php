<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/login', [\App\Http\Controllers\Api\ApiAuthController::class, 'login']);

// Protected User Routes
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Api\ApiAuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Checkout API (if separated from web)
    Route::post('/checkout', [\App\Http\Controllers\Customer\CheckoutController::class, 'store']);
});

// Protected Admin Routes
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::apiResource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::apiResource('orders', \App\Http\Controllers\Admin\OrderController::class);
});
