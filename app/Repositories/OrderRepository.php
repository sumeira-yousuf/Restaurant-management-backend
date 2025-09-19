<?php

namespace App\Repositories;

use App\Models\Order;
use App\DTOs\CreateOrderDTO;
use App\DTOs\AnalyticsFiltersDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class OrderRepository implements OrderRepositoryInterface
{
    public function create(CreateOrderDTO $dto): Order
    {
        return Order::create($dto->toArray());
    }

    public function findById(int $id): ?Order
    {
        return Order::find($id);
    }

    public function getByRestaurant(int $restaurantId): Collection
    {
        return Order::where('restaurant_id', $restaurantId)
            ->with('restaurant')
            ->orderBy('order_time', 'desc')
            ->get();
    }

    public function getFiltered(AnalyticsFiltersDTO $filters): Collection
    {
        return OrderQueryBuilder::buildFilteredQuery($filters)
            ->with('restaurant')
            ->orderBy('order_time', 'desc')
            ->get();
    }

    public function getDailyTrends(AnalyticsFiltersDTO $filters): Collection
    {
        return OrderQueryBuilder::buildFilteredQuery($filters)
            ->select([
                DB::raw('DATE(order_time) as date'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(order_amount) as revenue'),
                DB::raw('AVG(order_amount) as average_order_value'),
                DB::raw('HOUR(order_time) as hour'),
                DB::raw('COUNT(*) as hour_count')
            ])
            ->groupBy(DB::raw('DATE(order_time)'), DB::raw('HOUR(order_time)'))
            ->orderBy('date')
            ->orderBy('hour')
            ->get();
    }

    public function getTopRestaurantsByRevenue(AnalyticsFiltersDTO $filters, int $limit = 3): Collection
    {
        return OrderQueryBuilder::buildFilteredQuery($filters)
            ->select([
                'restaurant_id',
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(order_amount) as total_revenue'),
                DB::raw('AVG(order_amount) as average_order_value')
            ])
            ->with('restaurant')
            ->groupBy('restaurant_id')
            ->orderBy('total_revenue', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getPeakHours(AnalyticsFiltersDTO $filters): Collection
    {
        return OrderQueryBuilder::buildFilteredQuery($filters)
            ->select([
                DB::raw('HOUR(order_time) as hour'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(order_amount) as revenue')
            ])
            ->groupBy(DB::raw('HOUR(order_time)'))
            ->orderBy('order_count', 'desc')
            ->get();
    }
}
