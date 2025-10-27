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
                    {{ __('Business Profile') }}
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

    <div class="py-12" x-data="businessProfileForm()">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Success Message -->
            @if (session('status') === 'business-profile-updated')
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ __('Business profile updated successfully!') }}</span>
                </div>
            @endif

            <!-- Step Navigation -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="px-4 py-6 sm:p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Complete Your Business Profile') }}
                        </h3>
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            <span x-text="`Step ${currentStep} of 4`"></span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-8">
                        <div class="flex items-center justify-between">
                            <template x-for="(step, index) in steps" :key="index">
                                <div class="flex items-center">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-full border-2 transition-colors duration-200"
                                         :class="currentStep > index + 1 ? 'bg-indigo-600 border-indigo-600 text-white' : 
                                                 currentStep === index + 1 ? 'border-indigo-600 text-indigo-600' : 
                                                 'border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400'">
                                        <span x-show="currentStep > index + 1" class="text-sm">✓</span>
                                        <span x-show="currentStep <= index + 1" x-text="index + 1" class="text-sm font-medium"></span>
                                    </div>
                                    <div class="ml-3 hidden sm:block">
                                        <div class="text-sm font-medium transition-colors duration-200"
                                             :class="currentStep >= index + 1 ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-500 dark:text-gray-400'"
                                             x-text="step.title"></div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400" x-text="step.description"></div>
                                    </div>
                                    <div x-show="index < steps.length - 1" class="hidden sm:block mx-4 w-8 h-0.5 bg-gray-300 dark:bg-gray-600"></div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Step Content -->
                    <div class="space-y-6">
                        <!-- Step 1: Account Details -->
                        <div x-show="currentStep === 1" class="space-y-6">
                            <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                                <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Account Details') }}</h4>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ __('Your personal account information') }}</p>
                            </div>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700">
                                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Account Name') }}</span>
                                    <span class="text-sm text-gray-900 dark:text-gray-100">{{ auth()->user()->name ?: 'N/A' }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700">
                                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Account Email') }}</span>
                                    <span class="text-sm text-gray-900 dark:text-gray-100">{{ auth()->user()->email ?: 'N/A' }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700">
                                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Account Phone') }}</span>
                                    <span class="text-sm text-gray-900 dark:text-gray-100">{{ auth()->user()->phone ?: 'N/A' }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700">
                                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Account Address') }}</span>
                                    <span class="text-sm text-gray-900 dark:text-gray-100">{{ auth()->user()->address ?: 'N/A' }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700">
                                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Account Status') }}</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ auth()->user()->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ auth()->user()->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                                
                                <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700">
                                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Subscription Status') }}</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ auth()->user()->hasActiveSubscription() ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ auth()->user()->hasActiveSubscription() ? 'Active' : 'Trial' }}
                                    </span>
                                </div>
                                
                                <div class="flex justify-between items-center py-3">
                                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Member Since') }}</span>
                                    <span class="text-sm text-gray-900 dark:text-gray-100">{{ auth()->user()->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                            
                            <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ __('To update your account information, please visit your profile settings.') }}
                                </p>
                                <a href="{{ route('profile.edit') }}" class="inline-flex items-center mt-2 text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300">
                                    {{ __('Edit Account Profile') }}
                                    <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <!-- Step 2: Business Information -->
                        <div x-show="currentStep === 2" class="space-y-6">
                            <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                                <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Business Information') }}</h4>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ __('Your business details and contact information') }}</p>
                            </div>
                            
                            <form method="post" action="{{ route('vendor.business-profile.update') }}" class="space-y-6">
                                @csrf
                                @method('patch')

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Business Name -->
                                    <div>
                                        <x-input-label for="business_name" :value="__('Business Name')" />
                                        <x-text-input id="business_name" name="business_name" type="text" class="mt-1 block w-full" :value="old('business_name', $businessProfile['business_name'])" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('business_name')" />
                                    </div>

                                    <!-- Business Email -->
                                    <div>
                                        <x-input-label for="business_email" :value="__('Business Email')" />
                                        <x-text-input id="business_email" name="business_email" type="email" class="mt-1 block w-full" :value="old('business_email', $businessProfile['business_email'])" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('business_email')" />
                                    </div>

                                    <!-- Business Phone -->
                                    <div>
                                        <x-input-label for="business_phone" :value="__('Business Phone')" />
                                        <x-text-input id="business_phone" name="business_phone" type="text" class="mt-1 block w-full" :value="old('business_phone', $businessProfile['business_phone'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('business_phone')" />
                                    </div>

                                    <!-- Business Website -->
                                    <div>
                                        <x-input-label for="business_website" :value="__('Business Website')" />
                                        <x-text-input id="business_website" name="business_website" type="url" class="mt-1 block w-full" :value="old('business_website', $businessProfile['business_website'])" placeholder="https://example.com" />
                                        <x-input-error class="mt-2" :messages="$errors->get('business_website')" />
                                    </div>
                                </div>

                                <!-- Business Description -->
                                <div>
                                    <x-input-label for="business_description" :value="__('Business Description')" />
                                    <textarea id="business_description" name="business_description" rows="4" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('business_description', $businessProfile['business_description']) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('business_description')" />
                                </div>

                                <!-- Business Address -->
                                <div>
                                    <x-input-label for="business_address" :value="__('Business Address')" />
                                    <textarea id="business_address" name="business_address" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('business_address', $businessProfile['business_address']) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('business_address')" />
                                </div>

                                <!-- Business Hours -->
                                <div>
                                    <x-input-label for="business_hours" :value="__('Business Hours')" />
                                    <textarea id="business_hours" name="business_hours" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" placeholder="Monday-Friday: 9AM-6PM&#10;Saturday: 10AM-4PM&#10;Sunday: Closed">{{ old('business_hours', $businessProfile['business_hours']) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('business_hours')" />
                                </div>
                            </form>
                        </div>

                        <!-- Step 3: Legal & Contact Information -->
                        <div x-show="currentStep === 3" class="space-y-6">
                            <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                                <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Legal & Contact Information') }}</h4>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ __('Legal details and contact person information') }}</p>
                            </div>
                            
                            <form method="post" action="{{ route('vendor.business-profile.update') }}" class="space-y-6">
                                @csrf
                                @method('patch')

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Company Name -->
                                    <div>
                                        <x-input-label for="company_name" :value="__('Company Name')" />
                                        <x-text-input id="company_name" name="company_name" type="text" class="mt-1 block w-full" :value="old('company_name', $businessProfile['company_name'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('company_name')" />
                                    </div>

                                    <!-- Tax ID -->
                                    <div>
                                        <x-input-label for="tax_id" :value="__('Tax ID')" />
                                        <x-text-input id="tax_id" name="tax_id" type="text" class="mt-1 block w-full" :value="old('tax_id', $businessProfile['tax_id'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('tax_id')" />
                                    </div>

                                    <!-- Business License -->
                                    <div>
                                        <x-input-label for="business_license" :value="__('Business License')" />
                                        <x-text-input id="business_license" name="business_license" type="text" class="mt-1 block w-full" :value="old('business_license', $businessProfile['business_license'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('business_license')" />
                                    </div>

                                    <!-- Contact Person -->
                                    <div>
                                        <x-input-label for="contact_person" :value="__('Contact Person')" />
                                        <x-text-input id="contact_person" name="contact_person" type="text" class="mt-1 block w-full" :value="old('contact_person', $businessProfile['contact_person'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('contact_person')" />
                                    </div>

                                    <!-- Contact Phone -->
                                    <div>
                                        <x-input-label for="contact_phone" :value="__('Contact Phone')" />
                                        <x-text-input id="contact_phone" name="contact_phone" type="text" class="mt-1 block w-full" :value="old('contact_phone', $businessProfile['contact_phone'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('contact_phone')" />
                                    </div>

                                    <!-- Contact Email -->
                                    <div>
                                        <x-input-label for="contact_email" :value="__('Contact Email')" />
                                        <x-text-input id="contact_email" name="contact_email" type="email" class="mt-1 block w-full" :value="old('contact_email', $businessProfile['contact_email'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('contact_email')" />
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Step 4: Bank Account Details -->
                        <div x-show="currentStep === 4" class="space-y-6">
                            <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                                <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Bank Account Details') }}</h4>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ __('Your banking information for payments and transactions') }}</p>
                            </div>
                            
                            <form method="post" action="{{ route('vendor.business-profile.update') }}" class="space-y-6">
                                @csrf
                                @method('patch')

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Bank Name -->
                                    <div>
                                        <x-input-label for="bank_name" :value="__('Bank Name')" />
                                        <x-text-input id="bank_name" name="bank_name" type="text" class="mt-1 block w-full" :value="old('bank_name', $businessProfile['bank_name'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('bank_name')" />
                                    </div>

                                    <!-- Bank Account Name -->
                                    <div>
                                        <x-input-label for="bank_account_name" :value="__('Account Holder Name')" />
                                        <x-text-input id="bank_account_name" name="bank_account_name" type="text" class="mt-1 block w-full" :value="old('bank_account_name', $businessProfile['bank_account_name'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('bank_account_name')" />
                                    </div>

                                    <!-- Bank Account Number -->
                                    <div>
                                        <x-input-label for="bank_account_number" :value="__('Account Number')" />
                                        <x-text-input id="bank_account_number" name="bank_account_number" type="text" class="mt-1 block w-full" :value="old('bank_account_number', $businessProfile['bank_account_number'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('bank_account_number')" />
                                    </div>

                                    <!-- Bank Routing Number -->
                                    <div>
                                        <x-input-label for="bank_routing_number" :value="__('Routing Number')" />
                                        <x-text-input id="bank_routing_number" name="bank_routing_number" type="text" class="mt-1 block w-full" :value="old('bank_routing_number', $businessProfile['bank_routing_number'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('bank_routing_number')" />
                                    </div>

                                    <!-- Bank Swift Code -->
                                    <div>
                                        <x-input-label for="bank_swift_code" :value="__('SWIFT/BIC Code')" />
                                        <x-text-input id="bank_swift_code" name="bank_swift_code" type="text" class="mt-1 block w-full" :value="old('bank_swift_code', $businessProfile['bank_swift_code'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('bank_swift_code')" />
                                    </div>

                                    <!-- Bank IBAN -->
                                    <div>
                                        <x-input-label for="bank_iban" :value="__('IBAN')" />
                                        <x-text-input id="bank_iban" name="bank_iban" type="text" class="mt-1 block w-full" :value="old('bank_iban', $businessProfile['bank_iban'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('bank_iban')" />
                                    </div>

                                    <!-- Bank Branch Code -->
                                    <div>
                                        <x-input-label for="bank_branch_code" :value="__('Branch Code')" />
                                        <x-text-input id="bank_branch_code" name="bank_branch_code" type="text" class="mt-1 block w-full" :value="old('bank_branch_code', $businessProfile['bank_branch_code'])" />
                                        <x-input-error class="mt-2" :messages="$errors->get('bank_branch_code')" />
                                    </div>
                                </div>

                                <!-- Bank Address -->
                                <div>
                                    <x-input-label for="bank_address" :value="__('Bank Address')" />
                                    <textarea id="bank_address" name="bank_address" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('bank_address', $businessProfile['bank_address']) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('bank_address')" />
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" 
                                x-show="currentStep > 1"
                                @click="previousStep()"
                                class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            {{ __('Previous') }}
                        </button>

                        <div class="flex items-center space-x-4">
                            <!-- Save Current Step -->
                            <button type="button" 
                                    x-show="currentStep > 1"
                                    @click="saveCurrentStep()"
                                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Save Step') }}
                            </button>

                            <!-- Next Step -->
                            <button type="button" 
                                    x-show="currentStep < 4"
                                    @click="nextStep()"
                                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Next') }}
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>

                            <!-- Complete -->
                            <button type="button" 
                                    x-show="currentStep === 4"
                                    @click="saveCurrentStep()"
                                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Complete Setup') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Back to Shop Settings -->
            <div class="p-4 sm:p-8 bg-gray-50 dark:bg-gray-700 shadow sm:rounded-lg">
                <div class="max-w-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('Shop Settings') }}
                            </h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                {{ __('Manage your shop-specific settings and order preferences.') }}
                            </p>
                        </div>
                        <a href="{{ route('vendor.shop-settings.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Go to Shop Settings') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function businessProfileForm() {
            return {
                currentStep: 1,
                steps: [
                    {
                        title: 'Account Details',
                        description: 'Personal information'
                    },
                    {
                        title: 'Business Information',
                        description: 'Business details'
                    },
                    {
                        title: 'Legal & Contact',
                        description: 'Legal information'
                    },
                    {
                        title: 'Bank Account',
                        description: 'Banking details'
                    }
                ],
                nextStep() {
                    if (this.currentStep < 4) {
                        this.currentStep++;
                    }
                },
                previousStep() {
                    if (this.currentStep > 1) {
                        this.currentStep--;
                    }
                },
                saveCurrentStep() {
                    // Get the form for the current step
                    const forms = document.querySelectorAll('form');
                    const currentForm = forms[this.currentStep - 1];
                    
                    if (currentForm) {
                        currentForm.submit();
                    }
                }
            }
        }
    </script>
</x-app-layout> 