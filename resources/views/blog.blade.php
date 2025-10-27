<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $settings['app_name'] }} - Blog</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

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
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center">
                            <img src="{{ asset(\App\Models\Setting::getValue('app_logo', 'images/nexven.png')) }}" alt="{{ $settings['app_name'] }}" class="w-12 h-12">
                        </div>
                        <span class="ml-3 text-xl font-bold text-gray-900">{{ $settings['app_name'] }}</span>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="/" class="text-gray-600 hover:text-gray-900 transition-colors">Home</a>
                        <a href="/about" class="text-gray-600 hover:text-gray-900 transition-colors">About</a>
                        <a href="/blog" class="text-blue-600 font-medium">Blog</a>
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
                        Nexven <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Blog</span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                        Insights, tips, and strategies to help you succeed in e-commerce and grow your business.
                    </p>
                </div>
            </div>
        </section>

        <!-- Blog Content -->
        <section class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-3 gap-12">
                    <!-- Main Content -->
                    <div class="lg:col-span-2">
                        <!-- Featured Post -->
                        <article class="mb-12">
                            <div class="bg-gradient-to-br from-blue-100 to-purple-100 rounded-2xl p-8 mb-6">
                                <div class="flex items-center mb-4">
                                    <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-medium">Featured</span>
                                    <span class="text-gray-500 ml-4">December 15, 2024</span>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-4">
                                    The Future of E-commerce: Trends to Watch in 2025
                                </h2>
                                <p class="text-lg text-gray-600 mb-6">
                                    Discover the key trends that will shape the e-commerce landscape in 2025, from AI-powered personalization to social commerce integration.
                                </p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-purple-400 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold">JD</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-medium text-gray-900">John Doe</div>
                                            <div class="text-gray-500 text-sm">CEO & Founder</div>
                                        </div>
                                    </div>
                                    <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Read More →</a>
                                </div>
                            </div>
                        </article>

                        <!-- Regular Posts -->
                        <div class="space-y-12">
                            <article class="border-b border-gray-200 pb-12">
                                <div class="flex items-center mb-4">
                                    <span class="bg-green-600 text-white px-3 py-1 rounded-full text-sm font-medium">Strategy</span>
                                    <span class="text-gray-500 ml-4">December 12, 2024</span>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-4">
                                    10 Proven Strategies to Increase Your E-commerce Conversion Rate
                                </h3>
                                <p class="text-gray-600 mb-6">
                                    Learn the most effective strategies used by successful e-commerce businesses to convert visitors into customers and boost your sales.
                                </p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-br from-green-400 to-blue-400 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold text-sm">JS</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-medium text-gray-900">Jane Smith</div>
                                            <div class="text-gray-500 text-sm">CTO</div>
                                        </div>
                                    </div>
                                    <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Read More →</a>
                                </div>
                            </article>

                            <article class="border-b border-gray-200 pb-12">
                                <div class="flex items-center mb-4">
                                    <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-medium">Technology</span>
                                    <span class="text-gray-500 ml-4">December 10, 2024</span>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-4">
                                    How AI is Revolutionizing Customer Service in E-commerce
                                </h3>
                                <p class="text-gray-600 mb-6">
                                    Explore how artificial intelligence is transforming customer service and creating better shopping experiences for customers worldwide.
                                </p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold text-sm">MJ</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-medium text-gray-900">Mike Johnson</div>
                                            <div class="text-gray-500 text-sm">Head of Customer Success</div>
                                        </div>
                                    </div>
                                    <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Read More →</a>
                                </div>
                            </article>

                            <article class="border-b border-gray-200 pb-12">
                                <div class="flex items-center mb-4">
                                    <span class="bg-orange-600 text-white px-3 py-1 rounded-full text-sm font-medium">Marketing</span>
                                    <span class="text-gray-500 ml-4">December 8, 2024</span>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-4">
                                    Social Media Marketing Strategies for E-commerce Success
                                </h3>
                                <p class="text-gray-600 mb-6">
                                    Master the art of social media marketing to drive traffic, increase brand awareness, and boost sales for your e-commerce business.
                                </p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-br from-orange-400 to-red-400 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold text-sm">AS</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-medium text-gray-900">Alice Smith</div>
                                            <div class="text-gray-500 text-sm">Marketing Director</div>
                                        </div>
                                    </div>
                                    <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Read More →</a>
                                </div>
                            </article>

                            <article class="border-b border-gray-200 pb-12">
                                <div class="flex items-center mb-4">
                                    <span class="bg-red-600 text-white px-3 py-1 rounded-full text-sm font-medium">Analytics</span>
                                    <span class="text-gray-500 ml-4">December 5, 2024</span>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-4">
                                    Understanding Your E-commerce Analytics: Key Metrics to Track
                                </h3>
                                <p class="text-gray-600 mb-6">
                                    Learn which metrics matter most for your e-commerce business and how to use analytics to make data-driven decisions.
                                </p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-br from-red-400 to-pink-400 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold text-sm">RK</span>
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-medium text-gray-900">Robert Kim</div>
                                            <div class="text-gray-500 text-sm">Data Analyst</div>
                                        </div>
                                    </div>
                                    <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Read More →</a>
                                </div>
                            </article>
                        </div>

                        <!-- Pagination -->
                        <div class="flex justify-center mt-12">
                            <nav class="flex items-center space-x-2">
                                <a href="#" class="px-4 py-2 text-gray-500 hover:text-gray-700">Previous</a>
                                <a href="#" class="px-4 py-2 bg-blue-600 text-white rounded-lg">1</a>
                                <a href="#" class="px-4 py-2 text-gray-500 hover:text-gray-700">2</a>
                                <a href="#" class="px-4 py-2 text-gray-500 hover:text-gray-700">3</a>
                                <a href="#" class="px-4 py-2 text-gray-500 hover:text-gray-700">Next</a>
                            </nav>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <!-- Search -->
                        <div class="bg-gray-50 rounded-2xl p-6 mb-8">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Search</h3>
                            <div class="relative">
                                <input type="text" placeholder="Search articles..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <button class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Categories -->
                        <div class="bg-gray-50 rounded-2xl p-6 mb-8">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Categories</h3>
                            <ul class="space-y-2">
                                <li><a href="#" class="flex items-center justify-between text-gray-600 hover:text-blue-600">
                                    <span>Strategy</span>
                                    <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs">12</span>
                                </a></li>
                                <li><a href="#" class="flex items-center justify-between text-gray-600 hover:text-blue-600">
                                    <span>Technology</span>
                                    <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs">8</span>
                                </a></li>
                                <li><a href="#" class="flex items-center justify-between text-gray-600 hover:text-blue-600">
                                    <span>Marketing</span>
                                    <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs">15</span>
                                </a></li>
                                <li><a href="#" class="flex items-center justify-between text-gray-600 hover:text-blue-600">
                                    <span>Analytics</span>
                                    <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs">6</span>
                                </a></li>
                                <li><a href="#" class="flex items-center justify-between text-gray-600 hover:text-blue-600">
                                    <span>Customer Success</span>
                                    <span class="bg-gray-200 text-gray-600 px-2 py-1 rounded-full text-xs">9</span>
                                </a></li>
                            </ul>
                        </div>

                        <!-- Popular Posts -->
                        <div class="bg-gray-50 rounded-2xl p-6 mb-8">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Popular Posts</h3>
                            <div class="space-y-4">
                                <article>
                                    <h4 class="font-medium text-gray-900 mb-2 hover:text-blue-600">
                                        <a href="#">5 Ways to Optimize Your Product Pages for Better Sales</a>
                                    </h4>
                                    <p class="text-sm text-gray-500">December 3, 2024</p>
                                </article>
                                <article>
                                    <h4 class="font-medium text-gray-900 mb-2 hover:text-blue-600">
                                        <a href="#">The Complete Guide to E-commerce SEO</a>
                                    </h4>
                                    <p class="text-sm text-gray-500">November 28, 2024</p>
                                </article>
                                <article>
                                    <h4 class="font-medium text-gray-900 mb-2 hover:text-blue-600">
                                        <a href="#">Building Customer Loyalty in the Digital Age</a>
                                    </h4>
                                    <p class="text-sm text-gray-500">November 25, 2024</p>
                                </article>
                            </div>
                        </div>

                        <!-- Newsletter -->
                        <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl p-6 text-white">
                            <h3 class="text-lg font-bold mb-4">Subscribe to Our Newsletter</h3>
                            <p class="text-blue-100 mb-4">Get the latest insights and tips delivered to your inbox.</p>
                            <form class="space-y-3">
                                <input type="email" placeholder="Enter your email" class="w-full px-4 py-2 rounded-lg text-gray-900 focus:ring-2 focus:ring-white focus:border-transparent">
                                <button type="submit" class="w-full bg-white text-blue-600 px-4 py-2 rounded-lg font-medium hover:bg-gray-100 transition-colors">
                                    Subscribe
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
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
                            <li><a href="#" class="hover:text-white transition-colors">Pricing</a></li>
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
