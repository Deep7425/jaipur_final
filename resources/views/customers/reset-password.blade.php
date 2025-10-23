@extends('layout.website.Master')

@section('title', 'Reset Password - Jaipur Jazba')

@section('description', 'Set your new password for your Jaipur Jazba account.')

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

.form-floating {
    margin-bottom: 1.5rem;
}

.form-control {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 0.2rem rgba(160, 134, 96, 0.25);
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
}

.btn-auth:hover {
    background: linear-gradient(135deg, var(--secondary-color) 0%, #a08660 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.password-requirements {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
}

.password-requirements ul {
    margin-bottom: 0;
    padding-left: 1.5rem;
}

.password-requirements li {
    color: #666;
    margin-bottom: 0.25rem;
}

@media (max-width: 768px) {
    .auth-card {
        margin: 1rem;
        padding: 2rem;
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

<section class="auth-container">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="auth-card">
          <div class="auth-header">
            <h1 class="font-playfair">Reset Password</h1>
            <p>Enter your new password below</p>
          </div>

          <div class="password-requirements">
            <strong>Password Requirements:</strong>
            <ul>
              <li>At least 6 characters long</li>
              <li>Must be confirmed by typing it again</li>
            </ul>
          </div>

          <form method="POST" action="{{ route('customer.reset-password.post') }}">
            @csrf

            <div class="form-floating">
              <input type="password"
                     class="form-control @error('password') is-invalid @enderror"
                     id="password"
                     name="password"
                     placeholder="New Password"
                     required>
              <label for="password">New Password *</label>
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-floating">
              <input type="password"
                     class="form-control"
                     id="password_confirmation"
                     name="password_confirmation"
                     placeholder="Confirm Password"
                     required>
              <label for="password_confirmation">Confirm Password *</label>
            </div>

            <button type="submit" class="btn btn-auth">
              <i class="fa fa-save me-2"></i>Update Password
            </button>
          </form>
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

    // Password confirmation validation
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');

    function validatePassword() {
        if (password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity("Passwords don't match");
        } else {
            confirmPassword.setCustomValidity('');
        }
    }

    password.addEventListener('input', validatePassword);
    confirmPassword.addEventListener('input', validatePassword);
});
</script>
@endsection
