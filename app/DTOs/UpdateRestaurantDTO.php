<?php

namespace App\DTOs;

class UpdateRestaurantDTO
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $location = null,
        public readonly ?string $cuisine = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            location: $data['location'] ?? null,
            cuisine: $data['cuisine'] ?? null
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'location' => $this->location,
            'cuisine' => $this->cuisine,
        ], fn($value) => $value !== null);
    }
}
