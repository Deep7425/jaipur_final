@extends('layout.website.Master')

@section('title', 'Shipping Address - Jaipur Jazbaa')

@section('description', 'Update your shipping address for your Jaipur Jazbaa order.')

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
        <h2 class="page-title">Shipping Address</h2>
        <div class="checkout-steps">
            <a href="{{route('cart')}}" class="checkout-steps__item">
                <span class="checkout-steps__item-number">01</span>
                <span class="checkout-steps__item-title">
                    <span>Shopping Bag</span>
                    <em>Manage Your Items List</em>
                </span>
            </a>
            <a href="{{route('shipping')}}" class="checkout-steps__item active">
                <span class="checkout-steps__item-number">02</span>
                <span class="checkout-steps__item-title">
                    <span>Shipping Address</span>
                    <em>Update Your Address</em>
                </span>
            </a>
            <a href="{{route('checkout')}}" class="checkout-steps__item">
                <span class="checkout-steps__item-number">03</span>
                <span class="checkout-steps__item-title">
                    <span>Checkout</span>
                    <em>Review And Submit Your Order</em>
                </span>
            </a>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form name="shipping-form" action="{{route('shipping.update')}}" method="POST">
            @csrf
            <div class="checkout-form">
                <div class="billing-info__wrapper">
                    <div class="row">
                        <div class="col-6">
                            <h4>SHIPPING DETAILS</h4>
                        </div>
                        <div class="col-6 text-end">
                            @if($shippingAddress)
                                <small class="text-muted">Updating existing address</small>
                            @else
                                <small class="text-muted">Creating new address</small>
                            @endif
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-md-6">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="full_name"
                                       value="{{ old('full_name', $shippingAddress->full_name ?? '') }}" required>
                                <label for="full_name">Full Name *</label>
                                @error('full_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="phone"
                                       value="{{ old('phone', $shippingAddress->phone ?? '') }}" required>
                                <label for="phone">Phone Number *</label>
                                @error('phone')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating my-3">
                                <input type="email" class="form-control" name="email"
                                       value="{{ old('email', $shippingAddress->email ?? '') }}" required>
                                <label for="email">Email Address *</label>
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="pincode"
                                       value="{{ old('pincode', $shippingAddress->pincode ?? '') }}" required>
                                <label for="pincode">Pincode *</label>
                                @error('pincode')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating mt-3 mb-3">
                                <input type="text" class="form-control" name="state"
                                       value="{{ old('state', $shippingAddress->state ?? '') }}" required>
                                <label for="state">State *</label>
                                @error('state')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="city"
                                       value="{{ old('city', $shippingAddress->city ?? '') }}" required>
                                <label for="city">Town / City *</label>
                                @error('city')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="address_line1"
                                       value="{{ old('address_line1', $shippingAddress->address_line1 ?? '') }}" required>
                                <label for="address_line1">House no, Building Name *</label>
                                @error('address_line1')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="address_line2"
                                       value="{{ old('address_line2', $shippingAddress->address_line2 ?? '') }}">
                                <label for="address_line2">Road Name, Area, Colony</label>
                                @error('address_line2')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="country"
                                       value="{{ old('country', $shippingAddress->country ?? 'India') }}" required>
                                <label for="country">Country *</label>
                                @error('country')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="checkout__totals-wrapper">
                    <div class="sticky-content">
                <div class="checkout__totals">
                    <h3>Order Summary</h3>
                    <div class="alert alert-info">
                        <h6>Shipping Method Selected</h6>
                        <p class="mb-1" id="shipping-method-display">Free Shipping</p>
                        <p class="mb-1" id="shipping-charges-display">Shipping Charges: ₹0.00</p>
                        <p class="mb-0">After updating your address, you'll proceed to the checkout page to complete your payment.</p>
                    </div>
                </div>
                        <div class="d-flex gap-3">
                            <a href="{{route('cart')}}" class="btn btn-light">Back to Cart</a>
                            <button type="submit" class="btn btn-primary">Continue to Checkout</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</main>

<hr class="mt-5 text-secondary" />

<div id="scrollTop" class="visually-hidden end-0"></div>
<div class="page-overlay"></div>

<script src="assets/js/plugins/jquery.min.js"></script>
<script src="assets/js/plugins/bootstrap-slider.min.js"></script>
<script src="assets/js/plugins/swiper.min.js"></script>
<script src="assets/js/plugins/countdown.js"></script>
<script src="assets/js/theme.js"></script>

<script>
// Auto-hide alerts after 5 seconds and display shipping info
document.addEventListener('DOMContentLoaded', function() {
    // Display shipping method from session storage
    const selectedShipping = sessionStorage.getItem('selectedShipping') || 0;
    const shippingMethod = sessionStorage.getItem('shippingMethod') || 'free_shipping';

    const shippingMethodDisplay = document.getElementById('shipping-method-display');
    const shippingChargesDisplay = document.getElementById('shipping-charges-display');

    if (shippingMethodDisplay && shippingChargesDisplay) {
        let methodText = '';
        switch(shippingMethod) {
            case 'free_shipping':
                methodText = 'Free Shipping';
                break;
            case 'normal_shipping':
                methodText = 'Normal Shipping';
                break;
            case 'express_shipping':
                methodText = 'Express Delivery';
                break;
            case 'local_pickup':
                methodText = 'Store Pickup';
                break;
            default:
                methodText = 'Free Shipping';
        }

        shippingMethodDisplay.textContent = methodText;
        shippingChargesDisplay.textContent = 'Shipping Charges: ₹' + parseFloat(selectedShipping).toFixed(2);
    }

    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.parentNode.removeChild(alert);
                    }
                }, 500);
            }
        }, 5000);
    });
});
</script>

@endsection
