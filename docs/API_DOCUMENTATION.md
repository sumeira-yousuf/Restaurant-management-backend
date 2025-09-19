# API Documentation - Restaurant Orders Analytics

## 📋 Overview

This document provides comprehensive API documentation for the Restaurant Orders Analytics backend system.

**Base URL**: `http://127.0.0.1:8000/api`

## 🔐 Authentication

Currently, no authentication is required. All endpoints are publicly accessible. Add authentication middleware as needed for production.

## 📊 Response Format

### Success Response
```json
{
    "success": true,
    "data": {
        // Response data here
    },
    "message": "Success message"
}
```

### Error Response
```json
{
    "success": false,
    "message": "Error message",
    "errors": {
        "field": ["Validation error message"]
    }
}
```

## 🏢 Restaurant Management API

### 1. Get All Restaurants

**Endpoint**: `GET /restaurants`

**Description**: Retrieve a paginated list of all restaurants with optional filtering and sorting.

**Query Parameters**:
- `search` (string, optional): Search by restaurant name
- `location` (string, optional): Filter by location
- `cuisine` (string, optional): Filter by cuisine type
- `sort_by` (string, optional): Sort field (name, location, cuisine)
- `sort_direction` (string, optional): Sort direction (asc, desc)
- `page` (integer, optional): Page number (default: 1)
- `per_page` (integer, optional): Items per page (default: 15)

**Example Request**:
```bash
curl -X GET "http://127.0.0.1:8000/api/restaurants?search=sushi&location=Mumbai&sort_by=name&sort_direction=asc" \
  -H "Accept: application/json"
```

**Example Response**:
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 102,
                "name": "Sushi Bay",
                "location": "Mumbai",
                "cuisine": "Japanese",
                "created_at": "2025-09-19T12:59:50.000000Z",
                "updated_at": "2025-09-19T12:59:50.000000Z"
            }
        ],
        "first_page_url": "http://127.0.0.1:8000/api/restaurants?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://127.0.0.1:8000/api/restaurants?page=1",
        "links": [...],
        "next_page_url": null,
        "path": "http://127.0.0.1:8000/api/restaurants",
        "per_page": 15,
        "prev_page_url": null,
        "to": 1,
        "total": 1
    }
}
```

### 2. Get Single Restaurant

**Endpoint**: `GET /restaurants/{id}`

**Description**: Retrieve a specific restaurant by ID.

**Path Parameters**:
- `id` (integer, required): Restaurant ID

**Example Request**:
```bash
curl -X GET "http://127.0.0.1:8000/api/restaurants/101" \
  -H "Accept: application/json"
```

**Example Response**:
```json
{
    "success": true,
    "data": {
        "id": 101,
        "name": "Tandoori Treats",
        "location": "Bangalore",
        "cuisine": "North Indian",
        "created_at": "2025-09-19T12:59:50.000000Z",
        "updated_at": "2025-09-19T12:59:50.000000Z"
    }
}
```

### 3. Create Restaurant

**Endpoint**: `POST /restaurants`

**Description**: Create a new restaurant.

**Request Body**:
```json
{
    "name": "New Restaurant",
    "location": "New York",
    "cuisine": "American"
}
```

**Validation Rules**:
- `name` (required, string, max:255): Restaurant name
- `location` (required, string, max:255): Restaurant location
- `cuisine` (required, string, max:255): Cuisine type

**Example Request**:
```bash
curl -X POST "http://127.0.0.1:8000/api/restaurants" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Pizza Palace",
    "location": "Chicago",
    "cuisine": "Italian"
  }'
```

**Example Response**:
```json
{
    "success": true,
    "data": {
        "id": 105,
        "name": "Pizza Palace",
        "location": "Chicago",
        "cuisine": "Italian",
        "created_at": "2025-09-19T13:30:00.000000Z",
        "updated_at": "2025-09-19T13:30:00.000000Z"
    },
    "message": "Restaurant created successfully"
}
```

### 4. Update Restaurant

**Endpoint**: `PUT /restaurants/{id}`

**Description**: Update an existing restaurant.

**Path Parameters**:
- `id` (integer, required): Restaurant ID

**Request Body** (all fields optional):
```json
{
    "name": "Updated Restaurant Name",
    "location": "Updated Location",
    "cuisine": "Updated Cuisine"
}
```

**Example Request**:
```bash
curl -X PUT "http://127.0.0.1:8000/api/restaurants/101" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Tandoori Treats - Updated"
  }'
