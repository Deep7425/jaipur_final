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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('short_description')->nullable();

            // Pricing
            $table->decimal('regular_price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();

            // Product details
            $table->string('sku')->unique();
            $table->integer('quantity')->default(0);
            $table->enum('stock_status', ['instock', 'outofstock'])->default('instock');

            // Images
            $table->string('image')->nullable(); // Main product image
            $table->string('thumbnail_image')->nullable(); // Separate thumbnail image

            // Status and display settings
            $table->boolean('is_active')->default(true);
            $table->boolean('featured')->default(false);
            $table->enum('thumbnail_status', ['show', 'hide'])->default('show'); // Status for thumbnail display on homepage

            // Categories and brands (we'll add foreign keys later if needed)
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();

            // Additional fields
            $table->integer('views')->default(0);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes(); // For soft delete functionality

            // Indexes
            $table->index(['is_active', 'featured']);
            $table->index(['thumbnail_status', 'is_active']);
            $table->index('category_id');
            $table->index('brand_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
