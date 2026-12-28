<div x-data="{ filtersOpen: false }" class="space-y-5">
    @php
        $activeFilters = collect([$q, $fuel_type, $start_date, $end_date])->filter(fn ($value) => trim((string) $value) !== '')->count();
        $totalBalance = (float) $latestByType->sum(fn ($balance) => (float) ($balance?->remaining_balance ?? 0));
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Saldo Bahan Bakar</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Deposit dan saldo berjalan per jenis BBM.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <p class="mr-1 text-xs text-slate-500">{{ $balances->total() }} deposit</p>
            <button type="button" @click="filtersOpen = !filtersOpen" :aria-expanded="filtersOpen.toString()" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M6 12h12M10 19h4"/></svg>
                Filter
                @if ($activeFilters > 0)
                    <span class="rounded-full bg-blue-900 px-1.5 py-0.5 text-xs font-semibold text-white">{{ $activeFilters }}</span>
                @endif
            </button>
            <x-report-download-modal
                title="Laporan Saldo Bahan Bakar"
                description="Pilih laporan, jenis BBM, dan periode yang ingin dicetak."
                :reports="[
                    'balances' => [
                        'label' => 'Laporan Saldo',
                        'route' => route('app.fuel.reports.balances'),
                        'help' => 'Daftar deposit beserta saldo terakhir per jenis BBM.',
                    ],
                    'balance-summary' => [
                        'label' => 'Rekapitulasi Saldo',
                        'route' => route('app.fuel.reports.balance-summary'),
                        'help' => 'Ringkasan saldo awal, deposit, pemakaian, dan saldo akhir.',
                    ],
                    'cash-book' => [
                        'label' => 'Buku Kas',
                        'route' => route('app.fuel.reports.cash-book'),
                        'help' => 'Mutasi debit, kredit, dan saldo berjalan untuk setiap jenis BBM.',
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
                        'full' => true,
                    ],
                    ['name' => 'start_date', 'label' => 'Dari Tanggal', 'type' => 'date', 'value' => $start_date],
                    ['name' => 'end_date', 'label' => 'Sampai Tanggal', 'type' => 'date', 'value' => $end_date],
                ]"
            />
            @can('create_fuel::balance')
                <a href="{{ route('app.fuel.balances.create') }}" wire:navigate.hover class="hide-mobile-create inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    Tambah Data
                </a>
            @endcan
        </div>
    </div>

    @include('partials.low-balance-alerts', ['lowBalances' => $lowBalances])

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">
            {{ $flashMessage }}
        </div>
    @endif

    @can('delete_fuel::balance')
        @if (count($selected) > 0)
            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                <span><strong>{{ count($selected) }}</strong> deposit dipilih</span>
                <div class="flex items-center gap-2">
                    <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">Batal pilih</button>
                    <button type="button" wire:click="bulkDelete" wire:loading.attr="disabled" wire:confirm="Hapus semua deposit yang dipilih? Saldo berikutnya akan dihitung ulang." class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus terpilih</button>
                </div>
            </div>
        @endif
    @endcan

    <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Saldo Aktif</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75"/></svg>
                </span>
            </div>
            <p class="mt-2 text-xl font-semibold tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format($totalBalance, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500">Saldo terakhir seluruh jenis BBM</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Deposit Terfilter</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                </span>
            </div>
            <p class="mt-2 text-xl font-semibold tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format((float) ($stats->deposits_total ?? 0), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500">{{ $activeFilters > 0 ? 'Sesuai filter aktif' : 'Seluruh deposit tercatat' }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Jumlah Deposit</p>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="mt-2 text-xl font-semibold tabular-nums text-slate-900 sm:text-2xl">{{ number_format((int) ($stats->deposits_count ?? 0), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500">Transaksi deposit BBM</p>
        </div>
    </div>

    <div x-cloak x-show="filtersOpen" x-transition class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="mb-3 flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pencarian &amp; Filter</p>
            <button type="button" @click="filtersOpen = false" class="text-xs font-medium text-slate-500 hover:text-slate-700">Tutup</button>
        </div>
        <p class="mb-3 text-xs text-slate-500">Filter jenis BBM dan tanggal juga diterapkan pada Laporan, Rekap, dan Buku Kas.</p>
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <div class="xl:col-span-2">
                <label for="balance-search" class="sr-only">Cari deposit</label>
                <div class="relative">
                    <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    <input id="balance-search" type="search" wire:model.live.debounce.300ms="q" placeholder="Cari jenis BBM atau petugas…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>
            <select wire:model.live="fuel_type" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                <option value="">Semua jenis BBM</option>
                @foreach ($fuelTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
            <div class="grid grid-cols-2 gap-2">
                <input type="date" wire:model.live.debounce.400ms="start_date" aria-label="Dari tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
                <input type="date" wire:model.live.debounce.400ms="end_date" aria-label="Sampai tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
            </div>
        </div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
            <button type="button" wire:click="resetFilters" class="text-xs font-medium text-slate-500 hover:text-slate-800">Reset filter</button>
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

    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($balances as $balance)
            <article wire:key="balance-mobile-{{ $balance->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    @can('delete_fuel::balance')
                        <input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $balance->id }}" @disabled($balance->transactions_count > 0) class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700 focus:ring-blue-500 disabled:opacity-40" aria-label="Pilih deposit {{ $balance->id }}">
                    @endcan
                    <div class="min-w-0">
                        <a href="{{ route('app.fuel.balances.show', $balance) }}" wire:navigate.hover class="block truncate text-sm font-semibold text-slate-900">{{ $balance->fuelType?->name ?? '-' }}</a>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $balance->date?->translatedFormat('d M Y') }}</p>
                    </div>
                    <span class="shrink-0 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">Rp {{ number_format((float) $balance->remaining_balance, 0, ',', '.') }}</span>
                </div>
                <dl class="mt-3 grid grid-cols-2 gap-3 border-t border-slate-100 pt-3 text-xs">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Deposit</dt>
                        <dd class="mt-0.5 font-medium tabular-nums text-slate-800">Rp {{ number_format((float) $balance->deposit_amount, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Terpakai</dt>
                        <dd class="mt-0.5 tabular-nums text-slate-700">{{ $balance->transactions_count }} transaksi</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Diinput</dt>
                        <dd class="mt-0.5 truncate text-slate-700">{{ $balance->user?->name ?? '-' }}</dd>
                    </div>
                </dl>
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('app.fuel.balances.show', $balance) }}" wire:navigate.hover class="flex-1 rounded-xl bg-blue-50 px-3 py-2 text-center text-xs font-semibold text-blue-800">Detail</a>
                    @can('update_fuel::balance')
                        <a href="{{ route('app.fuel.balances.edit', $balance) }}" wire:navigate.hover class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">Edit</a>
                    @endcan
                    @can('delete_fuel::balance')
                        <button type="button" wire:click="delete('{{ $balance->id }}')" wire:confirm="Hapus deposit ini? Saldo berikutnya akan dihitung ulang." @disabled($balance->transactions_count > 0) class="rounded-xl border border-rose-200 px-3 py-2 text-xs font-medium text-rose-600 disabled:cursor-not-allowed disabled:opacity-40">Hapus</button>
                    @endcan
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm">
                <p class="text-sm font-medium text-slate-900">Belum ada deposit</p>
                <p class="mt-1 text-xs text-slate-500">Tambahkan deposit pertama untuk memulai pencatatan BBM.</p>
            </div>
        @endforelse

        @if ($balances->hasPages())
            <div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <x-table-pagination :paginator="$balances" />
            </div>
        @endif
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll relative w-full">
            <table class="w-full min-w-[860px] table-fixed divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        @can('delete_fuel::balance')
                            <th class="w-10 py-3.5 pl-6 pr-2">
                                <label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih semua deposit di halaman ini"></label>
                            </th>
                        @endcan
                        <th class="w-[110px] py-3.5 {{ auth()->user()?->can('delete_fuel::balance') ? 'pl-2' : 'pl-6' }} pr-3">
                            <button type="button" wire:click="sortBy('date')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Tanggal @if ($sort === 'date')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th class="w-[110px] px-3 py-3.5">Jenis BBM</th>
                        <th class="w-[120px] px-3 py-3.5 text-right">
                            <button type="button" wire:click="sortBy('deposit_amount')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Deposit @if ($sort === 'deposit_amount')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th class="w-[120px] px-3 py-3.5 text-right">
                            <button type="button" wire:click="sortBy('remaining_balance')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Sisa Saldo @if ($sort === 'remaining_balance')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th class="w-[130px] px-3 py-3.5">Diinput Oleh</th>
                        <th class="w-[100px] px-3 py-3.5 text-center">Pemakaian</th>
                        <th class="w-[90px] py-3.5 pl-3 pr-6 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($balances as $balance)
                        <tr wire:key="balance-row-{{ $balance->id }}" class="transition hover:bg-slate-50/60">
                            @can('delete_fuel::balance')
                                <td class="py-4 pl-6 pr-2">
                                    <input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $balance->id }}" @disabled($balance->transactions_count > 0) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500 disabled:opacity-40" aria-label="Pilih deposit {{ $balance->id }}">
                                </td>
                            @endcan
                            <td class="whitespace-nowrap py-4 {{ auth()->user()?->can('delete_fuel::balance') ? 'pl-2' : 'pl-6' }} pr-3 text-slate-600">{{ $balance->date?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="px-3 py-4">
                                <a href="{{ route('app.fuel.balances.show', $balance) }}" wire:navigate.hover class="font-medium text-slate-900 hover:text-blue-700">{{ $balance->fuelType?->name ?? '-' }}</a>
                                <p class="mt-0.5 text-xs text-slate-500">Deposit #{{ $balance->id }}</p>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-right tabular-nums text-slate-700">Rp {{ number_format((float) $balance->deposit_amount, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-right font-semibold tabular-nums {{ (float) $balance->remaining_balance <= 0 ? 'text-rose-600' : 'text-slate-900' }}">Rp {{ number_format((float) $balance->remaining_balance, 0, ',', '.') }}</td>
                            <td class="px-3 py-4 text-slate-600">
                                <p class="max-w-[12rem] truncate">{{ $balance->user?->name ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $balance->created_at?->format('d M Y H:i') }}</p>
                            </td>
                            <td class="px-3 py-4 text-center">
                                <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium {{ $balance->transactions_count > 0 ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $balance->transactions_count }} trx
                                </span>
                            </td>
                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('app.fuel.balances.show', $balance) }}" wire:navigate.hover title="Detail" aria-label="Detail" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-blue-50 hover:text-blue-700">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </a>
                                    @can('update_fuel::balance')
                                        <a href="{{ route('app.fuel.balances.edit', $balance) }}" wire:navigate.hover title="Edit" aria-label="Edit" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </a>
                                    @endcan
                                    @can('delete_fuel::balance')
                                        <button type="button" wire:click="delete('{{ $balance->id }}')" wire:confirm="Hapus deposit ini? Saldo berikutnya akan dihitung ulang." title="Hapus" aria-label="Hapus" @disabled($balance->transactions_count > 0) class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-rose-50 hover:text-rose-600 disabled:cursor-not-allowed disabled:opacity-30">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">
                                <p class="text-sm font-medium text-slate-900">Belum ada deposit</p>
                                <p class="mt-1 text-xs text-slate-500">Tambahkan deposit pertama untuk memulai pencatatan BBM.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-table-pagination :paginator="$balances" />
    </div>
</div>
