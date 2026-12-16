<?php

use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);

Route::apiResource('cart', CartController::class)
    ->parameters(['cart' => 'cartItem'])
    ->except('show');
Route::post('/checkout', [CartController::class, 'checkout']);
