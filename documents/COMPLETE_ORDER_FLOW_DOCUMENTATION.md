# Complete Laravel eCommerce Order Placement Flow with Razorpay Integration

This document provides a comprehensive guide for the complete Laravel eCommerce order placement flow with Razorpay payment integration.

## 🚀 **Order Flow Overview**

The order process follows a 4-step flow:

1. **Cart Page** → Display cart items (GST removed from calculations)
2. **Shipping Page** → Manage shipping address
3. **Checkout Page** → Process payment via Razorpay
4. **Order Confirmation/Failure** → Show success or failure message

## 📋 **Database Structure**

### Orders Table
```sql
- id (Primary Key)
- customer_id (Foreign Key to customers)
- total_amount (Decimal 10,2)
- status (Enum: pending, processing, shipped, delivered, cancelled, returned)
- payment_status (Enum: unpaid, paid, refunded)
- razorpay_order_id (String, nullable)
- razorpay_payment_id (String, nullable)
- razorpay_signature (String, nullable)
- payment_method (String, default: 'razorpay')
- created_at / updated_at
```

### Order Details Table
```sql
- id (Primary Key)
- order_id (Foreign Key to orders)
- product_id (Foreign Key to products)
- quantity (Integer)
- price (Decimal 10,2)
- subtotal (Decimal 10,2)
- created_at / updated_at
```

### Shipping Addresses Table
```sql
- id (Primary Key)
- customer_id (Foreign Key to customers)
- order_id (Foreign Key to orders, nullable)
- full_name (String)
- phone (String)
- email (String)
- address_line1 (String)
- address_line2 (String, nullable)
- city (String)
- state (String)
- pincode (String)
- country (String, default: 'India')
- is_default (Boolean, default: false)
- created_at / updated_at
```

## 🛠 **Controller Methods**

### OrderController Methods

#### 1. `cart(Request $request)`
- Displays cart items from session
- Calculates total without GST
- Returns cart view

#### 2. `shipping(Request $request)`
- Validates cart is not empty
- Fetches customer's default shipping address
- Returns shipping address form

#### 3. `updateShippingAddress(Request $request)`
- Validates shipping address data
- Updates or creates shipping address
- Stores address in session for checkout
- Redirects to checkout page

#### 4. `checkout(Request $request)`
- Validates cart and shipping address exist
- Calculates order total
- Stores order data in session
- Returns checkout page with Razorpay integration

#### 5. `createRazorpayOrder(Request $request)`
- Creates Razorpay order with amount and currency
- Returns order details for frontend integration

#### 6. `processPayment(Request $request)`
- Validates Razorpay payment response
- Verifies payment signature
- Creates order and order details in database
- Creates shipping address for the order
- Clears session data
- Returns success/failure response

#### 7. `orderConfirmation(Request $request, $orderId)`
- Displays order confirmation page
- Shows order details, shipping address, and items

#### 8. `orderFailure(Request $request)`
- Displays order failure page
- Shows error message and retry options

## 🛣 **Routes**

```php
// Order Flow Routes (Protected by Customer Authentication)
Route::middleware('customer.auth')->group(function () {
    // Cart and Checkout Flow
    Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
    Route::get('/shipping', [OrderController::class, 'shipping'])->name('shipping');
    Route::post('/shipping/update', [OrderController::class, 'updateShippingAddress'])->name('shipping.update');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    
    // Payment Processing
    Route::post('/payment/create-order', [OrderController::class, 'createRazorpayOrder'])->name('payment.create-order');
    Route::post('/payment/process', [OrderController::class, 'processPayment'])->name('payment.process');
    
    // Order Confirmation
    Route::get('/order/confirmation/{id}', [OrderController::class, 'orderConfirmation'])->name('order.confirmation');
    Route::get('/order/failure', [OrderController::class, 'orderFailure'])->name('order.failure');
});
```

## 💳 **Razorpay Integration**

### Configuration
Add to your `.env` file:
```env
RAZORPAY_KEY_ID=your_razorpay_key_id
RAZORPAY_KEY_SECRET=your_razorpay_key_secret
RAZORPAY_WEBHOOK_SECRET=your_webhook_secret
```

