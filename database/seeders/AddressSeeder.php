<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Address;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing customer or create one
        $customer = Customer::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'John Doe',
                'password' => bcrypt('password'),
                'is_verified' => true,
            ]
        );

        // Create sample addresses
        $addresses = [
            [
                'type' => 'shipping',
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
                'is_active' => true,
            ],
            [
                'type' => 'billing',
                'full_name' => 'John Doe',
                'phone' => '1234567890',
                'email' => 'customer@example.com',
                'address_line1' => '456 Business Ave',
                'address_line2' => 'Suite 200',
                'city' => 'New York',
                'state' => 'NY',
                'pincode' => '10002',
                'country' => 'USA',
                'is_default' => true,
                'is_active' => true,
            ],
            [
                'type' => 'both',
                'full_name' => 'John Doe',
                'phone' => '1234567890',
                'email' => 'customer@example.com',
                'address_line1' => '789 Home Road',
                'address_line2' => null,
                'city' => 'Brooklyn',
                'state' => 'NY',
                'pincode' => '11201',
                'country' => 'USA',
                'is_default' => false,
                'is_active' => true,
            ],
        ];

        foreach ($addresses as $addressData) {
            $addressData['customer_id'] = $customer->id;
            Address::create($addressData);
        }

        $this->command->info('Sample address data created successfully!');
    }
}
