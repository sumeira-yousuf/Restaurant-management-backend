# Architecture Documentation - Restaurant Orders Analytics

## 🏗️ System Architecture Overview

The Restaurant Orders Analytics system follows a **Clean Architecture** pattern with clear separation of concerns, implementing SOLID principles and Domain-Driven Design (DDD) concepts.

## 📐 Architectural Layers

```
┌─────────────────────────────────────────────────────────────┐
│                    PRESENTATION LAYER                       │
├─────────────────────────────────────────────────────────────┤
│  Controllers  │  Middleware  │  Requests  │  Responses     │
│  • Restaurant │  • API       │  • Create  │  • JSON        │
│  • Analytics  │  • Exception │  • Update  │  • Error       │
│  • Order      │  • CORS      │  • Filter  │  • Success     │
└─────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────┐
│                    APPLICATION LAYER                        │
├─────────────────────────────────────────────────────────────┤
│  Services     │  DTOs        │  Transformers │  Constants   │
│  • Restaurant │  • Create    │  • Analytics  │  • Analytics │
│  • Analytics  │  • Update    │  • Data       │  • Cache     │
│  • Order      │  • Filter    │  • Format     │  • Defaults  │
│  • Cache      │  • Validation│  • Transform  │              │
└─────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────┐
│                     DOMAIN LAYER                            │
├─────────────────────────────────────────────────────────────┤
│  Models       │  Exceptions  │  Interfaces  │  Value Objects│
│  • Restaurant │  • Not Found │  • Repository│  • Business   │
│  • Order      │  • Validation│  • Service   │  • Rules      │
│  • Relations  │  • Analytics │  • Cache     │  • Logic      │
└─────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────┐
│                  INFRASTRUCTURE LAYER                       │
├─────────────────────────────────────────────────────────────┤
│  Repositories │  Query       │  Cache       │  Database     │
│  • Restaurant │  • Builder   │  • Manager   │  • MySQL      │
│  • Order      │  • Filters   │  • Redis     │  • Migrations │
│  • Database   │  • Complex   │  • TTL       │  • Seeders    │
│  • Operations │  • Queries   │  • Keys      │  • Indexes    │
└─────────────────────────────────────────────────────────────┘
```

## 🧩 Component Architecture

### 1. Controllers Layer

**Purpose**: Handle HTTP requests and responses, coordinate between services.

**Files**:
- `RestaurantController.php` - Restaurant CRUD operations
- `AnalyticsController.php` - Analytics and reporting endpoints
- `OrderController.php` - Order management operations

**Responsibilities**:
- Request validation using Form Requests
- Service orchestration
- Response formatting using ApiResponse trait
- Error handling delegation

**Key Patterns**:
- **Single Responsibility**: Each controller handles one domain
- **Dependency Injection**: Services injected via constructor
- **Trait Usage**: ApiResponse trait for consistent responses

### 2. Services Layer

**Purpose**: Business logic implementation and service orchestration.

#### Core Services

**AnalyticsService.php**
- **Purpose**: Main analytics orchestrator
- **Responsibilities**:
  - Cache management coordination
  - Service delegation
  - High-level analytics operations
- **Dependencies**: AnalyticsCalculator, CacheManager

**AnalyticsCalculator.php**
- **Purpose**: Pure calculation logic
- **Responsibilities**:
  - Data aggregation
  - Trend calculations
  - Statistical analysis
- **Dependencies**: OrderRepository, RestaurantRepository, AnalyticsTransformer

**RestaurantService.php**
- **Purpose**: Restaurant business logic
- **Responsibilities**:
  - Restaurant validation
  - Business rules enforcement
  - Data transformation
- **Dependencies**: RestaurantRepository

**OrderService.php**
- **Purpose**: Order business logic
- **Responsibilities**:
  - Order validation
  - Restaurant existence checks
  - Order processing
- **Dependencies**: OrderRepository, RestaurantRepository

**CacheManager.php**
- **Purpose**: Centralized cache management
- **Responsibilities**:
  - Cache key generation
  - TTL management
  - Cache invalidation
