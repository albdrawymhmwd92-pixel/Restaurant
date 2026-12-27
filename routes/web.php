<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RestaurantController::class, 'home'])->name('restaurant.home');
Route::post('/reservations', [RestaurantController::class, 'reserve'])->name('reservations.store');
Route::post('/checkout', [RestaurantController::class, 'checkout'])->name('checkout.store');
Route::get('/control-panel', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/orders/create', [DashboardController::class, 'createOrder'])->name('orders.create');
Route::post('/orders', [DashboardController::class, 'storeOrder'])->name('orders.store');
Route::post('/orders/{order}/status', [DashboardController::class, 'updateOrder'])->name('orders.status');
Route::post('/tables/{table}/status', [DashboardController::class, 'updateTable'])->name('tables.status');
