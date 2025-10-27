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
                    <p class="text-blue-200 text-lg font-medium">Create your new password</p>
                </div>

                <!-- Information Section -->
                <div class="max-w-md text-center">
                    <div class="mb-8">
                        <svg class="w-16 h-16 mx-auto text-blue-300 mb-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        
                        <blockquote class="text-xl italic text-white mb-6 leading-relaxed font-light">
                            "Choose a strong password to keep your account secure. Make it unique and memorable."
                        </blockquote>
                        
                        <div class="text-center">
                            <p class="text-white font-semibold text-lg">Security Tips</p>
                            <p class="text-blue-300 text-sm">Use a combination of letters, numbers, and symbols</p>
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
                    <h2 class="text-3xl font-bold text-gray-900 mb-2 tracking-tight">Reset Password</h2>
                    <p class="text-gray-600 font-medium">Create a new password for your account</p>
                </div>

                <!-- Password Reset Form Card -->
                <div class="auth-form-card">
                    <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
                        <div class="space-y-2">
                            <x-input-label for="email" :value="__('Email Address')" class="text-sm font-semibold text-gray-700" />
                            <x-text-input 
                                id="email" 
                                class="auth-input" 
                                type="email" 
                                name="email" 
                                :value="old('email', $request->email)" 
                                required 
                                autofocus 
                                autocomplete="username" 
                                placeholder="Enter your email address" />
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
                        <div class="space-y-2">
                            <x-input-label for="password" :value="__('New Password')" class="text-sm font-semibold text-gray-700" />
                            <div class="relative">
                                <x-text-input 
                                    id="password" 
                                    class="auth-input pr-12"
                                    type="password" 
                                    name="password" 
                                    required 
                                    autocomplete="new-password" 
                                    placeholder="Enter your new password" />
                                <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center" onclick="togglePassword()">
                                    <svg id="eye-icon" class="h-5 w-5 text-gray-400 hover:text-gray-600 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirm Password -->
                        <div class="space-y-2">
                            <x-input-label for="password_confirmation" :value="__('Confirm New Password')" class="text-sm font-semibold text-gray-700" />
                            <div class="relative">
                                <x-text-input 
                                    id="password_confirmation" 
                                    class="auth-input pr-12"
                                type="password"
                                    name="password_confirmation" 
                                    required 
                                    autocomplete="new-password" 
                                    placeholder="Confirm your new password" />
                                <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center" onclick="togglePasswordConfirmation()">
                                    <svg id="eye-icon-confirm" class="h-5 w-5 text-gray-400 hover:text-gray-600 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit" class="auth-button">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Reset Password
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

        function togglePasswordConfirmation() {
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
