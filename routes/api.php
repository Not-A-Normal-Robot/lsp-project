<?php

use App\Http\Controllers\SelfCartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartMasterController;
use App\Http\Controllers\CategoryMasterController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ItemMasterController;
use App\Http\Controllers\TransactionMasterController;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Http\Request;

Route::middleware('web')->controller(AuthController::class)->group(function () {
    Route::post('/auth/login', 'authenticate');
    Route::post('/auth/register', 'register');
});

Route::middleware(['web', AuthMiddleware::class])->group(function () {
    Route::prefix('master')->group(function () {
        Route::apiResource('category', CategoryMasterController::class);
        Route::apiResource('item', ItemMasterController::class);
        Route::apiResource('transaction', TransactionMasterController::class);
        Route::apiResource('cart', CartMasterController::class);
    });

    Route::apiResource('cart', SelfCartController::class);

    Route::post('checkout', [CheckoutController::class, 'checkOut']);
});
