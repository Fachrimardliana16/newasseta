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
    <style>
        .verify-page {
            background:
                radial-gradient(1100px 520px at 8% -12%, rgba(37, 99, 235, 0.16), transparent 60%),
                radial-gradient(900px 480px at 100% 4%, rgba(6, 182, 212, 0.12), transparent 55%),
                linear-gradient(180deg, #f8fafc 0%, #eef2f7 48%, #e2e8f0 100%);
        }
        html[data-theme="dark"] .verify-page {
            background:
                radial-gradient(1100px 520px at 8% -12%, rgba(59, 130, 246, 0.22), transparent 60%),
                radial-gradient(900px 480px at 100% 4%, rgba(34, 211, 238, 0.12), transparent 55%),
                linear-gradient(180deg, #020617 0%, #020617 55%, #050b18 100%);
        }
        .verify-grid {
            background-image:
                linear-gradient(to right, rgba(100, 116, 139, 0.10) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(100, 116, 139, 0.10) 1px, transparent 1px);
            background-size: 42px 42px;
            -webkit-mask-image: radial-gradient(ellipse 80% 55% at 50% 0%, #000 0%, transparent 78%);
            mask-image: radial-gradient(ellipse 80% 55% at 50% 0%, #000 0%, transparent 78%);
            opacity: 0.75;
        }
        html[data-theme="dark"] .verify-grid {
            background-image:
                linear-gradient(to right, rgba(148, 163, 184, 0.07) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.07) 1px, transparent 1px);
        }
        .verify-card {
            box-shadow:
                0 34px 90px -34px rgba(15, 23, 42, 0.35),
                0 8px 24px -12px rgba(15, 23, 42, 0.14);
        }
        html[data-theme="dark"] .verify-card {
            box-shadow: 0 34px 90px -30px rgba(0, 0, 0, 0.8);
        }
        .verify-code-panel {
            background: linear-gradient(135deg, rgba(239, 246, 255, 0.96), rgba(219, 234, 254, 0.72));
        }
        html[data-theme="dark"] .verify-code-panel {
            background: linear-gradient(135deg, rgba(30, 58, 138, 0.48), rgba(30, 64, 175, 0.20));
        }
        .verify-watermark {
            opacity: 0.035;
        }
        html[data-theme="dark"] .verify-watermark {
            opacity: 0.05;
        }
        .verify-watermark img {
            width: 340px;
            max-width: 340px;
            max-height: 340px;
            object-fit: contain;
        }
    </style>
</head>
<body class="min-h-full bg-slate-100 font-sans text-slate-900 antialiased">
    <div class="verify-page relative min-h-dvh overflow-hidden">
        <div class="verify-grid pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -left-32 -top-40 h-96 w-96 rounded-full bg-blue-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-28 top-40 h-80 w-80 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="relative mx-auto flex min-h-dvh w-full max-w-6xl flex-col px-4 sm:px-6 lg:px-8">
            <header class="flex items-center justify-between gap-4 py-6">
                <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-3" aria-label="Asseta">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-blue-900 text-base font-bold tracking-tight text-white shadow-sm">A</span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-semibold tracking-tight text-slate-900">Asseta</span>
                        <span class="block truncate text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Verifikasi Dokumen</span>
                    </span>
                </a>

                <div class="flex shrink-0 items-center gap-2">
                    <span class="hidden items-center gap-2 rounded-full border border-slate-200 bg-slate-50/80 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500 sm:inline-flex">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Sistem Verifikasi
                    </span>
                    <button
                        type="button"
                        onclick="window.appToggleTheme()"
                        aria-label="Ganti mode gelap atau terang"
                        title="Ganti tema"
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-slate-50/90 text-slate-500 shadow-sm backdrop-blur transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                    >
                        <svg class="theme-icon-moon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                        <svg class="theme-icon-sun h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                    </button>
                </div>
            </header>

            <main class="flex flex-1 items-start justify-center pb-12 pt-2 sm:pt-5">
                <div class="verify-card relative w-full max-w-3xl overflow-hidden rounded-[28px] border border-slate-200 bg-white">
                    <div class="verify-watermark pointer-events-none absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2">
                        @if ($logo)
                            <img src="{{ $logo }}" alt="">
                        @else
                            <span class="block text-[220px] font-extrabold leading-none text-blue-900">A</span>
                        @endif
                    </div>

                    <div class="relative overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-blue-800 px-6 py-7 text-white sm:px-8">
                        <div class="pointer-events-none absolute -right-16 -top-20 h-48 w-48 rounded-full bg-cyan-300/20 blur-3xl"></div>
                        <div class="pointer-events-none absolute -bottom-24 -left-12 h-56 w-56 rounded-full bg-blue-400/20 blur-3xl"></div>
                        <div class="pointer-events-none absolute right-8 top-1/2 hidden -translate-y-1/2 sm:block">
                            <span class="flex h-24 w-24 items-center justify-center rounded-full border border-white/10">
                                <span class="flex h-16 w-16 items-center justify-center rounded-full border border-white/10">
                                    <span class="h-2 w-2 rounded-full bg-white/25"></span>
                                </span>
                            </span>
                        </div>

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

                    <div class="relative px-6 py-9 sm:px-10 sm:py-10">
                        <div class="flex flex-col items-center text-center">
                            <div class="relative flex h-16 w-16 items-center justify-center">
                                <span class="absolute inset-0 rounded-full bg-emerald-400/15"></span>
                                <span class="absolute inset-2 rounded-full bg-emerald-400/15"></span>
                                <span class="relative flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                    </svg>
                                </span>
                            </div>

                            <span class="mt-4 inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1.5 text-xs font-semibold text-emerald-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Dokumen Terverifikasi
                            </span>
                            <h1 class="mt-4 max-w-2xl text-2xl font-semibold leading-tight tracking-tight text-slate-900 sm:text-[34px]">
                                Dokumen ini benar digenerate oleh Asseta
                            </h1>
                            <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-500">
                                Kode verifikasi ini dicatat oleh sistem saat dokumen dibuat.
                                Metadata di bawah berasal dari catatan tersebut, bukan dari halaman yang disalin.
                            </p>
                        </div>

                        <div class="mt-8 grid gap-3 sm:grid-cols-2">
                            <div class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50/60 px-4 py-3.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-blue-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Jenis dokumen</p>
                                    <p class="mt-1 text-sm font-semibold leading-snug text-slate-900">{{ $report }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50/60 px-4 py-3.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-blue-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h13.5m-13.5 4.5h13.5m-13.5 4.5h7.5"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Referensi</p>
                                    <p class="mt-1 break-words text-sm font-semibold leading-snug text-slate-900">{{ $reference ?: '—' }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50/60 px-4 py-3.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-blue-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Waktu digenerate</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $issuedAt->translatedFormat('d F Y, H:i') }} WIB</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50/60 px-4 py-3.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-blue-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Digenerate oleh</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $issuedBy }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="verify-code-panel relative mt-6 overflow-hidden rounded-2xl border border-blue-200/80 px-5 py-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-blue-700">Kode verifikasi</p>
                                    <p class="mt-1 font-mono text-lg font-bold tracking-[0.18em] text-blue-900 sm:text-xl">{{ $code }}</p>
                                </div>
                                <button
                                    type="button"
                                    class="inline-flex w-fit items-center gap-2 rounded-xl border border-blue-200 bg-blue-50/60 px-3 py-2 text-xs font-semibold text-blue-800 shadow-sm transition hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                                    data-code="{{ $code }}"
                                    onclick="copyVerificationCode(this)"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 001.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75"/></svg>
                                    <span data-copy-label aria-live="polite">Salin kode</span>
                                </button>
                            </div>
                        </div>

                        <div class="mt-5 flex items-start gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z"/></svg>
                            </span>
                            <p class="text-xs leading-relaxed text-slate-500">
                                Cocokkan kode verifikasi di atas dengan kode yang tercetak pada dokumen.
                                Jika kode berbeda, dokumen tersebut bukan hasil generate sistem ini.
                                Halaman ini memverifikasi metadata pembuatan dokumen; perubahan isi setelah
                                dokumen diunduh tidak terdeteksi oleh halaman ini.
                            </p>
                        </div>
                    </div>

                    <div class="relative border-t border-slate-200 bg-slate-50 px-6 py-4 text-center text-[11px] leading-relaxed text-slate-500">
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

    <script>
        function copyVerificationCode(button) {
            var code = button.getAttribute('data-code') || '';
            var label = button.querySelector('[data-copy-label]');
            var reset = function () {
                window.setTimeout(function () {
                    if (label) {
                        label.textContent = 'Salin kode';
                    }
                }, 2200);
            };
            var done = function () {
                if (label) {
                    label.textContent = 'Tersalin';
                }
                reset();
            };
            var fallback = function () {
                var input = document.createElement('textarea');
                input.value = code;
                input.setAttribute('readonly', '');
                input.style.position = 'fixed';
                input.style.opacity = '0';
                document.body.appendChild(input);
                input.select();

                try {
                    document.execCommand('copy');
                    done();
                } catch (error) {
                    // Clipboard access can be blocked; leave the label unchanged.
                }

                document.body.removeChild(input);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(code).then(done).catch(fallback);
            } else {
                fallback();
            }
        }
    </script>
</body>
</html>
