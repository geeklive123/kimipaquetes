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
                kimy: {
                    primary: '#43216D',
                    'primary-hover': '#351958',
                    'primary-soft': '#F2ECF8',
                    'primary-border': '#D8C7EA',
                    secondary: '#8251A1',
                    'secondary-soft': '#F5EFFA',
                    accent: '#D875AD',
                    'accent-soft': '#FDF2F8',
                    bg: '#F9F5FC',
                    surface: '#FFFFFF',
                    'surface-muted': '#F3EDF8',
                    ink: '#241B30',
                    muted: '#5E526E',
                    border: '#E6DDF0',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                'kimy-sm': '0 1px 2px 0 rgba(36, 27, 48, 0.05)',
                'kimy-md': '0 8px 24px -6px rgba(67, 33, 109, 0.12), 0 2px 6px -2px rgba(36, 27, 48, 0.05)',
                'kimy-lg': '0 18px 40px -12px rgba(67, 33, 109, 0.18), 0 4px 12px -4px rgba(36, 27, 48, 0.06)',
            },
            borderRadius: {
                'kimy-sm': '0.5rem',
                'kimy-md': '0.75rem',
                'kimy-lg': '1rem',
                'kimy-xl': '1.25rem',
            },
        },
    },

    plugins: [forms],
};
