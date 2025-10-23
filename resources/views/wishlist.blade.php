@extends('layout.website.Master')

@section('title', 'My Wishlist - Jaipur Jazba')

@section('description', 'View and manage your wishlist items at Jaipur Jazba')

@section('content')

<style>
.wishlist-header {
  background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
  color: white;
  padding: 4rem 0 2rem;
}

.wishlist-item {
  background: white;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  overflow: hidden;
  margin-bottom: 2rem;
}

.wishlist-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.12);
}

.wishlist-image {
  width: 100%;
  height: 250px;
  object-fit: cover;
}

.btn-remove {
  background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 25px;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn-remove:hover {
  background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
  color: white;
  transform: translateY(-2px);
}

.btn-add-cart {
  background: linear-gradient(135deg, var(--text-dark) 0%, var(--secondary-color) 100%);
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 25px;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn-add-cart:hover {
  background: linear-gradient(135deg, var(--secondary-color) 0%, #a08660 100%);
  color: white;
  transform: translateY(-2px);
}

.empty-wishlist {
  text-align: center;
  padding: 4rem 0;
}

.empty-wishlist i {
  font-size: 4rem;
  color: #ccc;
  margin-bottom: 1rem;
}

.wishlist-actions {
  padding: 1.5rem;
}

.product-title {
  font-size: 1.2rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
  color: var(--text-dark);
}

.product-price {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--primary-color);
  margin-bottom: 1rem;
}
</style>

<!-- Success/Error Messages -->
@if(session('success'))
  <div class="container" style="position: absolute; top: 128px; left: 0; right: 0; z-index: 1000;">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
@endif

@if(session('error'))
  <div class="container" style="position: absolute; top: 128px; left: 0; right: 0; z-index: 1000;">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
@endif

@if(session('info'))
  <div class="container" style="position: absolute; top: 128px; left: 0; right: 0; z-index: 1000;">
    <div class="alert alert-info alert-dismissible fade show" role="alert">
      {{ session('info') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
@endif

<!-- Wishlist Header -->
<section class="wishlist-header">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <h1 class="display-4 font-playfair mb-3">My Wishlist</h1>
        <p class="lead mb-0">Your favorite products saved for later</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <div class="wishlist-stats">
          <h3 class="mb-0">{{ count($wishlist) }}</h3>
          <p class="mb-0">{{ count($wishlist) == 1 ? 'Item' : 'Items' }} in wishlist</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Wishlist Content -->
<section class="py-5">
  <div class="container">
    @if(count($wishlist) > 0)
      <div class="row">
        @foreach($wishlist as $item)
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="wishlist-item">
              <div class="position-relative">
                <img src="{{ url('public/assets/images/products/thumbnails/' . $item['image']) }}"
                     alt="{{ $item['name'] }}"
                     class="wishlist-image">
                <a href="{{ route('remove-from-wishlist', $item['id']) }}"
                   class="position-absolute top-0 end-0 p-3 text-danger"
                   title="Remove from wishlist">
                  <i class="fa fa-times fa-lg"></i>
                </a>
              </div>

              <div class="wishlist-actions">
                <h3 class="product-title">{{ $item['name'] }}</h3>
                <p class="product-price">₹{{ number_format($item['price']) }}</p>

                <div class="d-grid gap-2">
                  <a href="{{ route('move-to-cart', $item['id']) }}"
                     class="btn btn-add-cart">
                    <i class="fa fa-shopping-cart me-2"></i>Add to Cart
                  </a>
                  <a href="{{ route('product-details', $item['slug']) }}"
                     class="btn btn-outline-secondary">
                    View Details
                  </a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Action Buttons -->
      <div class="row mt-5">
        <div class="col-12 text-center">
          <a href="{{ route('shop') }}" class="btn btn-outline-primary btn-lg me-3">
            <i class="fa fa-arrow-left me-2"></i>Continue Shopping
          </a>
          @if(count($wishlist) > 0)
            <button type="button" class="btn btn-secondary btn-lg" id="clearWishlist">
              <i class="fa fa-trash me-2"></i>Clear Wishlist
            </button>
          @endif
        </div>
      </div>
    @else
      <!-- Empty Wishlist -->
      <div class="empty-wishlist">
        <i class="fa fa-heart-o"></i>
        <h2 class="font-playfair mb-3">Your wishlist is empty</h2>
        <p class="text-muted mb-4">Start adding products you love to your wishlist</p>
        <a href="{{ route('shop') }}" class="btn btn-elegant btn-lg">
          <i class="fa fa-shopping-bag me-2"></i>Start Shopping
        </a>
      </div>
    @endif
  </div>
</section>

<!-- Clear Wishlist Modal -->
<div class="modal fade" id="clearWishlistModal" tabindex="-1" aria-labelledby="clearWishlistModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="clearWishlistModalLabel">Clear Wishlist</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to remove all items from your wishlist? This action cannot be undone.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <form id="clearWishlistForm" method="POST" action="#" style="display: inline;">
          @csrf
          <button type="submit" class="btn btn-danger">Clear Wishlist</button>
        </form>
      </div>
    </div>
  </div>
</div>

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

    // Clear wishlist functionality
    const clearWishlistBtn = document.getElementById('clearWishlist');
    if (clearWishlistBtn) {
        clearWishlistBtn.addEventListener('click', function() {
            const modal = new bootstrap.Modal(document.getElementById('clearWishlistModal'));
            modal.show();
        });
    }
});
</script>
@endsection
