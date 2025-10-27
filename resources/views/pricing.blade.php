<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Nexven') }} - Pricing</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Navigation -->
        <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center">
                            <img src="{{ asset(\App\Models\Setting::getValue('app_logo', 'images/nexven.png')) }}" alt="{{ config('app.name', 'Nexven') }}" class="w-8 h-8">
                        </div>
                        <span class="ml-3 text-xl font-bold text-gray-900">{{ config('app.name', 'Nexven') }}</span>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="/" class="text-gray-600 hover:text-gray-900 transition-colors">Home</a>
                        <a href="/about" class="text-gray-600 hover:text-gray-900 transition-colors">About</a>
                        <a href="/blog" class="text-gray-600 hover:text-gray-900 transition-colors">Blog</a>
                        <a href="/pricing" class="text-blue-600 font-medium">Pricing</a>
                        <a href="/contact" class="text-gray-600 hover:text-gray-900 transition-colors">Contact</a>
                    </div>

                    <!-- Auth Buttons -->
                    <div class="flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 transition-colors">
                                    Log in
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                        Get Started
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-white to-purple-50 py-24">
            <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>
            
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                        Simple, <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Transparent</span> Pricing
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                        Choose the plan that best fits your business needs. All plans include our core features with no hidden fees.
                    </p>
                </div>
            </div>
        </section>

        <!-- Pricing Section -->
        <section class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-{{ count($packages) }} gap-8">
                    @foreach($packages as $package)
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 {{ $loop->iteration === 2 ? 'ring-2 ring-blue-500 relative' : '' }}">
                            @if($loop->iteration === 2)
                                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                                    <span class="bg-blue-500 text-white px-4 py-2 rounded-full text-sm font-semibold">Most Popular</span>
                                </div>
                            @endif
                            
                            <div class="text-center">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $package->name }}</h3>
                                <p class="text-gray-600 mb-6">{{ $package->description }}</p>
                                <div class="text-4xl font-bold text-gray-900 mb-2">
                                    ${{ number_format($package->price, 2) }}
                                    <span class="text-lg text-gray-600">/{{ $package->duration }}</span>
                                </div>
                                <p class="text-gray-600 mb-8">Billed {{ $package->duration }}</p>
                            </div>
                            
                            <ul class="space-y-4 mb-8">
                                @if($package->max_products)
                                    <li class="flex items-center">
                                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Up to {{ number_format($package->max_products) }} products
                                    </li>
                                @endif
                                
                                @if($package->max_orders)
                                    <li class="flex items-center">
                                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        {{ number_format($package->max_orders) }} orders per month
                                    </li>
                                @endif
                                
                                @if($package->telegram_bot)
                                    <li class="flex items-center">
                                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Telegram bot integration
                                    </li>
                                @endif
                                
                                @if($package->analytics)
                                    <li class="flex items-center">
                                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Advanced analytics
                                    </li>
                                @endif
                                
                                @if($package->digital_products)
                                    <li class="flex items-center">
                                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Digital products support
                                    </li>
                                @endif
                                
                                @if($package->custom_payment_gateway)
                                    <li class="flex items-center">
                                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Custom payment gateways
                                    </li>
                                @endif
                                
                                @if($package->max_staff)
                                    <li class="flex items-center">
                                        <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Up to {{ $package->max_staff }} staff members
                                    </li>
                                @endif
                                
                                @if($package->features && is_array($package->features))
                                    @foreach($package->features as $feature)
                                        <li class="flex items-center">
                                            <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            {{ $feature }}
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                            
                            <a href="{{ route('register') }}" class="w-full {{ $loop->iteration === 2 ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-600 hover:bg-gray-700' }} text-white py-3 px-6 rounded-lg font-semibold transition duration-300 block text-center">
                                Get Started
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-24 bg-gray-50">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                        Frequently Asked Questions
                    </h2>
                    <p class="text-xl text-gray-600">
                        Everything you need to know about our pricing and plans.
                    </p>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Can I change my plan anytime?</h3>
                        <p class="text-gray-600">
                            Yes, you can upgrade or downgrade your plan at any time. Changes will be reflected in your next billing cycle.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Is there a setup fee?</h3>
                        <p class="text-gray-600">
                            No setup fees! We believe in transparent pricing. You only pay for the plan you choose, with no hidden costs.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">What payment methods do you accept?</h3>
                        <p class="text-gray-600">
                            We accept all major credit cards, PayPal, and bank transfers for annual plans. All payments are processed securely.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Do you offer refunds?</h3>
                        <p class="text-gray-600">
                            We offer a 30-day money-back guarantee. If you're not satisfied with our service, we'll refund your payment.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Can I cancel my subscription?</h3>
                        <p class="text-gray-600">
                            Yes, you can cancel your subscription at any time. There are no long-term contracts or cancellation fees.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-24 bg-gradient-to-r from-blue-600 to-purple-600">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                    Ready to get started?
                </h2>
                <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                    Join thousands of businesses that trust Nexven to power their e-commerce success.
                </p>
                <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-4 rounded-xl text-lg font-semibold hover:bg-gray-100 transition-all transform hover:scale-105 shadow-lg">
                    Start Free Trial
                </a>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-4 gap-8">
                    <div>
                        <div class="flex items-center mb-4">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                                <img src="{{ asset(\App\Models\Setting::getValue('app_logo', 'images/nexven.png')) }}" alt="{{ config('app.name', 'Nexven') }}" class="w-6 h-6">
                            </div>
                            <span class="ml-2 text-xl font-bold">{{ config('app.name', 'Nexven') }}</span>
                        </div>
                        <p class="text-gray-400">
                            Next generation e-commerce platform for modern businesses.
                        </p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Product</h3>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="#" class="hover:text-white transition-colors">Features</a></li>
                            <li><a href="/pricing" class="hover:text-white transition-colors">Pricing</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">API</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Documentation</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Company</h3>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="/about" class="hover:text-white transition-colors">About</a></li>
                            <li><a href="/blog" class="hover:text-white transition-colors">Blog</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Careers</a></li>
                            <li><a href="/contact" class="hover:text-white transition-colors">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Support</h3>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="#" class="hover:text-white transition-colors">Help Center</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Community</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Status</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Security</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'Nexven') }}. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
