<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use App\DTOs\CreateOrderDTO;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use ApiResponse;

    public function __construct(
        private OrderService $orderService
    ) {}

    /**
     * Create a new order for a restaurant
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'restaurant_id' => 'required|integer|exists:restaurants,id',
            'order_amount' => 'required|numeric|min:0',
            'order_time' => 'required|date'
        ]);

        $dto = CreateOrderDTO::fromArray($request->all());

        $order = $this->orderService->createOrder($dto);

        return $this->createdResponse($order, 'Order created successfully');
    }

   
    public function getRestaurantOrders(int $restaurantId, Request $request): JsonResponse
    {
        $filters = \App\DTOs\AnalyticsFiltersDTO::fromArray([
            'restaurant_id' => $restaurantId,
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'min_amount' => $request->get('min_amount'),
            'max_amount' => $request->get('max_amount'),
        ]);

        $orders = $this->orderService->getRestaurantOrders($filters);

        return $this->successWithData($orders);
    }
}
