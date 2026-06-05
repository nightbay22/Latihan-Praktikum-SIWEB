<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - QuadraPlay
|--------------------------------------------------------------------------
| Routing dengan middleware auth dan role management.
| Admin: bisa CRUD produk
| User: hanya bisa melihat produk
*/

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route yang dilindungi middleware auth
Route::middleware(['auth'])->group(function () {

    // Dashboard (semua user)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Produk - READ (semua user bisa melihat)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    // Produk - CRUD (hanya admin)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    // Profile (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth routes (Breeze)
require __DIR__.'/auth.php';
