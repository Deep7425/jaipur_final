@extends('layout.website.Master')

@section('title', 'Jaipur Jazbaa - Timeless Elegance Redefined')

@section('description', 'Discover our exquisite collection of handcrafted Indian wear, where tradition meets contemporary style. Shop Kurta Sets, Kaftans, and Occasion Wear.')

@section('content')
<div class="container mx-auto py-12 px-4">
    <h2 class="text-3xl font-bold text-center mb-8">Frequently Asked Questions</h2>

    <div id="faqAccordion" class="space-y-4">
        <!-- Question 1 -->
        <div class="border rounded-lg shadow">
            <button class="w-full flex justify-between items-center p-4 text-left font-medium text-lg focus:outline-none"
                data-toggle="collapse" data-target="#faq1">
                What types of products does Jaipur Jazbaa offer?
                <span class="ml-2">+</span>
            </button>
            <div id="faq1" class="hidden p-4 border-t text-gray-600">
                We specialize in ethnic wear including Sherwanis, Kurta Sets, Kaftans, Occasion Wear, Silk Velvets, and more.
            </div>
        </div>

        <!-- Question 2 -->
        <div class="border rounded-lg shadow">
            <button class="w-full flex justify-between items-center p-4 text-left font-medium text-lg focus:outline-none"
                data-toggle="collapse" data-target="#faq2">
                Do you ship internationally?
                <span class="ml-2">+</span>
            </button>
            <div id="faq2" class="hidden p-4 border-t text-gray-600">
                Yes, we deliver worldwide with reliable courier partners. Shipping charges vary based on location.
            </div>
        </div>

        <!-- Question 3 -->
        <div class="border rounded-lg shadow">
            <button class="w-full flex justify-between items-center p-4 text-left font-medium text-lg focus:outline-none"
                data-toggle="collapse" data-target="#faq3">
                How can I track my order?
                <span class="ml-2">+</span>
            </button>
            <div id="faq3" class="hidden p-4 border-t text-gray-600">
                Once your order is shipped, we’ll send you a tracking number via email and WhatsApp.
            </div>
        </div>

        <!-- Question 4 -->
        <div class="border rounded-lg shadow">
            <button class="w-full flex justify-between items-center p-4 text-left font-medium text-lg focus:outline-none"
                data-toggle="collapse" data-target="#faq4">
                What is your return & exchange policy?
                <span class="ml-2">+</span>
            </button>
            <div id="faq4" class="hidden p-4 border-t text-gray-600">
                We accept returns/exchanges within 7 days of delivery if the product is unused and in original condition.
            </div>
        </div>

        <!-- Question 5 -->
        <div class="border rounded-lg shadow">
            <button class="w-full flex justify-between items-center p-4 text-left font-medium text-lg focus:outline-none"
                data-toggle="collapse" data-target="#faq5">
                Do you provide custom stitching or tailoring?
                <span class="ml-2">+</span>
            </button>
            <div id="faq5" class="hidden p-4 border-t text-gray-600">
                Yes, we offer custom stitching and alterations on selected products. Please contact our support team for details.
            </div>
        </div>
    </div>
</div>

<!-- Small JS for accordion -->
<script>
    document.querySelectorAll('[data-toggle="collapse"]').forEach(button => {
        button.addEventListener('click', () => {
            const target = document.querySelector(button.getAttribute('data-target'));
            target.classList.toggle('hidden');
        });
    });
</script>
@endsection
