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
                // SoilSense dark theme — single source of truth for the whole app.
                // Use these instead of bg-white / text-gray-900 / emerald-* going forward.
                'soil-bg': '#10140E',
                'soil-bg-alt': '#161C11',
                'soil-card': 'rgba(255,255,255,0.03)',
                'soil-border': 'rgba(255,255,255,0.07)',
                'soil-ink': '#F1F3EA',
                'soil-ink-soft': '#9AA38E',
                'soil-ink-dim': '#6B7362',
                'soil-accent': '#3FBF6B',
                'soil-accent-soft': '#6ED494',
                'soil-accent-deep': '#1F8A4C',
                'soil-gold': '#D9A441',
                'soil-clay': '#C9695A',
                // Retained from the dashboard/topnav badge styling (not part of the
                // landing-page palette refresh) — topnav.blade.php still reads these.
                'soil-moss': '#7FAE6A',
                'soil-ochre': '#C68E17',
            },
            fontFamily: {
                sans: ['Inter', 'Nunito Sans', 'Poppins', ...defaultTheme.fontFamily.sans],
                display: ['Fraunces', 'serif'],
                mono: ['IBM Plex Mono', ...defaultTheme.fontFamily.mono],
            },
        },
    },

    plugins: [forms],
};
