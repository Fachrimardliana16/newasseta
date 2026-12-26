<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title ?? 'Masuk — Asseta' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('partials.pwa')
    @include('partials.theme')
    @vite('resources/css/app-ui.css')
    @livewireStyles
</head>
<body class="min-h-full bg-slate-100 text-slate-900 antialiased">
    <div class="relative min-h-dvh overflow-hidden lg:grid lg:grid-cols-[1.05fr_1fr]">
        <aside class="relative hidden overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-blue-800 p-10 text-white lg:flex lg:flex-col lg:justify-between xl:p-14">
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-cyan-300/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-16 h-96 w-96 rounded-full bg-blue-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute left-1/3 top-1/2 h-48 w-48 rounded-full border border-white/10"></div>

            <div class="relative flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-lg font-bold tracking-tight text-blue-900 shadow-lg shadow-blue-950/30">A</span>
                <div>
                    <p class="text-[15px] font-semibold tracking-tight">Asseta</p>
                    <p class="text-xs font-medium uppercase tracking-[0.2em] text-blue-300">Manajemen Aset</p>
                </div>
            </div>

            <div class="relative max-w-lg">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-blue-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                    Sistem Terintegrasi
                </span>
                <h1 class="mt-5 text-4xl font-semibold leading-[1.1] tracking-tight xl:text-5xl">Aset tertata,<br>kerja lebih cepat.</h1>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-blue-100/80">Satu tempat untuk mencatat aset, memantau kondisi, memproses pembelian, dan menjaga setiap dokumen tetap rapi.</p>

                <ul class="mt-8 space-y-3.5 text-sm text-blue-50/90">
                    <li class="flex items-center gap-3"><span class="flex h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-emerald-300">✓</span> Monitoring aset dengan QR / barcode</li>
                    <li class="flex items-center gap-3"><span class="flex h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-emerald-300">✓</span> Alur permintaan, pembelian, dan pajak</li>
                    <li class="flex items-center gap-3"><span class="flex h-7 w-7 items-center justify-center rounded-lg bg-white/10 text-emerald-300">✓</span> Laporan Facility Care dan persediaan ATK</li>
                </ul>
            </div>

            <div class="relative flex items-center justify-between gap-4 border-t border-white/10 pt-5 text-xs text-blue-200/70">
                <span>© {{ now()->year }} Asseta</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span> Aman, cepat, terukur</span>
            </div>
        </aside>

        <main class="relative flex min-h-dvh items-center justify-center px-4 py-12 sm:px-8">
            <div class="fixed right-4 z-30" style="top: max(1rem, env(safe-area-inset-top))">
                <button
                    type="button"
                    onclick="window.appToggleTheme()"
                    aria-label="Ganti mode gelap atau terang"
                    title="Ganti tema"
                    class="tap-target flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white/90 text-slate-500 shadow-sm backdrop-blur transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                >
                    <svg aria-hidden="true" focusable="false" class="theme-icon-moon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                    <svg aria-hidden="true" focusable="false" class="theme-icon-sun h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                </button>
            </div>

            <div class="w-full max-w-md">
                @if (session('status'))
                    <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">{{ session('status') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm">{{ session('error') }}</div>
                @endif

                @include('partials.pwa-install-banner')

                {{ $slot }}
            </div>
        </main>
    </div>

    @include('partials.dialog-a11y')
    @livewireScripts
</body>
</html>
