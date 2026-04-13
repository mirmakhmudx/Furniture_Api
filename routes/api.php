<?php

use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Product\CategoryProductController;
use App\Http\Controllers\Product\ProductReviewController;
use App\Http\Controllers\Order\OrderController;
use App\Http\Controllers\Favorite\FavoriteController;
use App\Http\Controllers\Delivery\DeliveryMethodController;
use App\Http\Controllers\Payment\PaymentTypeController;
use App\Http\Controllers\Payment\UserPaymentCardsController;
use App\Http\Controllers\Payment\UserCardTypeController;
use App\Http\Controllers\Status\StatusController;
use App\Http\Controllers\Status\StatusOrderController;
use App\Http\Controllers\Review\ReviewController;
use App\Http\Controllers\Settings\SettingsController;
use App\Http\Controllers\Settings\UserSettingsController;
use App\Http\Controllers\User\UserAddressController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\Product\ProductPhotoController;
use App\Http\Controllers\ProductPhotoController as ControllersProductPhotoController;

Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('register', [AuthController::class, 'register']);
Route::get('products/{product}/related', [ProductController::class, 'related']);

Route::middleware('auth:sanctum')->group(function () {
Route::get('user', [AuthController::class, 'user']);
Route::post('logout', [AuthController::class, 'logout']);
Route::post('change-password', [AuthController::class, 'changePassword']);

Route::apiResource('orders', OrderController::class);
Route::apiResource('reviews', ReviewController::class);
Route::apiResource('statuses', StatusController::class);
Route::apiResource('products', ProductController::class);
Route::apiResource('settings', SettingsController::class);
Route::apiResource('discounts', DiscountController::class);
Route::apiResource('favorites', FavoriteController::class);
Route::apiResource('categories', CategoryController::class);
Route::apiResource('permissions', PermissionController::class);
Route::apiResource('user-settings', UserSettingsController::class);
Route::apiResource('user-addresses', UserAddressController::class);
Route::apiResource('statuses.orders', StatusOrderController::class);
Route::apiResource('user-card-types', UserCardTypeController::class);
Route::apiResource('products.reviews', ProductReviewController::class);
Route::apiResource('delivery-methods', DeliveryMethodController::class);
Route::apiResource('categories.products', CategoryProductController::class);
Route::apiResource('user-payment-cards', UserPaymentCardsController::class);
Route::apiResource('products.photos', ControllersProductPhotoController::class);

});