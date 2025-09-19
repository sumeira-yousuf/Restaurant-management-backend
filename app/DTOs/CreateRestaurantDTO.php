<?php

namespace App\DTOs;

class CreateRestaurantDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $location,
        public readonly string $cuisine
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            location: $data['location'],
            cuisine: $data['cuisine']
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'location' => $this->location,
            'cuisine' => $this->cuisine,
        ];
    }
}
