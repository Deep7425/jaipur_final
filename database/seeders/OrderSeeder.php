<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\ShippingAddress;
use App\Models\Product;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a sample customer if not exists
        $customer = Customer::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'John Doe',
                'password' => bcrypt('password'),
                'is_verified' => true,
            ]
        );

        // Create sample products if not exist
        $product1 = Product::firstOrCreate(
            ['name' => 'Sample Product 1'],
            [
                'price' => 100.00,
                'description' => 'Sample product description',
                'sku' => 'PROD001',
                'status' => 'active',
            ]
        );

        $product2 = Product::firstOrCreate(
            ['name' => 'Sample Product 2'],
            [
                'price' => 150.00,
                'description' => 'Another sample product',
                'sku' => 'PROD002',
                'status' => 'active',
            ]
        );

        // Create sample shipping address
        $shippingAddress = ShippingAddress::create([
            'customer_id' => $customer->id,
            'full_name' => 'John Doe',
            'phone' => '1234567890',
            'email' => 'customer@example.com',
            'address_line1' => '123 Main Street',
            'address_line2' => 'Apt 4B',
            'city' => 'New York',
            'state' => 'NY',
            'pincode' => '10001',
            'country' => 'USA',
            'is_default' => true,
        ]);

        // Create sample order
        $order = Order::create([
            'customer_id' => $customer->id,
            'total_amount' => 250.00,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        // Create order details
        OrderDetail::create([
            'order_id' => $order->id,
            'product_id' => $product1->id,
            'quantity' => 1,
            'price' => 100.00,
            'subtotal' => 100.00,
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'product_id' => $product2->id,
            'quantity' => 1,
            'price' => 150.00,
            'subtotal' => 150.00,
        ]);

        // Link shipping address to order
        $shippingAddress->update(['order_id' => $order->id]);

        $this->command->info('Sample order data created successfully!');
    }
}
