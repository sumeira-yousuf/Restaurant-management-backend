<?php

namespace App\Services;

use App\DTOs\AnalyticsFiltersDTO;
use App\Exceptions\RestaurantNotFoundException;
use Illuminate\Database\Eloquent\Collection;

class AnalyticsService
{
    public function __construct(
        private AnalyticsCalculator $calculator,
        private CacheManager $cacheManager
    ) {}

    public function getRestaurantTrends(int $restaurantId, AnalyticsFiltersDTO $filters): array
    {
        $cacheKey = $this->cacheManager->getRestaurantTrendsCacheKey($restaurantId, $filters);

        return $this->cacheManager->rememberRestaurantTrends($cacheKey, function () use ($restaurantId, $filters) {
            return $this->calculator->calculateRestaurantTrends($restaurantId, $filters);
        });
    }

    public function getTopRestaurantsByRevenue(AnalyticsFiltersDTO $filters, int $limit = 3): Collection
    {
        $cacheKey = $this->cacheManager->getTopRestaurantsCacheKey($filters, $limit);

        return $this->cacheManager->rememberTopRestaurants($cacheKey, function () use ($filters, $limit) {
            return $this->calculator->calculateTopRestaurants($filters, $limit);
        });
    }

    public function getAnalyticsOverview(AnalyticsFiltersDTO $filters): array
    {
        $cacheKey = $this->cacheManager->getAnalyticsOverviewCacheKey($filters);

        return $this->cacheManager->rememberAnalyticsOverview($cacheKey, function () use ($filters) {
            return $this->calculator->calculateAnalyticsOverview($filters);
        });
    }

    public function clearRestaurantTrendsCache(int $restaurantId): void
    {
        $this->cacheManager->clearRestaurantTrends($restaurantId);
    }

    public function clearTopRestaurantsCache(): void
    {
        $this->cacheManager->clearTopRestaurants();
    }

    public function clearAnalyticsOverviewCache(): void
    {
        $this->cacheManager->clearAnalyticsOverview();
    }

    public function clearAllAnalyticsCache(): void
    {
        $this->clearRestaurantTrendsCache(0); 
        $this->clearTopRestaurantsCache();
        $this->clearAnalyticsOverviewCache();
    }
}
