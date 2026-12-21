<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\LogPageVisits;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Route;

// Public website routes go here (outside the admin prefix)
// Route::get('/', fn () => view('welcome'));

// Everything for the admin panel lives under /admin
Route::prefix('admin')->group(function () {

    // Only for people who are NOT logged in
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    });

    // Everything below needs a logged-in user, and every visit is logged
    Route::middleware(['auth', LogPageVisits::class])->group(function () {

        Route::get('/', fn () => redirect('/admin/dashboard'));
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Users
        Route::get('/users', [UserController::class, 'user_list']);
        Route::match(['get', 'post'], '/users/add', [UserController::class, 'user_add']);
        Route::match(['get', 'post'], '/users/edit/{id}', [UserController::class, 'user_edit']);
        Route::get('/users/delete/{id}', [UserController::class, 'user_delete']);

        // Products
        Route::get('/products/products-list', [ProductController::class, 'Product_list']);
        Route::match(['get', 'post'], '/products/products-add', [ProductController::class, 'Product_add']);
        Route::match(['get', 'post'], '/products/products-edit/{id}', [ProductController::class, 'Product_edit']);
        Route::delete('/products/delete/{id}', [ProductController::class, 'Product_delete']);

        // Customers
        Route::get('/customers/customers-list', [CustomerController::class, 'Customer_list']);
        Route::match(['get', 'post'], '/customers/customers-add', [CustomerController::class, 'Customer_add']);
        Route::match(['get', 'post'], '/customers/customers-edit/{id}', [CustomerController::class, 'Customer_edit']);
        Route::delete('/customers/delete/{id}', [CustomerController::class, 'customer_delete']);

        // Activity log
        Route::get('/activity-logs', fn () => view('log.activity-logs', [
            'logs' => ActivityLog::latest()->limit(200)->get(),
        ]));
    });
});