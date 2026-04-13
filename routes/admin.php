<?php


use App\Http\Controllers\Order\OrderController;
use App\Http\Controllers\StatisController;
use Illuminate\Support\Facades\Route;

Route::prefix('stats')->group(function () {
    Route::get('orders-count', [StatisController::class, 'ordersCount']);
    Route::get('orders-sales', [StatisController::class, 'ordersSalesCount']);
    Route::get('orders-count-by-day', [StatisController::class, 'OrdersCountByDay']);
    Route::get('delivery-method-rational', [StatisController::class, 'deliveryMethodRational']);
});

Route::apiResource('orders', \App\Http\Controllers\Admin\AdminOrderController::class);


