<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SubscriptionPackage;
use App\Models\PaymentGateway;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Create free trial package
        SubscriptionPackage::updateOrCreate(
            ['name' => 'Free Trial'],
            [
                'description' => '7-day free trial to explore all features',
                'price' => 0.00,
                'duration' => 'monthly',
                'features' => ['Full access to all features', 'Telegram bot integration', 'Unlimited products', 'Unlimited orders', 'Priority support'],
                'max_products' => -1, // Unlimited
                'max_orders' => -1, // Unlimited
                'max_staff' => -1, // Unlimited
                'telegram_bot' => true,
                'digital_products' => true,
                'analytics' => true,
                'status' => 'active',
            ]
        );

        // Create subscription packages
        SubscriptionPackage::updateOrCreate(
            ['name' => 'Basic'],
            [
                'description' => 'Perfect for small businesses starting out',
                'price' => 29.99,
                'duration' => 'monthly',
                'features' => ['Basic product management', 'Order tracking', 'Email support'],
                'max_products' => 50,
                'max_orders' => 100,
                'max_staff' => 2,
                'telegram_bot' => false,
                'digital_products' => false,
                'analytics' => false,
                'status' => 'active',
            ]
        );

        SubscriptionPackage::updateOrCreate(
            ['name' => 'Pro'],
            [
                'description' => 'Advanced features for growing businesses',
                'price' => 79.99,
                'duration' => 'monthly',
                'features' => ['Advanced product management', 'Telegram bot integration', 'Priority support', 'Analytics'],
                'max_products' => 200,
                'max_orders' => 500,
                'max_staff' => 5,
                'telegram_bot' => true,
                'digital_products' => true,
                'analytics' => true,
                'status' => 'active',
            ]
        );

        SubscriptionPackage::updateOrCreate(
            ['name' => 'Enterprise'],
            [
                'description' => 'Full-featured solution for large businesses',
                'price' => 199.99,
                'duration' => 'monthly',
                'features' => ['Unlimited products', 'Unlimited orders', 'Unlimited staff', 'Custom integrations'],
                'max_products' => -1, // Unlimited
                'max_orders' => -1, // Unlimited
                'max_staff' => -1, // Unlimited
                'telegram_bot' => true,
                'digital_products' => true,
                'analytics' => true,
                'status' => 'active',
            ]
        );

        // Create payment gateways
        PaymentGateway::updateOrCreate(
            ['name' => 'stripe'],
            [
                'display_name' => 'Stripe',
                'type' => 'stripe',
                'settings' => [
                    'api_key' => 'pk_test_...',
                    'secret_key' => 'sk_test_...',
                ],
                'is_active' => false,
                'is_test_mode' => true,
                'transaction_fee' => 2.9,
                'fixed_fee' => 0.30,
                'supported_currencies' => ['USD', 'EUR', 'GBP'],
            ]
        );

        PaymentGateway::updateOrCreate(
            ['name' => 'paypal'],
            [
                'display_name' => 'PayPal',
                'type' => 'paypal',
                'settings' => [
                    'client_id' => 'test_client_id',
                    'client_secret' => 'test_client_secret',
                ],
                'is_active' => false,
                'is_test_mode' => true,
                'transaction_fee' => 3.5,
                'fixed_fee' => 0.35,
                'supported_currencies' => ['USD', 'EUR', 'GBP'],
            ]
        );

        PaymentGateway::updateOrCreate(
            ['name' => 'paystack'],
            [
                'display_name' => 'Paystack',
                'type' => 'paystack',
                'settings' => [
                    'public_key' => 'pk_test_...',
                    'secret_key' => 'sk_test_...',
                ],
                'is_active' => false,
                'is_test_mode' => true,
                'transaction_fee' => 1.5,
                'fixed_fee' => 0.00,
                'supported_currencies' => ['NGN', 'USD', 'GHS'],
            ]
        );

        PaymentGateway::updateOrCreate(
            ['name' => 'monnify'],
            [
                'display_name' => 'Monnify',
                'type' => 'monify',
                'settings' => [
                    'api_key' => 'test_api_key',
                    'secret_key' => 'test_secret_key',
                    'contract_code' => 'test_contract_code',
                ],
                'is_active' => false,
                'is_test_mode' => true,
                'transaction_fee' => 1.5,
                'fixed_fee' => 0.00,
                'supported_currencies' => ['NGN'],
            ]
        );

        // Create sample categories
        Category::updateOrCreate(
            ['slug' => 'electronics'],
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and accessories',
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'clothing'],
            [
                'name' => 'Clothing',
                'description' => 'Fashion and apparel',
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'home-garden'],
            [
                'name' => 'Home & Garden',
                'description' => 'Home improvement and garden supplies',
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'books'],
            [
                'name' => 'Books',
                'description' => 'Books and publications',
                'is_active' => true,
            ]
        );

        // Create subcategories
        Category::updateOrCreate(
            ['slug' => 'smartphones'],
            [
                'name' => 'Smartphones',
                'description' => 'Mobile phones and accessories',
                'parent_id' => Category::where('slug', 'electronics')->first()->id,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'laptops'],
            [
                'name' => 'Laptops',
                'description' => 'Portable computers',
                'parent_id' => Category::where('slug', 'electronics')->first()->id,
                'is_active' => true,
            ]
        );
    }
}
