<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\ShippingAddress;
use App\Models\Address;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

use Razorpay\Api\Api;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmationMail;


class OrderController extends Controller
{

    public function userProfile(Request $request)
    {
        $id = Auth::guard('customer')->id();
        $data = Customer::where('id', $id)->first();

        // Get recent orders for dashboard
        $recentOrders = $data->recentOrders(5);

        return view('orders.my-account', compact('data', 'recentOrders'));
    }

    public function editAccount(Request $request)
    {
        $id = Auth::guard('customer')->id();
        $data = Customer::where('id', $id)->first();

        return view('orders.account-details', compact('data'));
    }

    public function shippingAddress(Request $request)
    {
        $id = Auth::guard('customer')->id();
        $addresses = ShippingAddress::where('customer_id', $id)->get();

        return view('orders.account-address', compact('addresses'));
    }

    public function Orders(Request $request)
    {
        $customerId = Auth::guard('customer')->id();

        $orders = Order::where('customer_id', $customerId)
            ->with(['customer', 'orderDetails.product', 'shippingAddress'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.account-orders', compact('orders'));
    }

    public function OrderDetails(Request $request, $id)
    {
        try {
            $customerId = Auth::guard('customer')->id();

            $order = Order::where('id', $id)
                ->where('customer_id', $customerId)
                ->with(['orderDetails.product', 'shippingAddress', 'customer'])
                ->firstOrFail();

            return view('orders.account-orders-details', compact('order'));

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('Orders')
                ->with('error', 'Order not found or you do not have permission to view this order.');
        }
    }

    public function AccountReview(Request $request)
    {
        return view('orders.account-review');
    }

    /**
     * Store a new order with order details and shipping address
     */
    public function storeOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cart_items' => 'required|array',
            'cart_items.*.product_id' => 'required|exists:products,id',
            'cart_items.*.quantity' => 'required|integer|min:1',
            'shipping_address' => 'required|array',
            'shipping_address.full_name' => 'required|string|max:255',
            'shipping_address.phone' => 'required|string|max:20',
            'shipping_address.email' => 'required|email|max:255',
            'shipping_address.address_line1' => 'required|string|max:255',
            'shipping_address.address_line2' => 'nullable|string|max:255',
            'shipping_address.city' => 'required|string|max:100',
            'shipping_address.state' => 'required|string|max:100',
            'shipping_address.pincode' => 'required|string|max:10',
            'shipping_address.country' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $customerId = Auth::guard('customer')->id();
            $cartItems = $request->cart_items;
            $shippingAddressData = $request->shipping_address;

            // Calculate total amount
            $totalAmount = 0;
            foreach ($cartItems as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subtotal = $product->price * $item['quantity'];
                $totalAmount += $subtotal;
            }

            // Create order
            $order = Order::create([
                'customer_id' => $customerId,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_status' => 'unpaid',
            ]);

            // Create order details
            foreach ($cartItems as $item) {
                $product = Product::findOrFail($item['product_id']);
                $price = $product->price;
                $quantity = $item['quantity'];
                $subtotal = $price * $quantity;

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);
            }

            // Create shipping address
            ShippingAddress::create([
                'customer_id' => $customerId,
                'order_id' => $order->id,
                'full_name' => $shippingAddressData['full_name'],
                'phone' => $shippingAddressData['phone'],
                'email' => $shippingAddressData['email'],
                'address_line1' => $shippingAddressData['address_line1'],
                'address_line2' => $shippingAddressData['address_line2'] ?? null,
                'city' => $shippingAddressData['city'],
                'state' => $shippingAddressData['state'],
                'pincode' => $shippingAddressData['pincode'],
                'country' => $shippingAddressData['country'] ?? 'India',
                'is_default' => false,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'order_id' => $order->id,
                'order_number' => $order->order_number
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to place order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,returned',
            'payment_status' => 'nullable|in:unpaid,paid,refunded',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $order = Order::findOrFail($id);

            $updateData = ['status' => $request->status];
            if ($request->has('payment_status')) {
                $updateData['payment_status'] = $request->payment_status;
            }

            $order->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully',
                'order' => $order
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all orders for logged-in customer
     */
    public function myOrders(Request $request)
    {
        $customerId = Auth::guard('customer')->id();
        $orders = Order::where('customer_id', $customerId)
            ->with(['orderDetails.product', 'shippingAddress'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.account-orders', compact('orders'));
    }

    /**
     * Get single order details
     */
    public function getOrderDetails(Request $request, $id)
    {
        $customerId = Auth::guard('customer')->id();
        $order = Order::where('id', $id)
            ->where('customer_id', $customerId)
            ->with(['orderDetails.product', 'shippingAddress', 'customer'])
            ->firstOrFail();
        return view('orders.account-orders-details', compact('order'));
    }

    /**
     * Manage customer addresses (using new Address model)
     */
    public function manageAddresses(Request $request)
    {
        $customerId = Auth::guard('customer')->id();
        $addresses = ShippingAddress::with('Customer')->where('customer_id', $customerId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.account-address', compact('addresses'));
    }

    /**
     * Manage customer addresses (legacy - using shipping_addresses table)
     */
    public function manageShippingAddresses(Request $request)
    {
        $customerId = Auth::guard('customer')->id();
        $addresses = ShippingAddress::where('customer_id', $customerId)
            ->whereNull('order_id') // Only saved addresses, not order-specific ones
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.account-address', compact('addresses'));
    }

        /**
     * Cancel order
     */
    public function cancelOrder(Request $request, $id)
    {
        try {
            $customerId = Auth::guard('customer')->id();
            $order = Order::where('id', $id)
                ->where('customer_id', $customerId)
                ->firstOrFail();

            // Only allow cancellation if order is pending or processing
            if (!in_array($order->status, ['pending', 'processing'])) {
                return redirect()->back()
                    ->with('error', 'Order cannot be cancelled at this stage');
            }

            $order->update([
                'status' => 'cancelled',
                'payment_status' => $order->payment_status === 'paid' ? 'refunded' : 'unpaid'
            ]);

            return redirect()->back()
                ->with('success', 'Order cancelled successfully');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to cancel order: ' . $e->getMessage());
        }
    }

    /**
     * Add new shipping address
     */
    public function addAddress(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'country' => 'nullable|string|max:100',
            'is_default' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $customerId = Auth::guard('customer')->id();

            $addressData = $request->only([
                'full_name', 'phone', 'email', 'address_line1', 'address_line2',
                'city', 'state', 'pincode', 'country'
            ]);
            $addressData['customer_id'] = $customerId;
            $addressData['is_default'] = $request->boolean('is_default');

            $address = ShippingAddress::create($addressData);

            if ($address->is_default) {
                $address->setAsDefault();
            }

            return response()->json(['success' => true, 'message' => 'Address added successfully']);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to add address: ' . $e->getMessage()], 500);
        }
    }




    public function addAddressForm(Request $request)
    {
        return view('orders.account-address-add');
    }

    // public function updateAddress(Request $request, $id)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'type' => 'required|in:shipping,billing,both',
    //         'full_name' => 'required|string|max:255',
    //         'phone' => 'required|string|max:20',
    //         'email' => 'required|email|max:255',
    //         'address_line1' => 'required|string|max:255',
    //         'address_line2' => 'nullable|string|max:255',
    //         'city' => 'required|string|max:100',
    //         'state' => 'required|string|max:100',
    //         'pincode' => 'required|string|max:10',
    //         'country' => 'nullable|string|max:100',
    //         'is_default' => 'nullable|boolean',
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect()->back()
    //             ->withErrors($validator)
    //             ->withInput();
    //     }

    //     try {
    //         $customerId = Auth::guard('customer')->id();
    //         $address = Address::where('id', $id)
    //             ->where('customer_id', $customerId)
    //             ->firstOrFail();

    //         $updateData = [
    //             'type' => $request->type,
    //             'full_name' => $request->full_name,
    //             'phone' => $request->phone,
    //             'email' => $request->email,
    //             'address_line1' => $request->address_line1,
    //             'address_line2' => $request->address_line2,
    //             'city' => $request->city,
    //             'state' => $request->state,
    //             'pincode' => $request->pincode,
    //             'country' => $request->country ?? 'India',
    //             'is_default' => $request->boolean('is_default'),
    //         ];

    //         $address->update($updateData);

    //         // If this is set as default, unset others of the same type
    //         if ($address->is_default) {
    //             $address->setAsDefault();
    //         }

    //         return redirect()->route('shippingAddress')
    //             ->with('success', 'Address updated successfully');

    //     } catch (\Exception $e) {
    //         return redirect()->back()
    //             ->with('error', 'Failed to update address: ' . $e->getMessage())
    //             ->withInput();
    //     }
    // }

    /**
     * Delete address (soft delete)
     */
    // public function deleteAddress(Request $request, $id)
    // {
    //     try {
    //         $customerId = Auth::guard('customer')->id();
    //         $address = Address::where('id', $id)
    //             ->where('customer_id', $customerId)
    //             ->firstOrFail();

    //         $address->softDelete();

    //         return redirect()->route('shippingAddress')
    //             ->with('success', 'Address deleted successfully');

    //     } catch (\Exception $e) {
    //         return redirect()->back()
    //             ->with('error', 'Failed to delete address: ' . $e->getMessage());
    //     }
    // }

    /**
     * Set address as default
     */
    public function setDefaultAddress(Request $request, $id)
    {
        try {
            $customerId = Auth::guard('customer')->id();
            $address = Address::where('id', $id)
                ->where('customer_id', $customerId)
                ->firstOrFail();

            $address->setAsDefault();

            return redirect()->route('shippingAddress')
                ->with('success', 'Address set as default successfully');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to set default address: ' . $e->getMessage());
        }
    }

    /**
     * Cart Page - Display cart items
     */
    public function cart(Request $request)
    {
        $cart = Session::get('cart', []);
        $cartTotal = 0;

        foreach ($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }

        // dd($cart);

        // $cartData = Cart::where('')->

         return view('cart', compact('cart', 'cartTotal'));
    }

    /**
     * Set shipping method from cart
     */
    public function setShippingMethod(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shipping_method' => 'required|string',
            'shipping_charges' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid shipping method data'
            ], 400);
        }

        try {
            // Store shipping method and charges in session
            Session::put('shipping_method', $request->shipping_method);
            Session::put('shipping_charges', $request->shipping_charges);

            return response()->json([
                'success' => true,
                'message' => 'Shipping method updated successfully',
                'shipping_method' => $request->shipping_method,
                'shipping_charges' => $request->shipping_charges
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update shipping method: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Shipping Page - Display and manage shipping address
     */
    public function shipping(Request $request)
    {
        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty');
        }

        $customerId = Auth::guard('customer')->id();
        $shippingAddress = ShippingAddress::where('customer_id', $customerId)
            ->whereNull('order_id')
            ->where('is_default', true)
            ->first();

        // If no default address, get the first saved address
        if (!$shippingAddress) {
            $shippingAddress = ShippingAddress::where('customer_id', $customerId)
                ->whereNull('order_id')
                ->first();
        }


        return view('shipping', compact('shippingAddress'));
    }

    /**
     * Update shipping address
     */
    public function updateShippingAddress(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'country' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $customerId = Auth::guard('customer')->id();

            $addressData = [
                'customer_id' => $customerId,
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2,
                'city' => $request->city,
                'state' => $request->state,
                'pincode' => $request->pincode,
                'country' => $request->country ?? 'India',
                'is_default' => true,
            ];

            // Update existing address or create new one
            $shippingAddress = ShippingAddress::where('customer_id', $customerId)
                ->whereNull('order_id')
                ->where('is_default', true)
                ->first();

            if ($shippingAddress) {
                $shippingAddress->update($addressData);
            } else {
                $shippingAddress = ShippingAddress::create($addressData);
            }

            // Store address in session for checkout
            Session::put('shipping_address', $shippingAddress->toArray());

            // Store shipping charges from session storage
            $shippingCharges = Session::get('shipping_charges', 0);
            $shippingMethod = Session::get('shipping_method', 'free_shipping');
            Session::put('shipping_charges', $shippingCharges);
            Session::put('shipping_method', $shippingMethod);

            return redirect()->route('checkout')
                ->with('success', 'Shipping address updated successfully');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update shipping address: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Checkout Page - Display order summary and payment options
     */
public function checkout(Request $request)
{
    $cart = Session::get('cart', []);

    if (empty($cart)) {
        return redirect()->route('cart')->with('error', 'Your cart is empty');
    }

    $shippingAddress = Session::get('shipping_address');

    if (!$shippingAddress) {
        return redirect()->route('shipping')->with('error', 'Please provide shipping address');
    }

    $cartTotal = 0;
    foreach ($cart as $item) {
        $cartTotal += $item['price'] * $item['quantity'];
    }

    // ✅ Apply shipping logic based on cart total
    if ($cartTotal > 1000) {
        $shippingCharges = 0;
        $shippingMethod = 'free_shipping';
    } else {
        $shippingCharges = 100;
        $shippingMethod = 'standard_shipping';
    }

    // Calculate total with shipping
    $totalWithShipping = $cartTotal + $shippingCharges;

    // Store order data in session
    Session::put('order_data', [
        'cart' => $cart,
        'shipping_address' => $shippingAddress,
        'subtotal' => $cartTotal,
        'shipping_charges' => $shippingCharges,
        'shipping_method' => $shippingMethod,
        'total_amount' => $totalWithShipping,
    ]);

    // dd($cart ,$cartTotal, $shippingCharges , $totalWithShipping , $shippingMethod , $shippingAddress );

    return view('checkout', compact('cart', 'cartTotal', 'shippingCharges', 'totalWithShipping', 'shippingMethod', 'shippingAddress'));
}


    /**
     * Process Payment with Razorpay
     */
    public function processPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment data'
            ], 400);
        }

        try {
            DB::beginTransaction();

            $customerId = Auth::guard('customer')->id();
            $orderData = Session::get('order_data');

            // Validate cart and order data
            if (!$orderData || empty($orderData['cart'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart is empty or order data not found'
                ], 400);
            }

            if (!isset($orderData['shipping_address'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Shipping address not found'
                ], 400);
            }

            // ✅ Verify Razorpay signature
            $generatedSignature = hash_hmac(
                'sha256',
                $request->razorpay_order_id . '|' . $request->razorpay_payment_id,
                config('razorpay.key_secret')
            );

            if ($generatedSignature !== $request->razorpay_signature) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid payment signature'
                ], 400);
            }

            // ✅ Generate unique order number (JJ + auto-incrementing number)
            $lastOrder = Order::orderBy('id', 'desc')->first();
            $orderNumber = 'JJ' . str_pad(($lastOrder ? $lastOrder->id + 1 : 1), 4, '0', STR_PAD_LEFT);

            // ✅ Generate random tracking number
            $trackingNumber = rand(100000, 999999);

            // ✅ Create shipping address entry for this order
            $shippingAddress = ShippingAddress::create([
                'customer_id' => $customerId,
                'full_name' => $orderData['shipping_address']['full_name'],
                'phone' => $orderData['shipping_address']['phone'],
                'email' => $orderData['shipping_address']['email'],
                'address_line1' => $orderData['shipping_address']['address_line1'],
                'address_line2' => $orderData['shipping_address']['address_line2'] ?? '',
                'city' => $orderData['shipping_address']['city'],
                'state' => $orderData['shipping_address']['state'],
                'pincode' => $orderData['shipping_address']['pincode'],
                'country' => $orderData['shipping_address']['country'] ?? 'India',
                'is_default' => false,
            ]);

            // ✅ Prepare billing address as concatenated string
            $billingAddress = implode(', ', array_filter([
                $orderData['shipping_address']['full_name'],
                $orderData['shipping_address']['phone'],
                $orderData['shipping_address']['email'],
                $orderData['shipping_address']['address_line1'],
                $orderData['shipping_address']['address_line2'] ?? '',
                $orderData['shipping_address']['city'],
                $orderData['shipping_address']['state'],
                $orderData['shipping_address']['pincode'],
                $orderData['shipping_address']['country'] ?? 'India'
            ]));

            // ✅ Create order with all required fields
            $order = Order::create([
                'customer_id' => $customerId,
                'order_number' => $orderNumber,
                'tracking_number' => $trackingNumber,
                'total_amount' => $orderData['total_amount'],
                'subtotal' => $orderData['subtotal'],
                'shipping_charges' => $orderData['shipping_charges'],
                'shipping_method' => $orderData['shipping_method'],
                'shipping_address_id' => $shippingAddress->id,
                'billing_address' => $billingAddress,
                'status' => 'pending',
                'payment_status' => 'paid',
                'payment_method' => 'razorpay',
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);

            // ✅ Create order details (items) for each product in cart
            foreach ($orderData['cart'] as $productId => $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                    'size' => $item['size'],
                ]);
            }

