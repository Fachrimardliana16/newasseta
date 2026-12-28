@php
    $identity = $config['identity'] ?? [
        'label' => $config['identity_label'] ?? 'Data',
        'title' => $config['mobile_title'] ?? ($config['columns'][0]['key'] ?? ''),
        'subtitle' => $config['mobile_subtitle'] ?? null,
        'subtitle_format' => 'text',
        'route_key' => $config['asset_key'] ?? null,
    ];

    $identityKeys = array_values(array_filter([$identity['title'] ?? null, $identity['subtitle'] ?? null]));
    $displayColumns = array_values(array_filter(
        $config['columns'],
        fn (array $column): bool => ! in_array($column['key'] ?? null, $identityKeys, true),
    ));
    $badgeColumn = collect($displayColumns)->first(fn (array $column): bool => ($column['format'] ?? null) === 'badge');
    $mobileCompactColumns = array_values(array_filter(
        $displayColumns,
        fn (array $column): bool => ! ($column['full_width'] ?? false) && (! $badgeColumn || $column['key'] !== $badgeColumn['key']),
    ));
    $mobileFullColumns = array_values(array_filter(
        $displayColumns,
        fn (array $column): bool => ($column['full_width'] ?? false) && (! $badgeColumn || $column['key'] !== $badgeColumn['key']),
    ));
    $activeFilters = (trim($q) !== '' ? 1 : 0) + ($statusFilter !== '' ? 1 : 0);
    $reportFields = [];

    if (! empty($config['report'])) {
        $reportFields = $config['report']['fields'] ?? [
            ['name' => $config['report']['date_from'] ?? 'start_date', 'label' => 'Dari Tanggal', 'type' => 'date'],
            ['name' => $config['report']['date_to'] ?? 'end_date', 'label' => 'Sampai Tanggal', 'type' => 'date'],
        ];
    }
@endphp

