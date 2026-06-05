<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - QuadraPlay
|--------------------------------------------------------------------------
| Rute aplikasi QuadraPlay - Sistem Manajemen Penyewaan PlayStation
| Menggunakan middleware 'auth' untuk proteksi halaman dashboard.
*/

// Redirect root ke login jika belum login, ke dashboard jika sudah
Route::get('/', function () {
    return redirect()->route('login');
});

// Route yang dilindungi middleware auth (harus login dulu)
Route::middleware(['auth'])->group(function () {
    // Dashboard utama (halaman utama setelah login)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Halaman Produk (menampilkan semua data Product, Category, Brand)
    Route::get('/products', [ProductController::class, 'index'])->name('products');

    // Profile (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth routes (login, register, logout - dari Breeze)
require __DIR__.'/auth.php';
