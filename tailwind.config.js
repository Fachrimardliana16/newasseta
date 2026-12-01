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
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif', '"Apple Color Emoji"', '"Segoe UI Emoji"', '"Segoe UI Symbol"', '"Noto Color Emoji"'],
            },
        },
    },
    plugins: [forms],
}
