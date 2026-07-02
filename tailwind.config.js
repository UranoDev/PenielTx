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
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
                serif: ['"Libre Baskerville"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                navy: '#001243',
                steel: '#365A7C',
                gold: '#D0A352',
                sky: '#7A96AE',
                light: '#F8F8F8',
                dark: '#111827',
                whatsapp: '#25D366',
            }
        },
    },

    plugins: [forms],
};
