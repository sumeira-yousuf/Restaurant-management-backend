# Restaurant Orders Analytics - Laravel Backend

A comprehensive analytics dashboard backend for restaurant order management built with Laravel 11, featuring real-time analytics, caching, and a clean modular architecture.

## 📋 Table of Contents

- [Features](#features)
- [Architecture Overview](#architecture-overview)
- [Prerequisites](#prerequisites)
- [Installation & Setup](#installation--setup)
- [Database Setup](#database-setup)
- [API Documentation](#api-documentation)
- [Module Structure](#module-structure)
- [Testing](#testing)
- [Development Workflow](#development-workflow)
- [Troubleshooting](#troubleshooting)

## 🚀 Features

- **Restaurant Management**: CRUD operations for restaurants
- **Order Analytics**: Real-time order trends and insights
- **Performance Optimization**: Intelligent caching with Redis support
- **Modular Architecture**: Clean separation of concerns following SOLID principles
- **RESTful API**: Comprehensive API endpoints with proper error handling
- **Data Transformation**: Consistent data formatting across all endpoints
- **Cache Management**: Advanced caching with invalidation strategies

## 🏗️ Architecture Overview

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Controllers   │    │    Services     │    │  Repositories   │
│                 │    │                 │    │                 │
│ • Restaurant    │───▶│ • Restaurant    │───▶│ • Restaurant    │
│ • Analytics     │    │ • Analytics     │    │ • Order         │
│ • Order         │    │ • Order         │    │ • QueryBuilder  │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │                       │                       │
         ▼                       ▼                       ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Transformers  │    │  Cache Manager  │    │     Models      │
│                 │    │                 │    │                 │
│ • Analytics     │    │ • Cache Keys    │    │ • Restaurant    │
│                 │    │ • TTL Config    │    │ • Order         │
│                 │    │ • Invalidation  │    │                 │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

## 📋 Prerequisites

- **PHP**: 8.2 or higher
- **Composer**: Latest version
- **MySQL**: 8.0 or higher
- **Laravel**: 11.x
- **Node.js**: 18+ (for frontend development)

## 🛠️ Installation & Setup

### 1. Clone and Install Dependencies

```bash
# Clone the repository
git clone <repository-url>
cd LaravelDemo

# Install PHP dependencies
composer install

# Install Node.js dependencies (if frontend exists)
npm install
```

### 2. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 3. Configure Environment Variables

Edit `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_analytics
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Cache Configuration (Optional - for Redis)
CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

## 🗄️ Database Setup

### 1. Create Database

```sql
-- Connect to MySQL
mysql -u root -p

-- Create database
CREATE DATABASE restaurant_analytics CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user (optional)
CREATE USER 'restaurant_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON restaurant_analytics.* TO 'restaurant_user'@'localhost';
FLUSH PRIVILEGES;
```

### 2. Run Migrations

```bash
# Run database migrations
php artisan migrate

# Check migration status
php artisan migrate:status
```

### 3. Seed Database

```bash
# Run database seeders
php artisan db:seed

# Or run specific seeders
php artisan db:seed --class=RestaurantSeeder
php artisan db:seed --class=OrderSeeder
```

### 4. Verify Database

```bash
# Check if tables exist
php artisan tinker
>>> Schema::hasTable('restaurants')
>>> Schema::hasTable('orders')

# Check seeded data
>>> App\Models\Restaurant::count()
>>> App\Models\Order::count()
```

## 📚 API Documentation

### Base URL
```
http://127.0.0.1:8000/api
```

### Authentication
Currently no authentication required. Add middleware as needed.

### Response Format
```json
{
    "success": true,
    "data": {...},
    "message": "Success message"
}
```

### Error Format
```json
{
    "success": false,
    "message": "Error message",
    "errors": {...}
}
```

## 🏢 Module Structure

### Controllers (`app/Http/Controllers/`)

| File | Purpose | Key Methods |
|------|---------|-------------|
| `RestaurantController.php` | Restaurant CRUD operations | `index`, `store`, `show`, `update`, `destroy` |
| `AnalyticsController.php` | Analytics and reporting | `restaurantTrends`, `topRestaurants`, `overview`, `clearCache` |
| `OrderController.php` | Order management | `store`, `getRestaurantOrders` |

### Services (`app/Services/`)

| File | Purpose | Key Methods |
|------|---------|-------------|
| `RestaurantService.php` | Restaurant business logic | `createRestaurant`, `updateRestaurant`, `getFilteredRestaurants` |
| `AnalyticsService.php` | Analytics orchestration | `getRestaurantTrends`, `getTopRestaurantsByRevenue`, `getAnalyticsOverview` |
| `AnalyticsCalculator.php` | Pure calculation logic | `calculateRestaurantTrends`, `calculateTopRestaurants`, `calculateAnalyticsOverview` |
| `OrderService.php` | Order business logic | `createOrder`, `getRestaurantOrders` |
| `CacheManager.php` | Cache management | `getRestaurantTrendsCacheKey`, `rememberRestaurantTrends` |

### Repositories (`app/Repositories/`)

| File | Purpose | Key Methods |
|------|---------|-------------|
| `RestaurantRepository.php` | Restaurant data access | `create`, `findById`, `getFiltered`, `search` |
| `OrderRepository.php` | Order data access | `create`, `getDailyTrends`, `getTopRestaurantsByRevenue` |
| `OrderQueryBuilder.php` | Query building logic | `applyAllFilters`, `applyDateRangeFilter` |

### Models (`app/Models/`)

| File | Purpose | Relationships |
|------|---------|---------------|
| `Restaurant.php` | Restaurant entity | `hasMany(Order::class)` |
| `Order.php` | Order entity | `belongsTo(Restaurant::class)` |

### DTOs (`app/DTOs/`)

| File | Purpose | Properties |
|------|---------|------------|
| `CreateRestaurantDTO.php` | Restaurant creation data | `name`, `location`, `cuisine` |
| `UpdateRestaurantDTO.php` | Restaurant update data | `name?`, `location?`, `cuisine?` |
| `CreateOrderDTO.php` | Order creation data | `restaurantId`, `orderAmount`, `orderTime` |
| `AnalyticsFiltersDTO.php` | Analytics filtering | `restaurantId?`, `startDate?`, `endDate?` |

### Transformers (`app/Transformers/`)

| File | Purpose | Key Methods |
|------|---------|-------------|
| `AnalyticsTransformer.php` | Data transformation | `transformDailyTrends`, `transformSummary` |

## 🧪 Testing

### 1. Start Development Server

```bash
# Start Laravel development server
php artisan serve

# Server will run on http://127.0.0.1:8000
```

### 2. Test API Endpoints

#### Restaurant Management

```bash
# Get all restaurants
curl -X GET "http://127.0.0.1:8000/api/restaurants" \
  -H "Accept: application/json"

# Get specific restaurant
curl -X GET "http://127.0.0.1:8000/api/restaurants/101" \
  -H "Accept: application/json"

# Create new restaurant
curl -X POST "http://127.0.0.1:8000/api/restaurants" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "New Restaurant",
    "location": "New York",
    "cuisine": "American"
  }'

# Update restaurant
curl -X PUT "http://127.0.0.1:8000/api/restaurants/101" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Updated Restaurant Name"
  }'

# Delete restaurant
curl -X DELETE "http://127.0.0.1:8000/api/restaurants/101" \
  -H "Accept: application/json"
```

#### Order Management

```bash
# Create new order
curl -X POST "http://127.0.0.1:8000/api/orders" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "restaurant_id": 101,
    "order_amount": 750.50,
    "order_time": "2025-06-29T16:00:00"
  }'

# Get restaurant orders
curl -X GET "http://127.0.0.1:8000/api/restaurants/101/orders" \
  -H "Accept: application/json"
```

#### Analytics

```bash
# Get analytics overview
curl -X GET "http://127.0.0.1:8000/api/analytics/overview" \
  -H "Accept: application/json"

# Get restaurant trends
curl -X GET "http://127.0.0.1:8000/api/analytics/restaurant/101/trends" \
  -H "Accept: application/json"

# Get top restaurants
curl -X GET "http://127.0.0.1:8000/api/analytics/top-restaurants?limit=5" \
  -H "Accept: application/json"

# Clear cache
curl -X DELETE "http://127.0.0.1:8000/api/analytics/cache?type=all" \
  -H "Accept: application/json"
```

### 3. Run Automated Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test --filter=RestaurantTest

# Run with coverage
php artisan test --coverage
```

## 🔄 Development Workflow

### 1. Daily Development

```bash
# Start development server
php artisan serve

# Watch for changes (if using frontend)
npm run dev

# Check logs
tail -f storage/logs/laravel.log
```

### 2. Database Changes

```bash
# Create new migration
php artisan make:migration create_new_table

# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Reset all migrations
php artisan migrate:reset
```

### 3. Adding New Features

1. **Create Model & Migration**
   ```bash
   php artisan make:model FeatureName -m
   ```

2. **Create Repository Interface & Implementation**
   ```bash
   # Create interface
   touch app/Repositories/FeatureRepositoryInterface.php
   
   # Create implementation
   touch app/Repositories/FeatureRepository.php
   ```

3. **Create Service**
   ```bash
   touch app/Services/FeatureService.php
   ```

4. **Create Controller**
   ```bash
   php artisan make:controller FeatureController
   ```

5. **Add Routes**
   ```php
   // In routes/api.php
   Route::apiResource('features', FeatureController::class);
   ```

6. **Register in Service Provider**
   ```php
   // In app/Providers/AppServiceProvider.php
   $this->app->bind(FeatureRepositoryInterface::class, FeatureRepository::class);
   ```

### 4. Code Quality

```bash
# Run PHP CS Fixer
./vendor/bin/php-cs-fixer fix

# Run PHPStan
./vendor/bin/phpstan analyse

# Run Laravel Pint
./vendor/bin/pint
```

## 🐛 Troubleshooting

### Common Issues

#### 1. Database Connection Issues

```bash
# Check MySQL service
brew services list | grep mysql
brew services start mysql

# Test connection
php artisan tinker
>>> DB::connection()->getPdo();
```

#### 2. Cache Issues

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Clear specific cache
php artisan cache:forget "restaurant_trends_101_*"
```

#### 3. Permission Issues

```bash
# Fix storage permissions
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Fix ownership
sudo chown -R $USER:www-data storage
sudo chown -R $USER:www-data bootstrap/cache
```

#### 4. Composer Issues

```bash
# Clear Composer cache
composer clear-cache

# Reinstall dependencies
rm -rf vendor
composer install
```

### Debug Mode

```bash
# Enable debug mode
# In .env file
APP_DEBUG=true
LOG_LEVEL=debug

# Check logs
tail -f storage/logs/laravel.log
```

## 📊 Performance Optimization

### 1. Database Optimization

```sql
-- Add indexes for better performance
ALTER TABLE orders ADD INDEX idx_restaurant_time (restaurant_id, order_time);
ALTER TABLE orders ADD INDEX idx_order_amount (order_amount);
ALTER TABLE restaurants ADD INDEX idx_location (location);
```

### 2. Cache Optimization

```bash
# Use Redis for better performance
# In .env
CACHE_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

### 3. Query Optimization

- Use `with()` for eager loading
- Implement pagination for large datasets
- Use database indexes strategically
- Monitor slow queries with Laravel Debugbar

## 🔒 Security Considerations

1. **Input Validation**: All inputs are validated using Form Requests
2. **SQL Injection**: Using Eloquent ORM prevents SQL injection
3. **XSS Protection**: Output is properly escaped
4. **CSRF Protection**: Disabled for API routes (as intended)
5. **Rate Limiting**: Add rate limiting middleware as needed

## 📈 Monitoring & Logging

### 1. Application Logs

```bash
# View logs
tail -f storage/logs/laravel.log

# Log specific events
Log::info('Order created', ['order_id' => $order->id]);
```

### 2. Database Monitoring

```bash
# Enable query logging
# In .env
DB_LOG_QUERIES=true

# View slow queries
php artisan db:show --slow
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License.

---

## 📞 Support

For support and questions:
- Create an issue in the repository
- Check the troubleshooting section
- Review Laravel documentation

---

**Happy Coding! 🚀**
