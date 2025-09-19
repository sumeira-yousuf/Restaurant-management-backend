<?php

namespace App\Services;

use App\DTOs\CreateOrderDTO;
use App\DTOs\AnalyticsFiltersDTO;
use App\Repositories\OrderRepositoryInterface;
use App\Repositories\RestaurantRepositoryInterface;
use App\Exceptions\RestaurantNotFoundException;
use App\Exceptions\AnalyticsException;
use Illuminate\Database\Eloquent\Collection;

class OrderService
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private RestaurantRepositoryInterface $restaurantRepository
    ) {}

    public function createOrder(CreateOrderDTO $dto): \App\Models\Order
    {
        // Verify restaurant exists
        $restaurant = $this->restaurantRepository->findById($dto->restaurantId);
        if (!$restaurant) {
            throw new RestaurantNotFoundException();
        }

        return $this->orderRepository->create($dto);
    }

    public function getRestaurantOrders(AnalyticsFiltersDTO $filters): Collection
    {
        if (!$filters->restaurantId) {
            throw new AnalyticsException('Restaurant ID is required');
        }

        return $this->orderRepository->getFiltered($filters);
    }

    public function getOrderById(int $id): ?\App\Models\Order
    {
        return $this->orderRepository->findById($id);
    }

    public function getOrdersByRestaurant(int $restaurantId): Collection
    {
        return $this->orderRepository->getByRestaurant($restaurantId);
    }
}