### Payment Flow
1. **Create Order**: Frontend calls `/payment/create-order` to create Razorpay order
2. **Payment Modal**: Razorpay checkout modal opens with order details
3. **Payment Success**: Razorpay returns payment response
4. **Process Payment**: Frontend calls `/payment/process` with payment details
5. **Order Creation**: Server verifies signature and creates order
6. **Redirect**: User redirected to confirmation or failure page

### Frontend Integration
```javascript
// Create Razorpay order
fetch('/payment/create-order', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf_token
    }
})

// Process payment
fetch('/payment/process', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf_token
    },
    body: JSON.stringify({
        razorpay_order_id: response.razorpay_order_id,
        razorpay_payment_id: response.razorpay_payment_id,
        razorpay_signature: response.razorpay_signature
    })
})
```

## 📱 **Views/Blade Files**

### 1. Cart Page (`cart.blade.php`)
- Displays cart items
- Shows total without GST
- Proceed to checkout button

### 2. Shipping Page (`shipping.blade.php`)
- Shipping address form
- Pre-fills existing address if available
- Continue to checkout button

### 3. Checkout Page (`checkout.blade.php`)
- Displays shipping address
- Shows order summary
- Razorpay payment integration
- Place order button

### 4. Order Confirmation (`orders/order-confirmation.blade.php`)
- Success message
- Order details
- Shipping address
- Order items
- Next steps

### 5. Order Failure (`orders/order-failure.blade.php`)
- Error message
- Retry options
- Alternative payment methods
- Support contact information

## 🔧 **Installation & Setup**

### 1. Install Razorpay Package
```bash
composer require razorpay/razorpay
```

### 2. Run Migrations
```bash
php artisan migrate
```

### 3. Configure Environment
Add Razorpay credentials to `.env` file

### 4. Publish Configuration (Optional)
```bash
php artisan vendor:publish --provider="Razorpay\Api\Api"
```

## 🧪 **Testing the Flow**

### 1. Add Items to Cart
- Add products to cart session
- Navigate to `/cart`

### 2. Shipping Address
- Navigate to `/shipping`
- Fill shipping address form
- Submit to proceed to checkout

### 3. Checkout Process
- Navigate to `/checkout`
- Review order details
- Click "Place Order"
- Complete Razorpay payment

### 4. Order Confirmation
- Successful payment redirects to confirmation page
- Failed payment redirects to failure page

## 🔒 **Security Features**

1. **CSRF Protection**: All forms protected with CSRF tokens
2. **Payment Verification**: Razorpay signature verification
3. **Customer Authentication**: All routes protected by customer auth middleware
4. **Data Validation**: Comprehensive validation for all inputs
5. **Transaction Safety**: Database transactions for order creation

## 📊 **Session Management**

The system uses Laravel sessions to manage order flow:

- `cart`: Cart items
- `shipping_address`: Selected shipping address
- `order_data`: Complete order data for payment processing

Sessions are cleared after successful order creation.

## 🎯 **Key Features**

1. **Complete Order Flow**: Cart → Shipping → Checkout → Confirmation
2. **Razorpay Integration**: Secure payment processing
3. **Address Management**: Save and reuse shipping addresses
4. **Order Tracking**: Complete order history and status
5. **Error Handling**: Comprehensive error handling and user feedback
6. **Responsive Design**: Mobile-friendly interface
7. **GST Handling**: Removed GST calculations (prices include GST)

## 🚨 **Error Handling**

- **Empty Cart**: Redirects to cart page with error message
- **Missing Address**: Redirects to shipping page with error message
- **Payment Failure**: Redirects to failure page with error details
- **Network Issues**: Graceful handling with retry options

## 📈 **Order Management**

After successful order creation:
- Order appears in customer's order history
- Admin can manage order status
- Customer receives order confirmation
- Order tracking available

## 🔄 **Next Steps**

1. **Email Notifications**: Send order confirmation emails
2. **SMS Integration**: Send SMS updates for order status
3. **Inventory Management**: Update product stock after order
4. **Order Tracking**: Real-time order status updates
5. **Refund Processing**: Handle refunds through Razorpay

## 📝 **Notes**

- All monetary values stored as decimal(10,2)
- Razorpay amounts converted to paise (multiply by 100)
- Order numbers auto-generated with format "ORD-XXXXXX"
- Payment signatures verified for security
- Session data cleared after successful order creation
- All customer-specific data filtered by authenticated customer ID

This complete order flow provides a robust, secure, and user-friendly eCommerce experience with integrated payment processing.
