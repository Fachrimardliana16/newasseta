<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="referrer" content="no-referrer">
    <title>{{ $title ?? 'Formulir Internal' }} — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app-ui.css')
    @livewireStyles
</head>
<body class="min-h-full bg-slate-50 text-slate-900 antialiased">
    <div class="mx-auto flex min-h-screen w-full max-w-3xl flex-col px-4 py-6 sm:px-6">
        <header class="flex items-center gap-3 border-b border-slate-200 pb-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-blue-900 text-white shadow-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z"/>
                </svg>
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-slate-900">{{ config('app.name') }}</p>
                <p class="text-xs text-slate-500">Formulir internal karyawan</p>
            </div>
        </header>

        <main class="flex-1 py-6">
            {{ $slot }}
        </main>

        <footer class="border-t border-slate-200 pt-4 text-center text-[11px] leading-relaxed text-slate-500">
            Halaman ini hanya untuk lingkungan internal. Jangan menyebarkan tautan ini ke pihak luar.
        </footer>
    </div>

    @livewireScripts
</body>
</html>
