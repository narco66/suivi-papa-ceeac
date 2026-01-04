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
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Couleurs institutionnelles CEEAC
                ceeac: {
                    50: '#e6f0f7',
                    100: '#b3d4e8',
                    200: '#80b8d9',
                    300: '#4d9cca',
                    400: '#1a80bb',
                    500: '#0066a3', // Bleu CEEAC principal
                    600: '#005288',
                    700: '#003d6d',
                    800: '#002852',
                    900: '#001337',
                },
                // Couleurs statut
                status: {
                    success: '#10b981', // Vert
                    warning: '#f59e0b', // Orange/Jaune
                    danger: '#ef4444', // Rouge
                    info: '#3b82f6', // Bleu
                    normal: '#10b981',
                    vigilance: '#f59e0b',
                    critique: '#ef4444',
                },
                // Surfaces
                surface: {
                    light: '#ffffff',
                    card: '#f8fafc',
                    sidebar: '#1e3a5f',
                    sidebarHover: '#2d4a6f',
                },
            },
            spacing: {
                'sidebar': '280px',
                'sidebar-collapsed': '80px',
            },
            borderRadius: {
                'card': '12px',
                'badge': '20px',
            },
            boxShadow: {
                'card': '0 2px 8px rgba(0, 0, 0, 0.08)',
                'card-hover': '0 4px 16px rgba(0, 0, 0, 0.12)',
                'sidebar': '2px 0 8px rgba(0, 0, 0, 0.1)',
            },
            backgroundImage: {
                'gradient-ceeac': 'linear-gradient(135deg, #0066a3 0%, #003d6d 100%)',
                'gradient-dashboard': 'linear-gradient(to bottom, #f0f7ff 0%, #ffffff 100%)',
            },
        },
    },

    plugins: [forms],
};
