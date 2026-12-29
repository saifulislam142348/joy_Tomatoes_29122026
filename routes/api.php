<?php

use App\Http\Controllers\Api\Admin\BannerController;
use App\Http\Controllers\Api\Admin\BlogController;
use App\Http\Controllers\Api\Admin\CouponController;
use App\Http\Controllers\Api\Admin\JoyDashboardController;
use App\Http\Controllers\Api\Admin\MessageController;
use App\Http\Controllers\Api\Admin\OrderController;
use App\Http\Controllers\Api\Admin\PaymentMethodController;
use App\Http\Controllers\Api\Admin\ProductAdminController;
use App\Http\Controllers\Api\Admin\ProjectController as LegacyUploadController;
use App\Http\Controllers\Api\Admin\SettingController;
use App\Http\Controllers\Api\Admin\VideoController;
use App\Http\Controllers\Api\Admin\WholesaleController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Api\StoreController;
use Illuminate\Support\Facades\Route;

// Public JOY Storefront API
Route::prefix('store')->group(function () {
    Route::get('/bootstrap', [StoreController::class, 'bootstrap']);
    Route::get('/products', [StoreController::class, 'products']);
    Route::get('/products/{slug}', [StoreController::class, 'showProduct']);
    Route::get('/blogs', [StoreController::class, 'blogs']);
    Route::get('/blogs/{slug}', [StoreController::class, 'showBlog']);
    Route::post('/coupons/validate', [StoreController::class, 'validateCoupon']);
    Route::post('/orders', [StoreController::class, 'placeOrder'])->middleware('throttle:20,1');
    Route::post('/wholesale-inquiry', [StoreController::class, 'submitWholesaleInquiry'])->middleware('throttle:10,1');
});

// Public Contact Form
Route::post('/contact', [PortfolioController::class, 'submitContact'])->middleware('throttle:10,1');

// Auth API
Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/dashboard', [JoyDashboardController::class, 'index']);
        Route::post('/upload', [LegacyUploadController::class, 'uploadImage']);

        Route::apiResource('banners', BannerController::class)->except(['show']);
        Route::apiResource('products', ProductAdminController::class)->except(['show']);
        Route::apiResource('videos', VideoController::class)->except(['show']);
        Route::apiResource('coupons', CouponController::class)->except(['show']);
        Route::apiResource('payment-methods', PaymentMethodController::class)->except(['show']);
        Route::apiResource('orders', OrderController::class)->only(['index', 'update']);
        Route::apiResource('blogs', BlogController::class)->except(['show']);
        Route::apiResource('wholesale', WholesaleController::class)->only(['index', 'update', 'destroy']);
        Route::apiResource('messages', MessageController::class)->only(['index', 'update', 'destroy']);

        Route::get('/settings', [SettingController::class, 'index']);
        Route::put('/settings', [SettingController::class, 'update']);
    });
});
