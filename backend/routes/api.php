<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductPackageController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryController::class)
    ->whereNumber('category');

Route::apiResource('products', ProductController::class)
    ->whereNumber('product');

Route::apiResource('products.packages', ProductPackageController::class)
    ->shallow()
    ->only(['store', 'update', 'destroy'])
    ->whereNumber(['product', 'package']);

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');