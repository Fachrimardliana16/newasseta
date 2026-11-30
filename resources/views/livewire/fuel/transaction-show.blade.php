<div class="space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <a href="{{ route('app.fuel.transactions.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Transaksi BBM
            </a>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</h1>
                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-semibold text-blue-700">{{ $transaction->fuelType?->name ?? 'BBM' }}</span>
            </div>
            <p class="mt-1 text-sm text-slate-500">{{ $transaction->usage_date?->translatedFormat('d F Y') }} · dicatat oleh {{ $transaction->user?->name ?? '-' }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('app.fuel.reports.transaction-detail', $transaction) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-white px-3.5 py-2 text-sm font-medium text-emerald-700 shadow-sm transition hover:bg-emerald-50">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                PDF
            </a>
            @can('update_fuel::transaction')
                <a href="{{ route('app.fuel.transactions.edit', $transaction) }}" wire:navigate.hover class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Edit</a>
            @endcan
            @can('delete_fuel::transaction')
                <button type="button" wire:click="requestDelete" class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-medium text-rose-600 shadow-sm transition hover:bg-rose-50">Hapus</button>
            @endcan
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_21rem]">
        <div class="space-y-4">
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="grid gap-0 sm:grid-cols-3">
                    <div class="border-b border-slate-100 p-5 sm:border-b-0 sm:border-r">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Jumlah</p>
                        <p class="mt-1 text-2xl font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ number_format((float) $transaction->volume, 2, ',', '.') }} liter</p>
                    </div>
                    <div class="border-b border-slate-100 p-5 sm:border-b-0 sm:border-r">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Kendaraan</p>
                        <p class="mt-1 text-lg font-semibold text-slate-900">{{ $transaction->license_plate }}</p>
                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $transaction->owner }}</p>
                    </div>
                    <div class="p-5">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Produk</p>
                        <p class="mt-1 text-lg font-semibold text-slate-900">{{ $transaction->fuel?->name ?? '-' }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $transaction->fuelType?->name }}</p>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-sm font-semibold text-slate-900">Keterangan Penggunaan</h2>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $transaction->usage_description }}</p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-semibold text-slate-900">Dokumen Pendukung</h2>
                    <p class="text-xs text-slate-400">Struk &amp; form permintaan</p>
                </div>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium text-slate-500">Struk BBM</p>
                        @if ($transaction->fuel_receipt)
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->fuel_receipt) }}" target="_blank" rel="noopener" class="mt-2 block overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->fuel_receipt) }}" alt="Struk BBM" class="h-44 w-full object-contain">
                            </a>
                        @else
                            <div class="mt-2 flex h-44 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-400">Tidak ada struk</div>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Form Permintaan</p>
                        @if ($transaction->invoice)
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->invoice) }}" target="_blank" rel="noopener" class="mt-2 block overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->invoice) }}" alt="Form permintaan BBM" class="h-44 w-full object-contain">
                            </a>
                        @else
                            <div class="mt-2 flex h-44 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-400">Tidak ada form</div>
                        @endif
                    </div>
                </div>
            </section>
        </div>

        <aside class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Detail Transaksi</p>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Nomor</dt><dd class="text-right font-medium text-slate-800">{{ $transaction->transaction_number ?: '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Tanggal</dt><dd class="text-right font-medium text-slate-800">{{ $transaction->usage_date?->translatedFormat('d M Y') }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Jenis Kendaraan</dt><dd class="text-right font-medium text-slate-800">{{ $transaction->vehicle?->vehicleType?->name ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Merk / Model</dt><dd class="text-right font-medium text-slate-800">{{ $transaction->vehicle?->brand ?: '-' }} {{ $transaction->vehicle?->vehicle_model ? '/ '.$transaction->vehicle->vehicle_model : '' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Kepemilikan</dt><dd class="text-right font-medium text-slate-800">{{ $transaction->vehicle?->ownership_type ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Deposit</dt><dd class="text-right font-medium text-slate-800">#{{ $transaction->balance_id }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Harga satuan</dt><dd class="text-right font-medium tabular-nums text-slate-800">{{ $transaction->fuel && (float) $transaction->fuel->price > 0 ? 'Rp '.number_format((float) $transaction->fuel->price, 0, ',', '.') : '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Dibuat</dt><dd class="text-right font-medium text-slate-800">{{ $transaction->created_at?->format('d M Y H:i') }}</dd></div>
                </dl>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Saldo Sesudah Transaksi</p>
                <p class="mt-2 text-xl font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) ($transaction->balance?->remaining_balance ?? 0), 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">Saldo saat ini pada deposit terkait. Perubahan deposit berikutnya dapat mengubah angka ini.</p>
            </section>
        </aside>
    </div>

    @if ($deleteOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" role="dialog" aria-modal="true" aria-labelledby="delete-trx-title">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 id="delete-trx-title" class="text-lg font-semibold text-slate-900">Hapus Transaksi</h2>
                <p class="mt-1 text-sm text-slate-500">Transaksi <strong class="text-slate-700">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</strong> akan diarsipkan dan saldo dikembalikan.</p>
                <form wire:submit="confirmDelete" class="mt-4 space-y-4">
                    <div>
                        <label for="delete-reason" class="block text-sm font-medium text-slate-700">Alasan Penghapusan <span class="text-rose-500">*</span></label>
                        <textarea id="delete-reason" rows="3" wire:model="deleteReason" placeholder="Minimal 10 karakter…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20"></textarea>
                        @error('deleteReason') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="delete-password" class="block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-500">*</span></label>
                        <input id="delete-password" type="password" wire:model="deletePassword" autocomplete="current-password" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20">
                        @error('deletePassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" wire:click="cancelDelete" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="confirmDelete" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 disabled:cursor-wait disabled:opacity-60">Hapus Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
