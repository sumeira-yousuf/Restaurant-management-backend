<?php

namespace App\Repositories;

use App\DTOs\AnalyticsFiltersDTO;
use Illuminate\Database\Eloquent\Builder;

class OrderQueryBuilder
{
    public static function buildFilteredQuery(AnalyticsFiltersDTO $filters): Builder
    {
        $query = \App\Models\Order::query();

        if ($filters->restaurantId) {
            $query->where('restaurant_id', $filters->restaurantId);
        }

        if ($filters->startDate) {
            $query->whereDate('order_time', '>=', $filters->startDate);
        }

        if ($filters->endDate) {
            $query->whereDate('order_time', '<=', $filters->endDate);
        }

        if ($filters->minAmount) {
            $query->where('order_amount', '>=', $filters->minAmount);
        }

        if ($filters->maxAmount) {
            $query->where('order_amount', '<=', $filters->maxAmount);
        }

        if ($filters->startHour !== null) {
            $query->whereHour('order_time', '>=', $filters->startHour);
        }

        if ($filters->endHour !== null) {
            $query->whereHour('order_time', '<=', $filters->endHour);
        }

        return $query;
    }
}
