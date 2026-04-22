<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductsController;

// Route Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Dashboard & CRUD (Hanya bisa diakses jika sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/', [ProductsController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductsController::class)->except(['index']);
});