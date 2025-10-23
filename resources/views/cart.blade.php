@extends('layout.website.Master')

@section('title', 'Shopping Cart - Jaipur Jazbaa')

@section('description', 'Review your selected items and proceed to checkout for your Jaipur Jazbaa purchase.')

@section('content')
<section class="shop-checkout container" style="margin-top: 9rem !important;">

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

  <h2 class="page-title">Cart</h2>
  <div class="checkout-steps">
    <a href="{{url('/cart')}}" class="checkout-steps__item active">
      <span class="checkout-steps__item-number">01</span>
      <span class="checkout-steps__item-title">
        <span>Shopping Bag</span>
        <em>Manage Your Items List</em>
      </span>
    </a>
    <a href="{{url('/checkout')}}" class="checkout-steps__item">
      <span class="checkout-steps__item-number">02</span>
      <span class="checkout-steps__item-title">
        <span>Shipping and Checkout</span>
        <em>Checkout Your Items List</em>
      </span>
    </a>
    <a href="{{url('/order-confirmation')}}" class="checkout-steps__item">
      <span class="checkout-steps__item-number">03</span>
      <span class="checkout-steps__item-title">
        <span>Confirmation</span>
        <em>Review And Submit Your Order</em>
      </span>
    </a>
  </div>

  <div class="shopping-cart">
    <div class="cart-table__wrapper">
      <table class="cart-table">
        <thead>
          <tr>
            <th>Product</th>
            <th></th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @if(count($cart) > 0)
            @foreach($cart as $id => $item)
            <tr>
              <td>
                <div class="shopping-cart__product-item">
                  <img loading="lazy" src="{{url('public/assets/images/products/thumbnails/'.$item['image'])}}" width="120" height="120" alt="{{$item['name']}}" />
                </div>
              </td>
              <td>
                <div class="shopping-cart__product-item__detail">
                  <h4>{{$item['name']}}</h4>
                  <ul class="shopping-cart__product-item__options">
                    <li>SKU: {{$item['slug']}}</li>
                  </ul>
                </div>
              </td>
              <td>₹{{number_format($item['price'], 2)}}</td>
              <td>
             <form action="{{ route('update-cart') }}" method="POST" class="cart-quantity-form" id="cartForm_{{ $id }}">
                @csrf
                <div class="qty-control position-relative">
                    <div class="qty-control__reduce" onclick="decreaseQuantity({{ $id }})">-</div>

                    <input
                    type="number"
                    name="quantities[{{ $id }}]"
                    value="{{ $item['quantity'] }}"
                    min="1"
                    class="qty-control__number text-center"
                    id="qty_{{ $id }}"
                    onchange="document.getElementById('cartForm_{{ $id }}').submit()"
                    >

                    <div class="qty-control__increase" onclick="increaseQuantity({{ $id }})">+</div>
                </div>
                </form>

              </td>
              <td>₹{{number_format($item['price'] * $item['quantity'], 2)}}</td>
              <td>
                <a href="{{route('remove-from-cart', $id)}}" class="remove-cart">
                  <svg width="10" height="10" viewBox="0 0 10 10" fill="#767676" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0.259435 8.85506L9.11449 0L10 0.885506L1.14494 9.74056L0.259435 8.85506Z" />
                    <path d="M0.885506 0.0889838L9.74057 8.94404L8.85506 9.82955L0 0.97449L0.885506 0.0889838Z" />
                  </svg>
                </a>
              </td>
            </tr>
            @endforeach
          @else
            <tr>
              <td colspan="6" class="text-center py-5">
                <div class="alert alert-info">
                  <h5>Your cart is empty</h5>
                  <p>Continue shopping to add items to your cart.</p>
                  <a href="{{route('shop')}}" class="btn btn-primary">Continue Shopping</a>
                </div>
              </td>
            </tr>
          @endif
        </tbody>
      </table>

      <div class="cart-table-footer">
        <form action="#" class="position-relative bg-body">
          <input class="form-control" type="text" name="coupon_code" placeholder="Coupon Code">
          <input class="btn-link fw-medium position-absolute top-0 end-0 h-100 px-4" type="submit"
            value="APPLY COUPON">
        </form>
        <form action="{{route('update-cart')}}" method="POST" style="display: inline;">
          @csrf
          <button type="submit" class="btn btn-light">UPDATE CART</button>
        </form>
      </div>
    </div>

    <div class="shopping-cart__totals-wrapper">
      <div class="sticky-content">
     <div class="shopping-cart__totals">
            <h3>Cart Totals</h3>
            @php
                $shippingCharge = $cartTotal > 1000 ? 0 : 100;
                $grandTotal = $cartTotal + $shippingCharge;
            @endphp

            <table class="cart-totals">
                <tbody>
                <tr>
                    <th>Subtotal</th>
                    <td id="subtotal">₹{{ number_format($cartTotal, 2) }}</td>
                </tr>

                <tr>
                    <th>Shipping</th>
                    <td>
                    @if ($cartTotal > 1000)
                        <span class="" >Free Shipping</span>
                    @else
                        <span class="text-danger">Delivery Charge: ₹{{ number_format($shippingCharge, 2) }}</span>
                    @endif
                    </td>
                </tr>

                <tr>
                    <th>Shipping Charges</th>
                    <td id="shipping-charges">₹{{ number_format($shippingCharge, 2) }}</td>
                </tr>

                <tr>
                    <th>Total</th>
                    <td id="total">₹{{ number_format($grandTotal, 2) }}</td>
                </tr>
                </tbody>
            </table>

            <p class="mt-2 text-muted" style="font-size: 14px;">
                Prices inclusive of all Taxes.
            </p>
            </div>


        <div class="mobile_fixed-btn_wrapper">
          <div class="button-wrapper container">
            <a href="#" id="checkoutBtn" class="btn btn-primary btn-checkout ">PROCEED TO CHECKOUT</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@section('additional_js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const subtotal = {{ $cartTotal }};
    const totalElement = document.getElementById('total');
    const shippingChargesElement = document.getElementById('shipping-charges');
    const checkoutBtn = document.getElementById('checkoutBtn');

    let selectedShipping = 0;

    // ✅ Auto-apply free shipping if subtotal > 1000, else ₹100 delivery charge
    if (subtotal > 1000) {
        selectedShipping = 0;
        shippingChargesElement.textContent = '₹0.00';
        totalElement.textContent = '₹' + subtotal.toFixed(2);
        sessionStorage.setItem('selectedShipping', 0);
        sessionStorage.setItem('shippingMethod', 'free_shipping');
    } else {
        selectedShipping = 100;
        const totalWithShipping = subtotal + selectedShipping;
        shippingChargesElement.textContent = '₹' + selectedShipping.toFixed(2);
        totalElement.textContent = '₹' + totalWithShipping.toFixed(2);
        sessionStorage.setItem('selectedShipping', selectedShipping);
        sessionStorage.setItem('shippingMethod', 'normal_shipping');
        sessionStorage.setItem('totalWithShipping', totalWithShipping);
    }

    // 🟢 Checkout button click handler
    checkoutBtn.addEventListener('click', function(e) {
        e.preventDefault();

        // Calculate final total (already stored in session)
        const totalWithShipping = subtotal + selectedShipping;
        sessionStorage.setItem('selectedShipping', selectedShipping);
        sessionStorage.setItem('totalWithShipping', totalWithShipping);

        // Redirect directly to shipping page
        window.location.href = "{{ route('shipping') }}";
    });

    // 🕒 Auto-hide alerts (toast messages)
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    });
});

// Quantity functions (unchanged)
function increaseQuantity(productId) {
    const input = document.querySelector(`input[name="quantities[${productId}]"]`);
    input.value = parseInt(input.value) + 1;
    input.form.submit();
}

function decreaseQuantity(productId) {
    const input = document.querySelector(`input[name="quantities[${productId}]"]`);
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
        input.form.submit();
    }
}
</script>
@endsection
@endsection
