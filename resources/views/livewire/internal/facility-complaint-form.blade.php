<div class="mx-auto max-w-2xl space-y-4">
    @if ($receipt)
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </span>
                <div class="min-w-0">
                    <h1 class="text-lg font-semibold text-emerald-900">Pengaduan terkirim</h1>
                    <p class="mt-1 text-sm text-emerald-800">Terima kasih. Pengaduan Anda sudah masuk ke Laporan Facility Care.</p>
                </div>
            </div>

            <dl class="mt-4 grid gap-2 rounded-xl bg-white/70 p-4 text-sm sm:grid-cols-2">
                <div><dt class="text-xs text-slate-500">Referensi</dt><dd class="font-mono font-semibold text-slate-900">{{ $receipt['reference'] }}</dd></div>
                <div><dt class="text-xs text-slate-500">Waktu</dt><dd class="text-slate-800">{{ $receipt['time'] }} WIB</dd></div>
                <div><dt class="text-xs text-slate-500">Pelapor</dt><dd class="text-slate-800">{{ $receipt['reporter'] }}</dd></div>
                <div><dt class="text-xs text-slate-500">Lokasi</dt><dd class="text-slate-800">{{ $receipt['location'] }}</dd></div>
                <div><dt class="text-xs text-slate-500">Kategori</dt><dd class="text-slate-800">{{ $receipt['category'] }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Pengaduan</dt><dd class="text-slate-800">{{ $receipt['task'] }}</dd></div>
            </dl>

            <button type="button" wire:click="sendAnother" class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">
                Kirim pengaduan lain
            </button>
        </div>
    @else
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Pengaduan Fasilitas</h1>
            <p class="mt-1 text-sm text-slate-500">Sampaikan kerusakan atau masalah fasilitas di kantor. Tidak perlu login.</p>
        </div>

        <form wire:submit="save" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            @error('form')
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">{{ $message }}</div>
            @enderror

            {{-- Honeypot --}}
            <div class="absolute -left-[9999px]" aria-hidden="true">
                <label for="complaint-website">Website</label>
                <input id="complaint-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="reporter-name" class="mb-1.5 block text-xs font-semibold text-slate-600">Nama Pelapor <span class="text-rose-600">*</span></label>
                    <input id="reporter-name" type="text" wire:model="reporter_name" maxlength="255" autocomplete="name" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('reporter_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="complaint-location" class="mb-1.5 block text-xs font-semibold text-slate-600">Lokasi <span class="text-rose-600">*</span></label>
                    <input id="complaint-location" type="text" wire:model="location" maxlength="255" placeholder="Contoh: Ruang Server Lt. 2" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('location') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="complaint-category" class="mb-1.5 block text-xs font-semibold text-slate-600">Kategori <span class="text-rose-600">*</span></label>
                <select id="complaint-category" wire:model="category" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @foreach ($categories as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                @error('category') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="complaint-task" class="mb-1.5 block text-xs font-semibold text-slate-600">Judul Pengaduan <span class="text-rose-600">*</span></label>
                <input id="complaint-task" type="text" wire:model="task" maxlength="255" placeholder="Contoh: AC ruang rapat tidak dingin" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                @error('task') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="complaint-description" class="mb-1.5 block text-xs font-semibold text-slate-600">Deskripsi</label>
                <textarea id="complaint-description" wire:model="description" rows="4" maxlength="2000" placeholder="Jelaskan kondisi atau masalah yang ditemukan…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="complaint-photo" class="mb-1.5 block text-xs font-semibold text-slate-600">Foto (opsional)</label>
                <input id="complaint-photo" type="file" wire:model="photo" accept="image/jpeg,image/png,image/webp" class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                <p class="mt-1 text-[11px] text-slate-500">JPG, PNG, atau WebP. Maksimal 4 MB.</p>
                <div wire:loading wire:target="photo" class="mt-1 text-xs font-medium text-blue-700">Mengunggah foto…</div>
                @error('photo') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                @if ($photo)
                    <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau foto" class="mt-3 max-h-52 rounded-xl border border-slate-200 object-contain">
                @endif
            </div>

            <div class="flex items-center justify-end border-t border-slate-100 pt-4">
                <button type="submit" wire:loading.attr="disabled" wire:target="save,photo" class="inline-flex items-center gap-2 rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50">
                    <svg wire:loading.remove wire:target="save" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                    <span wire:loading.remove wire:target="save">Kirim Pengaduan</span>
                    <span wire:loading wire:target="save">Mengirim…</span>
                </button>
            </div>
        </form>
    @endif
</div>
