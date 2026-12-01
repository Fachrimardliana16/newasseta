<div x-data="{ filtersOpen: false }" class="space-y-5">
    @php
        $activeFilters = collect([$q, $fuel_type, $vehicle, $vehicle_type, $start_date, $end_date])->filter(fn ($value) => trim((string) $value) !== '')->count();
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Transaksi BBM</h1>
            <p class="mt-1 text-sm text-slate-500">Pemakaian bahan bakar kendaraan, saldo, dan dokumen pendukung.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <p class="mr-1 text-xs text-slate-400">{{ $transactions->total() }} transaksi</p>
            <button type="button" @click="filtersOpen = !filtersOpen" :aria-expanded="filtersOpen.toString()" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M6 12h12M10 19h4"/></svg>
                Filter
                @if ($activeFilters > 0)
                    <span class="rounded-full bg-blue-900 px-1.5 py-0.5 text-[10px] font-semibold text-white">{{ $activeFilters }}</span>
                @endif
            </button>
            <a href="{{ route('app.fuel.reports.transactions', array_filter(['q' => $q, 'fuel_type' => $fuel_type, 'vehicle' => $vehicle, 'vehicle_type' => $vehicle_type, 'start_date' => $start_date, 'end_date' => $end_date])) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                Laporan
            </a>
            <a href="{{ route('app.fuel.reports.cash-book', array_filter(['fuel_type' => $fuel_type, 'start_date' => $start_date, 'end_date' => $end_date])) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                Buku Kas
            </a>
            @can('create_fuel::transaction')
                <a href="{{ route('app.fuel.transactions.create') }}" wire:navigate.hover class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    Catat Transaksi
                </a>
            @endcan
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">{{ $flashMessage }}</div>
    @endif

    <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[10px] font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Total Pemakaian</p>
            <p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format((float) ($stats->amount_total ?? 0), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-[10px] text-slate-500 sm:text-xs">{{ $activeFilters > 0 ? 'Sesuai filter' : 'Seluruh transaksi' }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[10px] font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Volume</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-emerald-700 sm:text-2xl">{{ number_format((float) ($stats->volume_total ?? 0), 2, ',', '.') }} <span class="text-sm font-medium">L</span></p>
            <p class="mt-0.5 text-[10px] text-slate-500 sm:text-xs">Total liter terpakai</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[10px] font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Jumlah Transaksi</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-slate-900 sm:text-2xl">{{ number_format((int) ($stats->transactions_count ?? 0), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-[10px] text-slate-500 sm:text-xs">Nota BBM tercatat</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[10px] font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Rata-rata</p>
            @php $avg = (int) ($stats->transactions_count ?? 0) > 0 ? (float) $stats->amount_total / (int) $stats->transactions_count : 0; @endphp
            <p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format($avg, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-[10px] text-slate-500 sm:text-xs">Per transaksi</p>
        </div>
    </div>

    <div x-cloak x-show="filtersOpen" x-transition class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="mb-3 flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pencarian &amp; Filter</p>
            <button type="button" @click="filtersOpen = false" class="text-xs font-medium text-slate-400 hover:text-slate-700">Tutup</button>
        </div>
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-6">
            <div class="xl:col-span-2">
                <label for="trx-search" class="sr-only">Cari transaksi</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    <input id="trx-search" type="search" wire:model.live.debounce.300ms="q" placeholder="Nomor, plat, pemilik, keterangan…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>
            <select wire:model.live="fuel_type" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
                <option value="">Semua jenis BBM</option>
                @foreach ($fuelTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="vehicle_type" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
                <option value="">Semua jenis kendaraan</option>
                @foreach ($vehicleTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="vehicle" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
                <option value="">Semua kendaraan</option>
                @foreach ($vehicles as $item)
                    <option value="{{ $item->id }}">{{ $item->license_plate }}</option>
                @endforeach
            </select>
            <input type="date" wire:model.live="start_date" aria-label="Dari tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
            <input type="date" wire:model.live="end_date" aria-label="Sampai tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
        </div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                <button type="button" wire:click="resetFilters" class="text-xs font-medium text-slate-500 hover:text-slate-800">Reset filter</button>
                <a href="{{ route('app.fuel.transactions.archive') }}" wire:navigate class="text-xs font-medium text-slate-500 hover:text-slate-800">Arsip transaksi dihapus →</a>
            </div>
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span>Tampilkan</span>
                <select wire:model.live="perPage" class="w-20 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs">
                    @foreach ([10, 25, 50] as $size)
                        <option value="{{ $size }}">{{ $size }}</option>
                    @endforeach
                </select>
                <span>baris</span>
            </div>
        </div>
    </div>

    @if ($selected !== [])
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3">
            <p class="text-sm font-medium text-blue-900">{{ count($selected) }} transaksi dipilih</p>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="clearSelection" class="rounded-xl border border-blue-200 bg-white px-3 py-1.5 text-xs font-semibold text-blue-800 transition hover:bg-blue-50">Batal pilih</button>
                @can('delete_fuel::transaction')
                    <button type="button" wire:click="requestBulkDelete" class="rounded-xl bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-700">Hapus terpilih</button>
                @endcan
            </div>
        </div>
    @endif

    {{-- Mobile cards --}}
    <div class="grid gap-3 md:grid-cols-2 xl:hidden">
        @forelse ($transactions as $transaction)
            <article wire:key="trx-mobile-{{ $transaction->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start gap-2.5">
                    <input type="checkbox" value="{{ $transaction->id }}" wire:model.live="selected" aria-label="Pilih transaksi {{ $transaction->transaction_number }}" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate.hover class="block truncate text-sm font-semibold text-slate-900">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</a>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $transaction->usage_date?->translatedFormat('d M Y') }} · {{ $transaction->fuelType?->name }}</p>
                        <p class="mt-2 truncate text-sm font-medium text-slate-800">{{ $transaction->license_plate }} <span class="font-normal text-slate-500">· {{ $transaction->owner }}</span></p>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</p>
                        <p class="mt-0.5 text-[11px] tabular-nums text-slate-500">{{ number_format((float) $transaction->volume, 2, ',', '.') }} L</p>
                    </div>
                </div>
                <div class="mt-3 flex flex-wrap gap-1.5 border-t border-slate-100 pt-3">
                    @if ($transaction->fuel_receipt)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->fuel_receipt) }}" target="_blank" rel="noopener" class="rounded-lg bg-slate-100 px-2 py-1 text-[10px] font-medium text-slate-600">Struk</a>
                    @endif
                    @if ($transaction->invoice)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->invoice) }}" target="_blank" rel="noopener" class="rounded-lg bg-slate-100 px-2 py-1 text-[10px] font-medium text-slate-600">Form Permintaan</a>
                    @endif
                </div>
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate.hover class="flex-1 rounded-xl bg-blue-50 px-3 py-2 text-center text-xs font-semibold text-blue-800">Detail</a>
                    @can('update_fuel::transaction')
                        <a href="{{ route('app.fuel.transactions.edit', $transaction) }}" wire:navigate.hover class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">Edit</a>
                    @endcan
                    @can('delete_fuel::transaction')
                        <button type="button" wire:click="requestDelete('{{ $transaction->id }}')" class="rounded-xl border border-rose-200 px-3 py-2 text-xs font-medium text-rose-600">Hapus</button>
                    @endcan
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm">
                <p class="text-sm font-medium text-slate-900">Belum ada transaksi</p>
                <p class="mt-1 text-xs text-slate-500">Catat pemakaian BBM pertama lewat tombol Catat Transaksi.</p>
            </div>
        @endforelse

        @if ($transactions->hasPages())
            <div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <x-table-pagination :paginator="$transactions" />
            </div>
        @endif
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:block">
        <div class="relative w-full overflow-x-auto">
            <table class="w-full min-w-[1050px] divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        <th class="w-10 py-3.5 pl-6 pr-2">
                            <input type="checkbox" wire:click="toggleSelectPage" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih semua transaksi di halaman ini">
                        </th>
                        <th class="px-3 py-3.5">
                            <button type="button" wire:click="sortBy('transaction_number')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Nomor @if ($sort === 'transaction_number')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th class="px-3 py-3.5">
                            <button type="button" wire:click="sortBy('usage_date')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Tanggal @if ($sort === 'usage_date')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th class="px-3 py-3.5">Kendaraan</th>
                        <th class="px-3 py-3.5">BBM</th>
                        <th class="px-3 py-3.5 text-right">
                            <button type="button" wire:click="sortBy('amount')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Jumlah @if ($sort === 'amount')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th class="px-3 py-3.5">Keterangan</th>
                        <th class="px-3 py-3.5 text-center">Dokumen</th>
                        <th class="py-3.5 pl-3 pr-6 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($transactions as $transaction)
                        <tr wire:key="trx-row-{{ $transaction->id }}" class="transition hover:bg-slate-50/60">
                            <td class="py-4 pl-6 pr-2 align-top">
                                <input type="checkbox" value="{{ $transaction->id }}" wire:model.live="selected" class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih transaksi {{ $transaction->transaction_number }}">
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 align-top">
                                <a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate.hover class="font-medium text-slate-900 hover:text-blue-700">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</a>
                                <p class="mt-0.5 text-[11px] text-slate-400">{{ $transaction->user?->name ?? '-' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 align-top text-slate-600">{{ $transaction->usage_date?->translatedFormat('d M Y') }}</td>
                            <td class="px-3 py-4 align-top">
                                <p class="font-medium text-slate-800">{{ $transaction->license_plate }}</p>
                                <p class="mt-0.5 max-w-[11rem] truncate text-[11px] text-slate-500">{{ $transaction->owner }} · {{ $transaction->vehicle?->vehicleType?->name ?? '-' }}</p>
                            </td>
                            <td class="px-3 py-4 align-top">
                                <p class="text-slate-800">{{ $transaction->fuel?->name ?? '-' }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $transaction->fuelType?->name }}</p>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-right align-top">
                                <p class="font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</p>
                                <p class="mt-0.5 text-[11px] tabular-nums text-slate-500">{{ number_format((float) $transaction->volume, 2, ',', '.') }} L</p>
                            </td>
                            <td class="max-w-[14rem] px-3 py-4 align-top">
                                <p class="line-clamp-2 text-xs leading-relaxed text-slate-600" title="{{ $transaction->usage_description }}">{{ $transaction->usage_description }}</p>
                            </td>
                            <td class="px-3 py-4 text-center align-top">
                                <div class="flex items-center justify-center gap-1">
                                    @if ($transaction->fuel_receipt)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->fuel_receipt) }}" target="_blank" rel="noopener" title="Lihat struk" aria-label="Lihat struk" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-600 transition hover:bg-blue-50 hover:text-blue-700">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                                        </a>
                                    @endif
                                    @if ($transaction->invoice)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->invoice) }}" target="_blank" rel="noopener" title="Lihat form permintaan" aria-label="Lihat form permintaan" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-600 transition hover:bg-blue-50 hover:text-blue-700">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                        </a>
                                    @endif
                                    @if (! $transaction->fuel_receipt && ! $transaction->invoice)
                                        <span class="text-xs text-slate-300">—</span>
                                    @endif
                                </div>
                            </td>
                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right align-top">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('app.fuel.reports.transaction-detail', $transaction) }}" target="_blank" rel="noopener" title="PDF transaksi" aria-label="PDF transaksi" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                    </a>
                                    <a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate.hover title="Detail" aria-label="Detail" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-blue-50 hover:text-blue-700">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </a>
                                    @can('update_fuel::transaction')
                                        <a href="{{ route('app.fuel.transactions.edit', $transaction) }}" wire:navigate.hover title="Edit" aria-label="Edit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </a>
                                    @endcan
                                    @can('delete_fuel::transaction')
                                        <button type="button" wire:click="requestDelete('{{ $transaction->id }}')" title="Hapus" aria-label="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-16 text-center">
                                <p class="text-sm font-medium text-slate-900">Belum ada transaksi</p>
                                <p class="mt-1 text-xs text-slate-500">Catat pemakaian BBM pertama lewat tombol Catat Transaksi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-table-pagination :paginator="$transactions" />
    </div>

    @if ($deleteOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" role="dialog" aria-modal="true" aria-labelledby="delete-trx-title">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 id="delete-trx-title" class="text-lg font-semibold text-slate-900">Hapus Transaksi</h2>
                <p class="mt-1 text-sm text-slate-500">Transaksi <strong class="text-slate-700">{{ $deletingNumber }}</strong> akan diarsipkan dan saldo BBM dikembalikan.</p>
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

    @if ($bulkOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" role="dialog" aria-modal="true" aria-labelledby="bulk-trx-title">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 id="bulk-trx-title" class="text-lg font-semibold text-slate-900">Hapus {{ count($selected) }} Transaksi</h2>
                <p class="mt-1 text-sm text-slate-500">Semua transaksi terpilih akan diarsipkan dan saldo masing-masing dikembalikan.</p>
                <form wire:submit="confirmBulkDelete" class="mt-4 space-y-4">
                    <div>
                        <label for="bulk-reason" class="block text-sm font-medium text-slate-700">Alasan Penghapusan <span class="text-rose-500">*</span></label>
                        <textarea id="bulk-reason" rows="3" wire:model="bulkReason" placeholder="Minimal 10 karakter…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20"></textarea>
                        @error('bulkReason') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="bulk-password" class="block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-500">*</span></label>
                        <input id="bulk-password" type="password" wire:model="bulkPassword" autocomplete="current-password" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20">
                        @error('bulkPassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" wire:click="cancelBulkDelete" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="confirmBulkDelete" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 disabled:cursor-wait disabled:opacity-60">Hapus Semua</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
