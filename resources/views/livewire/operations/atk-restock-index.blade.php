<div class="mx-auto max-w-[1400px] space-y-5" x-data="{ photoUrl: null }" @atk-photo-open.window="photoUrl = $event.detail.url">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="flex min-w-0 items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-700 text-white shadow-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m0 0l-6.75-6.75M12 19.5l6.75-6.75"/></svg>
            </span>
            <div class="min-w-0">
                <a href="{{ route('app.atk') }}" wire:navigate class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-800">
                    <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Kembali ke Daftar Barang ATK
                </a>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Stok &amp; Pengambilan ATK</h1>
                <p class="hidden mt-0.5 text-sm text-slate-500 sm:block">Barang masuk, ambil ATK via scan barcode, laporan stok, dan riwayat stok masuk.</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if (auth()->user()?->can('create_atk'))
                <button type="button" wire:click="openUsage" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-700 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5zM6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75H16.5v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z"/></svg>
                    Ambil ATK
                </button>
            @endif
            <button type="button" wire:click="openStockReport" class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-sm font-semibold text-emerald-800 shadow-sm transition hover:bg-emerald-100">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75m6 3h4.5"/></svg>
                Laporan Stok
            </button>
            <button type="button" wire:click="openReport" class="inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2.5 text-sm font-semibold text-blue-800 shadow-sm transition hover:bg-blue-100">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                Laporan Pengambilan
            </button>
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="flex items-start gap-2 rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : ($flashType === 'warning' ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-emerald-200 bg-emerald-50 text-emerald-700') }}">
            <svg aria-hidden="true" focusable="false" class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ $flashMessage }}</span>
        </div>
    @endif

    <div class="grid grid-cols-3 gap-2 sm:gap-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Jenis Barang</p>
            <p class="mt-1.5 text-lg font-semibold tabular-nums text-slate-900 sm:mt-2 sm:text-2xl">{{ number_format($stats['items'], 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">Barang terdaftar</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Stok Menipis</p>
            <p class="mt-1.5 text-lg font-semibold tabular-nums {{ $stats['low'] > 0 ? 'text-amber-700' : 'text-slate-900' }} sm:mt-2 sm:text-2xl">{{ number_format($stats['low'], 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">Ambang {{ number_format($lowStockThreshold, 0, ',', '.') }} unit</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Stok Masuk Hari Ini</p>
            <p class="mt-1.5 text-lg font-semibold tabular-nums text-emerald-700 sm:mt-2 sm:text-2xl">{{ number_format($stats['restocked_today'], 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">Transaksi masuk</p>
        </div>
    </div>

    <div class="grid gap-5 xl:grid-cols-[minmax(0,340px)_minmax(0,1fr)] xl:items-start">
        <section class="xl:sticky xl:top-24">
            <div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Stok Masuk</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Catat barang masuk ke persediaan ATK.</p>
                </div>

                <form wire:submit="save" class="space-y-4 px-5 py-5">
                    <div>
                        <label for="restock-item" class="mb-1.5 block text-sm font-medium text-slate-700">Barang <span class="text-rose-600">*</span></label>
                        <x-searchable-select
                            id="restock-item"
                            model="form.atk_item_id"
                            :value="$form['atk_item_id'] ?? ''"
                            :options="$itemOptions->mapWithKeys(fn ($option) => [$option->id => $option->name.' — stok '.number_format($option->stock, 0, ',', '.').' '.$option->unit])->all()"
                            placeholder="Pilih barang…"
                            :invalid="$errors->has('form.atk_item_id')"
                            live
                        />
                        @error('form.atk_item_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    @if ($selectedItem)
                        @if ((int) $selectedItem->stock <= 0)
                            <div class="rounded-xl border border-rose-200 bg-rose-50/70 px-3 py-2.5 text-xs text-rose-800">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-semibold">Stok habis</span>
                                    <span class="font-semibold tabular-nums">0 {{ $selectedItem->unit }}</span>
                                </div>
                                <p class="mt-1 font-medium">Segera tambah persediaan barang ini.</p>
                            </div>
                        @else
                            <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 px-3 py-2.5 text-xs text-emerald-900">
                                <div class="flex items-center justify-between gap-2">
                                    <span>Stok saat ini</span>
                                    <span class="font-semibold tabular-nums">{{ number_format($selectedItem->stock, 0, ',', '.') }} {{ $selectedItem->unit }}</span>
                                </div>
                                @if ($selectedItem->isLowStock($lowStockThreshold))
                                    <p class="mt-1 font-medium text-amber-700">Stok menipis, segera tambah persediaan.</p>
                                @endif
                                @if ($selectedItemLots->isNotEmpty())
                                    <p class="mt-1 text-[11px] text-emerald-800/80">
                                        FIFO · batch tertua {{ $selectedItemLots->first()->received_date?->format('d/m/Y') }} sisa {{ number_format((int) $selectedItemLots->first()->remaining, 0, ',', '.') }} {{ $selectedItem->unit }}.
                                    </p>
                                    @if ($selectedItemLots->count() > 1)
                                        <p class="mt-1 text-[11px] font-medium text-amber-700">Ada {{ $selectedItemLots->count() }} batch. Utamakan ambil stok lama dulu agar stok lama habis.</p>
                                    @endif
                                @endif
                            </div>
                        @endif
                    @endif

                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                        <div>
                            <label for="restock-quantity" class="mb-1.5 block text-sm font-medium text-slate-700">Jumlah Masuk <span class="text-rose-600">*</span></label>
                            <input id="restock-quantity" type="number" inputmode="numeric" min="1" max="1000000" wire:model="form.quantity" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            @error('form.quantity') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="restock-date" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal <span class="text-rose-600">*</span></label>
                            <input id="restock-date" type="date" wire:model="form.movement_date" max="{{ now()->toDateString() }}" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            @error('form.movement_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="restock-notes" class="mb-1.5 block text-sm font-medium text-slate-700">Catatan</label>
                        <textarea id="restock-notes" rows="2" wire:model="form.notes" placeholder="Contoh: Pembelian rutin bulan November" class="block w-full resize-y rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"></textarea>
                        @error('form.notes') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="resetForm" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Reset</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="save" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 disabled:cursor-wait disabled:opacity-60">
                            <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="save" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            <span wire:loading.remove wire:target="save">Simpan Stok Masuk</span>
                            <span wire:loading wire:target="save">Menyimpan…</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <div class="grid min-w-0 gap-5 xl:grid-cols-2 xl:items-start">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="space-y-3 border-b border-slate-100 px-5 py-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Riwayat Stok Masuk</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Transaksi stok masuk terbaru.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @can('delete_atk')
                            @if ($history->total() > 0)
                                <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-semibold text-slate-600">
                                    <input type="checkbox" wire:model.live="selectHistoryPage" wire:loading.attr="disabled" @checked($selectHistoryPage) class="h-3.5 w-3.5 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                                    Pilih semua
                                </label>
                            @endif
                        @endcan
                        <span class="text-xs text-slate-500">{{ number_format($history->total(), 0, ',', '.') }} transaksi</span>
                        <button type="button" wire:click="openInReport" class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100">Report</button>
                    </div>
                </div>
                <div class="flex w-full gap-2">
                    <div class="relative min-w-0 flex-1">
                        <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                        <input type="search" wire:model.live.debounce.300ms="q" placeholder="Cari barang…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm outline-none placeholder:text-slate-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <button type="button" wire:click="resetFilters" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Reset</button>
                </div>
            </div>

            @can('delete_atk')
                @if ($selectedHistory !== [])
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-emerald-100 bg-emerald-50/70 px-4 py-2.5">
                        <p class="text-xs font-semibold text-emerald-900">{{ count($selectedHistory) }} transaksi stok masuk dipilih</p>
                        <div class="flex items-center gap-2">
                            <button type="button" wire:click="clearHistorySelection" wire:loading.attr="disabled" class="rounded-lg border border-emerald-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-50">Batal pilih</button>
                            <button type="button" wire:click="bulkDeleteHistory" wire:loading.attr="disabled" wire:confirm="Hapus {{ count($selectedHistory) }} riwayat stok masuk terpilih? Stok akan dikurangi sesuai total jumlah masuk." class="rounded-lg bg-rose-600 px-2.5 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-700 disabled:cursor-wait disabled:opacity-60">Hapus terpilih</button>
                        </div>
                    </div>
                @endif
            @endcan

            <div class="divide-y divide-slate-100">
                @forelse ($history as $movement)
                    <div class="flex items-start gap-2.5 px-4 py-3">
                        @can('delete_atk')
                            <label class="tap-target mt-0.5 inline-flex shrink-0 cursor-pointer items-center justify-center">
                                <input type="checkbox" value="{{ $movement->id }}" wire:model.live="selectedHistory" wire:loading.attr="disabled" aria-label="Pilih riwayat stok masuk {{ $movement->item?->name ?? '' }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                            </label>
                        @endcan
                        <div class="min-w-0 flex-1 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $movement->item?->name ?? 'Barang dihapus' }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }} · {{ $movement->item?->category ?: 'Tanpa kategori' }} · {{ $movement->user?->name ?? ($movement->source === \App\Models\AtkStockMovement::SOURCE_INTERNAL_FORM ? 'Internal' : 'Sistem') }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-1">
                                <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700">+{{ number_format($movement->quantity, 0, ',', '.') }} {{ $movement->item?->unit }}</span>
                                @can('delete_atk')
                                    <button type="button" wire:click="deleteMovement('{{ $movement->id }}')" wire:confirm="Hapus riwayat stok masuk ini? Stok akan dikurangi {{ number_format($movement->quantity, 0, ',', '.') }} {{ $movement->item?->unit }}." class="rounded-lg p-1.5 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus riwayat stok masuk" aria-label="Hapus riwayat stok masuk {{ $movement->item?->name ?? '' }}">
                                        <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                @endcan
                            </div>
                        </div>
                        @if ($movement->notes)
                            <p class="text-xs text-slate-500">{{ $movement->notes }}</p>
                        @endif
                        @if ($movement->lot)
                            <p class="text-xs {{ (int) $movement->lot->remaining > 0 ? 'font-medium text-amber-700' : 'text-slate-400' }}">
                                {{ (int) $movement->lot->remaining > 0 ? 'Sisa batch FIFO: '.number_format((int) $movement->lot->remaining, 0, ',', '.') : 'Batch sudah habis' }}
                            </p>
                        @endif
                        </div>
                    </div>
                @empty
                    <p class="px-4 py-12 text-center text-sm text-slate-500">Belum ada riwayat stock.</p>
                @endforelse
            </div>

            @if ($history->hasPages())
                <div class="md:col-span-2 border-t border-slate-100 px-4 py-3">
                    <x-table-pagination :paginator="$history" />
                </div>
            @endif
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Riwayat Pengambilan</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Transaksi pengambilan ATK terbaru.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @can('delete_atk')
                        @if ($latestUsage->total() > 0)
                            <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-semibold text-slate-600">
                                <input type="checkbox" wire:model.live="selectUsagePage" wire:loading.attr="disabled" @checked($selectUsagePage) class="h-3.5 w-3.5 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                                Pilih semua
                            </label>
                        @endif
                    @endcan
                    <span class="text-xs text-slate-500">{{ number_format($latestUsage->total(), 0, ',', '.') }} transaksi</span>
                    <button type="button" wire:click="openReport" class="rounded-xl border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-800 transition hover:bg-blue-100">Report</button>
                </div>
            </div>

            @can('delete_atk')
                @if ($selectedUsage !== [])
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-blue-100 bg-blue-50/70 px-4 py-2.5">
                        <p class="text-xs font-semibold text-blue-900">{{ count($selectedUsage) }} transaksi pengambilan dipilih</p>
                        <div class="flex items-center gap-2">
                            <button type="button" wire:click="clearUsageSelection" wire:loading.attr="disabled" class="rounded-lg border border-blue-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-blue-800 transition hover:bg-blue-50">Batal pilih</button>
                            <button type="button" wire:click="bulkDeleteUsage" wire:loading.attr="disabled" wire:confirm="Hapus {{ count($selectedUsage) }} riwayat pengambilan terpilih? Stok akan dikembalikan sesuai total jumlah diambil." class="rounded-lg bg-rose-600 px-2.5 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-700 disabled:cursor-wait disabled:opacity-60">Hapus terpilih</button>
                        </div>
                    </div>
                @endif
            @endcan

            <div class="divide-y divide-slate-100">
                @forelse ($latestUsage as $movement)
                    <div class="flex items-start gap-2.5 px-4 py-3">
                        @can('delete_atk')
                            <label class="tap-target mt-0.5 inline-flex shrink-0 cursor-pointer items-center justify-center">
                                <input type="checkbox" value="{{ $movement->id }}" wire:model.live="selectedUsage" wire:loading.attr="disabled" aria-label="Pilih riwayat pengambilan {{ $movement->item?->name ?? '' }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                            </label>
                        @endcan
                        <div class="min-w-0 flex-1 space-y-1.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $movement->item?->name ?? 'Barang dihapus' }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }} · {{ $movement->item?->category ?: 'Tanpa kategori' }}</p>
                                <p class="mt-0.5 text-xs text-slate-600">{{ $movement->recipient_name ?: 'Tanpa nama' }}@if ($movement->department_name) · {{ $movement->department_name }}@endif</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-1">
                                <span class="shrink-0 rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-600">-{{ number_format($movement->quantity, 0, ',', '.') }} {{ $movement->item?->unit }}</span>
                                @can('delete_atk')
                                    <button type="button" wire:click="deleteMovement('{{ $movement->id }}')" wire:confirm="Hapus riwayat pengambilan ini? Stok {{ number_format($movement->quantity, 0, ',', '.') }} {{ $movement->item?->unit }} akan dikembalikan." class="rounded-lg p-1.5 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus riwayat pengambilan" aria-label="Hapus riwayat pengambilan {{ $movement->item?->name ?? '' }}">
                                        <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                @endcan
                            </div>
                        </div>
                        @if ($movement->purpose)
                            <p class="text-xs text-slate-600">Keperluan: {{ $movement->purpose }}</p>
                        @endif
                        @if ($movement->photo)
                            <button type="button" @click="$dispatch('atk-photo-open', { url: '{{ route('app.atk.usage-photo', $movement) }}' })" class="inline-flex text-xs font-semibold text-blue-700 hover:underline">Lihat bukti foto</button>
                        @endif
                        </div>
                    </div>
                @empty
                    <p class="px-4 py-10 text-center text-sm text-slate-500">Belum ada pengambilan ATK.</p>
                @endforelse
            </div>

            @if ($latestUsage->hasPages())
                <div class="border-t border-slate-100 px-4 py-3">
                    <x-table-pagination :paginator="$latestUsage" />
                </div>
            @endif
        </section>
        </div>
    </div>
    @if ($usageOpen)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/45 p-0 backdrop-blur-sm sm:items-center sm:p-4" wire:click.self="closeUsage" wire:key="atk-pos-modal" x-data="atkPosScanner()" x-on:atk-pos-opened.window="$nextTick(() => $refs.scanInput?.focus())" x-on:atk-pos-scanned.window="if (! cameraActive) $nextTick(() => $refs.scanInput?.focus())" x-on:keydown.escape.window="$wire.closeUsage()">
            <div class="flex max-h-[94dvh] w-full max-w-5xl flex-col overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-2xl sm:max-h-[92dvh] sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-200 px-5 py-3.5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-emerald-700">Pengambilan ATK</p>
                        <h2 class="mt-0.5 text-lg font-semibold text-slate-900">Ambil ATK</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Isi data pengambil, lalu scan barcode barang yang diambil.</p>
                    </div>
                    <button type="button" wire:click="closeUsage" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup pengambilan ATK">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="min-h-0 flex-1 overflow-y-auto px-5 py-4">
                    <div class="grid gap-4 lg:grid-cols-[minmax(0,360px)_minmax(0,1fr)] lg:items-start">
                        <section class="rounded-2xl border border-slate-200 bg-white">
                            <div class="border-b border-slate-100 px-4 py-2.5">
                                <h3 class="text-sm font-semibold text-slate-900">Data Pengambil</h3>
                                <p class="mt-0.5 text-xs text-slate-500">Bagian mengikuti data pegawai yang dipilih.</p>
                            </div>
                            <form wire:submit="saveUsage" class="space-y-3 px-4 py-3">
                                <div>
                                    <label for="usage-employee" class="mb-1 block text-sm font-medium text-slate-700">Nama Pengambil (Pegawai) <span class="text-rose-600">*</span></label>
                                    <x-searchable-select
                                        id="usage-employee"
                                        model="usageForm.employee_id"
                                        :value="$usageForm['employee_id'] ?? ''"
                                        :options="$employeeOptions"
                                        placeholder="Cari nama pegawai…"
                                        :invalid="$errors->has('usageForm.employee_id')"
                                        live
                                    />
                                    @error('usageForm.employee_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="usage-department" class="mb-1 block text-sm font-medium text-slate-700">Bagian / Departemen</label>
                                    <input id="usage-department" type="text" wire:model="usageForm.department_name" readonly placeholder="Mengikuti data pegawai" class="block w-full cursor-default rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 shadow-sm outline-none placeholder:text-slate-400">
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                                    <div>
                                        <label for="usage-date" class="mb-1 block text-sm font-medium text-slate-700">Tanggal Ambil <span class="text-rose-600">*</span></label>
                                        <input id="usage-date" type="date" wire:model="usageForm.movement_date" max="{{ \App\Support\Wib::now()->toDateString() }}" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                        @error('usageForm.movement_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="usage-purpose" class="mb-1 block text-sm font-medium text-slate-700">Keperluan <span class="text-rose-600">*</span></label>
                                    <textarea id="usage-purpose" rows="2" wire:model="usageForm.purpose" placeholder="Contoh: Kebutuhan rapat koordinasi" class="block w-full resize-y rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"></textarea>
                                    @error('usageForm.purpose') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="usage-photo" class="mb-1 block text-sm font-medium text-slate-700">Foto Bukti Ambil <span class="text-rose-600">*</span></label>
                                    <input id="usage-photo" type="file" wire:model="usagePhoto" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-emerald-800 hover:file:bg-emerald-100">
                                    <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau WebP, maksimal 5 MB.</p>
                                    <div wire:loading wire:target="usagePhoto" class="mt-1.5 text-xs font-medium text-emerald-700">Mengunggah foto…</div>
                                    @error('usagePhoto') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                                    @if ($usagePhoto)
                                        <img src="{{ $usagePhoto->temporaryUrl() }}" alt="Pratinjau foto bukti" class="mt-2 h-24 w-full rounded-xl border border-slate-200 object-cover">
                                    @endif
                                </div>

                                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
                                    <button type="button" wire:click="closeUsage" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                                    <button type="submit" wire:loading.attr="disabled" wire:target="saveUsage" @disabled(count($usageCart) === 0) class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-700 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 disabled:cursor-not-allowed disabled:opacity-50">
                                        <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="saveUsage" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                        <span wire:loading.remove wire:target="saveUsage">Simpan Pengambilan</span>
                                        <span wire:loading wire:target="saveUsage">Menyimpan…</span>
                                    </button>
                                </div>
                            </form>
                        </section>

                        <section class="min-w-0 space-y-3">
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-2">
                                <div class="grid gap-1.5 sm:grid-cols-2">
                                    <form wire:submit="addScan" class="flex min-w-0 items-center gap-1.5">
                                        <input x-ref="scanInput" id="usage-scan" type="text" wire:model="scanCode" inputmode="text" autocomplete="off" placeholder="Scan barcode…" aria-label="Scan barcode barang" class="block h-9 min-w-0 flex-1 rounded-lg border border-emerald-300 bg-white px-2.5 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20">
                                        <button type="button" @click="cameraActive ? stopCamera() : startCamera()" :disabled="busy" title="Scan dengan kamera" aria-label="Scan dengan kamera" class="inline-flex h-9 shrink-0 items-center justify-center gap-1 rounded-lg border px-2 text-xs font-semibold shadow-sm transition disabled:cursor-wait disabled:opacity-60" :class="cameraActive ? 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100' : 'border-emerald-300 bg-white text-emerald-800 hover:bg-emerald-50'">
                                            <svg aria-hidden="true" focusable="false" x-show="! cameraActive" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                                            <svg aria-hidden="true" focusable="false" x-show="cameraActive" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
                                            <span x-text="cameraActive ? 'Stop' : 'Kamera'">Kamera</span>
                                        </button>
                                        <button type="submit" wire:loading.attr="disabled" wire:target="addScan" title="Tambah dari barcode" aria-label="Tambah dari barcode" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-700 text-white shadow-sm transition hover:bg-emerald-800 disabled:cursor-wait disabled:opacity-60">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                        </button>
                                    </form>
                                    <div class="flex min-w-0 items-center gap-1.5">
                                        <x-searchable-select
                                            id="usage-manual-item"
                                            model="manualItemId"
                                            :value="$manualItemId"
                                            :options="$manualItemOptions"
                                            placeholder="Cari barang…"
                                            compact
                                            live
                                            class="min-w-0 flex-1"
                                        />
                                        <button type="button" wire:click="addManualItem" title="Tambah barang pilihan" aria-label="Tambah barang pilihan" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-emerald-300 bg-white text-emerald-800 transition hover:bg-emerald-50">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                        </button>
                                    </div>
                                </div>
                                @error('scanCode')
                                    <p class="mt-1 flex items-start gap-1 text-xs font-medium text-rose-600">
                                        <svg aria-hidden="true" focusable="false" class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                                        <span>{{ $message }}</span>
                                    </p>
                                @enderror
                                @if ($usageMessage !== '')
                                    <p class="mt-1 flex items-center gap-1 text-xs font-medium text-emerald-700">
                                        <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                        <span>{{ $usageMessage }}</span>
                                    </p>
                                @endif
                                <div x-show="cameraActive" x-cloak class="mt-2 overflow-hidden rounded-xl bg-slate-900">
                                    <div id="atk-pos-camera" wire:ignore class="w-full"></div>
                                </div>
                                <p x-show="cameraActive" x-cloak class="mt-1 text-center text-[11px] text-slate-500">
                                    Arahkan kamera ke QR / barcode barang<span x-show="lastScanned" x-cloak> · terakhir: <span class="font-semibold text-emerald-700" x-text="lastScanned"></span></span>
                                </p>
                                <p x-show="cameraError" x-cloak class="mt-1 break-words text-xs text-rose-600" x-text="cameraError"></p>
                            </div>

                            @php
                                $lowCartLines = collect($usageCart)->filter(function ($line) use ($lowStockThreshold) {
                                    $threshold = (int) ($line['min_stock'] ?? 0) > 0 ? (int) $line['min_stock'] : (int) $lowStockThreshold;

                                    return (int) $line['stock'] > 0 && (int) $line['stock'] <= $threshold;
                                });
                            @endphp
                            @if ($lowCartLines->isNotEmpty())
                                <div class="flex items-start gap-2 rounded-xl border border-amber-300 bg-amber-50 px-3 py-2 text-xs text-amber-900">
                                    <svg aria-hidden="true" focusable="false" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                                    <p><strong>Stok menipis:</strong> {{ $lowCartLines->map(fn ($line) => $line['name'].' (sisa '.number_format($line['stock'], 0, ',', '.').' '.$line['unit'].')')->implode(', ') }}. Segera tambah stok.</p>
                                </div>
                            @endif

                            <div class="overflow-hidden rounded-xl border border-slate-200">
                                <div class="flex items-center justify-between border-b border-slate-100 px-3 py-2.5">
                                    <h3 class="text-sm font-semibold text-slate-900">Daftar Barang Diambil</h3>
                                    <span class="text-xs text-slate-500">{{ count($usageCart) }} jenis barang</span>
                                </div>
                                @if (count($usageCart) === 0)
                                    <div class="px-4 py-8 text-center">
                                        <p class="text-sm text-slate-500">Belum ada barang. Scan barcode atau pilih manual.</p>
                                    </div>
                                @else
                                    <div class="divide-y divide-slate-100">
                                        @foreach ($usageCart as $index => $line)
                                            @php
                                                $lineThreshold = (int) ($line['min_stock'] ?? 0) > 0 ? (int) $line['min_stock'] : (int) $lowStockThreshold;
                                                $lineLow = (int) $line['stock'] <= $lineThreshold;
                                                $lotInfo = $usageLotInfo[$line['id']] ?? null;
                                            @endphp
                                            <div class="flex flex-wrap items-center gap-2 px-3 py-2" wire:key="usage-cart-{{ $line['id'] }}">
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex flex-wrap items-center gap-1.5">
                                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $line['name'] }}</p>
                                                        @if ($lineLow)
                                                            <span class="inline-flex items-center rounded-full bg-amber-50 px-1.5 py-0.5 text-[11px] font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Stok menipis</span>
                                                        @endif
                                                    </div>
                                                    <p class="mt-0.5 text-xs text-slate-500">{{ $line['barcode'] ?: 'Tanpa barcode' }} · stok {{ number_format($line['stock'], 0, ',', '.') }} {{ $line['unit'] }}</p>
                                                    @if ($lotInfo && $lotInfo['count'] > 1)
                                                        <p class="mt-0.5 text-[11px] font-medium text-amber-700">FIFO: ada {{ $lotInfo['count'] }} batch — ambil stok lama dulu (batch {{ $lotInfo['oldest_date'] }}, sisa {{ number_format($lotInfo['oldest_remaining'], 0, ',', '.') }} {{ $line['unit'] }}).</p>
                                                    @endif
                                                </div>
                                                <div class="flex items-center gap-1">
                                                    <button type="button" wire:click="changeCartQuantity({{ $index }}, -1)" class="flex h-7 w-7 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50" aria-label="Kurangi {{ $line['name'] }}">−</button>
                                                    <span class="min-w-7 text-center text-sm font-semibold tabular-nums text-slate-900">{{ $line['quantity'] }}</span>
                                                    <button type="button" wire:click="changeCartQuantity({{ $index }}, 1)" class="flex h-7 w-7 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50" aria-label="Tambah {{ $line['name'] }}">+</button>
                                                    <button type="button" wire:click="removeCartItem({{ $index }})" class="ml-0.5 flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus {{ $line['name'] }}">
                                                        <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/70 px-3 py-2 text-xs text-slate-600">
                                        <span>Total item</span>
                                        <span class="font-semibold tabular-nums text-slate-900">{{ number_format(array_sum(array_column($usageCart, 'quantity')), 0, ',', '.') }} unit</span>
                                    </div>
                                @endif
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if ($reportOpen)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/45 p-0 backdrop-blur-sm sm:items-center sm:p-4" wire:click.self="closeReport" x-data @keydown.escape.window="$wire.closeReport()">
            <div class="flex max-h-[94dvh] w-full max-w-6xl flex-col overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-2xl sm:max-h-[92dvh] sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-blue-700">Laporan</p>
                        <h2 class="mt-0.5 text-lg font-semibold text-slate-900">Laporan Pengambilan ATK</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Analisa pengambilan berdasarkan tanggal, barang, dan pengambil.</p>
                    </div>
                    <button type="button" wire:click="closeReport" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup laporan">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="min-h-0 flex-1 space-y-4 overflow-y-auto px-5 py-5">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-3">
                        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[150px_150px_minmax(0,1fr)_auto] xl:items-end">
                            <div>
                                <label for="report-from" class="mb-1.5 block text-xs font-semibold text-slate-600">Dari Tanggal</label>
                                <input id="report-from" type="date" wire:model.live.debounce.400ms="reportFrom" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            </div>
                            <div>
                                <label for="report-to" class="mb-1.5 block text-xs font-semibold text-slate-600">Sampai Tanggal</label>
                                <input id="report-to" type="date" wire:model.live.debounce.400ms="reportTo" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            </div>
                            <div>
                                <label for="report-q" class="mb-1.5 block text-xs font-semibold text-slate-600">Cari</label>
                                <input id="report-q" type="search" wire:model.live.debounce.300ms="reportQ" placeholder="Barang, pengambil, bagian, keperluan…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            </div>
                            <button type="button" wire:click="resetReportFilters" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-white">Reset</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Transaksi</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums text-slate-900">{{ number_format($usageTransactions, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Total Unit</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums text-blue-700">{{ number_format($usageUnits, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Pengambil</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums text-emerald-700">{{ number_format($usageRecipients, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Pengambil Terbanyak</p>
                            <p class="mt-1 truncate text-sm font-semibold text-slate-900">{{ $topRecipient?->recipient_name ?? '-' }}</p>
                            <p class="text-xs text-slate-500">{{ number_format((int) ($topRecipient?->total ?? 0), 0, ',', '.') }} unit</p>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-slate-200">
                        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                            <h3 class="text-sm font-semibold text-slate-900">Riwayat Pengambilan</h3>
                            <span class="text-xs text-slate-500">{{ $usageMovements->total() }} transaksi</span>
                        </div>
                        <div class="table-scroll hidden xl:block">
                            <table class="w-full min-w-[920px] text-left text-sm">
                                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-4 py-2.5">Tanggal</th>
                                        <th class="px-4 py-2.5">Barang</th>
                                        <th class="px-4 py-2.5 text-right">Jumlah</th>
                                        <th class="px-4 py-2.5">Pengambil</th>
                                        <th class="px-4 py-2.5">Keperluan</th>
                                        <th class="px-4 py-2.5">Dicatat</th>
                                        <th class="px-4 py-2.5">Bukti</th>
                                        <th class="px-4 py-2.5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse ($usageMovements as $movement)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }}</td>
                                            <td class="px-4 py-2.5"><p class="font-medium text-slate-900">{{ $movement->item?->name ?? 'Barang dihapus' }}</p><p class="text-xs text-slate-500">{{ $movement->item?->category ?: 'Tanpa kategori' }}</p></td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-right font-semibold tabular-nums text-rose-600">-{{ number_format($movement->quantity, 0, ',', '.') }}</td>
                                            <td class="px-4 py-2.5 text-sm text-slate-700">
                                                <p class="font-medium text-slate-900">{{ $movement->recipient_name ?: '—' }}</p>
                                                @if ($movement->department_name)
                                                    <p class="text-xs text-slate-500">{{ $movement->department_name }}</p>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2.5 text-xs text-slate-600">{{ $movement->purpose ?: ($movement->notes ?: '—') }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-500">{{ $movement->user?->name ?? ($movement->source === \App\Models\AtkStockMovement::SOURCE_INTERNAL_FORM ? 'Internal' : 'Sistem') }}</td>
                                            <td class="px-4 py-2.5">@if ($movement->photo)<button type="button" @click="$dispatch('atk-photo-open', { url: '{{ route('app.atk.usage-photo', $movement) }}' })" class="text-xs font-semibold text-blue-700 hover:underline">Lihat Foto</button>@else<span class="text-xs text-slate-500">—</span>@endif</td>
                                            <td class="px-4 py-2.5 text-right">
                                                @can('delete_atk')
                                                    <button type="button" wire:click="deleteMovement('{{ $movement->id }}')" wire:confirm="Hapus riwayat pengambilan ini? Stok {{ number_format($movement->quantity, 0, ',', '.') }} {{ $movement->item?->unit }} akan dikembalikan." class="rounded-lg p-1.5 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus riwayat pengambilan" aria-label="Hapus riwayat pengambilan {{ $movement->item?->name ?? '' }}">
                                                        <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                    </button>
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada pengambilan pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="divide-y divide-slate-100 xl:hidden">
                            @forelse ($usageMovements as $movement)
                                <div class="space-y-2 px-4 py-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0"><p class="truncate text-sm font-semibold text-slate-900">{{ $movement->item?->name ?? 'Barang dihapus' }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }} · {{ $movement->recipient_name ?: 'Tanpa nama' }}</p>@if ($movement->department_name)<p class="mt-0.5 text-xs text-slate-500">{{ $movement->department_name }}</p>@endif</div>
                                        <div class="flex shrink-0 items-center gap-1">
                                            <span class="shrink-0 rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-600">-{{ number_format($movement->quantity, 0, ',', '.') }}</span>
                                            @can('delete_atk')
                                                <button type="button" wire:click="deleteMovement('{{ $movement->id }}')" wire:confirm="Hapus riwayat pengambilan ini? Stok {{ number_format($movement->quantity, 0, ',', '.') }} akan dikembalikan." class="rounded-lg p-1.5 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus riwayat pengambilan" aria-label="Hapus riwayat pengambilan {{ $movement->item?->name ?? '' }}">
                                                    <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                </button>
                                            @endcan
                                        </div>
                                    </div>
                                    @if ($movement->purpose)<p class="text-xs text-slate-600">Keperluan: {{ $movement->purpose }}</p>@endif
                                    @if ($movement->photo)<button type="button" @click="$dispatch('atk-photo-open', { url: '{{ route('app.atk.usage-photo', $movement) }}' })" class="text-xs font-semibold text-blue-700 hover:underline">Lihat bukti foto</button>@endif
                                </div>
                            @empty
                                <p class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada pengambilan pada periode ini.</p>
                            @endforelse
                        </div>
                        @if ($usageMovements->hasPages())
                            <div class="md:col-span-2 border-t border-slate-100 px-4 py-3"><x-table-pagination :paginator="$usageMovements" /></div>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap justify-end gap-2 border-t border-slate-200 bg-slate-50/60 px-5 py-3">
                    <a href="{{ route('export.atk-pickups', array_filter(['start_date' => $reportFrom, 'end_date' => $reportTo, 'q' => $reportQ])) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-800 transition hover:bg-blue-100">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5z"/></svg>
                        Print
                    </a>
                    <button type="button" wire:click="closeReport" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Tutup</button>
                </div>
            </div>
        </div>
    @endif

    @if ($stockReportOpen)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/45 p-0 backdrop-blur-sm sm:items-center sm:p-4" wire:click.self="closeStockReport" x-data @keydown.escape.window="$wire.closeStockReport()">
            <div class="flex max-h-[94dvh] w-full max-w-6xl flex-col overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-2xl sm:max-h-[92dvh] sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-emerald-700">Laporan</p>
                        <h2 class="mt-0.5 text-lg font-semibold text-slate-900">Laporan Stok ATK</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Rekap persediaan barang, nilai stok, dan barang yang perlu perhatian.</p>
                    </div>
                    <button type="button" wire:click="closeStockReport" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup laporan stok">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="min-h-0 flex-1 space-y-4 overflow-y-auto px-5 py-5">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-3">
                        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_180px_160px_auto] xl:items-end">
                            <div>
                                <label for="stock-report-q" class="mb-1.5 block text-xs font-semibold text-slate-600">Cari</label>
                                <input id="stock-report-q" type="search" wire:model.live.debounce.300ms="stockReportQ" placeholder="Nama barang, barcode, kategori…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none placeholder:text-slate-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            </div>
                            <div>
                                <label for="stock-report-category" class="mb-1.5 block text-xs font-semibold text-slate-600">Kategori</label>
                                <select id="stock-report-category" wire:model.live="stockReportCategory" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                    <option value="">Semua kategori</option>
                                    @foreach ($stockReportCategories as $categoryOption)
                                        <option value="{{ $categoryOption }}">{{ $categoryOption }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="stock-report-status" class="mb-1.5 block text-xs font-semibold text-slate-600">Status Stok</label>
                                <select id="stock-report-status" wire:model.live="stockReportStatus" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                    <option value="">Semua status</option>
                                    <option value="safe">Aman</option>
                                    <option value="low">Menipis</option>
                                    <option value="out">Habis</option>
                                </select>
                            </div>
                            <button type="button" wire:click="resetStockReportFilters" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Jenis Barang</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums text-slate-900">{{ number_format($stockReportStats['items_total'], 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Total Unit</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums text-blue-700">{{ number_format($stockReportStats['stock_total'], 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Nilai Persediaan</p>
                            <p class="mt-1 break-words text-lg font-semibold tabular-nums text-emerald-700 sm:text-xl">Rp {{ number_format($stockReportStats['stock_value'], 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Perlu Perhatian</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums {{ ($stockReportStats['low_count'] + $stockReportStats['out_count']) > 0 ? 'text-amber-700' : 'text-slate-900' }}">{{ number_format($stockReportStats['low_count'] + $stockReportStats['out_count'], 0, ',', '.') }}</p>
                            <p class="text-[11px] text-slate-500">{{ $stockReportStats['low_count'] }} menipis · {{ $stockReportStats['out_count'] }} habis</p>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-slate-200">
                        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                            <h3 class="text-sm font-semibold text-slate-900">Daftar Stok</h3>
                            <span class="text-xs text-slate-500">{{ $stockReportItems->total() }} barang</span>
                        </div>
                        <div class="table-scroll hidden xl:block">
                            <table class="w-full min-w-[900px] text-left text-sm">
                                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-4 py-2.5">Barang</th>
                                        <th class="px-4 py-2.5">Kategori</th>
                                        <th class="px-4 py-2.5 text-right">Stok</th>
                                        <th class="px-4 py-2.5 text-right">Min.</th>
                                        <th class="px-4 py-2.5">Status</th>
                                        <th class="px-4 py-2.5 text-right">Harga</th>
                                        <th class="px-4 py-2.5 text-right">Nilai Stok</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse ($stockReportItems as $item)
                                        @php
                                            $isOut = (int) $item->stock <= 0;
                                            $isLow = ! $isOut && $item->isLowStock($lowStockThreshold);
                                        @endphp
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="px-4 py-2.5">
                                                <p class="font-medium text-slate-900">{{ $item->name }}</p>
                                                <p class="text-xs text-slate-500">{{ $item->barcode ?: 'Tanpa barcode' }}</p>
                                            </td>
                                            <td class="px-4 py-2.5 text-xs text-slate-600">{{ $item->category ?: '—' }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-right font-semibold tabular-nums {{ $isOut ? 'text-rose-600' : ($isLow ? 'text-amber-700' : 'text-slate-900') }}">{{ number_format((int) $item->stock, 0, ',', '.') }} {{ $item->unit }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-right text-xs tabular-nums text-slate-500">{{ number_format((int) $item->min_stock, 0, ',', '.') }}</td>
                                            <td class="px-4 py-2.5"><span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $isOut ? 'bg-rose-50 text-rose-700' : ($isLow ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">{{ $isOut ? 'Habis' : ($isLow ? 'Menipis' : 'Aman') }}</span></td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-right text-xs tabular-nums text-slate-600">Rp {{ number_format((float) $item->price, 0, ',', '.') }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-right text-xs font-semibold tabular-nums text-slate-800">Rp {{ number_format((float) $item->price * (int) $item->stock, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada barang sesuai filter.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="divide-y divide-slate-100 xl:hidden">
                            @forelse ($stockReportItems as $item)
                                @php
                                    $isOut = (int) $item->stock <= 0;
                                    $isLow = ! $isOut && $item->isLowStock($lowStockThreshold);
                                @endphp
                                <div class="space-y-1.5 px-4 py-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-900">{{ $item->name }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">{{ $item->barcode ?: 'Tanpa barcode' }} · {{ $item->category ?: 'Tanpa kategori' }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold {{ $isOut ? 'bg-rose-50 text-rose-700' : ($isLow ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">{{ $isOut ? 'Habis' : ($isLow ? 'Menipis' : 'Aman') }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600">Stok {{ number_format((int) $item->stock, 0, ',', '.') }} {{ $item->unit }} · min. {{ number_format((int) $item->min_stock, 0, ',', '.') }}</p>
                                    <p class="text-xs font-semibold text-slate-700">Nilai: Rp {{ number_format((float) $item->price * (int) $item->stock, 0, ',', '.') }}</p>
                                </div>
                            @empty
                                <p class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada barang sesuai filter.</p>
                            @endforelse
                        </div>
                        @if ($stockReportItems->hasPages())
                            <div class="border-t border-slate-100 px-4 py-3"><x-table-pagination :paginator="$stockReportItems" /></div>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap justify-end gap-2 border-t border-slate-200 bg-slate-50/60 px-5 py-3">
                    <a href="{{ route('export.atk-stock', array_filter(['q' => $stockReportQ, 'category' => $stockReportCategory, 'status' => $stockReportStatus])) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-100">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5z"/></svg>
                        Print
                    </a>
                    <button type="button" wire:click="closeStockReport" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Tutup</button>
                </div>
            </div>
        </div>
    @endif

    @if ($inReportOpen)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/45 p-0 backdrop-blur-sm sm:items-center sm:p-4" wire:click.self="closeInReport" x-data @keydown.escape.window="$wire.closeInReport()">
            <div class="flex max-h-[94dvh] w-full max-w-6xl flex-col overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-2xl sm:max-h-[92dvh] sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-emerald-700">Laporan</p>
                        <h2 class="mt-0.5 text-lg font-semibold text-slate-900">Laporan Riwayat Stok Masuk</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Analisa transaksi barang masuk berdasarkan tanggal, barang, dan sisa batch FIFO.</p>
                    </div>
                    <button type="button" wire:click="closeInReport" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup laporan stok masuk">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="min-h-0 flex-1 space-y-4 overflow-y-auto px-5 py-5">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-3">
                        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[150px_150px_minmax(0,1fr)_auto] xl:items-end">
                            <div>
                                <label for="in-report-from" class="mb-1.5 block text-xs font-semibold text-slate-600">Dari Tanggal</label>
                                <input id="in-report-from" type="date" wire:model.live.debounce.400ms="inReportFrom" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            </div>
                            <div>
                                <label for="in-report-to" class="mb-1.5 block text-xs font-semibold text-slate-600">Sampai Tanggal</label>
                                <input id="in-report-to" type="date" wire:model.live.debounce.400ms="inReportTo" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            </div>
                            <div>
                                <label for="in-report-q" class="mb-1.5 block text-xs font-semibold text-slate-600">Cari</label>
                                <input id="in-report-q" type="search" wire:model.live.debounce.300ms="inReportQ" placeholder="Barang, barcode, kategori, catatan…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none placeholder:text-slate-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            </div>
                            <button type="button" wire:click="resetInReportFilters" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Transaksi</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums text-slate-900">{{ number_format($inReportSummary['transactions'], 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Total Unit Masuk</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums text-emerald-700">{{ number_format($inReportSummary['units'], 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Jenis Barang</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums text-blue-700">{{ number_format($inReportSummary['items'], 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Batch Masih Ada</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums text-amber-700">{{ number_format($inReportSummary['active_lots'], 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-slate-200">
                        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                            <h3 class="text-sm font-semibold text-slate-900">Riwayat Stok Masuk</h3>
                            <span class="text-xs text-slate-500">{{ $inReportMovements->total() }} transaksi</span>
                        </div>
                        <div class="table-scroll hidden xl:block">
                            <table class="w-full min-w-[920px] text-left text-sm">
                                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-4 py-2.5">Tanggal</th>
                                        <th class="px-4 py-2.5">Barang</th>
                                        <th class="px-4 py-2.5 text-right">Masuk</th>
                                        <th class="px-4 py-2.5 text-right">Sisa Batch</th>
                                        <th class="px-4 py-2.5">Catatan</th>
                                        <th class="px-4 py-2.5">Dicatat</th>
                                        <th class="px-4 py-2.5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse ($inReportMovements as $movement)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }}</td>
                                            <td class="px-4 py-2.5">
                                                <p class="font-medium text-slate-900">{{ $movement->item?->name ?? 'Barang dihapus' }}</p>
                                                <p class="text-xs text-slate-500">{{ $movement->item?->category ?: 'Tanpa kategori' }}@if ($movement->item?->barcode) · {{ $movement->item->barcode }}@endif</p>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-right font-semibold tabular-nums text-emerald-700">+{{ number_format($movement->quantity, 0, ',', '.') }} {{ $movement->item?->unit }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-right text-xs tabular-nums {{ $movement->lot && (int) $movement->lot->remaining > 0 ? 'font-semibold text-amber-700' : 'text-slate-500' }}">{{ $movement->lot ? number_format((int) $movement->lot->remaining, 0, ',', '.') : '—' }}</td>
                                            <td class="px-4 py-2.5 text-xs text-slate-600">{{ $movement->notes ?: '—' }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-500">{{ $movement->user?->name ?? ($movement->source === \App\Models\AtkStockMovement::SOURCE_INTERNAL_FORM ? 'Internal' : 'Sistem') }}</td>
                                            <td class="px-4 py-2.5 text-right">
                                                @can('delete_atk')
                                                    <button type="button" wire:click="deleteMovement('{{ $movement->id }}')" wire:confirm="Hapus riwayat stok masuk ini? Stok akan dikurangi {{ number_format($movement->quantity, 0, ',', '.') }} {{ $movement->item?->unit }}." class="rounded-lg p-1.5 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus riwayat stok masuk" aria-label="Hapus riwayat stok masuk {{ $movement->item?->name ?? '' }}">
                                                        <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                    </button>
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada stok masuk pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="divide-y divide-slate-100 xl:hidden">
                            @forelse ($inReportMovements as $movement)
                                <div class="space-y-1.5 px-4 py-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-900">{{ $movement->item?->name ?? 'Barang dihapus' }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }} · {{ $movement->item?->category ?: 'Tanpa kategori' }}</p>
                                        </div>
                                        <div class="flex shrink-0 items-center gap-1">
                                            <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700">+{{ number_format($movement->quantity, 0, ',', '.') }}</span>
                                            @can('delete_atk')
                                                <button type="button" wire:click="deleteMovement('{{ $movement->id }}')" wire:confirm="Hapus riwayat stok masuk ini? Stok akan dikurangi {{ number_format($movement->quantity, 0, ',', '.') }}." class="rounded-lg p-1.5 text-slate-400 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus riwayat stok masuk" aria-label="Hapus riwayat stok masuk {{ $movement->item?->name ?? '' }}">
                                                    <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                                </button>
                                            @endcan
                                        </div>
                                    </div>
                                    @if ($movement->lot)
                                        <p class="text-xs text-amber-700">Sisa batch FIFO: {{ number_format((int) $movement->lot->remaining, 0, ',', '.') }}</p>
                                    @endif
                                    @if ($movement->notes)
                                        <p class="text-xs text-slate-600">Catatan: {{ $movement->notes }}</p>
                                    @endif
                                </div>
                            @empty
                                <p class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada stok masuk pada periode ini.</p>
                            @endforelse
                        </div>
                        @if ($inReportMovements->hasPages())
                            <div class="border-t border-slate-100 px-4 py-3"><x-table-pagination :paginator="$inReportMovements" /></div>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap justify-end gap-2 border-t border-slate-200 bg-slate-50/60 px-5 py-3">
                    <a href="{{ route('export.atk-stock-in', array_filter(['start_date' => $inReportFrom, 'end_date' => $inReportTo, 'q' => $inReportQ])) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-100">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5z"/></svg>
                        Print
                    </a>
                    <button type="button" wire:click="closeInReport" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Tutup</button>
                </div>
            </div>
        </div>
    @endif

<div x-cloak x-show="photoUrl" @click.self="photoUrl = null" class="fixed inset-0 z-[80] flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Bukti foto pengambilan">
    <div class="w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-4 py-3">
            <p class="text-sm font-semibold text-slate-900">Bukti Foto Pengambilan</p>
            <button type="button" @click="photoUrl = null" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup foto">
                <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="max-h-[75dvh] overflow-auto bg-slate-50 p-3">
            <img x-bind:src="photoUrl" alt="Bukti foto pengambilan ATK" class="mx-auto max-h-[70dvh] w-auto rounded-xl object-contain shadow-sm">
        </div>
    </div>
</div>
</div>

<script>
    function atkPosScanner() {
        return {
            cameraActive: false,
            busy: false,
            cameraError: null,
            lastScanned: null,
            scanner: null,
            lastScanCode: null,
            lastScanAt: 0,
            processing: false,

            init() {
                if (window.assetaAtkPosCleanup) {
                    try {
                        window.assetaAtkPosCleanup();
                    } catch (error) {
                        // Previous scanner already cleaned up.
                    }
                }

                const stop = () => this.stopCamera();

                window.addEventListener('atk-pos-closed', stop);
                window.addEventListener('beforeunload', stop);

                window.assetaAtkPosCleanup = () => {
                    window.removeEventListener('atk-pos-closed', stop);
                    window.removeEventListener('beforeunload', stop);
                    this.stopCamera();
                };
            },

            async loadLibrary() {
                if (window.Html5Qrcode) {
                    return;
                }

                await new Promise((resolve, reject) => {
                    const script = document.createElement('script');
                    script.src = @js(asset('js/html5-qrcode.min.js'));
                    script.onload = resolve;
                    script.onerror = () => reject(new Error('Gagal memuat pustaka scanner.'));
                    document.head.appendChild(script);
                });
            },

            async startCamera() {
                this.cameraError = null;
                this.busy = true;

                try {
                    if (! navigator.mediaDevices || ! navigator.mediaDevices.getUserMedia) {
                        throw new Error('Kamera memerlukan koneksi aman (HTTPS) dan browser yang mendukung.');
                    }

                    document.activeElement?.blur();
                    document.getElementById('usage-scan')?.blur();

                    await this.loadLibrary();

                    this.cameraActive = true;
                    await new Promise((resolve) => setTimeout(resolve, 150));

                    this.scanner = new window.Html5Qrcode('atk-pos-camera');

                    await this.scanner.start(
                        { facingMode: 'environment' },
                        {
                            fps: 10,
                            qrbox: (width, height) => {
                                const edge = Math.floor(Math.min(width, height) * 0.7);
                                return { width: edge, height: Math.max(120, edge) };
                            },
                            showTorchButtonIfSupported: false,
                        },
                        (decodedText) => this.handleDecoded(decodedText),
                        () => {},
                    );
                } catch (error) {
                    this.cameraActive = false;
                    this.cameraError = error?.name === 'NotAllowedError'
                        ? 'Izin kamera ditolak. Silakan izinkan akses kamera di pengaturan browser.'
                        : error?.name === 'NotFoundError'
                            ? 'Kamera tidak ditemukan di perangkat ini.'
                            : 'Gagal mengakses kamera: ' + (error?.message || error);
                } finally {
                    this.busy = false;
                }
            },

            async handleDecoded(decodedText) {
                const value = String(decodedText || '').trim();

                if (value === '' || this.processing) {
                    return;
                }

                this.processing = true;
                this.cameraError = null;
                this.lastScanned = value;

                try {
                    await this.$wire.set('scanCode', value, false);
                    await this.$wire.addScan();
                } catch (error) {
                    this.cameraError = 'Gagal menambahkan barang. Coba scan ulang.';
                } finally {
                    this.processing = false;
                    await this.stopCamera();
                }
            },

            async stopCamera() {
                try {
                    if (this.scanner) {
                        await this.scanner.stop();
                        this.scanner.clear();
                    }
                } catch (error) {
                    // Scanner may already be stopped.
                } finally {
                    this.scanner = null;
                    this.cameraActive = false;
                }
            },
        };
    }
</script>
