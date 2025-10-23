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
    .active{
    text-decoration: underline;
    color: #d4ca0d;
  }
  </style>


  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">Address</h2>
      <div class="row">
        <div class="col-lg-3">
            <ul class="account-nav">
            <li><a href="{{route('user-profile')}}" class="menu-link menu-link_us-s">Dashboard</a></li>
            <li><a href="{{route('Orders')}}" class="menu-link menu-link_us-s">Orders</a></li>
            <li>
                <a href="{{ route('shippingAddress') }}"
                   class="menu-link menu-link_us-s {{ Route::is('addAddressForm.store') ? 'active' : '' }}">
                   Addresses
                </a>
              </li>
            <li><a href="{{route('editAccount')}}" class="menu-link menu-link_us-s">Account Details</a></li>
            <li><a href="{{route('wishlist')}}" class="menu-link menu-link_us-s">Wishlist</a></li>

              <li>
                <form method="POST" action="{{ route('customer.logout') }}" class="d-inline">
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
              <div class="row">
                  <div class="col-6">
                      <p class="notice">The following addresses will be used on the checkout page by default.</p>
                  </div>
                  <div class="col-6 text-right">
                      <a href="{{route('shipping-address.store')}}" class="btn btn-sm btn-danger">Back</a>
                  </div>
              </div>

              <div class="row">
                  <div class="col-md-8">
                      <div class="card mb-5">
                          <div class="card-header">
                              <h5>Add New Address</h5>
                          </div>
                          <div class="card-body">
                            <form id="shippingAddressForm" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-floating my-3">
                                            <input type="text" class="form-control" name="full_name" placeholder="Full Name" required>
                                            <label for="full_name">Full Name *</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating my-3">
                                            <input type="text" class="form-control" name="phone" placeholder="Phone Number" required>
                                            <label for="phone">Phone Number *</label>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-floating my-3">
                                            <input type="text" class="form-control" name="pincode" placeholder="Pincode" required>
                                            <label for="pincode">Pincode *</label>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-floating mt-3 mb-3">
                                            <input type="text" class="form-control" name="state" placeholder="State" required>
                                            <label for="state">State *</label>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-floating my-3">
                                            <input type="text" class="form-control" name="city" placeholder="City" required>
                                            <label for="city">City *</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating my-3">
                                            <input type="text" class="form-control" name="address_line1" placeholder="House No / Building" required>
                                            <label for="address_line1">House No / Building *</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating my-3">
                                            <input type="text" class="form-control" name="address_line2" placeholder="Area / Colony">
                                            <label for="address_line2">Area / Colony</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-floating my-3">
                                            <input type="email" class="form-control" name="email" placeholder="Email" required>
                                            <label for="email">Email *</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" id="is_default" name="is_default">
                                            <label class="form-check-label" for="is_default">
                                                Make as Default address
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-12 text-right">
                                        <button type="submit" class="btn btn-success">Submit</button>
                                    </div>
                                </div>
                            </form>

                            <!-- Message container -->
                            <div id="responseMessage" class="mt-3"></div>

                          </div>
                      </div>
                  </div>
              </div>
              <hr>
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


  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    $('#shippingAddressForm').on('submit', function(e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        $.ajax({
            url: "{{ route('shipping-address.store') }}",
            method: "POST",
            data: formData,
            beforeSend: function() {
                $('#responseMessage').html('<div class="alert alert-info">Submitting...</div>');
            },
            success: function(response) {
                $('#responseMessage').html('<div class="alert alert-success">Address added successfully!</div>');
                form.trigger('reset');
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorList = '';
                    $.each(errors, function(key, value) {
                        errorList += '<li>' + value[0] + '</li>';
                    });
                    $('#responseMessage').html('<div class="alert alert-danger"><ul>' + errorList + '</ul></div>');
                } else {
                    $('#responseMessage').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
                }
            }
        });
    });

});
</script>



  @endsection
