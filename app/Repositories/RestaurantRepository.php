<?php

namespace App\Repositories;

use App\Models\Restaurant;
use App\DTOs\CreateRestaurantDTO;
use App\DTOs\UpdateRestaurantDTO;
use App\DTOs\RestaurantFiltersDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class RestaurantRepository implements RestaurantRepositoryInterface
{
    public function create(CreateRestaurantDTO $dto): Restaurant
    {
        return Restaurant::create($dto->toArray());
    }

    public function findById(int $id): ?Restaurant
    {
        return Restaurant::find($id);
    }

    public function update(int $id, UpdateRestaurantDTO $dto): ?Restaurant
    {
        $restaurant = $this->findById($id);

        if (!$restaurant) {
            return null;
        }

        $restaurant->update($dto->toArray());
        return $restaurant->fresh();
    }

    public function delete(int $id): bool
    {
        $restaurant = $this->findById($id);

        if (!$restaurant) {
            return false;
        }

        return $restaurant->delete();
    }

    public function getAll(): \Illuminate\Database\Eloquent\Collection
    {
        return Restaurant::all();
    }

    public function getFiltered(RestaurantFiltersDTO $filters): LengthAwarePaginator
    {
        $query = Restaurant::query();

        $this->applySearchFilter($query, $filters->search);
        $this->applyLocationFilter($query, $filters->location);
        $this->applyCuisineFilter($query, $filters->cuisine);
        $this->applySorting($query, $filters->sortBy, $filters->sortDirection);

        return $query->paginate($filters->perPage, ['*'], 'page', $filters->page);
    }

    public function search(string $query): \Illuminate\Database\Eloquent\Collection
    {
        return Restaurant::where(function (Builder $q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('location', 'like', "%{$query}%")
              ->orWhere('cuisine', 'like', "%{$query}%");
        })->get();
    }

    private function applySearchFilter(Builder $query, ?string $search): void
    {
        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('cuisine', 'like', "%{$search}%");
            });
        }
    }

    private function applyLocationFilter(Builder $query, ?string $location): void
    {
        if ($location) {
            $query->where('location', $location);
        }
    }

    private function applyCuisineFilter(Builder $query, ?string $cuisine): void
    {
        if ($cuisine) {
            $query->where('cuisine', $cuisine);
        }
    }

    private function applySorting(Builder $query, ?string $sortBy, string $sortDirection): void
    {
        if ($sortBy) {
            $query->orderBy($sortBy, $sortDirection);
        } else {
            $query->orderBy('name', 'asc');
        }
    }
}
