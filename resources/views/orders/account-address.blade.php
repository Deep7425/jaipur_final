@extends('layout.website.Master')

@section('title', 'Jaipur Jazbaa - Timeless Elegance Redefined')
@section('description', 'Discover our exquisite collection of handcrafted Indian wear, where tradition meets contemporary style. Shop Kurta Sets, Kaftans, and Occasion Wear.')

@section('content')

<style>
  .logo__image {
    max-width: 220px;
  }

  .my-account__address-item {
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
  }

  .my-account__address-item__title h5 {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .my-account__address-item__title a {
    font-size: 14px;
    color: #007bff;
    text-decoration: underline;
  }

  .notice {
    color: #555;
  }
  .active{
    text-decoration: underline;
    color: #d4ca0d;
  }
</style>

<main class="pt-90">
  <div class="mb-4 pb-4"></div>
  <section class="my-account container">
    <h2 class="page-title">Addresses</h2>
    <div class="row">
      <div class="col-lg-3">
        <ul class="account-nav">
          <li><a href="{{route('user-profile')}}" class="menu-link menu-link_us-s">Dashboard</a></li>
          <li><a href="{{route('Orders')}}" class="menu-link menu-link_us-s">Orders</a></li>
          <li>
            <a href="{{ route('shippingAddress') }}"
               class="menu-link menu-link_us-s {{ Route::is('shippingAddress') ? 'active' : '' }}">
               Addresses
            </a>
          </li>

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

      <div class="col-lg-9">
        <div class="page-content my-account__address">
          <div class="row align-items-center mb-3">
            <div class="col-md-6">
              <p class="notice">The following addresses will be used on the checkout page by default.</p>
            </div>
            <div class="col-md-6 text-end">
              <a href="{{ route('addAddressForm.store') }}" class="btn btn-sm btn-info">Add New</a>
            </div>
          </div>

          <div class="my-account__address-list row">
            <h5 class="mb-4">Shipping Addresses</h5>

            @if(isset($addresses) && $addresses->count() > 0)
              @foreach($addresses as $address)
                <div class="my-account__address-item col-md-6">
                  <div class="my-account__address-item__title">
                    <h5>
                      {{ $address->full_name }}
                      @if($address->is_default)
                        <i class="fa fa-check-circle text-success" title="Default Address"></i>
                      @endif
                    </h5>
                    {{-- <a href="{{ route('editAddress', $address->id) }}">Edit</a> --}}
                      <div>
                    <a href="{{ route('editAddress', $address->id) }}" class="btn btn-sm btn-warning me-2">Edit</a>
                    <button class="btn btn-sm btn-danger delete-address" data-id="{{ $address->id }}">Delete</button>
                </div>
                  </div>

                  <div class="my-account__address-item__detail">
                    <p>{{ $address->address_line1 }}</p>
                    @if($address->address_line2)
                      <p>{{ $address->address_line2 }}</p>
                    @endif
                    <p>{{ $address->city }}, {{ $address->state }}</p>
                    <p>{{ $address->pincode }}</p>
                    <p>{{ $address->country ?? 'India' }}</p>
                    <br>
                    <p><strong>Mobile:</strong> {{ $address->phone }}</p>
                    <p><strong>Email:</strong> {{ $address->email }}</p>

                    @if(!$address->is_default)
                      <form action="{{ route('makeDefaultAddress', $address->id) }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-primary">Set as Default</button>
                      </form>
                    @endif
                  </div>
                </div>
              @endforeach
            @else
              <div class="col-12">
                <p>No addresses found. <a href="{{ route('addAddressForm.store') }}">Add your first address</a>.</p>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<hr class="mt-5 text-secondary" />

<div id="scrollTop" class="visually-hidden end-0"></div>
<div class="page-overlay"></div>




<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $(document).on('click', '.delete-address', function(e) {
    e.preventDefault();
    let addressId = $(this).data('id');
    let button = $(this);

    if (!confirm('Are you sure you want to delete this address?')) return;

    $.ajax({
      url: "{{ url('delete-address') }}/" + addressId,
      method: "DELETE",
      data: {
        _token: "{{ csrf_token() }}"
      },
      beforeSend: function() {
        button.prop('disabled', true).text('Deleting...');
      },
      success: function(response) {
        if (response.success) {
          button.closest('.my-account__address-item').fadeOut(400, function() {
            $(this).remove();
          });
          alert('Address deleted successfully!');
        } else {
          alert(response.message || 'Something went wrong.');
        }
      },
      error: function(xhr) {
        alert('Server error! Please try again later.');
      },
      complete: function() {
        button.prop('disabled', false).text('Delete');
      }
    });
  });
</script>


@endsection
