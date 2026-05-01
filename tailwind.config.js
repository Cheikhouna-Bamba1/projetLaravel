import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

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
                sans: ['Outfit', ...defaultTheme.fontFamily.sans],
                playfair: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
                outfit: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                charcoal: '#1A1A1A',
                premium: '#F9F7F2',
            },
        },
    },

    plugins: [forms],
};
