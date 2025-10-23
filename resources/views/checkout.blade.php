@extends('layout.website.Master')

@section('title', 'Shopping Cart - Jaipur Jazbaa')

@section('description', 'Review your selected items and proceed to checkout for your Jaipur Jazbaa purchase.')

@section('content')

@if(count($cart) == 0)
  <div class="container py-5">
    <div class="alert alert-warning text-center">
      <h4>Your cart is empty!</h4>
      <p>Please add some items to your cart before proceeding to checkout.</p>
      <a href="{{route('shop')}}" class="btn btn-primary">Continue Shopping</a>
    </div>
  </div>
@else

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
      <h2 class="page-title">Shipping and Checkout</h2>
      <div class="checkout-steps">
        <a href="{{route('cart')}}" class="checkout-steps__item active">
          <span class="checkout-steps__item-number">01</span>
          <span class="checkout-steps__item-title">
            <span>Shopping Bag</span>
            <em>Manage Your Items List</em>
          </span>
        </a>
        <a href="{{route('checkout')}}" class="checkout-steps__item active">
          <span class="checkout-steps__item-number">02</span>
          <span class="checkout-steps__item-title">
            <span>Shipping and Checkout</span>
            <em>Checkout Your Items List</em>
          </span>
        </a>
        <a href="{{route("confirmOrder")}}" class="checkout-steps__item">
          <span class="checkout-steps__item-number">03</span>
          <span class="checkout-steps__item-title">
            <span>Confirmation</span>
            <em>Review And Submit Your Order</em>
          </span>
        </a>
      </div>
      <form name="checkout-form" id="checkout-form">
        <div class="checkout-form">
          <div class="billing-info__wrapper">
            <div class="row">
              <div class="col-6">
                <h4>SHIPPING DETAILS</h4>
              </div>
              <div class="col-6">
              </div>
            </div>

            <div class="row mt-5">
              <div class="col-md-12">
                <div class="alert alert-info">
                  <h6>Shipping Address</h6>
                  <p class="mb-2"><strong>{{ $shippingAddress['full_name'] }}</strong></p>
                  <p class="mb-2">{{ $shippingAddress['address_line1'] }}</p>
                  @if($shippingAddress['address_line2'])
                    <p class="mb-2">{{ $shippingAddress['address_line2'] }}</p>
                  @endif
                  <p class="mb-2">{{ $shippingAddress['city'] }}, {{ $shippingAddress['state'] }} - {{ $shippingAddress['pincode'] }}</p>
                  <p class="mb-2">{{ $shippingAddress['country'] }}</p>
                  <p class="mb-0"><strong>Phone:</strong> {{ $shippingAddress['phone'] }} | <strong>Email:</strong> {{ $shippingAddress['email'] }}</p>
                  <a href="{{route('shipping')}}" class="btn btn-sm btn-outline-primary mt-2">Change Address</a>
                </div>
              </div>
            </div>
          </div>
          <div class="checkout__totals-wrapper">
            <div class="sticky-content">
              <div class="checkout__totals">
                <h3>Your Order</h3>
                <table class="checkout-cart-items">
                  <thead>
                    <tr>
                      <th>PRODUCT</th>
                      <th align="right">SUBTOTAL</th>
                    </tr>
                  </thead>
                  <tbody>
                    @if(count($cart) > 0)
                      @foreach($cart as $id => $item)
                      <tr>
                        <td>
                          {{$item['name']}} x {{$item['quantity']}}
                        </td>
                        <td align="right">
                          ₹{{number_format($item['price'] * $item['quantity'], 2)}}
                        </td>
                      </tr>
                      @endforeach
                    @else
                      <tr>
                        <td colspan="2" class="text-center">No items in cart</td>
                      </tr>
                    @endif
                  </tbody>
                </table>
                <table class="checkout-totals">
                  <tbody>
                    <tr>
                      <th>SUBTOTAL</th>
                      <td align="right">₹{{number_format($cartTotal, 2)}}</td>
                    </tr>
                    <tr>
                      <th>SHIPPING</th>
                      <td align="right">
                        @if($shippingCharges > 0)
                          ₹{{number_format($shippingCharges, 2)}}
                        @else
                          Free shipping
                        @endif
                      </td>
                    </tr>
                    <tr>
                      <th>TOTAL</th>
                      <td align="right">₹{{number_format($totalWithShipping, 2)}}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="checkout__payment-methods">
                <div class="form-check">
                  <input class="form-check-input form-check-input_fill" type="radio" name="checkout_payment_method"
                    id="checkout_payment_method_1" value="razorpay" checked>
                  <label class="form-check-label" for="checkout_payment_method_1">
                    Razorpay Payment Gateway
                    <p class="option-detail">
                      Pay securely using Razorpay. Supports Credit/Debit Cards, Net Banking, UPI, Wallets and more.
                    </p>
                  </label>
                </div>
                <div class="policy-text">
                  Your personal data will be used to process your order, support your experience throughout this
                  website, and for other purposes described in our <a href="{{route('privacy-policy')}}" target="_blank">privacy
                    policy</a>.
                </div>
              </div>
              <button type="button" class="btn btn-primary" id="place-order-btn">PLACE ORDER</button>
            </div>
          </div>
        </div>
      </form>
    </section>
  </main>
  @endif
  <hr class="mt-5 text-secondary" />




  <div id="scrollTop" class="visually-hidden end-0"></div>
  <div class="page-overlay"></div>


  <!-- Razorpay Integration -->
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

  <script>
   document.getElementById('place-order-btn').addEventListener('click', function() {
    this.disabled = true;
    this.textContent = 'Processing...';

    fetch('{{ route("payment.create-order") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert('Error: ' + data.message);
            this.disabled = false;
            this.textContent = 'PLACE ORDER';
            return;
        }

        var options = {
            "key": data.key,
            "amount": data.amount,
            "currency": data.currency,
            "name": "Jaipur Jazbaa",
            "description": "Order Payment",
            "order_id": data.order_id,
            "handler": function(response) {
                console.log("response==" , response)
                processPayment(response);
            },
            "prefill": {
                "name": "{{ $shippingAddress['full_name'] }}",
                "email": "{{ $shippingAddress['email'] }}",
                "contact": "{{ $shippingAddress['phone'] }}"
            },
            "notes": {
                "address": "{{ $shippingAddress['address_line1'] }}, {{ $shippingAddress['city'] }}, {{ $shippingAddress['state'] }}"
            },
            "theme": { "color": "#6a6e51" },
            "modal": {
                "ondismiss": function() {
                    document.getElementById('place-order-btn').disabled = false;
                    document.getElementById('place-order-btn').textContent = 'PLACE ORDER';
                }
            }
        };

        var rzp = new Razorpay(options);
        rzp.open();
    })
    .catch(err => {
        console.error(err);
        alert('An error occurred. Try again.');
        this.disabled = false;
        this.textContent = 'PLACE ORDER';
    });
});

function processPayment(response) {
    fetch('{{ route("payment.process") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            razorpay_order_id: response.razorpay_order_id,
            razorpay_payment_id: response.razorpay_payment_id,
            razorpay_signature: response.razorpay_signature
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.redirect_url;
        } else {
            window.location.href = '{{ route("order.failure") }}?error=' + encodeURIComponent(data.message);
        }
    })
    .catch(err => {
        console.error(err);
        window.location.href = '{{ route("order.failure") }}?error=' + encodeURIComponent('Payment processing failed');
    });
}

  </script>
@endsection
