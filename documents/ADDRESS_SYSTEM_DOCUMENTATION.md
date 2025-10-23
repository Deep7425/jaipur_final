# Laravel Ecommerce Address Management System

This document provides a complete guide for the Laravel ecommerce address management system with the new `addresses` table and its relationships.

## Database Structure

### Addresses Table
- `id` - Primary key
- `customer_id` - Foreign key to customers table
- `type` - Enum: shipping, billing, both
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
- `is_active` - Boolean for soft delete functionality
- `created_at` / `updated_at` - Timestamps

## Models and Relationships

### Address Model
```php
// Relationships
public function customer(): BelongsTo

// Accessors
public function getFullAddressAttribute() // Returns formatted full address
public function getFormattedAddressAttribute() // Returns HTML formatted address

// Scopes
public function scopeByType($query, $type)
public function scopeDefault($query)
public function scopeActive($query)
public function scopeShipping($query)
public function scopeBilling($query)

// Methods
public function setAsDefault() // Sets as default and unsets others of same type
public function softDelete() // Soft delete by setting is_active to false
public function restore() // Restore soft deleted address
```

### Customer Model (Updated)
```php
// New relationships for addresses table
public function addresses() // All addresses
public function customerShippingAddresses() // Shipping addresses from addresses table
public function billingAddresses() // Billing addresses
public function defaultShippingAddress() // Default shipping address from addresses table
public function defaultBillingAddress() // Default billing address
public function activeAddresses() // All active addresses

// Legacy relationships (shipping_addresses table)
public function shippingAddresses() // From shipping_addresses table
public function defaultShippingAddressFromShippingTable() // Default from shipping_addresses table
```

## Controller Methods

### OrderController Methods for Address Management

#### 1. `manageAddresses(Request $request)`
Returns customer's addresses from the new addresses table.

#### 2. `manageShippingAddresses(Request $request)`
Legacy method - returns addresses from shipping_addresses table.

#### 3. `addNewAddress(Request $request)`
Adds a new address to the addresses table.

**Request Format:**
```json
{
    "type": "shipping",
    "full_name": "John Doe",
    "phone": "1234567890",
    "email": "john@example.com",
    "address_line1": "123 Main St",
    "address_line2": "Apt 4B",
    "city": "New York",
    "state": "NY",
    "pincode": "10001",
    "country": "USA",
    "is_default": true
}
```

#### 4. `updateAddress(Request $request, $id)`
Updates an existing address.

#### 5. `deleteAddress(Request $request, $id)`
Soft deletes an address (sets is_active to false).

#### 6. `setDefaultAddress(Request $request, $id)`
Sets an address as default for its type.

## Routes

All address management routes are protected by `customer.auth` middleware:

```php
Route::middleware('customer.auth')->group(function () {
    // View routes
    Route::get('/shipping-address', [OrderController::class, 'manageAddresses'])->name('shippingAddress');
    
    // Legacy address management (shipping_addresses table)
    Route::post('/shipping-address', [OrderController::class, 'addAddress'])->name('shipping-address.store');
    
    // New address management (addresses table)
    Route::post('/addresses', [OrderController::class, 'addNewAddress'])->name('addresses.store');
    Route::put('/addresses/{id}', [OrderController::class, 'updateAddress'])->name('addresses.update');
    Route::delete('/addresses/{id}', [OrderController::class, 'deleteAddress'])->name('addresses.delete');
    Route::patch('/addresses/{id}/default', [OrderController::class, 'setDefaultAddress'])->name('addresses.set-default');
});
```

## Usage Examples

### Creating an Address
```php
// Create a new shipping address
$address = Address::create([
    'customer_id' => Auth::guard('customer')->id(),
    'type' => 'shipping',
    'full_name' => 'John Doe',
    'phone' => '1234567890',
    'email' => 'john@example.com',
    'address_line1' => '123 Main St',
    'address_line2' => 'Apt 4B',
    'city' => 'New York',
    'state' => 'NY',
    'pincode' => '10001',
    'country' => 'USA',
    'is_default' => true,
    'is_active' => true,
]);

// Set as default (automatically unsets others of same type)
$address->setAsDefault();
```

### Getting Customer Addresses
```php
// Get all addresses for customer
$addresses = Auth::guard('customer')->user()->addresses;

// Get only shipping addresses
$shippingAddresses = Auth::guard('customer')->user()->customerShippingAddresses;

// Get only billing addresses
$billingAddresses = Auth::guard('customer')->user()->billingAddresses;

// Get default shipping address
$defaultShipping = Auth::guard('customer')->user()->defaultShippingAddress;

// Get default billing address
$defaultBilling = Auth::guard('customer')->user()->defaultBillingAddress;

// Get active addresses only
$activeAddresses = Auth::guard('customer')->user()->activeAddresses;
```

### Managing Addresses
```php
// Update address
$address = Address::find(1);
$address->update([
    'city' => 'Brooklyn',
    'state' => 'NY',
    'pincode' => '11201'
]);

// Soft delete address
$address->softDelete();

// Restore address
$address->restore();

// Set as default
$address->setAsDefault();
```

### Using Scopes
```php
// Get addresses by type
$shippingAddresses = Address::where('customer_id', $customerId)
    ->shipping()
    ->active()
    ->get();

$billingAddresses = Address::where('customer_id', $customerId)
    ->billing()
    ->active()
    ->get();

// Get default addresses
$defaultShipping = Address::where('customer_id', $customerId)
    ->shipping()
    ->default()
    ->active()
    ->first();
```

## Address Types

The system supports three types of addresses:

1. **shipping** - Used for delivery purposes
2. **billing** - Used for billing/invoice purposes
3. **both** - Can be used for both shipping and billing

## Default Address Management

- Each customer can have one default address per type
- Setting an address as default automatically unsets other default addresses of the same type
- The `setAsDefault()` method handles this logic automatically

## Soft Delete Functionality

- Addresses are not permanently deleted
- Instead, they are soft deleted by setting `is_active` to false
- Use `softDelete()` method to deactivate an address
- Use `restore()` method to reactivate an address
- All queries automatically filter by `is_active = true` using the `active()` scope

## Database Seeding

Run the address seeder to create sample data:

```bash
php artisan db:seed --class=AddressSeeder
```

This will create:
- A sample customer
- Multiple sample addresses of different types
- Default addresses for shipping and billing

## Migration Commands

To run the new addresses migration:

```bash
php artisan migrate
```

To rollback:

```bash
php artisan migrate:rollback --step=1
```

## Features

1. **Multiple Address Types**: Support for shipping, billing, and both
2. **Default Address Management**: Automatic handling of default addresses per type
3. **Soft Delete**: Addresses are not permanently deleted
4. **Flexible Queries**: Multiple scopes for different address filtering
5. **Data Integrity**: Foreign key constraints and validation
6. **Security**: All routes protected by customer authentication
7. **Backward Compatibility**: Legacy shipping_addresses table still supported

## Integration with Order System

The new address system can be integrated with the order system:

```php
// When creating an order, you can use saved addresses
$shippingAddress = Auth::guard('customer')->user()->defaultShippingAddress;

if ($shippingAddress) {
    // Use the saved address for the order
    $orderData = [
        'customer_id' => $customerId,
        'shipping_address_id' => $shippingAddress->id,
        // ... other order data
    ];
}
```

## Notes

- The `addresses` table is separate from `shipping_addresses` table
- Both systems can coexist for backward compatibility
- Address types are stored as strings: 'shipping', 'billing', 'both'
- Default addresses are managed per type (one default shipping, one default billing)
- All addresses are soft deleted, not permanently removed
- The system automatically handles default address conflicts
