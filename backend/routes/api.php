<?php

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
