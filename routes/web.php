<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ServiceOrderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;

Route::resource('customers', CustomerController::class);
Route::resource('vehicles', VehicleController::class);
Route::resource('service-orders', ServiceOrderController::class);
Route::resource('services', ServiceController::class);
Route::resource('products', ProductController::class);

Route::get('/search-customers', [SearchController::class, 'searchCustomers'])->name('search.customers');
Route::get('/employees/search', [SearchController::class, 'searchEmployees'])->name('employees.search');

Route::get('/vehicles/by-customer/{customer}', [VehicleController::class, 'byCustomer'])->name('vehicles.byCustomer');

