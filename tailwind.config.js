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
                sans: ['Plus Jakarta Sans', 'Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                dark: {
                    bg: '#0A0A0A',
                    surface: '#111111',
                    card: '#161618',
                    elevated: '#1E1E22',
                    border: '#27272A',
                    muted: '#A0A0A0',
                },
                accent: {
                    DEFAULT: '#7E3FA2',
                    dark: '#4A0072',
                    light: '#A855F7',
                    glow: 'rgba(126, 63, 162, 0.35)',
                },
            },
        },
    },

    plugins: [forms],
};
