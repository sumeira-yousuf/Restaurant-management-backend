<?php

namespace App\DTOs;

class RestaurantFiltersDTO
{
    public function __construct(
        public readonly ?string $search = null,
        public readonly ?string $location = null,
        public readonly ?string $cuisine = null,
        public readonly ?string $sortBy = null,
        public readonly ?string $sortDirection = 'asc',
        public readonly ?int $page = 1,
        public readonly ?int $perPage = 15
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            search: $data['search'] ?? null,
            location: $data['location'] ?? null,
            cuisine: $data['cuisine'] ?? null,
            sortBy: $data['sort_by'] ?? null,
            sortDirection: $data['sort_direction'] ?? 'asc',
            page: (int) ($data['page'] ?? 1),
            perPage: (int) ($data['per_page'] ?? 15)
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'search' => $this->search,
            'location' => $this->location,
            'cuisine' => $this->cuisine,
            'sort_by' => $this->sortBy,
            'sort_direction' => $this->sortDirection,
            'page' => $this->page,
            'per_page' => $this->perPage,
        ], fn($value) => $value !== null);
    }
}
