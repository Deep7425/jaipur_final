@extends('layout.website.Master')

@section('title', 'Jaipur Jazbaa - Timeless Elegance Redefined')
@section('description', 'Discover our exquisite collection of handcrafted Indian wear, where tradition meets contemporary style. Shop Kurta Sets, Kaftans, and Occasion Wear.')

@section('content')
<main class="pt-90">
  <section class="container my-account">
    <h2 class="page-title mb-4">Edit Address</h2>

    {{-- Alert messages --}}
    <div id="alert-message"></div>

    <form id="updateAddressForm">
      @csrf
      <input type="hidden" name="id" value="{{ $address->id }}">

      <div class="row">
        <div class="col-md-6 mb-3">
          <label>Full Name</label>
          <input type="text" name="full_name" class="form-control" value="{{ $address->full_name }}" required>
        </div>

        <div class="col-md-6 mb-3">
          <label>Email</label>
          <input type="email" name="email" class="form-control" value="{{ $address->email }}" required>
        </div>

        <div class="col-md-6 mb-3">
          <label>Phone</label>
          <input type="text" name="phone" class="form-control" value="{{ $address->phone }}" required>
        </div>

        <div class="col-md-12 mb-3">
          <label>Address Line 1</label>
          <input type="text" name="address_line1" class="form-control" value="{{ $address->address_line1 }}" required>
        </div>

        <div class="col-md-12 mb-3">
          <label>Address Line 2 (optional)</label>
          <input type="text" name="address_line2" class="form-control" value="{{ $address->address_line2 }}">
        </div>

        <div class="col-md-4 mb-3">
          <label>City</label>
          <input type="text" name="city" class="form-control" value="{{ $address->city }}" required>
        </div>

        <div class="col-md-4 mb-3">
          <label>State</label>
          <input type="text" name="state" class="form-control" value="{{ $address->state }}" required>
        </div>

        <div class="col-md-4 mb-3">
          <label>Pincode</label>
          <input type="text" name="pincode" class="form-control" value="{{ $address->pincode }}" required>
        </div>

        <div class="col-md-12">
          <button type="submit" class="btn btn-primary">Update Address</button>
          <a href="{{ route('shippingAddress') }}" class="btn btn-secondary">Cancel</a>
        </div>
      </div>
    </form>
  </section>
</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $('#updateAddressForm').on('submit', function(e) {
    e.preventDefault();

    let formData = $(this).serialize();
    let id = $('input[name="id"]').val();

    $.ajax({
      url: "{{ url('update-address') }}/" + id, // Your route endpoint
      method: "POST",
      data: formData,
      beforeSend: function() {
        $('#alert-message').html('<div class="alert alert-info">Updating address...</div>');
      },
      success: function(response) {
        if (response.success) {
          $('#alert-message').html('<div class="alert alert-success">' + response.message + '</div>');
          setTimeout(() => {
            window.location.href = "{{ route('shippingAddress') }}";
          }, 1500);
        } else {
          $('#alert-message').html('<div class="alert alert-danger">' + response.message + '</div>');
        }
      },
      error: function(xhr) {
        if (xhr.status === 422) {
          let errors = xhr.responseJSON.errors;
          let errorList = '<ul>';
          $.each(errors, function(key, value) {
            errorList += '<li>' + value[0] + '</li>';
          });
          errorList += '</ul>';
          $('#alert-message').html('<div class="alert alert-danger">' + errorList + '</div>');
        } else {
          $('#alert-message').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
        }
      }
    });
  });
</script>
@endsection
