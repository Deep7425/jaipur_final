@extends('layout.website.Master')

@section('title', 'Jaipur Jazbaa - Timeless Elegance Redefined')

@section('description', 'Discover our exquisite collection of handcrafted Indian wear, where tradition meets
    contemporary style. Shop Kurta Sets, Kaftans, and Occasion Wear.')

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





    <main class="pt-90" style="padding-top: 0px;">
        <div class="mb-4 pb-4"></div>
        <section class="my-account container">
            <h2 class="page-title">Orders</h2>
            <div class="row">
                <div class="col-lg-2">
                    <ul class="account-nav">
                        <li><a href="{{ route('user-profile') }}" class="menu-link menu-link_us-s">Dashboard</a></li>
                        <li><a href="{{ route('Orders') }}" class="menu-link menu-link_us-s">Orders</a></li>
                        <li><a href="{{ route('shippingAddress') }}" class="menu-link menu-link_us-s">Addresses</a></li>
                        <li><a href="{{ route('editAccount') }}" class="menu-link menu-link_us-s">Account Details</a></li>
                        <li><a href="{{ route('wishlist') }}" class="menu-link menu-link_us-s">Wishlist</a></li>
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
                    <div class="wg-table table-all-user">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 120px">Order No</th>
                                        <th>Customer Name</th>
                                        <th class="text-center">Phone</th>
                                        <th class="text-center">Total Amount</th>
                                        <th class="text-center">Payment Status</th>
                                        <th class="text-center">Order Status</th>
                                        <th class="text-center">Order Date</th>
                                        <th class="text-center">Tracking No</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($orders->count() > 0)
                                        @foreach($orders as $order)
                                        <tr>
                                            <td class="text-center">
                                                <strong>{{ $order->order_number ?? 'JJ' . str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</strong>
                                            </td>
                                            <td class="text-center">{{ $order->customer->name ?? 'N/A' }}</td>
                                            <td class="text-center">{{ $order->shippingAddress->phone ?? 'N/A' }}</td>
                                            <td class="text-center">
                                                <strong>₹{{ number_format($order->total_amount, 2) }}</strong>
                                            </td>
                                            <td class="text-center">
                                                @if($order->payment_status === 'paid')
                                                    <span class="badge bg-success">Paid</span>
                                                @elseif($order->payment_status === 'unpaid')
                                                    <span class="badge bg-warning" style="color: black;">Unpaid</span>
                                                @else
                                                    <span class="badge bg-danger">Refunded</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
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
                                            <td class="text-center">{{ $order->created_at->format('M d, Y') }}</td>
                                            <td class="text-center">
                                                @if($order->tracking_number)
                                                    <code>{{ $order->tracking_number }}</code>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('OrderDetails', ['id' => $order->id]) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="View Order Details">
                                                    <i class="fa fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="9" class="text-center py-4">
                                                <div class="alert alert-info mb-0">
                                                    <i class="fa fa-info-circle"></i> No orders found.
                                                    <a href="{{ route('shop') }}" class="alert-link">Start shopping now!</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="divider"></div>

                    <!-- Pagination -->
                    @if($orders->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $orders->links() }}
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
