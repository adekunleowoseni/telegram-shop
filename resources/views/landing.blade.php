<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $settings['app_name'] }} - E-commerce SaaS Platform</title>
    <meta name="description" content="{{ $settings['app_description'] }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom styles -->
    <style>
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .fade-in {
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .bg-grid-pattern {
            background-image: 
                linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        .navbar-scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .navbar-scrolled .text-white {
            color: #1f2937 !important;
        }
        .navbar-scrolled .text-white\/80 {
            color: #6b7280 !important;
        }
        .navbar-scrolled .text-white\/80:hover {
            color: #1f2937 !important;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center">
                    <div class="flex items-center space-x-3">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                            <img src="{{ asset(\App\Models\Setting::getValue('app_logo', 'images/nexven.png')) }}" alt="{{ $settings['app_name'] }}" class="w-18 h-18">
                        </div>
                        <span class="text-2xl font-bold text-white">{{ $settings['app_name'] }}</span>
                    </div>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-white/80 hover:text-white font-medium transition-colors">Features</a>
                    <a href="#pricing" class="text-white/80 hover:text-white font-medium transition-colors">Pricing</a>
                    <a href="/about" class="text-white/80 hover:text-white font-medium transition-colors">About</a>
                    <a href="/contact" class="text-white/80 hover:text-white font-medium transition-colors">Contact</a>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-white/80 hover:text-white px-4 py-2 rounded-lg font-medium transition-colors">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-white/80 hover:text-white px-4 py-2 rounded-lg font-medium transition-colors">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-white/80 hover:text-white px-4 py-2 rounded-lg font-medium transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="bg-white text-indigo-600 hover:bg-gray-50 px-6 py-2 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                            Get Started
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <!-- Dynamic Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-900">
            <!-- Animated Background Elements -->
            <div class="absolute inset-0">
                <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl floating-animation"></div>
                <div class="absolute top-3/4 right-1/4 w-80 h-80 bg-purple-500/20 rounded-full blur-3xl floating-animation" style="animation-delay: -2s;"></div>
                <div class="absolute bottom-1/4 left-1/3 w-64 h-64 bg-pink-500/20 rounded-full blur-3xl floating-animation" style="animation-delay: -4s;"></div>
                <div class="absolute top-1/2 right-1/3 w-72 h-72 bg-indigo-500/20 rounded-full blur-3xl floating-animation" style="animation-delay: -1s;"></div>
            </div>
            
            <!-- Grid Pattern Overlay -->
            <div class="absolute inset-0 bg-grid-pattern opacity-10"></div>
            
            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent"></div>
        </div>
        
        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="fade-in">
                <!-- Main Headline -->
                <h1 class="text-6xl md:text-8xl lg:text-9xl font-bold text-white mb-8 leading-tight">
                    <span class="block">Sell More,</span>
                    <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 via-orange-300 to-red-300">
                        Stress Less
                    </span>
                    <span class="block text-4xl md:text-6xl lg:text-7xl mt-4 text-white/80">
                        with Telegram Shopping
                    </span>
                </h1>
                
                <!-- Subtitle -->
                <p class="text-xl md:text-2xl lg:text-3xl text-white/90 mb-16 max-w-5xl mx-auto leading-relaxed font-light">
                    Turn your Telegram channel into a money-making machine. No website needed, no complicated setup. Just start selling and watch your business grow.
                </p>
            </div>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-8 justify-center items-center fade-in mb-20" style="animation-delay: 0.3s;">
                <a href="{{ route('register') }}" class="group bg-white text-indigo-600 hover:bg-gray-50 px-12 py-6 rounded-2xl text-xl font-bold transition-all duration-300 transform hover:scale-105 shadow-2xl hover:shadow-3xl">
                    <span class="flex items-center">
                        Try It Free Today
                        <svg class="ml-3 w-6 h-6 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </span>
                    <span class="block text-sm opacity-75 mt-2">• No credit card needed • 7 days free</span>
                </a>
                <a href="#features" class="group border-2 border-white/30 text-white hover:bg-white/10 px-12 py-6 rounded-2xl text-xl font-semibold transition-all duration-300 backdrop-blur-sm hover:border-white/50">
                    <span class="flex items-center">
                        Explore Features
                        <svg class="ml-3 w-6 h-6 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </span>
                </a>
            </div>
            
                        <!-- Trust Indicators -->
                        <div class="fade-in" style="animation-delay: 0.6s;">
                            <p class="text-white/70 text-lg font-medium mb-8">Join thousands of entrepreneurs who are already making money</p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                                <div class="text-center">
                                    <div class="text-4xl md:text-5xl font-bold text-white mb-2">2,500+</div>
                                    <div class="text-white/60 text-lg">Happy Sellers</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-4xl md:text-5xl font-bold text-white mb-2">$2.3M+</div>
                                    <div class="text-white/60 text-lg">Sales Generated</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-4xl md:text-5xl font-bold text-white mb-2">24/7</div>
                                    <div class="text-white/60 text-lg">Always Online</div>
                                </div>
                            </div>
                        </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 fade-in" style="animation-delay: 1s;">
            <div class="flex flex-col items-center text-white/60">
                <span class="text-sm font-medium mb-2">Scroll to explore</span>
                <div class="w-6 h-10 border-2 border-white/30 rounded-full flex justify-center">
                    <div class="w-1 h-3 bg-white/60 rounded-full mt-2 animate-bounce"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Why Our Sellers
                    <span class="gradient-text">Love Us</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    We've built the tools that actually work. No fluff, no complicated stuff. Just features that help you sell more.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Your Personal Sales Assistant</h3>
                    <p class="text-gray-600 leading-relaxed">Your bot never sleeps, never takes breaks, and never gets tired of answering the same questions. It's like having a super-efficient employee who works 24/7.</p>
                </div>

                <!-- Feature 2 -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Sell Anything, Anywhere</h3>
                    <p class="text-gray-600 leading-relaxed">Physical products, digital downloads, services, subscriptions - you name it. Upload once, sell everywhere. We'll even tell you when you're running low on stock.</p>
                </div>

                <!-- Feature 3 -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Never Lose Track of Orders</h3>
                    <p class="text-gray-600 leading-relaxed">Your customers get updates automatically. You see everything in one place. No more "where's my order?" messages at 2 AM.</p>
                </div>

                <!-- Feature 4 -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Get Paid, No Matter Where</h3>
                    <p class="text-gray-600 leading-relaxed">Credit cards, PayPal, bank transfers - we've got you covered. Your customers can pay however they want, and you get your money fast.</p>
                </div>

                <!-- Feature 5 -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-pink-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Know What's Working</h3>
                    <p class="text-gray-600 leading-relaxed">See which products are flying off the shelves and which ones are collecting dust. Make smarter decisions with real data, not guesswork.</p>
                </div>

                <!-- Feature 6 -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Built to Handle Success</h3>
                    <p class="text-gray-600 leading-relaxed">Whether you're selling 10 items or 10,000, we won't break a sweat. Your store stays fast and reliable, even when you're crushing it.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-24 bg-gradient-to-br from-gray-50 to-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Pick Your
                    <span class="gradient-text">Perfect Plan</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Start free, pay only when you're making money. No tricks, no hidden fees. Just honest pricing that grows with your business.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($packages as $index => $package)
                    <div class="group bg-white rounded-3xl shadow-lg border border-gray-200 p-8 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 {{ $index === 1 ? 'shadow-2xl border-2 border-indigo-500' : '' }}">
                        @if($index === 1)
                            <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                                <span class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-2 rounded-full text-sm font-semibold shadow-lg">Most Popular</span>
                            </div>
                        @endif
                    <div class="text-center">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $package->name }}</h3>
                            <p class="text-gray-600 mb-6">{{ $package->description }}</p>
                            <div class="text-5xl font-bold text-gray-900 mb-2">{{ $currencySymbol }}{{ $package->price }}<span class="text-lg text-gray-600">/{{ $package->duration }}</span></div>
                            <p class="text-gray-600 mb-8">7-day free trial included</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                            @if($package->max_products)
                        <li class="flex items-center">
                                    <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                                    </div>
                                    <span class="text-gray-700">{{ $package->max_products == -1 ? 'Unlimited' : 'Up to ' . $package->max_products }} products</span>
                        </li>
                            @endif
                            @if($package->max_orders)
                        <li class="flex items-center">
                                    <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                                    </div>
                                    <span class="text-gray-700">{{ $package->max_orders == -1 ? 'Unlimited' : $package->max_orders }} orders per month</span>
                        </li>
                            @endif
                            @if($package->telegram_bot)
                        <li class="flex items-center">
                                    <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                                    </div>
                                    <span class="text-gray-700">Telegram bot integration</span>
                        </li>
                            @endif
                            @if($package->analytics)
                        <li class="flex items-center">
                                    <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                </div>
                                    <span class="text-gray-700">{{ $package->analytics ? 'Advanced' : 'Basic' }} analytics</span>
                        </li>
                            @endif
                            @if($package->max_staff)
                        <li class="flex items-center">
                                    <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                                    </div>
                                    <span class="text-gray-700">{{ $package->max_staff == -1 ? 'Unlimited' : 'Up to ' . $package->max_staff }} staff members</span>
                        </li>
                            @endif
                            @if($package->custom_payment_gateway)
                        <li class="flex items-center">
                                    <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                                    </div>
                                    <span class="text-gray-700">Custom payment gateway</span>
                        </li>
                            @endif
                            @if($package->digital_products)
                        <li class="flex items-center">
                                    <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                                    </div>
                                    <span class="text-gray-700">Digital products support</span>
                        </li>
                            @endif
                            @if(isset($package->features) && is_array($package->features))
                                @foreach($package->features as $feature)
                        <li class="flex items-center">
                                        <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                            <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                                        </div>
                                        <span class="text-gray-700">{{ $feature }}</span>
                        </li>
                                @endforeach
                            @endif
                    </ul>
                        <a href="{{ route('register') }}" class="w-full {{ $index === 1 ? 'bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700' : 'bg-gray-600 hover:bg-gray-700' }} text-white py-4 px-6 rounded-xl font-semibold transition-all duration-300 block text-center transform hover:scale-105 {{ $index === 1 ? 'shadow-lg' : '' }}">
                            Start Free Trial
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="relative py-24 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0">
            <div class="absolute top-10 left-10 w-64 h-64 bg-white/10 rounded-full blur-3xl floating-animation"></div>
            <div class="absolute bottom-10 right-10 w-80 h-80 bg-white/5 rounded-full blur-3xl floating-animation" style="animation-delay: -2s;"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-6xl font-bold text-white mb-8 leading-tight">
                Ready to Start
                <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-orange-300">
                    Making Money?
                </span>
            </h2>
            <p class="text-xl md:text-2xl text-white/90 mb-12 max-w-3xl mx-auto leading-relaxed">
                Stop dreaming about your side hustle. Start building it today. Join thousands of entrepreneurs who are already making money with Telegram.
            </p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="{{ route('register') }}" class="bg-white text-indigo-600 hover:bg-gray-50 px-10 py-4 rounded-xl text-lg font-bold transition-all duration-300 transform hover:scale-105 shadow-2xl">
                    Start Free Trial
                    <span class="ml-2 text-sm opacity-75">• No credit card required</span>
                </a>
                <a href="#contact" class="border-2 border-white/30 text-white hover:bg-white/10 px-10 py-4 rounded-xl text-lg font-semibold transition-all duration-300 backdrop-blur-sm">
                    Contact Sales
                </a>
            </div>
            
            <!-- Trust Badges -->
            <div class="mt-16 flex justify-center items-center space-x-8 opacity-60">
                <div class="text-white/50 text-sm font-medium">✓ 7-day free trial</div>
                <div class="w-px h-4 bg-white/30"></div>
                <div class="text-white/50 text-sm font-medium">✓ No setup fees</div>
                <div class="w-px h-4 bg-white/30"></div>
                <div class="text-white/50 text-sm font-medium">✓ Cancel anytime</div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                            <img src="{{ asset(\App\Models\Setting::getValue('app_logo', 'images/nexven.png')) }}" alt="{{ $settings['app_name'] }}" class="w-18 h-18">
                        </div>
                        <span class="ml-3 text-2xl font-bold">{{ $settings['app_name'] }}</span>
                    </div>
                    <p class="text-gray-400 mb-8 text-lg leading-relaxed max-w-md">
                        {{ $settings['app_description'] }}
                    </p>
                    <div class="flex space-x-4">
                        @if($settings['social_facebook'])
                            <a href="{{ $settings['social_facebook'] }}" target="_blank" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-indigo-600 transition-all duration-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        @endif
                        @if($settings['social_twitter'])
                            <a href="{{ $settings['social_twitter'] }}" target="_blank" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-indigo-600 transition-all duration-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                            </svg>
                        </a>
                        @endif
                        @if($settings['social_linkedin'])
                            <a href="{{ $settings['social_linkedin'] }}" target="_blank" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-indigo-600 transition-all duration-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-6">Product</h3>
                    <ul class="space-y-3">
                        <li><a href="#features" class="text-gray-400 hover:text-white transition-colors">Features</a></li>
                        <li><a href="#pricing" class="text-gray-400 hover:text-white transition-colors">Pricing</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-6">Company</h3>
                    <ul class="space-y-3">
                        <li><a href="/about" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="/blog" class="text-gray-400 hover:text-white transition-colors">Blog</a></li>
                        <li><a href="/contact" class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} {{ $settings['app_name'] }}. All rights reserved.</p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Privacy Policy</a>
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Terms of Service</a>
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript for enhanced interactions -->
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Parallax effect for hero background elements
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const parallaxElements = document.querySelectorAll('.floating-animation');
            
            parallaxElements.forEach((element, index) => {
                const speed = 0.5 + (index * 0.1);
                const yPos = -(scrolled * speed);
                element.style.transform = `translateY(${yPos}px)`;
            });
        });

        // Add loading animation
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');
        });
    </script>
</body>
</html> 