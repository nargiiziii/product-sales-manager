<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('products', ProductController::class);
Route::post('sales', [SaleController::class, 'store']);
