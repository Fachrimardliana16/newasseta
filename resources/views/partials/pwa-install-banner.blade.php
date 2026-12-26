<div id="pwa-install-banner" class="mb-4 hidden rounded-2xl border border-slate-200 bg-slate-50/70 p-3 shadow-sm sm:p-4" role="status" aria-live="polite">
    <div class="flex flex-wrap items-start gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-700 to-blue-950 text-sm font-bold text-white">A</span>
        <div class="min-w-[10rem] flex-1">
            <p id="pwa-install-title" class="text-sm font-semibold text-slate-900">Pasang Asseta</p>
            <p id="pwa-install-subtitle" class="mt-0.5 text-xs text-slate-600">Buka lebih cepat dari layar utama seperti aplikasi.</p>
        </div>
        <div id="pwa-install-native-actions" class="hidden shrink-0 items-center gap-1.5">
            <button type="button" id="pwa-install-button" class="rounded-xl bg-blue-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-blue-800">Pasang</button>
        </div>
        <button type="button" id="pwa-install-dismiss" class="shrink-0 rounded-lg p-2 text-slate-500 transition hover:bg-white hover:text-slate-700" aria-label="Tutup promosi pasang aplikasi">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div id="pwa-install-ios" class="mt-3 hidden rounded-xl border border-blue-100 bg-white p-3">
        <p class="text-xs font-semibold text-slate-800">Cara pasang di iPhone / iPad (Safari):</p>
        <ol class="mt-2 space-y-2 text-xs leading-relaxed text-slate-600">
            <li class="flex items-start gap-2">
                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[11px] font-bold text-blue-800">1</span>
                <span class="min-w-0">Ketuk tombol <strong>Bagikan</strong>
                    <svg aria-hidden="true" focusable="false" class="inline-block h-4 w-4 -mt-0.5 text-blue-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 7.5L12 3m0 0L7.5 7.5M12 3v13.5"/></svg>
                    di bagian bawah layar Safari.
                </span>
            </li>
            <li class="flex items-start gap-2">
                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[11px] font-bold text-blue-800">2</span>
                <span class="min-w-0">Pilih <strong>Tambahkan ke Layar Utama</strong> (Add to Home Screen).</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[11px] font-bold text-blue-800">3</span>
                <span class="min-w-0">Ketuk <strong>Tambah</strong> di pojok kanan atas. Ikon Asseta akan muncul di Layar Utama.</span>
            </li>
        </ol>
        <p id="pwa-install-ios-nonsafari" class="mt-2 hidden rounded-lg bg-amber-50 px-3 py-2 text-xs font-medium text-amber-800">
            Kamu sedang membuka di browser selain Safari. Salin alamat halaman ini lalu buka di <strong>Safari</strong> agar bisa dipasang ke Layar Utama.
        </p>
    </div>

    <div id="pwa-install-generic" class="mt-3 hidden rounded-xl border border-slate-200 bg-white p-3 text-xs leading-relaxed text-slate-600">
        Buka menu browser (<strong>⋮</strong> atau <strong>⋯</strong>), lalu pilih <strong>Instal aplikasi</strong> atau <strong>Tambahkan ke Layar Utama</strong>.
    </div>
</div>