            // ✅ Send order confirmation email to customer
            try {
                Mail::to($orderData['shipping_address']['email'])->send(new OrderConfirmationMail($order));
            } catch (\Exception $emailException) {
                // Log email error but don't fail the order
                \Log::error('Failed to send order confirmation email: ' . $emailException->getMessage(), [
                    'order_id' => $order->id,
                    'customer_email' => $orderData['shipping_address']['email']
                ]);
            }

            // ✅ Clear cart and session data after successful order
            Session::forget(['cart', 'order_data', 'shipping_address']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'tracking_number' => $order->tracking_number,
                'redirect_url' => route('order.confirmation', $order->id)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to process payment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Order Confirmation Page
     */
    public function orderConfirmation(Request $request, $orderId)
    {
        $customerId = Auth::guard('customer')->id();
        $order = Order::where('id', $orderId)
            ->where('customer_id', $customerId)
            ->with(['orderDetails.product', 'shippingAddress'])
            ->firstOrFail();

        return view('orders.order-confirmation', compact('order'));
    }

    /**
     * Order Failure Page
     */
    public function orderFailure(Request $request)
    {
        $errorMessage = $request->get('error', 'Payment failed. Please try again.');

        return view('orders.order-failure', compact('errorMessage'));
    }

    /**
     * Create Razorpay Order
     */
    public function createRazorpayOrder(Request $request)
    {

            $orderData = Session::get('order_data');

            if (!$orderData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order data not found'
                ], 400);
            }

