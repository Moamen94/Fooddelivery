import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    
    // ---------------------------------
    //  التعديلات الجذرية لحل التعارض:
    // ---------------------------------
    prefix: 'tw-', // 1. إضافة بادئة 'tw-' لجميع كلاسات Tailwind
    corePlugins: {
        preflight: false, // 2. إيقاف إعادة تعيين الأنماط الافتراضية لـ Tailwind
    },
    // ---------------------------------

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
        },
    },

    plugins: [forms],
};