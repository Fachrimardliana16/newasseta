<div x-data="{ filtersOpen: false }" class="space-y-5">
    @php
        $activeFilters = collect([$q, $fuel_type, $vehicle, $vehicle_type, $start_date, $end_date])->filter(fn ($value) => trim((string) $value) !== '')->count();
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Transaksi BBM</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Pemakaian BBM, status BON/Selesai, verifikasi SPJ.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <p class="mr-1 text-xs text-slate-500">{{ $transactions->total() }} transaksi</p>
            <button type="button" @click="filtersOpen = !filtersOpen" :aria-expanded="filtersOpen.toString()" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M6 12h12M10 19h4"/></svg>
                Filter
                @if ($activeFilters > 0)
                    <span class="rounded-full bg-blue-900 px-1.5 py-0.5 text-xs font-semibold text-white">{{ $activeFilters }}</span>
                @endif
            </button>
            @can('view_any_fuel::transaction')
            <x-report-download-modal
                title="Laporan Transaksi BBM"
                description="Pilih laporan dan filter transaksi yang ingin dicetak."
                :reports="[
                    'transactions' => [
                        'label' => 'Laporan Transaksi',
                        'route' => route('app.fuel.reports.transactions'),
                        'help' => 'Daftar transaksi pemakaian BBM sesuai jenis BBM, kendaraan, dan periode.',
                    ],
                    'cash-book' => [
                        'label' => 'Buku Kas',
                        'route' => route('app.fuel.reports.cash-book'),
                        'help' => 'Mutasi deposit dan pemakaian BBM dengan saldo berjalan per jenis BBM.',
                    ],
                ]"
                :fields="[
                    [
                        'name' => 'fuel_type',
                        'label' => 'Jenis BBM',
                        'type' => 'select',
                        'value' => $fuel_type,
                        'placeholder' => 'Semua jenis BBM',
                        'options' => $fuelTypes->pluck('name', 'id')->all(),
                    ],
                    [
                        'name' => 'vehicle',
                        'label' => 'Kendaraan',
                        'type' => 'select',
                        'value' => $vehicle,
                        'placeholder' => 'Semua kendaraan',
                        'options' => $vehicles->pluck('license_plate', 'id')->all(),
                    ],
                    ['name' => 'start_date', 'label' => 'Dari Tanggal', 'type' => 'date', 'value' => $start_date],
                    ['name' => 'end_date', 'label' => 'Sampai Tanggal', 'type' => 'date', 'value' => $end_date],
                ]"
            />
            @endcan
            @can('create_fuel::transaction')
                <a href="{{ route('app.fuel.transactions.create') }}" wire:navigate.hover class="hide-mobile-create inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    Tambah Data
                </a>
            @endcan
        </div>
    </div>

    @include('partials.low-balance-alerts', ['lowBalances' => $lowBalances])

    <div class="flex flex-wrap gap-1.5 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-sm">
        @foreach ([['value' => '', 'label' => 'Semua'], ['value' => 'bon', 'label' => 'BON'], ['value' => 'selesai', 'label' => 'Selesai']] as $tab)
            <button type="button" wire:click="$set('status', '{{ $tab['value'] }}')" @class([
                'inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-sm font-medium transition',
                'bg-blue-900 text-white shadow-sm' => $status === $tab['value'],
                'text-slate-600 hover:bg-slate-50' => $status !== $tab['value'],
            ])>
                {{ $tab['label'] }}
                @if ($tab['value'] === 'bon' && $bonCount > 0)
                    <span class="rounded-full px-1.5 py-0.5 text-xs font-semibold {{ $status === 'bon' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-700' }}">{{ number_format($bonCount, 0, ',', '.') }}</span>
                @endif
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Total Pemakaian</p>
            <p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format((float) ($stats->amount_total ?? 0), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500 sm:text-xs">{{ $activeFilters > 0 ? 'Sesuai filter' : 'Seluruh transaksi' }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Volume</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-emerald-700 sm:text-2xl">{{ number_format((float) ($stats->volume_total ?? 0), 2, ',', '.') }} <span class="text-sm font-medium">L</span></p>
            <p class="mt-0.5 text-xs text-slate-500 sm:text-xs">Total liter terpakai</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Jumlah Transaksi</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-slate-900 sm:text-2xl">{{ number_format((int) ($stats->transactions_count ?? 0), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500 sm:text-xs">Nota BBM tercatat</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Rata-rata</p>
            @php $avg = (int) ($stats->transactions_count ?? 0) > 0 ? (float) $stats->amount_total / (int) $stats->transactions_count : 0; @endphp
            <p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format($avg, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500 sm:text-xs">Per transaksi</p>
        </div>
        <button type="button" wire:click="$set('status', 'bon')" class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-left shadow-sm transition hover:border-amber-300 hover:bg-amber-100/60">
            <p class="text-xs font-medium uppercase tracking-wide text-amber-700 sm:text-xs">BON Belum SPJ</p>
            <p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-amber-900 sm:text-2xl">Rp {{ number_format($bonTotal, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-amber-700 sm:text-xs">{{ number_format($bonCount, 0, ',', '.') }} transaksi menunggu verifikasi</p>
        </button>
    </div>

    <div x-cloak x-show="filtersOpen" x-transition class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="mb-3 flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pencarian &amp; Filter</p>
            <button type="button" @click="filtersOpen = false" class="text-xs font-medium text-slate-500 hover:text-slate-700">Tutup</button>
        </div>
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-6">
            <div class="xl:col-span-2">
                <label for="trx-search" class="sr-only">Cari transaksi</label>
                <div class="relative">
                    <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    <input id="trx-search" type="search" wire:model.live.debounce.300ms="q" placeholder="Nomor, plat, pemilik, keterangan…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>
            <x-searchable-select
                model="fuel_type"
                :value="$fuel_type"
                :options="$fuelTypes->pluck('name', 'id')->all()"
                placeholder="Semua jenis BBM"
                live
            />
            <x-searchable-select
                model="vehicle_type"
                :value="$vehicle_type"
                :options="$vehicleTypes->pluck('name', 'id')->all()"
                placeholder="Semua jenis kendaraan"
                live
            />
            <x-searchable-select
                model="vehicle"
                :value="$vehicle"
                :options="$vehicles->pluck('license_plate', 'id')->all()"
                placeholder="Semua kendaraan"
                live
            />
            <input type="date" wire:model.live.debounce.400ms="start_date" aria-label="Dari tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
            <input type="date" wire:model.live.debounce.400ms="end_date" aria-label="Sampai tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
        </div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                <button type="button" wire:click="resetFilters" class="text-xs font-medium text-slate-500 hover:text-slate-800">Reset filter</button>
                @can('view_any_fuel::transaction')
                <a href="{{ route('app.fuel.transactions.archive') }}" wire:navigate class="text-xs font-medium text-slate-500 hover:text-slate-800">Arsip transaksi dihapus →</a>
                @endcan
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
        @can('delete_fuel::transaction')
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3">
            <p class="text-sm font-medium text-blue-900">{{ count($selected) }} transaksi dipilih</p>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-xl border border-blue-200 bg-white px-3 py-1.5 text-xs font-semibold text-blue-800 transition hover:bg-blue-50">Batal pilih</button>
                <button type="button" wire:click="requestBulkDelete" wire:loading.attr="disabled" class="rounded-xl bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-700">Hapus terpilih</button>
            </div>
        </div>
        @endcan
    @endif

    {{-- Mobile cards --}}
    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($transactions as $transaction)
            <article wire:key="trx-mobile-{{ $transaction->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start gap-2.5">
                    @can('delete_fuel::transaction')
                    <input type="checkbox" value="{{ $transaction->id }}" wire:model.live="selected" wire:loading.attr="disabled" aria-label="Pilih transaksi {{ $transaction->transaction_number }}" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                    @endcan
                    <div class="min-w-0 flex-1">
                        @can('view_fuel::transaction')
                        <a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate.hover class="block truncate text-sm font-semibold text-slate-900">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</a>
                        @else
                        <span class="block truncate text-sm font-semibold text-slate-900">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</span>
                        @endcan
                        <p class="mt-0.5 text-xs text-slate-500">{{ $transaction->usage_date?->translatedFormat('d M Y') }} · {{ $transaction->fuelType?->name }} · <span class="font-semibold {{ $transaction->isBon() ? 'text-amber-700' : 'text-emerald-700' }}">{{ $transaction->isBon() ? 'BON' : 'Selesai' }}{{ ! $transaction->isBon() && $transaction->verified_at === null ? ' (data lama)' : '' }}</span></p>
                        <p class="mt-2 truncate text-sm font-medium text-slate-800">{{ $transaction->license_plate }} <span class="font-normal text-slate-500">· {{ $transaction->owner }}</span></p>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</p>
                        <p class="mt-0.5 text-xs tabular-nums text-slate-500">{{ number_format((float) $transaction->volume, 2, ',', '.') }} L</p>
                    </div>
                </div>
                @can('view_fuel::transaction')
                <div class="mt-3 flex flex-wrap gap-1.5 border-t border-slate-100 pt-3">
                    @if ($transaction->fuel_receipt)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->fuel_receipt) }}" target="_blank" rel="noopener" class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">Struk (lama)</a>
                    @endif
                    @if ($transaction->invoice)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->invoice) }}" target="_blank" rel="noopener" class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">Form Permintaan (lama)</a>
                    @endif
                    @if ($transaction->spj_receipt)
                        <a href="{{ route('app.fuel.transactions.spj-document', [$transaction, 'receipt']) }}" target="_blank" rel="noopener" class="rounded-lg bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700">Nota SPJ</a>
                    @endif
                    @if ($transaction->spj_request_document)
                        <a href="{{ route('app.fuel.transactions.spj-document', [$transaction, 'request_document']) }}" target="_blank" rel="noopener" class="rounded-lg bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700">Form SPJ</a>
                    @endif
                </div>
                @endcan
                <div class="mt-3 flex gap-2">
                    @can('verify_fuel::transaction')
                        @if ($transaction->isBon())
                            <button type="button" wire:click="openVerify('{{ $transaction->id }}')" class="flex-1 rounded-xl bg-emerald-700 px-3 py-2 text-center text-xs font-semibold text-white shadow-sm">Verifikasi</button>
                        @endif
                    @endcan
                    @can('view_fuel::transaction')
                    <a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate.hover class="flex-1 rounded-xl bg-blue-50 px-3 py-2 text-center text-xs font-semibold text-blue-800">Detail</a>
                    @endcan
                    @can('update_fuel::transaction')
                        @if ($transaction->isBon())
                            <a href="{{ route('app.fuel.transactions.edit', $transaction) }}" wire:navigate.hover class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">Edit</a>
                        @endif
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

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll relative w-full">
            <table class="w-full min-w-[1050px] table-fixed divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        <th class="w-10 py-3.5 pl-6 pr-2">
                            @can('delete_fuel::transaction')
                            <label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih semua transaksi di halaman ini"></label>
                            @endcan
                        </th>
                        <th class="w-[150px] px-3 py-3.5">
                            <button type="button" wire:click="sortBy('transaction_number')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Nomor @if ($sort === 'transaction_number')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th class="w-[95px] px-3 py-3.5">
                            <button type="button" wire:click="sortBy('usage_date')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Tanggal @if ($sort === 'usage_date')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th class="w-[110px] px-3 py-3.5">Kendaraan</th>
                        <th class="w-[100px] px-3 py-3.5">BBM</th>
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
                                @can('delete_fuel::transaction')
                                <input type="checkbox" value="{{ $transaction->id }}" wire:model.live="selected" wire:loading.attr="disabled" class="mt-1 h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih transaksi {{ $transaction->transaction_number }}">
                                @endcan
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 align-top">
                                @can('view_fuel::transaction')
                                <a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate.hover class="font-medium text-slate-900 hover:text-blue-700">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</a>
                                @else
                                <span class="font-medium text-slate-900">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</span>
                                @endcan
                                <p class="mt-0.5 text-xs text-slate-500">{{ $transaction->user?->name ?? '-' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 align-top text-slate-600">{{ $transaction->usage_date?->translatedFormat('d M Y') }}</td>
                            <td class="px-3 py-4 align-top">
                                <p class="font-medium text-slate-800">{{ $transaction->license_plate }}</p>
                                <p class="mt-0.5 max-w-[11rem] truncate text-xs text-slate-500">{{ $transaction->owner }} · {{ $transaction->vehicle?->vehicleType?->name ?? '-' }}</p>
                            </td>
                            <td class="px-3 py-4 align-top">
                                <p class="text-slate-800">{{ $transaction->fuel?->name ?? '-' }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $transaction->fuelType?->name }}</p>
                                <p class="mt-0.5 text-xs font-semibold {{ $transaction->isBon() ? 'text-amber-700' : 'text-emerald-700' }}">{{ $transaction->isBon() ? 'BON' : 'Selesai' }}{{ ! $transaction->isBon() && $transaction->verified_at === null ? ' (data lama)' : '' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-right align-top">
                                <p class="font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</p>
                                <p class="mt-0.5 text-xs tabular-nums text-slate-500">{{ number_format((float) $transaction->volume, 2, ',', '.') }} L</p>
                            </td>
                            <td class="max-w-[14rem] px-3 py-4 align-top">
                                <p class="line-clamp-2 text-xs leading-relaxed text-slate-600" title="{{ $transaction->usage_description }}">{{ $transaction->usage_description }}</p>
                            </td>
                            <td class="px-3 py-4 text-center align-top">
                                <div class="flex items-center justify-center gap-1">
                                    @can('view_fuel::transaction')
                                    @if ($transaction->fuel_receipt)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->fuel_receipt) }}" target="_blank" rel="noopener" title="Lihat struk (dokumen lama)" aria-label="Lihat struk" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-600 transition hover:bg-blue-50 hover:text-blue-700">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                                        </a>
                                    @endif
                                    @if ($transaction->invoice)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($transaction->invoice) }}" target="_blank" rel="noopener" title="Lihat form permintaan (dokumen lama)" aria-label="Lihat form permintaan" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-600 transition hover:bg-blue-50 hover:text-blue-700">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                        </a>
                                    @endif
                                    @if ($transaction->spj_receipt)
                                        <a href="{{ route('app.fuel.transactions.spj-document', [$transaction, 'receipt']) }}" target="_blank" rel="noopener" title="Nota SPJ" aria-label="Nota SPJ" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 transition hover:bg-emerald-100">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                        </a>
                                    @endif
                                    @if ($transaction->spj_request_document)
                                        <a href="{{ route('app.fuel.transactions.spj-document', [$transaction, 'request_document']) }}" target="_blank" rel="noopener" title="Form permintaan SPJ" aria-label="Form permintaan SPJ" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 transition hover:bg-emerald-100">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 3h6m-6-6h3M6.75 3.75h10.5a1.5 1.5 0 011.5 1.5v13.5a1.5 1.5 0 01-1.5 1.5H6.75a1.5 1.5 0 01-1.5-1.5V5.25a1.5 1.5 0 011.5-1.5z"/></svg>
                                        </a>
                                    @endif
                                    @if (! $transaction->fuel_receipt && ! $transaction->invoice && ! $transaction->spj_receipt && ! $transaction->spj_request_document)
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                    @endcan
                                </div>
                            </td>
                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right align-top">
                                <div class="flex items-center justify-end gap-1">
                                    @can('verify_fuel::transaction')
                                        @if ($transaction->isBon())
                                            <button type="button" wire:click="openVerify('{{ $transaction->id }}')" title="Verifikasi SPJ" aria-label="Verifikasi SPJ" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700">
                                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
                                            </button>
                                        @endif
                                    @endcan
                                    @can('view_fuel::transaction')
                                    <a href="{{ route('app.fuel.reports.transaction-detail', $transaction) }}" target="_blank" rel="noopener" title="PDF transaksi" aria-label="PDF transaksi" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                    </a>
                                    <a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate.hover title="Detail" aria-label="Detail" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-blue-50 hover:text-blue-700">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </a>
                                    @endcan
                                    @can('update_fuel::transaction')
                                        @if ($transaction->isBon())
                                        <a href="{{ route('app.fuel.transactions.edit', $transaction) }}" wire:navigate.hover title="Edit" aria-label="Edit" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </a>
                                        @endif
                                    @endcan
                                    @can('delete_fuel::transaction')
                                        <button type="button" wire:click="requestDelete('{{ $transaction->id }}')" title="Hapus" aria-label="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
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
                        <label for="delete-reason" class="block text-sm font-medium text-slate-700">Alasan Penghapusan <span class="text-rose-600">*</span></label>
                        <textarea id="delete-reason" rows="3" wire:model="deleteReason" placeholder="Minimal 10 karakter…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20"></textarea>
                        @error('deleteReason') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="delete-password" class="block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-600">*</span></label>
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
                        <label for="bulk-reason" class="block text-sm font-medium text-slate-700">Alasan Penghapusan <span class="text-rose-600">*</span></label>
                        <textarea id="bulk-reason" rows="3" wire:model="bulkReason" placeholder="Minimal 10 karakter…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20"></textarea>
                        @error('bulkReason') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="bulk-password" class="block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-600">*</span></label>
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

    @if ($verifyingTransaction)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/40 backdrop-blur-sm sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="fuel-spj-modal-title" wire:click.self="cancelVerify">
            <div class="max-h-[92dvh] w-full max-w-lg overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="min-w-0">
                        <h2 id="fuel-spj-modal-title" class="text-sm font-semibold text-slate-900">Verifikasi SPJ BBM</h2>
                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $verifyingTransaction->transaction_number }} · {{ $verifyingTransaction->license_plate }}</p>
                        <p class="mt-0.5 text-sm font-semibold text-slate-900">Rp {{ number_format((float) $verifyingTransaction->amount, 0, ',', '.') }}</p>
                    </div>
                    <button type="button" wire:click="cancelVerify" class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="submitVerify" class="max-h-[75dvh] space-y-4 overflow-y-auto p-4">
                    <div>
                        <label for="fuel-spj-receipt" class="mb-1.5 block text-xs font-semibold text-slate-700">Foto Nota / Bukti / Struk <span class="text-rose-600">*</span></label>
                        @if ($spjReceipt)
                            <div class="mb-2 flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2">
                                <img src="{{ $spjReceipt->temporaryUrl() }}" alt="Pratinjau nota" class="h-14 w-14 rounded-lg object-cover">
                                <span class="min-w-0 flex-1 truncate text-xs text-slate-600">{{ $spjReceipt->getClientOriginalName() }}</span>
                                <button type="button" wire:click="$set('spjReceipt', null)" class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus nota">×</button>
                            </div>
                        @endif
                        <input id="fuel-spj-receipt" type="file" wire:model="spjReceipt" accept="image/jpeg,image/png,image/webp" class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        <div wire:loading wire:target="spjReceipt" class="mt-1 text-xs text-blue-700">Mengunggah…</div>
                        @error('spjReceipt') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="fuel-spj-request-document" class="mb-1.5 block text-xs font-semibold text-slate-700">Form Permintaan yang Disetujui <span class="text-rose-600">*</span></label>
                        <input id="fuel-spj-request-document" type="file" wire:model="spjRequestDocument" accept="application/pdf,image/jpeg,image/png,image/webp" class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        <div wire:loading wire:target="spjRequestDocument" class="mt-1 text-xs text-blue-700">Mengunggah…</div>
                        @error('spjRequestDocument') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="fuel-spj-note" class="mb-1.5 block text-xs font-semibold text-slate-700">Catatan Verifikasi</label>
                        <textarea id="fuel-spj-note" rows="2" wire:model="verificationNote" maxlength="1000" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" placeholder="Opsional…"></textarea>
                        @error('verificationNote') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" wire:click="cancelVerify" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="submitVerify" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800 disabled:opacity-60">Verifikasi &amp; Selesaikan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
