<div class="space-y-5" x-data="{ filtersOpen: {{ $filtersActive > 0 ? 'true' : 'false' }} }">
    @php $canBulkSelect = ! $readOnly && auth()->user()?->can('delete_employee'); @endphp
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Master Pegawai</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">{{ $readOnly ? 'Data Pegawai' : 'Manajemen Pegawai' }}</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">{{ $readOnly ? 'Lihat data pegawai dan riwayat kepemilikan aset, ATK, kas kecil, serta bahan bakar.' : 'Data induk pegawai dan akun pengguna terkait.' }}</p>
        </div>
        <div class="flex w-full items-center gap-2 sm:w-auto">
            <button type="button" @click="filtersOpen = !filtersOpen" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 sm:flex-none">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/></svg>
                Filter
                @if ($filtersActive > 0)
                    <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-blue-900 px-1.5 text-xs font-bold text-white">{{ $filtersActive }}</span>
                @endif
            </button>
            @if (! $readOnly)
                @can('create_employee')
                    <a href="{{ route('app.admin.employees.create') }}" wire:navigate class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-blue-900 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 sm:flex-none">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Pegawai
                    </a>
                @endcan
            @endif
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</div>
    @endif

    @if (! $readOnly && count($selected) > 0)
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
            <span><strong>{{ count($selected) }}</strong> pegawai dipilih</span>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">Batal pilih</button>
                @can('delete_employee')
                    <button type="button" wire:click="bulkDelete" wire:loading.attr="disabled" wire:confirm="Hapus semua pegawai yang dipilih?" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus terpilih</button>
                @endcan
            </div>
        </div>
    @endif

    <div x-cloak x-show="filtersOpen" x-transition.origin.top class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
            <div class="sm:col-span-2 lg:col-span-1">
                <label for="employee-search" class="mb-1.5 block text-xs font-semibold text-slate-600">Cari</label>
                <input id="employee-search" type="search" wire:model.live.debounce.300ms="q" placeholder="NIPPAM, nama, jabatan…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <label for="employee-location" class="mb-1.5 block text-xs font-semibold text-slate-600">Lokasi Kerja</label>
                <select id="employee-location" wire:model.live="location" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    <option value="pusat">Kantor Pusat</option>
                    <option value="cabang">Cabang & Unit</option>
                </select>
            </div>
            <div>
                <label for="employee-department" class="mb-1.5 block text-xs font-semibold text-slate-600">Bagian</label>
                <x-searchable-select
                    id="employee-department"
                    model="department"
                    :value="$department"
                    :options="$departments"
                    placeholder="Semua"
                    live
                />
            </div>
            <div>
                <label for="employee-position" class="mb-1.5 block text-xs font-semibold text-slate-600">Jabatan</label>
                <x-searchable-select
                    id="employee-position"
                    model="position"
                    :value="$position"
                    :options="$positions"
                    placeholder="Semua"
                    live
                />
            </div>
            <div class="flex items-end gap-2">
                <div class="min-w-0 flex-1">
                    <label for="employee-cabang" class="mb-1.5 block text-xs font-semibold text-slate-600">Cabang</label>
                    <x-searchable-select
                        id="employee-cabang"
                        model="cabang"
                        :value="$cabang"
                        :options="$cabangs"
                        placeholder="Semua"
                        live
                    />
                </div>
                <button type="button" wire:click="resetFilters" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Reset</button>
            </div>
        </div>
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll relative w-full">
            <table class="w-full min-w-[1160px] table-fixed text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        @if ($canBulkSelect)
                            <th class="w-10 px-4 py-3"><label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih semua pegawai di halaman ini"></label></th>
                        @endif
                        <th scope="col" class="w-[105px] px-4 py-3"><button type="button" wire:click="sortBy('nippam')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">NIPPAM @if ($sort === 'nippam')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[170px] px-4 py-3"><button type="button" wire:click="sortBy('name')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Nama @if ($sort === 'name')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[110px] px-4 py-3"><button type="button" wire:click="sortBy('work_location_type')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Lokasi @if ($sort === 'work_location_type')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[150px] px-4 py-3">Bagian</th>
                        <th scope="col" class="w-[140px] px-4 py-3">Jabatan</th>
                        <th scope="col" class="w-[150px] px-4 py-3">Unit / Cabang</th>
                        <th scope="col" class="w-[130px] px-4 py-3">User</th>
                        <th scope="col" class="w-[110px] px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($employees as $employee)
                        <tr wire:key="admin-employee-{{ $employee->id }}" class="transition hover:bg-slate-50/70">
                            @if ($canBulkSelect)
                                <td class="px-4 py-3 align-top"><input type="checkbox" wire:model="selected" value="{{ $employee->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih pegawai {{ $employee->name }}"></td>
                            @endif
                            <td class="px-4 py-3 align-top font-mono text-xs text-slate-500">{{ $employee->nippam }}</td>
                            <td class="px-4 py-3 align-top">
                                <p class="truncate font-medium text-slate-900" title="{{ $employee->name }}">{{ $employee->name }}</p>
                                @if ($employee->email)
                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $employee->email }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-top">
                                @if ($employee->work_location_type === 'cabang')
                                    <span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Cabang & Unit</span>
                                @else
                                    <span class="rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">Kantor Pusat</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-top">
                                <p class="truncate text-slate-600">{{ $employee->department?->name ?? '-' }}</p>
                                @if ($employee->subDepartment)
                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $employee->subDepartment->name }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-top"><span class="line-clamp-2 text-slate-600">{{ $employee->position?->name ?? '-' }}</span></td>
                            <td class="px-4 py-3 align-top"><span class="line-clamp-2 text-slate-600">{{ $employee->cabangUnit?->nama ?? '-' }}</span></td>
                            <td class="px-4 py-3 align-top">
                                @if ($employee->user)
                                    <span class="inline-flex max-w-full truncate rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">{{ $employee->user->username }}</span>
                                @else
                                    <span class="text-xs text-slate-500">Tidak ada</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-top">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" wire:click="openView('{{ $employee->id }}')" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700" title="Lihat pegawai" aria-label="Lihat {{ $employee->name }}">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </button>
                                    @if (! $readOnly)
                                        @can('update_employee')
                                            <a href="{{ route('app.admin.employees.edit', $employee) }}" wire:navigate class="rounded-lg p-1.5 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700" title="Ubah pegawai" aria-label="Ubah {{ $employee->name }}">
                                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                                            </a>
                                        @endcan
                                        @can('delete_employee')
                                            <button type="button" wire:click="delete('{{ $employee->id }}')" wire:confirm="Hapus pegawai {{ $employee->name }}?" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus pegawai" aria-label="Hapus {{ $employee->name }}">
                                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                                            </button>
                                        @endcan
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $canBulkSelect ? 9 : 8 }}" class="px-4 py-14 text-center text-sm text-slate-500">Tidak ada pegawai yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($employees->hasPages())
            <div class="md:col-span-2 border-t border-slate-100 px-4 py-3"><x-table-pagination :paginator="$employees" /></div>
        @endif
    </div>

    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($employees as $employee)
            <article wire:key="admin-employee-mobile-{{ $employee->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex min-w-0 items-start gap-2">
                        @if ($canBulkSelect)
                            <input type="checkbox" wire:model="selected" value="{{ $employee->id }}" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih pegawai {{ $employee->name }}">
                        @endif
                        <div class="min-w-0">
                        <h2 class="truncate text-sm font-semibold text-slate-900">{{ $employee->name }}</h2>
                        <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $employee->nippam }}</p>
                        </div>
                    </div>
                    @if ($employee->work_location_type === 'cabang')
                        <span class="shrink-0 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Cabang</span>
                    @else
                        <span class="shrink-0 rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">Pusat</span>
                    @endif
                </div>
                <dl class="mt-3 grid grid-cols-2 gap-x-3 gap-y-2 rounded-xl bg-slate-50 px-3 py-2.5 text-xs">
                    <div class="min-w-0"><dt class="text-xs uppercase tracking-wide text-slate-500">Jabatan</dt><dd class="mt-0.5 truncate text-slate-700">{{ $employee->position?->name ?? '-' }}</dd></div>
                    <div class="min-w-0"><dt class="text-xs uppercase tracking-wide text-slate-500">Bagian</dt><dd class="mt-0.5 truncate text-slate-700">{{ $employee->department?->name ?? '-' }}</dd></div>
                    <div class="min-w-0"><dt class="text-xs uppercase tracking-wide text-slate-500">Unit</dt><dd class="mt-0.5 truncate text-slate-700">{{ $employee->cabangUnit?->nama ?? '-' }}</dd></div>
                    <div class="min-w-0"><dt class="text-xs uppercase tracking-wide text-slate-500">User</dt><dd class="mt-0.5 truncate text-slate-700">{{ $employee->user?->username ?? 'Tidak ada' }}</dd></div>
                </dl>
                <div class="mt-3 flex items-center justify-end gap-1 border-t border-slate-100 pt-3">
                    <button type="button" wire:click="openView('{{ $employee->id }}')" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">Detail</button>
                    @if (! $readOnly)
                        @can('update_employee')
                            <a href="{{ route('app.admin.employees.edit', $employee) }}" wire:navigate class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50">Ubah</a>
                        @endcan
                        @can('delete_employee')
                            <button type="button" wire:click="delete('{{ $employee->id }}')" wire:confirm="Hapus pegawai {{ $employee->name }}?" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                        @endcan
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-12 text-center text-sm text-slate-500">Tidak ada pegawai yang cocok.</div>
        @endforelse
        @if ($employees->hasPages())
            <x-table-pagination :paginator="$employees" />
        @endif
    </div>

    @if ($viewing && $history)
        @php
            $historyTabs = [
                ['key' => 'assets', 'label' => 'Kepunyaan Aset', 'count' => $history['assets']['total']],
                ['key' => 'atk', 'label' => 'Pengambilan ATK', 'count' => $history['atk']['total']],
                ['key' => 'petty_cash', 'label' => 'Kas Kecil', 'count' => $history['petty_cash']['total']],
                ['key' => 'fuel', 'label' => 'Permintaan BBM', 'count' => $history['fuel']['total']],
            ];
        @endphp
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/40 backdrop-blur-sm sm:items-center sm:p-4" wire:click="closeView" x-data="{ historyTab: 'assets' }" @keydown.escape.window="$wire.closeView()">
            <div class="max-h-[92dvh] w-full max-w-5xl overflow-y-auto sheet-safe-bottom rounded-t-3xl bg-white p-5 shadow-2xl sm:rounded-2xl sm:p-6" wire:click.stop>
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-blue-700">Detail Pegawai</p>
                        <h2 class="mt-1 truncate text-lg font-semibold text-slate-900">{{ $viewing->name }}</h2>
                        <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $viewing->nippam }}</p>
                    </div>
                    <button type="button" wire:click="closeView" class="shrink-0 rounded-lg p-2 text-slate-500 hover:bg-slate-100" aria-label="Tutup">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <dl class="mt-4 grid gap-x-4 gap-y-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
                    <div><dt class="text-xs text-slate-500">Lokasi Kerja</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $viewing->work_location_type === 'cabang' ? 'Cabang & Unit' : 'Kantor Pusat' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Jabatan</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $viewing->position?->name ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Bagian</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $viewing->department?->name ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Sub Bagian</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $viewing->subDepartment?->name ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Cabang & Unit</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $viewing->cabangUnit?->nama ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Akun User</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $viewing->user?->username ?? 'Tidak terhubung' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Email</dt><dd class="mt-0.5 break-all font-medium text-slate-800">{{ $viewing->email ?: '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Telepon</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $viewing->phone_number ?: '-' }}</dd></div>
                    <div class="sm:col-span-2 lg:col-span-3"><dt class="text-xs text-slate-500">Alamat</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $viewing->address ?: '-' }}</dd></div>
                </dl>

                <section class="mt-5 border-t border-slate-100 pt-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-blue-700">Histori Pegawai</p>
                        <p class="mt-0.5 text-xs text-slate-500">Kepunyaan aset, pengambilan ATK, kas kecil, dan permintaan bahan bakar.</p>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4" role="tablist" aria-label="Histori pegawai">
                        @foreach ($historyTabs as $tab)
                            <button
                                type="button"
                                role="tab"
                                @click="historyTab = '{{ $tab['key'] }}'"
                                :aria-selected="(historyTab === '{{ $tab['key'] }}').toString()"
                                :class="historyTab === '{{ $tab['key'] }}' ? 'border-blue-300 bg-blue-50 text-blue-900 shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                                class="flex min-w-0 items-center justify-between gap-2 rounded-xl border px-3 py-2.5 text-left text-xs font-semibold transition"
                            >
                                <span class="min-w-0 truncate">{{ $tab['label'] }}</span>
                                <span class="shrink-0 rounded-full bg-white px-2 py-0.5 text-[11px] font-bold tabular-nums text-slate-700 ring-1 ring-inset ring-slate-200">{{ number_format($tab['count'], 0, ',', '.') }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-3 rounded-2xl border border-slate-200 bg-slate-50/60 p-3 sm:p-4">
                        {{-- Kepunyaan Aset --}}
                        <div x-show="historyTab === 'assets'" x-transition role="tabpanel" class="space-y-2">
                            @if ($history['assets']['items']->isEmpty())
                                <div class="rounded-xl border border-dashed border-slate-200 bg-white px-4 py-8 text-center text-sm text-slate-500">Belum ada aset yang sedang menjadi kepunyaan pegawai ini.</div>
                            @else
                                <div class="divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200 bg-white">
                                    @foreach ($history['assets']['items'] as $asset)
                                        @php $mutation = $asset->latestMutation; @endphp
                                        <div wire:key="employee-history-asset-{{ $asset->id }}" class="flex flex-wrap items-start justify-between gap-2 px-3.5 py-3">
                                            <div class="min-w-0 flex-1">
                                                @can('view_asset')
                                                    <a href="{{ route('app.assets.show', $asset) }}" wire:navigate class="font-mono text-xs font-semibold text-blue-800 hover:underline">{{ $asset->assets_number }}</a>
                                                @else
                                                    <p class="font-mono text-xs font-semibold text-blue-800">{{ $asset->assets_number }}</p>
                                                @endcan
                                                <p class="mt-0.5 truncate text-sm font-semibold text-slate-900" title="{{ $asset->name }}">{{ $asset->name }}</p>
                                                <p class="mt-0.5 text-xs text-slate-500">{{ $asset->categoryAsset?->display_name ?? 'Umum' }} · {{ $asset->conditionAsset?->name ?? '-' }}</p>
                                            </div>
                                            <div class="shrink-0 text-right text-xs">
                                                <p class="font-medium text-slate-700">{{ $mutation?->AssetsMutationlocation?->name ?? '-' }}@if ($mutation?->AssetsMutationsubLocation) · {{ $mutation->AssetsMutationsubLocation->name }}@endif</p>
                                                <p class="mt-0.5 text-slate-500">{{ $mutation?->mutation_date?->translatedFormat('d M Y') ?? '-' }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if ($history['assets']['total'] > $history['assets']['items']->count())
                                    <p class="text-xs text-slate-500">Menampilkan {{ $history['assets']['items']->count() }} dari {{ number_format($history['assets']['total'], 0, ',', '.') }} aset.</p>
                                @endif
                            @endif
                        </div>

                        {{-- Pengambilan ATK --}}
                        <div x-show="historyTab === 'atk'" x-transition role="tabpanel" class="space-y-2">
                            @if ($history['atk']['items']->isEmpty())
                                <div class="rounded-xl border border-dashed border-slate-200 bg-white px-4 py-8 text-center text-sm text-slate-500">Belum ada riwayat pengambilan ATK untuk pegawai ini.</div>
                            @else
                                <div class="divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200 bg-white">
                                    @foreach ($history['atk']['items'] as $pickup)
                                        <div wire:key="employee-history-atk-{{ $pickup->id }}" class="flex flex-wrap items-start justify-between gap-2 px-3.5 py-3">
                                            <div class="min-w-0 flex-1">
                                                <p class="truncate text-sm font-semibold text-slate-900">{{ $pickup->item?->name ?? 'Barang ATK dihapus' }}</p>
                                                <p class="mt-0.5 text-xs text-slate-500">{{ $pickup->movement_date?->translatedFormat('d M Y') ?? '-' }}@if ($pickup->purpose) · {{ $pickup->purpose }}@endif</p>
                                                @if ($pickup->notes)
                                                    <p class="mt-0.5 line-clamp-2 text-xs text-slate-500">{{ $pickup->notes }}</p>
                                                @endif
                                            </div>
                                            <div class="shrink-0 text-right">
                                                <p class="text-sm font-semibold tabular-nums text-slate-900">{{ number_format((int) $pickup->quantity, 0, ',', '.') }} {{ $pickup->item?->unit ?? '' }}</p>
                                                @if ($pickup->source === \App\Models\AtkStockMovement::SOURCE_INTERNAL_FORM)
                                                    <span class="mt-1 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">Tautan internal</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if ($history['atk']['total'] > $history['atk']['items']->count())
                                    <p class="text-xs text-slate-500">Menampilkan {{ $history['atk']['items']->count() }} dari {{ number_format($history['atk']['total'], 0, ',', '.') }} pengambilan ATK.</p>
                                @endif
                            @endif
                        </div>

                        {{-- Kas Kecil --}}
                        <div x-show="historyTab === 'petty_cash'" x-transition role="tabpanel" class="space-y-2">
                            @if ($history['petty_cash']['items']->isEmpty())
                                <div class="rounded-xl border border-dashed border-slate-200 bg-white px-4 py-8 text-center text-sm text-slate-500">Belum ada riwayat kas kecil untuk pegawai ini.</div>
                            @else
                                <div class="divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200 bg-white">
                                    @foreach ($history['petty_cash']['items'] as $expense)
                                        <div wire:key="employee-history-petty-{{ $expense->id }}" class="flex flex-wrap items-start justify-between gap-2 px-3.5 py-3">
                                            <div class="min-w-0 flex-1">
                                                @can('view_petty_cash::expense')
                                                    <a href="{{ route('app.petty-cash.expenses.show', $expense) }}" wire:navigate class="text-sm font-semibold text-blue-800 hover:underline">{{ $expense->expense_number ?: '#'.$expense->id }}</a>
                                                @else
                                                    <p class="text-sm font-semibold text-slate-900">{{ $expense->expense_number ?: '#'.$expense->id }}</p>
                                                @endcan
                                                <p class="mt-0.5 text-xs text-slate-500">{{ $expense->date?->translatedFormat('d M Y') ?? '-' }} · {{ $expense->category?->name ?? '-' }}</p>
                                                <p class="mt-0.5 line-clamp-2 text-xs text-slate-600">{{ $expense->description }}</p>
                                            </div>
                                            <div class="shrink-0 text-right">
                                                <p class="text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</p>
                                                <span class="mt-1 inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $expense->isBon() ? 'bg-amber-50 text-amber-700 ring-amber-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-200' }}">{{ $expense->isBon() ? 'BON' : 'Selesai' }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if ($history['petty_cash']['total'] > $history['petty_cash']['items']->count())
                                    <p class="text-xs text-slate-500">Menampilkan {{ $history['petty_cash']['items']->count() }} dari {{ number_format($history['petty_cash']['total'], 0, ',', '.') }} pengeluaran kas kecil.</p>
                                @endif
                            @endif
                        </div>

                        {{-- Permintaan Bahan Bakar --}}
                        <div x-show="historyTab === 'fuel'" x-transition role="tabpanel" class="space-y-4">
                            <div>
                                <div class="mb-2 flex items-center justify-between gap-2">
                                    <h4 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Permintaan Bahan Bakar</h4>
                                    <span class="rounded-full bg-white px-2 py-0.5 text-[11px] font-semibold tabular-nums text-slate-600 ring-1 ring-inset ring-slate-200">{{ number_format($history['fuel']['request_total'], 0, ',', '.') }}</span>
                                </div>
                                @if ($history['fuel']['requests']->isEmpty())
                                    <div class="rounded-xl border border-dashed border-slate-200 bg-white px-4 py-6 text-center text-xs text-slate-500">Belum ada permintaan bahan bakar dari akun pegawai ini.</div>
                                @else
                                    <div class="divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200 bg-white">
                                        @foreach ($history['fuel']['requests'] as $balance)
                                            <div wire:key="employee-history-fuel-request-{{ $balance->id }}" class="flex flex-wrap items-start justify-between gap-2 px-3.5 py-3">
                                                <div class="min-w-0 flex-1">
                                                    <p class="text-sm font-semibold text-slate-900">Pengajuan {{ $balance->fuelType?->name ?? 'BBM' }}</p>
                                                    <p class="mt-0.5 text-xs text-slate-500">{{ $balance->date?->translatedFormat('d M Y') ?? '-' }} · Sisa saldo Rp {{ number_format((float) $balance->remaining_balance, 0, ',', '.') }}</p>
                                                    @can('view_fuel::balance')
                                                        <a href="{{ route('app.fuel.reports.fuel-request-letter', $balance) }}" target="_blank" rel="noopener" class="mt-1 inline-flex text-xs font-semibold text-blue-700 hover:underline">Surat Pengajuan</a>
                                                    @endcan
                                                </div>
                                                <p class="shrink-0 text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $balance->deposit_amount, 0, ',', '.') }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                    @if ($history['fuel']['request_total'] > $history['fuel']['requests']->count())
                                        <p class="mt-1.5 text-xs text-slate-500">Menampilkan {{ $history['fuel']['requests']->count() }} dari {{ number_format($history['fuel']['request_total'], 0, ',', '.') }} permintaan bahan bakar.</p>
                                    @endif
                                @endif
                            </div>

                            <div>
                                <div class="mb-2 flex items-center justify-between gap-2">
                                    <h4 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Transaksi Pemakaian BBM</h4>
                                    <span class="rounded-full bg-white px-2 py-0.5 text-[11px] font-semibold tabular-nums text-slate-600 ring-1 ring-inset ring-slate-200">{{ number_format($history['fuel']['transaction_total'], 0, ',', '.') }}</span>
                                </div>
                                @if ($history['fuel']['transactions']->isEmpty())
                                    <div class="rounded-xl border border-dashed border-slate-200 bg-white px-4 py-6 text-center text-xs text-slate-500">Belum ada transaksi bahan bakar untuk pegawai ini.</div>
                                @else
                                    <div class="divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200 bg-white">
                                        @foreach ($history['fuel']['transactions'] as $transaction)
                                            <div wire:key="employee-history-fuel-transaction-{{ $transaction->id }}" class="flex flex-wrap items-start justify-between gap-2 px-3.5 py-3">
                                                <div class="min-w-0 flex-1">
                                                    @can('view_fuel::transaction')
                                                        <a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate class="text-sm font-semibold text-blue-800 hover:underline">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</a>
                                                    @else
                                                        <p class="text-sm font-semibold text-slate-900">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</p>
                                                    @endcan
                                                    <p class="mt-0.5 text-xs text-slate-500">{{ $transaction->usage_date?->translatedFormat('d M Y') ?? '-' }} · {{ $transaction->license_plate }} · {{ $transaction->owner }}</p>
                                                    @if ($transaction->usage_description)
                                                        <p class="mt-0.5 line-clamp-2 text-xs text-slate-600">{{ $transaction->usage_description }}</p>
                                                    @endif
                                                </div>
                                                <div class="shrink-0 text-right">
                                                    <p class="text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</p>
                                                    <span class="mt-1 inline-flex rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $transaction->isBon() ? 'bg-amber-50 text-amber-700 ring-amber-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-200' }}">{{ $transaction->isBon() ? 'BON' : 'Selesai' }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @if ($history['fuel']['transaction_total'] > $history['fuel']['transactions']->count())
                                        <p class="mt-1.5 text-xs text-slate-500">Menampilkan {{ $history['fuel']['transactions']->count() }} dari {{ number_format($history['fuel']['transaction_total'], 0, ',', '.') }} transaksi bahan bakar.</p>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    @endif
</div>
