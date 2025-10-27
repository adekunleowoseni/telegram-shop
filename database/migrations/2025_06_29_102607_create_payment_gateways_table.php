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
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // stripe, paypal, paystack, monify
            $table->string('display_name');
            $table->enum('type', ['stripe', 'paypal', 'paystack', 'monify']);
            $table->json('settings')->nullable(); // Store API keys and config as JSON
            $table->json('test_settings')->nullable(); // Store test API keys and config as JSON
            $table->string('confirmation_method')->default('polling'); // 'polling' or 'webhook'
            $table->boolean('is_active')->default(false);
            $table->boolean('is_test_mode')->default(true);
            $table->string('webhook_url')->nullable();
            $table->string('webhook_secret')->nullable();
            $table->decimal('transaction_fee', 5, 2)->default(0); // Percentage
            $table->decimal('fixed_fee', 10, 2)->default(0); // Fixed amount
            $table->json('supported_currencies')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
