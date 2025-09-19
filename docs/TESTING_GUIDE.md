# Testing Guide - Restaurant Orders Analytics

## 🧪 Testing Overview

This guide provides comprehensive testing instructions for the Restaurant Orders Analytics system, including API testing, database testing, and development workflow testing.

## 📋 Prerequisites

- **PHP**: 8.2 or higher
- **Composer**: Latest version
- **MySQL**: 8.0 or higher
- **Laravel**: 11.x
- **cURL**: For API testing
- **Postman**: Optional, for GUI testing

## 🚀 Quick Start Testing

### 1. Start the Application

```bash
# Start Laravel development server
php artisan serve

# Server will run on http://127.0.0.1:8000
```

### 2. Verify Database Setup

```bash
# Check if migrations are run
php artisan migrate:status

# Run migrations if needed
php artisan migrate

# Seed the database
php artisan db:seed
```

### 3. Test Basic Connectivity

```bash
# Test if server is running
curl -X GET "http://127.0.0.1:8000/api/restaurants" \
  -H "Accept: application/json"
```

## 🔧 API Testing

### 1. Restaurant Management API Tests

#### Test 1: Get All Restaurants

```bash
# Basic request
curl -X GET "http://127.0.0.1:8000/api/restaurants" \
  -H "Accept: application/json"

# With filtering
curl -X GET "http://127.0.0.1:8000/api/restaurants?location=Mumbai&cuisine=Japanese" \
  -H "Accept: application/json"

# With pagination
curl -X GET "http://127.0.0.1:8000/api/restaurants?page=1&per_page=2" \
  -H "Accept: application/json"
```

**Expected Response**:
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 101,
                "name": "Tandoori Treats",
                "location": "Bangalore",
                "cuisine": "North Indian",
                "created_at": "2025-09-19T12:59:50.000000Z",
                "updated_at": "2025-09-19T12:59:50.000000Z"
            }
        ],
        "total": 4
    }
}
```

#### Test 2: Get Single Restaurant

```bash
# Valid restaurant ID
curl -X GET "http://127.0.0.1:8000/api/restaurants/101" \
  -H "Accept: application/json"

# Invalid restaurant ID (should return 404)
curl -X GET "http://127.0.0.1:8000/api/restaurants/999" \
  -H "Accept: application/json"
```

#### Test 3: Create Restaurant

```bash
# Valid restaurant data
curl -X POST "http://127.0.0.1:8000/api/restaurants" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Test Restaurant",
    "location": "Test City",
    "cuisine": "Test Cuisine"
  }'

# Invalid data (should return validation errors)
curl -X POST "http://127.0.0.1:8000/api/restaurants" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "",
    "location": "Test City"
  }'
```

#### Test 4: Update Restaurant

```bash
# Valid update
curl -X PUT "http://127.0.0.1:8000/api/restaurants/101" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Updated Restaurant Name"
  }'

# Partial update
curl -X PUT "http://127.0.0.1:8000/api/restaurants/101" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "location": "Updated Location",
    "cuisine": "Updated Cuisine"
  }'
```

#### Test 5: Delete Restaurant

```bash
# Delete restaurant (this will also delete associated orders)
curl -X DELETE "http://127.0.0.1:8000/api/restaurants/101" \
  -H "Accept: application/json"
```

### 2. Order Management API Tests

#### Test 1: Create Order

```bash
# Valid order
curl -X POST "http://127.0.0.1:8000/api/orders" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "restaurant_id": 101,
    "order_amount": 750.50,
    "order_time": "2025-06-29T16:00:00"
  }'

# Invalid restaurant ID
curl -X POST "http://127.0.0.1:8000/api/orders" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "restaurant_id": 999,
    "order_amount": 750.50,
    "order_time": "2025-06-29T16:00:00"
  }'

# Invalid data
curl -X POST "http://127.0.0.1:8000/api/orders" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "restaurant_id": 101,
    "order_amount": -100,
    "order_time": "invalid-date"
  }'
```

#### Test 2: Get Restaurant Orders

```bash
# Get all orders for restaurant
curl -X GET "http://127.0.0.1:8000/api/restaurants/101/orders" \
  -H "Accept: application/json"

# With date filtering
curl -X GET "http://127.0.0.1:8000/api/restaurants/101/orders?start_date=2025-06-01&end_date=2025-06-30" \
  -H "Accept: application/json"

# With amount filtering
curl -X GET "http://127.0.0.1:8000/api/restaurants/101/orders?min_amount=500&max_amount=1000" \
  -H "Accept: application/json"
