<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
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


Route::get('/products/products-list', [ProductController::class, 'Product_list']);
Route::match(['get', 'post'], '/products/products-add', [ProductController::class, 'Product_add']);
Route::match(['get', 'post'], '/products/products-edit/{id}', [ProductController::class, 'Product_edit']);
Route::delete('/products/delete/{id}', [ProductController::class, 'Product_delete']);



Route::get('/customers/customers-list', [CustomerController::class, 'Customer_list']);
Route::match(['get', 'post'], '/customers/customers-add', [CustomerController::class, 'Customer_add']);
Route::match(['get', 'post'], '/customers/customers-edit/{id}', [CustomerController::class, 'Customer_edit']);
Route::delete('/customers/delete/{id}', [CustomerController::class, 'Customer_delete']);

