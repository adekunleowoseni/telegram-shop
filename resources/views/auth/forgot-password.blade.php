<x-guest-layout>
    <div class="auth-page">
        <!-- Left Column - Branding & Information -->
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
                    <h1 class="text-4xl font-bold text-white mb-2 tracking-wide">{{ config('app.name', 'Nexven') }}</h1>
                    <p class="text-blue-200 text-lg font-medium">Secure password recovery</p>
                </div>

                <!-- Information Section -->
                <div class="max-w-md text-center">
                    <div class="mb-8">
                        <svg class="w-16 h-16 mx-auto text-blue-300 mb-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                        
                        <blockquote class="text-xl italic text-white mb-6 leading-relaxed font-light">
                            "Don't worry, it happens to the best of us. We'll help you get back into your account in no time."
                        </blockquote>
                        
                        <div class="text-center">
                            <p class="text-white font-semibold text-lg">Security First</p>
                            <p class="text-blue-300 text-sm">Your account security is our priority</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Password Reset Form -->
        <div class="auth-right-column">
            <div class="auth-form-container">
                <!-- Header -->
                <div class="auth-header">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2 tracking-tight">Forgot Password?</h2>
                    <p class="text-gray-600 font-medium">No problem! Enter your email and we'll send you a reset link.</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <!-- Password Reset Form Card -->
                <div class="auth-form-card">
                    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                        @csrf

                        <!-- Email Address -->
                        <div class="space-y-2">
                            <x-input-label for="email" :value="__('Email Address')" class="text-sm font-semibold text-gray-700" />
                            <x-text-input 
                                id="email" 
                                class="auth-input" 
                                type="email" 
                                name="email" 
                                :value="old('email')" 
                                required 
                                autofocus 
                                autocomplete="username" 
                                placeholder="Enter your email address" />
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit" class="auth-button">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Send Reset Link
                            </button>
                        </div>
                    </form>

                    <!-- Back to Login -->
                    <div class="text-center mt-8">
                        <p class="text-sm text-gray-600 font-medium">
                            Remember your password? 
                            <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-500 transition duration-200">
                                Sign in here
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
