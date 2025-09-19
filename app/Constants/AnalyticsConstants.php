<?php

namespace App\Constants;

class AnalyticsConstants
{
    // Cache TTL in seconds
    public const CACHE_TTL = [
        'RESTAURANT_TRENDS' => 300, // 5 minutes
        'TOP_RESTAURANTS' => 180,   // 3 minutes
        'ANALYTICS_OVERVIEW' => 300 // 5 minutes
    ];

    // Default limits
    public const DEFAULT_TOP_RESTAURANTS_LIMIT = 3;
    public const DEFAULT_PEAK_HOURS_LIMIT = 5;

    // Cache key prefixes
    public const CACHE_PREFIXES = [
        'RESTAURANT_TRENDS' => 'restaurant_trends',
        'TOP_RESTAURANTS' => 'top_restaurants',
        'ANALYTICS_OVERVIEW' => 'analytics_overview'
    ];

    // Decimal precision
    public const DECIMAL_PRECISION = 2;

    // Default sorting
    public const DEFAULT_SORT_DIRECTION = 'desc';
    public const DEFAULT_RESTAURANT_SORT = 'name';
}
