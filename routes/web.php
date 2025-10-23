<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\OrderController;

// Website Routes
Route::get('/', [WebsiteController::class, 'index'])->name('index');
Route::get('/shop/{slug?}', [WebsiteController::class, 'shop'])->name('shop');
Route::get('/login', [WebsiteController::class, 'login'])->name('login');
Route::get('/register', [WebsiteController::class, 'register'])->name('register');
Route::get('privacy-policy', [WebsiteController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('term-condition', [WebsiteController::class, 'termCondition'])->name('term-condition');
Route::get('shipping-delivery', [WebsiteController::class, 'shippingDelivery'])->name('shippingDelivery');
Route::post('newsletter', [WebsiteController::class, 'newsletter'])->name('newsletter');



Route::get('cancellation-refund', [WebsiteController::class, 'cancellationRefund'])->name('cancellationRefund');

// Cart Routes (Protected by Customer Authentication)
Route::middleware('customer.auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('add-to-cart');
    Route::post('/update-cart', [CartController::class, 'updateCart'])->name('update-cart');
    Route::get('/remove-from-cart/{id}', [CartController::class, 'removeFromCart'])->name('remove-from-cart');

    Route::post('/update-shipping-method', [CartController::class, 'updateShipping'])->name('update-shipping-method');


    // Wishlist Routes (Protected by Customer Authentication)
    Route::get('/wishlist', [CartController::class, 'wishlist'])->name('wishlist');
    Route::get('/add-to-wishlist/{id}', [CartController::class, 'addToWishlist'])->name('add-to-wishlist');
    Route::get('/remove-from-wishlist/{id}', [CartController::class, 'removeFromWishlist'])->name('remove-from-wishlist');
    Route::get('/move-to-cart/{id}', [CartController::class, 'moveToCart'])->name('move-to-cart');
});

// Customer Authentication Routes
Route::prefix('customer')->name('customer.')->group(function () {
    // Guest routes (not logged in)
    Route::middleware('guest:customer')->group(function () {
        Route::get('/register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
        Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.post');
        Route::get('/verify-otp', [CustomerAuthController::class, 'showOtpForm'])->name('verify-otp');
        Route::post('/verify-otp', [CustomerAuthController::class, 'verifyOtp'])->name('verify-otp.post');
        Route::get('/resend-otp', [CustomerAuthController::class, 'resendOtp'])->name('resend-otp');
        Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.post');
        Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPasswordForm'])->name('forgot-password');
        Route::post('/forgot-password/send-otp', [CustomerAuthController::class, 'sendOtp'])->name('forgot-password.send-otp');
        Route::get('/reset-password', [CustomerAuthController::class, 'showResetPasswordForm'])->name('reset-password');
        Route::post('/reset-password', [CustomerAuthController::class, 'resetPassword'])->name('reset-password.post');
    });

    // Authenticated routes
    Route::middleware('customer.auth')->group(function () {
        Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
    });
});

  Route::post('/logout', [CustomerAuthController::class, 'logoutCustomer'])->name('logout');

Route::get('/about', [WebsiteController::class, 'about'])->name('about');
Route::get('/contact', [WebsiteController::class, 'contact'])->name('contact');
Route::post('/contacts', [WebsiteController::class, 'contactSubmit'])->name('contact.submit');

Route::get('/checkout', [WebsiteController::class, 'checkout'])->name('checkout');
Route::get('/confirmOrder', [WebsiteController::class, 'confirmOrder'])->name('confirmOrder');
Route::get('/my-account', [WebsiteController::class, 'myAccount'])->name('my-account');
Route::get('/product-details/{slug}', [WebsiteController::class, 'productDetails'])->name('product-details');
Route::get('/product-list', [WebsiteController::class, 'productList'])->name('product-list');


// Order Management Routes (Protected by Customer Authentication)
Route::middleware('customer.auth')->group(function () {
    Route::get('/user-profile', [OrderController::class, 'userProfile'])->name('user-profile');
    Route::get('/edit-account', [OrderController::class, 'editAccount'])->name('editAccount');
    Route::get('/shipping-address', [OrderController::class, 'manageAddresses'])->name('shippingAddress');
    Route::get('/orders', [OrderController::class, 'myOrders'])->name('Orders');
    Route::get('/order-details/{id}', [OrderController::class, 'getOrderDetails'])->name('OrderDetails');
    Route::get('/account-review', [OrderController::class, 'AccountReview'])->name('AccountReview');

    Route::post('/update-account', [OrderController::class, 'updateAccount'])->name('updateAccount');

    // Order Actions
    Route::post('/orders', [OrderController::class, 'storeOrder'])->name('orders.store');
    Route::put('/orders/{id}/status', [OrderController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::put('/orders/{id}/cancel', [OrderController::class, 'cancelOrder'])->name('orders.cancel');

    // Address Management (Legacy - shipping_addresses table)
    Route::post('/shipping-address', [OrderController::class, 'addAddress'])->name('shipping-address.store');
    Route::get('/address-form', [OrderController::class, 'addAddressForm'])->name('addAddressForm.store');

    // Address Management (New - addresses table)
    // Route::post('/addresses', [OrderController::class, 'addNewAddress'])->name('addresses.store');
    // Route::put('/addresses/{id}', [OrderController::class, 'updateAddress'])->name('addresses.update');
    // Route::delete('/addresses/{id}', [OrderController::class, 'deleteAddress'])->name('addresses.delete');
    Route::patch('/addresses/{id}/default', [OrderController::class, 'setDefaultAddress'])->name('addresses.set-default');
    Route::patch('/make-addresses/{id}/default', [OrderController::class, 'setDefaultAddress'])->name('makeDefaultAddress');


Route::get('/account/address/edit/{id}', [OrderController::class, 'editAddress'])->name('editAddress');

Route::post('/update-address/{id}', [OrderController::class, 'updateAddress'])->name('updateAddress');

Route::delete('/delete-address/{id}', [OrderController::class, 'deleteAddress'])->name('deleteAddress');


});

// Order Flow Routes (Protected by Customer Authentication)
Route::middleware('customer.auth')->group(function () {
    // Cart and Checkout Flow
    Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
    Route::post('/cart/shipping-method', [OrderController::class, 'setShippingMethod'])->name('cart.shipping-method');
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


Route::get('/faq', [WebsiteController::class, 'FaQ'])->name('FaQ');

// Test Razorpay Configuration (Remove in production)
Route::get('/test-razorpay', function() {
    $keyId = config('razorpay.key_id');
    $keySecret = config('razorpay.key_secret');

    return response()->json([
        'key_id' => $keyId,
        'key_secret_set' => !empty($keySecret),
        'config_loaded' => !empty($keyId)
    ]);
});

// Admin Authentication Routes (Public)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
});

// Admin Protected Routes
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/', [AdminHomeController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Products - Using Resource Controller with explicit names
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products-edit', [ProductController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::patch('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::get('/products-delete', [ProductController::class, 'deleteProduct'])->name('products.destroy');

    // Additional product routes
    Route::post('/products/{product}/toggle-thumbnail', [ProductController::class, 'toggleThumbnailStatus'])->name('products.toggle-thumbnail');
    Route::post('/products/{product}/toggle-featured', [ProductController::class, 'toggleFeatured'])->name('products.toggle-featured');
    Route::post('/products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');

    // Brands
    Route::get('/brands', [AdminHomeController::class, 'brands'])->name('brands');
    Route::get('/brands/create', [AdminHomeController::class, 'addBrand'])->name('brands.create');
    Route::post('/brands/store', [AdminHomeController::class, 'storeBrand'])->name('brands.storeBrand');

    // Categories
    Route::get('/categories', [AdminHomeController::class, 'categories'])->name('categories');
    Route::get('/categories/create', [AdminHomeController::class, 'addCategory'])->name('categories.create');
    Route::post('/categories', [AdminHomeController::class, 'storeCategory'])->name('categories.store');

    // Orders
    Route::get('/orders', [AdminHomeController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [AdminHomeController::class, 'orderDetails'])->name('orders.details');
    Route::get('/order-tracking', [AdminHomeController::class, 'orderTracking'])->name('order-tracking');

    Route::get('/add-coupon', [AdminHomeController::class, 'addCoupon'])->name('addCoupon');
Route::post('/coupons/store', [AdminHomeController::class, 'storeCoupon'])->name('add-coupon');
    // Slider - Using Resource Controller
    Route::resource('slider', SliderController::class);
    Route::post('/slider/update-order', [SliderController::class, 'updateOrder'])->name('slider.update-order');
    Route::post('/slider/{slider}/toggle-status', [SliderController::class, 'toggleStatus'])->name('slider.toggle-status');

    // Other Admin Pages
    Route::get('/coupons', [AdminHomeController::class, 'coupons'])->name('coupons');
    Route::get('/users', [AdminHomeController::class, 'users'])->name('users');
    Route::get('/settings', [AdminHomeController::class, 'settings'])->name('settings');
});
