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
                'sama-teal': {
                    DEFAULT: '#00B295',
                    '50': '#E0FFF9',
                    '100': '#B3FFF0',
                    '200': '#85FFE6',
                    '300': '#57F0D6',
                    '400': '#29E2C2',
                    '500': '#00D6B3',
                    '600': '#00B295', // Main color
                    '700': '#00937A',
                    '800': '#00745F',
                    '900': '#005544',
                },
            },
        },
    },

    plugins: [forms],
};
