@extends('layout.website.Master')

@section('title', 'Jaipur Jazbaa - Timeless Elegance Redefined')

@section('description', 'Discover our exquisite collection of handcrafted Indian wear, where tradition meets contemporary style. Shop Kurta Sets, Kaftans, and Occasion Wear.')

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





  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">My Account</h2>
      <div class="row">
        <div class="col-lg-3">
          <ul class="account-nav">
            <li><a href="{{route('user-profile')}}" class="menu-link menu-link_us-s">Dashboard</a></li>
            <li><a href="{{route('Orders')}}" class="menu-link menu-link_us-s">Orders</a></li>
            <li><a href="{{route('shippingAddress')}}" class="menu-link menu-link_us-s">Addresses</a></li>
            <li><a href="{{route('editAccount')}}" class="menu-link menu-link_us-s">Account Details</a></li>
            <li><a href="{{route('wishlist')}}" class="menu-link menu-link_us-s">Wishlist</a></li>
            {{-- <li><a href="{{route('customer.logout')}}" class="menu-link menu-link_us-s">Logout</a></li> --}}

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
        <div class="col-lg-9">
          <div class="page-content my-account__dashboard">
            <p>Hello <strong>{{$data->name}}</strong></p>
            <p>From your account dashboard you can view your <a class="unerline-link" href="{{route('Orders')}}">recent
                orders</a>, manage your <a class="unerline-link" href="{{route('shippingAddress')}}">shipping
                addresses</a>, and <a class="unerline-link" href="{{route('editAccount')}}">edit your password and account
                details.</a></p>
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
