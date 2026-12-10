import forms from '@tailwindcss/forms'

/**
 * Tailwind config for the new Blade + Livewire UI.
 * Scans only the Blade + Livewire UI.
 */
export default {
    content: [
        './app/Livewire/**/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif', '"Apple Color Emoji"', '"Segoe UI Emoji"', '"Segoe UI Symbol"', '"Noto Color Emoji"'],
            },
        },
    },
    plugins: [forms],
}
