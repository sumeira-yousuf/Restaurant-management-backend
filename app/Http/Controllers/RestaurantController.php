<?php

namespace App\Http\Controllers;

use App\Services\RestaurantService;
use App\DTOs\CreateRestaurantDTO;
use App\DTOs\UpdateRestaurantDTO;
use App\DTOs\RestaurantFiltersDTO;
use App\Http\Requests\CreateRestaurantRequest;
use App\Http\Requests\UpdateRestaurantRequest;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    use ApiResponse;

    public function __construct(
        private RestaurantService $restaurantService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = RestaurantFiltersDTO::fromArray($request->all());

        if ($request->has('search')) {
            $restaurants = $this->restaurantService->searchRestaurants($filters->search);
            return $this->successWithData($restaurants);
        }

        $restaurants = $this->restaurantService->getFilteredRestaurants($filters);
        return $this->successWithData($restaurants);
    }

    public function show(int $id): JsonResponse
    {
        return $this->successWithData(
            $this->restaurantService->getRestaurant($id)
        );
    }

    public function store(CreateRestaurantRequest $request): JsonResponse
    {
        $dto = CreateRestaurantDTO::fromArray($request->validated());
        $restaurant = $this->restaurantService->createRestaurant($dto);

        return $this->createdResponse($restaurant, 'Restaurant created successfully');
    }

    public function update(UpdateRestaurantRequest $request, int $id): JsonResponse
    {
        $dto = UpdateRestaurantDTO::fromArray($request->validated());
        $restaurant = $this->restaurantService->updateRestaurant($id, $dto);

        return $this->updatedResponse($restaurant, 'Restaurant updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->restaurantService->deleteRestaurant($id);

        return $this->deletedResponse('Restaurant deleted successfully');
    }
}
