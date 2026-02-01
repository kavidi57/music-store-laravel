import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                gray: {
                    900: '#1a202c',
                    800: '#2d3748',
                    700: '#4a5568',
                    600: '#718096',
                    500: '#a0aec0',
                    400: '#cbd5e0',
                    300: '#e2e8f0',
                    200: '#edf2f7',
                    100: '#f7fafc',
                }
            }
        },
    },

    plugins: [forms, typography],
};
