<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#1e3a8a">
    <title>Verifikasi Dokumen — {{ $company->company_name ?? config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.theme')
    @vite('resources/css/app-ui.css')
</head>
<body class="min-h-full bg-slate-100 font-sans text-slate-900 antialiased">
    <div class="relative min-h-dvh overflow-hidden">
        <div class="pointer-events-none absolute -left-32 -top-40 h-96 w-96 rounded-full bg-blue-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-28 top-40 h-80 w-80 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative mx-auto flex min-h-dvh w-full max-w-5xl flex-col px-4 sm:px-6 lg:px-8">
            <header class="flex items-center justify-between gap-4 py-6">
                <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-3" aria-label="Asseta">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-blue-900 text-base font-bold tracking-tight text-white shadow-sm">A</span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-semibold tracking-tight text-slate-900">Asseta</span>
                        <span class="block truncate text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Verifikasi Dokumen</span>
                    </span>
                </a>

                <button
                    type="button"
                    onclick="window.appToggleTheme()"
                    aria-label="Ganti mode gelap atau terang"
                    title="Ganti tema"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white/90 text-slate-500 shadow-sm backdrop-blur transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                >
                    <svg class="theme-icon-moon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                    <svg class="theme-icon-sun h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                </button>
            </header>

            <main class="flex flex-1 items-start justify-center pb-10 pt-2 sm:pt-4">
                <div class="w-full max-w-3xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-900/5">
                    <div class="relative overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-blue-800 px-6 py-7 text-white sm:px-8">
                        <div class="pointer-events-none absolute -right-16 -top-20 h-48 w-48 rounded-full bg-cyan-300/20 blur-3xl"></div>
                        <div class="pointer-events-none absolute -bottom-24 -left-12 h-56 w-56 rounded-full bg-blue-400/20 blur-3xl"></div>

                        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex min-w-0 items-center gap-4">
                                @if ($logo)
                                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl p-2 shadow-lg shadow-blue-950/30" style="background-color:#ffffff;">
                                        <img src="{{ $logo }}" alt="Logo {{ $company->company_name }}" class="h-full w-full object-contain">
                                    </span>
                                @else
                                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-xl font-bold shadow-lg shadow-blue-950/30" style="background-color:#ffffff;color:#1e3a8a;">A</span>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-blue-200">Verifikasi Dokumen Resmi</p>
                                    <p class="mt-1 truncate text-lg font-semibold tracking-tight">{{ $company->company_name ?: config('app.name') }}</p>
                                    <p class="mt-0.5 truncate text-xs text-blue-200/80">{{ $company->company_type ?: 'Perusahaan Daerah Air Minum' }}</p>
                                </div>
                            </div>

                            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-blue-50">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                                Asseta
                            </span>
                        </div>
                    </div>

                    <div class="px-6 py-8 sm:px-8 sm:py-10">
                        <div class="flex flex-col items-center text-center">
                            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1.5 text-xs font-semibold text-emerald-700">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                                Dokumen Terverifikasi
                            </span>
                            <h1 class="mt-4 text-2xl font-semibold leading-tight tracking-tight text-slate-900 sm:text-3xl">
                                Dokumen ini benar digenerate oleh Asseta
                            </h1>
                            <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-500">
                                Kode verifikasi ini dicatat oleh sistem saat dokumen dibuat.
                                Metadata di bawah berasal dari catatan tersebut, bukan dari halaman yang disalin.
                            </p>
                        </div>

                        <dl class="mt-8 grid gap-px overflow-hidden rounded-2xl border border-slate-200 bg-slate-200 sm:grid-cols-2">
                            <div class="bg-white px-4 py-3.5">
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Jenis dokumen</dt>
                                <dd class="mt-1 text-sm font-semibold leading-snug text-slate-900">{{ $report }}</dd>
                            </div>
                            <div class="bg-white px-4 py-3.5">
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Referensi</dt>
                                <dd class="mt-1 break-words text-sm font-semibold leading-snug text-slate-900">{{ $reference ?: '—' }}</dd>
                            </div>
                            <div class="bg-white px-4 py-3.5">
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Waktu digenerate</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $issuedAt->translatedFormat('d F Y, H:i') }} WIB</dd>
                            </div>
                            <div class="bg-white px-4 py-3.5">
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Digenerate oleh</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $issuedBy }}</dd>
                            </div>
                        </dl>

                        <div class="mt-5 rounded-2xl border border-blue-100 bg-blue-50/60 px-4 py-4">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-blue-700">Kode verifikasi</p>
                            <p class="mt-1 font-mono text-lg font-bold tracking-[0.18em] text-blue-900">{{ $code }}</p>
                        </div>

                        <p class="mt-5 text-xs leading-relaxed text-slate-500">
                            Cocokkan kode verifikasi di atas dengan kode yang tercetak pada dokumen.
                            Jika kode berbeda, dokumen tersebut bukan hasil generate sistem ini.
                            Halaman ini memverifikasi metadata pembuatan dokumen; perubahan isi setelah
                            dokumen diunduh tidak terdeteksi oleh halaman ini.
                        </p>
                    </div>

                    <div class="border-t border-slate-200 bg-slate-50 px-6 py-4 text-center text-[11px] leading-relaxed text-slate-500">
                        Halaman verifikasi resmi {{ $company->company_name ?: config('app.name') }}.
                        Kode verifikasi disimpan oleh sistem untuk keperluan audit.
                    </div>
                </div>
            </main>

            <footer class="flex flex-wrap items-center justify-between gap-2 pb-6 text-[11px] text-slate-400">
                <span>&copy; {{ \App\Support\Wib::now()->year }} Asseta</span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Dokumen tercatat di sistem verifikasi
                </span>
            </footer>
        </div>
    </div>
</body>
</html>
