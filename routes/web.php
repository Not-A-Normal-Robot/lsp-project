<?php

use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\UnauthMiddleware;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Support\Facades\Route;

Route::middleware(AuthMiddleware::class)->group(function () {
    Route::get('/', function () {
        return view('dashboard')
            ->with('categories', Category::count())
            ->with('items', Item::count())
            ->with('transactions', Transaction::count());
    });
    Route::get('/master', function () {
        return view('master');
    });
    Route::get('/products', function () {
        return view('products')
            ->with('items', Item::all());
    });
    Route::get('/cart', function () {
        return view('cart');
    });
});

Route::middleware(UnauthMiddleware::class)->group(function () {
    Route::get('/login', function () {
        return view('login');
    });
    Route::get('/register', function () {
        return view('register');
    });
});
