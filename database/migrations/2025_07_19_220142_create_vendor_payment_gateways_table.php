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
        Schema::create('vendor_payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('display_name');
            $table->enum('type', ['payment_link', 'custom_gateway'])->default('payment_link');
            $table->text('payment_link')->nullable(); // For payment links (PayPal, Stripe, etc.)
            $table->json('settings')->nullable(); // For custom gateway settings
            $table->boolean('is_active')->default(true);
            $table->boolean('is_test_mode')->default(false);
            $table->decimal('transaction_fee', 5, 2)->default(0); // Percentage fee
            $table->decimal('fixed_fee', 10, 2)->default(0); // Fixed fee amount
            $table->json('supported_currencies')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_payment_gateways');
    }
};
