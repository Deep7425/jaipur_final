<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;

class TestOrderEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:order-email {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test order confirmation email functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        // Get the latest order for testing
        $order = Order::with(['customer', 'orderDetails.product', 'shippingAddress'])
                     ->latest()
                     ->first();

        if (!$order) {
            $this->error('No orders found in database. Please create an order first.');
            return 1;
        }

        try {
            $this->info("Sending test order confirmation email to: {$email}");

            Mail::to($email)->send(new OrderConfirmationMail($order));

            $this->info("✅ Order confirmation email sent successfully!");
            $this->info("Order Number: {$order->order_number}");
            $this->info("Customer: {$order->customer->name}");

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Failed to send email: " . $e->getMessage());
            return 1;
        }
    }
}
