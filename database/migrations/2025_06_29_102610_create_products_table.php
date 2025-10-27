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
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // vendor
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('slug')->unique();
            $table->decimal('price', 10, 2);
            $table->decimal('compare_price', 10, 2)->nullable();
            $table->integer('inventory')->default(0);
            $table->enum('product_type', ['physical', 'digital', 'service'])->default('physical');
            $table->json('images')->nullable(); // Store multiple images as JSON
            $table->json('variants')->nullable(); // Store size/color variants as JSON
            $table->json('options')->nullable(); // Store add-ons as JSON
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->string('sku')->nullable();
            $table->decimal('weight', 8, 2)->nullable(); // for shipping
            $table->string('digital_file')->nullable(); // for digital products
            $table->json('delivery_zones')->nullable(); // Store delivery zones as JSON
            $table->timestamps();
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
