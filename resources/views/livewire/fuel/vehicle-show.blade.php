<div class="space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <a href="{{ route('app.fuel.vehicles.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kendaraan BBM
            </a>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $vehicle->license_plate }}</h1>
                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $vehicle->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $vehicle->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            </div>
            <p class="mt-1 text-sm text-slate-500">{{ $vehicle->owner }} · {{ $vehicle->vehicleType?->name ?? '-' }} · {{ $vehicle->ownership_type }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('app.fuel.reports.vehicle-transactions', ['vehicle' => $vehicle, 'start_date' => $start_date, 'end_date' => $end_date]) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-white px-3.5 py-2 text-sm font-medium text-emerald-700 shadow-sm transition hover:bg-emerald-50">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                PDF Riwayat
            </a>
            @can('update_fuel::vehicle')
                <a href="{{ route('app.fuel.vehicles.edit', $vehicle) }}" wire:navigate.hover class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Edit</a>
            @endcan
            @can('create_fuel::transaction')
                <a href="{{ route('app.fuel.transactions.create') }}" wire:navigate.hover class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">Catat Transaksi</a>
            @endcan
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">{{ $flashMessage }}</div>
    @endif

    <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 sm:gap-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Transaksi</p>
                    <p class="mt-2 text-lg font-semibold tabular-nums text-slate-900 sm:text-2xl">{{ number_format((int) ($stats->transactions_count ?? 0), 0, ',', '.') }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Biaya</p>
                    <p class="mt-2 break-words text-base font-semibold leading-tight tabular-nums text-slate-900 sm:text-xl">Rp {{ number_format((float) ($stats->amount_total ?? 0), 0, ',', '.') }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Volume</p>
                    <p class="mt-2 text-lg font-semibold tabular-nums text-emerald-700 sm:text-2xl">{{ number_format((float) ($stats->volume_total ?? 0), 2, ',', '.') }} <span class="text-xs font-medium">L</span></p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Terakhir</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ $lastTransaction?->usage_date?->translatedFormat('d M Y') ?? '-' }}</p>
                    <p class="mt-0.5 text-xs text-slate-500">{{ $lastTransaction?->fuel?->name ?? 'Belum pernah' }}</p>
                </div>
            </div>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-end justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Riwayat Pemakaian BBM</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Semua transaksi kendaraan ini.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <input type="date" wire:model.live.debounce.400ms="start_date" aria-label="Dari tanggal" class="rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs shadow-sm outline-none focus:border-blue-500">
                        <span class="text-xs text-slate-500">s/d</span>
                        <input type="date" wire:model.live.debounce.400ms="end_date" aria-label="Sampai tanggal" class="rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs shadow-sm outline-none focus:border-blue-500">
                        @if ($start_date !== '' || $end_date !== '')
                            <button type="button" wire:click="resetFilters" class="text-xs font-medium text-slate-500 hover:text-slate-800">Reset</button>
                        @endif
                    </div>
                </div>
                <div class="grid gap-3 p-4 md:grid-cols-2 2xl:hidden">
                    @forelse ($transactions as $transaction)
                        <article wire:key="vehicle-trx-mobile-{{ $transaction->id }}" class="rounded-xl border border-slate-200 p-4">
                            <div class="flex items-start justify-between gap-3"><div class="min-w-0"><a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate class="block truncate text-sm font-semibold text-slate-900">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</a><p class="mt-0.5 text-xs text-slate-500">{{ $transaction->usage_date?->translatedFormat('d M Y') }} · {{ $transaction->fuel?->name }}</p></div><p class="shrink-0 text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</p></div>
                            <p class="mt-2 text-xs text-slate-600">{{ number_format((float) $transaction->volume, 2, ',', '.') }} L · {{ $transaction->usage_description }}</p>
                        </article>
                    @empty
                        <p class="col-span-full rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">Belum ada transaksi pada rentang ini.</p>
                    @endforelse
                    @if ($transactions->hasPages())<div class="md:col-span-2"><x-table-pagination :paginator="$transactions" /></div>@endif
                </div>
                <div class="table-scroll hidden xl:block">
                    <table class="w-full min-w-[760px] divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Nomor</th>
                                <th class="px-5 py-3">Tanggal</th>
                                <th class="px-5 py-3">BBM</th>
                                <th class="px-5 py-3 text-right">Jumlah</th>
                                <th class="px-5 py-3 text-right">Volume</th>
                                <th class="px-5 py-3">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($transactions as $transaction)
                                <tr wire:key="vehicle-trx-{{ $transaction->id }}" class="hover:bg-slate-50/60">
                                    <td class="px-5 py-3.5"><a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate class="font-medium text-slate-900 hover:text-blue-700">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</a></td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $transaction->usage_date?->translatedFormat('d M Y') }}</td>
                                    <td class="px-5 py-3.5"><p class="text-slate-800">{{ $transaction->fuel?->name }}</p><p class="text-xs text-slate-500">{{ $transaction->fuelType?->name }}</p></td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right font-medium tabular-nums text-slate-900">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-slate-600">{{ number_format((float) $transaction->volume, 2, ',', '.') }} L</td>
                                    <td class="max-w-[14rem] px-5 py-3.5"><p class="line-clamp-2 text-xs text-slate-600">{{ $transaction->usage_description }}</p></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada transaksi pada rentang ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($transactions->hasPages())
                    <x-table-pagination :paginator="$transactions" />
                @endif
            </section>
        </div>

        <aside class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Data Kendaraan</p>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Nomor</dt><dd class="text-right font-semibold tracking-wide text-slate-900">{{ $vehicle->license_plate }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Pemilik</dt><dd class="text-right font-medium text-slate-800">{{ $vehicle->owner }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Jenis</dt><dd class="text-right font-medium text-slate-800">{{ $vehicle->vehicleType?->name ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">BBM Utama</dt><dd class="text-right font-medium text-slate-800">{{ $vehicle->fuelType?->name ?? 'Semua jenis' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Merek</dt><dd class="text-right font-medium text-slate-800">{{ $vehicle->brand ?: '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Model</dt><dd class="text-right font-medium text-slate-800">{{ $vehicle->vehicle_model ?: '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Kepemilikan</dt><dd class="text-right font-medium text-slate-800">{{ $vehicle->ownership_type }}</dd></div>
                    @if ($vehicle->detail)
                        <div><dt class="text-slate-500">Detail</dt><dd class="mt-1 text-xs leading-relaxed text-slate-700">{{ $vehicle->detail }}</dd></div>
                    @endif
                </dl>
            </section>
            @can('delete_fuel::vehicle')
                <section class="rounded-2xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
                    <p class="text-xs font-semibold text-rose-800">Hapus kendaraan</p>
                    <p class="mt-1 text-xs leading-relaxed text-rose-700">Kendaraan dengan riwayat transaksi tidak dapat dihapus. Nonaktifkan untuk menyembunyikannya dari form.</p>
                    <button type="button" wire:click="delete" wire:confirm="Hapus kendaraan ini? Tindakan ini hanya berlaku bila belum ada transaksi." class="mt-3 rounded-xl border border-rose-300 bg-white px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus Kendaraan</button>
                </section>
            @endcan
        </aside>
    </div>
</div>
