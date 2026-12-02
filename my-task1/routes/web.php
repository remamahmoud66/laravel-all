<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\CatigoreController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderitemController;
use App\Http\Controllers\DashboardController;

Auth::routes();

Route::middleware(['auth', 'admin'])->group(function (){
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Sellers
    Route::get('/sellers', [SellerController::class, 'index'])->name('sellers.index');
    Route::get('/sellers/create', [SellerController::class, 'create'])->name('sellers.create');
    Route::post('/sellers', [SellerController::class, 'store'])->name('sellers.store');
    Route::get('/sellers/{id}', [SellerController::class, 'show'])->name('sellers.show');
    Route::get('/sellers/{id}/edit', [SellerController::class, 'edit'])->name('sellers.edit');
    Route::put('/sellers/{id}', [SellerController::class, 'update'])->name('sellers.update');
    Route::delete('/sellers/{id}', [SellerController::class, 'destroy'])->name('sellers.destroy');

    // Categories
    Route::get('/catigores', [CatigoreController::class, 'index'])->name('catigores.index');
    Route::get('/catigores/create', [CatigoreController::class, 'create'])->name('catigores.create');
    Route::post('/catigores', [CatigoreController::class, 'store'])->name('catigores.store');
    Route::get('/catigores/{id}', [CatigoreController::class, 'show'])->name('catigores.show');
    Route::get('/catigores/{id}/edit', [CatigoreController::class, 'edit'])->name('catigores.edit');
    Route::put('/catigores/{id}', [CatigoreController::class, 'update'])->name('catigores.update');
    Route::delete('/catigores/{id}', [CatigoreController::class, 'destroy'])->name('catigores.destroy');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{id}', [OrderController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');

    // Order Items
    Route::get('/orderitems', [OrderitemController::class, 'index'])->name('orderitems.index');
    Route::get('/orderitems/create', [OrderitemController::class, 'create'])->name('orderitems.create');
    Route::post('/orderitems', [OrderitemController::class, 'store'])->name('orderitems.store');
    Route::get('/orderitems/{id}', [OrderitemController::class, 'show'])->name('orderitems.show');
    Route::get('/orderitems/{id}/edit', [OrderitemController::class, 'edit'])->name('orderitems.edit');
    Route::put('/orderitems/{id}', [OrderitemController::class, 'update'])->name('orderitems.update');
    Route::delete('/orderitems/{id}', [OrderitemController::class, 'destroy'])->name('orderitems.destroy');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');