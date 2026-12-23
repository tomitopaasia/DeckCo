<?php

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/tooted', [ShopController::class, 'index'])->name('products.index');
Route::get('/tooted/{product:slug}', [ShopController::class, 'show'])->name('products.show');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    // Kuni 5 katset minutis, et parooli ei saaks lõputult proovida.
    Route::post('/admin/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::resource('products', AdminProductController::class)->except('show')->names('admin.products');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
