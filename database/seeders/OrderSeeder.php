<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;

class OrderSeeder extends Seeder
{
   
    public function run(): void
    {

        $orders = [
            ['id' => 1, 'restaurant_id' => 102, 'order_amount' => 996, 'order_time' => '2025-06-24T15:00:00'],
            ['id' => 2, 'restaurant_id' => 104, 'order_amount' => 980, 'order_time' => '2025-06-25T18:45:00'],
            ['id' => 3, 'restaurant_id' => 103, 'order_amount' => 986, 'order_time' => '2025-06-23T17:00:00'],
            ['id' => 4, 'restaurant_id' => 102, 'order_amount' => 462, 'order_time' => '2025-06-27T17:30:00'],
            ['id' => 5, 'restaurant_id' => 101, 'order_amount' => 702, 'order_time' => '2025-06-26T15:45:00'],
            ['id' => 6, 'restaurant_id' => 104, 'order_amount' => 543, 'order_time' => '2025-06-25T16:15:00'],
            ['id' => 7, 'restaurant_id' => 103, 'order_amount' => 467, 'order_time' => '2025-06-28T17:45:00'],
            ['id' => 8, 'restaurant_id' => 101, 'order_amount' => 695, 'order_time' => '2025-06-26T11:30:00'],
            ['id' => 9, 'restaurant_id' => 103, 'order_amount' => 613, 'order_time' => '2025-06-27T17:45:00'],
            ['id' => 10, 'restaurant_id' => 103, 'order_amount' => 496, 'order_time' => '2025-06-24T20:15:00'],
            ['id' => 11, 'restaurant_id' => 104, 'order_amount' => 392, 'order_time' => '2025-06-28T10:15:00'],
            ['id' => 12, 'restaurant_id' => 104, 'order_amount' => 900, 'order_time' => '2025-06-23T18:15:00'],
            ['id' => 13, 'restaurant_id' => 102, 'order_amount' => 891, 'order_time' => '2025-06-22T19:15:00'],
            ['id' => 14, 'restaurant_id' => 101, 'order_amount' => 363, 'order_time' => '2025-06-27T11:45:00'],
            ['id' => 15, 'restaurant_id' => 102, 'order_amount' => 462, 'order_time' => '2025-06-23T15:45:00'],
            ['id' => 16, 'restaurant_id' => 102, 'order_amount' => 604, 'order_time' => '2025-06-25T22:30:00'],
            ['id' => 17, 'restaurant_id' => 101, 'order_amount' => 440, 'order_time' => '2025-06-28T10:45:00'],
            ['id' => 18, 'restaurant_id' => 101, 'order_amount' => 907, 'order_time' => '2025-06-26T19:45:00'],
            ['id' => 19, 'restaurant_id' => 102, 'order_amount' => 277, 'order_time' => '2025-06-25T16:30:00'],
            ['id' => 20, 'restaurant_id' => 103, 'order_amount' => 401, 'order_time' => '2025-06-25T10:15:00']
        ];

        foreach ($orders as $order) {
            Order::create($order);
        }
    }
}
