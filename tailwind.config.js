import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/**/*.js',
    ],

    safelist: [
        'bg-yellow-500',
        'bg-yellow-600',
        'bg-red-600',
        'bg-blue-600',
        'text-white',
    ],

    theme: {
        extend: {},
    },

    plugins: [],
};