<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\MerchantProfileController;
use App\Http\Controllers\MerchantMenuController;
use App\Http\Controllers\OrderController;

// Landing Page
Route::get('/', [LandingPageController::class, 'index'])->name('home');

// Menu Detail
Route::get('/menu-detail/{id}', [LandingPageController::class, 'menuDetail'])->name('menuDetail');

// Merchant Auth
Route::get('/merchant-login', [AuthController::class, 'merchantLogin'])->name('merchantLogin')->middleware('guest');
Route::post('/merchant-authentication', [AuthController::class, 'merchantAuthentication'])->name('merchantAuthentication')->middleware('guest');
Route::get('/merchant-register', [AuthController::class, 'merchantRegister'])->name('merchantRegister')->middleware('guest');
Route::post('/merchant-registration', [AuthController::class, 'merchantStore'])->name('merchantRegistration')->middleware('guest');
Route::post('/merchant-logout', [AuthController::class, 'merchantLogout'])->name('merchantLogout')->middleware('auth:merchant');

// Customer Auth
Route::get('/customer-login', [AuthController::class, 'customerLogin'])->name('customerLogin')->middleware('guest');
Route::post('/customer-authentication', [AuthController::class, 'customerAuthentication'])->name('customerAuthentication')->middleware('guest');
Route::get('/customer-register', [AuthController::class, 'customerRegister'])->name('customerRegister')->middleware('guest');
Route::post('/customer-registration', [AuthController::class, 'customerStore'])->name('customerRegistration')->middleware('guest');
Route::post('/customer-logout', [AuthController::class, 'customerLogout'])->name('customerLogout')->middleware('auth:customer');

// Merchant
Route::get('/merchant-dashboard', function () {
    return view('merchant/dashboard');
})->middleware('auth:merchant')->name('merchantDashboard');

// Merchant Profile
Route::get('/merchant-profile', [MerchantProfileController::class, 'merchantProfile'])->name('merchantProfile')->middleware('auth:merchant');
Route::get('/merchant-profile-edit', [MerchantProfileController::class, 'merchantProfileEdit'])->name('merchantProfileEdit')->middleware('auth:merchant');
Route::post('/merchant-profile-update', [MerchantProfileController::class, 'merchantProfileUpdate'])->name('merchantProfileUpdate')->middleware('auth:merchant');

// Merchant Menu
Route::get('/merchant-menu', [MerchantMenuController::class, 'merchantMenu'])->name('merchantMenu')->middleware('auth:merchant');
Route::get('/merchant-menu-create', [MerchantMenuController::class, 'merchantMenuCreate'])->name('merchantMenuCreate')->middleware('auth:merchant');
Route::post('/merchant-menu-store', [MerchantMenuController::class, 'merchantMenuStore'])->name('merchantMenuStore')->middleware('auth:merchant');
Route::get('/merchant-menu-edit/{id}', [MerchantMenuController::class, 'merchantMenuEdit'])->name('merchantMenuEdit')->middleware('auth:merchant');
Route::post('/merchant-menu-update/{id}', [MerchantMenuController::class, 'merchantMenuUpdate'])->name('merchantMenuUpdate')->middleware('auth:merchant');
Route::post('/merchant-menu-delete/{id}', [MerchantMenuController::class, 'merchantMenuDelete'])->name('merchantMenuDelete')->middleware('auth:merchant');


// Customer
Route::get('/customer-dashboard', function () {
    return view('customer/dashboard');
})->middleware('auth:customer')->name('customerDashboard');


// Customer Order
Route::get('/customer-orders', [OrderController::class, 'customerOrders'])->name('customerOrders')->middleware('auth:customer');
Route::post('/customer-order-store/{id}', [OrderController::class, 'customerOrderStore'])->name('customerOrderStore')->middleware('auth:customer');
