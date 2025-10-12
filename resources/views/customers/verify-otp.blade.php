@extends('layout.website.Master')

@section('title', 'Verify OTP - Jaipur Jazba')

@section('description', 'Verify your email address with the OTP sent to complete your account setup.')

@section('content')

<style>
.auth-container {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding: 2rem 0;
}

.auth-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    padding: 3rem;
    margin: 2rem 0;
    max-width: 500px;
    width: 100%;
}

.auth-header {
    text-align: center;
    margin-bottom: 2rem;
}

.auth-header h1 {
    color: var(--text-dark);
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.auth-header p {
    color: #666;
    margin-bottom: 0;
}

.otp-input {
    font-size: 2rem;
    text-align: center;
    letter-spacing: 1rem;
    padding: 1.5rem;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    transition: all 0.3s ease;
    margin-bottom: 2rem;
}

.otp-input:focus {
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 0.2rem rgba(160, 134, 96, 0.25);
    outline: none;
}

.btn-auth {
    background: linear-gradient(135deg, var(--text-dark) 0%, var(--secondary-color) 100%);
    color: white;
    border: none;
    padding: 1rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    width: 100%;
    margin-bottom: 1rem;
}

.btn-auth:hover {
    background: linear-gradient(135deg, var(--secondary-color) 0%, #a08660 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.btn-resend {
    background: transparent;
    color: var(--secondary-color);
    border: 2px solid var(--secondary-color);
    padding: 0.8rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-resend:hover {
    background: var(--secondary-color);
    color: white;
}

.otp-info {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    text-align: center;
}

.otp-info i {
    font-size: 3rem;
    color: var(--secondary-color);
    margin-bottom: 1rem;
}

@media (max-width: 768px) {
    .auth-card {
        margin: 1rem;
        padding: 2rem;
    }

    .otp-input {
        font-size: 1.5rem;
        letter-spacing: 0.5rem;
    }
}
</style>

<!-- Success/Error Messages -->
@if(session('success'))
  <div class="container" style="position: fixed; top: 128px; left: 0; right: 0; z-index: 1000;">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
@endif

@if(session('error'))
  <div class="container" style="position: fixed; top: 128px; left: 0; right: 0; z-index: 1000;">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
@endif

@if(session('info'))
  <div class="container" style="position: fixed; top: 128px; left: 0; right: 0; z-index: 1000;">
    <div class="alert alert-info alert-dismissible fade show" role="alert">
      {{ session('info') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
@endif

<section class="auth-container">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="auth-card">
          <div class="auth-header">
            <h1 class="font-playfair">Verify Your Email</h1>
            <p>Enter the 6-digit code sent to your email</p>
          </div>

          <div class="otp-info">
            <i class="fa fa-envelope-o"></i>
            <p class="mb-0">We've sent a verification code to your email address. Please check your inbox and enter the code below.</p>
          </div>

          <form method="POST" action="{{ route('customer.verify-otp.post') }}">
            @csrf

            <div class="mb-3">
              <input type="text"
                     class="form-control otp-input @error('otp') is-invalid @enderror"
                     id="otp"
                     name="otp"
                     placeholder="000000"
                     maxlength="6"
                     pattern="[0-9]{6}"
                     required
                     autocomplete="off">
              @error('otp')
                <div class="invalid-feedback text-center">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit" class="btn btn-auth">
              <i class="fa fa-check me-2"></i>Verify Code
            </button>
          </form>

          <a href="{{ route('customer.resend-otp') }}" class="btn btn-resend">
            <i class="fa fa-refresh me-2"></i>Resend Code
          </a>

          <div class="text-center mt-3">
            <small class="text-muted">
              Didn't receive the code? Check your spam folder or
              <a href="{{ route('customer.resend-otp') }}" class="text-decoration-none">resend it</a>
            </small>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@section('additional_css')
<script>
// Auto-hide alerts after 3 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.parentNode.removeChild(alert);
                    }
                }, 500);
            }
        }, 3000);
    });

    // Auto-focus on OTP input
    const otpInput = document.getElementById('otp');
    if (otpInput) {
        otpInput.focus();

        // Only allow numbers
        otpInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
});
</script>
@endsection