<div x-data="{ filtersOpen: false, reportOpen: false }" class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $config['title'] }}</h1>
            <p class="hidden mt-1 max-w-2xl text-sm text-slate-500 sm:block">{{ $config['description'] ?? 'Daftar data terbaru.' }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if (! empty($config['scan_route']) && auth()->user()?->can('create_'.$config['permission']))
                <a href="{{ route($config['scan_route']) }}" wire:navigate.hover class="inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2 text-sm font-semibold text-blue-800 shadow-sm transition hover:bg-blue-100">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h4.5v4.5h-4.5zM15.75 4.5h4.5v4.5h-4.5zM3.75 15h4.5v4.5h-4.5zM15.75 15h4.5v4.5h-4.5zM12 4.5v3M4.5 12h3M12 16.5v3M16.5 12h3"/></svg>
                    Scan QR
                </a>
            @endif
            <p class="mr-1 text-xs text-slate-500">{{ $records->total() }} data</p>
            @if (! empty($config['report']))
                <button
                    type="button"
                    @click="reportOpen = true"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
                >
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    Laporan
                </button>
            @endif
            <button
                type="button"
                @click="filtersOpen = !filtersOpen"
                :aria-expanded="filtersOpen.toString()"
                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                Cari
                @if ($activeFilters > 0)
                    <span class="rounded-full bg-blue-900 px-1.5 py-0.5 text-xs font-semibold text-white">{{ $activeFilters }}</span>
                @endif
            </button>
            @if (! empty($config['create_route']) && auth()->user()?->can('create_'.$config['permission']))
                <a href="{{ route($config['create_route']) }}" wire:navigate.hover class="hide-mobile-create inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    Tambah Data
                </a>
            @endif
        </div>
    </div>

    @if (($stats ?? []) !== [])
        <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-4">
            @foreach ($stats as $stat)
                @php
                    $tone = match ($stat['tone'] ?? 'blue') {
                        'emerald' => ['text' => 'text-emerald-700', 'bg' => 'bg-emerald-50', 'dot' => 'bg-emerald-500'],
                        'amber' => ['text' => 'text-amber-700', 'bg' => 'bg-amber-50', 'dot' => 'bg-amber-500'],
                        'indigo' => ['text' => 'text-indigo-700', 'bg' => 'bg-indigo-50', 'dot' => 'bg-indigo-500'],
                        default => ['text' => 'text-blue-800', 'bg' => 'bg-blue-50', 'dot' => 'bg-blue-600'],
                    };
                @endphp
                <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">{{ $stat['label'] }}</p>
                        <span class="mt-1 h-2 w-2 shrink-0 rounded-full {{ $tone['dot'] }}"></span>
                    </div>
                    <p class="mt-2 text-lg font-semibold leading-tight tabular-nums {{ $tone['text'] }} sm:text-2xl">{{ $stat['value'] }}</p>
                    <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">{{ $stat['hint'] }}</p>
                </div>
            @endforeach
        </div>
    @endif

    @if ($bulkAvailable && count($selected) > 0)
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
            <span><strong>{{ count($selected) }}</strong> data dipilih</span>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">Batal pilih</button>
                @if ($bulkEnabled)
                    <button type="button" wire:click="bulkDelete" wire:loading.attr="disabled" wire:confirm="Hapus semua data yang dipilih?" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus terpilih</button>
                @else
                    <button type="button" wire:click="requestBulkDelete" wire:loading.attr="disabled" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus terpilih</button>
                @endif
            </div>
        </div>
    @endif

    <div x-cloak x-show="filtersOpen" x-transition class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="mb-3 flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pencarian</p>
            <button type="button" @click="filtersOpen = false" class="text-xs font-medium text-slate-500 hover:text-slate-700">Tutup</button>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-0 flex-1">
                <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                <input
                    type="search"
                    wire:model.live.debounce.300ms="q"
                    placeholder="{{ $config['search_placeholder'] ?? 'Cari data…' }}"
                    class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >
            </div>
            @if (! empty($config['status_filter_options']))
                <select wire:model.live="statusFilter" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua status</option>
                    @foreach ($config['status_filter_options'] as $statusValue => $statusLabel)
                        <option value="{{ $statusValue }}">{{ $statusLabel }}</option>
                    @endforeach
                </select>
            @endif
            <button type="button" wire:click="resetFilters" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                Reset
            </button>
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span>Tampilkan</span>
                <select wire:model.live="perPage" class="w-20 rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-xs">
                    @foreach ([10, 25, 50] as $size)
                        <option value="{{ $size }}">{{ $size }}</option>
                    @endforeach
                </select>
                <span>baris</span>
            </div>
        </div>
    </div>

    {{-- Mobile cards --}}
    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($records as $record)
            @php
                $identityTitle = data_get($record, $identity['title'] ?? '');
                $identitySubtitle = ! empty($identity['subtitle']) ? data_get($record, $identity['subtitle']) : null;
                $assetId = ! empty($identity['route_key']) ? data_get($record, $identity['route_key']) : null;
                $identityUrl = $assetId && auth()->user()?->can('view_asset')
                    ? route('app.assets.show', $assetId)
                    : (! empty($identity['detail_route']) ? route($identity['detail_route'], $record) : null);
                $badgeValue = $badgeColumn ? data_get($record, $badgeColumn['key']) : null;
            @endphp

            <article wire:key="record-mobile-{{ $record->getKey() }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    @if ($bulkAvailable)
                        <input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $record->getKey() }}" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih data {{ $record->getKey() }}">
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-900">
                            @if ($identityUrl)
                                <a href="{{ $identityUrl }}" wire:navigate.hover class="transition hover:text-blue-700">{{ $identityTitle ?: '-' }}</a>
                            @else
                                {{ $identityTitle ?: '-' }}
                            @endif
                        </p>
                        @if ($identitySubtitle)
                            <p class="mt-1 truncate text-xs {{ ($identity['subtitle_format'] ?? 'text') === 'code' ? 'font-mono text-slate-500' : 'text-slate-500' }}">{{ $identitySubtitle }}</p>
                        @endif
                    </div>

                    @if ($badgeColumn)
                        <x-record-cell :record="$record" :column="$badgeColumn" class="shrink-0" />
                    @endif
                </div>

                <dl class="mt-3 grid grid-cols-2 gap-x-3 gap-y-2.5 border-t border-slate-100 pt-3 text-xs">
                    @foreach ($mobileCompactColumns as $column)
                        <div class="min-w-0">
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $column['label'] }}</dt>
                            <dd class="mt-1 text-slate-700">
                                <x-record-cell :record="$record" :column="$column" />
                            </dd>
                        </div>
                    @endforeach

                    @foreach ($mobileFullColumns as $column)
                        <div class="col-span-2 min-w-0">
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $column['label'] }}</dt>
                            <dd class="mt-1 text-slate-700">
                                <x-record-cell :record="$record" :column="$column" />
                            </dd>
                        </div>
                    @endforeach
                </dl>

                <x-record-actions :record="$record" :config="$config" mobile />
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm">
                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </div>
                <p class="mt-3 text-sm font-medium text-slate-900">Belum ada data</p>
                <p class="mt-1 text-xs text-slate-500">Data akan muncul di sini setelah ditambahkan.</p>
            </div>
        @endforelse

        @if ($records->hasPages())
            <div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <x-table-pagination :paginator="$records" />
            </div>
        @endif
    </div>

    {{-- Desktop table --}}
    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll relative w-full">
            <table class="w-full divide-y divide-slate-200 text-sm" style="min-width: {{ $config['table_min_width'] ?? 960 }}px">
                <caption class="sr-only">{{ $config['title'] }}</caption>
                <thead class="bg-slate-50/90 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        @if ($bulkAvailable)
                            <th scope="col" class="w-10 py-3 pl-5 pr-2">
                                <label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih semua data di halaman ini"></label>
                            </th>
                        @endif
                        <th scope="col" class="whitespace-nowrap py-3 {{ $bulkAvailable ? 'pl-2' : 'pl-5' }} pr-3">
                            @if (isset($sortable[$identity['title'] ?? '']))
                                <button type="button" wire:click="sortBy('{{ $identity['title'] }}')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">{{ $identity['label'] ?? 'Data' }} @if ($sort === $identity['title'])<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                            @else
                                {{ $identity['label'] ?? 'Data' }}
                            @endif
                        </th>
                        @foreach ($displayColumns as $column)
                            <th scope="col" class="whitespace-nowrap px-3 py-3 {{ ($column['align'] ?? 'left') === 'right' ? 'text-right' : 'text-left' }}">
                                @if (isset($sortable[$column['key'] ?? '']))
                                    <button type="button" wire:click="sortBy('{{ $column['key'] }}')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">{{ $column['label'] }} @if ($sort === $column['key'])<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                                @else
                                    {{ $column['label'] }}
                                @endif
                            </th>
                        @endforeach
                        <th scope="col" class="py-3 pl-3 pr-5 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($records as $record)
                        @php
                            $identityTitle = data_get($record, $identity['title'] ?? '');
                            $identitySubtitle = ! empty($identity['subtitle']) ? data_get($record, $identity['subtitle']) : null;
                            $assetId = ! empty($identity['route_key']) ? data_get($record, $identity['route_key']) : null;
                            $identityUrl = $assetId && auth()->user()?->can('view_asset')
                    ? route('app.assets.show', $assetId)
                    : (! empty($identity['detail_route']) ? route($identity['detail_route'], $record) : null);
                        @endphp

                        <tr wire:key="record-{{ $record->getKey() }}" class="group transition hover:bg-slate-50/70">
                            @if ($bulkAvailable)
                                <td class="py-4 pl-5 pr-2 align-middle">
                                    <input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $record->getKey() }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih data {{ $record->getKey() }}">
                                </td>
                            @endif
                            <td class="w-[26%] min-w-[220px] py-4 {{ $bulkAvailable ? 'pl-2' : 'pl-5' }} pr-3 align-middle">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900" title="{{ $identityTitle }}">
                                        @if ($identityUrl)
                                            <a href="{{ $identityUrl }}" wire:navigate.hover class="transition group-hover:text-blue-700">{{ $identityTitle ?: '-' }}</a>
                                        @else
                                            {{ $identityTitle ?: '-' }}
                                        @endif
                                    </p>
                                    @if ($identitySubtitle)
                                        <p class="mt-1 truncate text-xs {{ ($identity['subtitle_format'] ?? 'text') === 'code' ? 'font-mono text-slate-500' : 'text-slate-500' }}" title="{{ $identitySubtitle }}">{{ $identitySubtitle }}</p>
                                    @endif
                                </div>
                            </td>

                            @foreach ($displayColumns as $column)
                                <td class="px-3 py-4 align-middle {{ ($column['align'] ?? 'left') === 'right' ? 'text-right' : 'text-left' }}">
                                    <x-record-cell :record="$record" :column="$column" class="max-w-[220px]" />
                                </td>
                            @endforeach

                            <td class="w-[1%] whitespace-nowrap py-4 pl-3 pr-5 text-right align-middle">
                                <x-record-actions :record="$record" :config="$config" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($displayColumns) + 2 + ($bulkAvailable ? 1 : 0) }}" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                </div>
                                <p class="mt-3 text-sm font-medium text-slate-900">Belum ada data</p>
                                <p class="mt-1 text-xs text-slate-500">Data akan muncul di sini setelah ditambahkan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-table-pagination :paginator="$records" />
    </div>

    @if (! empty($config['report']))
        <div
            x-cloak
            x-show="reportOpen"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="report-dialog-title"
            @keydown.escape.window="reportOpen = false"
            @click.self="reportOpen = false"
        >
            <div class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 id="report-dialog-title" class="text-base font-semibold text-slate-900">{{ $config['report']['title'] }}</h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $config['report']['description'] }}</p>
                    </div>
                    <button type="button" @click="reportOpen = false" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup dialog laporan">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form action="{{ route($config['report']['route']) }}" method="GET" target="_blank" rel="noopener" class="space-y-4 px-5 py-4">
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($reportFields as $field)
                            <div class="{{ ! empty($field['full']) ? 'sm:col-span-2' : '' }}">
                                <label for="report-field-{{ $field['name'] }}" class="block text-xs font-medium text-slate-600">{{ $field['label'] }}</label>
                                @if (($field['type'] ?? 'date') === 'select')
                                    <select id="report-field-{{ $field['name'] }}" name="{{ $field['name'] }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                        <option value="">{{ $field['placeholder'] ?? 'Semua' }}</option>
                                        @foreach (($field['options'] ?? []) as $optionValue => $optionLabel)
                                            <option value="{{ $optionValue }}">{{ $optionLabel }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input id="report-field-{{ $field['name'] }}" type="date" name="{{ $field['name'] }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <p class="rounded-xl bg-slate-50 px-3 py-2 text-xs leading-relaxed text-slate-500">Kosongkan tanggal untuk mencetak seluruh data. Laporan akan dibuka sebagai PDF di tab baru.</p>
                    <div class="flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" @click="reportOpen = false" class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Batal</button>
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5z"/></svg>
                            Cetak PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if (! empty($config['delete_requires_password']))
        @include('partials.confirm-delete-request')
        @include('partials.confirm-bulk-delete-records')
    @endif
</div>
