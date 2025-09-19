<?php

namespace App\DTOs;

class CreateOrderDTO
{
    public function __construct(
        public readonly int $restaurantId,
        public readonly float $orderAmount,
        public readonly string $orderTime
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            restaurantId: $data['restaurant_id'],
            orderAmount: $data['order_amount'],
            orderTime: $data['order_time']
        );
    }

    public function toArray(): array
    {
        return [
            'restaurant_id' => $this->restaurantId,
            'order_amount' => $this->orderAmount,
            'order_time' => $this->orderTime,
        ];
    }
}
