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
            boxShadow: {
                'neumorph': '10px 10px 20px #c5c5c5, -10px -10px 20px #ffffff',
                'neumorph-inner': 'inset 5px 5px 10px #c5c5c5, inset -5px -5px 10px #ffffff',
                'neumorph-dark': '10px 10px 20px #1a1a1a, -10px -10px 20px #2a2a2a',
                'neumorph-inner-dark': 'inset 5px 5px 10px #1a1a1a, inset -5px -5px 10px #2a2a2a',
            },
            colors: {
                'neu-bg': '#e0e5ec',
                'neu-dark': '#222222'
            }
        },
    },

    plugins: [forms],
};
