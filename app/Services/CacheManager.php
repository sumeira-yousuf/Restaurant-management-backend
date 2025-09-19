<?php

namespace App\Services;

use App\DTOs\AnalyticsFiltersDTO;
use Illuminate\Support\Facades\Cache;

class CacheManager
{
    private const CACHE_TTL = [
        'restaurant_trends' => 300, // 5 minutes
        'top_restaurants' => 180,   // 3 minutes
        'analytics_overview' => 300 // 5 minutes
    ];

    public function getRestaurantTrendsCacheKey(int $restaurantId, AnalyticsFiltersDTO $filters): string
    {
        return sprintf(
            'restaurant_trends_%d_%s',
            $restaurantId,
            $this->generateFilterHash($filters)
        );
    }

    public function getTopRestaurantsCacheKey(AnalyticsFiltersDTO $filters, int $limit): string
    {
        return sprintf(
            'top_restaurants_%s_%d',
            $this->generateFilterHash($filters),
            $limit
        );
    }

    public function getAnalyticsOverviewCacheKey(AnalyticsFiltersDTO $filters): string
    {
        return sprintf(
            'analytics_overview_%s',
            $this->generateFilterHash($filters)
        );
    }

    public function rememberRestaurantTrends(string $key, callable $callback): mixed
    {
        return Cache::remember($key, self::CACHE_TTL['restaurant_trends'], $callback);
    }

    public function rememberTopRestaurants(string $key, callable $callback): mixed
    {
        return Cache::remember($key, self::CACHE_TTL['top_restaurants'], $callback);
    }

    public function rememberAnalyticsOverview(string $key, callable $callback): mixed
    {
        return Cache::remember($key, self::CACHE_TTL['analytics_overview'], $callback);
    }

    public function clearRestaurantTrends(int $restaurantId): void
    {
        $pattern = "restaurant_trends_{$restaurantId}_*";
        $this->clearCacheByPattern($pattern);
    }

    public function clearTopRestaurants(): void
    {
        $pattern = "top_restaurants_*";
        $this->clearCacheByPattern($pattern);
    }

    public function clearAnalyticsOverview(): void
    {
        $pattern = "analytics_overview_*";
        $this->clearCacheByPattern($pattern);
    }

    private function generateFilterHash(AnalyticsFiltersDTO $filters): string
    {
        return md5(serialize($filters->toArray()));
    }

    private function clearCacheByPattern(string $pattern): void
    {

        // For now, we are using simple approach for caching
        Cache::flush();
    }
}
