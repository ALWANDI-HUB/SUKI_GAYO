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
            colors: {
                forest: {
                    50: '#eef5f1',
                    100: '#d6e8de',
                    200: '#b0d3bf',
                    300: '#80b79a',
                    400: '#539876',
                    500: '#357c59',
                    600: '#276346',
                    700: '#20503a',
                    800: '#1B4332',
                    900: '#153729',
                    950: '#0b1e17',
                },
                gold: {
                    50: '#fbf7f0',
                    100: '#f6eedd',
                    200: '#ecdbb9',
                    300: '#dfc28e',
                    400: '#d4a373',
                    500: '#c88b50',
                    600: '#b3733b',
                    700: '#955932',
                    800: '#79472e',
                    900: '#633b29',
                },
                espresso: {
                    50: '#f8f6f5',
                    100: '#eee9e6',
                    200: '#ded4ce',
                    300: '#c6b5ac',
                    400: '#a99285',
                    500: '#8f7567',
                    600: '#745c50',
                    700: '#5f4a41',
                    800: '#4d3d36',
                    900: '#3E2723',
                    950: '#241613',
                },
                oat: {
                    50: '#FDFBF7',
                    100: '#F7F4EB',
                    200: '#EFE9DA',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
                display: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};
