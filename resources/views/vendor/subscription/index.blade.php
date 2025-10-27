<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Subscription Management') }}
        </h2>
        
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Trial Status -->
            @if($user->isOnTrial())
                <div class="mb-8 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border border-blue-200 dark:border-blue-800 rounded-lg overflow-hidden shadow-sm">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-blue-900 dark:text-blue-100">Free Trial Active</h3>
                                    <p class="text-sm text-blue-700 dark:text-blue-300">
                                        You have {{ $user->getTrialDaysRemaining() }} days remaining in your free trial
                                    </p>
                                    <p class="text-xs text-blue-600 dark:text-blue-400 mt-1">
                                        Trial ends: {{ $user->trial_ends_at->format('M d, Y \a\t g:i A') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('vendor.subscription.upgrade') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Upgrade Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($user->hasUsedTrial() && !$user->hasActiveSubscription())
                <div class="mb-8 bg-gradient-to-r from-red-50 to-pink-50 dark:from-red-900/20 dark:to-pink-900/20 border border-red-200 dark:border-red-800 rounded-lg overflow-hidden shadow-sm">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-8 w-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-red-900 dark:text-red-100">Trial Expired</h3>
                                    <p class="text-sm text-red-700 dark:text-red-300">
                                        Your free trial has expired. Subscribe to continue using our services.
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('vendor.subscription.upgrade') }}" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Subscribe Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Current Subscription -->
            @if($subscription)
                <div class="mb-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900">Current Subscription</h3>
                                <p class="text-sm text-gray-500">{{ $subscription->subscriptionPackage->name }} Plan</p>
                                <p class="text-sm text-gray-500">Expires: {{ $subscription->end_date->format('M d, Y') }}</p>
                                <p class="text-sm text-gray-500">Amount: {{ $currencySymbol }}{{ $subscription->amount_paid }}/{{ $subscription->subscriptionPackage->duration }}</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $subscription->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($subscription->status) }}
                                </span>
                                @if($subscription->status === 'active')
                                    <form method="POST" action="{{ route('vendor.subscription.cancel') }}" class="mt-2">
                                        @csrf
                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800" onclick="return confirm('Are you sure you want to cancel your subscription?')">
                                            Cancel Subscription
                                        </button>
                                    </form>
                                @elseif($subscription->status === 'cancelled')
                                    <form method="POST" action="{{ route('vendor.subscription.reactivate') }}" class="mt-2">
                                        @csrf
                                        <button type="submit" class="text-sm text-green-600 hover:text-green-800">
                                            Reactivate
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Available Plans -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Available Plans</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($packages as $package)
                            <div class="border border-gray-200 rounded-lg p-6 {{ $subscription && $subscription->subscription_package_id === $package->id ? 'ring-2 ring-blue-500' : '' }}">
                                <div class="text-center">
                                    <h4 class="text-xl font-semibold text-gray-900">{{ $package->name }}</h4>
                                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $currencySymbol }}{{ $package->price }}</p>
                                    <p class="text-sm text-gray-500">{{ $package->duration }}</p>
                                    <p class="text-sm text-gray-600 mt-2">{{ $package->description }}</p>
                                </div>
                                
                                <div class="mt-6">
                                    <ul class="space-y-2">
                                        <!-- Limits -->
                                        @if($package->max_products > 0)
                                            <li class="flex items-center">
                                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="text-sm text-gray-600">Up to {{ $package->max_products }} products</span>
                                            </li>
                                        @endif
                                        @if($package->max_orders > 0)
                                            <li class="flex items-center">
                                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="text-sm text-gray-600">Up to {{ $package->max_orders }} orders</span>
                                            </li>
                                        @endif
                                        @if($package->max_staff > 0)
                                            <li class="flex items-center">
                                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="text-sm text-gray-600">Up to {{ $package->max_staff }} staff members</span>
                                            </li>
                                        @endif
                                        
                                        <!-- Feature Checkboxes -->
                                        @if($package->telegram_bot)
                                            <li class="flex items-center">
                                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="text-sm text-gray-600">Telegram Bot Integration</span>
                                            </li>
                                        @endif
                                        @if($package->digital_products)
                                            <li class="flex items-center">
                                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="text-sm text-gray-600">Digital Products</span>
                                            </li>
                                        @endif
                                        @if($package->analytics)
                                            <li class="flex items-center">
                                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="text-sm text-gray-600">Analytics Dashboard</span>
                                            </li>
                                        @endif
                                        @if($package->custom_payment_gateway)
                                            <li class="flex items-center">
                                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="text-sm text-gray-600">Custom Payment Gateway</span>
                                            </li>
                                        @endif
                                    </ul>
                                </div>

                                <div class="mt-6">
                                    @if($subscription && $subscription->subscription_package_id === $package->id)
                                        <button disabled class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-md cursor-not-allowed">
                                            Current Plan
                                        </button>
                                    @else
                                        <a href="{{ route('vendor.subscription.upgrade') }}?package={{ $package->id }}" class="block w-full bg-blue-600 text-white text-center py-2 px-4 rounded-md hover:bg-blue-700 transition duration-150">
                                            {{ $subscription ? 'Upgrade' : 'Subscribe' }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 