```

**Example Response**:
```json
{
    "success": true,
    "data": {
        "id": 101,
        "name": "Tandoori Treats - Updated",
        "location": "Bangalore",
        "cuisine": "North Indian",
        "created_at": "2025-09-19T12:59:50.000000Z",
        "updated_at": "2025-09-19T13:35:00.000000Z"
    },
    "message": "Restaurant updated successfully"
}
```

### 5. Delete Restaurant

**Endpoint**: `DELETE /restaurants/{id}`

**Description**: Delete a restaurant and all associated orders.

**Path Parameters**:
- `id` (integer, required): Restaurant ID

**Example Request**:
```bash
curl -X DELETE "http://127.0.0.1:8000/api/restaurants/101" \
  -H "Accept: application/json"
```

**Example Response**:
```json
{
    "success": true,
    "message": "Restaurant deleted successfully"
}
```

## 📦 Order Management API

### 1. Create Order

**Endpoint**: `POST /orders`

**Description**: Create a new order for a restaurant.

**Request Body**:
```json
{
    "restaurant_id": 101,
    "order_amount": 750.50,
    "order_time": "2025-06-29T16:00:00"
}
```

**Validation Rules**:
- `restaurant_id` (required, integer, exists:restaurants,id): Restaurant ID
- `order_amount` (required, numeric, min:0): Order amount
- `order_time` (required, date): Order timestamp

**Example Request**:
```bash
curl -X POST "http://127.0.0.1:8000/api/orders" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "restaurant_id": 101,
    "order_amount": 750.50,
    "order_time": "2025-06-29T16:00:00"
  }'
```

**Example Response**:
```json
{
    "success": true,
    "data": {
        "id": 201,
        "restaurant_id": 101,
        "order_amount": "750.50",
        "order_time": "2025-06-29T16:00:00.000000Z",
        "created_at": "2025-09-19T13:40:00.000000Z",
        "updated_at": "2025-09-19T13:40:00.000000Z"
    },
    "message": "Order created successfully"
}
```

### 2. Get Restaurant Orders

**Endpoint**: `GET /restaurants/{restaurantId}/orders`

**Description**: Get all orders for a specific restaurant with optional filtering.

**Path Parameters**:
- `restaurantId` (integer, required): Restaurant ID

**Query Parameters**:
- `start_date` (date, optional): Filter orders from this date
- `end_date` (date, optional): Filter orders until this date
- `min_amount` (numeric, optional): Minimum order amount
- `max_amount` (numeric, optional): Maximum order amount

**Example Request**:
```bash
curl -X GET "http://127.0.0.1:8000/api/restaurants/101/orders?start_date=2025-06-01&end_date=2025-06-30&min_amount=100" \
  -H "Accept: application/json"
```

**Example Response**:
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "restaurant_id": 101,
            "order_amount": "750.50",
            "order_time": "2025-06-29T16:00:00.000000Z",
            "created_at": "2025-09-19T13:40:00.000000Z",
            "updated_at": "2025-09-19T13:40:00.000000Z",
            "restaurant": {
                "id": 101,
                "name": "Tandoori Treats",
                "location": "Bangalore",
                "cuisine": "North Indian"
            }
        }
    ]
}
```

## 📊 Analytics API

### 1. Analytics Overview

**Endpoint**: `GET /analytics/overview`

**Description**: Get overall analytics for all restaurants with optional filtering.

**Query Parameters**:
- `start_date` (date, optional): Start date for analysis
- `end_date` (date, optional): End date for analysis
- `min_amount` (numeric, optional): Minimum order amount filter
- `max_amount` (numeric, optional): Maximum order amount filter
- `start_hour` (integer, optional): Start hour filter (0-23)
- `end_hour` (integer, optional): End hour filter (0-23)

**Example Request**:
```bash
curl -X GET "http://127.0.0.1:8000/api/analytics/overview?start_date=2025-06-01&end_date=2025-06-30" \
  -H "Accept: application/json"
```

**Example Response**:
```json
{
    "success": true,
    "data": {
        "total_orders": 200,
        "total_revenue": 125000.50,
        "average_order_value": 625.00,
        "top_restaurants": [
            {
                "restaurant_id": 102,
                "order_count": 50,
                "total_revenue": "35000.00",
                "average_order_value": "700.00",
                "restaurant": {
                    "id": 102,
                    "name": "Sushi Bay",
                    "location": "Mumbai",
                    "cuisine": "Japanese"
                }
            }
        ],
        "peak_hours": [
            {
                "hour": 19,
                "order_count": 25,
                "revenue": "15000.00"
            }
        ],
        "date_range": {
            "start_date": "2025-06-01",
            "end_date": "2025-06-30"
        }
    }
}
```

### 2. Restaurant Trends

**Endpoint**: `GET /analytics/restaurant/{restaurantId}/trends`

**Description**: Get detailed trends and analytics for a specific restaurant.

**Path Parameters**:
- `restaurantId` (integer, required): Restaurant ID

**Query Parameters**: Same as Analytics Overview

