# Database Documentation - Restaurant Orders Analytics

## 📊 Database Overview

The Restaurant Orders Analytics system uses **MySQL 8.0+** as the primary database with a well-designed schema optimized for analytics queries and performance.

## 🗄️ Database Schema

### 1. Database Information

- **Database Name**: `restaurant_analytics`
- **Character Set**: `utf8mb4`
- **Collation**: `utf8mb4_unicode_ci`
- **Engine**: `InnoDB`
- **Version**: MySQL 8.0+

### 2. Tables Overview

| Table Name | Purpose | Records | Key Features |
|------------|---------|---------|--------------|
| `restaurants` | Restaurant information | ~4-1000+ | Name, location, cuisine |
| `orders` | Order transactions | ~200-10000+ | Amount, timestamp, restaurant link |
| `migrations` | Schema versioning | System | Laravel migrations |
| `failed_jobs` | Queue failures | System | Laravel queue system |

## 🏢 Restaurants Table

### Table Structure

```sql
CREATE TABLE restaurants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    cuisine VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Column Details

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique restaurant identifier |
| `name` | VARCHAR(255) | NOT NULL | Restaurant name |
| `location` | VARCHAR(255) | NOT NULL | Restaurant location/city |
| `cuisine` | VARCHAR(255) | NOT NULL | Type of cuisine |
| `created_at` | TIMESTAMP | NULL | Record creation timestamp |
| `updated_at` | TIMESTAMP | NULL | Record last update timestamp |

### Indexes

```sql
-- Location index for filtering by location
CREATE INDEX idx_restaurants_location ON restaurants(location);

-- Cuisine index for filtering by cuisine type
CREATE INDEX idx_restaurants_cuisine ON restaurants(cuisine);

-- Composite index for location + cuisine queries
CREATE INDEX idx_restaurants_location_cuisine ON restaurants(location, cuisine);
```

### Sample Data

```sql
INSERT INTO restaurants (id, name, location, cuisine, created_at, updated_at) VALUES
(101, 'Tandoori Treats', 'Bangalore', 'North Indian', NOW(), NOW()),
(102, 'Sushi Bay', 'Mumbai', 'Japanese', NOW(), NOW()),
(103, 'Pasta Palace', 'Delhi', 'Italian', NOW(), NOW()),
(104, 'Burger Hub', 'Hyderabad', 'American', NOW(), NOW());
```

## 📦 Orders Table

### Table Structure

```sql
CREATE TABLE orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    restaurant_id BIGINT UNSIGNED NOT NULL,
    order_amount DECIMAL(10,2) NOT NULL,
    order_time TIMESTAMP NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Column Details

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique order identifier |
| `restaurant_id` | BIGINT UNSIGNED | NOT NULL, FOREIGN KEY | Reference to restaurants table |
| `order_amount` | DECIMAL(10,2) | NOT NULL | Order amount (max 99,999,999.99) |
| `order_time` | TIMESTAMP | NOT NULL | When the order was placed |
| `created_at` | TIMESTAMP | NULL | Record creation timestamp |
| `updated_at` | TIMESTAMP | NULL | Record last update timestamp |

### Foreign Key Constraints

```sql
-- Foreign key constraint
ALTER TABLE orders 
ADD CONSTRAINT fk_orders_restaurant_id 
FOREIGN KEY (restaurant_id) 
REFERENCES restaurants(id) 
ON DELETE CASCADE;
```

### Indexes

```sql
-- Restaurant ID index for filtering by restaurant
CREATE INDEX idx_orders_restaurant_id ON orders(restaurant_id);

-- Order time index for time-based queries
CREATE INDEX idx_orders_order_time ON orders(order_time);

-- Order amount index for amount-based filtering
CREATE INDEX idx_orders_order_amount ON orders(order_amount);

-- Composite index for restaurant + time queries (most common)
CREATE INDEX idx_orders_restaurant_time ON orders(restaurant_id, order_time);

-- Composite index for time + amount queries
CREATE INDEX idx_orders_time_amount ON orders(order_time, order_amount);

-- Covering index for analytics queries
CREATE INDEX idx_orders_analytics ON orders(restaurant_id, order_time, order_amount);
```

