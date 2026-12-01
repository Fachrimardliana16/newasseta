import forms from '@tailwindcss/forms'

/**
 * Tailwind config for the new Blade + Livewire UI.
 * Scans only the Blade + Livewire UI.
 */
export default {
    content: [
        './app/Livewire/**/*.php',
        './resources/views/livewire/**/*.blade.php',
        './resources/views/layouts/**/*.blade.php',
        './resources/views/components/**/*.blade.php',
        './resources/views/partials/**/*.blade.php',
        './resources/views/reports/**/*.blade.php',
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
