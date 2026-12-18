@php
    $colors = [
        'primary' => 'Primary',
        'secondary' => 'Secondary',
        'gray' => 'Gray',
        'success' => 'Success',
        'danger' => 'Danger',
        'info' => 'Info',
        'warning' => 'Warning',
    ];
@endphp

<div class="mx-auto max-w-5xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <a href="{{ route('app.admin.dashboard') }}" wire:navigate class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-800">
                <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Administrasi
            </a>
            <h1 class="mt-1.5 text-2xl font-semibold tracking-tight text-slate-900">Pengaturan Umum</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Nama brand, status situs, dan palet warna.</p>
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</div>
    @endif

    <form wire:submit="save" class="space-y-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-sm font-semibold text-slate-900">Site</h2>
                <p class="mt-0.5 text-xs text-slate-500">Identitas utama aplikasi.</p>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="brand-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Brand <span class="text-rose-600">*</span></label>
                    <input id="brand-name" type="text" wire:model="form.brand_name" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.brand_name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="site-active" class="mb-1.5 block text-sm font-medium text-slate-700">Status Situs <span class="text-rose-600">*</span></label>
                    <select id="site-active" wire:model="form.site_active" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="1">Aktif</option>
                        <option value="0">Tidak Aktif</option>
                    </select>
                    @error('form.site_active') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="atk-low-stock-threshold" class="mb-1.5 block text-sm font-medium text-slate-700">Ambang Notifikasi Stok ATK</label>
                    <input id="atk-low-stock-threshold" type="number" inputmode="numeric" min="0" max="1000000" wire:model="form.atk_low_stock_threshold" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <p class="mt-1.5 text-xs text-slate-500">Dashboard menampilkan notifikasi jika stok ATK berada pada atau di bawah angka ini. Stok minimum per barang tetap diprioritaskan.</p>
                    @error('form.atk_low_stock_threshold') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <p class="mb-1.5 block text-sm font-medium text-slate-700">Logo Aplikasi</p>
                    <div class="flex flex-wrap items-center gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                        <span class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-white p-2 shadow-sm ring-1 ring-slate-200">
                            @if ($logoUpload)
                                <img src="{{ $logoUpload->temporaryUrl() }}" alt="Pratinjau logo" class="h-full w-full object-contain">
                            @elseif ($logoUrl)
                                <img src="{{ $logoUrl }}" alt="Logo aplikasi" class="h-full w-full object-contain">
                            @else
                                <span class="text-xl font-bold tracking-tight text-blue-900">A</span>
                            @endif
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                                    Pilih Logo
                                    <input type="file" wire:model="logoUpload" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                </label>
                                @if ($brandLogo || $logoUpload)
                                    <button type="button" wire:click="removeLogo" wire:confirm="Hapus logo aplikasi?" class="rounded-xl px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">Hapus Logo</button>
                                @endif
                            </div>
                            <p class="mt-2 text-xs text-slate-500">JPG/PNG/WebP, maksimal 2 MB. Logo langsung tersimpan saat dipilih dan tampil di blok putih sidebar serta header. Jika kosong, logo memakai huruf "A".</p>
                            <div wire:loading wire:target="logoUpload" class="mt-1 text-xs font-medium text-blue-700">Mengunggah…</div>
                            @error('logoUpload') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-sm font-semibold text-slate-900">Batas &amp; Notifikasi Saldo</h2>
                <p class="mt-0.5 text-xs text-slate-500">Batas adalah saldo maksimal. Deposit berikutnya dibatasi sampai saldo mencapai batas. Isi 0 untuk tidak membatasi.</p>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="petty-cash-max-balance" class="mb-1.5 block text-sm font-medium text-slate-700">Batas Saldo Kas Kecil</label>
                    <input id="petty-cash-max-balance" type="number" inputmode="numeric" min="0" wire:model="form.petty_cash_max_balance" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <p class="mt-1.5 text-xs text-slate-500">Contoh: 100000000 untuk Rp 100 juta.</p>
                    @error('form.petty_cash_max_balance') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="petty-cash-low-threshold" class="mb-1.5 block text-sm font-medium text-slate-700">Ambang Saldo Kas Kecil Menipis</label>
                    <input id="petty-cash-low-threshold" type="number" inputmode="numeric" min="0" wire:model="form.petty_cash_low_balance_threshold" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <p class="mt-1.5 text-xs text-slate-500">Tampilkan peringatan bila saldo ≤ angka ini. 0 = nonaktif.</p>
                    @error('form.petty_cash_low_balance_threshold') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="fuel-low-threshold" class="mb-1.5 block text-sm font-medium text-slate-700">Ambang Saldo BBM Menipis</label>
                    <input id="fuel-low-threshold" type="number" inputmode="numeric" min="0" wire:model="form.fuel_low_balance_threshold" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <p class="mt-1.5 text-xs text-slate-500">Berlaku per jenis BBM. 0 = nonaktif.</p>
                    @error('form.fuel_low_balance_threshold') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-sm font-semibold text-slate-900">Palet Warna</h2>
                <p class="mt-0.5 text-xs text-slate-500">Nilai CSS color untuk identitas visual aplikasi.</p>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($colors as $key => $label)
                    <div>
                        <label for="theme-{{ $key }}" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $label }}</label>
                        <div class="flex items-center gap-2">
                            <span class="h-9 w-9 shrink-0 rounded-lg border border-slate-200 shadow-inner" style="background-color: {{ $form['site_theme'][$key] ?? 'transparent' }}"></span>
                            <input id="theme-{{ $key }}" type="text" wire:model="form.site_theme.{{ $key }}" placeholder="rgb(…) atau #…" class="block min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        </div>
                        @error('form.site_theme.'.$key) <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>
        </section>


        <div class="flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0 flex-1">
                <label for="general-admin-password" class="mb-1.5 block text-sm font-semibold text-amber-900">Konfirmasi password Anda <span class="text-rose-600">*</span></label>
                <input id="general-admin-password" type="password" wire:model="adminPassword" autocomplete="current-password" class="block w-full rounded-xl border border-amber-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                <p class="mt-1 text-xs text-amber-800">Diperlukan untuk menyimpan pengaturan sensitif.</p>
                @error('adminPassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" wire:loading.attr="disabled" wire:target="save" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="save" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                <span wire:loading.remove wire:target="save">Simpan Pengaturan</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </button>
        </div>
    </form>
</div>
