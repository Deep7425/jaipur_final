# Laravel Ecommerce Order Management System

This document provides a complete guide for the Laravel ecommerce order management system with migrations, models, relationships, and controller methods.

## Database Structure

### 1. Orders Table
- `id` - Primary key
- `customer_id` - Foreign key to customers table
- `total_amount` - Decimal(10,2) for order total
- `status` - Enum: pending, processing, shipped, delivered, cancelled, returned
- `payment_status` - Enum: unpaid, paid, refunded
- `created_at` / `updated_at` - Timestamps

### 2. Order Details Table
- `id` - Primary key
- `order_id` - Foreign key to orders table
- `product_id` - Foreign key to products table
- `quantity` - Integer for product quantity
- `price` - Decimal(10,2) for product price at time of order
- `subtotal` - Decimal(10,2) calculated field (quantity × price)

### 3. Shipping Addresses Table
- `id` - Primary key
- `customer_id` - Foreign key to customers table
- `order_id` - Foreign key to orders table (nullable)
- `full_name` - Customer's full name
- `phone` - Contact phone number
- `email` - Contact email
- `address_line1` - Primary address line
- `address_line2` - Secondary address line (nullable)
- `city` - City name
- `state` - State/Province
- `pincode` - Postal/ZIP code
- `country` - Country (default: India)
- `is_default` - Boolean for default address
- `created_at` / `updated_at` - Timestamps

## Models and Relationships

### Order Model
```php
// Relationships
public function customer(): BelongsTo
public function orderDetails(): HasMany
public function shippingAddress(): HasOne

// Scopes
public function scopeRecent($query, $limit = 5)
public function scopeByStatus($query, $status)

// Accessors
public function getOrderNumberAttribute() // Returns formatted order number
```

### OrderDetail Model
```php
// Relationships
public function order(): BelongsTo
public function product(): BelongsTo

// Auto-calculation of subtotal on save
```

### ShippingAddress Model
```php
// Relationships
public function customer(): BelongsTo
public function order(): BelongsTo

// Accessors
public function getFullAddressAttribute() // Returns formatted full address

// Scopes
public function scopeDefault($query)

// Methods
public function setAsDefault() // Sets as default and unsets others
```

### Customer Model (Updated)
```php
// New relationships
public function orders(): HasMany
public function shippingAddresses(): HasMany

// Helper methods
public function defaultShippingAddress()
public function recentOrders($limit = 5)
```

## Controller Methods

### OrderController Methods

#### 1. `storeOrder(Request $request)`
Creates a new order with order details and shipping address.

**Request Format:**
```json
{
    "cart_items": [
        {
            "product_id": 1,
            "quantity": 2
        }
    ],
    "shipping_address": {
        "full_name": "John Doe",
        "phone": "1234567890",
        "email": "john@example.com",
        "address_line1": "123 Main St",
        "address_line2": "Apt 4B",
        "city": "New York",
        "state": "NY",
        "pincode": "10001",
        "country": "USA"
    }
}
```

**Response:**
```json
{
    "success": true,
    "message": "Order placed successfully",
    "order_id": 1,
    "order_number": "ORD-000001"
}
```

#### 2. `updateOrderStatus(Request $request, $id)`
Updates order status and/or payment status.

**Request Format:**
```json
{
    "status": "processing",
    "payment_status": "paid"
}
```

#### 3. `myOrders(Request $request)`
Returns paginated list of customer's orders.

#### 4. `getOrderDetails(Request $request, $id)`
Returns detailed view of a specific order.

#### 5. `manageAddresses(Request $request)`
Returns customer's saved shipping addresses.

#### 6. `addAddress(Request $request)`
Adds a new shipping address for the customer.

#### 7. `cancelOrder(Request $request, $id)`
Cancels an order (only if status is pending or processing).

## Routes

All order management routes are protected by `customer.auth` middleware:

```php
Route::middleware('customer.auth')->group(function () {
    // View routes
    Route::get('/user-profile', [OrderController::class, 'userProfile'])->name('user-profile');
    Route::get('/edit-account', [OrderController::class, 'editAccount'])->name('editAccount');
    Route::get('/shipping-address', [OrderController::class, 'manageAddresses'])->name('shippingAddress');
    Route::get('/orders', [OrderController::class, 'myOrders'])->name('Orders');
    Route::get('/order-details/{id}', [OrderController::class, 'getOrderDetails'])->name('OrderDetails');
    Route::get('/account-review', [OrderController::class, 'AccountReview'])->name('AccountReview');
    
    // Action routes
    Route::post('/orders', [OrderController::class, 'storeOrder'])->name('orders.store');
    Route::put('/orders/{id}/status', [OrderController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::put('/orders/{id}/cancel', [OrderController::class, 'cancelOrder'])->name('orders.cancel');
    Route::post('/shipping-address', [OrderController::class, 'addAddress'])->name('shipping-address.store');
});
```

## Usage Examples

### Creating an Order
```php
// In your checkout controller or API endpoint
$response = Http::post('/orders', [
    'cart_items' => [
        ['product_id' => 1, 'quantity' => 2],
        ['product_id' => 2, 'quantity' => 1]
    ],
    'shipping_address' => [
        'full_name' => 'John Doe',
        'phone' => '1234567890',
        'email' => 'john@example.com',
        'address_line1' => '123 Main St',
        'city' => 'New York',
        'state' => 'NY',
        'pincode' => '10001'
    ]
]);
```

### Getting Customer Orders
```php
// Get all orders for logged-in customer
$orders = Order::where('customer_id', Auth::guard('customer')->id())
    ->with(['orderDetails.product', 'shippingAddress'])
    ->orderBy('created_at', 'desc')
    ->get();

// Get recent orders (last 5)
$recentOrders = Auth::guard('customer')->user()->recentOrders(5);
```

### Updating Order Status
```php
// Update order status via API
$response = Http::put("/orders/{$orderId}/status", [
    'status' => 'shipped',
    'payment_status' => 'paid'
]);
```

### Managing Addresses
```php
// Get customer's addresses
$addresses = ShippingAddress::where('customer_id', $customerId)
    ->whereNull('order_id')
    ->orderBy('is_default', 'desc')
    ->get();

// Set address as default
$address->setAsDefault();
```

## Database Seeding

Run the seeder to create sample data:

```bash
php artisan db:seed --class=OrderSeeder
```

This will create:
- A sample customer
- Sample products
- A sample order with order details
- A sample shipping address

## Features

1. **Complete Order Management**: Create, view, update, and cancel orders
2. **Address Management**: Save and manage multiple shipping addresses
3. **Order Tracking**: Track order status and payment status
4. **Recent Orders**: Quick access to recent orders on dashboard
5. **Data Integrity**: Foreign key constraints and validation
6. **Security**: All routes protected by customer authentication
7. **Flexible**: Supports both order-specific and saved addresses

## Migration Commands

To run the migrations:

```bash
php artisan migrate
```

To rollback:

```bash
php artisan migrate:rollback --step=3
```

## Notes

- All monetary values are stored as decimal(10,2)
- Order numbers are auto-generated with format "ORD-XXXXXX"
- Subtotal is automatically calculated in OrderDetail model
- Only one address can be set as default per customer
- Orders can only be cancelled if status is pending or processing
- All customer-specific data is filtered by authenticated customer ID
