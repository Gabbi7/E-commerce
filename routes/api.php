<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StoreController;

// Public Routes (Guest access)
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Authentication Routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Restricted Buyer Routes (Requires Auth + Buyer role)
Route::middleware(['auth:sanctum', 'buyer'])->group(function () {
    Route::post('/checkout', [OrderController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);
});

// Restricted Seller Routes (Requires Auth + Seller role)
Route::middleware(['auth:sanctum', 'seller'])->group(function () {
    Route::get('/seller/dashboard', function () {
        return response()->json(['message' => 'Welcome to Seller Dashboard']);
    });
    Route::get('/seller/reports/sales', [OrderController::class, 'salesReport']);
    Route::apiResource('/seller/store', StoreController::class);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
