@extends('layout.admin.Master')

@section('title', 'Orders - Jaipur Jazbaa Admin')

@section('description', 'Manage all orders for Jaipur Jazbaa')

@section('content')
<div class="flex items-center flex-wrap justify-between gap20 mb-27">
    <h3>Orders</h3>
    <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
        <li>
            <a href="{{url('/admin')}}">
                <div class="text-tiny">Dashboard</div>
            </a>
        </li>
        <li>
            <i class="icon-chevron-right"></i>
        </li>
        <li>
            <div class="text-tiny">Orders</div>
        </li>
    </ul>
</div>

<div class="wg-box">
    <div class="flex items-center justify-between gap10 flex-wrap">
        <div class="wg-filter flex-grow">
            <form class="form-search" action="{{url('/admin/orders')}}" method="GET">
                <fieldset class="name">
                    <input type="text" placeholder="Search orders..." class="" name="search"
                        tabindex="2" value="{{request('search')}}" aria-required="true">
                </fieldset>
                <div class="button-submit">
                    <button class="" type="submit"><i class="icon-search"></i></button>
                </div>
            </form>
        </div>
    </div>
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
                                                <a href="{{ route('admin.orders.details', ['id' => $order->id]) }}"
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
    <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
        <!-- Pagination will be added here when implementing backend -->
    </div>
</div>
@endsection
