@extends('layout.website.Master')

@section('title', 'Order Confirmation - Jaipur Jazbaa')

@section('description', 'Your order has been placed successfully.')

@section('content')

<style>
    #header {
        padding-top: 8px;
        padding-bottom: 8px;
    }

    .logo__image {
        max-width: 220px;
    }
</style>

<main class="pt-80">
    <div class="mb-4 pb-4"></div>
    <section class="shop-checkout container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Message -->
                <div class="text-center mb-5">
                    <div class="success-icon mb-4">
                        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="12" r="10" fill="#28a745" opacity="0.1"/>
                            <path d="M9 12L11 14L15 10" stroke="#28a745" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h2 class="text-success mb-3">Order Placed Successfully!</h2>
                    <p class="lead">Thank you for your order. We'll send you a confirmation email shortly.</p>
                </div>

                <!-- Order Details -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Order Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                                <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y h:i A') }}</p>
                                <p><strong>Payment Status:</strong>
                                    <span class="badge bg-success">{{ ucfirst($order->payment_status) }}</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Payment ID:</strong> {{ $order->razorpay_payment_id }}</p>
                                <p><strong>Total Amount:</strong> ₹{{ number_format($order->total_amount, 2) }}</p>
                                <p><strong>Order Status:</strong>
                                    <span class="badge bg-warning">{{ ucfirst($order->status) }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Shipping Address</h5>
                    </div>
                    <div class="card-body">
                        @if($order->shippingAddress)
                            <p><strong>{{ $order->shippingAddress->full_name }}</strong></p>
                            <p>{{ $order->shippingAddress->address_line1 }}</p>
                            @if($order->shippingAddress->address_line2)
                                <p>{{ $order->shippingAddress->address_line2 }}</p>
                            @endif
                            <p>{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} - {{ $order->shippingAddress->pincode }}</p>
                            <p>{{ $order->shippingAddress->country }}</p>
                            <p><strong>Phone:</strong> {{ $order->shippingAddress->phone }}</p>
                            <p><strong>Email:</strong> {{ $order->shippingAddress->email }}</p>
                        @endif
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Items</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderDetails as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ asset('public/assets/images/products/thumbnails/' . $item->product->thumbnail_image) }}"
                                                         alt="{{ $item->product->name }}" width="50" height="50" class="me-3">
                                                @endif
                                                <div>
                                                    <strong>{{ $item->product->name ?? 'Product' }}</strong>
                                                    @if($item->product && $item->product->sku)
                                                        <br><small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>₹{{ number_format($item->price, 2) }}</td>
                                        <td>₹{{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3">Total</th>
                                        <th>₹{{ number_format($order->total_amount, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Next Steps -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">What's Next?</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                You will receive an order confirmation email shortly
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-truck text-primary me-2"></i>
                                Your order will be processed and shipped within 1-2 business days
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-sms text-info me-2"></i>
                                You will receive SMS updates about your order status
                            </li>
                            <li class="mb-0">
                                <i class="fas fa-home text-warning me-2"></i>
                                Expected delivery: 3-5 business days
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="text-center">
                    <a href="{{ route('Orders') }}" class="btn btn-primary me-3">View All Orders</a>
                    <a href="{{ route('shop') }}" class="btn btn-outline-primary">Continue Shopping</a>
                </div>
            </div>
        </div>
    </section>
</main>

<hr class="mt-5 text-secondary" />

<div id="scrollTop" class="visually-hidden end-0"></div>
<div class="page-overlay"></div>

<script src="assets/js/plugins/jquery.min.js"></script>
{{-- <script src="assets/js/plugins/bootstrap-slider.min.js"></script> --}}
<script src="assets/js/plugins/swiper.min.js"></script>
<script src="assets/js/plugins/countdown.js"></script>
<script src="assets/js/theme.js"></script>

@endsection
