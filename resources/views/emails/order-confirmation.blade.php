<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - {{ $order->order_number }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #B9A16B 0%, #8B7355 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            padding: 30px 20px;
        }
        .order-info {
            background-color: #f8f9fa;
            border-left: 4px solid #B9A16B;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .order-info h3 {
            margin: 0 0 15px 0;
            color: #B9A16B;
            font-size: 18px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: white;
        }
        .items-table th,
        .items-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .items-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #555;
        }
        .items-table .text-right {
            text-align: right;
        }
        .total-section {
            background-color: #f8f9fa;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            font-size: 16px;
        }
        .total-row.final {
            font-weight: bold;
            font-size: 18px;
            color: #B9A16B;
            border-top: 2px solid #B9A16B;
            padding-top: 10px;
            margin-top: 15px;
        }
        .shipping-info {
            background-color: #e8f4fd;
            border: 1px solid #b8daff;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .shipping-info h4 {
            margin: 0 0 10px 0;
            color: #004085;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .footer a {
            color: #B9A16B;
            text-decoration: none;
        }
        .success-message {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
            text-align: center;
        }
        .tracking-info {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            text-align: center;
        }
        .tracking-number {
            font-size: 20px;
            font-weight: bold;
            color: #856404;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🎉 Order Confirmed!</h1>
            <p>Thank you for your purchase with Jaipur Jazbaa</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="success-message">
                <strong>Your order has been successfully placed!</strong><br>
                We'll start processing your order right away.
            </div>

            <!-- Order Information -->
            <div class="order-info">
                <h3>📋 Order Details</h3>
                <div class="info-row">
                    <span class="info-label">Order Number:</span>
                    <span class="info-value">{{ $order->order_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Order Date:</span>
                    <span class="info-value">{{ $order->created_at->format('F j, Y \a\t g:i A') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Method:</span>
                    <span class="info-value">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Status:</span>
                    <span class="info-value">
                        <span style="color: #28a745; font-weight: bold;">{{ ucfirst($order->payment_status) }}</span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Order Status:</span>
                    <span class="info-value">
                        <span style="color: #ffc107; font-weight: bold;">{{ ucfirst($order->status) }}</span>
                    </span>
                </div>
            </div>

            <!-- Tracking Information -->
            <div class="tracking-info">
                <h4>📦 Track Your Order</h4>
                <div class="tracking-number">{{ $order->tracking_number }}</div>
                <p style="margin: 0; color: #856404;">Use this number to track your order status</p>
            </div>

            <!-- Shipping Address -->
            <div class="shipping-info">
                <h4>🚚 Shipping Address</h4>
                <p style="margin: 5px 0;"><strong>{{ $shippingAddress->full_name }}</strong></p>
                <p style="margin: 5px 0;">{{ $shippingAddress->address_line1 }}</p>
                @if($shippingAddress->address_line2)
                    <p style="margin: 5px 0;">{{ $shippingAddress->address_line2 }}</p>
                @endif
                <p style="margin: 5px 0;">{{ $shippingAddress->city }}, {{ $shippingAddress->state }} - {{ $shippingAddress->pincode }}</p>
                <p style="margin: 5px 0;">{{ $shippingAddress->country }}</p>
                <p style="margin: 5px 0;"><strong>Phone:</strong> {{ $shippingAddress->phone }}</p>
                <p style="margin: 5px 0;"><strong>Email:</strong> {{ $shippingAddress->email }}</p>
            </div>

            <!-- Order Items -->
            <h3 style="color: #B9A16B; margin-top: 30px;">🛍️ Order Items</h3>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th class="text-right">Quantity</th>
                        <th class="text-right">Price</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orderDetails as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->product->name }}</strong>
                        </td>
                        <td class="text-right">{{ $item->quantity }}</td>
                        <td class="text-right">₹{{ number_format($item->price, 2) }}</td>
                        <td class="text-right">₹{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Order Totals -->
            <div class="total-section">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>₹{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="total-row">
                    <span>Shipping:</span>
                    <span>
                        @if($order->shipping_charges > 0)
                            ₹{{ number_format($order->shipping_charges, 2) }}
                        @else
                            Free
                        @endif
                    </span>
                </div>
                <div class="total-row final">
                    <span>Total:</span>
                    <span>₹{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            <!-- Next Steps -->
            <div style="background-color: #f8f9fa; padding: 20px; margin: 20px 0; border-radius: 4px;">
                <h4 style="color: #B9A16B; margin-top: 0;">📝 What's Next?</h4>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>We'll process your order within 1-2 business days</li>
                    <li>You'll receive a shipping confirmation email once your order is dispatched</li>
                    <li>Track your order using the tracking number provided above</li>
                    <li>Expected delivery: 3-5 business days</li>
                </ul>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                <strong>Jaipur Jazbaa</strong><br>
                Thank you for choosing us for your fashion needs!
            </p>
            <p>
                Need help? <a href="mailto:support@jaipurjazbaa.com">Contact our support team</a><br>
                Visit our <a href="{{ url('/') }}">website</a> for more beautiful collections
            </p>
            <p style="font-size: 12px; color: #999; margin-top: 20px;">
                This is an automated email. Please do not reply to this message.
            </p>
        </div>
    </div>
</body>
</html>
