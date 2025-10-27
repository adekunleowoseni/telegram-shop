<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubscriptionPackage;
use App\Models\VendorSubscription;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class VendorProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create a subscription package for vendors
        $subscriptionPackage = SubscriptionPackage::where('name', 'Basic')->first();
        
        if (!$subscriptionPackage) {
            $subscriptionPackage = SubscriptionPackage::where('name', 'Free Trial')->first();
        }

        // Get all categories
        $categories = Category::active()->get();
        
        if ($categories->isEmpty()) {
            $this->command->error('No categories found. Please run AdminUserSeeder first.');
            return;
        }

        // Create 4 vendors
        $vendors = [
            [
                'name' => 'TechMart Electronics',
                'email' => 'techmart@example.com',
                'phone' => '+2348012345678',
                'company_name' => 'TechMart Electronics Ltd',
                'business_name' => 'TechMart Electronics',
                'business_email' => 'sales@techmart.com',
                'business_phone' => '+2348012345678',
                'business_address' => '123 Tech Street, Lagos, Nigeria',
                'business_description' => 'Leading electronics retailer with premium gadgets and accessories',
                'shop_name' => 'TechMart Electronics',
                'shop_description' => 'Your one-stop shop for all electronics and gadgets',
                'shop_address' => '123 Tech Street, Lagos, Nigeria',
                'shop_phone' => '+2348012345678',
                'shop_email' => 'sales@techmart.com',
                'currency' => 'NGN',
                'tax_rate' => 7.5,
            ],
            [
                'name' => 'Fashion Forward',
                'email' => 'fashion@example.com',
                'phone' => '+2348023456789',
                'company_name' => 'Fashion Forward Ltd',
                'business_name' => 'Fashion Forward',
                'business_email' => 'info@fashionforward.com',
                'business_phone' => '+2348023456789',
                'business_address' => '456 Fashion Avenue, Abuja, Nigeria',
                'business_description' => 'Trendy fashion and lifestyle products for the modern individual',
                'shop_name' => 'Fashion Forward',
                'shop_description' => 'Discover the latest trends in fashion and lifestyle',
                'shop_address' => '456 Fashion Avenue, Abuja, Nigeria',
                'shop_phone' => '+2348023456789',
                'shop_email' => 'info@fashionforward.com',
                'currency' => 'NGN',
                'tax_rate' => 5.0,
            ],
            [
                'name' => 'Home & Garden Pro',
                'email' => 'homegarden@example.com',
                'phone' => '+2348034567890',
                'company_name' => 'Home & Garden Pro Ltd',
                'business_name' => 'Home & Garden Pro',
                'business_email' => 'contact@homegardenpro.com',
                'business_phone' => '+2348034567890',
                'business_address' => '789 Garden Road, Port Harcourt, Nigeria',
                'business_description' => 'Premium home improvement and garden supplies for every home',
                'shop_name' => 'Home & Garden Pro',
                'shop_description' => 'Transform your home with our quality garden and home supplies',
                'shop_address' => '789 Garden Road, Port Harcourt, Nigeria',
                'shop_phone' => '+2348034567890',
                'shop_email' => 'contact@homegardenpro.com',
                'currency' => 'NGN',
                'tax_rate' => 6.0,
            ],
            [
                'name' => 'BookWorld Nigeria',
                'email' => 'books@example.com',
                'phone' => '+2348045678901',
                'company_name' => 'BookWorld Nigeria Ltd',
                'business_name' => 'BookWorld Nigeria',
                'business_email' => 'orders@bookworld.com',
                'business_phone' => '+2348045678901',
                'business_address' => '321 Library Street, Kano, Nigeria',
                'business_description' => 'Your trusted source for books, educational materials, and publications',
                'shop_name' => 'BookWorld Nigeria',
                'shop_description' => 'Explore the world through books and educational materials',
                'shop_address' => '321 Library Street, Kano, Nigeria',
                'shop_phone' => '+2348045678901',
                'shop_email' => 'orders@bookworld.com',
                'currency' => 'NGN',
                'tax_rate' => 4.5,
            ],
        ];

        $createdVendors = [];

        foreach ($vendors as $vendorData) {
            $vendor = User::updateOrCreate(
                ['email' => $vendorData['email']],
                array_merge($vendorData, [
                    'password' => Hash::make('password'),
                    'role' => 'vendor',
                    'is_active' => true,
                    'is_trial' => false,
                    'trial_used' => true,
                ])
            );

            // Create subscription for vendor
            if ($subscriptionPackage) {
                VendorSubscription::updateOrCreate(
                    ['user_id' => $vendor->id],
                    [
                        'subscription_package_id' => $subscriptionPackage->id,
                        'status' => 'active',
                        'start_date' => now()->toDateString(),
                        'end_date' => now()->addYear()->toDateString(),
                        'amount_paid' => $subscriptionPackage->price,
                    ]
                );
            }

            $createdVendors[] = $vendor;
        }

        // Product data for each category
        $productData = [
            'electronics' => [
                ['name' => 'iPhone 15 Pro', 'price' => 850000, 'description' => 'Latest iPhone with advanced camera system'],
                ['name' => 'Samsung Galaxy S24', 'price' => 750000, 'description' => 'Premium Android smartphone with AI features'],
                ['name' => 'MacBook Air M2', 'price' => 1200000, 'description' => 'Lightweight laptop with powerful M2 chip'],
                ['name' => 'Dell XPS 13', 'price' => 950000, 'description' => 'Ultra-thin laptop with stunning display'],
                ['name' => 'Sony WH-1000XM5', 'price' => 180000, 'description' => 'Premium noise-cancelling headphones'],
                ['name' => 'Apple Watch Series 9', 'price' => 250000, 'description' => 'Advanced smartwatch with health monitoring'],
                ['name' => 'iPad Air 5th Gen', 'price' => 450000, 'description' => 'Versatile tablet for work and entertainment'],
                ['name' => 'Samsung Galaxy Tab S9', 'price' => 380000, 'description' => 'Premium Android tablet experience'],
                ['name' => 'AirPods Pro 2', 'price' => 120000, 'description' => 'Wireless earbuds with active noise cancellation'],
                ['name' => 'DJI Mini 3 Pro', 'price' => 320000, 'description' => 'Compact drone with 4K camera'],
            ],
            'clothing' => [
                ['name' => 'Nike Air Max 270', 'price' => 45000, 'description' => 'Comfortable running shoes with Air Max technology'],
                ['name' => 'Adidas Ultraboost 22', 'price' => 52000, 'description' => 'Premium running shoes with energy return'],
                ['name' => 'Levi\'s 501 Original Jeans', 'price' => 18000, 'description' => 'Classic straight-fit denim jeans'],
                ['name' => 'Uniqlo Cotton T-Shirt', 'price' => 3500, 'description' => 'Soft cotton t-shirt in various colors'],
                ['name' => 'Zara Blazer Jacket', 'price' => 28000, 'description' => 'Professional blazer for office wear'],
                ['name' => 'H&M Summer Dress', 'price' => 15000, 'description' => 'Lightweight summer dress with floral print'],
                ['name' => 'Puma Track Jacket', 'price' => 22000, 'description' => 'Sporty jacket perfect for workouts'],
                ['name' => 'Gap Hooded Sweatshirt', 'price' => 12000, 'description' => 'Comfortable hoodie for casual wear'],
                ['name' => 'Tommy Hilfiger Polo Shirt', 'price' => 8500, 'description' => 'Classic polo shirt with embroidered logo'],
                ['name' => 'Calvin Klein Underwear Set', 'price' => 6500, 'description' => 'Comfortable and stylish underwear'],
            ],
            'home-garden' => [
                ['name' => 'Philips Hue Smart Bulb', 'price' => 8500, 'description' => 'Smart LED bulb with app control'],
                ['name' => 'Dyson V15 Detect', 'price' => 180000, 'description' => 'Cordless vacuum with laser detection'],
                ['name' => 'KitchenAid Stand Mixer', 'price' => 95000, 'description' => 'Professional kitchen mixer in various colors'],
                ['name' => 'IKEA MALM Bed Frame', 'price' => 45000, 'description' => 'Modern bed frame with storage'],
                ['name' => 'Bosch Dishwasher', 'price' => 120000, 'description' => 'Energy-efficient dishwasher with multiple programs'],
                ['name' => 'Garden Hose Set', 'price' => 8500, 'description' => '50ft garden hose with spray nozzle'],
                ['name' => 'Plant Pot Set', 'price' => 3500, 'description' => 'Set of 5 ceramic plant pots'],
                ['name' => 'LED Grow Light', 'price' => 12000, 'description' => 'Full spectrum LED light for indoor plants'],
                ['name' => 'Garden Tool Set', 'price' => 18000, 'description' => 'Complete set of essential garden tools'],
                ['name' => 'Outdoor Solar Lights', 'price' => 6500, 'description' => 'Solar-powered pathway lights'],
            ],
            'books' => [
                ['name' => 'The Alchemist by Paulo Coelho', 'price' => 3500, 'description' => 'Inspirational novel about following your dreams'],
                ['name' => 'Atomic Habits by James Clear', 'price' => 4200, 'description' => 'Guide to building good habits and breaking bad ones'],
                ['name' => 'Rich Dad Poor Dad by Robert Kiyosaki', 'price' => 3800, 'description' => 'Financial education and wealth building'],
                ['name' => 'The 7 Habits of Highly Effective People', 'price' => 4500, 'description' => 'Personal development and leadership'],
                ['name' => 'Think and Grow Rich by Napoleon Hill', 'price' => 3200, 'description' => 'Classic book on success and wealth'],
                ['name' => 'The Power of Now by Eckhart Tolle', 'price' => 4000, 'description' => 'Spiritual guide to living in the present'],
                ['name' => 'How to Win Friends and Influence People', 'price' => 3600, 'description' => 'Classic book on human relations'],
                ['name' => 'The Subtle Art of Not Giving a F*ck', 'price' => 3800, 'description' => 'Counterintuitive approach to living a good life'],
                ['name' => 'Deep Work by Cal Newport', 'price' => 4200, 'description' => 'Rules for focused success in a distracted world'],
                ['name' => 'The Psychology of Money by Morgan Housel', 'price' => 4500, 'description' => 'Timeless lessons on wealth, greed, and happiness'],
            ],
        ];

        // Create products for each vendor
        foreach ($createdVendors as $vendor) {
            $this->command->info("Creating products for vendor: {$vendor->name}");
            
            // Create 10 products for each category
            foreach ($categories as $category) {
                $categorySlug = $category->slug;
                
                // Skip if we don't have product data for this category
                if (!isset($productData[$categorySlug])) {
                    continue;
                }
                
                $products = $productData[$categorySlug];
                
                foreach ($products as $index => $productInfo) {
                    $productName = $productInfo['name'];
                    $price = $productInfo['price'];
                    $description = $productInfo['description'];
                    
                    // Add some variation to prices and inventory
                    $priceVariation = rand(-10, 10) / 100; // ±10% variation
                    $finalPrice = $price * (1 + $priceVariation);
                    $inventory = rand(5, 50);
                    
                    Product::updateOrCreate(
                        [
                            'user_id' => $vendor->id,
                            'category_id' => $category->id,
                            'name' => $productName,
                        ],
                        [
                            'slug' => Str::slug($productName . '-' . $vendor->id),
                            'description' => $description,
                            'price' => $finalPrice,
                            'compare_price' => $finalPrice * 1.2, // 20% markup for compare price
                            'inventory' => $inventory,
                            'product_type' => 'physical',
                            'images' => null, // Don't set default image - let vendors upload their own
                            'variants' => [],
                            'options' => [],
                            'is_active' => true,
                            'is_featured' => rand(0, 1) == 1, // Randomly feature some products
                            'sku' => 'SKU-' . strtoupper(substr($categorySlug, 0, 3)) . '-' . $vendor->id . '-' . ($index + 1),
                            'weight' => rand(100, 2000), // Weight in grams
                            'delivery_zones' => [1, 2, 3], // Default delivery zones
                        ]
                    );
                }
            }
        }

        $this->command->info('Successfully created 4 vendors with 60 products each (10 per category)');
    }
} 