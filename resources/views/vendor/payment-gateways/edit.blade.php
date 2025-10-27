<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Edit Payment Gateway') }}
            </h2>
            <a href="{{ route('vendor.payment-gateways.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('vendor.payment-gateways.update', $paymentGateway) }}" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Internal Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $paymentGateway->name) }}" required 
                                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <p class="mt-1 text-sm text-gray-500">Internal identifier for this payment gateway</p>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="display_name" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Display Name</label>
                                <input type="text" name="display_name" id="display_name" value="{{ old('display_name', $paymentGateway->display_name) }}" required 
                                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <p class="mt-1 text-sm text-gray-500">Name shown to customers</p>
                                @error('display_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Gateway Type</label>
                            <select name="type" id="type" required 
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Select Type</option>
                                <option value="payment_link" {{ old('type', $paymentGateway->type) == 'payment_link' ? 'selected' : '' }}>Payment Link</option>
                                <option value="custom_gateway" {{ old('type', $paymentGateway->type) == 'custom_gateway' ? 'selected' : '' }}>Custom Gateway</option>
                            </select>
                            <p class="mt-1 text-sm text-gray-500">Choose the type of payment gateway</p>
                            @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div id="payment_link_section" class="{{ $paymentGateway->type === 'payment_link' ? '' : 'hidden' }}">
                            <label for="payment_link" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Payment Link URL</label>
                            <input type="url" name="payment_link" id="payment_link" value="{{ old('payment_link', $paymentGateway->payment_link) }}" 
                                   class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <p class="mt-1 text-sm text-gray-500">URL to your payment page (PayPal, Stripe, etc.)</p>
                            @error('payment_link')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="transaction_fee" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Transaction Fee (%)</label>
                                <input type="number" name="transaction_fee" id="transaction_fee" value="{{ old('transaction_fee', $paymentGateway->transaction_fee) }}" step="0.01" min="0" max="100" 
                                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <p class="mt-1 text-sm text-gray-500">Percentage fee charged on transactions</p>
                                @error('transaction_fee')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="fixed_fee" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Fixed Fee ($)</label>
                                <input type="number" name="fixed_fee" id="fixed_fee" value="{{ old('fixed_fee', $paymentGateway->fixed_fee) }}" step="0.01" min="0" 
                                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <p class="mt-1 text-sm text-gray-500">Fixed fee charged per transaction</p>
                                @error('fixed_fee')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description</label>
                            <textarea name="description" id="description" rows="3" 
                                      class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $paymentGateway->description) }}</textarea>
                            <p class="mt-1 text-sm text-gray-500">Optional description for this payment gateway</p>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center space-x-6">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $paymentGateway->is_active) ? 'checked' : '' }} 
                                       class="rounded border-gray-300 dark:border-gray-700 text-indigo-600 focus:ring-indigo-500">
                                <label for="is_active" class="ml-2 text-sm text-gray-700 dark:text-gray-200">Active</label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="is_test_mode" id="is_test_mode" value="1" {{ old('is_test_mode', $paymentGateway->is_test_mode) ? 'checked' : '' }} 
                                       class="rounded border-gray-300 dark:border-gray-700 text-indigo-600 focus:ring-indigo-500">
                                <label for="is_test_mode" class="ml-2 text-sm text-gray-700 dark:text-gray-200">Test Mode</label>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('vendor.payment-gateways.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Update Payment Gateway
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const typeSelect = document.getElementById('type');
            const paymentLinkSection = document.getElementById('payment_link_section');
            const paymentLinkInput = document.getElementById('payment_link');

            function togglePaymentLinkSection() {
                if (typeSelect.value === 'payment_link') {
                    paymentLinkSection.classList.remove('hidden');
                    paymentLinkInput.required = true;
                } else {
                    paymentLinkSection.classList.add('hidden');
                    paymentLinkInput.required = false;
                }
            }

            typeSelect.addEventListener('change', togglePaymentLinkSection);
            togglePaymentLinkSection(); // Initial state
        });
    </script>
</x-app-layout> 