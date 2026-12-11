<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="referrer" content="no-referrer">
    <meta name="theme-color" content="#1e3a8a">
    <title>{{ $title ?? 'Formulir Internal' }} — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app-ui.css')
    @livewireStyles
</head>
<body class="min-h-full bg-gradient-to-b from-slate-200 via-slate-100 to-white text-slate-900 antialiased">
    <div class="mx-auto flex min-h-screen w-full max-w-xl flex-col px-3 pb-2 pt-3 sm:px-4 sm:pt-5">
        <header class="flex items-center gap-2.5 rounded-2xl bg-gradient-to-r from-blue-950 to-indigo-900 px-3.5 py-2.5 text-white shadow-lg shadow-blue-950/15">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/20">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z"/></svg>
            </span>
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-1.5">
                    <p class="truncate text-xs font-semibold">{{ config('app.name') }}</p>
                    <span class="rounded-full bg-white/15 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-cyan-100 ring-1 ring-inset ring-white/20">Internal</span>
                </div>
                <p class="text-[10px] text-blue-100">Formulir karyawan · tanpa login</p>
            </div>
            <svg class="h-4 w-4 shrink-0 text-cyan-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
        </header>

        <main class="flex-1 py-2.5 sm:py-4">
            {{ $slot }}
        </main>

        <footer class="pb-1 text-center text-[9px] leading-tight text-slate-400">
            Tautan internal · jangan dibagikan · akses dicatat
        </footer>
    </div>

    @livewireScripts
</body>
</html>
