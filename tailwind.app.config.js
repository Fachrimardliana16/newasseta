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
    ],
    theme: {
        extend: {},
    },
    plugins: [forms],
}
