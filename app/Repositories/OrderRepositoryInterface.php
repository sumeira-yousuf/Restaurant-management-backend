<?php

namespace App\Repositories;

use App\Models\Order;
use App\DTOs\CreateOrderDTO;
use App\DTOs\AnalyticsFiltersDTO;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface
{
    public function create(CreateOrderDTO $dto): Order;
    public function findById(int $id): ?Order;
    public function getByRestaurant(int $restaurantId): Collection;
    public function getFiltered(AnalyticsFiltersDTO $filters): Collection;
    public function getDailyTrends(AnalyticsFiltersDTO $filters): Collection;
    public function getTopRestaurantsByRevenue(AnalyticsFiltersDTO $filters, int $limit = 3): Collection;
    public function getPeakHours(AnalyticsFiltersDTO $filters): Collection;
}
