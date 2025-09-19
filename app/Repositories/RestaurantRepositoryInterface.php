<?php

namespace App\Repositories;

use App\Models\Restaurant;
use App\DTOs\CreateRestaurantDTO;
use App\DTOs\UpdateRestaurantDTO;
use App\DTOs\RestaurantFiltersDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface RestaurantRepositoryInterface
{
    public function create(CreateRestaurantDTO $dto): Restaurant;
    public function findById(int $id): ?Restaurant;
    public function update(int $id, UpdateRestaurantDTO $dto): ?Restaurant;
    public function delete(int $id): bool;
    public function getAll(): \Illuminate\Database\Eloquent\Collection;
    public function getFiltered(RestaurantFiltersDTO $filters): LengthAwarePaginator;
    public function search(string $query): \Illuminate\Database\Eloquent\Collection;
}
