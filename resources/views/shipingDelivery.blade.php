@extends('layout.website.Master')

@section('title', 'Shipping & Delivery - Jaipur Jazbaa')

@section('description', 'Learn about our shipping policies, delivery timelines, international orders, and more at Jaipur Jazbaa.')

@section('content')
<div class="container mx-auto py-12 px-4">
    <h2 class="text-3xl font-bold text-center mb-8">Shipping & Delivery</h2>

    <div class="max-w-4xl mx-auto space-y-8 text-gray-700 leading-relaxed">

        <!-- Section 1 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">Domestic Shipping (India)</h3>
            <p>
                We offer free standard shipping across India. Once your order is confirmed, it will be dispatched within
                <strong>3–5 business days</strong>. Delivery usually takes
                <strong>5–7 business days</strong> depending on your location.
            </p>
        </div>

        <!-- Section 2 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">International Shipping</h3>
            <p>
                Yes, we ship worldwide 🌍. International orders are dispatched within
                <strong>5–7 business days</strong>. Delivery timelines vary between
                <strong>7–15 business days</strong> depending on the destination country and customs clearance.
                Shipping charges are calculated at checkout.
            </p>
        </div>

        <!-- Section 3 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">Order Tracking</h3>
            <p>
                Once your order is shipped, you will receive a tracking number via
                <strong>Email</strong> and <strong>WhatsApp</strong>. You can track your order in real-time using our courier partner’s website.
            </p>
        </div>

        <!-- Section 4 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">Customs & Duties</h3>
            <p>
                For international deliveries, customs duties or taxes may apply depending on the country’s regulations.
                These charges are the responsibility of the customer and are not included in our shipping fees.
            </p>
        </div>

        <!-- Section 5 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">Delays</h3>
            <p>
                While we strive for on-time delivery, external factors such as weather conditions,
                customs clearance, or courier delays may affect timelines. In such cases,
                our support team will keep you updated at every step.
            </p>
        </div>

        <!-- Section 6 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">Need Help?</h3>
            <p>
                For any queries related to shipping or delivery, feel free to reach out at
                <a href="mailto:support@jaipurjazba.com" class="text-amber-600 font-medium hover:underline">
                    support@jaipurjazba.com
                </a> or call us at <strong> +91 9119124094</strong>.
            </p>
        </div>
    </div>
</div>
@endsection
