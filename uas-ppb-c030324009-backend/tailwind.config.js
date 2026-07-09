import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    safelist: [
        // Gradient backgrounds
        'bg-gradient-to-r', 'bg-gradient-to-tr', 'bg-gradient-to-br', 'bg-gradient-to-b',
        'from-pink-600', 'from-pink-500', 'from-pink-400', 'from-purple-600', 'from-purple-500',
        'via-purple-600', 'via-purple-500', 'via-pink-500',
        'to-purple-600', 'to-purple-700', 'to-pink-500', 'to-pink-600', 'to-pink-700',
        'hover:from-pink-700', 'hover:to-purple-700', 'hover:from-pink-600', 'hover:to-purple-600',
        // Text gradient
        'bg-clip-text', 'text-transparent',
        // Pink colors
        'bg-pink-50', 'bg-pink-100', 'bg-pink-200', 'bg-pink-300', 'bg-pink-400', 'bg-pink-500', 'bg-pink-600', 'bg-pink-700',
        'text-pink-50', 'text-pink-100', 'text-pink-200', 'text-pink-300', 'text-pink-400', 'text-pink-500', 'text-pink-600', 'text-pink-700', 'text-pink-800',
        'border-pink-50', 'border-pink-100', 'border-pink-200', 'border-pink-300', 'border-pink-500', 'border-pink-600',
        'hover:bg-pink-600', 'hover:bg-pink-700', 'hover:text-pink-600', 'hover:text-pink-700', 'hover:border-pink-100',
        'shadow-pink-100', 'shadow-pink-200', 'hover:shadow-pink-200',
        'ring-pink-200', 'focus:border-pink-500', 'focus:ring-pink-200/50',
        // Purple colors
        'bg-purple-50', 'bg-purple-100', 'bg-purple-600', 'bg-purple-700',
        'text-purple-600', 'text-purple-700',
        'border-purple-100', 'hover:border-purple-100',
        // Animations
        'animate-blob', 'animation-delay-2000', 'animation-delay-4000', 'animate-pulse',
        // Translate
        'hover:-translate-y-0.5', 'hover:-translate-y-1',
        // Backdrop
        'backdrop-blur-md', 'bg-white/70', 'bg-white/80',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },
            animation: {
                blob: 'blob 7s infinite',
            },
            keyframes: {
                blob: {
                    '0%': { transform: 'translate(0px, 0px) scale(1)' },
                    '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                    '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                    '100%': { transform: 'translate(0px, 0px) scale(1)' },
                },
            },
        },
    },

    plugins: [forms],
};
