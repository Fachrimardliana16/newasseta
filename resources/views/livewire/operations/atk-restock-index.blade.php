<div class="mx-auto max-w-[1400px] space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="flex min-w-0 items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-700 text-white shadow-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m0 0l-6.75-6.75M12 19.5l6.75-6.75"/></svg>
            </span>
            <div class="min-w-0">
                <a href="{{ route('app.atk') }}" wire:navigate class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-800">
                    <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Kembali ke Pengelolaan ATK
                </a>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Stock ATK</h1>
                <p class="hidden mt-0.5 text-sm text-slate-500 sm:block">Barang masuk dan riwayat stok.</p>
            </div>
        </div>

        <button type="button" wire:click="openReport" class="inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2.5 text-sm font-semibold text-blue-800 shadow-sm transition hover:bg-blue-100">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
            Laporan Pengambilan
        </button>
    </div>

    @if ($flashMessage !== '')
        <div class="flex items-start gap-2 rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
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
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Stock Hari Ini</p>
            <p class="mt-1.5 text-lg font-semibold tabular-nums text-emerald-700 sm:mt-2 sm:text-2xl">{{ number_format($stats['restocked_today'], 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">Transaksi masuk</p>
        </div>
    </div>

    <div class="grid gap-5 xl:grid-cols-[minmax(0,340px)_minmax(0,1fr)] xl:items-start">
        <section class="xl:sticky xl:top-24">
            <div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Form Stock</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Tambahkan stok masuk ke persediaan ATK.</p>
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
                        <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 px-3 py-2.5 text-xs text-emerald-900">
                            <div class="flex items-center justify-between gap-2">
                                <span>Stok saat ini</span>
                                <span class="font-semibold tabular-nums">{{ number_format($selectedItem->stock, 0, ',', '.') }} {{ $selectedItem->unit }}</span>
                            </div>
                            @if ($selectedItem->isLowStock($lowStockThreshold))
                                <p class="mt-1 font-medium text-amber-700">Stok menipis, segera tambah persediaan.</p>
                            @endif
                        </div>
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
                            <span wire:loading.remove wire:target="save">Simpan Stock</span>
                            <span wire:loading wire:target="save">Menyimpan…</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Riwayat Stock</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Transaksi stok masuk terbaru.</p>
                </div>
                <div class="flex w-full gap-2 sm:w-auto">
                    <div class="relative min-w-0 flex-1 sm:w-64">
                        <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                        <input type="search" wire:model.live.debounce.300ms="q" placeholder="Cari barang…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm outline-none placeholder:text-slate-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <button type="button" wire:click="resetFilters" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Reset</button>
                </div>
            </div>

            <div class="table-scroll hidden xl:block">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Barang</th>
                            <th class="px-5 py-3 text-right">Jumlah</th>
                            <th class="px-5 py-3">Catatan</th>
                            <th class="px-5 py-3">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($history as $movement)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-5 py-3 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }}</td>
                                <td class="px-5 py-3">
                                    <p class="font-medium text-slate-900">{{ $movement->item?->name ?? 'Barang dihapus' }}</p>
                                    <p class="text-xs text-slate-500">{{ $movement->item?->category ?: 'Tanpa kategori' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-right font-semibold tabular-nums text-emerald-700">+{{ number_format($movement->quantity, 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-xs text-slate-600">{{ $movement->notes ?: '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-xs text-slate-500">{{ $movement->user?->name ?? ($movement->source === \App\Models\AtkStockMovement::SOURCE_INTERNAL_FORM ? 'Internal' : 'Sistem') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada riwayat stock.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 xl:hidden">
                @forelse ($history as $movement)
                    <div class="space-y-2 px-4 py-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $movement->item?->name ?? 'Barang dihapus' }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }} · {{ $movement->user?->name ?? ($movement->source === \App\Models\AtkStockMovement::SOURCE_INTERNAL_FORM ? 'Internal' : 'Sistem') }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700">+{{ number_format($movement->quantity, 0, ',', '.') }}</span>
                        </div>
                        @if ($movement->notes)
                            <p class="text-xs text-slate-500">{{ $movement->notes }}</p>
                        @endif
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
    </div>
    @if ($reportOpen)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/45 p-0 backdrop-blur-sm sm:items-center sm:p-4" wire:click="closeReport" x-data @keydown.escape.window="$wire.closeReport()">
            <div class="flex max-h-[94dvh] w-full max-w-6xl flex-col overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-2xl sm:max-h-[92dvh] sm:rounded-2xl" wire:click.stop>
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
                                <input id="report-q" type="search" wire:model.live.debounce.300ms="reportQ" placeholder="Barang, pengambil, atau catatan…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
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
                            <table class="w-full min-w-[760px] text-left text-sm">
                                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-4 py-2.5">Tanggal</th>
                                        <th class="px-4 py-2.5">Barang</th>
                                        <th class="px-4 py-2.5 text-right">Jumlah</th>
                                        <th class="px-4 py-2.5">Pengambil</th>
                                        <th class="px-4 py-2.5">Dicatat</th>
                                        <th class="px-4 py-2.5">Bukti</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse ($usageMovements as $movement)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }}</td>
                                            <td class="px-4 py-2.5"><p class="font-medium text-slate-900">{{ $movement->item?->name ?? 'Barang dihapus' }}</p><p class="text-xs text-slate-500">{{ $movement->item?->category ?: 'Tanpa kategori' }}</p></td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-right font-semibold tabular-nums text-rose-600">-{{ number_format($movement->quantity, 0, ',', '.') }}</td>
                                            <td class="px-4 py-2.5 text-sm text-slate-700">{{ $movement->recipient_name ?: '—' }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-xs text-slate-500">{{ $movement->user?->name ?? ($movement->source === \App\Models\AtkStockMovement::SOURCE_INTERNAL_FORM ? 'Internal' : 'Sistem') }}</td>
                                            <td class="px-4 py-2.5">@if ($movement->photo)<a href="{{ route('app.atk.usage-photo', $movement) }}" target="_blank" rel="noopener" class="text-xs font-semibold text-blue-700 hover:underline">Lihat Foto</a>@else<span class="text-xs text-slate-500">—</span>@endif</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada pengambilan pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="divide-y divide-slate-100 xl:hidden">
                            @forelse ($usageMovements as $movement)
                                <div class="space-y-2 px-4 py-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0"><p class="truncate text-sm font-semibold text-slate-900">{{ $movement->item?->name ?? 'Barang dihapus' }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }} · {{ $movement->recipient_name ?: 'Tanpa nama' }}</p></div>
                                        <span class="shrink-0 rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-600">-{{ number_format($movement->quantity, 0, ',', '.') }}</span>
                                    </div>
                                    @if ($movement->photo)<a href="{{ route('app.atk.usage-photo', $movement) }}" target="_blank" rel="noopener" class="text-xs font-semibold text-blue-700">Lihat bukti foto</a>@endif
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

                <div class="flex justify-end border-t border-slate-200 bg-slate-50/60 px-5 py-3">
                    <button type="button" wire:click="closeReport" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>

