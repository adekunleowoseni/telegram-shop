import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/views/auth/login.blade.php',
        './resources/views/layouts/guest.blade.php',
    ],

    safelist: [
        'bg-blue-500',
        'text-white',
        'p-2',
        'flex',
        'items-center',
        'justify-center',
        'min-h-screen',
        'w-full',
        'h-full',
        'bg-gradient-to-br',
        'from-blue-600',
        'to-purple-600',
        'rounded-full',
        'shadow-2xl',
        'transform',
        'hover:scale-110',
        'transition-transform',
        'duration-300',
        'auth-page',
        'auth-left-column',
        'auth-right-column',
        'auth-form-container',
        'auth-header',
        'auth-form-card',
        'auth-input',
        'auth-button',
        'auth-social-button'
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
