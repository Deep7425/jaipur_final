<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_number')->unique()->after('id');
            $table->string('tracking_number')->nullable()->after('order_number');
            $table->foreignId('shipping_address_id')->nullable()->constrained('shipping_addresses')->onDelete('set null')->after('customer_id');
            $table->text('billing_address')->nullable()->after('shipping_address_id');
            $table->decimal('subtotal', 10, 2)->nullable()->after('total_amount');
            $table->decimal('shipping_charges', 10, 2)->default(0)->after('subtotal');
            $table->string('shipping_method')->default('standard_shipping')->after('shipping_charges');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['shipping_address_id']);
            $table->dropColumn([
                'order_number',
                'tracking_number',
                'shipping_address_id',
                'billing_address',
                'subtotal',
                'shipping_charges',
                'shipping_method'
            ]);
        });
    }
};
