<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'getUser']);

    // Vehicle Routes
    Route::prefix('vehicles')->group(function () {
        Route::get('/', [\App\Http\Controllers\VehicleController::class, 'index']);
        Route::get('/{id}', [\App\Http\Controllers\VehicleController::class, 'show']);

        Route::middleware('admin')->group(function () {
            Route::post('/', [\App\Http\Controllers\VehicleController::class, 'store']);
            Route::put('/{id}', [\App\Http\Controllers\VehicleController::class, 'update']);
            Route::delete('/{id}', [\App\Http\Controllers\VehicleController::class, 'destroy']);
        });

    });

    // Lease Offers Routes
    Route::prefix('lease-offers')->group(function () {
        // List and view - accessible by all authenticated users
        Route::get('/', [\App\Http\Controllers\LeaseOfferController::class, 'index']);
        Route::get('/{id}', [\App\Http\Controllers\LeaseOfferController::class, 'show']);

        // Create - only accessible by admin and sales
        Route::middleware('admin.or.sales')->post('/', [\App\Http\Controllers\LeaseOfferController::class, 'store']);
    });

    // Lease Quotes Routes - Customer only
    Route::middleware('customer')->prefix('lease-quotes')->group(function () {
        // List customer's quotes
        Route::get('/', [\App\Http\Controllers\LeaseQuoteController::class, 'index']);

        // View specific quote
        Route::get('/{id}', [\App\Http\Controllers\LeaseQuoteController::class, 'show']);

        // Create quote for a specific offer
        Route::post('/offers/{offerId}', [\App\Http\Controllers\LeaseQuoteController::class, 'store']);
    });

    // Admin/Sales Routes for managing quotes and contracts
    Route::middleware('admin.or.sales')->prefix('admin')->group(function () {
        // Quote Management
        Route::prefix('lease-quotes')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminLeaseQuoteController::class, 'index']);
            Route::get('/{id}', [\App\Http\Controllers\Admin\AdminLeaseQuoteController::class, 'show']);
            Route::put('/{id}/status', [\App\Http\Controllers\Admin\AdminLeaseQuoteController::class, 'updateStatus']);
        });

        // Contract Management
        Route::prefix('contracts')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AdminLeaseContractController::class, 'index']);
            Route::get('/{id}', [\App\Http\Controllers\Admin\AdminLeaseContractController::class, 'show']);
        });
    });
});
