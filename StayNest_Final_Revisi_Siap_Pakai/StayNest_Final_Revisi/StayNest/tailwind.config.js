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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#2E7D32',
                    light: '#66BB6A',
                },
                secondary: '#FF9800',
                success: '#43A047',
                warning: '#FFB300',
                danger: '#E53935',
                neutral: {
                    900: '#1C1C1C',
                    500: '#757575',
                    100: '#F5F5F5',
                },
            },
        },
    },

    plugins: [forms],
};
