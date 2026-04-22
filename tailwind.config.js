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
                // The vibrant green from the banner and buttons
                primary: {
                    DEFAULT: '#00B87C', 
                    dark: '#009F6B', // A slightly darker shade for hover effects
                },
                // The dark text color for your headings
                brandDark: '#111827', 
                // The very light gray used in the "Manager" and "Marketer" badges
                brandLight: '#F3F4F6', 
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};