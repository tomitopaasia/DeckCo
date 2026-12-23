<?php

use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/tooted', [ShopController::class, 'index'])->name('products.index');
Route::get('/tooted/{product:slug}', [ShopController::class, 'show'])->name('products.show');

Route::get('/kontakt', [ContactController::class, 'create'])->name('contact.create');
Route::post('/kontakt', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/ostukorv', [CartController::class, 'index'])->name('cart.index');
Route::post('/ostukorv/{product:slug}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/ostukorv/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/ostukorv/{key}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::post('/tellimus', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('orders.store');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    // Kuni 5 katset minutis, et parooli ei saaks lõputult proovida.
    Route::post('/admin/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::resource('products', AdminProductController::class)->except('show')->names('admin.products');
    Route::get('/messages', [MessageController::class, 'index'])->name('admin.messages.index');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('admin.messages.destroy');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
