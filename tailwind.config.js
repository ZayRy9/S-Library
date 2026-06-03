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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Samakan dengan AppColors di Flutter
                primary: '#00695C', // Hijau Tua
                accent: '#FBC02D',  // Kuning Emas
                success: '#27AE60',
                error: '#E74C3C',
            },
        }
    },

    plugins: [forms],
};
