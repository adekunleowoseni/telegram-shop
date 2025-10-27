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
            $table->foreignId('customer_id')->nullable()->after('user_id')->constrained('users')->onDelete('set null');
            $table->decimal('total_amount', 10, 2)->after('total')->default(0); // Total including delivery
            $table->decimal('delivery_fee', 10, 2)->after('total_amount')->default(0); // Delivery fee
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn(['customer_id', 'total_amount', 'delivery_fee']);
        });
    }
};
