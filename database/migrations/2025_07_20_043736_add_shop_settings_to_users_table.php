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
        Schema::table('users', function (Blueprint $table) {
            // Shop information fields
            $table->string('shop_name')->nullable()->after('company_name');
            $table->text('shop_description')->nullable()->after('shop_name');
            $table->text('shop_address')->nullable()->after('shop_description');
            $table->string('shop_phone')->nullable()->after('shop_address');
            $table->string('shop_email')->nullable()->after('shop_phone');
            $table->string('shop_website')->nullable()->after('shop_email');
            $table->text('business_hours')->nullable()->after('shop_website');
            
            // Order settings fields
            $table->decimal('minimum_order_amount', 10, 2)->default(0)->after('business_hours');
            $table->decimal('free_shipping_threshold', 10, 2)->default(0)->after('minimum_order_amount');
            $table->boolean('auto_accept_orders')->default(false)->after('free_shipping_threshold');
            $table->boolean('require_order_confirmation')->default(true)->after('auto_accept_orders');
            $table->boolean('send_order_notifications')->default(true)->after('require_order_confirmation');
            $table->decimal('tax_rate', 5, 2)->default(0)->after('send_order_notifications');
            $table->string('currency', 3)->default('USD')->after('tax_rate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'shop_name',
                'shop_description',
                'shop_address',
                'shop_phone',
                'shop_email',
                'shop_website',
                'business_hours',
                'minimum_order_amount',
                'free_shipping_threshold',
                'auto_accept_orders',
                'require_order_confirmation',
                'send_order_notifications',
                'tax_rate',
                'currency',
            ]);
        });
    }
};
