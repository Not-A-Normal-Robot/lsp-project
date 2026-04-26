<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\TransactionController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Http\Request;

Route::controller(AuthController::class)->group(function () {
    Route::post('/auth/login', 'authenticate')->middleware('web');
    Route::post('/auth/register', 'register');
});

Route::middleware(['web', AuthMiddleware::class])->group(function () {
    Route::apiResource('category', CategoryController::class);
    Route::apiResource('item', ItemController::class);
    Route::apiResource('transaction', TransactionController::class);
    Route::apiResource('cart', CartController::class);
});
