import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

// Orange ASIMM (#f85d23 = var(--accent-color) du site public), du plus clair au plus foncé
const orangeAsimm = {
    50: '#fff4ef',
    100: '#ffe6da',
    200: '#fecbb5',
    300: '#fca685',
    400: '#fa7f52',
    500: '#f85d23',
    600: '#e14c14',
    700: '#bb3c0f',
    800: '#953112',
    900: '#792b13',
};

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
                // Mêmes polices que le site public
                sans: ['Roboto', ...defaultTheme.fontFamily.sans],
                heading: ['Raleway', ...defaultTheme.fontFamily.sans],
                nav: ['Montserrat', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                asimm: {
                    ...orangeAsimm,
                    DEFAULT: '#f85d23',
                    heading: '#31221c', // titres
                    text: '#52413a', // texte
                    light: '#f8f5f4', // fond clair des pages
                },
                // Les pages de connexion et les formulaires utilisent « indigo » partout :
                // on le remplace par l'orange ASIMM pour tout changer d'un coup.
                indigo: orangeAsimm,
            },
        },
    },

    plugins: [forms],
};
