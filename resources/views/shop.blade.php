
@extends('layout.website.Master')

@section('title', 'Jaipur Jazbaa - Timeless Elegance Redefined')

@section('description', 'Discover our exquisite collection of handcrafted Indian wear, where tradition meets contemporary style. Shop Kurta Sets, Kaftans, and Occasion Wear.')

@section('content')

  <style>

    .logo__image {
      max-width: 220px;
    }
    .w-5{
        width: 30px;
    }

  </style>


  <main class="pt-10">

    <!-- Success/Error Messages -->
    @if(session('success'))
      <div class="container">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      </div>
    @endif

    @if(session('error'))
      <div class="container">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      </div>
    @endif

    @if(session('info'))
      <div class="container">
        <div class="alert alert-info alert-dismissible fade show" role="alert">
          {{ session('info') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      </div>
    @endif
    <section class="shop-main container d-flex pt-4 pt-xl-5">
      <div class="shop-sidebar side-sticky bg-body" id="shopFilter">
        <div class="aside-header d-flex d-lg-none align-items-center">
          <h3 class="text-uppercase fs-6 mb-0">Filter By</h3>
          <button class="btn-close-lg js-close-aside btn-close-aside ms-auto"></button>
        </div>

        <div class="pt-4 pt-lg-0"></div>

        <div class="accordion" id="categories-list">
          <div class="accordion-item mb-4 pb-3">
            <h5 class="accordion-header" id="accordion-heading-1">
              <button class="accordion-button p-0 border-0 fs-5 text-uppercase" type="button" data-bs-toggle="collapse"
                data-bs-target="#accordion-filter-1" aria-expanded="true" aria-controls="accordion-filter-1">
                Product Categories
                <svg class="accordion-button__icon type2" viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg">
                  <g aria-hidden="true" stroke="none" fill-rule="evenodd">
                    <path
                      d="M5.35668 0.159286C5.16235 -0.053094 4.83769 -0.0530941 4.64287 0.159286L0.147611 5.05963C-0.0492049 5.27473 -0.049205 5.62357 0.147611 5.83813C0.344427 6.05323 0.664108 6.05323 0.860924 5.83813L5 1.32706L9.13858 5.83867C9.33589 6.05378 9.65507 6.05378 9.85239 5.83867C10.0492 5.62357 10.0492 5.27473 9.85239 5.06018L5.35668 0.159286Z" />
                  </g>
                </svg>
              </button>
            </h5>
            <div id="accordion-filter-1" class="accordion-collapse collapse show border-0"
              aria-labelledby="accordion-heading-1" data-bs-parent="#categories-list">
              <div class="accordion-body px-0 pb-0 pt-3">
                <ul class="list list-inline mb-0">

                    @if(count(getCategory()) > 0 )
                    @foreach(getCategory() as $cat)
                  <li class="list-item">
                    <a href="{{ route('shop', ['category_id' => $cat->id]) }}" class="menu-link py-1"> {{ $cat->name }}</a>
                  </li>
                  @endforeach
                  @endif
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion" id="categories-list">
          <div class="accordion-item mb-4 pb-3">
            <h5 class="accordion-header" id="accordion-heading-1">
              <button class="accordion-button p-0 border-0 fs-5 text-uppercase" type="button" data-bs-toggle="collapse"
                data-bs-target="#accordion-filter-1" aria-expanded="true" aria-controls="accordion-filter-1">
                 Brand
                <svg class="accordion-button__icon type2" viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg">
                  <g aria-hidden="true" stroke="none" fill-rule="evenodd">
                    <path
                      d="M5.35668 0.159286C5.16235 -0.053094 4.83769 -0.0530941 4.64287 0.159286L0.147611 5.05963C-0.0492049 5.27473 -0.049205 5.62357 0.147611 5.83813C0.344427 6.05323 0.664108 6.05323 0.860924 5.83813L5 1.32706L9.13858 5.83867C9.33589 6.05378 9.65507 6.05378 9.85239 5.83867C10.0492 5.62357 10.0492 5.27473 9.85239 5.06018L5.35668 0.159286Z" />
                  </g>
                </svg>
              </button>
            </h5>
            <div id="accordion-filter-1" class="accordion-collapse collapse show border-0"
              aria-labelledby="accordion-heading-1" data-bs-parent="#categories-list">
              <div class="accordion-body px-0 pb-0 pt-3">
                <ul class="list list-inline mb-0">

                    @if(count(getBrand()) > 0 )
                    @foreach(getBrand() as $cat)
                  <li class="list-item">
                    <a href="{{ route('shop', ['brand_id' => $cat->id]) }}" class="menu-link py-1">
                            {{ $cat->name }}
                            </a>
                  </li>
                  @endforeach
                  @endif
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion" id="size-filters">
          <div class="accordion-item mb-4 pb-3">
            <h5 class="accordion-header" id="accordion-heading-size">
              <button class="accordion-button p-0 border-0 fs-5 text-uppercase" type="button" data-bs-toggle="collapse"
                data-bs-target="#accordion-filter-size" aria-expanded="true" aria-controls="accordion-filter-size">
                Sizes
                <svg class="accordion-button__icon type2" viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg">
                  <g aria-hidden="true" stroke="none" fill-rule="evenodd">
                    <path
                      d="M5.35668 0.159286C5.16235 -0.053094 4.83769 -0.0530941 4.64287 0.159286L0.147611 5.05963C-0.0492049 5.27473 -0.049205 5.62357 0.147611 5.83813C0.344427 6.05323 0.664108 6.05323 0.860924 5.83813L5 1.32706L9.13858 5.83867C9.33589 6.05378 9.65507 6.05378 9.85239 5.83867C10.0492 5.62357 10.0492 5.27473 9.85239 5.06018L5.35668 0.159286Z" />
                  </g>
                </svg>
              </button>
            </h5>
            <div id="accordion-filter-size" class="accordion-collapse collapse show border-0"
              aria-labelledby="accordion-heading-size" data-bs-parent="#size-filters">
              <div class="accordion-body px-0 pb-0">
                <div class="d-flex flex-wrap">
<a href="{{ route('shop', 's') }}" class="swatch-size btn btn-sm btn-outline-light mb-3 me-3 ">S</a>
<a href="{{ route('shop', 'm') }}" class="swatch-size btn btn-sm btn-outline-light mb-3 me-3 ">M</a>
<a href="{{ route('shop', 'l') }}" class="swatch-size btn btn-sm btn-outline-light mb-3 me-3 ">L</a>
<a href="{{ route('shop', 'xl') }}" class="swatch-size btn btn-sm btn-outline-light mb-3 me-3 ">XL</a>
<a href="{{ route('shop', 'xxl') }}" class="swatch-size btn btn-sm btn-outline-light mb-3 me-3 ">XXL</a>

                </div>
              </div>
            </div>
          </div>
        </div>


        <div class="accordion" id="price-filters">
          <div class="accordion-item mb-4">
            <h5 class="accordion-header mb-2" id="accordion-heading-price">
              <button class="accordion-button p-0 border-0 fs-5 text-uppercase" type="button" data-bs-toggle="collapse"
                data-bs-target="#accordion-filter-price" aria-expanded="true" aria-controls="accordion-filter-price">
                Price
                <svg class="accordion-button__icon type2" viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg">
                  <g aria-hidden="true" stroke="none" fill-rule="evenodd">
                    <path
                      d="M5.35668 0.159286C5.16235 -0.053094 4.83769 -0.0530941 4.64287 0.159286L0.147611 5.05963C-0.0492049 5.27473 -0.049205 5.62357 0.147611 5.83813C0.344427 6.05323 0.664108 6.05323 0.860924 5.83813L5 1.32706L9.13858 5.83867C9.33589 6.05378 9.65507 6.05378 9.85239 5.83867C10.0492 5.62357 10.0492 5.27473 9.85239 5.06018L5.35668 0.159286Z" />
                  </g>
                </svg>
              </button>
            </h5>
            <div id="accordion-filter-price" class="accordion-collapse collapse show border-0"
              aria-labelledby="accordion-heading-price" data-bs-parent="#price-filters">
              <input class="price-range-slider" type="text" name="price_range" value="" data-slider-min="10"
                data-slider-max="10000" data-slider-step="5" data-slider-value="[250,450]" data-currency="₹" />
              <div class="price-range__info d-flex align-items-center mt-2">
              <form action="{{ route('shop') }}" method="GET">
                    <input type="hidden" name="min_price" id="min_price" value="250">
                    <input type="hidden" name="max_price" id="max_price" value="10000">
                    <button type="submit" class="btn btn-primary btn-sm mt-2">Apply</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="shop-list flex-grow-1">
        <div class="swiper-container js-swiper-slider slideshow slideshow_small slideshow_split" data-settings='{
            "autoplay": {
              "delay": 5000
            },
            "slidesPerView": 1,
            "effect": "fade",
            "loop": true,
            "pagination": {
              "el": ".slideshow-pagination",
              "type": "bullets",
              "clickable": true
            }
          }'>
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="slide-split h-100 d-block d-md-flex overflow-hidden">
                <div class="slide-split_text position-relative d-flex align-items-center"
                  style="background-color: #f5e6e0;">
                  <div class="slideshow-text container p-3 p-xl-5">
                    <h2
                      class="text-uppercase section-title fw-normal mb-3 animate animate_fade animate_btt animate_delay-2">
                      Women's <br /><strong>Outfits</strong></h2>
                    <p class="mb-0 animate animate_fade animate_btt animate_delay-5">Accessories are the best way to
                      update your look. Add a title edge with new styles and new colors, or go for timeless pieces.</h6>
                  </div>
                </div>
                <div class="slide-split_media position-relative">
                  <div class="slideshow-bg" style="background-color: #f5e6e0;">
                    <img loading="lazy" src="{{url('assets/images/shop/jj_new/4/krs_3604.jpg')}}" width="630" height="420"
                      alt="Women's accessories" class="slideshow-bg__img object-fit-fill" />
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="slide-split h-100 d-block d-md-flex overflow-hidden">
                <div class="slide-split_text position-relative d-flex align-items-center"
                  style="background-color: #f5e6e0;">
                  <div class="slideshow-text container p-3 p-xl-5">
                    <h2
                      class="text-uppercase section-title fw-normal mb-3 animate animate_fade animate_btt animate_delay-2">
                      Women's <br /><strong>Special</strong></h2>
                    <p class="mb-0 animate animate_fade animate_btt animate_delay-5">Accessories are the best way to
                      update your look. Add a title edge with new styles and new colors, or go for timeless pieces.</h6>
                  </div>
                </div>
                <div class="slide-split_media position-relative">
                  <div class="slideshow-bg" style="background-color: #f5e6e0;">
                     <img loading="lazy" src="{{url('assets/images/shop/jj_new/2/krs_3585.jpg')}}" width="630" height="420"
                      alt="Women's accessories" class="slideshow-bg__img object-fit-fill" />
                  </div>
                </div>
              </div>
            </div>


                  <div class="swiper-slide">
              <div class="slide-split h-100 d-block d-md-flex overflow-hidden">
                <div class="slide-split_text position-relative d-flex align-items-center"
                  style="background-color: #f5e6e0;">
                  <div class="slideshow-text container p-3 p-xl-5">
                    <h2
                      class="text-uppercase section-title fw-normal mb-3 animate animate_fade animate_btt animate_delay-2">
                      Women's <br /><strong>Special</strong></h2>
                    <p class="mb-0 animate animate_fade animate_btt animate_delay-5">Accessories are the best way to
                      update your look. Add a title edge with new styles and new colors, or go for timeless pieces.</h6>
                  </div>
                </div>
                <div class="slide-split_media position-relative">
                  <div class="slideshow-bg" style="background-color: #f5e6e0;">
                     <img loading="lazy" src="{{url('assets/images/shop/jj_new/7/krs_3690.jpg')}}" width="630" height="420"
                      alt="Women's accessories" class="slideshow-bg__img object-fit-fill" />
                  </div>
                </div>
              </div>
            </div>


                  <div class="swiper-slide">
              <div class="slide-split h-100 d-block d-md-flex overflow-hidden">
                <div class="slide-split_text position-relative d-flex align-items-center"
                  style="background-color: #f5e6e0;">
                  <div class="slideshow-text container p-3 p-xl-5">
                    <h2
                      class="text-uppercase section-title fw-normal mb-3 animate animate_fade animate_btt animate_delay-2">
                      Women's <br /><strong>Special</strong></h2>
                    <p class="mb-0 animate animate_fade animate_btt animate_delay-5">Accessories are the best way to
                      update your look. Add a title edge with new styles and new colors, or go for timeless pieces.</h6>
                  </div>
                </div>
                <div class="slide-split_media position-relative">
                  <div class="slideshow-bg" style="background-color: #f5e6e0;">
                     <img loading="lazy" src="{{url('assets/images/shop/jj_new/5/krs_3638.jpg')}}" width="630" height="420"
                      alt="Women's accessories" class="slideshow-bg__img object-fit-fill" />
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="slide-split h-100 d-block d-md-flex overflow-hidden">
                <div class="slide-split_text position-relative d-flex align-items-center"
                  style="background-color: #f5e6e0;">
                  <div class="slideshow-text container p-3 p-xl-5">
                    <h2
                      class="text-uppercase section-title fw-normal mb-3 animate animate_fade animate_btt animate_delay-2">
                      Women's <br /><strong>Luxury</strong></h2>
                    <p class="mb-0 animate animate_fade animate_btt animate_delay-5">Accessories are the best way to
                      update your look. Add a title edge with new styles and new colors, or go for timeless pieces.</h6>
                  </div>
                </div>
                <div class="slide-split_media position-relative">
                  <div class="slideshow-bg" style="background-color: #f5e6e0;">
                    <img loading="lazy" src="{{url('assets/images/shop/jj_new/6/krs_3671.jpg')}}" width="630" height="420"
                      alt="Women's accessories" class="slideshow-bg__img object-fit-fill" />
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="container p-3 p-xl-5">
            <div class="slideshow-pagination d-flex align-items-center position-absolute bottom-0 mb-4 pb-xl-2"></div>
          </div>
        </div>

        <div class="mb-3 pb-2 pb-xl-3"></div>

        <div class="d-flex justify-content-between mb-4 pb-md-2">
          <div class="breadcrumb mb-0 d-none d-md-block flex-grow-1">
            <a href="#" class="menu-link menu-link_us-s text-uppercase fw-medium">Home</a>
            <span class="breadcrumb-separator menu-link fw-medium ps-1 pe-1">/</span>
            <a href="#" class="menu-link menu-link_us-s text-uppercase fw-medium">The Shop</a>
          </div>

          <div class="shop-acs d-flex align-items-center justify-content-between justify-content-md-end flex-grow-1">
            <select class="shop-acs__select form-select w-auto border-0 py-0 order-1 order-md-0" aria-label="Sort Items"
              name="total-number">
              <option selected>Default Sorting</option>
              <option value="1">Featured</option>
              <option value="2">Best selling</option>
              <option value="3">Alphabetically, A-Z</option>
              <option value="3">Alphabetically, Z-A</option>
              <option value="3">Price, low to high</option>
              <option value="3">Price, high to low</option>
              <option value="3">Date, old to new</option>
              <option value="3">Date, new to old</option>
            </select>

            <div class="shop-asc__seprator mx-3 bg-light d-none d-md-block order-md-0"></div>

            <div class="col-size align-items-center order-1 d-none d-lg-flex">
              <span class="text-uppercase fw-medium me-2">View</span>
              <button class="btn-link fw-medium me-2 js-cols-size" data-target="products-grid" data-cols="2">2</button>
              <button class="btn-link fw-medium me-2 js-cols-size" data-target="products-grid" data-cols="3">3</button>
              <button class="btn-link fw-medium js-cols-size" data-target="products-grid" data-cols="4">4</button>
            </div>

            <div class="shop-filter d-flex align-items-center order-0 order-md-3 d-lg-none">
              <button class="btn-link btn-link_f d-flex align-items-center ps-0 js-open-aside" data-aside="shopFilter">
                <svg class="d-inline-block align-middle me-2" width="14" height="10" viewBox="0 0 14 10" fill="none"
                  xmlns="http://www.w3.org/2000/svg">
                  <use href="#icon_filter" />
                </svg>
                <span class="text-uppercase fw-medium d-inline-block align-middle">Filter</span>
              </button>
            </div>
          </div>
        </div>

        <div class="products-grid row row-cols-2 row-cols-md-3" id="products-grid">
       @if($data->count() > 0)
       @foreach($data as $item)

            <div class="product-card-wrapper">
            <div class="product-card mb-3 mb-md-4 mb-xxl-5">
              <div class="pc__img-wrapper" >
                <div class="swiper-container background-img js-swiper-slider" data-settings='{"resizeObserver": true}'>
                  <div class="swiper-wrapper">
                    <div class="swiper-slide">
                      <a href="{{route('product-details', $item->slug )}}">
                        <img loading="lazy" src="{{url('public/assets/images/products/thumbnails/'.$item->thumbnail_image)}}" width="330"
                          height="400" alt="Cropped Faux leather Jacket" class="pc__img"></a>
                    </div>

                    {{-- <div class="swiper-slide">
                      <a href="details.html"><img loading="lazy" src="assets/images/products/product_1-1.jpg"
                          width="330" height="400" alt="Cropped Faux leather Jacket" class="pc__img"></a>
                    </div> --}}
                  </div>
                  <span class="pc__img-prev"><svg width="7" height="11" viewBox="0 0 7 11"
                      xmlns="http://www.w3.org/2000/svg">
                      <use href="#icon_prev_sm" />
                    </svg></span>
                  <span class="pc__img-next"><svg width="7" height="11" viewBox="0 0 7 11"
                      xmlns="http://www.w3.org/2000/svg">
                      <use href="#icon_next_sm" />
                    </svg></span>
                </div>
             <a href="javascript:void(0)"
                class="pc__atc btn anim_appear-bottom btn position-absolute border-0 text-uppercase fw-medium add-to-cart-btn @if(isInCart($item->id)) btn-success @endif"
                data-product-id="{{ $item->id }}"
                title="@if(isInCart($item->id)) Add More @else Add To Cart @endif">
                @if(isInCart($item->id))
                    Add More
                @else
                    Add To Cart
                @endif
                </a>

              </div>

              <div class="pc__info position-relative">
                <p class="pc__category"></p>
                <h6 class="pc__title"><a href="details.html">{{$item->name}}</a></h6>
                <div class="product-card__price d-flex">
                  <span class="money price">₹{{$item->sale_price}}</span>
                </div>
                <div class="product-card__review d-flex align-items-center">
                  <div class="reviews-group d-flex">
                    <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                      <use href="#icon_star" />
                    </svg>
                    <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                      <use href="#icon_star" />
                    </svg>
                    <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                      <use href="#icon_star" />
                    </svg>
                    <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                      <use href="#icon_star" />
                    </svg>
                    <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                      <use href="#icon_star" />
                    </svg>
                  </div>
                  <span class="reviews-note text-lowercase text-secondary ms-1">1k+ reviews</span>
                </div>

                <a href="@if(isInWishlist($item->id)) {{ route('remove-from-wishlist', $item->id) }} @else {{ route('add-to-wishlist', $item->id) }} @endif"
                   class="pc__btn-wl position-absolute top-0 end-0 bg-transparent border-0 wishlist-toggle"
                   title="@if(isInWishlist($item->id)) Remove from Wishlist @else Add To Wishlist @endif"
                   data-product-id="{{ $item->id }}">
                  <i class="fa @if(isInWishlist($item->id)) fa-heart text-danger @else fa-heart-o @endif" style="font-size: 18px;"></i>
                </a>
              </div>
            </div>
          </div>
          @endforeach
          @else
          <div class="col-12">
            <div class="alert alert-info">No products found</div>
          </div>
          @endif
        </div>


        <nav class="shop-pages d-flex justify-content-between mt-3" aria-label="Page navigation">
          @if(count($data) > 0) {{ $data->appends($_GET)->links() }} @endif

        </nav>
      </div>
    </section>
  </main>


 <!-- Size Selection Modal -->
<div class="modal fade" id="sizeSelectModal" tabindex="-1" aria-labelledby="sizeSelectModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="sizeSelectModalLabel">Select Size</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="sizeForm">
          <input type="hidden" name="product_id" id="selectedProductId">

          <div class="sizes d-flex flex-wrap gap-2">
            <label><input type="radio" name="size" value="S" required> S</label>
            <label><input type="radio" name="size" value="M"> M</label>
            <label><input type="radio" name="size" value="L"> L</label>
            <label><input type="radio" name="size" value="XL"> XL</label>
            <label><input type="radio" name="size" value="XXL"> XXL</label>
          </div>
        </form>
      </div>

      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="confirmAddToCart" class="btn btn-primary">Add to Cart</button>
      </div>
    </div>
  </div>
</div>

  {{-- Add to Cart Modal --}}


  <hr class="mt-5 text-secondary" />



  <div id="scrollTop" class="visually-hidden end-0"></div>
  <div class="page-overlay"></div>

  <script src="assets/js/plugins/jquery.min.js"></script>
  {{-- <script src="assets/js/plugins/bootstrap.bundle.min.js"></script> --}}
  <script src="assets/js/plugins/bootstrap-slider.min.js"></script>
  <script src="assets/js/plugins/swiper.min.js"></script>
  <script src="assets/js/plugins/countdown.js"></script>
  <script src="assets/js/theme.js"></script>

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
  });

  $(".price-range-slider").on("change", function () {
    let values = $(this).val().split(",");
    $("#min_price").val(values[0]);
    $("#max_price").val(values[1]);
});



