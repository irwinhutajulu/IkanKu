import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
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
            colors: {
                primary: {
                    DEFAULT: '#2563eb', // biru utama
                    dark: '#1e40af',   // biru gelap untuk dark mode
                },
                secondary: {
                    DEFAULT: '#f59e42', // oranye terang
                    dark: '#b45309',   // oranye gelap untuk dark mode
                },
            },
        },
    },

    plugins: [forms],
};
