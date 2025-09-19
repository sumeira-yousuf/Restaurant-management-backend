<?php

namespace App\DTOs;

class AnalyticsFiltersDTO
{
    public function __construct(
        public readonly ?int $restaurantId = null,
        public readonly ?string $startDate = null,
        public readonly ?string $endDate = null,
        public readonly ?float $minAmount = null,
        public readonly ?float $maxAmount = null,
        public readonly ?int $startHour = null,
        public readonly ?int $endHour = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            restaurantId: isset($data['restaurant_id']) ? (int) $data['restaurant_id'] : null,
            startDate: $data['start_date'] ?? null,
            endDate: $data['end_date'] ?? null,
            minAmount: isset($data['min_amount']) ? (float) $data['min_amount'] : null,
            maxAmount: isset($data['max_amount']) ? (float) $data['max_amount'] : null,
            startHour: isset($data['start_hour']) ? (int) $data['start_hour'] : null,
            endHour: isset($data['end_hour']) ? (int) $data['end_hour'] : null
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'restaurant_id' => $this->restaurantId,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'min_amount' => $this->minAmount,
            'max_amount' => $this->maxAmount,
            'start_hour' => $this->startHour,
            'end_hour' => $this->endHour,
        ], fn($value) => $value !== null);
    }
}
