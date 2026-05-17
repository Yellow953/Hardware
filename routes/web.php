<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StoreController;

Route::get('/', [StoreController::class, 'home'])->name('store.home');
Route::get('/shop', [StoreController::class, 'shop'])->name('store.shop');
Route::get('/shop/{category}', [StoreController::class, 'shop'])->name('store.category');
Route::get('/product/{id}', [StoreController::class, 'product'])->name('store.product');
Route::get('/cart', [StoreController::class, 'cart'])->name('store.cart');
Route::get('/checkout', [StoreController::class, 'checkout'])->name('store.checkout');
Route::get('/confirm', [StoreController::class, 'confirm'])->name('store.confirm');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
