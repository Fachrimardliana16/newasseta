<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#1e3a8a">
    <title>Verifikasi Dokumen — {{ $company->company_name ?? config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('partials.theme')
    @vite('resources/css/app-ui.css')
    <style>
        .verify-page {
            background:
                radial-gradient(900px 500px at 15% 0%, rgba(37, 99, 235, 0.12), transparent 60%),
                linear-gradient(160deg, #f8fafc 0%, #eef2f7 55%, #e2e8f0 100%);
        }
        html[data-theme="dark"] .verify-page {
            background:
                radial-gradient(900px 500px at 15% 0%, rgba(59, 130, 246, 0.18), transparent 60%),
                #020617;
        }
        .verify-card {
            box-shadow:
                0 30px 70px -30px rgba(15, 23, 42, 0.32),
                0 8px 22px -12px rgba(15, 23, 42, 0.12);
        }
        html[data-theme="dark"] .verify-card {
            box-shadow: 0 30px 70px -28px rgba(0, 0, 0, 0.75);
        }
        .verify-code-panel {
            background: linear-gradient(135deg, rgba(239, 246, 255, 0.96), rgba(219, 234, 254, 0.72));
        }
        html[data-theme="dark"] .verify-code-panel {
            background: linear-gradient(135deg, rgba(30, 58, 138, 0.48), rgba(30, 64, 175, 0.20));
        }
    </style>
</head>
<body class="min-h-full bg-slate-100 font-sans text-slate-900 antialiased">
    <div class="verify-page flex min-h-dvh items-center justify-center px-4 py-6 sm:px-6">
        <main class="verify-card grid w-full max-w-4xl overflow-hidden rounded-3xl border border-slate-200 bg-white md:grid-cols-[1.05fr_0.95fr]">
            <section class="relative flex flex-col justify-between overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-blue-800 p-6 text-white sm:p-8">
                <div class="pointer-events-none absolute -right-16 -top-20 h-56 w-56 rounded-full bg-cyan-300/15 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-12 h-56 w-56 rounded-full bg-blue-400/20 blur-3xl"></div>

                <div class="relative flex items-start justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        @if ($logo)
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl p-1.5 shadow-lg shadow-blue-950/30" style="background-color:#ffffff;">
                                <img src="{{ $logo }}" alt="Logo {{ $company->company_name }}" class="h-full w-full object-contain">
                            </span>
                        @else
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-lg font-bold shadow-lg shadow-blue-950/30" style="background-color:#ffffff;color:#1e3a8a;">A</span>
                        @endif
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold tracking-tight">{{ $company->company_name ?: config('app.name') }}</p>
                            <p class="mt-0.5 truncate text-xs uppercase tracking-[0.16em] text-blue-200/80">{{ $company->company_type ?: 'Perusahaan Daerah Air Minum' }}</p>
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

                <div class="relative mt-8">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200/20 bg-emerald-300/15 px-2.5 py-1 text-xs font-semibold uppercase tracking-[0.12em] text-emerald-100">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        Dokumen Terverifikasi
                    </span>
                    <h1 class="mt-3 max-w-sm text-2xl font-semibold leading-tight tracking-tight sm:text-[28px]">
                        Dokumen ini benar digenerate oleh Asseta
                    </h1>
                    <p class="mt-2 max-w-sm text-xs leading-relaxed text-blue-100/80">
                        Kode verifikasi dicatat saat dokumen dibuat. Pindai atau cocokkan kode untuk memastikan dokumen berasal dari sistem.
                    </p>
                </div>

                <p class="relative mt-8 text-xs font-medium uppercase tracking-[0.18em] text-blue-200/60">
                    Asseta · Sistem Verifikasi Dokumen
                </p>
            </section>

            <section class="bg-white p-6 sm:p-8">
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 pb-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Detail verifikasi</p>
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    </span>
                </div>

                <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-4">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Jenis dokumen</dt>
                        <dd class="mt-1 text-sm font-semibold leading-snug text-slate-900">{{ $report }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Referensi</dt>
                        <dd class="mt-1 break-words text-sm font-semibold leading-snug text-slate-900">{{ $reference ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Waktu digenerate</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $issuedAt->translatedFormat('d F Y, H:i') }} WIB</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Digenerate oleh</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $issuedBy }}</dd>
                    </div>
                </dl>

                <div class="verify-code-panel mt-5 flex items-center justify-between gap-3 rounded-xl border border-blue-200/80 px-3.5 py-3">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Kode verifikasi</p>
                        <p class="mt-0.5 truncate font-mono text-sm font-bold tracking-[0.16em] text-blue-900 sm:text-base">{{ $code }}</p>
                    </div>
                    <button
                        type="button"
                        class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50/60 px-2.5 py-2 text-xs font-semibold text-blue-800 transition hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                        data-code="{{ $code }}"
                        onclick="copyVerificationCode(this)"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 001.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75"/></svg>
                        <span data-copy-label aria-live="polite">Salin</span>
                    </button>
                </div>

                <p class="mt-4 text-xs leading-relaxed text-slate-500">
                    Cocokkan kode di atas dengan kode pada dokumen. Jika berbeda, dokumen bukan hasil generate sistem ini.
                    Perubahan isi setelah dokumen diunduh tidak terdeteksi oleh halaman ini.
                </p>
                <p class="mt-3 text-xs text-slate-500">
                    Halaman verifikasi resmi {{ $company->company_name ?: config('app.name') }}.
                </p>
            </section>
        </main>
    </div>

    <script>
        function copyVerificationCode(button) {
            var code = button.getAttribute('data-code') || '';
            var label = button.querySelector('[data-copy-label]');
            var reset = function () {
                window.setTimeout(function () {
                    if (label) {
                        label.textContent = 'Salin';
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
