<?php

namespace App\Services;

use App\DTOs\AnalyticsFiltersDTO;
use App\Repositories\OrderRepositoryInterface;
use App\Repositories\RestaurantRepositoryInterface;
use App\Transformers\AnalyticsTransformer;
use Illuminate\Database\Eloquent\Collection;

class AnalyticsCalculator
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private RestaurantRepositoryInterface $restaurantRepository,
        private AnalyticsTransformer $transformer
    ) {}

    public function calculateRestaurantTrends(int $restaurantId, AnalyticsFiltersDTO $filters): array
    {
        $restaurant = $this->restaurantRepository->findById($restaurantId);
        if (!$restaurant) {
            throw new \App\Exceptions\RestaurantNotFoundException();
        }

        $filters = $this->buildRestaurantFilters($restaurantId, $filters);

        $dailyTrends = $this->orderRepository->getDailyTrends($filters);
        $peakHours = $this->orderRepository->getPeakHours($filters);

        return [
            'restaurant' => $restaurant,
            'date_range' => $this->buildDateRange($filters),
            'daily_trends' => $this->transformer->transformDailyTrends($dailyTrends),
            'peak_hours' => $peakHours,
            'summary' => $this->transformer->transformSummary($dailyTrends)
        ];
    }

    public function calculateTopRestaurants(AnalyticsFiltersDTO $filters, int $limit = 3): Collection
    {
        return $this->orderRepository->getTopRestaurantsByRevenue($filters, $limit);
    }

    public function calculateAnalyticsOverview(AnalyticsFiltersDTO $filters): array
    {
        $orders = $this->orderRepository->getFiltered($filters);
        $topRestaurants = $this->calculateTopRestaurants($filters, 3);
        $peakHours = $this->orderRepository->getPeakHours($filters);

        $overviewData = [
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('order_amount'),
            'average_order_value' => $orders->avg('order_amount') ?? 0,
            'top_restaurants' => $topRestaurants,
            'peak_hours' => $peakHours,
            'date_range' => $this->buildDateRange($filters)
        ];

        return $this->transformer->transformOverview($overviewData);
    }

    private function buildRestaurantFilters(int $restaurantId, AnalyticsFiltersDTO $filters): AnalyticsFiltersDTO
    {
        return new AnalyticsFiltersDTO(
            restaurantId: $restaurantId,
            startDate: $filters->startDate,
            endDate: $filters->endDate,
            minAmount: $filters->minAmount,
            maxAmount: $filters->maxAmount,
            startHour: $filters->startHour,
            endHour: $filters->endHour
        );
    }

    private function buildDateRange(AnalyticsFiltersDTO $filters): array
    {
        return [
            'start_date' => $filters->startDate,
            'end_date' => $filters->endDate
        ];
    }
}
