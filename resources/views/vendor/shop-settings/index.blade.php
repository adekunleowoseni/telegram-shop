<x-app-layout>
    @php
        $appLogo = \App\Models\Setting::getValue('app_logo');
    @endphp
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                @if(!empty($appLogo))
                    <img src="{{ $appLogo }}" alt="App Logo" class="h-8 w-8 object-contain rounded-full bg-white shadow" />
                @endif
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                    {{ __('Shop Settings') }}
                </h2>
            </div>
            @if(session('admin_id'))
                <form method="POST" action="{{ route('admin.return-to-admin') }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Return to Admin
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Success Message -->
            @if (session('status') === 'shop-settings-updated')
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ __('Shop settings updated successfully!') }}</span>
                </div>
            @endif

            <!-- Business Profile Link -->
            <div class="p-4 sm:p-8 bg-gray-50 dark:bg-gray-700 shadow sm:rounded-lg">
                <div class="max-w-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Business Profile') }}
                            </h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                {{ __('Manage your business information and account details.') }}
                            </p>
                        </div>
                        <a href="{{ route('vendor.business-profile.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Go to Business Profile') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Order Settings -->
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-2xl">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-6">
                        {{ __('Order Settings') }}
                    </h3>
                    
                    <form method="post" action="{{ route('vendor.shop-settings.update') }}" class="space-y-6">
                        @csrf
                        @method('patch')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Minimum Order Amount -->
                            <div>
                                <x-input-label for="minimum_order_amount" :value="__('Minimum Order Amount')" />
                                <x-text-input id="minimum_order_amount" name="minimum_order_amount" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('minimum_order_amount', $shopSettings['minimum_order_amount'])" />
                                <x-input-error class="mt-2" :messages="$errors->get('minimum_order_amount')" />
                            </div>

                            <!-- Free Shipping Threshold -->
                            <div>
                                <x-input-label for="free_shipping_threshold" :value="__('Free Shipping Threshold')" />
                                <x-text-input id="free_shipping_threshold" name="free_shipping_threshold" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('free_shipping_threshold', $shopSettings['free_shipping_threshold'])" />
                                <x-input-error class="mt-2" :messages="$errors->get('free_shipping_threshold')" />
                            </div>

                            <!-- Tax Rate -->
                            <div>
                                <x-input-label for="tax_rate" :value="__('Tax Rate (%)')" />
                                <x-text-input id="tax_rate" name="tax_rate" type="number" step="0.01" min="0" max="100" class="mt-1 block w-full" :value="old('tax_rate', $shopSettings['tax_rate'])" />
                                <x-input-error class="mt-2" :messages="$errors->get('tax_rate')" />
                            </div>

                            <!-- Currency -->
                            <div>
                                <x-input-label for="currency" :value="__('Currency')" />
                                <select id="currency" name="currency" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="USD" {{ old('currency', $shopSettings['currency']) == 'USD' ? 'selected' : '' }}>USD ($)</option>
                                    <option value="EUR" {{ old('currency', $shopSettings['currency']) == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                    <option value="GBP" {{ old('currency', $shopSettings['currency']) == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                                    <option value="CAD" {{ old('currency', $shopSettings['currency']) == 'CAD' ? 'selected' : '' }}>CAD (C$)</option>
                                    <option value="AUD" {{ old('currency', $shopSettings['currency']) == 'AUD' ? 'selected' : '' }}>AUD (A$)</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('currency')" />
                            </div>
                        </div>

                        <!-- Order Processing Options -->
                        <div class="space-y-4">
                            <h4 class="text-md font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Order Processing') }}
                            </h4>
                            
                            <div class="space-y-3">
                                <label class="flex items-center">
                                    <input type="checkbox" name="auto_accept_orders" value="1" {{ old('auto_accept_orders', $shopSettings['auto_accept_orders']) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('Automatically accept orders') }}</span>
                                </label>

                                <label class="flex items-center">
                                    <input type="checkbox" name="require_order_confirmation" value="1" {{ old('require_order_confirmation', $shopSettings['require_order_confirmation']) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('Require order confirmation') }}</span>
                                </label>

                                <label class="flex items-center">
                                    <input type="checkbox" name="send_order_notifications" value="1" {{ old('send_order_notifications', $shopSettings['send_order_notifications']) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('Send order notifications') }}</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save Order Settings') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 