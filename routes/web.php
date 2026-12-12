<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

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



//user routes
Route::get('/users', [UserController::class, 'user_list']);
Route::match(['get', 'post'], '/users/add', [UserController::class, 'user_add']);
Route::match(['get', 'post'], '/users/edit/{id}', [UserController::class, 'user_edit']);
Route::get('/users/delete/{id}', [UserController::class, 'user_delete']);

