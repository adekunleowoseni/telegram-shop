@php $registrationEnabled = \App\Models\Setting::getValue('enable_registration', 1); @endphp

    @if(!$registrationEnabled)
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-50 to-white">
        <div class="p-8 bg-red-50 border-2 border-red-200 rounded-2xl text-center max-w-md shadow-2xl">
            <div class="flex items-center justify-center mb-4">
                <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-red-800 mb-3">Registration Disabled</h3>
            <p class="text-red-600 font-medium">Registration is currently disabled. Please contact support for assistance.</p>
        </div>
        </div>
    @else
<x-guest-layout>
    <div class="auth-page">
        <!-- Left Column - Branding & Testimonials -->
        <div class="auth-left-column">
            <!-- Background Pattern -->
            <div class="absolute inset-0 bg-grid-pattern opacity-10"></div>
            
            <!-- Floating Elements -->
            <div class="absolute top-20 left-20 w-32 h-32 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
            <div class="absolute top-40 right-20 w-32 h-32 bg-indigo-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-40 w-32 h-32 bg-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>

            <div class="relative z-10 flex flex-col justify-center items-center w-full px-12">
                <!-- Logo Section -->
                <div class="text-center mb-8">
                    <div class="mb-6">
                        <div class="w-24 h-24 mx-auto bg-gradient-to-br from-blue-600 to-purple-600 rounded-full flex items-center justify-center shadow-2xl transform hover:scale-110 transition-transform duration-300">
                            <img src="{{ asset(\App\Models\Setting::getValue('app_logo', 'images/nexven.png')) }}" alt="{{ config('app.name', 'Nexven') }}" class="w-16 h-16">
                        </div>
                    </div>
                    <h1 class="text-4xl font-bold text-white mb-2 tracking-wide">NEXVEN</h1>
                    <p class="text-blue-200 text-lg font-medium">Join thousands of vendors and start selling today</p>
                </div>

                <!-- Testimonial Section -->
                <div class="max-w-md text-center">
                    <div class="mb-8">
                        <svg class="w-16 h-16 mx-auto text-blue-300 mb-6 animate-pulse" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                        </svg>
                        
                        <blockquote class="text-xl italic text-white mb-6 leading-relaxed font-light">
                            "Setting up my store was incredibly easy. The Telegram bot integration helped me reach customers instantly and my sales doubled within the first month!"
                        </blockquote>
                        
                        <div class="text-center">
                            <p class="text-white font-semibold text-lg">Michael Chen</p>
                            <p class="text-blue-300 text-sm">Vendor</p>
                        </div>
                    </div>

                    <!-- Testimonial Navigation -->
                    <div class="flex items-center justify-center space-x-4 mb-8">
                        <button class="testimonial-nav-button">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        
                        <div class="flex space-x-2">
                            <div class="testimonial-dot active"></div>
                            <div class="testimonial-dot"></div>
                            <div class="testimonial-dot"></div>
                            <div class="testimonial-dot"></div>
                            <div class="testimonial-dot"></div>
                        </div>

                        <button class="testimonial-nav-button">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Registration Form -->
        <div class="auth-right-column">
            <div class="auth-form-container">
                <!-- Header -->
                <div class="auth-header">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2 tracking-tight">Create Account</h2>
                    <p class="text-gray-600 font-medium">Join our platform and start your e-commerce journey</p>
                </div>

                <!-- Trial Banner -->
                <div class="auth-trial-banner mb-8">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-bold text-indigo-900">🎉 Free 7-Day Trial</h3>
                            <p class="text-sm text-indigo-700 mt-1 font-medium">
                                Start your journey today! No credit card required. Full access to all premium features.
                            </p>
                        </div>
                    </div>
        </div>

                <!-- Registration Form Card -->
                <div class="auth-form-card w-full max-w-4xl">
                    <form method="POST" action="{{ route('register') }}" class="space-y-10 w-full">
                        @csrf

                        <!-- Form Fields Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Left Column -->
                            <div class="space-y-6">
                                <!-- Name Field -->
                                <div class="space-y-2">
                                    <x-input-label for="name" :value="__('Full Name')" class="text-sm font-semibold text-gray-700" />
                                    <x-text-input 
                                        id="name" 
                                        class="auth-input" 
                                        type="text" 
                                        name="name" 
                                        :value="old('name')" 
                                        required 
                                        autofocus 
                                        autocomplete="name" 
                                        placeholder="Enter your full name" />
                                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

                                <!-- Company Name Field -->
                                <div class="space-y-2">
                                    <x-input-label for="company_name" :value="__('Company Name')" class="text-sm font-semibold text-gray-700" />
                                    <x-text-input 
                                        id="company_name" 
                                        class="auth-input" 
                                        type="text" 
                                        name="company_name" 
                                        :value="old('company_name')" 
                                        required 
                                        autocomplete="organization" 
                                        placeholder="Enter your company name" />
                                    <x-input-error :messages="$errors->get('company_name')" class="mt-1" />
                                </div>

                                <!-- Password Field -->
                                <div class="space-y-2">
                                    <x-input-label for="password" :value="__('Password')" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <x-text-input 
                                            id="password" 
                                            class="auth-input pr-12"
                            type="password"
                            name="password"
                                            required 
                                            autocomplete="new-password" 
                                            placeholder="Create a strong password" />
                                        <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center" onclick="togglePassword()">
                                            <svg id="eye-icon" class="h-5 w-5 text-gray-400 hover:text-gray-600 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-6">
                                <!-- Email Field -->
                                <div class="space-y-2">
                                    <x-input-label for="email" :value="__('Email Address')" class="text-sm font-semibold text-gray-700" />
                                    <x-text-input 
                                        id="email" 
                                        class="auth-input" 
                                        type="email" 
                                        name="email" 
                                        :value="old('email')" 
                                        required 
                                        autocomplete="username" 
                                        placeholder="Enter your email address" />
                                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

                                <!-- Phone Field -->
                                <div class="space-y-2">
                                    <x-input-label for="phone" :value="__('Phone Number')" class="text-sm font-semibold text-gray-700" />
                                    <x-text-input 
                                        id="phone" 
                                        class="auth-input" 
                                        type="tel" 
                                        name="phone" 
                                        :value="old('phone')" 
                                        required 
                                        autocomplete="tel" 
                                        placeholder="Enter your phone number" />
                                    <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                                </div>

                                <!-- Confirm Password Field -->
                                <div class="space-y-2">
                                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <x-text-input 
                                            id="password_confirmation" 
                                            class="auth-input pr-12"
                            type="password"
                                            name="password_confirmation" 
                                            required 
                                            autocomplete="new-password" 
                                            placeholder="Confirm your password" />
                                        <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center" onclick="toggleConfirmPassword()">
                                            <svg id="eye-icon-confirm" class="h-5 w-5 text-gray-400 hover:text-gray-600 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Privacy -->
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="terms" name="terms" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-2 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 transition-all duration-200" required>
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="terms" class="font-medium text-gray-700">
                                    I agree to the 
                                    <a href="#" class="text-blue-600 hover:text-blue-500 underline font-semibold">Terms of Service</a> 
                                    and 
                                    <a href="#" class="text-blue-600 hover:text-blue-500 underline font-semibold">Privacy Policy</a>
                                </label>
                            </div>
                        </div>
                        <!-- Login Link -->
                        <div class="text-center mt-8">
                            <p class="text-sm text-gray-600 font-medium">
                                Already have an account? 
                                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-500 transition duration-200">
                                    Sign in here
                                </a>
                            </p>
                        </div>
                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit" class="auth-button">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Start Free Trial
                            </button>
                        </div>
                    </form>

                    <!-- Social Registration Divider -->
                    <div class="mt-8">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t-2 border-gray-200"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-4 bg-white text-gray-500 font-medium">Or sign up with</span>
                            </div>
                        </div>

                        <!-- Social Registration Buttons -->
                        <div class="mt-6 flex justify-center space-x-4">
                            <button type="button" class="auth-social-button bg-blue-600 hover:bg-blue-700">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </button>
                            
                            <button type="button" class="auth-social-button bg-red-600 hover:bg-red-700">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                </svg>
                            </button>
                            
                            <button type="button" class="auth-social-button bg-gray-800 hover:bg-gray-900">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                </svg>
                            </button>
                            
                            <button type="button" class="auth-social-button bg-blue-400 hover:bg-blue-500">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
        </div>   
      </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                `;
            }
        }

        function toggleConfirmPassword() {
            const passwordInput = document.getElementById('password_confirmation');
            const eyeIcon = document.getElementById('eye-icon-confirm');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                `;
            }
        }
    </script>
</x-guest-layout>
@endif
