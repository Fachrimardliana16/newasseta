<div class="mx-auto max-w-4xl space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Tautan Internal</h1>
        <p class="mt-1 max-w-2xl text-sm text-slate-500">
            Bagikan tautan ini hanya kepada karyawan internal. Siapa pun yang memiliki tautan dapat mengirim data tanpa login.
        </p>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">
            {{ $flashMessage }}
        </div>
    @endif

    @error('adminPassword')
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $message }}</div>
    @enderror

    <form wire:submit="save" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <div class="max-w-sm">
            <label for="internal-forms-password" class="mb-1.5 block text-xs font-semibold text-slate-600">Password Anda <span class="text-rose-600">*</span></label>
            <input id="internal-forms-password" type="password" wire:model="adminPassword" autocomplete="current-password" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            @error('adminPassword') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            <p class="mt-1 text-[11px] leading-relaxed text-slate-500">Wajib diisi sebelum menyimpan status atau menekan <strong>Acak Ulang</strong>.</p>
        </div>

        <div class="mt-4 flex justify-end border-t border-slate-100 pt-4">
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                Simpan Pengaturan
            </button>
        </div>
    </form>

    @foreach ([
        ['key' => 'complaint', 'title' => 'Form Pengaduan Fasilitas', 'url' => $complaintUrl, 'enabled' => $form['complaint_enabled'], 'rotate' => 'rotateComplaint'],
        ['key' => 'atk', 'title' => 'Form Pengambilan ATK', 'url' => $atkUrl, 'enabled' => $form['atk_enabled'], 'rotate' => 'rotateAtk'],
    ] as $item)
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">{{ $item['title'] }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        {{ $item['enabled'] ? 'Aktif — tautan dapat digunakan.' : 'Nonaktif — tautan akan mengembalikan 404.' }}
                    </p>
                </div>
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="checkbox" wire:model="form.{{ $item['key'] }}_enabled" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                    Aktifkan
                </label>
            </div>

            <div class="mt-4" x-data="{ copied: false }">
                <label class="mb-1.5 block text-xs font-semibold text-slate-600">Tautan</label>
                <div class="flex flex-wrap gap-2">
                    <input x-ref="url" wire:key="internal-url-{{ $item['key'] }}-{{ sha1((string) ($item['url'] ?? '')) }}" type="text" readonly value="{{ $item['url'] ?? '' }}" class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs text-slate-700">
                    <button type="button" @click="navigator.clipboard.writeText($refs.url.value); copied = true; setTimeout(() => copied = false, 1500)" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                        <span x-text="copied ? 'Tersalin' : 'Salin'">Salin</span>
                    </button>
                    <button type="button" wire:click="{{ $item['rotate'] }}" wire:confirm="Acak ulang token? Tautan lama langsung tidak berlaku." class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800 transition hover:bg-amber-100">
                        Acak Ulang
                    </button>
                </div>
                <p class="mt-1 text-[11px] text-slate-500">Isi password di atas terlebih dahulu, lalu klik Acak Ulang.</p>
                @if (! $item['url'])
                    <p class="mt-1 text-xs text-rose-600">Token belum tersedia. Jalankan migration settings.</p>
                @endif
            </div>

            <div class="mt-4 border-t border-slate-100 pt-4">
                <label for="expires-{{ $item['key'] }}" class="mb-1.5 block text-xs font-semibold text-slate-600">Kedaluwarsa tautan (opsional)</label>
                <input id="expires-{{ $item['key'] }}" type="datetime-local" wire:model="form.{{ $item['key'] }}_expires_at" class="block w-full max-w-xs rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                @error('form.'.$item['key'].'_expires_at') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                <p class="mt-1 text-[11px] text-slate-500">Kosongkan jika tautan tidak perlu kedaluwarsa. Setelah waktu ini, tautan otomatis 404 meskipun token belum diacak.</p>
            </div>
        </section>
    @endforeach
</div>
