<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Load CSS based on environment -->
        @if(app()->environment('local'))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <!-- Production: Load built CSS directly -->
            <link rel="stylesheet" href="{{ asset('build/assets/app-DI35A_VK.css') }}">
            <script src="{{ asset('build/assets/app-C__Y6zdJ.js') }}" defer></script>
            
            <!-- Fallback: Load CSS from CDN if built assets fail -->
            <script>
                // Check if CSS loaded, if not load from CDN
                setTimeout(function() {
                    if (!document.querySelector('link[href*="app-DI35A_VK.css"]') || 
                        !document.querySelector('link[href*="app-DI35A_VK.css"]').sheet) {
                        console.log('Built CSS not loaded, loading fallback...');
                        var link = document.createElement('link');
                        link.rel = 'stylesheet';
                        link.href = 'https://cdn.jsdelivr.net/npm/tailwindcss@3.3.0/dist/tailwind.min.css';
                        document.head.appendChild(link);
                    }
                }, 1000);
            </script>
        @endif
        
        <!-- Scripts -->
        <!-- Bootstrap CSS - Load after Tailwind to avoid conflicts -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <!-- Tailwind CSS Override for Production -->
        <style>
            /* Custom Auth Classes - Include all custom classes */
            .auth-page {
                min-height: 100vh;
                display: flex;
            }
            
            .auth-left-column {
                display: none;
            }
            
            @media (min-width: 1024px) {
                .auth-left-column {
                    display: flex;
                    width: 50%;
                    background: linear-gradient(to bottom right, #1e3a8a, #1e40af, #3730a3);
                    position: relative;
                    overflow: hidden;
                }
            }
            
            .auth-right-column {
                flex: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(to bottom right, #f9fafb, #fff);
                padding: 3rem 1.5rem;
            }
            
            .auth-form-container {
                width: 100%;
                max-width: 48rem;
            }
            
            .auth-header {
                text-align: center;
                margin-bottom: 2rem;
            }
            
            .auth-form-card {
                background: #fff;
                border-radius: 1rem;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                border: 1px solid #f3f4f6;
                padding: 2rem;
                transition: all 0.3s ease;
            }
            
            .auth-form-card:hover {
                box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
            }
            
            .auth-input {
                width: 100%;
                padding: 1rem;
                border: 2px solid #e5e7eb;
                border-radius: 0.75rem;
                transition: all 0.3s ease;
                color: #111827;
            }
            
            .auth-input:focus {
                outline: none;
                border-color: #3b82f6;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            }
            
            .auth-input::placeholder {
                color: #9ca3af;
            }
            
            .auth-button {
                width: 100%;
                display: flex;
                justify-content: center;
                padding: 1rem 1.5rem;
                border: none;
                border-radius: 0.75rem;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
                font-size: 0.875rem;
                font-weight: 700;
                color: #fff;
                background: linear-gradient(to right, #2563eb, #7c3aed);
                transition: all 0.3s ease;
                transform: scale(1);
            }
            
            .auth-button:hover {
                background: linear-gradient(to right, #1d4ed8, #6d28d9);
                transform: scale(1.05);
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            }
            
            .auth-button:active {
                transform: scale(0.98);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            }
            
            .auth-social-button {
                width: 3rem;
                height: 3rem;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
                transform: scale(1);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            }
            
            .auth-social-button:hover {
                transform: scale(1.1);
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            }
            
            .auth-social-button:active {
                transform: scale(0.95);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            }
            
            .auth-social-button:focus {
                outline: none;
                ring: 2px;
                ring-color: rgba(59, 130, 246, 0.5);
                ring-offset: 2px;
            }
            
            .auth-trial-banner {
                padding: 1.5rem;
                background: linear-gradient(to right, #eef2ff, #faf5ff);
                border: 2px solid #c7d2fe;
                border-radius: 1rem;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
                transform: scale(1);
            }
            
            .auth-trial-banner:hover {
                transform: scale(1.05);
            }
            
            /* Force Tailwind classes to work - Comprehensive override */
            /* Additional Tailwind classes for login page */
            .bg-blue-500 { background-color: #3b82f6 !important; }
            .bg-blue-600 { background-color: #2563eb !important; }
            .bg-blue-700 { background-color: #1d4ed8 !important; }
            .bg-purple-600 { background-color: #9333ea !important; }
            .bg-indigo-400 { background-color: #818cf8 !important; }
            .bg-purple-400 { background-color: #c084fc !important; }
            .text-white { color: #ffffff !important; }
            .text-blue-200 { color: #bfdbfe !important; }
            .text-blue-300 { color: #93c5fd !important; }
            .text-gray-600 { color: #4b5563 !important; }
            .text-gray-700 { color: #374151 !important; }
            .text-gray-900 { color: #111827 !important; }
            .p-2 { padding: 0.5rem !important; }
            .px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
            .py-2 { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
            .mb-2 { margin-bottom: 0.5rem !important; }
            .mb-4 { margin-bottom: 1rem !important; }
            .mb-6 { margin-bottom: 1.5rem !important; }
            .mb-8 { margin-bottom: 2rem !important; }
            .mb-12 { margin-bottom: 3rem !important; }
            .mt-1 { margin-top: 0.25rem !important; }
            .mt-6 { margin-top: 1.5rem !important; }
            .mt-8 { margin-top: 2rem !important; }
            .flex { display: flex !important; }
            .items-center { align-items: center !important; }
            .justify-center { justify-content: center !important; }
            .justify-between { justify-content: space-between !important; }
            .min-h-screen { min-height: 100vh !important; }
            .w-full { width: 100% !important; }
            .w-3 { width: 0.75rem !important; }
            .w-4 { width: 1rem !important; }
            .w-5 { width: 1.25rem !important; }
            .w-6 { width: 1.5rem !important; }
            .w-16 { width: 4rem !important; }
            .w-24 { width: 6rem !important; }
            .w-32 { width: 8rem !important; }
            .h-3 { height: 0.75rem !important; }
            .h-4 { height: 1rem !important; }
            .h-5 { height: 1.25rem !important; }
            .h-6 { height: 1.5rem !important; }
            .h-16 { height: 4rem !important; }
            .h-24 { height: 6rem !important; }
            .h-32 { height: 8rem !important; }
            .h-full { height: 100% !important; }
            .h-screen { height: 100vh !important; }
            .max-w-md { max-width: 28rem !important; }
            .bg-gradient-to-br { background-image: linear-gradient(to bottom right, var(--tw-gradient-stops)) !important; }
            .from-blue-600 { --tw-gradient-from: #2563eb; --tw-gradient-to: rgb(37 99 235 / 0); --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to); }
            .to-purple-600 { --tw-gradient-to: #9333ea; }
            .rounded-full { border-radius: 9999px !important; }
            .rounded-lg { border-radius: 0.5rem !important; }
            .shadow-2xl { box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25) !important; }
            .transform { transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skew(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y)) !important; }
            .hover\:scale-110:hover { --tw-scale-x: 1.1; --tw-scale-y: 1.1; transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skew(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y)) !important; }
            .hover\:text-white:hover { color: #ffffff !important; }
            .hover\:bg-blue-700:hover { background-color: #1d4ed8 !important; }
            .transition-transform { transition-property: transform !important; }
            .transition-colors { transition-property: color, background-color, border-color, text-decoration-color, fill, stroke !important; }
            .transition-all { transition-property: all !important; }
            .duration-200 { transition-duration: 0.2s !important; }
            .duration-300 { transition-duration: 0.3s !important; }
            .space-x-2 > * + * { margin-left: 0.5rem !important; }
            .space-x-4 > * + * { margin-left: 1rem !important; }
            .space-y-2 > * + * { margin-top: 0.5rem !important; }
            .space-y-6 > * + * { margin-top: 1.5rem !important; }
            .text-center { text-align: center !important; }
            .text-sm { font-size: 0.875rem !important; line-height: 1.25rem !important; }
            .text-lg { font-size: 1.125rem !important; line-height: 1.75rem !important; }
            .text-xl { font-size: 1.25rem !important; line-height: 1.75rem !important; }
            .text-3xl { font-size: 1.875rem !important; line-height: 2.25rem !important; }
            .text-4xl { font-size: 2.25rem !important; line-height: 2.5rem !important; }
            .font-bold { font-weight: 700 !important; }
            .font-medium { font-weight: 500 !important; }
            .font-semibold { font-weight: 600 !important; }
            .font-light { font-weight: 300 !important; }
            .italic { font-style: italic !important; }
            .leading-relaxed { line-height: 1.625 !important; }
            .tracking-wide { letter-spacing: 0.025em !important; }
            .tracking-tight { letter-spacing: -0.025em !important; }
            .opacity-10 { opacity: 0.1 !important; }
            .opacity-20 { opacity: 0.2 !important; }
            .absolute { position: absolute !important; }
            .relative { position: relative !important; }
            .inset-0 { top: 0 !important; right: 0 !important; bottom: 0 !important; left: 0 !important; }
            .top-20 { top: 5rem !important; }
            .top-40 { top: 10rem !important; }
            .left-20 { left: 5rem !important; }
            .left-40 { left: 10rem !important; }
            .right-20 { right: 5rem !important; }
            .-bottom-8 { bottom: -2rem !important; }
            .z-10 { z-index: 10 !important; }
            .mix-blend-multiply { mix-blend-mode: multiply !important; }
            .filter { filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow) !important; }
            .blur-xl { --tw-blur: blur(24px); filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow) !important; }
            .animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite !important; }
            .animate-blob { animation: blob 7s infinite !important; }
            .animation-delay-2000 { animation-delay: 2s !important; }
            .animation-delay-4000 { animation-delay: 4s !important; }
            .cursor-pointer { cursor: pointer !important; }
            .border-t-2 { border-top-width: 2px !important; }
            .border-gray-200 { border-color: #e5e7eb !important; }
            .bg-white { background-color: #ffffff !important; }
            .bg-gray-100 { background-color: #f3f4f6 !important; }
            .border-2 { border-width: 2px !important; }
            .border-gray-300 { border-color: #d1d5db !important; }
            .rounded { border-radius: 0.25rem !important; }
            .focus\:ring-blue-500:focus { --tw-ring-color: #3b82f6 !important; }
            .focus\:ring-2:focus { --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color); --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color); box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000) !important; }
            .pr-4 { padding-right: 1rem !important; }
            .pr-12 { padding-right: 3rem !important; }
            .inset-y-0 { top: 0 !important; bottom: 0 !important; }
            .right-0 { right: 0 !important; }
            .text-gray-400 { color: #9ca3af !important; }
            .hover\:text-gray-600:hover { color: #4b5563 !important; }
            .ml-3 { margin-left: 0.75rem !important; }
            .text-blue-600 { color: #2563eb !important; }
            .hover\:text-blue-500:hover { color: #3b82f6 !important; }
            .mr-2 { margin-right: 0.5rem !important; }
            .bg-red-600 { background-color: #dc2626 !important; }
            .hover\:bg-red-700:hover { background-color: #b91c1c !important; }
            .bg-gray-800 { background-color: #1f2937 !important; }
            .hover\:bg-gray-900:hover { background-color: #111827 !important; }
            .bg-blue-400 { background-color: #60a5fa !important; }
            .hover\:bg-blue-500:hover { background-color: #3b82f6 !important; }
            
            /* Additional classes for registration page */
            .bg-indigo-100 { background-color: #e0e7ff !important; }
            .bg-indigo-600 { background-color: #4f46e5 !important; }
            .text-indigo-600 { color: #4f46e5 !important; }
            .text-indigo-700 { color: #4338ca !important; }
            .text-indigo-900 { color: #312e81 !important; }
            .bg-red-600 { background-color: #dc2626 !important; }
            .hover\:bg-red-700:hover { background-color: #b91c1c !important; }
            .bg-gray-800 { background-color: #1f2937 !important; }
            .hover\:bg-gray-900:hover { background-color: #111827 !important; }
            .bg-blue-400 { background-color: #60a5fa !important; }
            .hover\:bg-blue-500:hover { background-color: #3b82f6 !important; }
            .grid { display: grid !important; }
            .grid-cols-1 { grid-template-columns: repeat(1, minmax(0, 1fr)) !important; }
            .md\:grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
            .gap-6 { gap: 1.5rem !important; }
            .space-y-10 > * + * { margin-top: 2.5rem !important; }
            .space-y-6 > * + * { margin-top: 1.5rem !important; }
            .space-y-2 > * + * { margin-top: 0.5rem !important; }
            .max-w-4xl { max-width: 56rem !important; }
            .w-40 { width: 10rem !important; }
            .h-24 { height: 6rem !important; }
            .h-5 { height: 1.25rem !important; }
            .flex-shrink-0 { flex-shrink: 0 !important; }
            .w-12 { width: 3rem !important; }
            .h-12 { height: 3rem !important; }
            .rounded-full { border-radius: 9999px !important; }
            .flex { display: flex !important; }
            .items-center { align-items: center !important; }
            .justify-center { justify-content: center !important; }
            .w-6 { width: 1.5rem !important; }
            .h-6 { height: 1.5rem !important; }
            .ml-4 { margin-left: 1rem !important; }
            .text-lg { font-size: 1.125rem !important; line-height: 1.75rem !important; }
            .text-sm { font-size: 0.875rem !important; line-height: 1.25rem !important; }
            .mt-1 { margin-top: 0.25rem !important; }
            .flex { display: flex !important; }
            .items-start { align-items: flex-start !important; }
            .h-5 { height: 1.25rem !important; }
            .w-4 { width: 1rem !important; }
            .h-4 { height: 1rem !important; }
            .text-blue-600 { color: #2563eb !important; }
            .hover\:text-blue-500:hover { color: #3b82f6 !important; }
            .underline { text-decoration-line: underline !important; }
            .font-semibold { font-weight: 600 !important; }
            .ml-3 { margin-left: 0.75rem !important; }
            .text-center { text-align: center !important; }
            .font-bold { font-weight: 700 !important; }
            .transition { transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter !important; }
            .duration-200 { transition-duration: 0.2s !important; }
            .pt-4 { padding-top: 1rem !important; }
            .mt-8 { margin-top: 2rem !important; }
            .relative { position: relative !important; }
            .absolute { position: absolute !important; }
            .inset-0 { top: 0 !important; right: 0 !important; bottom: 0 !important; left: 0 !important; }
            .border-t-2 { border-top-width: 2px !important; }
            .border-gray-200 { border-color: #e5e7eb !important; }
            .px-4 { padding-left: 1rem !important; padding-right: 1rem !important; }
            .bg-white { background-color: #ffffff !important; }
            .text-gray-500 { color: #6b7280 !important; }
            .font-medium { font-weight: 500 !important; }
            .mt-6 { margin-top: 1.5rem !important; }
            .justify-center { justify-content: center !important; }
            .space-x-4 > * + * { margin-left: 1rem !important; }
            
            /* Additional classes for login page */
            .bg-grid-pattern {
                background-image: 
                    linear-gradient(rgba(99, 102, 241, 0.1) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(99, 102, 241, 0.1) 1px, transparent 1px);
                background-size: 20px 20px;
            }
            
            @keyframes blob {
                0% {
                    transform: translate(0px, 0px) scale(1);
                }
                33% {
                    transform: translate(30px, -50px) scale(1.1);
                }
                66% {
                    transform: translate(-20px, 20px) scale(0.9);
                }
                100% {
                    transform: translate(0px, 0px) scale(1);
                }
            }
            
            .animate-blob {
                animation: blob 7s infinite;
            }
            
            .animation-delay-2000 {
                animation-delay: 2s;
            }
            
            .animation-delay-4000 {
                animation-delay: 4s;
            }
            
            /* Enhanced button styles */
            .testimonial-nav-button {
                padding: 0.75rem;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
                color: #93c5fd;
                transition: all 0.3s ease;
                backdrop-filter: blur(10px);
            }
            
            .testimonial-nav-button:hover {
                background: rgba(255, 255, 255, 0.2);
                color: #ffffff;
                transform: scale(1.1);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            }
            
            .testimonial-nav-button:active {
                transform: scale(0.95);
            }
            
            .testimonial-dot {
                width: 0.75rem;
                height: 0.75rem;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.3);
                transition: all 0.3s ease;
                cursor: pointer;
            }
            
            .testimonial-dot.active {
                background: #ffffff;
                transform: scale(1.2);
            }
            
            .testimonial-dot:hover {
                background: rgba(255, 255, 255, 0.6);
                transform: scale(1.1);
            }
            
            /* Forgot Password Link Styling */
            .forgot-password-link {
                display: inline-flex;
                align-items: center;
                padding: 0.5rem 1rem;
                background: linear-gradient(135deg, #f8fafc, #e2e8f0);
                border: 1px solid #cbd5e1;
                border-radius: 0.5rem;
                color: #475569;
                font-size: 0.875rem;
                font-weight: 500;
                text-decoration: none;
                transition: all 0.3s ease;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
                position: relative;
                overflow: hidden;
            }
            
            .forgot-password-link::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.1), transparent);
                transition: left 0.5s ease;
            }
            
            .forgot-password-link:hover {
                background: linear-gradient(135deg, #dbeafe, #bfdbfe);
                border-color: #3b82f6;
                color: #1e40af;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
            }
            
            .forgot-password-link:hover::before {
                left: 100%;
            }
            
            .forgot-password-link:active {
                transform: translateY(0);
                box-shadow: 0 2px 4px rgba(59, 130, 246, 0.1);
            }
            
            .forgot-password-link svg {
                transition: transform 0.3s ease;
            }
            
            .forgot-password-link:hover svg {
                transform: rotate(5deg) scale(1.1);
            }
        </style>
        
        <!-- Custom CSS for Tailwind-like styling -->
        <style>
            .bg-gradient-to-r { background: linear-gradient(to right, var(--tw-gradient-stops)); }
            .from-blue-500 { --tw-gradient-from: #3b82f6; --tw-gradient-to: rgb(59 130 246 / 0); --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to); }
            .to-purple-600 { --tw-gradient-to: #9333ea; }
            .text-white { color: #ffffff; }
            .font-bold { font-weight: 700; }
            .rounded-lg { border-radius: 0.5rem; }
            .px-4 { padding-left: 1rem; padding-right: 1rem; }
            .py-2 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
            .mb-4 { margin-bottom: 1rem; }
            .mb-6 { margin-bottom: 1.5rem; }
            .text-sm { font-size: 0.875rem; line-height: 1.25rem; }
            .text-gray-600 { color: #4b5563; }
            .text-blue-600 { color: #2563eb; }
            .hover\:text-blue-800:hover { color: #1e40af; }
            .bg-white { background-color: #ffffff; }
            .border { border-width: 1px; }
            .border-gray-300 { border-color: #d1d5db; }
            .rounded-md { border-radius: 0.375rem; }
            .w-full { width: 100%; }
            .block { display: block; }
            .flex { display: flex; }
            .items-center { align-items: center; }
            .justify-between { justify-content: space-between; }
            .space-x-2 > * + * { margin-left: 0.5rem; }
            .mt-4 { margin-top: 1rem; }
            .text-center { text-align: center; }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Check if the content contains auth-page class to determine layout -->
        @if(str_contains($slot, 'auth-page'))
            <!-- Full-width layout for authentication pages -->
            {{ $slot }}
        @else
            <!-- Traditional centered card layout -->
            <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-indigo-50 via-white to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 relative overflow-hidden">
                <!-- Background Pattern -->
                <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>
                
                <!-- Floating Elements -->
                <div class="absolute top-20 left-20 w-32 h-32 bg-indigo-200 dark:bg-indigo-800 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
                <div class="absolute top-40 right-20 w-32 h-32 bg-purple-200 dark:bg-purple-800 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
                <div class="absolute -bottom-8 left-40 w-32 h-32 bg-pink-200 dark:bg-pink-800 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>

                <div class="relative z-10 w-full max-w-md mx-auto px-6">
                    <!-- Logo Section -->
                    <div class="text-center mb-8">
                        <a href="/" class="inline-block">
                            <x-application-logo class="w-20 h-20 fill-current text-indigo-600 dark:text-indigo-400 transition-transform duration-300 hover:scale-110" />
                        </a>
                    </div>

                    <!-- Main Content Card -->
                    <div class="w-full bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm shadow-2xl rounded-2xl border border-white/20 dark:border-gray-700/50 overflow-hidden">
                        <div class="p-8">
                            {{ $slot }}
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="text-center mt-8 text-sm text-gray-500 dark:text-gray-400">
                        <p>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.</p>
                    </div>
                </div>
            </div>
        @endif

        <style>
            .bg-grid-pattern {
                background-image: 
                    linear-gradient(rgba(99, 102, 241, 0.1) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(99, 102, 241, 0.1) 1px, transparent 1px);
                background-size: 20px 20px;
            }
            
            @keyframes blob {
                0% {
                    transform: translate(0px, 0px) scale(1);
                }
                33% {
                    transform: translate(30px, -50px) scale(1.1);
                }
                66% {
                    transform: translate(-20px, 20px) scale(0.9);
                }
                100% {
                    transform: translate(0px, 0px) scale(1);
                }
            }
            
            .animate-blob {
                animation: blob 7s infinite;
            }
            
            .animation-delay-2000 {
                animation-delay: 2s;
            }
            
            .animation-delay-4000 {
                animation-delay: 4s;
            }
        </style>
    </body>
</html>
