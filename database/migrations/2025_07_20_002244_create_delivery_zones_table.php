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
        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Vendor ID
            $table->string('name'); // Zone name (e.g., "Local", "Regional", "National")
            $table->text('description')->nullable(); // Zone description
            $table->json('countries')->nullable(); // Array of country codes
            $table->json('states')->nullable(); // Array of state/province codes
            $table->json('cities')->nullable(); // Array of city names
            $table->json('postal_codes')->nullable(); // Array of postal code patterns
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index(['user_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_zones');
    }
};
