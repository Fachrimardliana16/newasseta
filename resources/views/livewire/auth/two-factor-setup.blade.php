<div class="mx-auto max-w-2xl space-y-5">
    <div class="flex items-start gap-3">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-900 text-white shadow-sm">
            <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m9 0h-9A2.25 2.25 0 006.75 12.75v6A2.25 2.25 0 009 21h6a2.25 2.25 0 002.25-2.25v-6A2.25 2.25 0 0015 10.5z"/></svg>
        </span>
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Aktifkan verifikasi dua faktor</h1>
            <p class="mt-1 text-sm text-slate-500">Wajib untuk akun super admin. Lindungi akun dari akses tanpa izin.</p>
        </div>
    </div>

    @if ($recoveryCodes !== [])
        <section class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-slate-900">Simpan kode pemulihan ini</h2>
            <p class="mt-1 text-sm text-slate-600">Kode ini hanya ditampilkan sekali. Gunakan jika perangkat autentikator hilang.</p>

            <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2">
                @foreach ($recoveryCodes as $recoveryCode)
                    <code class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-center font-mono text-sm tracking-widest text-slate-800">{{ $recoveryCode }}</code>
                @endforeach
            </div>

            <button type="button" wire:click="finish" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 sm:w-auto">
                Saya sudah menyimpan, lanjutkan
            </button>
        </section>
    @else
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <ol class="space-y-4 text-sm text-slate-600">
                <li>
                    <span class="font-semibold text-slate-900">1. Pindai QR ini</span>
                    <span class="mt-0.5 block text-xs text-slate-500">Gunakan Google Authenticator, Microsoft Authenticator, atau aplikasi TOTP lain.</span>
                </li>
                @if ($qrSvg !== '')
                    <li class="flex justify-center rounded-xl border border-slate-200 bg-white p-3">
                        <div class="h-56 w-56 [&>svg]:h-full [&>svg]:w-full">{!! $qrSvg !!}</div>
                    </li>
                @endif
                <li>
                    <span class="font-semibold text-slate-900">2. Atau masukkan kunci manual</span>
                    <code class="mt-1 block break-all rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-xs tracking-wider text-slate-800">{{ $secret }}</code>
                </li>
                <li>
                    <span class="font-semibold text-slate-900">3. Masukkan kode 6 digit</span>
                    <span class="mt-0.5 block text-xs text-slate-500">Setelah menambahkan akun di aplikasi autentikator. Pastikan jam perangkat disetel otomatis.</span>
                </li>
            </ol>

            <form wire:submit="confirm" class="mt-4 space-y-3">
                <div>
                    <label for="two-factor-setup-code" class="mb-1.5 block text-sm font-medium text-slate-700">Kode autentikator</label>
                    <input id="two-factor-setup-code" type="text" wire:model="code" inputmode="numeric" autocomplete="one-time-code" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-center text-lg font-semibold tracking-[0.35em] shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" placeholder="000000">
                    @error('code') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" wire:loading.attr="disabled" wire:target="confirm" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="confirm">Aktifkan 2FA</span>
                    <span wire:loading wire:target="confirm">Memverifikasi…</span>
                </button>
            </form>
        </section>
    @endif
</div>
