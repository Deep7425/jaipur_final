@extends('layout.admin.Master')

@section('title', 'Customers - Jaipur Jazbaa Admin')

@section('description', 'Manage all system users and customers')

@section('content')
<div class="flex items-center flex-wrap justify-between gap20 mb-27">
    <h3>Customers</h3>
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
            <div class="text-tiny">All Customers</div>
        </li>
    </ul>
</div>

<div class="wg-box">

    <div class="wg-table table-all-user">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>User</th>
                        <th>Email</th>
                        <th class="text-center">Total Orders</th>
                        {{-- <th>OTP</th> --}}
                    </tr>
                </thead>
                <tbody>
                    @if(count($data) > 0)
                    @foreach($data as $customers)
                    <tr>
                        <td>{{$customers->id}}</td>
                        <td class="pname">

                            <div class="name">
                                <a href="#" class="body-title-2">{{$customers->name}}</a>
                            </div>
                        </td>
                        <td>{{$customers->email}}</td>
                   <td class="text-center">
                        <a href="{{ url('/admin/orders?user=' . $customers->id) }}" target="_blank">
                            {{ $customers->orders_count }}
                        </a>
                    </td>

                        {{-- <td>{{$customers->otp}}</td> --}}
                    </tr>
                    @endforeach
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