            $amount = $orderData['total_amount'] * 100; // Convert to paise
            $receiptId = 'order_' . time();

            $razorpayOrder = [
                'amount' => $amount,
                'currency' => 'INR',
                'receipt' => $receiptId,
                'notes' => [
                    'customer_id' => Auth::guard('customer')->id(),
                    'order_total' => $orderData['total_amount']
                ]
            ];

            // Initialize Razorpay
            $api = new Api(config('razorpay.key_id'), config('razorpay.key_secret'));
            $order = $api->order->create($razorpayOrder);

            // dd($order);

            return response()->json([
                'success' => true,
                'order_id' => $order['id'],
                'amount' => $amount,
                'currency' => 'INR',
                'key' => config('razorpay.key_id')
            ]);


    }


public function updateAccount(Request $request)
{
    $customer = Auth::guard('customer')->user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'old_password' => 'required',
        'new_password' => 'nullable|min:6|confirmed',
    ]);

    if (!Hash::check($request->old_password, $customer->password)) {
        return response()->json(['message' => 'Old password is incorrect.'], 400);
    }

    $customer->name = $request->name;
    $customer->email = $request->email;

    if (!empty($request->new_password)) {
        $customer->password = Hash::make($request->new_password);
    }

    $customer->save();

    return response()->json(['message' => 'Account details updated successfully.']);
}


  public function editAddress($id)
    {
        // dd("dd");

        $address = ShippingAddress::where('id', $id)->firstOrFail();


        return view('orders.edit-address', compact('address'));
    }

    // Update Address


public function updateAddress(Request $request, $id)
{
    $request->validate([
        'full_name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'required|string|max:15',
        'address_line1' => 'required|string|max:255',
        'city' => 'required|string|max:100',
        'state' => 'required|string|max:100',
        'pincode' => 'required|string|max:10',
    ]);

    $address = ShippingAddress::findOrFail($id);
    $address->update($request->all());

    return response()->json([
        'success' => true,
        'message' => 'Address updated successfully!',
    ]);
}


    // Delete Address
public function deleteAddress($id)
{
    try {
        $address = ShippingAddress::findOrFail($id);
        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete address.'
        ], 500);
    }
}



}
