@extends('layout.website.Master')

@section('title', 'Jaipur Jazbaa - Timeless Elegance Redefined')

@section('description', 'Discover our exquisite collection of handcrafted Indian wear, where tradition meets contemporary style. Shop Kurta Sets, Kaftans, and Occasion Wear.')

@section('content')

  <style>
    .pt-90 {
      padding-top: 90px !important;
    }

    .pr-6px {
      padding-right: 6px;
      text-transform: uppercase;
    }

    .my-account .page-title {
      font-size: 1.5rem;
      font-weight: 700;
      text-transform: uppercase;
      margin-bottom: 40px;
      border-bottom: 1px solid;
      padding-bottom: 13px;
    }

    .my-account .wg-box {
      display: -webkit-box;
      display: -moz-box;
      display: -ms-flexbox;
      display: -webkit-flex;
      display: flex;
      padding: 24px;
      flex-direction: column;
      gap: 24px;
      border-radius: 12px;
      background: var(--White);
      box-shadow: 0px 4px 24px 2px rgba(20, 25, 38, 0.05);
    }

    .bg-success {
      background-color: #40c710 !important;
    }

    .bg-danger {
      background-color: #f44032 !important;
    }

    .bg-warning {
      background-color: #f5d700 !important;
      color: #000;
    }

    .table-transaction>tbody>tr:nth-of-type(odd) {
      --bs-table-accent-bg: #fff !important;

    }

    .table-transaction th,
    .table-transaction td {
      padding: 0.625rem 1.5rem .25rem !important;
      color: #000 !important;
    }

    .table> :not(caption)>tr>th {
      padding: 0.625rem 1.5rem .25rem !important;
      background-color: #6a6e51 !important;
    }

    .table-bordered>:not(caption)>*>* {
      border-width: inherit;
      line-height: 32px;
      font-size: 14px;
      border: 1px solid #e1e1e1;
      vertical-align: middle;
    }

    .table-striped .image {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 50px;
      height: 50px;
      flex-shrink: 0;
      border-radius: 10px;
      overflow: hidden;
    }

    .table-striped td:nth-child(1) {
      min-width: 250px;
      padding-bottom: 7px;
    }

    .pname {
      display: flex;
      gap: 13px;
    }

    .table-bordered> :not(caption)>tr>th,
    .table-bordered> :not(caption)>tr>td {
      border-width: 1px 1px;
      border-color: #6a6e51;
    }
  </style>

  <style>
    #header {
      padding-top: 8px;
      padding-bottom: 8px;
    }

    .logo__image {
      max-width: 220px;
    }
  </style>





  <main class="pt-90" style="padding-top: 0px;">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">Order's Details</h2>
      <div class="row">
        <div class="col-lg-2">
         <ul class="account-nav">
            <li><a href="{{route('user-profile')}}" class="menu-link menu-link_us-s">Dashboard</a></li>
            <li><a href="{{route('Orders')}}" class="menu-link menu-link_us-s">Orders</a></li>
            <li><a href="{{route('shippingAddress')}}" class="menu-link menu-link_us-s">Addresses</a></li>
            <li><a href="{{route('editAccount')}}" class="menu-link menu-link_us-s">Account Details</a></li>
            <li><a href="{{route('wishlist')}}" class="menu-link menu-link_us-s">Wishlist</a></li>
            <li>
                <form method="POST" action="{{ route('customer.logout') }}" >
                  @csrf
                  <button type="submit" class="dropdown-item">
                    <i class="fa fa-sign-out me-2"></i>Logout
                  </button>
                </form>
           </li>

        </ul>
        </div>

        <div class="col-lg-10">
          <div class="wg-box mt-5 mb-5">
            <div class="row">
              <div class="col-6">
                <h5>Order Details</h5>
              </div>
              <div class="col-6 text-right">
                <a class="btn btn-sm btn-secondary" href="{{ route('Orders') }}">
                  <i class="fa fa-arrow-left"></i> Back to Orders
                </a>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-striped table-bordered table-transaction">
                <tbody>
                  <tr>
                    <th>Order Number</th>
                    <td><strong>{{ $order->order_number ?? 'JJ' . str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                    <th>Tracking Number</th>
                    <td>
                      @if($order->tracking_number)
                        <code>{{ $order->tracking_number }}</code>
                      @else
                        <span class="text-muted">Not assigned</span>
                      @endif
                    </td>
                    <th>Payment Method</th>
                    <td>{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'N/A')) }}</td>
                  </tr>
                  <tr>
                    <th>Order Date</th>
                    <td>{{ $order->created_at->format('M d, Y \a\t g:i A') }}</td>
                    <th>Customer Phone</th>
                    <td>{{ $order->shippingAddress->phone ?? $order->customer->phone ?? 'N/A' }}</td>
                    <th>Pin/Zip Code</th>
                    <td>{{ $order->shippingAddress->pincode ?? 'N/A' }}</td>
                  </tr>
                  <tr>
                    <th>Payment Status</th>
                    <td>
                      @if($order->payment_status === 'paid')
                        <span class="badge bg-success">Paid</span>
                      @elseif($order->payment_status === 'unpaid')
                        <span class="badge bg-warning" style="color: black;">Unpaid</span>
                      @else
                        <span class="badge bg-danger">Refunded</span>
                      @endif
                    </td>
                    <th>Order Status</th>
                    <td colspan="3">
                      @switch($order->status)
                        @case('pending')
                          <span class="badge bg-warning" style="color: black;">Pending</span>
                          @break
                        @case('processing')
                          <span class="badge bg-info">Processing</span>
                          @break
                        @case('shipped')
                          <span class="badge bg-primary">Shipped</span>
                          @break
                        @case('delivered')
                          <span class="badge bg-success">Delivered</span>
                          @break
                        @case('cancelled')
                          <span class="badge bg-danger">Cancelled</span>
                          @break
                        @case('returned')
                          <span class="badge bg-secondary">Returned</span>
                          @break
                        @default
                          <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                      @endswitch
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="wg-box wg-table table-all-user">
            <div class="row">
              <div class="col-6">
                <h5>Order Items</h5>
              </div>
              <div class="col-6 text-right">
                <span class="badge bg-info">{{ $order->orderDetails->count() }} Item(s)</span>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th>Product</th>
                    <th class="text-center">Price</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-center">Subtotal</th>
                    <th class="text-center">Size</th>
                    <th class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @if($order->orderDetails->count() > 0)
                    @foreach($order->orderDetails as $item)
                    <tr>
                      <td class="pname">
                        @if($item->product && $item->product->thumbnail_image)
                          <div class="image">
                            <img src="{{ asset('public/assets/images/products/thumbnails/' . $item->product->thumbnail_image) }}"
                                 alt="{{ $item->product->name }}" class="image">
                          </div>
                        @endif
                        <div class="name">
                          <a href="{{ route('product-details', $item->product->slug ?? '#') }}"
                             target="_blank" class="body-title-2">
                            {{ $item->product->name ?? 'Product Deleted' }}
                          </a>
                          @if($item->product && $item->product->sku)
                            <br><small class="text-muted">SKU: {{ $item->product->sku }}</small>
                          @endif
                        </div>
                      </td>
                      <td class="text-center">₹{{ number_format($item->price, 2) }}</td>
                      <td class="text-center">{{ $item->quantity }}</td>
                      <td class="text-center"><strong>₹{{ number_format($item->subtotal, 2) }}</strong></td>
                      <td  class="text-center">{{ $item->size }}</td>
                      <td class="text-center">
                        @if($item->product)
                          <a href="{{ route('product-details', $item->product->slug) }}"
                             target="_blank" class="btn btn-sm btn-outline-primary" title="View Product">
                            <i class="fa fa-eye"></i>
                          </a>
                        @else
                          <span class="text-muted">-</span>
                        @endif
                      </td>
                    </tr>
                    @endforeach
                  @else
                    <tr>
                      <td colspan="5" class="text-center py-3">
                        <span class="text-muted">No items found for this order.</span>
                      </td>
                    </tr>
                  @endif
                </tbody>
              </table>
            </div>
          </div>
          <div class="divider"></div>
          <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">

          </div>

          <div class="wg-box mt-5">
            <h5>Shipping Address</h5>
            <div class="my-account__address-item col-md-8">
               <div class="my-account__address-item__detail">
                  @if($order->shippingAddress)
                    <p><strong>{{ $order->shippingAddress->full_name }}</strong></p>
                    <p>{{ $order->shippingAddress->address_line1 }}</p>
                    @if($order->shippingAddress->address_line2)
                      <p>{{ $order->shippingAddress->address_line2 }}</p>
                    @endif
                    <p>{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }}</p>
                    <p>{{ $order->shippingAddress->pincode }}</p>
                    <p>{{ $order->shippingAddress->country }}</p>
                    <br>
                    <p><strong>Mobile:</strong> {{ $order->shippingAddress->phone }}</p>
                    <p><strong>Email:</strong> {{ $order->shippingAddress->email }}</p>
                  @else
                    <p class="text-muted">Shipping address not available</p>
                  @endif
                </div>
            </div>

            @if($order->billing_address)
            <div class="mt-4">
              <h6>Billing Address</h6>
              <div class="my-account__address-item__detail">
                <p class="text-muted">{{ $order->billing_address }}</p>
              </div>
            </div>
            @endif
          </div>

          <div class="wg-box mt-5">
            <h5>Payment Summary</h5>
            <div class="table-responsive">
              <table class="table table-striped table-bordered table-transaction">
                <tbody>
                  <tr>
                    <th>Subtotal</th>
                    <td><strong>₹{{ number_format($order->subtotal ?? $order->total_amount, 2) }}</strong></td>
                    <th>Shipping Charges</th>
                    <td>
                      @if($order->shipping_charges > 0)
                        ₹{{ number_format($order->shipping_charges, 2) }}
                      @else
                        <span class="text-success">Free</span>
                      @endif
                    </td>
                    <th>Shipping Method</th>
                    <td>{{ ucfirst(str_replace('_', ' ', $order->shipping_method ?? 'Standard')) }}</td>
                  </tr>
                  <tr>
                    <th>Total Amount</th>
                    <td><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
                    <th>Payment Method</th>
                    <td>{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'N/A')) }}</td>
                    <th>Payment Status</th>
                    <td>
                      @if($order->payment_status === 'paid')
                        <span class="badge bg-success">Paid</span>
                      @elseif($order->payment_status === 'unpaid')
                        <span class="badge bg-warning" style="color: black;">Unpaid</span>
                      @else
                        <span class="badge bg-danger">Refunded</span>
                      @endif
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          @if(in_array($order->status, ['pending', 'processing']))
          <div class="wg-box mt-5 text-right">
            <form action="{{ route('orders.cancel', $order->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to cancel this order?')">
              @csrf
              @method('PUT')
              <button type="submit" class="btn btn-danger">
                <i class="fa fa-times"></i> Cancel Order
              </button>
            </form>
          </div>
          @endif
        </div>

      </div>
    </section>
  </main>

  <hr class="mt-5 text-secondary" />



  <div id="scrollTop" class="visually-hidden end-0"></div>
  <div class="page-overlay"></div>



    @endsection
