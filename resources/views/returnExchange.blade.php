@extends('layout.website.Master')

@section('title', 'Return & Exchange Policy - Jaipur Jazbaa')

@section('description', 'Understand Jaipur Jazbaa\'s return and exchange policy. Easy returns within 7 days, hassle-free exchanges, and custom order guidelines.')

@section('content')
<div class="container mx-auto py-12 px-4">
    <h2 class="text-3xl font-bold text-center mb-8">Return & Exchange Policy</h2>

    <div class="max-w-4xl mx-auto space-y-8 text-gray-700 leading-relaxed">

        <!-- Section 1 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">Easy Returns</h3>
            <p>
                We want you to love your Jaipur Jazbaa outfit. If you are not satisfied,
                you may return the product within <strong>7 days of delivery</strong>.
                Items must be unused, unworn, and in their original condition with all tags intact.
            </p>
        </div>

        <!-- Section 2 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">Exchange Policy</h3>
            <p>
                Exchanges are accepted within <strong>7 days</strong> of delivery.
                You can request an exchange for a different size or another product of equal value.
                Shipping costs for return/exchange are borne by the customer unless the product
                is defective or incorrect.
            </p>
        </div>

        <!-- Section 3 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">Non-Returnable Items</h3>
            <p>
                Please note that the following items are <strong>not eligible</strong> for return or exchange:
            </p>
            <ul class="list-disc pl-6 mt-2">
                <li>Custom-stitched or tailored outfits</li>
                <li>Sale or discounted items</li>
                <li>Accessories (stoles, dupattas, etc.)</li>
                <li>Products without original packaging/tags</li>
            </ul>
        </div>

        <!-- Section 4 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">How to Initiate a Return/Exchange?</h3>
            <ol class="list-decimal pl-6 mt-2 space-y-1">
                <li>Email us at <a href="mailto:support@jaipurjazba.com" class="text-amber-600 font-medium hover:underline">support@jaipurjazba.com</a> with your order ID.</li>
                <li>Pack the product securely in its original packaging.</li>
                <li>Ship the product to our warehouse address (shared upon approval).</li>
                <li>Once inspected, your refund or exchange will be processed within <strong>7–10 working days</strong>.</li>
            </ol>
        </div>

        <!-- Section 5 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">Refunds</h3>
            <p>
                Refunds (if applicable) will be processed to your original payment method within
                <strong>7–10 business days</strong> after quality check. Shipping charges are non-refundable.
            </p>
        </div>

        <!-- Section 6 -->
        <div class="bg-white border rounded-lg shadow-md p-6">
            <h3 class="text-xl font-semibold mb-2">Need Help?</h3>
            <p>
                For any queries regarding returns or exchanges, contact us at
                <a href="mailto:support@jaipurjazba.com" class="text-amber-600 font-medium hover:underline">support@jaipurjazba.com</a>
                or call <strong>+91-XXXXXXXXXX</strong>.
            </p>
        </div>
    </div>
</div>
@endsection