**Example Request**:
```bash
curl -X GET "http://127.0.0.1:8000/api/analytics/restaurant/101/trends?start_date=2025-06-01&end_date=2025-06-30" \
  -H "Accept: application/json"
```

**Example Response**:
```json
{
    "success": true,
    "data": {
        "restaurant": {
            "id": 101,
            "name": "Tandoori Treats",
            "location": "Bangalore",
            "cuisine": "North Indian"
        },
        "date_range": {
            "start_date": "2025-06-01",
            "end_date": "2025-06-30"
        },
        "daily_trends": [
            {
                "date": "2025-06-01",
                "order_count": 15,
                "revenue": 9500.00,
                "average_order_value": 633.33,
                "peak_hour": 19,
                "peak_hour_orders": 8
            }
        ],
        "peak_hours": [
            {
                "hour": 19,
                "order_count": 45,
                "revenue": "27000.00"
            }
        ],
        "summary": {
            "total_orders": 200,
            "total_revenue": 125000.50,
            "average_order_value": 625.00,
            "most_active_day": "2025-06-15",
            "most_active_hour": 19
        }
    }
}
```

### 3. Top Restaurants

**Endpoint**: `GET /analytics/top-restaurants`

**Description**: Get top restaurants by revenue with optional filtering.

**Query Parameters**:
- `limit` (integer, optional): Number of restaurants to return (default: 3)
- All other parameters same as Analytics Overview

**Example Request**:
```bash
curl -X GET "http://127.0.0.1:8000/api/analytics/top-restaurants?limit=5&start_date=2025-06-01" \
  -H "Accept: application/json"
```

**Example Response**:
```json
{
    "success": true,
    "data": [
        {
            "restaurant_id": 102,
            "order_count": 50,
            "total_revenue": "35000.00",
            "average_order_value": "700.00",
            "restaurant": {
                "id": 102,
                "name": "Sushi Bay",
                "location": "Mumbai",
                "cuisine": "Japanese"
            }
        }
    ]
}
```

### 4. Cache Management

**Endpoint**: `DELETE /analytics/cache`

**Description**: Clear analytics cache for better performance management.

**Query Parameters**:
- `type` (string, optional): Cache type to clear
  - `all` (default): Clear all analytics cache
  - `restaurant_trends`: Clear restaurant trends cache
  - `top_restaurants`: Clear top restaurants cache
  - `overview`: Clear overview cache
- `restaurant_id` (integer, optional): Required when type is `restaurant_trends`

**Example Requests**:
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
```

**Example Response**:
```json
{
    "success": true,
    "message": "Cache cleared successfully"
}
```

## 🚨 Error Codes

| HTTP Status | Description | Common Causes |
|-------------|-------------|---------------|
| 200 | Success | Request completed successfully |
| 201 | Created | Resource created successfully |
| 400 | Bad Request | Invalid request data or parameters |
| 404 | Not Found | Resource not found |
| 422 | Unprocessable Entity | Validation errors |
| 500 | Internal Server Error | Server error |

## 📝 Error Examples

### Validation Error (422)
```json
{
    "success": false,
    "message": "The given data was invalid.",
    "errors": {
        "name": ["The name field is required."],
        "location": ["The location field is required."]
    }
}
```

### Not Found Error (404)
```json
{
    "success": false,
    "message": "Restaurant not found"
}
```

### Server Error (500)
```json
{
    "success": false,
    "message": "Internal server error"
}
```

## 🔧 Rate Limiting

Currently, no rate limiting is implemented. Consider adding rate limiting middleware for production:

```php
// In routes/api.php
Route::middleware(['throttle:60,1'])->group(function () {
    // API routes here
});
```

## 📊 Performance Tips

1. **Use Pagination**: Always use pagination for large datasets
2. **Filter Data**: Use query parameters to filter data at the database level
3. **Cache Results**: Analytics endpoints are cached for 5 minutes
4. **Index Database**: Ensure proper database indexes are in place
5. **Monitor Queries**: Use Laravel Debugbar to monitor slow queries

## 🧪 Testing Examples

### Using cURL
```bash
# Test all endpoints
./test-api.sh
```

### Using Postman
Import the provided Postman collection for easy testing.

### Using JavaScript/Fetch
```javascript
// Get restaurants
const response = await fetch('http://127.0.0.1:8000/api/restaurants');
const data = await response.json();
console.log(data);

// Create order
const orderData = {
    restaurant_id: 101,
    order_amount: 750.50,
    order_time: '2025-06-29T16:00:00'
};

const response = await fetch('http://127.0.0.1:8000/api/orders', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify(orderData)
});
```

---

**Last Updated**: September 19, 2025  
**API Version**: 1.0  
**Laravel Version**: 11.x
