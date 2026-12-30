<?php

use App\Http\Controllers\Api\AiController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::post('/cart/calculate', [CartController::class, 'calculate']);
Route::post('/checkout', [CheckoutController::class, 'store']);
Route::post('/ai/assistant', [AiController::class, 'assistant']);
Route::post('/ai/recommendations', [AiController::class, 'recommendations']);
Route::get('/ai/products/{product}/explain', [AiController::class, 'explain']);
