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
            // AQUÍ DEFINIMOS LA ESTÉTICA DE LUNARGENTA
            colors: {
                'blood-red': {
                    DEFAULT: '#8C1616', // Rojo Carmesí
                    dark: '#5c0a0a',
                },
                'sun-gold': {
                    DEFAULT: '#C5A439', // Dorado Élfico
                    light: '#e6cc7a',
                },
                'silvermoon-dark': '#121212', // Fondo místico
            },
            // Tipografía temática
            fontFamily: {
                'bloodmoon': ['Cinzel', 'serif'],
            },
        },
    },

    plugins: [require('@tailwindcss/forms')],
};