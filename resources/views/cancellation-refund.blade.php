@extends('layout.website.Master')

@section('title', 'Cancellation and Refund - Jaipur Jazbaa')

@section('description', 'Read Jaipur Jazbaa\'s Privacy Policy to understand how we collect, use, and protect your personal data while shopping with us.')

@section('content')



<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <h1 class="mb-4 text-center text-primary">Cancellation & Refund Policy</h1>

                    <p class="mb-3">
                        We value our customers and want to ensure transparency in our cancellation and refund process.
                        Please read the following carefully:
                    </p>

                    <h4 class="mt-4">1. Cancellations</h4>
                    <ul class="mb-3">
                        <li>Orders can be cancelled within <strong>24 hours</strong> of purchase.</li>
                        <li>After processing has started, cancellations may not be possible.</li>
                        <li>
                            Customers can cancel their order <strong>only after contacting Jaipur Jazba support</strong>.
                            Please reach out to us at 
                            <a href="mailto:info.jaipurjazba@gmail.com">info.jaipurjazba@gmail.com</a> 
                            or call us at <strong>+91 9119124094</strong>.
                        </li>
                    </ul>

                    <h4 class="mt-4">2. Refunds</h4>
                    <ul class="mb-3">
                        <li>Refunds will be issued to the original payment method within <strong>7-10 business days</strong>.</li>
                        <li>Shipping charges (if any) are non-refundable.</li>
                        <li>Refund eligibility depends on product/service type and condition.</li>
                    </ul>

                    <h4 class="mt-4">3. Exceptions</h4>
                    <p>
                        Certain digital products, services, or personalized items may not be eligible for refund once delivered.
                        Please review the product details before purchase.
                    </p>

                    <h4 class="mt-4">4. Contact Us</h4>
                    <p>
                        If you have questions about cancellations or refunds, reach out to us:
                    </p>
                    <ul>
                        <li>Email: <a href="mailto:info.jaipurjazba@gmail.com">info.jaipurjazba@gmail.com</a></li>
                        <li>Phone: +91 9119124094</li>
                        <li>Address: 30/99 fatha nagar , near sarkari school,hasanpura,jaipur ,Rajasthan 302006</li>
                    </ul>

                    <div class="text-center mt-5">
                        <a href="{{ url('/') }}" class="btn btn-primary px-4 py-2">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection