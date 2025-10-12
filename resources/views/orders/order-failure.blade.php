@extends('layout.website.Master')

@section('title', 'Order Failed - Jaipur Jazbaa')

@section('description', 'Your order could not be processed.')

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
                <!-- Error Message -->
                <div class="text-center mb-5">
                    <div class="error-icon mb-4">
                        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="12" r="10" fill="#dc3545" opacity="0.1"/>
                            <path d="M15 9L9 15M9 9L15 15" stroke="#dc3545" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h2 class="text-danger mb-3">Order Failed</h2>
                    <p class="lead">We're sorry, but your order could not be processed at this time.</p>
                </div>

                <!-- Error Details -->
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Error Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger">
                            <strong>Error:</strong> {{ $errorMessage }}
                        </div>
                        <p>This could be due to:</p>
                        <ul>
                            <li>Payment gateway issues</li>
                            <li>Network connectivity problems</li>
                            <li>Insufficient funds in your account</li>
                            <li>Card/bank restrictions</li>
                        </ul>
                    </div>
                </div>

                <!-- What You Can Do -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">What You Can Do</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Try Again</h6>
                                <p>You can retry placing your order. Your cart items are still saved.</p>
                                <a href="{{ route('checkout') }}" class="btn btn-primary">Retry Order</a>
                            </div>
                            <div class="col-md-6">
                                <h6>Contact Support</h6>
                                <p>If the problem persists, please contact our support team.</p>
                                <a href="{{ route('contact') }}" class="btn btn-outline-primary">Contact Support</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Alternative Payment Methods</h5>
                    </div>
                    <div class="card-body">
                        <p>You can try using a different payment method:</p>
                        <div class="row">
                            <div class="col-md-4 text-center mb-3">
                                <div class="payment-method">
                                    <i class="fas fa-credit-card fa-2x text-primary mb-2"></i>
                                    <p>Credit/Debit Card</p>
                                </div>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <div class="payment-method">
                                    <i class="fas fa-university fa-2x text-success mb-2"></i>
                                    <p>Net Banking</p>
                                </div>
                            </div>
                            <div class="col-md-4 text-center mb-3">
                                <div class="payment-method">
                                    <i class="fas fa-mobile-alt fa-2x text-info mb-2"></i>
                                    <p>UPI/Wallet</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="text-center">
                    <a href="{{ route('checkout') }}" class="btn btn-primary me-3">Try Again</a>
                    <a href="{{ route('cart') }}" class="btn btn-outline-secondary me-3">Back to Cart</a>
                    <a href="{{ route('shop') }}" class="btn btn-outline-primary">Continue Shopping</a>
                </div>

                <!-- Support Information -->
                <div class="card mt-4">
                    <div class="card-body text-center">
                        <h6>Need Help?</h6>
                        <p class="mb-2">Our customer support team is here to help you.</p>
                        <p class="mb-0">
                            <strong>Email:</strong> support@jaipurjazbaa.com |
                            <strong>Phone:</strong> +91-9876543210
                        </p>
                    </div>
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
