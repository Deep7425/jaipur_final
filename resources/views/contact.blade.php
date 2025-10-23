@extends('layout.website.Master')

@section('title', 'Jaipur Jazbaa - Contact Us')

@section('description', 'Get in touch with Jaipur Jazba support for inquiries, orders, cancellations, and refunds. Find our official contact details and reach out directly.')

@section('content')

<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="contact-us container">
        <div class="mw-930">
            <h2 class="page-title">CONTACT US</h2>
            <p class="text-muted">
                At Jaipur Jazba, we value our customers and are always here to assist you.
                Please find our official contact details and policy information below.
            </p>
        </div>
    </section>

    <hr class="mt-2 text-secondary " />
    <div class="mb-4 pb-4"></div>

    {{-- ✅ Contact Policy Info --}}
    <section class="contact-us container mb-5">
        <div class="mw-930">
            <h3 class="mb-4">Contact Policy</h3>
            <p>
                Customers can reach out to us for product inquiries, order updates, cancellations, and refund requests.
                Please note that:
            </p>
            <ul>
                <li>Cancellations can only be made after contacting <strong>Jaipur Jazba Support</strong>.</li>
                <li>Refund requests will be processed as per our <a href="{{ url('/cancellation-refund') }}">Cancellation & Refund Policy</a>.</li>
                <li>We aim to respond to all queries within <strong>24–48 hours</strong> during business days.</li>
            </ul>

            <h4 class="mt-4">Our Contact Details</h4>
            <ul>
                <li>Email: <a href="mailto:info.jaipurjazba@gmail.com">info.jaipurjazba@gmail.com</a></li>
                <li>Phone: +91 9119124094</li>
                <li>Address: 30/99 fatha nagar , near sarkari school,hasanpura,jaipur ,Rajasthan 302006</li>
            </ul>

            <h4 class="mt-4">Office Hours</h4>
            <ul>
                <li>Monday – Friday: 9:00 AM – 6:00 PM</li>
                <li>Saturday: 10:00 AM – 4:00 PM</li>
                <li>Sunday: Closed</li>
            </ul>
        </div>
    </section>

    <hr class="text-secondary" />

    {{-- ✅ Contact Form --}}
    <section class="contact-us container">
        <div class="mw-930">
            <div class="contact-us__form">
                <form name="contact-us-form" class="needs-validation" novalidate="" method="POST" action="{{route('contact.submit')}}">
                    @csrf
                    <h3 class="mb-5">Get In Touch</h3>
                    <div class="form-floating my-4">
                        <input type="text" class="form-control" name="name" placeholder="Name *" required="">
                        <label for="contact_us_name">Name *</label>
                        <span class="text-danger"></span>
                    </div>
                    <div class="form-floating my-4">
                        <input type="text" class="form-control" name="phone" placeholder="Phone *" required="">
                        <label for="contact_us_phone">Phone *</label>
                        <span class="text-danger"></span>
                    </div>
                    <div class="form-floating my-4">
                        <input type="email" class="form-control" name="email" placeholder="Email address *" required="">
                        <label for="contact_us_email">Email address *</label>
                        <span class="text-danger"></span>
                    </div>
                    <div class="my-4">
                        <textarea class="form-control form-control_gray" name="comment" placeholder="Your Message" cols="30" rows="8" required=""></textarea>
                        <span class="text-danger"></span>
                    </div>
                    <div class="my-4">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

@if(session('success'))
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header border-0">
        <h5 class="modal-title">Thank You!</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>{{ session('success') }}</p>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endif

@push('scripts')
<script>
    @if(session('success'))
        var myModal = new bootstrap.Modal(document.getElementById('successModal'));
        myModal.show();
    @endif
</script>
@endpush

<hr class="mt-5 text-secondary" />

<div id="scrollTop" class="visually-hidden end-0"></div>
<div class="page-overlay"></div>

@endsection
