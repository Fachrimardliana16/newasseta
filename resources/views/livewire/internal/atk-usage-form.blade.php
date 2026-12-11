<div class="mx-auto max-w-xl">
    @if ($receipt)
        <div class="overflow-hidden rounded-2xl border border-emerald-200 bg-white shadow-lg shadow-emerald-900/5">
            <div class="flex items-center gap-3 bg-gradient-to-r from-emerald-600 to-teal-700 px-4 py-3.5 text-white">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </span>
                <div class="min-w-0">
                    <h1 class="text-base font-semibold">Pengambilan ATK tercatat</h1>
                    <p class="text-[11px] text-emerald-50">Stok sudah dikurangi.</p>
                </div>
            </div>

            <div class="p-3.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-slate-900 px-2.5 py-0.5 font-mono text-[10px] font-semibold tracking-widest text-white">{{ $receipt['reference'] }}</span>
                    <span class="text-[10px] text-slate-500">{{ $receipt['time'] }} WIB</span>
                </div>

                <dl class="mt-2.5 grid grid-cols-2 gap-x-3 gap-y-2 rounded-xl bg-slate-50 p-3 text-xs">
                    <div class="min-w-0"><dt class="text-[10px] uppercase tracking-wide text-slate-400">Barang</dt><dd class="truncate font-medium text-slate-900">{{ $receipt['item'] }}</dd></div>
                    <div class="min-w-0"><dt class="text-[10px] uppercase tracking-wide text-slate-400">Jumlah</dt><dd class="font-medium text-slate-900">{{ $receipt['quantity'] }} {{ $receipt['unit'] }}</dd></div>
                    <div class="min-w-0"><dt class="text-[10px] uppercase tracking-wide text-slate-400">Pengambil</dt><dd class="truncate font-medium text-slate-900">{{ $receipt['recipient'] }}</dd></div>
                    <div class="min-w-0"><dt class="text-[10px] uppercase tracking-wide text-slate-400">Sisa stok</dt><dd class="font-medium text-slate-900">{{ $receipt['remaining'] }} {{ $receipt['unit'] }}</dd></div>
                </dl>

                <button type="button" wire:click="sendAnother" class="mt-3 inline-flex min-h-11 w-full items-center justify-center gap-1.5 rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    Catat pengambilan lain
                </button>
            </div>
        </div>
    @elseif ($items->isEmpty())
        <div class="overflow-hidden rounded-2xl border border-amber-200 bg-white shadow-lg shadow-amber-900/5">
            <div class="flex items-center gap-3 bg-gradient-to-r from-amber-500 to-orange-600 px-4 py-3.5 text-white">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </span>
                <div class="min-w-0">
                    <h1 class="text-base font-semibold">Stok ATK belum tersedia</h1>
                    <p class="text-[11px] text-amber-50">Hubungi bagian umum/ATK.</p>
                </div>
            </div>
        </div>
    @else
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lg shadow-slate-900/5">
            <div class="flex items-center gap-2.5 border-b border-slate-100 bg-gradient-to-r from-indigo-50 via-white to-blue-50 px-3.5 py-2.5">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75m6 3h4.5"/></svg>
                </span>
                <div class="min-w-0 flex-1">
                    <h1 class="truncate text-base font-semibold leading-tight text-slate-900">Pengambilan ATK</h1>
                    <p class="truncate text-[10px] text-slate-500">Tanpa login · stok real-time · foto wajib</p>
                </div>
            </div>

            <form wire:submit="save" class="space-y-3 p-3.5">
                @error('form')
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-800">{{ $message }}</div>
                @enderror

                {{-- Honeypot --}}
                <div class="absolute -left-[9999px]" aria-hidden="true">
                    <label for="atk-website">Website</label>
                    <input id="atk-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label for="atk-item" class="mb-1 block text-[11px] font-semibold text-slate-600">Barang ATK <span class="text-rose-600">*</span></label>
                    <select id="atk-item" wire:model.live="atk_item_id" class="block min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 sm:text-sm">
                        <option value="">Pilih barang…</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }} — sisa {{ $item->stock }} {{ $item->unit }}</option>
                        @endforeach
                    </select>
                    @error('atk_item_id') <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p> @enderror
                </div>

                @if ($selectedItem)
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-indigo-100 bg-indigo-50/70 px-3 py-1.5">
                        <p class="min-w-0 truncate text-[11px] font-medium text-indigo-900">{{ $selectedItem->name }}</p>
                        <span class="shrink-0 rounded-full bg-white px-2 py-0.5 text-[10px] font-semibold text-indigo-800 ring-1 ring-inset ring-indigo-200">Stok {{ $selectedItem->stock }} {{ $selectedItem->unit }}</span>
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-2">
                    <div class="min-w-0">
                        <span class="mb-1 block text-[11px] font-semibold text-slate-600">Jumlah <span class="text-rose-600">*</span></span>
                        <div class="flex min-h-11 items-stretch overflow-hidden rounded-xl border border-slate-300 bg-white shadow-sm">
                            <button type="button" wire:click="decrementQuantity" class="flex w-9 shrink-0 items-center justify-center text-base font-semibold text-slate-600 transition hover:bg-slate-50 active:bg-slate-100" aria-label="Kurangi jumlah">−</button>
                            <input type="number" wire:model="quantity" min="1" max="{{ $selectedItem ? min($maxQuantity, $selectedItem->stock) : $maxQuantity }}" inputmode="numeric" class="min-w-0 flex-1 border-x border-slate-200 px-1 py-2 text-center text-base font-semibold tabular-nums outline-none sm:text-sm" aria-label="Jumlah">
                            <button type="button" wire:click="incrementQuantity" class="flex w-9 shrink-0 items-center justify-center text-base font-semibold text-slate-600 transition hover:bg-slate-50 active:bg-slate-100" aria-label="Tambah jumlah">+</button>
                        </div>
                        <p class="mt-0.5 text-[10px] text-slate-500">Maks {{ $selectedItem ? min($maxQuantity, $selectedItem->stock) : $maxQuantity }}</p>
                        @error('quantity') <p class="mt-0.5 text-[10px] text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="min-w-0">
                        <label for="atk-recipient" class="mb-1 block text-[11px] font-semibold text-slate-600">Pengambil <span class="text-rose-600">*</span></label>
                        <input id="atk-recipient" type="text" wire:model="recipient_name" maxlength="255" autocomplete="name" placeholder="Nama pengambil" class="block min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 sm:text-sm">
                        @error('recipient_name') <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div x-data="{ open: @js($notes !== '' || $errors->has('notes')) }">
                    <button type="button" @click="open = !open" :aria-expanded="open.toString()" class="flex w-full items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-left text-[11px] font-semibold text-slate-600 transition hover:bg-slate-100">
                        <span x-text="open ? 'Sembunyikan keterangan' : 'Tambah keterangan (opsional)'">Tambah keterangan (opsional)</span>
                        <svg class="h-3.5 w-3.5 transition" :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </button>
                    <div x-show="open" x-cloak class="mt-2">
                        <textarea id="atk-notes" wire:model="notes" rows="2" maxlength="1000" placeholder="Contoh: untuk rapat bagian umum…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-base shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 sm:text-sm" aria-label="Keterangan"></textarea>
                        @error('notes') <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="atk-photo" class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-dashed border-slate-300 bg-slate-50 px-2.5 py-2 transition hover:border-blue-400 hover:bg-blue-50/60">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-indigo-800 shadow-sm ring-1 ring-slate-200">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-xs font-semibold text-slate-800">{{ $photo ? 'Foto bukti dipilih' : 'Ambil foto bukti' }} <span class="text-rose-600">*</span></span>
                            <span class="block truncate text-[10px] text-slate-500">JPG/PNG/WebP · maks 5 MB</span>
                        </span>
                        @if ($photo)
                            <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau" class="h-9 w-9 shrink-0 rounded-lg border border-slate-200 object-cover">
                        @else
                            <svg class="h-4 w-4 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                        @endif
                        <input id="atk-photo" type="file" wire:model="photo" accept="image/jpeg,image/png,image/webp" capture="environment" class="sr-only">
                    </label>
                    <div wire:loading wire:target="photo" class="mt-1 text-[10px] font-medium text-blue-700">Mengunggah foto…</div>
                    @error('photo') <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" wire:loading.attr="disabled" wire:target="save,photo" class="inline-flex min-h-11 w-full items-center justify-center gap-1.5 rounded-xl bg-indigo-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-800 disabled:cursor-not-allowed disabled:opacity-50">
                    <svg wire:loading.remove wire:target="save" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                    <span wire:loading.remove wire:target="save">Catat Pengambilan</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            </form>
        </div>
    @endif
</div>
