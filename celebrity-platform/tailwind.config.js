import defaultTheme from 'tailwindcss/defaultTheme'
import forms from '@tailwindcss/forms'

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './config/**/*.php', // 👈 IMPORTANT: scan config files
    ],

    safelist: [
        // ===============================
        // Layout & Spacing
        // ===============================
        'max-w-7xl',
        'mx-auto',
        'px-4',
        'sm:px-6',
        'lg:px-8',
        'space-y-28',
        'space-y-32',
        'py-16',
        'py-24',
        'pt-32',
        'pb-28',

        // ===============================
        // Typography
        // ===============================
        'text-slate-900',
        'text-slate-700',
        'text-slate-600',
        'text-slate-500',
        'text-slate-400',
        'text-white',
        'text-indigo-600',
        'font-semibold',
        'font-bold',
        'font-extrabold',
        'tracking-widest',
        'uppercase',

        // ===============================
        // Backgrounds & Gradients
        // ===============================
        'bg-white',
        'bg-slate-50',
        'bg-slate-100',
        'bg-slate-900',
        'bg-indigo-600',
        'bg-gradient-to-b',
        'from-slate-50',
        'via-white',
        'to-slate-100',

        // ===============================
        // Borders & Shadows
        // ===============================
        'border',
        'border-slate-200',
        'border-slate-100',
        'rounded-xl',
        'rounded-2xl',
        'shadow-sm',
        'shadow-md',
        'shadow-lg',
        'hover:shadow-md',
        'hover:shadow-lg',

        // ===============================
        // Buttons & Interactions
        // ===============================
        'hover:bg-slate-800',
        'hover:bg-slate-100',
        'hover:text-slate-900',
        'transition',
        'transition-all',
        'transition-shadow',
        'hover:-translate-y-0.5',
        'hover:scale-[1.02]',

        // ===============================
        // Custom Utility Classes
        // ===============================
        'hero-fade',
        'soft-shadow',
        'card-glow',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
}
