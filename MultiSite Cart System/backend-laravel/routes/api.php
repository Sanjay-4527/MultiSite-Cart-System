<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

// ✅ Use "web" middleware so sessions work for these API routes
Route::middleware('web')->group(function () {
    Route::get('/products/site1', [ProductController::class, 'site1']);
    Route::get('/products/site2', [ProductController::class, 'site2']);

    Route::get('/cart', [CartController::class, 'getCart']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::post('/cart/remove', [CartController::class, 'remove']);
    Route::post('/cart/clear', [CartController::class, 'clear']);
});
