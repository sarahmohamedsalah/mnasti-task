<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\OrderController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/products', [ProductController::class, 'index']);

Route::post('/cart/add', [CartController::class, 'add']);
Route::get('/cart', [CartController::class, 'view']);

Route::post('/checkout', [CheckoutController::class, 'checkout']);

Route::post('/admin/orders/{id}/refund', [OrderController::class, 'refund']);
