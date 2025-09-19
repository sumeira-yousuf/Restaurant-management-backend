<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Restaurant Orders Analytics API',
        'version' => '1.0',
        'endpoints' => [
            'restaurants' => '/api/restaurants',
            'orders' => '/api/orders',
            'analytics' => '/api/analytics/overview',
            'documentation' => '/docs'
        ],
        'status' => 'API is running successfully'
    ]);
});
