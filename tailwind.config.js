import forms from '@tailwindcss/forms'

export default {
    content: [
        './app/Livewire/**/*.php',
        './resources/views/**/*.blade.php',
    ],
    safelist: [
        'transition-page',
    ],
    theme: {
        extend: {},
    },
    plugins: [forms],
}
