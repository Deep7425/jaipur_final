# Shopping Cart Functionality Documentation

## Overview
Complete shopping cart functionality has been implemented using Laravel sessions. The cart system allows users to add products, manage quantities, view cart contents, and proceed to checkout.

## Features Implemented

### 1. Routes (web.php)
- `GET /cart` → Show cart page
- `GET /add-to-cart/{id}` → Add product to cart
- `POST /update-cart` → Update product quantities
- `GET /remove-from-cart/{id}` → Remove product from cart

### 2. CartController
Located at: `app/Http/Controllers/CartController.php`

**Methods:**
- `index()` → Display cart page with cart items and total
- `addToCart($id)` → Add product to session cart with stock validation
- `updateCart(Request $request)` → Update quantities with validation
- `removeFromCart($id)` → Remove specific product from cart
- `calculateCartTotal($cart)` → Calculate total cart value
- `getCartCount()` → Get total number of items in cart

**Features:**
- Stock validation before adding/updating quantities
- Automatic quantity increment for existing products
- Session-based cart storage
- Input validation for quantity updates

### 3. Helper Functions
Located at: `app/helper.php`

**Functions:**
- `getCartCount()` → Get total items in cart (used in header)
- `getCartTotal()` → Get total cart value
- `isInCart($productId)` → Check if product exists in cart

### 4. Updated Views

#### shop.blade.php
- Added "Add to Cart" buttons for each product
- Dynamic button text ("Add to Cart" / "Add More")
- Button styling changes based on cart status
- Success/error message display
- Auto-hide alerts after 3 seconds

#### cart.blade.php
- Dynamic cart item display from session
- Quantity controls with +/- buttons
- Individual item subtotals
- Dynamic cart total with GST calculation
- Remove item functionality
- Empty cart state handling
- Form-based quantity updates
- Auto-submit on quantity change

#### checkout.blade.php
- Dynamic cart items display
- Dynamic totals calculation
- Empty cart protection (redirects to shop)

#### header.blade.php (Layout)
- Dynamic cart count badge
- Animated cart badge (only shows when items > 0)
- Red cart badge for visibility

### 5. Session Structure
Cart data is stored in Laravel session with the following structure:
```php
'cart' => [
    'product_id' => [
        'id' => product_id,
        'name' => 'Product Name',
        'slug' => 'product-slug',
        'price' => 1299.00,
        'image' => 'thumbnail_filename.jpg',
        'quantity' => 2
    ]
]
```

### 6. Validation Rules
- Quantity must be integer between 0-100
- Stock validation before adding/updating
- Product existence validation
- Automatic removal when quantity = 0

### 7. UI/UX Features
- Success/error flash messages
- Auto-hiding alerts (3 seconds)
- Animated cart badge
- Responsive design
- Form auto-submission on quantity change
- Visual feedback for cart status

## Usage Examples

### Adding Products to Cart
```php
// From shop page - click "Add to Cart" button
// URL: /add-to-cart/{product_id}
// Result: Product added to session cart
```

### Updating Quantities
```php
// From cart page - change quantity input
// Form submits automatically via JavaScript
// Validates stock availability
```

### Removing Products
```php
// From cart page - click remove (X) button
// URL: /remove-from-cart/{product_id}
// Result: Product removed from session
```

## Cart Count Display
The header automatically shows the total number of items in the cart. The badge:
- Only appears when cart has items
- Shows total quantity (not unique products)
- Updates automatically on page load
- Red background for visibility

## Security Features
- CSRF protection on all forms
- Input validation
- Stock quantity validation
- Product existence checks
- Session-based storage (secure)

## Integration Points
- Works with existing Product model
- Integrates with existing category/brand system
- Compatible with existing checkout flow
- Uses existing Master layout structure

## Future Enhancements (Optional)
1. AJAX cart updates (no page reload)
2. Database cart storage for logged-in users
3. Cart expiration functionality
4. Wishlist integration
5. Related product suggestions in cart
6. Coupon/discount system integration

## Files Modified/Created
1. **Created:** `app/Http/Controllers/CartController.php`
2. **Modified:** `routes/web.php` - Added cart routes
3. **Modified:** `app/helper.php` - Added cart helper functions
4. **Modified:** `resources/views/shop.blade.php` - Added cart buttons and messages
5. **Modified:** `resources/views/cart.blade.php` - Dynamic cart display
6. **Modified:** `resources/views/checkout.blade.php` - Dynamic cart totals
7. **Modified:** `resources/views/layout/website/header.blade.php` - Cart count badge
8. **Modified:** `app/Http/Controllers/WebsiteController.php` - Updated checkout method

## Testing Checklist
- ✅ Add products to cart from shop page
- ✅ View cart contents on cart page
- ✅ Update quantities using +/- buttons
- ✅ Remove products from cart
- ✅ Cart count updates in header
- ✅ Empty cart state displays correctly
- ✅ Checkout page shows cart items
- ✅ Stock validation works
- ✅ Success/error messages display
- ✅ Routes are properly registered

The cart functionality is now fully operational and ready for production use. 