```

### 3. Analytics API Tests

#### Test 1: Analytics Overview

```bash
# Basic overview
curl -X GET "http://127.0.0.1:8000/api/analytics/overview" \
  -H "Accept: application/json"

# With date filtering
curl -X GET "http://127.0.0.1:8000/api/analytics/overview?start_date=2025-06-01&end_date=2025-06-30" \
  -H "Accept: application/json"

# With amount filtering
curl -X GET "http://127.0.0.1:8000/api/analytics/overview?min_amount=100&max_amount=1000" \
  -H "Accept: application/json"
```

#### Test 2: Restaurant Trends

```bash
# Get trends for specific restaurant
curl -X GET "http://127.0.0.1:8000/api/analytics/restaurant/101/trends" \
  -H "Accept: application/json"

# With date filtering
curl -X GET "http://127.0.0.1:8000/api/analytics/restaurant/101/trends?start_date=2025-06-01&end_date=2025-06-30" \
  -H "Accept: application/json"

# Invalid restaurant ID
curl -X GET "http://127.0.0.1:8000/api/analytics/restaurant/999/trends" \
  -H "Accept: application/json"
```

#### Test 3: Top Restaurants

```bash
# Get top 3 restaurants
curl -X GET "http://127.0.0.1:8000/api/analytics/top-restaurants" \
  -H "Accept: application/json"

# Get top 5 restaurants
curl -X GET "http://127.0.0.1:8000/api/analytics/top-restaurants?limit=5" \
  -H "Accept: application/json"

# With date filtering
curl -X GET "http://127.0.0.1:8000/api/analytics/top-restaurants?start_date=2025-06-01&limit=3" \
  -H "Accept: application/json"
```

#### Test 4: Cache Management

```bash
# Clear all cache
curl -X DELETE "http://127.0.0.1:8000/api/analytics/cache?type=all" \
  -H "Accept: application/json"

# Clear restaurant trends cache
curl -X DELETE "http://127.0.0.1:8000/api/analytics/cache?type=restaurant_trends&restaurant_id=101" \
  -H "Accept: application/json"

# Clear top restaurants cache
curl -X DELETE "http://127.0.0.1:8000/api/analytics/cache?type=top_restaurants" \
  -H "Accept: application/json"

# Clear overview cache
curl -X DELETE "http://127.0.0.1:8000/api/analytics/cache?type=overview" \
  -H "Accept: application/json"
```

## 🗄️ Database Testing

### 1. Database Connection Test

```bash
# Test database connection
php artisan tinker

# In tinker:
>>> DB::connection()->getPdo();
>>> Schema::hasTable('restaurants');
>>> Schema::hasTable('orders');
>>> App\Models\Restaurant::count();
>>> App\Models\Order::count();
```

### 2. Migration Testing

```bash
# Check migration status
php artisan migrate:status

# Test rollback and re-run
php artisan migrate:rollback
php artisan migrate

# Test fresh migration
php artisan migrate:fresh --seed
```

### 3. Seeder Testing

```bash
# Test individual seeders
php artisan db:seed --class=RestaurantSeeder
php artisan db:seed --class=OrderSeeder

# Test all seeders
php artisan db:seed

# Fresh migration with seeding
php artisan migrate:fresh --seed
```

### 4. Database Query Testing

```bash
# Test complex queries in tinker
php artisan tinker

# In tinker:
>>> $restaurant = App\Models\Restaurant::with('orders')->first();
>>> $restaurant->orders->count();

>>> $orders = App\Models\Order::where('restaurant_id', 101)->get();
>>> $orders->sum('order_amount');

>>> $dailyRevenue = App\Models\Order::selectRaw('DATE(order_time) as date, SUM(order_amount) as revenue')
    ->where('restaurant_id', 101)
    ->groupBy('date')
    ->get();
```

## 🧪 Automated Testing

### 1. Run Laravel Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test --filter=RestaurantTest

# Run with coverage
php artisan test --coverage

# Run tests with verbose output
php artisan test --verbose
```

### 2. Create Test Files

```bash
# Create feature test
php artisan make:test RestaurantTest

# Create unit test
php artisan make:test RestaurantServiceTest --unit

# Create test for specific controller
php artisan make:test AnalyticsControllerTest
```

### 3. Example Test Files

