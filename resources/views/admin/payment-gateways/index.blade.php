@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto py-8" x-data="{ openSettings: null }">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">System Payment Gateways</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Manage platform-wide payment processing options</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.payment-gateways.webhooks') }}" 
               class="inline-flex items-center px-4 py-2 bg-amber-600 text-white text-sm font-semibold rounded-lg shadow hover:bg-amber-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>
                Webhook Dashboard
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <p class="text-sm text-green-800">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <div>
                    <p class="text-sm text-red-800 font-medium">Please fix the following errors:</p>
                    <ul class="list-disc pl-5 mt-1 text-sm text-red-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- System Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Gateways -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 rounded-xl p-6 border border-blue-200 dark:border-blue-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-600 dark:text-blue-300">Total Gateways</p>
                    <p class="text-3xl font-bold text-blue-900 dark:text-blue-100">{{ $gateways->count() }}</p>
                </div>
                <div class="p-3 rounded-full bg-blue-500 text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Active Gateways -->
        <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900 dark:to-green-800 rounded-xl p-6 border border-green-200 dark:border-green-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-green-600 dark:text-green-300">Active</p>
                    <p class="text-3xl font-bold text-green-900 dark:text-green-100">{{ $gateways->where('is_active', true)->count() }}</p>
                </div>
                <div class="p-3 rounded-full bg-green-500 text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Test Mode -->
        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-yellow-900 dark:to-yellow-800 rounded-xl p-6 border border-yellow-200 dark:border-yellow-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-yellow-600 dark:text-yellow-300">Test Mode</p>
                    <p class="text-3xl font-bold text-yellow-900 dark:text-yellow-100">{{ $gateways->where('is_test_mode', true)->count() }}</p>
                </div>
                <div class="p-3 rounded-full bg-yellow-500 text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Live Mode -->
        <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900 dark:to-purple-800 rounded-xl p-6 border border-purple-200 dark:border-purple-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-purple-600 dark:text-purple-300">Live Mode</p>
                    <p class="text-3xl font-bold text-purple-900 dark:text-purple-100">{{ $gateways->where('is_test_mode', false)->count() }}</p>
                </div>
                <div class="p-3 rounded-full bg-purple-500 text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Gateway Management</h3>
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-500 dark:text-gray-400">Quick filters:</span>
                <a href="{{ route('admin.payment-gateways.index') }}" class="px-3 py-1 text-xs font-medium rounded-full {{ !request('status') && !request('mode') ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">All</a>
                <a href="{{ route('admin.payment-gateways.index', ['status' => 'enabled']) }}" class="px-3 py-1 text-xs font-medium rounded-full {{ request('status') === 'enabled' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">Active</a>
                <a href="{{ route('admin.payment-gateways.index', ['mode' => 'live']) }}" class="px-3 py-1 text-xs font-medium rounded-full {{ request('mode') === 'live' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">Live</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.payment-gateways.index') }}" class="flex items-center space-x-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100"
                       placeholder="Search gateways...">
            </div>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
                Search
            </button>
        </form>
    </div>

    <!-- Gateways Grid -->
    @if($gateways->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($gateways as $gateway)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow">
                    <!-- Gateway Header -->
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                    @if($gateway->name === 'paystack')
                                        <img src="/payment-logos/paystack.jpg" alt="Paystack" class="w-8 h-8">
                                    @elseif($gateway->name === 'flutterwave')
                                        <img src="/payment-logos/flutterwave.png" alt="Flutterwave" class="w-8 h-8">
                                    @elseif($gateway->name === 'stripe')
                                        <img src="/payment-logos/stripe.png" alt="Stripe" class="w-8 h-8">
                                    @elseif($gateway->name === 'monnify' || $gateway->name === 'monify')
                                        <img src="/payment-logos/monnify.png" alt="Monnify" class="w-8 h-8">
                                    @elseif($gateway->name === 'paypal')
                                        <img src="/payment-logos/paypal.png" alt="PayPal" class="w-8 h-8">
                                    @elseif($gateway->name === 'razorpay')
                                        <img src="/payment-logos/razorpay.png" alt="Razorpay" class="w-8 h-8">
                                    @else
                                        <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="10" stroke-width="2" />
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $gateway->display_name ?? ucfirst($gateway->name) }}</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ ucfirst($gateway->name) }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Status Indicators -->
                        <div class="flex items-center space-x-2 mt-2">
                            <form action="{{ route('admin.payment-gateways.toggle-status', $gateway->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $gateway->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                    {{ $gateway->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.payment-gateways.toggle-test-mode', $gateway->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $gateway->is_test_mode ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' }}">
                                    {{ $gateway->is_test_mode ? 'Test' : 'Live' }}
                                </button>
                            </form>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ ($gateway->confirmation_method ?? 'polling') === 'polling' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' }}">
                                {{ ($gateway->confirmation_method ?? 'polling') === 'polling' ? 'Polling' : 'Webhook' }}
                            </span>
                        </div>
                    </div>

                    <!-- Gateway Actions -->
                    <div class="p-6">
                        <button type="button" @click="openSettings = {{ $gateway->id }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Configure Settings
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-12 text-center">
                <div class="mx-auto w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">No payment gateways configured</h3>
                <p class="text-gray-500 dark:text-gray-400">System payment gateways will appear here once configured.</p>
            </div>
        </div>
    @endif

    <!-- Settings Modal (Alpine.js) -->
        @foreach($gateways as $gateway)
    <div x-show="openSettings === {{ $gateway->id }}" class="fixed inset-0 z-50 flex items-center justify-center bg-opacity-20" x-cloak>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl w-full max-w-lg p-6 relative">
                <button @click="openSettings = null" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                <h2 class="text-xl font-bold mb-6 text-gray-900 dark:text-gray-100">{{ $gateway->display_name ?? ucfirst($gateway->name) }} Configuration</h2>
                <form action="{{ route('admin.payment-gateways.update', $gateway->id) }}" method="POST" x-data="{ showTest: false, showLive: true }">
                    @csrf
                    @method('PATCH')
                    <div class="space-y-4">
                        <!-- Show/Hide Live Fields Button -->
                        <div>
                            <button type="button" @click="showLive = !showLive" class="px-3 py-1 rounded bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-xs font-semibold">
                                <span x-show="showLive">Hide Live Fields</span>
                                <span x-show="!showLive">Show Live Fields</span>
                            </button>
                        </div>
                        <div x-show="showLive">
                        <!-- Show payment method as read-only -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Payment Method</label>
                            <input type="text" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" value="{{ ucfirst($gateway->name) }}" readonly>
                        </div>
                        <!-- Live URL field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Payment URL (Live)</label>
                            <input type="text" name="payment_url" value="{{ $gateway->settings['payment_url'] ?? $gateway->payment_url ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        <!-- Gateway-specific live fields (existing code) -->
                        <!-- Stripe fields -->
                        @if($gateway->name === 'stripe')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Publishable Key (Live)</label>
                            <input type="text" name="public_key" value="{{ $gateway->settings['public_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Secret Key (Live)</label>
                            <input type="text" name="secret_key" value="{{ $gateway->settings['secret_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        @endif
                        <!-- Paystack fields -->
                        @if($gateway->name === 'paystack')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Public Key (Live)</label>
                            <input type="text" name="public_key" value="{{ $gateway->settings['public_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Secret Key (Live)</label>
                            <input type="text" name="secret_key" value="{{ $gateway->settings['secret_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        @endif
                        <!-- Monnify fields -->
                        @if($gateway->name === 'monnify' || $gateway->name === 'monify')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">API Key (Live)</label>
                            <input type="text" name="api_key" value="{{ $gateway->settings['api_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Secret Key (Live)</label>
                            <input type="text" name="secret_key" value="{{ $gateway->settings['secret_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Contract Code (Live)</label>
                            <input type="text" name="contract_code" value="{{ $gateway->settings['contract_code'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        @endif
                        <!-- PayPal fields -->
                        @if($gateway->name === 'paypal')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Client ID (Live)</label>
                            <input type="text" name="client_id" value="{{ $gateway->settings['client_id'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Client Secret (Live)</label>
                            <input type="text" name="client_secret" value="{{ $gateway->settings['client_secret'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        @endif
                        <!-- Flutterwave fields -->
                        @if($gateway->name === 'flutterwave')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Public Key (Live)</label>
                            <input type="text" name="public_key" value="{{ $gateway->settings['public_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Secret Key (Live)</label>
                            <input type="text" name="secret_key" value="{{ $gateway->settings['secret_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        @endif
                        </div>
                        <!-- Toggle Test Fields Button and Test Fields (existing code) -->
                        <!-- Toggle Test Fields Button -->
                        <div>
                            <button type="button" @click="showTest = !showTest" class="px-3 py-1 rounded bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-xs font-semibold">
                                <span x-show="!showTest">Show Test Fields</span>
                                <span x-show="showTest">Hide Test Fields</span>
                            </button>
                        </div>
                        <!-- Test fields (toggle) -->
                        <div x-show="showTest">
                            <!-- Test URL field -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Payment URL (Test)</label>
                                <input type="text" name="test_payment_url" value="{{ $gateway->test_settings['payment_url'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            <!-- Stripe test fields -->
                            @if($gateway->name === 'stripe')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Publishable Key (Test)</label>
                                <input type="text" name="test_public_key" value="{{ $gateway->test_settings['public_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Secret Key (Test)</label>
                                <input type="text" name="test_secret_key" value="{{ $gateway->test_settings['secret_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            @endif
                            <!-- Paystack test fields -->
                            @if($gateway->name === 'paystack')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Public Key (Test)</label>
                                <input type="text" name="test_public_key" value="{{ $gateway->test_settings['public_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Secret Key (Test)</label>
                                <input type="text" name="test_secret_key" value="{{ $gateway->test_settings['secret_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            @endif
                            <!-- Monnify test fields -->
                            @if($gateway->name === 'monnify' || $gateway->name === 'monify')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">API Key (Test)</label>
                                <input type="text" name="test_api_key" value="{{ $gateway->test_settings['api_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Secret Key (Test)</label>
                                <input type="text" name="test_secret_key" value="{{ $gateway->test_settings['secret_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Contract Code (Test)</label>
                                <input type="text" name="test_contract_code" value="{{ $gateway->test_settings['contract_code'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            @endif
                            <!-- PayPal test fields -->
                            @if($gateway->name === 'paypal')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Client ID (Test)</label>
                                <input type="text" name="test_client_id" value="{{ $gateway->test_settings['client_id'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Client Secret (Test)</label>
                                <input type="text" name="test_client_secret" value="{{ $gateway->test_settings['client_secret'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            @endif
                            <!-- Flutterwave test fields -->
                            @if($gateway->name === 'flutterwave')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Public Key (Test)</label>
                                <input type="text" name="test_public_key" value="{{ $gateway->test_settings['public_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Secret Key (Test)</label>
                                <input type="text" name="test_secret_key" value="{{ $gateway->test_settings['secret_key'] ?? '' }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                            </div>
                            @endif
                        </div>
                        <!-- Confirmation Method -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Confirmation Method</label>
                            <select name="confirmation_method" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                                <option value="polling" {{ ($gateway->confirmation_method ?? 'polling') === 'polling' ? 'selected' : '' }}>Polling (I've Paid button)</option>
                                <option value="webhook" {{ ($gateway->confirmation_method ?? '') === 'webhook' ? 'selected' : '' }}>Webhook (Automatic)</option>
                            </select>
                        </div>
                        <!-- Webhook fields (common) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Webhook URL</label>
                            <input type="text" name="webhook_url" value="{{ $gateway->webhook_url }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Webhook Secret</label>
                            <input type="text" name="webhook_secret" value="{{ $gateway->webhook_secret }}" class="block w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" @click="openSettings = null" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-800 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 font-semibold">Save Configuration</button>
                    </div>
                </form>
            </div>
        </div>
        @endforeach
</div>
@endsection 