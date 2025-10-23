@extends('layout.website.Master')

@section('title', 'Jaipur Jazbaa - Timeless Elegance Redefined')

@section('description', 'Discover our exquisite collection of handcrafted Indian wear, where tradition meets contemporary style. Shop Kurta Sets, Kaftans, and Occasion Wear.')

@section('content')


  <style>

    .logo__image {
      max-width: 220px;
    }
  </style>



  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">Account Details</h2>
      <div class="row">
        <div class="col-lg-3">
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
        <div class="col-lg-9">
          <div class="page-content my-account__edit">
            <div class="my-account__edit-form">
             <div id="formMessage"></div>
             <form id="accountEditForm"
                        name="account_edit_form"
                        action="{{ route('updateAccount') }}"
                        method="POST"
                        class="needs-validation"
                        novalidate="">
                    @csrf
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-floating my-3">
                      <input type="text" class="form-control" placeholder="Full Name" name="name" value="{{$data->name}}" required="">
                      <label for="name">Name</label>
                    </div>
                  </div>

                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="email" class="form-control" placeholder="Email Address" name="email" value="{{$data->email}}"
                        required="">
                      <label for="account_email">Email Address</label>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="my-3">
                      <h5 class="text-uppercase mb-0">Password Change</h5>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="password" class="form-control" id="old_password" name="old_password"
                        placeholder="Old password" required="">
                      <label for="old_password">Old password</label>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="password" class="form-control" id="new_password" name="new_password"
                        placeholder="New password" required="">
                      <label for="account_new_password">New password</label>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="password" class="form-control" cfpwd="" data-cf-pwd="#new_password"
                        id="new_password_confirmation" name="new_password_confirmation"
                        placeholder="Confirm new password" required="">
                      <label for="new_password_confirmation">Confirm new password</label>
                      <div class="invalid-feedback">Passwords did not match!</div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="my-3">
                      <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                  </div>
                </div>
              </form>
            </div>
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


  <script>
$(document).ready(function() {

  $('#accountEditForm').on('submit', function(e) {
    e.preventDefault(); // prevent normal form submission

    let form = $(this);
    let formData = form.serialize(); // serialize all form fields

    // Clear previous messages
    $('#formMessage').html('');

    $.ajax({
      url: form.attr('action'),
      method: 'POST',
      data: formData,
      beforeSend: function() {
        // Optional: show loading spinner or disable button
        form.find('button[type="submit"]').prop('disabled', true).text('Saving...');
      },
      success: function(response) {
        $('#formMessage').html(`
          <div class="alert alert-success">${response.message}</div>
        `);
      },
      error: function(xhr) {
        if (xhr.status === 422) {
          // Validation error
          let errors = xhr.responseJSON.errors;
          let errorHtml = '<div class="alert alert-danger"><ul>';
          $.each(errors, function(key, value) {
            errorHtml += `<li>${value[0]}</li>`;
          });
          errorHtml += '</ul></div>';
          $('#formMessage').html(errorHtml);
        } else {
          $('#formMessage').html(`
            <div class="alert alert-danger">Something went wrong. Please try again.</div>
          `);
        }
      },
      complete: function() {
        // Reset button state
        form.find('button[type="submit"]').prop('disabled', false).text('Save Changes');
      }
    });
  });

});
</script>


  @endsection
