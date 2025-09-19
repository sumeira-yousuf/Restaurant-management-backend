<?php

namespace App\Transformers;

use Illuminate\Database\Eloquent\Collection;

class AnalyticsTransformer
{
    public function transformDailyTrends(Collection $dailyTrends): array
    {
        return $dailyTrends->groupBy('date')
            ->map(fn($hourlyData) => $this->formatDailyData($hourlyData))
            ->values()
            ->toArray();
    }

    public function transformPeakHours(Collection $peakHours, int $limit = 5): array
    {
        return $peakHours->take($limit)->toArray();
    }

    public function transformSummary(Collection $dailyTrends): array
    {
        $totals = $this->calculateTotals($dailyTrends);
        $insights = $this->calculateInsights($dailyTrends);

        return array_merge($totals, $insights);
    }

    public function transformOverview(array $data): array
    {
        return [
            'total_orders' => $data['total_orders'],
            'total_revenue' => round($data['total_revenue'], 2),
            'average_order_value' => round($data['average_order_value'], 2),
            'top_restaurants' => $data['top_restaurants'],
            'peak_hours' => $this->transformPeakHours($data['peak_hours']),
            'date_range' => $data['date_range']
        ];
    }

    private function formatDailyData(Collection $hourlyData): array
    {
        $totals = $this->calculateTotals($hourlyData);
        $peakHour = $this->findPeakHour($hourlyData);

        return [
            'date' => $hourlyData->first()->date,
            'order_count' => $totals['total_orders'],
            'revenue' => round($totals['total_revenue'], 2),
            'average_order_value' => round($totals['average_order_value'], 2),
            'peak_hour' => $peakHour['hour'],
            'peak_hour_orders' => $peakHour['count']
        ];
    }

    private function calculateTotals(Collection $data): array
    {
        $totalOrders = $data->sum('order_count');
        $totalRevenue = $data->sum('revenue');
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        return [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'average_order_value' => $averageOrderValue
        ];
    }

    private function findPeakHour(Collection $hourlyData): array
    {
        $peakHourData = $hourlyData->sortByDesc('hour_count')->first();

        return [
            'hour' => $peakHourData?->hour,
            'count' => $peakHourData?->hour_count ?? 0
        ];
    }

    private function calculateInsights(Collection $dailyTrends): array
    {
        $mostActiveDay = $this->findMostActiveDay($dailyTrends);
        $mostActiveHour = $this->findMostActiveHour($dailyTrends);

        return [
            'most_active_day' => $mostActiveDay,
            'most_active_hour' => $mostActiveHour
        ];
    }

    private function findMostActiveDay(Collection $dailyTrends): ?string
    {
        return $dailyTrends->groupBy('date')
            ->map(fn($day) => $day->sum('order_count'))
            ->sortDesc()
            ->keys()
            ->first();
    }

    private function findMostActiveHour(Collection $dailyTrends): ?int
    {
        return $dailyTrends->groupBy('hour')
            ->map(fn($hour) => $hour->sum('hour_count'))
            ->sortDesc()
            ->keys()
            ->first();
    }
}
