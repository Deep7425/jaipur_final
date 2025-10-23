@extends('layout.website.Master')

@section('title', 'Terms and Conditions - Jaipur Jazbaa')

@section('description', 'Read Jaipur Jazbaa\'s Terms and Conditions regarding website usage, orders, payments, shipping, returns, and customer responsibilities.')

@section('content')

  <style>
    #header {
      padding-top: 8px;
      padding-bottom: 8px;
    }

    .logo__image {
      max-width: 220px;
    }
  </style>

  <main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="contact-us container">
      <div class="mw-930">
        <h2 class="page-title">Terms and Conditions</h2>
      </div>
    </section>

    <div class="mb-5 pb-4"></div>
    <section class="container mw-930 lh-30">
      <h3 class="mb-4">Introduction</h3>
      <p>Welcome to Jaipur Jazbaa. By accessing or using our website, you agree to comply with and be bound by the following Terms and Conditions. Please read them carefully before using our services. If you do not agree, you may not use this website.</p>

      <h3 class="mt-4 mb-3">1. Eligibility</h3>
      <p>You must be at least 18 years of age to make purchases on our website. By placing an order, you confirm that you meet this requirement.</p>

      <h3 class="mt-4 mb-3">2. Use of Website</h3>
      <ul>
        <li>You agree to use this website only for lawful purposes.</li>
        <li>You will not attempt to interfere with the website’s functionality or security.</li>
        <li>All content, designs, images, and trademarks are the property of Jaipur Jazbaa and cannot be used without prior written permission.</li>
      </ul>

      <h3 class="mt-4 mb-3">3. Orders and Payments</h3>
      <ul>
        <li>All orders placed are subject to availability and acceptance by Jaipur Jazbaa.</li>
        <li>We reserve the right to refuse or cancel any order in case of pricing errors, stock unavailability, or suspected fraudulent activity.</li>
        <li>Payments must be made through our secure payment gateway. We do not store your payment details.</li>
      </ul>

      <h3 class="mt-4 mb-3">4. Shipping and Delivery</h3>
      <ul>
        <li>Estimated delivery times are provided at checkout but may vary due to unforeseen circumstances.</li>
        <li>We are not responsible for delays caused by courier partners or natural events.</li>
        <li>International shipping may be subject to customs duties and taxes, payable by the customer.</li>
      </ul>

      <h3 class="mt-4 mb-3">5. Returns and Exchanges</h3>
      <ul>
        <li>We accept returns or exchanges only if requested within the specified time frame mentioned in our <a href="/return-policy">Return Policy</a>.</li>
        <li>Products must be unused, unworn, and returned in their original packaging with tags intact.</li>
        <li>Customized or sale items are non-returnable and non-refundable.</li>
      </ul>

      <h3 class="mt-4 mb-3">6. Intellectual Property</h3>
      <p>All text, graphics, logos, images, and designs are the intellectual property of Jaipur Jazbaa. Unauthorized reproduction, modification, or distribution is strictly prohibited.</p>

      <h3 class="mt-4 mb-3">7. Limitation of Liability</h3>
      <p>Jaipur Jazbaa shall not be held liable for any indirect, incidental, or consequential damages arising from the use of our website or products.</p>

      <h3 class="mt-4 mb-3">8. Privacy Policy</h3>
      <p>Your personal information is handled in accordance with our <a href="/privacy-policy">Privacy Policy</a>. By using our website, you consent to such processing.</p>

      <h3 class="mt-4 mb-3">9. Changes to Terms</h3>
      <p>We reserve the right to update or modify these Terms and Conditions at any time. Continued use of our website constitutes acceptance of any changes.</p>

      <h3 class="mt-4 mb-3">10. Governing Law</h3>
      <p>These Terms and Conditions shall be governed by the laws of India, and any disputes shall be subject to the jurisdiction of courts in Jaipur, Rajasthan.</p>

      <h3 class="mt-4 mb-3">11. Contact Us</h3>
      <p>If you have any questions about these Terms and Conditions, please contact us at:</p>
      <p>Email: <a href="mailto:support@jaipurjazbaa.com">info.jaipurjazba@gmail.com</a><br>
      Phone: +91 9119124094</p>
    </section>
  </main>

  <hr class="mt-5 text-secondary" />

  <div id="scrollTop" class="visually-hidden end-0"></div>
  <div class="page-overlay"></div>

  <script src="assets/js/plugins/jquery.min.js"></script>
  <script src="assets/js/plugins/bootstrap.bundle.min.js"></script>
  <script src="assets/js/plugins/bootstrap-slider.min.js"></script>
  <script src="assets/js/plugins/swiper.min.js"></script>
  <script src="assets/js/plugins/countdown.js"></script>
  <script src="assets/js/theme.js"></script>
@endsection
