<div class="mx-auto max-w-2xl space-y-4">
    @if ($receipt)
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </span>
                <div class="min-w-0">
                    <h1 class="text-lg font-semibold text-emerald-900">Pengambilan ATK tercatat</h1>
                    <p class="mt-1 text-sm text-emerald-800">Stok sudah dikurangi. Tunjukkan bukti ini bila diperlukan.</p>
                </div>
            </div>

            <dl class="mt-4 grid gap-2 rounded-xl bg-white/70 p-4 text-sm sm:grid-cols-2">
                <div><dt class="text-xs text-slate-500">Referensi</dt><dd class="font-mono font-semibold text-slate-900">{{ $receipt['reference'] }}</dd></div>
                <div><dt class="text-xs text-slate-500">Waktu</dt><dd class="text-slate-800">{{ $receipt['time'] }} WIB</dd></div>
                <div><dt class="text-xs text-slate-500">Barang</dt><dd class="text-slate-800">{{ $receipt['item'] }}</dd></div>
                <div><dt class="text-xs text-slate-500">Jumlah</dt><dd class="text-slate-800">{{ $receipt['quantity'] }} {{ $receipt['unit'] }}</dd></div>
                <div><dt class="text-xs text-slate-500">Pengambil</dt><dd class="text-slate-800">{{ $receipt['recipient'] }}</dd></div>
                <div><dt class="text-xs text-slate-500">Sisa Stok</dt><dd class="text-slate-800">{{ $receipt['remaining'] }} {{ $receipt['unit'] }}</dd></div>
            </dl>

            <button type="button" wire:click="sendAnother" class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">
                Catat pengambilan lain
            </button>
        </div>
    @else
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Pengambilan ATK</h1>
            <p class="mt-1 text-sm text-slate-500">Catat pengambilan barang ATK. Tidak perlu login.</p>
        </div>

        @if ($items->isEmpty())
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                Belum ada barang ATK yang memiliki stok. Hubungi bagian umum/ATK.
            </div>
        @else
            <form wire:submit="save" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                @error('form')
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">{{ $message }}</div>
                @enderror

                {{-- Honeypot --}}
                <div class="absolute -left-[9999px]" aria-hidden="true">
                    <label for="atk-website">Website</label>
                    <input id="atk-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label for="atk-item" class="mb-1.5 block text-xs font-semibold text-slate-600">Barang ATK <span class="text-rose-600">*</span></label>
                    <select id="atk-item" wire:model.live="atk_item_id" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Pilih barang…</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }} — sisa {{ $item->stock }} {{ $item->unit }}</option>
                        @endforeach
                    </select>
                    @if ($selectedItem)
                        <p class="mt-1 text-[11px] text-slate-500">Stok tersedia: <strong>{{ $selectedItem->stock }} {{ $selectedItem->unit }}</strong></p>
                    @endif
                    @error('atk_item_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="atk-quantity" class="mb-1.5 block text-xs font-semibold text-slate-600">Jumlah <span class="text-rose-600">*</span></label>
                        <input id="atk-quantity" type="number" wire:model="quantity" min="1" max="{{ min($maxQuantity, $selectedItem?->stock ?? $maxQuantity) }}" inputmode="numeric" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('quantity') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="atk-recipient" class="mb-1.5 block text-xs font-semibold text-slate-600">Nama Pengambil <span class="text-rose-600">*</span></label>
                        <input id="atk-recipient" type="text" wire:model="recipient_name" maxlength="255" autocomplete="name" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('recipient_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="atk-notes" class="mb-1.5 block text-xs font-semibold text-slate-600">Keterangan</label>
                    <textarea id="atk-notes" wire:model="notes" rows="3" maxlength="1000" placeholder="Contoh: untuk rapat bagian umum…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                    @error('notes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="atk-photo" class="mb-1.5 block text-xs font-semibold text-slate-600">Foto Bukti <span class="text-rose-600">*</span></label>
                    <input id="atk-photo" type="file" wire:model="photo" accept="image/jpeg,image/png,image/webp" capture="environment" class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                    <p class="mt-1 text-[11px] text-slate-500">JPG, PNG, atau WebP. Maksimal 5 MB. Foto wajib diambil saat pengambilan.</p>
                    <div wire:loading wire:target="photo" class="mt-1 text-xs font-medium text-blue-700">Mengunggah foto…</div>
                    @error('photo') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    @if ($photo)
                        <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau foto" class="mt-3 max-h-52 rounded-xl border border-slate-200 object-contain">
                    @endif
                </div>

                <div class="flex items-center justify-end border-t border-slate-100 pt-4">
                    <button type="submit" wire:loading.attr="disabled" wire:target="save,photo" class="inline-flex items-center gap-2 rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50">
                        <svg wire:loading.remove wire:target="save" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                        <span wire:loading.remove wire:target="save">Catat Pengambilan</span>
                        <span wire:loading wire:target="save">Menyimpan…</span>
                    </button>
                </div>
            </form>
        @endif
    @endif
</div>
