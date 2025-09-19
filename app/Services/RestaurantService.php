<?php

namespace App\Services;

use App\Models\Restaurant;
use App\DTOs\CreateRestaurantDTO;
use App\DTOs\UpdateRestaurantDTO;
use App\DTOs\RestaurantFiltersDTO;
use App\Repositories\RestaurantRepositoryInterface;
use App\Exceptions\RestaurantNotFoundException;
use App\Exceptions\RestaurantValidationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RestaurantService
{
    public function __construct(
        private RestaurantRepositoryInterface $restaurantRepository
    ) {}

    public function createRestaurant(CreateRestaurantDTO $dto): Restaurant
    {
        
        if (empty(trim($dto->name))) {
            throw new RestaurantValidationException('Restaurant name cannot be empty');
        }


        $existingRestaurant = Restaurant::where('name', $dto->name)->first();
        if ($existingRestaurant) {
            throw new RestaurantValidationException('Restaurant with this name already exists');
        }

        return $this->restaurantRepository->create($dto);
    }

    public function getRestaurant(int $id): Restaurant
    {
        $restaurant = $this->restaurantRepository->findById($id);

        if (!$restaurant) {
            throw new RestaurantNotFoundException();
        }

        return $restaurant;
    }

    public function updateRestaurant(int $id, UpdateRestaurantDTO $dto): Restaurant
    {
        $restaurant = $this->getRestaurant($id);

        // Business logic: If updating name, ensure it's unique
        if ($dto->name && $dto->name !== $restaurant->name) {
            $existingRestaurant = Restaurant::where('name', $dto->name)
                ->where('id', '!=', $id)
                ->first();

            if ($existingRestaurant) {
                throw new RestaurantValidationException('Restaurant with this name already exists');
            }
        }

        return $this->restaurantRepository->update($id, $dto);
    }

    public function deleteRestaurant(int $id): bool
    {
        $restaurant = $this->getRestaurant($id); // Throws RestaurantNotFoundException if not found
        return $this->restaurantRepository->delete($id);
    }

    public function getAllRestaurants(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->restaurantRepository->getAll();
    }

    public function getFilteredRestaurants(RestaurantFiltersDTO $filters): LengthAwarePaginator
    {
        return $this->restaurantRepository->getFiltered($filters);
    }

    public function searchRestaurants(string $query): \Illuminate\Database\Eloquent\Collection
    {
        if (empty(trim($query))) {
            return collect();
        }

        return $this->restaurantRepository->search($query);
    }
}