- **Dependencies**: Laravel Cache facade

### 3. Repository Layer

**Purpose**: Data access abstraction and database operations.

#### Repository Pattern Implementation

**RestaurantRepository.php**
- **Purpose**: Restaurant data access
- **Methods**:
  - `create()` - Create new restaurant
  - `findById()` - Find restaurant by ID
  - `update()` - Update restaurant
  - `delete()` - Delete restaurant
  - `getFiltered()` - Get filtered restaurants with pagination
  - `search()` - Search restaurants

**OrderRepository.php**
- **Purpose**: Order data access
- **Methods**:
  - `create()` - Create new order
  - `findById()` - Find order by ID
  - `getByRestaurant()` - Get orders for restaurant
  - `getFiltered()` - Get filtered orders
  - `getDailyTrends()` - Get daily trend data
  - `getTopRestaurantsByRevenue()` - Get top restaurants
  - `getPeakHours()` - Get peak hour data

**OrderQueryBuilder.php**
- **Purpose**: Complex query building
- **Methods**:
  - `applyAllFilters()` - Apply all available filters
  - `applyRestaurantIdFilter()` - Filter by restaurant
  - `applyDateRangeFilter()` - Filter by date range
  - `applyAmountRangeFilter()` - Filter by amount range
  - `applyHourRangeFilter()` - Filter by hour range

### 4. Data Transfer Objects (DTOs)

**Purpose**: Type-safe data transfer between layers.

**CreateRestaurantDTO.php**
```php
class CreateRestaurantDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $location,
        public readonly string $cuisine
    ) {}
}
```

**AnalyticsFiltersDTO.php**
```php
class AnalyticsFiltersDTO
{
    public function __construct(
        public readonly ?int $restaurantId = null,
        public readonly ?string $startDate = null,
        public readonly ?string $endDate = null,
        public readonly ?float $minAmount = null,
        public readonly ?float $maxAmount = null,
        public readonly ?int $startHour = null,
        public readonly ?int $endHour = null
    ) {}
}
```

### 5. Transformers

**Purpose**: Data transformation and formatting.

**AnalyticsTransformer.php**
- **Purpose**: Transform raw data into presentation format
- **Methods**:
  - `transformDailyTrends()` - Format daily trends data
  - `transformPeakHours()` - Format peak hours data
  - `transformSummary()` - Format summary statistics
  - `transformOverview()` - Format overview data

### 6. Models

**Purpose**: Domain entities and database relationships.

**Restaurant.php**
```php
class Restaurant extends Model
{
    protected $fillable = ['name', 'location', 'cuisine'];
    
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
```

**Order.php**
```php
class Order extends Model
{
    protected $fillable = ['restaurant_id', 'order_amount', 'order_time'];
    
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
}
```

## 🔄 Data Flow Architecture

### 1. Request Processing Flow

```
HTTP Request
    ↓
Middleware (CORS, Exception Handling)
    ↓
Controller (Validation, Orchestration)
    ↓
Service (Business Logic)
    ↓
Repository (Data Access)
    ↓
Database (MySQL)
    ↓
Model (Entity Mapping)
    ↓
Repository (Data Return)
    ↓
Service (Business Processing)
    ↓
Transformer (Data Formatting)
    ↓
Controller (Response Formatting)
    ↓
HTTP Response
```

### 2. Analytics Data Flow

```
Analytics Request
    ↓
AnalyticsController
    ↓
AnalyticsService (Cache Check)
    ↓
AnalyticsCalculator (Data Processing)
    ↓
OrderRepository (Data Retrieval)
    ↓
OrderQueryBuilder (Query Construction)
    ↓
Database (Complex Queries)
    ↓
AnalyticsTransformer (Data Formatting)
    ↓
CacheManager (Cache Storage)
    ↓
AnalyticsService (Response)
    ↓
AnalyticsController (JSON Response)
```

## 🎯 Design Patterns Implemented