**RestaurantTest.php**:
```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Restaurant;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RestaurantTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_all_restaurants()
    {
        Restaurant::factory()->count(3)->create();

        $response = $this->getJson('/api/restaurants');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'data' => [
                            '*' => ['id', 'name', 'location', 'cuisine']
                        ]
                    ]
                ]);
    }

    public function test_can_create_restaurant()
    {
        $restaurantData = [
            'name' => 'Test Restaurant',
            'location' => 'Test City',
            'cuisine' => 'Test Cuisine'
        ];

        $response = $this->postJson('/api/restaurants', $restaurantData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'data' => ['id', 'name', 'location', 'cuisine'],
                    'message'
                ]);

        $this->assertDatabaseHas('restaurants', $restaurantData);
    }

    public function test_can_get_single_restaurant()
    {
        $restaurant = Restaurant::factory()->create();

        $response = $this->getJson("/api/restaurants/{$restaurant->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'id' => $restaurant->id,
                        'name' => $restaurant->name
                    ]
                ]);
    }

    public function test_can_update_restaurant()
    {
        $restaurant = Restaurant::factory()->create();
        $updateData = ['name' => 'Updated Name'];

        $response = $this->putJson("/api/restaurants/{$restaurant->id}", $updateData);

        $response->assertStatus(200);
        $this->assertDatabaseHas('restaurants', [
            'id' => $restaurant->id,
            'name' => 'Updated Name'
        ]);
    }

    public function test_can_delete_restaurant()
    {
        $restaurant = Restaurant::factory()->create();

        $response = $this->deleteJson("/api/restaurants/{$restaurant->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('restaurants', ['id' => $restaurant->id]);
    }
}
```

**AnalyticsControllerTest.php**:
```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Restaurant;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AnalyticsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_analytics_overview()
    {
        $restaurant = Restaurant::factory()->create();
        Order::factory()->count(5)->create(['restaurant_id' => $restaurant->id]);

        $response = $this->getJson('/api/analytics/overview');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'total_orders',
                        'total_revenue',
                        'average_order_value',
                        'top_restaurants',
                        'peak_hours',
                        'date_range'
                    ]
                ]);
    }

    public function test_can_get_restaurant_trends()
    {
        $restaurant = Restaurant::factory()->create();
        Order::factory()->count(3)->create(['restaurant_id' => $restaurant->id]);

        $response = $this->getJson("/api/analytics/restaurant/{$restaurant->id}/trends");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'restaurant',
                        'daily_trends',
                        'peak_hours',
                        'summary'
                    ]
                ]);
    }

    public function test_can_get_top_restaurants()
    {
        $restaurants = Restaurant::factory()->count(3)->create();
        foreach ($restaurants as $restaurant) {
            Order::factory()->count(2)->create(['restaurant_id' => $restaurant->id]);
        }

        $response = $this->getJson('/api/analytics/top-restaurants');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'restaurant_id',
                            'order_count',
                            'total_revenue',
                            'restaurant'
                        ]
                    ]
                ]);
    }

    public function test_can_clear_cache()
    {
        $response = $this->deleteJson('/api/analytics/cache?type=all');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Cache cleared successfully'
                ]);
    }
}
```

## 🔍 Performance Testing

### 1. Load Testing with cURL

```bash
# Test multiple concurrent requests
for i in {1..10}; do
  curl -X GET "http://127.0.0.1:8000/api/analytics/overview" \
    -H "Accept: application/json" &
done
wait

# Test with different parameters
for i in {1..5}; do
  curl -X GET "http://127.0.0.1:8000/api/restaurants?page=$i" \
    -H "Accept: application/json" &
done
wait
```

### 2. Database Performance Testing

```bash
# Test query performance
php artisan tinker

# In tinker:
>>> $start = microtime(true);
>>> $orders = App\Models\Order::with('restaurant')->get();
>>> $end = microtime(true);
>>> echo "Query time: " . ($end - $start) . " seconds\n";

>>> $start = microtime(true);
>>> $revenue = App\Models\Order::sum('order_amount');
>>> $end = microtime(true);
>>> echo "Sum query time: " . ($end - $start) . " seconds\n";
```

### 3. Memory Usage Testing

```bash
# Test memory usage
php artisan tinker

# In tinker:
>>> $startMemory = memory_get_usage();
>>> $orders = App\Models\Order::all();
>>> $endMemory = memory_get_usage();
>>> echo "Memory used: " . (($endMemory - $startMemory) / 1024 / 1024) . " MB\n";
```

## 🐛 Debugging

### 1. Enable Debug Mode

```bash
# In .env file
APP_DEBUG=true
LOG_LEVEL=debug
```

### 2. Check Logs

```bash
# View application logs
tail -f storage/logs/laravel.log

# View specific log entries
grep "ERROR" storage/logs/laravel.log
grep "Exception" storage/logs/laravel.log
```

### 3. Database Debugging

