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
        Schema::create('delivery_zone_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_zone_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->decimal('price', 10, 2); // Delivery price for this zone
            $table->decimal('free_shipping_threshold', 10, 2)->nullable(); // Order amount for free shipping
            $table->integer('estimated_days_min')->nullable(); // Minimum delivery days
            $table->integer('estimated_days_max')->nullable(); // Maximum delivery days
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->unique(['delivery_zone_id', 'product_id']);
            $table->index(['product_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_zone_prices');
    }
};
