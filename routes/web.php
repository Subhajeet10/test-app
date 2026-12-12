<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return 'About Page';
});

Route::get('/products/products-list', function () {
    return view('products.products-list');
});
Route::get('/products', [ProductController::class, 'index']);


Route::get('/dashboard', [DashboardController::class, 'index']);
