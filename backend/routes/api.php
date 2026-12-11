<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductPackageController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryController::class)
    ->only(['index', 'show'])
    ->whereNumber('category');

Route::apiResource('categories', CategoryController::class)
    ->except(['index', 'show'])
    ->whereNumber('category')
    ->middleware(['auth:sanctum', 'admin']);

Route::apiResource('products', ProductController::class)
    ->only(['index', 'show'])
    ->whereNumber('product');

Route::apiResource('products', ProductController::class)
    ->except(['index', 'show'])
    ->whereNumber('product')
    ->middleware(['auth:sanctum', 'admin']);

Route::apiResource('products.packages', ProductPackageController::class)
    ->shallow()
    ->only(['store', 'update', 'destroy'])
    ->whereNumber(['product', 'package'])
    ->middleware(['auth:sanctum', 'admin']);

Route::apiResource('orders', OrderController::class)
    ->only(['index', 'show', 'store'])
    ->whereNumber('order')
    ->middleware('auth:sanctum');

Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])
    ->whereNumber('order')
    ->middleware(['auth:sanctum', 'admin']);

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');
