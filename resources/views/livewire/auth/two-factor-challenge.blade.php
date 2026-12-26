<div class="w-full">
    <div class="mb-7 flex items-center gap-3 lg:hidden">
        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-900 text-lg font-bold text-white shadow-lg shadow-blue-900/20">A</span>
        <div>
            <p class="text-base font-semibold tracking-tight text-slate-900">Asseta</p>
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-slate-500">Manajemen Aset</p>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-8">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold uppercase tracking-[0.16em] text-amber-700">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
            Langkah Keamanan
        </span>

        <h1 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900">Verifikasi dua faktor</h1>
        <p class="mt-1.5 text-sm leading-relaxed text-slate-500">
            Masukkan kode dari aplikasi autentikator untuk akun <strong class="font-semibold text-slate-700">{{ $account }}</strong>.
        </p>

        <form wire:submit="verify" class="mt-6 space-y-4">
            <div>
                <label for="two-factor-code" class="mb-1.5 block text-sm font-medium text-slate-700">
                    {{ $recoveryMode ? 'Kode pemulihan' : 'Kode 6 digit' }}
                </label>
                <input
                    id="two-factor-code"
                    type="text"
                    wire:model="code"
                    @if (! $recoveryMode) inputmode="numeric" autocomplete="one-time-code" @endif
                    autofocus
                    class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-center text-lg font-semibold tracking-[0.35em] shadow-sm outline-none transition placeholder:tracking-normal placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    placeholder="{{ $recoveryMode ? 'Kode pemulihan' : '000000' }}"
                >
                @error('code') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                @if (! $recoveryMode)
                    <p class="mt-2 text-[11px] leading-relaxed text-slate-500">
                        Kode berlaku sekitar 30–90 detik dan mengikuti jam server (sekarang {{ \App\Support\Wib::now()->format('H:i:s') }} WIB). Pastikan tanggal &amp; jam di perangkat Anda disetel otomatis.
                    </p>
                @endif
            </div>

            <button type="submit" wire:loading.attr="disabled" wire:target="verify" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                <span wire:loading.remove wire:target="verify">Verifikasi</span>
                <span wire:loading wire:target="verify">Memverifikasi…</span>
            </button>
        </form>

        <div class="mt-5 border-t border-slate-100 pt-4 text-center text-xs text-slate-500">
            <button type="button" wire:click="toggleRecoveryMode" class="font-semibold text-blue-700 transition hover:text-blue-900">
                {{ $recoveryMode ? 'Gunakan kode autentikator' : 'Gunakan kode pemulihan' }}
            </button>
            <span class="mt-1 block">Kode pemulihan hanya dapat dipakai satu kali.</span>
        </div>
    </div>

    <p class="mt-6 text-center text-xs text-slate-500">Asseta · Sistem Manajemen Aset</p>
</div>
