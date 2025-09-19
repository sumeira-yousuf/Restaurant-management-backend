<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\OrderController;

// API Health Check
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'Restaurant Orders Analytics API',
        'version' => '1.0',
        'status' => 'API is running successfully',
        'timestamp' => now()->toISOString(),
        'endpoints' => [
            'restaurants' => [
                'GET /api/restaurants' => 'List all restaurants',
                'POST /api/restaurants' => 'Create restaurant',
                'GET /api/restaurants/{id}' => 'Get restaurant',
                'PUT /api/restaurants/{id}' => 'Update restaurant',
                'DELETE /api/restaurants/{id}' => 'Delete restaurant'
            ],
            'orders' => [
                'POST /api/orders' => 'Create order',
                'GET /api/restaurants/{id}/orders' => 'Get restaurant orders'
            ],
            'analytics' => [
                'GET /api/analytics/overview' => 'Get analytics overview',
                'GET /api/analytics/restaurant/{id}/trends' => 'Get restaurant trends',
                'GET /api/analytics/top-restaurants' => 'Get top restaurants',
                'DELETE /api/analytics/cache' => 'Clear analytics cache'
            ]
        ]
    ]);
});

// Restaurant API routes
Route::apiResource('restaurants', RestaurantController::class);

// Order API routes
Route::post('/orders', [OrderController::class, 'store']);
Route::get('/restaurants/{restaurantId}/orders', [OrderController::class, 'getRestaurantOrders']);

// Analytics API routes
Route::prefix('analytics')->group(function () {
    Route::get('/restaurant/{restaurantId}/trends', [AnalyticsController::class, 'restaurantTrends']);
    Route::get('/top-restaurants', [AnalyticsController::class, 'topRestaurants']);
    Route::get('/overview', [AnalyticsController::class, 'overview']);
    Route::delete('/cache', [AnalyticsController::class, 'clearCache']);
});
