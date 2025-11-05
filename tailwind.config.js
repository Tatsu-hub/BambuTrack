import defaultTheme from 'tailwindcss/defaultTheme'
import forms from '@tailwindcss/forms'

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            keyframes: {
                'fade-slide-zoom': {
                    '0%': { opacity: 0, transform: 'translateY(20px) scale(0.95)' },
                    '100%': { opacity: 1, transform: 'translateY(0) scale(1)' },
                },
                spin: {
                    '0%': { transform: 'rotate(0deg)' },
                    '100%': { transform: 'rotate(360deg)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
            },
            animation: {
                'fade-slide-zoom': 'fade-slide-zoom 1s ease-out forwards',
                'spin-slow': 'spin 20s linear infinite',
                'float': 'float 6s ease-in-out infinite',
            },
        },
    },

    plugins: [forms],
}
