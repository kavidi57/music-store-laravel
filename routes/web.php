<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Livewire Auth Components
Route::get('/login', \App\Livewire\UserLogin::class)->name('login');
Route::get('/admin/login', \App\Livewire\AdminLogin::class)->name('admin.login');

// Override Registration Route (Redirect to login instead of dashboard)
Route::post('/register', [\App\Http\Controllers\Auth\RegistrationController::class, 'store']);

// Generic Dashboard Redirect
Route::middleware(['auth'])->get('/dashboard', function () {
    if (auth()->user()->role_id == 1) { // Assuming 1 is Admin
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('customer.dashboard');
})->name('dashboard');

// Auth routes are handled by Jetstream/Fortify (but we are overriding login)

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('artists', \App\Http\Controllers\Admin\ArtistController::class);
    Route::resource('albums', \App\Http\Controllers\Admin\AlbumController::class);
    Route::resource('genres', \App\Http\Controllers\Admin\GenreController::class);
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class)->only(['index', 'show', 'update', 'destroy']);
});

// Customer routes
Route::middleware(['auth', 'role:customer'])->name('customer.')->group(function () {
    Route::get('/home', [\App\Http\Controllers\Customer\HomeController::class, 'index'])->name('dashboard');
    
    Route::get('/albums', [\App\Http\Controllers\Customer\AlbumController::class, 'index'])->name('albums.index');
    Route::get('/albums/{album}', [\App\Http\Controllers\Customer\AlbumController::class, 'show'])->name('albums.show');

    Route::get('/artists', [\App\Http\Controllers\Customer\ArtistController::class, 'index'])->name('artists.index');
    Route::get('/artists/{artist}', [\App\Http\Controllers\Customer\ArtistController::class, 'show'])->name('artists.show');

    Route::get('/genres', [\App\Http\Controllers\Customer\GenreController::class, 'index'])->name('genres.index');
    Route::get('/genres/{genre}', [\App\Http\Controllers\Customer\GenreController::class, 'show'])->name('genres.show');

    Route::get('/about', [\App\Http\Controllers\Customer\AboutController::class, 'index'])->name('about');

    Route::get('/cart', [\App\Http\Controllers\Customer\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [\App\Http\Controllers\Customer\CartController::class, 'store'])->name('cart.store');
    Route::delete('/cart/{cartItem}', [\App\Http\Controllers\Customer\CartController::class, 'destroy'])->name('cart.destroy');
    
    Route::get('/checkout', [\App\Http\Controllers\Customer\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [\App\Http\Controllers\Customer\CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [\App\Http\Controllers\Customer\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Customer\OrderController::class, 'show'])->name('orders.show');
});