### Sample Data

```sql
INSERT INTO orders (id, restaurant_id, order_amount, order_time, created_at, updated_at) VALUES
(1, 102, 996.00, '2025-06-24 15:00:00', NOW(), NOW()),
(2, 104, 980.00, '2025-06-25 18:45:00', NOW(), NOW()),
(3, 103, 986.00, '2025-06-23 17:00:00', NOW(), NOW()),
(4, 102, 462.00, '2025-06-27 17:30:00', NOW(), NOW()),
(5, 101, 702.00, '2025-06-26 15:45:00', NOW(), NOW());
```

## 🔧 Database Migrations

### 1. Migration Files

| Migration File | Purpose | Description |
|----------------|---------|-------------|
| `create_restaurants_table.php` | Create restaurants table | Initial restaurant schema |
| `create_orders_table.php` | Create orders table | Initial orders schema with foreign key |

### 2. Migration Commands

```bash
# Run all migrations
php artisan migrate

# Run specific migration
php artisan migrate --path=database/migrations/2025_09_19_124859_create_restaurants_table.php

# Rollback last migration
php artisan migrate:rollback

# Rollback all migrations
php artisan migrate:reset

# Check migration status
php artisan migrate:status

# Fresh migration (drop and recreate)
php artisan migrate:fresh
```

### 3. Migration Content

**Restaurants Migration**:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->string('cuisine');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('location');
            $table->index('cuisine');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
```

**Orders Migration**:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->onDelete('cascade');
            $table->decimal('order_amount', 10, 2);
            $table->timestamp('order_time');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('restaurant_id');
            $table->index('order_time');
            $table->index('order_amount');
            $table->index(['restaurant_id', 'order_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
```

## 🌱 Database Seeders

### 1. Seeder Files

| Seeder File | Purpose | Records |
|-------------|---------|---------|
| `RestaurantSeeder.php` | Populate restaurants | 4 restaurants |
| `OrderSeeder.php` | Populate orders | 200 orders |
| `DatabaseSeeder.php` | Run all seeders | Orchestrator |

### 2. Seeder Commands

```bash
# Run all seeders
php artisan db:seed

# Run specific seeder
php artisan db:seed --class=RestaurantSeeder

# Fresh migration with seeding
php artisan migrate:fresh --seed

# Run seeders without migration
php artisan db:seed --class=OrderSeeder
```

### 3. Seeder Content

**RestaurantSeeder**:
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = [
            ['name' => 'Tandoori Treats', 'location' => 'Bangalore', 'cuisine' => 'North Indian'],
            ['name' => 'Sushi Bay', 'location' => 'Mumbai', 'cuisine' => 'Japanese'],
            ['name' => 'Pasta Palace', 'location' => 'Delhi', 'cuisine' => 'Italian'],
            ['name' => 'Burger Hub', 'location' => 'Hyderabad', 'cuisine' => 'American'],
        ];

        foreach ($restaurants as $restaurant) {
            Restaurant::create($restaurant);
        }
    }
}
```

**OrderSeeder**:
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [];
        $restaurantIds = [101, 102, 103, 104];
        $startDate = Carbon::now()->subDays(7);
        
        for ($i = 0; $i < 200; $i++) {
            $orders[] = [
                'restaurant_id' => $restaurantIds[array_rand($restaurantIds)],
                'order_amount' => rand(200, 1000),
                'order_time' => $startDate->copy()->addHours(rand(0, 168)),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        Order::insert($orders);
    }
}
```

## 📈 Performance Optimization

### 1. Query Optimization

**Common Query Patterns**:
```sql
-- Restaurant filtering by location and cuisine
SELECT * FROM restaurants 
WHERE location = 'Mumbai' AND cuisine = 'Japanese';

-- Orders for specific restaurant in date range
SELECT * FROM orders 
WHERE restaurant_id = 101 
AND order_time BETWEEN '2025-06-01' AND '2025-06-30';

-- Daily revenue aggregation
SELECT 
    DATE(order_time) as date,
    COUNT(*) as order_count,
    SUM(order_amount) as revenue
FROM orders 
WHERE restaurant_id = 101
GROUP BY DATE(order_time);
```