$(document).ready(function () {
    let selectedProductId = null;

    // 🟢 When user clicks "Add to Cart"
    $('.add-to-cart-btn').on('click', function () {
        selectedProductId = $(this).data('product-id');

        $('#selectedProductId').val(selectedProductId);
         const productId = $('#selectedProductId').val();

        $('#sizeSelectModal').modal('show');
    });

    // 🟢 When user confirms size and clicks "Add to Cart"
    // $('#confirmAddToCart').on('click', function () {
    //     const size = $('input[name="size"]:checked').val();

    //     if (!size) {
    //         alert('Please select a size.');
    //         return;
    //     }

    //     const productId = $('#selectedProductId').val();
    //     alert(productId)

    //     // Send AJAX to add product with selected size


    //         $.ajax({
    //         url: `/add-to-cart/${productId}`,
    //         method: "POST",
    //         data: {
    //             _token: "{{ csrf_token() }}",
    //             size: size
    //         },
    //         success: function (response) {
    //             $('#sizeSelectModal').modal('hide');
    //             alert('Product added to cart successfully!');
    //             location.reload();
    //         }
    //     });
    // });



$(document).on('click', '#confirmAddToCart', function() {
    const productId = $('#selectedProductId').val();
    const size = $('input[name="size"]:checked').val();

            if (!size) {
                alert('Please select a size.');
                return;
            }

    $.ajax({
        url: "{{ route('add-to-cart', ['id' => ':id']) }}".replace(':id', productId),
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            size: size
        },
        success: function(response) {
            $('#sizeSelectModal').modal('hide');
            alert('Product added to cart successfully!');
            location.reload();
        },
        error: function(xhr) {
            alert(xhr.responseJSON?.message || 'Something went wrong.');
        }
    });
});




});


  </script>

  @endsection
