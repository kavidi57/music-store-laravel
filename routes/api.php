<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public API Routes
Route::get('/albums', [\App\Http\Controllers\Api\AlbumController::class, 'index']);
Route::get('/albums/{album}', [\App\Http\Controllers\Api\AlbumController::class, 'show']);

Route::get('/artists', [\App\Http\Controllers\Api\ArtistController::class, 'index']);
Route::get('/artists/{artist}', [\App\Http\Controllers\Api\ArtistController::class, 'show']);

Route::get('/genres', [\App\Http\Controllers\Api\GenreController::class, 'index']);
Route::get('/genres/{genre}', [\App\Http\Controllers\Api\GenreController::class, 'show']);

Route::post('/login', [\App\Http\Controllers\Api\ApiAuthController::class, 'login']);

// Protected User Routes
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Api\ApiAuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Order API
    Route::post('/orders', [\App\Http\Controllers\Api\OrderController::class, 'store']);
});

// Protected Admin Routes
// Admin API routes
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::apiResource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::apiResource('orders', \App\Http\Controllers\Admin\OrderController::class);
});