### 1. Repository Pattern
- **Purpose**: Abstract data access layer
- **Implementation**: Interface + Concrete implementation
- **Benefits**: Testability, flexibility, separation of concerns

### 2. Service Layer Pattern
- **Purpose**: Encapsulate business logic
- **Implementation**: Service classes with dependency injection
- **Benefits**: Reusability, maintainability, single responsibility

### 3. Data Transfer Object (DTO) Pattern
- **Purpose**: Type-safe data transfer
- **Implementation**: Immutable objects with readonly properties
- **Benefits**: Type safety, validation, clear contracts

### 4. Strategy Pattern
- **Purpose**: Algorithm selection at runtime
- **Implementation**: Different query builders for different filters
- **Benefits**: Flexibility, extensibility

### 5. Factory Pattern
- **Purpose**: Object creation
- **Implementation**: DTO factory methods
- **Benefits**: Encapsulation, consistency

### 6. Observer Pattern
- **Purpose**: Event handling
- **Implementation**: Laravel events and listeners
- **Benefits**: Loose coupling, extensibility

## 🏛️ SOLID Principles Implementation

### 1. Single Responsibility Principle (SRP)
- **Controllers**: Handle HTTP requests only
- **Services**: Handle business logic only
- **Repositories**: Handle data access only
- **Transformers**: Handle data transformation only

### 2. Open/Closed Principle (OCP)
- **Repository Interfaces**: Open for extension, closed for modification
- **Service Classes**: Extensible through inheritance
- **Query Builders**: Extensible filter strategies

### 3. Liskov Substitution Principle (LSP)
- **Repository Implementations**: Interchangeable through interfaces
- **Service Implementations**: Can be substituted without breaking functionality

### 4. Interface Segregation Principle (ISP)
- **Focused Interfaces**: Each interface has specific responsibilities
- **Repository Interfaces**: Separate interfaces for different data operations

### 5. Dependency Inversion Principle (DIP)
- **Dependency Injection**: High-level modules depend on abstractions
- **Service Provider**: Binds interfaces to implementations
- **Constructor Injection**: Dependencies injected via constructors

## 🗄️ Database Architecture

### 1. Table Structure

**restaurants**
```sql
CREATE TABLE restaurants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    cuisine VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_location (location),
    INDEX idx_cuisine (cuisine)
);
```

**orders**
```sql
CREATE TABLE orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    restaurant_id BIGINT UNSIGNED NOT NULL,
    order_amount DECIMAL(10,2) NOT NULL,
    order_time TIMESTAMP NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    INDEX idx_restaurant_id (restaurant_id),
    INDEX idx_order_time (order_time),
    INDEX idx_order_amount (order_amount),
    INDEX idx_restaurant_time (restaurant_id, order_time)
);
```

### 2. Indexing Strategy

**Primary Indexes**:
- Primary keys on all tables
- Foreign key indexes for relationships

**Performance Indexes**:
- Composite indexes for common query patterns
- Single column indexes for filter operations
- Covering indexes for analytics queries

### 3. Data Relationships

**One-to-Many**: Restaurant → Orders
- One restaurant can have many orders
- Orders belong to one restaurant
- Cascade delete when restaurant is deleted

## 🚀 Performance Architecture

### 1. Caching Strategy

**Multi-Level Caching**:
- **Application Level**: Laravel cache for computed results
- **Query Level**: Database query result caching
- **HTTP Level**: Response caching (future implementation)

**Cache Keys**:
```php
'restaurant_trends_{restaurantId}_{filterHash}'
'top_restaurants_{filterHash}_{limit}'
'analytics_overview_{filterHash}'
```

**TTL Configuration**:
- Restaurant Trends: 5 minutes
- Top Restaurants: 3 minutes
- Analytics Overview: 5 minutes

### 2. Query Optimization

**Eager Loading**:
```php
$orders = Order::with('restaurant')->get();
```

**Query Building**:
```php
$query = Order::query();
$queryBuilder = new OrderQueryBuilder($query, $filters);
$results = $queryBuilder->applyAllFilters()->getQuery()->get();
```

