<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#1e3a8a">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="no-referrer">
    <title>{{ $agenda->title }} — Agenda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('partials.theme')
    @vite('resources/css/app-ui.css')
</head>
<body class="min-h-full bg-slate-100 font-sans text-slate-900 antialiased">
    @php
        $statusTone = match ($agenda->status) {
            \App\Models\Agenda::STATUS_COMPLETED => 'border-emerald-200 bg-emerald-50 text-emerald-700',
            \App\Models\Agenda::STATUS_CANCELLED => 'border-slate-200 bg-slate-100 text-slate-600',
            default => 'border-rose-200 bg-rose-50 text-rose-700',
        };
        $timeLabel = $agenda->start_time_label;
        if ($timeLabel !== null && $agenda->end_time_label !== null) {
            $timeLabel .= ' – '.$agenda->end_time_label;
        }
    @endphp

    <div class="flex min-h-dvh items-center justify-center px-4 py-8 sm:px-6">
        <main class="w-full max-w-2xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-900/5">
            <header class="relative overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-blue-800 px-6 py-6 text-white sm:px-8">
                <div class="pointer-events-none absolute -right-16 -top-20 h-52 w-52 rounded-full bg-cyan-300/15 blur-3xl"></div>

                <div class="relative flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-base font-bold tracking-tight text-blue-900">A</span>
                        <div>
                            <p class="text-sm font-semibold tracking-tight">{{ config('app.name', 'Asseta') }}</p>
                            <p class="text-xs font-medium uppercase tracking-[0.18em] text-blue-300">Agenda &amp; Kegiatan</p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onclick="window.appToggleTheme()"
                        aria-label="Ganti mode gelap atau terang"
                        title="Ganti tema"
                        class="tap-target flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-blue-100 transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/60"
                    >
                        <svg aria-hidden="true" focusable="false" class="theme-icon-moon h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                        <svg aria-hidden="true" focusable="false" class="theme-icon-sun h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                    </button>
                </div>
            </header>

            <div class="space-y-5 px-6 py-6 sm:px-8">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-xs font-semibold uppercase tracking-wide text-blue-700">{{ $agenda->category_label }}</span>
                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold uppercase tracking-wide {{ $statusTone }}">{{ $agenda->status_label }}</span>
                </div>

                <div>
                    <h1 class="text-xl font-semibold leading-snug tracking-tight text-slate-900 sm:text-2xl">{{ $agenda->title }}</h1>

                    <dl class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-3">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal</dt>
                            <dd class="mt-0.5 text-sm font-medium text-slate-800">{{ $agenda->date_range_label }}</dd>
                            @if ($timeLabel)
                                <dd class="mt-0.5 text-xs text-slate-500">Pukul {{ $timeLabel }}</dd>
                            @endif
                        </div>

                        @if ($agenda->location)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-3">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Lokasi</dt>
                                <dd class="mt-0.5 text-sm font-medium text-slate-800">{{ $agenda->location }}</dd>
                            </div>
                        @endif

                        @if ($agenda->pic)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-3">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">PIC</dt>
                                <dd class="mt-0.5 text-sm font-medium text-slate-800">{{ $agenda->pic }}</dd>
                            </div>
                        @endif

                        @if ($agenda->is_recurring && $agenda->recurrence_summary)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-3">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Berulang</dt>
                                <dd class="mt-0.5 text-sm font-medium text-slate-800">{{ $agenda->recurrence_summary }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                @if ($agenda->description)
                    <div class="border-t border-slate-100 pt-4">
                        <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Deskripsi</h2>
                        <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $agenda->description }}</p>
                    </div>
                @endif
            </div>

            <footer class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-6 py-4 text-xs text-slate-500 sm:px-8">
                <span>Dibagikan melalui {{ config('app.name', 'Asseta') }}</span>
                <span>Halaman ini tidak ditampilkan di mesin pencari.</span>
            </footer>
        </main>
    </div>
</body>
</html>
