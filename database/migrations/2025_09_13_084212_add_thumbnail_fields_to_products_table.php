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
        Schema::table('products', function (Blueprint $table) {
            // Add main image field
            $table->string('image')->nullable()->after('sort_order');

            // Add thumbnail image field
            $table->string('thumbnail_image')->nullable()->after('image');

            // Add thumbnail status field for homepage display control
            $table->enum('thumbnail_status', ['show', 'hide'])->default('show')->after('is_featured');

            // Add indexes for better performance
            $table->index(['thumbnail_status', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['thumbnail_status', 'is_active']);
            $table->dropColumn(['image', 'thumbnail_image', 'thumbnail_status']);
        });
    }
};