```bash
# Enable query logging
php artisan tinker

# In tinker:
>>> DB::enableQueryLog();
>>> $restaurants = App\Models\Restaurant::all();
>>> $queries = DB::getQueryLog();
>>> print_r($queries);
```

### 4. API Debugging

```bash
# Test with verbose cURL
curl -v -X GET "http://127.0.0.1:8000/api/restaurants" \
  -H "Accept: application/json"

# Test with response headers
curl -i -X GET "http://127.0.0.1:8000/api/restaurants" \
  -H "Accept: application/json"
```

## 📊 Test Data Management

### 1. Create Test Data

```bash
# Create test restaurants
php artisan tinker

# In tinker:
>>> App\Models\Restaurant::create([
    'name' => 'Test Restaurant 1',
    'location' => 'Test City 1',
    'cuisine' => 'Test Cuisine 1'
]);

>>> App\Models\Restaurant::create([
    'name' => 'Test Restaurant 2',
    'location' => 'Test City 2',
    'cuisine' => 'Test Cuisine 2'
]);
```

### 2. Create Test Orders

```bash
# Create test orders
php artisan tinker

# In tinker:
>>> $restaurant = App\Models\Restaurant::first();
>>> App\Models\Order::create([
    'restaurant_id' => $restaurant->id,
    'order_amount' => 500.00,
    'order_time' => now()
]);

>>> App\Models\Order::create([
    'restaurant_id' => $restaurant->id,
    'order_amount' => 750.50,
    'order_time' => now()->subHours(2)
]);
```

### 3. Clean Test Data

```bash
# Clean all data
php artisan migrate:fresh

# Clean specific tables
php artisan tinker

# In tinker:
>>> App\Models\Order::truncate();
>>> App\Models\Restaurant::truncate();
```

## 🚀 Continuous Integration Testing

### 1. GitHub Actions Example

```yaml
# .github/workflows/tests.yml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    
    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: password
          MYSQL_DATABASE: restaurant_analytics
        ports:
          - 3306:3306
        options: --health-cmd="mysqladmin ping" --health-interval=10s --health-timeout=5s --health-retries=3

    steps:
    - uses: actions/checkout@v2
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.2'
        extensions: mbstring, dom, fileinfo, mysql
        
    - name: Install dependencies
      run: composer install --no-progress --prefer-dist --optimize-autoloader
      
    - name: Copy .env
      run: php -r "file_exists('.env') || copy('.env.example', '.env');"
      
    - name: Generate key
      run: php artisan key:generate
      
    - name: Directory Permissions
      run: chmod -R 777 storage bootstrap/cache
      
    - name: Create Database
      run: |
        mysql --host 127.0.0.1 --port 3306 -uroot -ppassword -e "CREATE DATABASE IF NOT EXISTS restaurant_analytics;"
        
    - name: Execute tests
      run: php artisan test
```

### 2. Local Testing Script

```bash
#!/bin/bash
# test-suite.sh

echo "Starting test suite..."

# Check if server is running
if ! curl -s http://127.0.0.1:8000/api/restaurants > /dev/null; then
    echo "Starting Laravel server..."
    php artisan serve &
    SERVER_PID=$!
    sleep 5
fi

# Run tests
echo "Running database tests..."
php artisan migrate:fresh --seed

echo "Running API tests..."
./test-api-endpoints.sh

echo "Running performance tests..."
./test-performance.sh

echo "Test suite completed!"

# Cleanup
if [ ! -z "$SERVER_PID" ]; then
    kill $SERVER_PID
fi
```

## 📋 Test Checklist

### Pre-Testing Checklist
- [ ] Database is set up and migrated
- [ ] Seeders have been run
- [ ] Laravel server is running
- [ ] All dependencies are installed
- [ ] Environment variables are configured

### API Testing Checklist
- [ ] All GET endpoints return 200 status
- [ ] All POST endpoints create resources
- [ ] All PUT endpoints update resources
- [ ] All DELETE endpoints remove resources
- [ ] Validation errors return 422 status
- [ ] Not found errors return 404 status
- [ ] Response format is consistent

### Database Testing Checklist
- [ ] Migrations run successfully
- [ ] Seeders populate data correctly
- [ ] Foreign key constraints work
- [ ] Indexes are created
- [ ] Queries perform well

### Performance Testing Checklist
- [ ] API responses are under 1 second
- [ ] Database queries are optimized
- [ ] Memory usage is reasonable
- [ ] Cache is working effectively
- [ ] Concurrent requests handle well

---

**Testing Guide Version**: 1.0  
**Last Updated**: September 19, 2025  
**Laravel Version**: 11.x
