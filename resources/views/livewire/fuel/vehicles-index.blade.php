<div x-data="{ filtersOpen: false }" class="space-y-5">
    @php $activeFilters = collect([$q, $vehicle_type, $ownership, $active])->filter(fn ($value) => trim((string) $value) !== '')->count(); @endphp

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Kendaraan BBM</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Kendaraan inventaris dan pribadi pemakai BBM.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <p class="mr-1 text-xs text-slate-500">{{ $vehicles->total() }} kendaraan</p>
            <button type="button" @click="filtersOpen = !filtersOpen" :aria-expanded="filtersOpen.toString()" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M6 12h12M10 19h4"/></svg>
                Filter
                @if ($activeFilters > 0)<span class="rounded-full bg-blue-900 px-1.5 py-0.5 text-xs font-semibold text-white">{{ $activeFilters }}</span>@endif
            </button>
            @if (auth()->user()?->can('create_fuel::vehicle') && auth()->user()?->can('update_fuel::vehicle'))
                <button type="button" wire:click="openImport" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 7.5L12 3m0 0L7.5 7.5M12 3v13.5"/></svg>
                    Import Excel
                </button>
            @endif
            @can('create_fuel::vehicle')
                <a href="{{ route('app.fuel.vehicles.create') }}" wire:navigate.hover class="hide-mobile-create inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    Tambah Data
                </a>
            @endcan
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">{{ $flashMessage }}</div>
    @endif

    @can('delete_fuel::vehicle')
        @if (count($selected) > 0)
            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                <span><strong>{{ count($selected) }}</strong> kendaraan dipilih</span>
                <div class="flex items-center gap-2">
                    <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">Batal pilih</button>
                    <button type="button" wire:click="bulkDelete" wire:loading.attr="disabled" wire:confirm="Hapus semua kendaraan yang dipilih?" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus terpilih</button>
                </div>
            </div>
        @endif
    @endcan

    <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Total Kendaraan</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-slate-900 sm:text-2xl">{{ number_format((int) ($stats->total ?? 0), 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Aktif</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-emerald-700 sm:text-2xl">{{ number_format((int) ($stats->active_count ?? 0), 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Inventaris</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-blue-800 sm:text-2xl">{{ number_format((int) ($stats->inventory_count ?? 0), 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Pribadi</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-amber-700 sm:text-2xl">{{ number_format((int) ($stats->private_count ?? 0), 0, ',', '.') }}</p>
        </div>
    </div>

    <div x-cloak x-show="filtersOpen" x-transition class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="mb-3 flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pencarian &amp; Filter</p>
            <button type="button" @click="filtersOpen = false" class="text-xs font-medium text-slate-500 hover:text-slate-700">Tutup</button>
        </div>
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <div class="xl:col-span-2">
                <label for="vehicle-search" class="sr-only">Cari kendaraan</label>
                <div class="relative">
                    <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    <input id="vehicle-search" type="search" wire:model.live.debounce.300ms="q" placeholder="Cari plat, pemilik, merek…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>
            <select wire:model.live="vehicle_type" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
                <option value="">Semua jenis kendaraan</option>
                @foreach ($vehicleTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
            <div class="grid grid-cols-2 gap-2">
                <select wire:model.live="ownership" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
                    <option value="">Semua kepemilikan</option>
                    <option value="Inventaris">Inventaris</option>
                    <option value="Pribadi">Pribadi</option>
                </select>
                <select wire:model.live="active" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
                    <option value="">Semua status</option>
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
        </div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
            <button type="button" wire:click="resetFilters" class="text-xs font-medium text-slate-500 hover:text-slate-800">Reset filter</button>
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span>Tampilkan</span>
                <select wire:model.live="perPage" class="w-20 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs">
                    @foreach ([10, 25, 50] as $size)<option value="{{ $size }}">{{ $size }}</option>@endforeach
                </select>
                <span>baris</span>
            </div>
        </div>
    </div>

    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($vehicles as $vehicle)
            <article wire:key="vehicle-mobile-{{ $vehicle->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    @can('delete_fuel::vehicle')
                        <input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $vehicle->id }}" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih kendaraan {{ $vehicle->license_plate }}">
                    @endcan
                    <div class="min-w-0">
                        <a href="{{ route('app.fuel.vehicles.show', $vehicle) }}" wire:navigate.hover class="block truncate text-sm font-semibold text-slate-900">{{ $vehicle->license_plate }}</a>
                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $vehicle->owner }}</p>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">{{ $vehicle->vehicleType?->name ?? '-' }}</span>
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $vehicle->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $vehicle->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-xs text-slate-500">{{ $vehicle->ownership_type }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $vehicle->transactions_count }} trx</p>
                    </div>
                </div>
                <div class="mt-3 flex gap-2 border-t border-slate-100 pt-3">
                    <a href="{{ route('app.fuel.vehicles.show', $vehicle) }}" wire:navigate.hover class="flex-1 rounded-xl bg-blue-50 px-3 py-2 text-center text-xs font-semibold text-blue-800">Riwayat</a>
                    @can('update_fuel::vehicle')
                        <a href="{{ route('app.fuel.vehicles.edit', $vehicle) }}" wire:navigate.hover class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">Edit</a>
                    @endcan
                    @can('delete_fuel::vehicle')
                        <button type="button" wire:click="delete('{{ $vehicle->id }}')" wire:confirm="Hapus kendaraan ini?" class="rounded-xl border border-rose-200 px-3 py-2 text-xs font-medium text-rose-600">Hapus</button>
                    @endcan
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm">
                <p class="text-sm font-medium text-slate-900">Belum ada kendaraan</p>
                <p class="mt-1 text-xs text-slate-500">Tambahkan kendaraan agar dapat dicatat pemakaian BBM-nya.</p>
            </div>
        @endforelse
        @if ($vehicles->hasPages())
            <div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><x-table-pagination :paginator="$vehicles" /></div>
        @endif
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll relative w-full">
            <table class="w-full min-w-[920px] table-fixed divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        @can('delete_fuel::vehicle')
                            <th class="w-10 py-3.5 pl-6 pr-2">
                                <label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih semua kendaraan di halaman ini"></label>
                            </th>
                        @endcan
                        <th class="w-[130px] py-3.5 {{ auth()->user()?->can('delete_fuel::vehicle') ? 'pl-2' : 'pl-6' }} pr-3"><button type="button" wire:click="sortBy('license_plate')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Kendaraan @if ($sort === 'license_plate')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th class="w-[130px] px-3 py-3.5"><button type="button" wire:click="sortBy('owner')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Pemilik @if ($sort === 'owner')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th class="w-[90px] px-3 py-3.5">Jenis</th>
                        <th class="w-[90px] px-3 py-3.5">BBM</th>
                        <th class="w-[105px] px-3 py-3.5">Kepemilikan</th>
                        <th class="w-[90px] px-3 py-3.5 text-center">Status</th>
                        <th class="w-[80px] px-3 py-3.5 text-center">Riwayat</th>
                        <th class="w-[90px] py-3.5 pl-3 pr-6 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($vehicles as $vehicle)
                        <tr wire:key="vehicle-row-{{ $vehicle->id }}" class="transition hover:bg-slate-50/60">
                            @can('delete_fuel::vehicle')
                                <td class="py-4 pl-6 pr-2">
                                    <input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $vehicle->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih kendaraan {{ $vehicle->license_plate }}">
                                </td>
                            @endcan
                            <td class="py-4 {{ auth()->user()?->can('delete_fuel::vehicle') ? 'pl-2' : 'pl-6' }} pr-3">
                                <a href="{{ route('app.fuel.vehicles.show', $vehicle) }}" wire:navigate.hover class="font-semibold text-slate-900 hover:text-blue-700">{{ $vehicle->license_plate }}</a>
                                <p class="mt-0.5 max-w-[13rem] truncate text-xs text-slate-500">{{ $vehicle->brand ?: '—' }} {{ $vehicle->vehicle_model ?: '' }}</p>
                            </td>
                            <td class="px-3 py-4 text-slate-700">{{ $vehicle->owner }}</td>
                            <td class="px-3 py-4 text-slate-600">{{ $vehicle->vehicleType?->name ?? '-' }}</td>
                            <td class="px-3 py-4 text-slate-600">{{ $vehicle->fuelType?->name ?? 'Semua jenis' }}</td>
                            <td class="px-3 py-4">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $vehicle->ownership_type === 'Inventaris' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700' }}">{{ $vehicle->ownership_type }}</span>
                            </td>
                            <td class="px-3 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-xs font-medium {{ $vehicle->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $vehicle->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>{{ $vehicle->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-3 py-4 text-center text-xs text-slate-500">{{ $vehicle->transactions_count }} trx<br><span class="text-xs">Rp {{ number_format((float) ($vehicle->transactions_sum_amount ?? 0), 0, ',', '.') }}</span></td>
                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('app.fuel.vehicles.show', $vehicle) }}" wire:navigate.hover title="Riwayat" aria-label="Riwayat" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-blue-50 hover:text-blue-700">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </a>
                                    @can('update_fuel::vehicle')
                                        <a href="{{ route('app.fuel.vehicles.edit', $vehicle) }}" wire:navigate.hover title="Edit" aria-label="Edit" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </a>
                                    @endcan
                                    @can('delete_fuel::vehicle')
                                        <button type="button" wire:click="delete('{{ $vehicle->id }}')" wire:confirm="Hapus kendaraan ini?" title="Hapus" aria-label="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="px-6 py-16 text-center"><p class="text-sm font-medium text-slate-900">Belum ada kendaraan</p><p class="mt-1 text-xs text-slate-500">Tambahkan kendaraan agar dapat dicatat pemakaian BBM-nya.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-table-pagination :paginator="$vehicles" />
    </div>

    @if ($importOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" role="dialog" aria-modal="true" aria-labelledby="vehicle-import-title">
            <div class="max-h-[90dvh] w-full max-w-xl overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 id="vehicle-import-title" class="text-lg font-semibold text-slate-900">Import Kendaraan</h2>
                        <p class="mt-1 text-sm text-slate-500">Tambah atau perbarui kendaraan dari file Excel/CSV.</p>
                    </div>
                    <button type="button" wire:click="closeImport" class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="mt-4 rounded-xl border border-blue-100 bg-blue-50/70 p-4 text-xs leading-relaxed text-blue-900">
                    <p class="font-semibold">Format yang didukung: .xlsx atau .csv</p>
                    <p class="mt-1">Baris pertama adalah header. Kolom wajib: <strong>nomor_kendaraan</strong>, <strong>pemilik</strong>, <strong>jenis_kendaraan</strong>. Kolom opsional: jenis_bbm, model, merek, detail, kepemilikan, aktif. Nama jenis kendaraan dan jenis BBM harus sama dengan data master.</p>
                    <p class="mt-1">Kendaraan dengan nomor yang sama akan diperbarui; nomor baru akan ditambahkan.</p>
                    <a href="{{ route('app.fuel.vehicles.import-template') }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-1 font-semibold text-blue-800 underline decoration-blue-300 underline-offset-2">
                        Unduh template CSV
                        <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                    </a>
                </div>

                <form wire:submit="importVehicles" class="mt-5 space-y-4">
                    <div>
                        <label for="vehicle-import-file" class="block text-sm font-medium text-slate-700">File Import <span class="text-rose-600">*</span></label>
                        <input id="vehicle-import-file" type="file" wire:model="importFile" accept=".xlsx,.csv,text/csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        <p class="mt-1.5 text-xs text-slate-500">Maksimal 10 MB dan 1.000 baris data.</p>
                        <div wire:loading wire:target="importFile" class="mt-1 text-xs font-medium text-blue-700">Membaca file…</div>
                        @error('importFile') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    @if ($importErrors !== [])
                        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4">
                            <p class="text-xs font-semibold text-rose-800">Import belum dijalankan</p>
                            <ul class="mt-2 max-h-44 list-disc space-y-1 overflow-y-auto pl-4 text-xs leading-relaxed text-rose-700">
                                @foreach ($importErrors as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="closeImport" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="importVehicles,importFile" @disabled($importFile === null) class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50">
                            <span wire:loading.remove wire:target="importVehicles">Import Sekarang</span>
                            <span wire:loading wire:target="importVehicles">Memproses…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