**Optimized Queries**:
```sql
-- Use covering index for analytics
SELECT restaurant_id, order_time, order_amount 
FROM orders 
WHERE restaurant_id = 101 
AND order_time >= '2025-06-01' 
AND order_time <= '2025-06-30';

-- Use composite index for filtering
SELECT * FROM restaurants 
WHERE location = 'Mumbai' AND cuisine = 'Japanese';
```

### 2. Index Usage Analysis

**Check Index Usage**:
```sql
-- Show index usage statistics
SHOW INDEX FROM orders;

-- Analyze query execution plan
EXPLAIN SELECT * FROM orders WHERE restaurant_id = 101 AND order_time >= '2025-06-01';

-- Check slow query log
SHOW VARIABLES LIKE 'slow_query_log';
SHOW VARIABLES LIKE 'long_query_time';
```

### 3. Database Configuration

**MySQL Configuration**:
```ini
# my.cnf or my.ini
[mysqld]
# Performance settings
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 2
query_cache_size = 64M
query_cache_type = 1

# Slow query logging
slow_query_log = 1
long_query_time = 2
slow_query_log_file = /var/log/mysql/slow.log

# Connection settings
max_connections = 200
max_connect_errors = 1000
```

## 🔍 Database Monitoring

### 1. Performance Monitoring

**Query Performance**:
```sql
-- Show process list
SHOW PROCESSLIST;

-- Show current queries
SELECT * FROM information_schema.processlist 
WHERE command != 'Sleep';

-- Show table status
SHOW TABLE STATUS LIKE 'orders';

-- Show index cardinality
SELECT 
    TABLE_NAME,
    INDEX_NAME,
    CARDINALITY
FROM information_schema.STATISTICS 
WHERE TABLE_SCHEMA = 'restaurant_analytics';
```

**Database Size Monitoring**:
```sql
-- Database size
SELECT 
    table_schema AS 'Database',
    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'Size (MB)'
FROM information_schema.tables 
WHERE table_schema = 'restaurant_analytics'
GROUP BY table_schema;

-- Table sizes
SELECT 
    table_name AS 'Table',
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size (MB)'
FROM information_schema.tables 
WHERE table_schema = 'restaurant_analytics'
ORDER BY (data_length + index_length) DESC;
```

### 2. Health Checks

**Database Health**:
```sql
-- Check table integrity
CHECK TABLE restaurants, orders;

-- Analyze tables for optimization
ANALYZE TABLE restaurants, orders;

-- Optimize tables
OPTIMIZE TABLE restaurants, orders;
```

## 🛠️ Database Maintenance

### 1. Regular Maintenance Tasks

**Daily Tasks**:
```bash
# Check database status
mysql -u root -p -e "SHOW STATUS LIKE 'Uptime';"

# Check slow queries
tail -f /var/log/mysql/slow.log

# Monitor disk space
df -h
```

**Weekly Tasks**:
```bash
# Optimize tables
mysql -u root -p restaurant_analytics -e "OPTIMIZE TABLE restaurants, orders;"

# Analyze tables
mysql -u root -p restaurant_analytics -e "ANALYZE TABLE restaurants, orders;"

# Check for table corruption
mysql -u root -p restaurant_analytics -e "CHECK TABLE restaurants, orders;"
```

**Monthly Tasks**:
```bash
# Update table statistics
mysql -u root -p restaurant_analytics -e "ANALYZE TABLE restaurants, orders;"

# Review slow query log
grep "Query_time" /var/log/mysql/slow.log | sort -nr | head -20

# Check index usage
mysql -u root -p restaurant_analytics -e "SHOW INDEX FROM orders;"
```

### 2. Backup Strategy

