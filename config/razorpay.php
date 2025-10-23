<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Razorpay Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your Razorpay settings. You can get these
    | values from your Razorpay dashboard.
    |
    */

    'key_id' => env('RAZORPAY_KEY_ID', 'rzp_test_RPImIZztv6FyXn'),
    'key_secret' => env('RAZORPAY_KEY_SECRET', 'wMXcO3EmmmYmGBBKnVefZzvk'),
    'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', 'your_webhook_secret'),
];