**Database Indexes**:
- Strategic indexing for common query patterns
- Composite indexes for multi-column filters
- Covering indexes for analytics queries

### 3. Pagination Strategy

**Cursor-Based Pagination** (Future):
- For large datasets
- Better performance than offset-based
- Consistent results during data changes

**Offset-Based Pagination** (Current):
- Simple implementation
- Good for small to medium datasets
- Laravel built-in support

## 🔒 Security Architecture

### 1. Input Validation
- **Form Requests**: Centralized validation rules
- **Type Safety**: DTOs with readonly properties
- **Sanitization**: Laravel's built-in sanitization

### 2. SQL Injection Prevention
- **Eloquent ORM**: Parameterized queries
- **Query Builder**: Safe query construction
- **No Raw Queries**: Avoided raw SQL where possible

### 3. XSS Protection
- **Output Escaping**: Laravel's automatic escaping
- **JSON Responses**: Structured data output
- **Content-Type Headers**: Proper content type setting

### 4. CSRF Protection
- **API Routes**: CSRF disabled for API endpoints
- **Web Routes**: CSRF enabled for web forms
- **Token Validation**: Automatic token validation

## 🧪 Testing Architecture

### 1. Test Structure
```
tests/
├── Feature/           # Integration tests
│   ├── RestaurantTest.php
│   ├── AnalyticsTest.php
│   └── OrderTest.php
├── Unit/              # Unit tests
│   ├── Services/
│   ├── Repositories/
│   └── Transformers/
└── TestCase.php       # Base test class
```

### 2. Testing Strategy
- **Unit Tests**: Individual component testing
- **Integration Tests**: API endpoint testing
- **Feature Tests**: End-to-end functionality testing
- **Database Tests**: Repository and model testing

### 3. Test Data Management
- **Factories**: Model factories for test data
- **Seeders**: Database seeders for test data
- **RefreshDatabase**: Database reset between tests

## 📊 Monitoring Architecture

### 1. Logging Strategy
- **Application Logs**: Laravel's built-in logging
- **Query Logs**: Database query monitoring
- **Error Logs**: Exception and error tracking
- **Performance Logs**: Response time monitoring

### 2. Metrics Collection
- **Response Times**: API endpoint performance
- **Cache Hit Rates**: Cache effectiveness
- **Database Performance**: Query execution times
- **Error Rates**: Application error tracking

### 3. Health Checks
- **Database Connectivity**: Database health monitoring
- **Cache Status**: Cache system health
- **Service Dependencies**: External service health
- **API Endpoints**: Endpoint availability

## 🔧 Configuration Management

### 1. Environment Configuration
- **Development**: Local development settings
- **Testing**: Test environment configuration
- **Production**: Production environment settings
- **Staging**: Staging environment configuration

### 2. Service Configuration
- **Database**: Connection and query configuration
- **Cache**: Cache driver and TTL configuration
- **Logging**: Log level and destination configuration
- **API**: Rate limiting and security configuration

### 3. Feature Flags
- **Analytics Features**: Enable/disable analytics features
- **Cache Features**: Enable/disable caching
- **Debug Features**: Enable/disable debug features
- **Experimental Features**: Beta feature toggles

## 🚀 Deployment Architecture

### 1. Application Server
- **Laravel Application**: PHP-FPM with Nginx
- **Process Management**: Supervisor for queue workers
- **Load Balancing**: Nginx load balancer (future)

### 2. Database Server
- **MySQL**: Primary database
- **Read Replicas**: Read-only replicas (future)
- **Connection Pooling**: Database connection management

### 3. Cache Server
- **Redis**: Primary cache store
- **Memory Cache**: Application-level caching
- **CDN**: Static asset caching (future)

### 4. Monitoring Stack
- **Application Monitoring**: Laravel Telescope
- **Server Monitoring**: System metrics
- **Database Monitoring**: Query performance
- **Cache Monitoring**: Cache hit rates

---

**Architecture Version**: 1.0  
**Last Updated**: September 19, 2025  
**Laravel Version**: 11.x