**Database Backup**:
```bash
# Full database backup
mysqldump -u root -p restaurant_analytics > backup_$(date +%Y%m%d_%H%M%S).sql

# Backup with compression
mysqldump -u root -p restaurant_analytics | gzip > backup_$(date +%Y%m%d_%H%M%S).sql.gz

# Backup specific tables
mysqldump -u root -p restaurant_analytics restaurants orders > tables_backup.sql
```

**Restore Database**:
```bash
# Restore from backup
mysql -u root -p restaurant_analytics < backup_20250919_120000.sql

# Restore from compressed backup
gunzip < backup_20250919_120000.sql.gz | mysql -u root -p restaurant_analytics
```

## 🔒 Security Considerations

### 1. Database Security

**User Permissions**:
```sql
-- Create application user with limited permissions
CREATE USER 'restaurant_app'@'localhost' IDENTIFIED BY 'secure_password';

-- Grant necessary permissions
GRANT SELECT, INSERT, UPDATE, DELETE ON restaurant_analytics.* TO 'restaurant_app'@'localhost';

-- Grant index permissions for maintenance
GRANT INDEX ON restaurant_analytics.* TO 'restaurant_app'@'localhost';

-- Flush privileges
FLUSH PRIVILEGES;
```

**Connection Security**:
```php
// In .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_analytics
DB_USERNAME=restaurant_app
DB_PASSWORD=secure_password
DB_SOCKET=
DB_SSLMODE=
```

### 2. Data Protection

**Sensitive Data**:
- No sensitive customer data stored
- Order amounts are financial data (consider encryption)
- Timestamps for audit trails
- Foreign key constraints for data integrity

**Access Control**:
- Application-level access control
- Database user with minimal permissions
- Regular security audits
- Monitor database access logs

## 📊 Analytics Queries

### 1. Common Analytics Queries

**Daily Revenue by Restaurant**:
```sql
SELECT 
    r.name as restaurant_name,
    DATE(o.order_time) as date,
    COUNT(*) as order_count,
    SUM(o.order_amount) as total_revenue,
    AVG(o.order_amount) as average_order_value
FROM orders o
JOIN restaurants r ON o.restaurant_id = r.id
WHERE o.order_time >= '2025-06-01'
GROUP BY r.id, DATE(o.order_time)
ORDER BY date DESC, total_revenue DESC;
```

**Peak Hours Analysis**:
```sql
SELECT 
    HOUR(order_time) as hour,
    COUNT(*) as order_count,
    SUM(order_amount) as revenue,
    AVG(order_amount) as average_order_value
FROM orders
WHERE order_time >= '2025-06-01'
GROUP BY HOUR(order_time)
ORDER BY order_count DESC;
```

**Top Restaurants by Revenue**:
```sql
SELECT 
    r.name as restaurant_name,
    r.location,
    r.cuisine,
    COUNT(*) as total_orders,
    SUM(o.order_amount) as total_revenue,
    AVG(o.order_amount) as average_order_value
FROM orders o
JOIN restaurants r ON o.restaurant_id = r.id
WHERE o.order_time >= '2025-06-01'
GROUP BY r.id, r.name, r.location, r.cuisine
ORDER BY total_revenue DESC
LIMIT 10;
```

### 2. Performance Queries

**Query Execution Time**:
```sql
-- Enable query profiling
SET profiling = 1;

-- Run your query
SELECT * FROM orders WHERE restaurant_id = 101;

-- Show profiling results
SHOW PROFILES;
SHOW PROFILE FOR QUERY 1;
```

**Index Usage Analysis**:
```sql
-- Check if indexes are being used
EXPLAIN SELECT * FROM orders WHERE restaurant_id = 101 AND order_time >= '2025-06-01';

-- Check index cardinality
SELECT 
    INDEX_NAME,
    CARDINALITY,
    COLUMN_NAME
FROM information_schema.STATISTICS 
WHERE TABLE_SCHEMA = 'restaurant_analytics' 
AND TABLE_NAME = 'orders';
```

---

**Database Version**: 1.0  
**Last Updated**: September 19, 2025  
**MySQL Version**: 8.0+  
**Laravel Version**: 11.x
