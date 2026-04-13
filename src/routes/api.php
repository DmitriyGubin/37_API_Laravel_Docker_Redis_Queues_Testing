<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\OrdersController;

Route::prefix('v1')->group(function () {
    Route::apiResource('products', ProductsController::class);
    Route::apiResource('orders', OrdersController::class)->except(['store']);
    Route::post('orders', [OrdersController::class, 'store'])->middleware('throttle:orders');
    Route::patch('/orders/{id}/status', [OrdersController::class, 'changeStatus']);
});
