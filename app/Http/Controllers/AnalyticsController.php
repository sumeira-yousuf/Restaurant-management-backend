<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use App\DTOs\AnalyticsFiltersDTO;
use App\Http\Requests\AnalyticsRequest;
use App\Http\Traits\ApiResponse;
use App\Constants\AnalyticsConstants;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    use ApiResponse;

    public function __construct(
        private AnalyticsService $analyticsService
    ) {}

    public function restaurantTrends(int $restaurantId, AnalyticsRequest $request): JsonResponse
    {
        $filters = AnalyticsFiltersDTO::fromArray($request->validated());
        $trends = $this->analyticsService->getRestaurantTrends($restaurantId, $filters);

        return $this->successWithData($trends);
    }

    public function topRestaurants(AnalyticsRequest $request): JsonResponse
    {
        $filters = AnalyticsFiltersDTO::fromArray($request->validated());
        $limit = (int) $request->get('limit', AnalyticsConstants::DEFAULT_TOP_RESTAURANTS_LIMIT);

        $topRestaurants = $this->analyticsService->getTopRestaurantsByRevenue($filters, $limit);

        return $this->successWithData($topRestaurants);
    }

    public function overview(AnalyticsRequest $request): JsonResponse
    {
        $filters = AnalyticsFiltersDTO::fromArray($request->validated());
        $overview = $this->analyticsService->getAnalyticsOverview($filters);

        return $this->successWithData($overview);
    }

    public function clearCache(Request $request): JsonResponse
    {
        $type = $request->get('type', 'all');
        $restaurantId = $request->get('restaurant_id');

        switch ($type) {
            case 'restaurant_trends':
                if ($restaurantId) {
                    $this->analyticsService->clearRestaurantTrendsCache($restaurantId);
                }
                break;
            case 'top_restaurants':
                $this->analyticsService->clearTopRestaurantsCache();
                break;
            case 'overview':
                $this->analyticsService->clearAnalyticsOverviewCache();
                break;
            case 'all':
            default:
                $this->analyticsService->clearAllAnalyticsCache();
                break;
        }

        return $this->successMessage('Cache cleared successfully');
    }
}
