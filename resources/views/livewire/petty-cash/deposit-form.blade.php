<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <a href="{{ route('app.petty-cash.deposits.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Pengisian Kas Kecil
        </a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ $deposit ? 'Ubah Pengisian Kas' : 'Tambah Pengisian Kas' }}</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">Dana kas kecil masuk; saldo dihitung otomatis.</p>
    </div>

    <form wire:submit="save" class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_18rem]">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="date" class="block text-sm font-medium text-slate-700">Tanggal Pengisian <span class="text-rose-600">*</span></label>
                    <input id="date" type="date" max="{{ now()->toDateString() }}" wire:model.live="form.date" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="amount" class="block text-sm font-medium text-slate-700">Nominal Pengisian <span class="text-rose-600">*</span></label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm font-medium text-slate-500">Rp</span>
                        <input id="amount" type="number" inputmode="numeric" min="1" step="1" wire:model.live.debounce.300ms="form.amount" @if ($capacity !== null) max="{{ (int) $capacity }}" @endif class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-9 pr-3 text-sm font-semibold tabular-nums shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    @if ($capacity !== null)
                        <p class="mt-1.5 text-xs text-slate-500">Maksimal deposit berikutnya: <span class="font-semibold text-slate-700">Rp {{ number_format($capacity, 0, ',', '.') }}</span> (batas saldo Rp {{ number_format(\App\Services\Fuel\PettyCashLedgerService::maxBalance(), 0, ',', '.') }}).</p>
                    @endif
                    @error('form.amount') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-slate-700">Keterangan</label>
                    <textarea id="description" rows="3" wire:model="form.description" placeholder="Contoh: Pengisian kas kecil bulan Desember…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500"></textarea>
                    @error('form.description') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Bukti Pengisian</label>
                    @if ($form['receipt'])
                        <div class="mt-2 flex items-center gap-2 rounded-xl bg-slate-50 p-2">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($form['receipt']) }}" alt="Bukti pengisian" class="h-12 w-12 rounded-lg object-cover">
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($form['receipt']) }}" target="_blank" rel="noopener noreferrer" class="min-w-0 flex-1 truncate text-xs font-medium text-blue-700">Lihat bukti</a>
                            <button type="button" wire:click="removeReceipt" class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus bukti">×</button>
                        </div>
                    @endif
                    <div class="mt-2 grid grid-cols-2 gap-2">
                        <label class="flex cursor-pointer items-center justify-center rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">Unggah<input type="file" wire:model="receiptUpload" accept="image/jpeg,image/png,image/webp" class="sr-only"></label>
                        <label class="flex cursor-pointer items-center justify-center rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-800 hover:bg-blue-100">Kamera<input type="file" wire:model="receiptUpload" accept="image/*" capture="environment" class="sr-only"></label>
                    </div>
                    <div wire:loading wire:target="receiptUpload" class="mt-2 text-xs text-blue-700">Mengunggah…</div>
                    @error('receiptUpload') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2 border-t border-slate-100 pt-5">
                <a href="{{ route('app.petty-cash.deposits.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">Simpan Pengisian</button>
            </div>
        </section>

        <aside class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Ringkasan Saldo</p>
            <dl class="mt-4 space-y-4">
                <div><dt class="text-xs text-slate-500">Saldo saat ini</dt><dd class="mt-0.5 text-lg font-semibold tabular-nums text-slate-900">Rp {{ number_format($balance, 0, ',', '.') }}</dd></div>
                <div><dt class="text-xs text-slate-500">Nominal diisi</dt><dd class="mt-0.5 text-sm font-semibold tabular-nums text-slate-800">Rp {{ number_format((float) ($form['amount'] ?: 0), 0, ',', '.') }}</dd></div>
                <div class="border-t border-slate-100 pt-4"><dt class="text-xs text-slate-500">Saldo setelah disimpan</dt><dd class="mt-0.5 text-sm font-semibold tabular-nums {{ $projected < 0 ? 'text-rose-600' : 'text-emerald-700' }}">Rp {{ number_format($projected, 0, ',', '.') }}</dd></div>
            </dl>
        </aside>
    </form>
</div>
