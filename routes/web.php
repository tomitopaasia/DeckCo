<?php

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    // Kuni 5 katset minutis, et parooli ei saaks lõputult proovida.
    Route::post('/admin/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::resource('products', AdminProductController::class)->except('show')->names('admin.products');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
