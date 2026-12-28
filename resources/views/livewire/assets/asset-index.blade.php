<div
    x-data="{
        filtersOpen: false,
        labelMenuOpen: false,
        printing: null,
        printingTimer: null,
        startPrint(label) {
            this.printing = label;
            clearTimeout(this.printingTimer);
            this.printingTimer = setTimeout(() => (this.printing = null), 600000);
        },
        stopPrint() {
            clearTimeout(this.printingTimer);
            this.printing = null;
        },
        submitBulkPrint(event) {
            const form = event.target;
            const mode = form.dataset.printMode || 'pdf';
            const handled = window.assetaBulkPrint ? window.assetaBulkPrint(form, mode) : false;

            if (! handled) {
                return;
            }

            event.preventDefault();
            this.startPrint(form.dataset.printLabel || 'Menyiapkan dokumen…');
        },
    }"
    x-on:focus.window="stopPrint()"
    x-on:bulk-print-finished.window="stopPrint()"
    class="w-full min-w-0 space-y-5"
>
    @php
        $activeFilters = collect([$q, $category, $condition, $status, $holding, $location, $subLocation])->filter(fn ($value) => trim((string) $value) !== '')->count();
        $listLoadingTarget = 'q,category,condition,status,holding,location,subLocation,perPage,sortBy,resetFilters,gotoPage,nextPage,previousPage,confirmDelete,confirmBulkDelete,toggleSelectPage';
        $statsLoadingTarget = $listLoadingTarget;
        $subLocationOptions = $subLocations
            ->when($location !== '', fn ($collection) => $collection->where('location_id', $location))
            ->pluck('name', 'id')
            ->all();
        $shortAssetValue = static function (float $value, string $unit): string {
            $number = number_format($value, 1, ',', '.');
            $number = str_ends_with($number, ',0') ? substr($number, 0, -2) : $number;

            return 'Rp '.$number.' '.$unit;
        };
        $formatAssetValue = function (float|int $value) use ($shortAssetValue): string {
            if ($value >= 1_000_000_000_000) {
                return $shortAssetValue($value / 1_000_000_000_000, 'T');
            }

            if ($value >= 1_000_000_000) {
                return $shortAssetValue($value / 1_000_000_000, 'M');
            }

            if ($value >= 1_000_000) {
                return $shortAssetValue($value / 1_000_000, 'jt');
            }

            return 'Rp '.number_format($value, 0, ',', '.');
        };
    @endphp
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Data Aset</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Aset beserta kondisi, status, dan pemegang.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span wire:loading.delay.block wire:target="{{ $listLoadingTarget }}" class="hidden h-3 w-14 animate-pulse rounded bg-slate-200" aria-hidden="true"></span>
            <p wire:loading.remove.delay.block wire:target="{{ $listLoadingTarget }}" class="mr-1 text-xs text-slate-500">{{ number_format($assets->total(), 0, ',', '.') }} aset</p>
            <a href="{{ route('app.assets.map') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20.25l6-2.25 5.25 2.25V6L15 3.75 9 6 3.75 3.75V18L9 20.25zm0 0V6m6 12V3.75"/></svg>
                Peta Aset
            </a>
            <button
                type="button"
                @click="filtersOpen = !filtersOpen"
                :aria-expanded="filtersOpen.toString()"
                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M6 12h12M10 19h4"/></svg>
                Filter
                @if ($activeFilters > 0)
                    <span class="rounded-full bg-blue-900 px-1.5 py-0.5 text-xs font-semibold text-white">{{ $activeFilters }}</span>
                @endif
            </button>
            @can('create_asset')
            <a href="{{ route('app.assets.create') }}" wire:navigate.hover class="hide-mobile-create inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                Tambah Data
            </a>
            @endcan
        </div>
    </div>

    @if ($activeFilters > 0)
        <p class="-mt-1 text-xs text-slate-500">Ringkasan dan daftar mengikuti {{ $activeFilters }} filter aktif.</p>
    @endif

    <div wire:loading.delay.grid wire:target="{{ $statsLoadingTarget }}" class="hidden w-full min-w-0 grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-4">
        @for ($i = 0; $i < 4; $i++)
            <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                <div class="flex items-center justify-between gap-1">
                    <x-skeleton class="h-3 w-24" />
                    <x-skeleton class="hidden h-8 w-8 shrink-0 rounded-lg sm:block" />
                </div>
                <x-skeleton class="mt-2 h-6 w-20 sm:h-7 sm:w-28" />
                <x-skeleton class="mt-1.5 h-3 w-24 sm:w-32" />
            </div>
        @endfor
    </div>

    <div wire:loading.remove.delay.grid wire:target="{{ $statsLoadingTarget }}" class="grid w-full min-w-0 grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-4">
        <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <div class="flex items-center justify-between gap-1">
                <p class="min-w-0 break-words text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Total Aset</p>
                <span class="hidden h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-800 sm:flex">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>
                </span>
            </div>
            <p class="mt-1.5 text-lg font-semibold leading-tight tabular-nums text-slate-900 sm:mt-2 sm:text-2xl">{{ number_format((int) ($stats->total_assets ?? 0), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">{{ $activeFilters > 0 ? 'Aset sesuai filter' : 'Aset terdaftar' }}</p>
        </div>
        <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <div class="flex items-center justify-between gap-1">
                <p class="min-w-0 break-words text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Aset Aktif</p>
                <span class="hidden h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 sm:flex">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="mt-1.5 text-lg font-semibold leading-tight tabular-nums text-emerald-700 sm:mt-2 sm:text-2xl">{{ number_format((int) ($stats->active_assets ?? 0), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">Status ditandai aktif</p>
        </div>
        <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <div class="flex items-center justify-between gap-1">
                <p class="min-w-0 break-words text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Perlu Perhatian</p>
                <span class="hidden h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700 sm:flex">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </span>
            </div>
            <p class="mt-1.5 text-lg font-semibold leading-tight tabular-nums text-amber-700 sm:mt-2 sm:text-2xl">{{ number_format((int) ($stats->needs_attention ?? 0), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">Kondisi butuh perhatian</p>
        </div>
        <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <div class="flex items-center justify-between gap-1">
                <p class="min-w-0 break-words text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Nilai Perolehan</p>
                <span class="hidden h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-800 sm:flex">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="mt-1.5 break-words text-base font-semibold leading-tight tabular-nums text-slate-900 sm:mt-2 sm:text-2xl" title="Rp {{ number_format((float) ($stats->total_value ?? 0), 0, ',', '.') }}">{{ $formatAssetValue((float) ($stats->total_value ?? 0)) }}</p>
            <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">Total harga {{ $activeFilters > 0 ? 'sesuai filter' : 'perolehan' }}</p>
        </div>
    </div>

    <div x-cloak x-show="filtersOpen" x-transition wire:loading.delay.class="pointer-events-none opacity-60" wire:target="{{ $listLoadingTarget }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="mb-3 flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pencarian &amp; Filter</p>
            <button type="button" @click="filtersOpen = false" class="text-xs font-medium text-slate-500 hover:text-slate-700">Tutup</button>
        </div>
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <div class="xl:col-span-2">
                <label for="search" class="sr-only">Cari aset</label>
                <div class="relative">
                    <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    <input
                        id="search"
                        type="search"
                        wire:model.live.debounce.300ms="q"
                        placeholder="Cari nomor aset, nama, atau merek…"
                        class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>
            </div>

            <x-searchable-select
                model="category"
                :value="$category"
                :options="$categories->pluck('display_name', 'id')->all()"
                placeholder="Semua kategori"
                live
            />

            <x-searchable-select
                model="condition"
                :value="$condition"
                :options="$conditions->pluck('name', 'id')->all()"
                placeholder="Semua kondisi"
                live
            />

            <x-searchable-select
                model="status"
                :value="$status"
                :options="$statuses->pluck('name', 'id')->all()"
                placeholder="Semua status"
                live
            />

            <select wire:model.live="holding" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                <option value="">Semua kepemilikan</option>
                <option value="with_employee">Dengan pegawai</option>
                <option value="in_warehouse">Di gudang</option>
                <option value="never_mutated">Belum dimutasi</option>
            </select>

            <x-searchable-select
                model="location"
                :value="$location"
                :options="$locations->pluck('name', 'id')->all()"
                placeholder="Semua lokasi"
                live
            />

            <x-searchable-select
                model="subLocation"
                :value="$subLocation"
                :options="$subLocationOptions"
                placeholder="Semua sub lokasi"
                live
            />
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
            <button type="button" wire:click="resetFilters" class="text-xs font-medium text-slate-500 hover:text-slate-800">
                Reset filter
            </button>
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span>Tampilkan</span>
                <select wire:model.live="perPage" class="w-20 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs">
                    @foreach (['10' => '10', '25' => '25', '50' => '50', '100' => '100', 'all' => 'All'] as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <span>baris</span>
            </div>
        </div>
    </div>

    @if ($selected !== [])
        <div class="bulk-action-bar flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3">
            <p class="text-sm font-medium text-blue-900">{{ count($selected) }} aset dipilih</p>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-xl border border-blue-200 bg-white px-3 py-1.5 text-xs font-semibold text-blue-800 transition hover:bg-blue-50 disabled:cursor-wait disabled:opacity-60">Batal pilih</button>
                @can('view_asset')
                    <div class="relative inline-flex" x-on:keydown.escape.window="labelMenuOpen = false" x-on:click.outside="labelMenuOpen = false">
                        <button type="button" x-on:click="labelMenuOpen = ! labelMenuOpen" :aria-expanded="labelMenuOpen.toString()" aria-haspopup="menu" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-800">
                            <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5z"/></svg>
                            Cetak Label ({{ count($selected) }})
                            <svg aria-hidden="true" focusable="false" class="h-3 w-3 transition-transform" :class="{ 'rotate-180': labelMenuOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div x-cloak x-show="labelMenuOpen" x-transition class="absolute left-0 top-full z-50 mt-1.5 w-64 overflow-hidden rounded-xl border border-slate-200 bg-white p-1.5 shadow-xl sm:left-auto sm:right-0" role="menu">
                            <form method="POST" action="{{ route('asset.print-barcode-bulk') }}" target="_blank" data-print-mode="label" data-print-count="{{ count($selected) }}" data-progress-url="{{ route('export.progress') }}" data-print-label="Menyiapkan label {{ count($selected) }} aset…" data-filename="label-aset-{{ date('Y-m-d') }}.html" x-on:submit="submitBulkPrint($event); labelMenuOpen = false" class="block">
                                @csrf
                                <input type="hidden" name="ids" value="{{ implode(',', $selected) }}">
                                <button type="submit" role="menuitem" class="flex w-full items-start gap-2.5 rounded-lg px-2.5 py-2 text-left transition hover:bg-blue-50">
                                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-800">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5z"/></svg>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-xs font-semibold text-slate-900">PDF</span>
                                        <span class="mt-0.5 block text-[11px] leading-4 text-slate-500">Buka halaman cetak stiker A4, lalu simpan sebagai PDF</span>
                                    </span>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('asset.print-barcode-png-zip') }}" target="_blank" data-print-mode="zip" data-print-count="{{ count($selected) }}" data-progress-url="{{ route('export.progress') }}" data-print-label="Menyiapkan {{ count($selected) }} label PNG…" data-filename="label-aset-{{ date('Y-m-d') }}.zip" x-on:submit="submitBulkPrint($event); labelMenuOpen = false" class="block">
                                @csrf
                                <input type="hidden" name="ids" value="{{ implode(',', $selected) }}">
                                <button type="submit" role="menuitem" class="flex w-full items-start gap-2.5 rounded-lg px-2.5 py-2 text-left transition hover:bg-emerald-50">
                                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 7.5L12 3m0 0L7.5 7.5M12 3v13.5"/></svg>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-xs font-semibold text-slate-900">ZIP PNG</span>
                                        <span class="mt-0.5 block text-[11px] leading-4 text-slate-500">Unduh gambar label 300 DPI (100 × 40 mm) per file</span>
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endcan
                @can('view_asset')
                    <form method="POST" action="{{ route('export.asset-profile-bulk') }}" target="_blank" data-print-mode="profile" data-print-count="{{ count($selected) }}" data-progress-url="{{ route('export.progress') }}" data-print-label="Menyiapkan PDF profil {{ count($selected) }} aset…" data-filename="profil-aset-terpilih-{{ date('Y-m-d') }}.pdf" x-on:submit="submitBulkPrint($event)" class="inline-flex">
                        @csrf
                        <input type="hidden" name="ids" value="{{ implode(',', $selected) }}">
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-blue-900/20 bg-white px-3 py-1.5 text-xs font-semibold text-blue-900 transition hover:bg-blue-50">
                            Cetak Profil ({{ count($selected) }})
                        </button>
                    </form>
                @endcan
                @can('delete_asset')
                    <button type="button" wire:click="requestBulkDelete" wire:loading.attr="disabled" class="rounded-xl bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-700 disabled:cursor-wait disabled:opacity-60">Hapus terpilih</button>
                @endcan
            </div>
        </div>
    @endif

    {{-- Mobile cards --}}
    <div class="2xl:hidden">
        <div wire:loading.delay.grid wire:target="{{ $listLoadingTarget }}" class="hidden gap-3 md:grid-cols-2">
            @for ($i = 0; $i < 4; $i++)
                <div class="w-full min-w-0 max-w-full overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex min-w-0 items-start gap-3">
                        <x-skeleton class="h-11 w-11 shrink-0 rounded-xl" />
                        <div class="min-w-0 flex-1 space-y-1.5">
                            <x-skeleton class="h-4 w-3/4" />
                            <x-skeleton class="h-3 w-1/2" />
                            <div class="flex gap-1.5 pt-1">
                                <x-skeleton class="h-4 w-16 rounded-full" />
                                <x-skeleton class="h-4 w-14 rounded-full" />
                            </div>
                        </div>
                        <x-skeleton class="h-4 w-14 shrink-0" />
                    </div>
                    <div class="mt-3 grid grid-cols-2 gap-3 border-t border-slate-100 pt-3">
                        @for ($j = 0; $j < 4; $j++)
                            <div class="space-y-1">
                                <x-skeleton class="h-2.5 w-16" />
                                <x-skeleton class="h-3 w-24" />
                            </div>
                        @endfor
                    </div>
                </div>
            @endfor
        </div>

        <div wire:loading.remove.delay.grid wire:target="{{ $listLoadingTarget }}" class="grid gap-3 md:grid-cols-2">
        @if ($assets->isNotEmpty())
            <div class="col-span-full flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-slate-700">
                    <input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih semua aset di halaman ini">
                    <span>Pilih semua di halaman ini</span>
                </label>
                <span class="text-xs text-slate-500">{{ number_format($assets->count(), 0, ',', '.') }} aset di halaman ini{{ $selected !== [] ? ' · '.number_format(count($selected), 0, ',', '.').' dipilih' : '' }}</span>
            </div>
        @endif
        @forelse ($assets as $asset)
            @php
                $mutation = $asset->latestMutation;
                $holder = $mutation?->AssetsMutationemployee?->name
                    ?? $mutation?->AssetsMutationlocation?->name
                    ?? 'Di Gudang';
                $conditionName = $asset->conditionAsset?->name;
                $conditionAttention = (bool) $asset->conditionAsset?->requires_attention;
                $conditionClass = ! $asset->conditionAsset
                    ? 'bg-slate-100 text-slate-600'
                    : ($conditionAttention ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700');
                $conditionDot = ! $asset->conditionAsset
                    ? 'bg-slate-400'
                    : ($conditionAttention ? 'bg-amber-500' : 'bg-emerald-500');
                $statusActive = (bool) $asset->assetsStatus?->is_active;
                $statusClass = $statusActive ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600';
                $statusDot = $statusActive ? 'bg-emerald-500' : 'bg-slate-400';
            @endphp

            <article wire:key="asset-mobile-{{ $asset->id }}" class="w-full min-w-0 max-w-full overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex min-w-0 items-start gap-3">
                    <input type="checkbox" value="{{ $asset->id }}" wire:model.live="selected" wire:loading.attr="disabled" aria-label="Pilih aset {{ $asset->name }}" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                    <x-asset-thumbnail :asset="$asset" size="md" />
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('app.assets.show', $asset) }}" wire:navigate.hover title="{{ $asset->name }}" class="line-clamp-2 block break-words text-sm font-semibold leading-5 text-slate-900">{{ $asset->name }}</a>
                        <p class="mt-0.5 max-w-full truncate text-xs text-slate-500">{{ $asset->assets_number }}@if ($asset->brand) · {{ $asset->brand }} @endif</p>
                        <div class="mt-2 flex min-w-0 flex-wrap gap-1.5">
                            <span class="inline-flex max-w-full items-center gap-1.5 break-words rounded-full px-2 py-0.5 text-xs font-medium {{ $conditionClass }}"><span class="h-1.5 w-1.5 rounded-full {{ $conditionDot }}"></span>{{ $conditionName ?? '-' }}</span>
                            <span class="inline-flex max-w-full items-center gap-1.5 break-words rounded-full px-2 py-0.5 text-xs font-medium {{ $statusClass }}"><span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>{{ $asset->assetsStatus?->name ?? '-' }}</span>
                        </div>
                    </div>
                    <p class="shrink-0 text-right text-[13px] font-semibold tabular-nums text-slate-900" title="Rp {{ number_format((float) $asset->price, 0, ',', '.') }}">{{ $formatAssetValue((float) $asset->price) }}</p>
                </div>

                <dl class="mt-3 grid grid-cols-2 gap-3 border-t border-slate-100 pt-3 text-xs">
                    <div class="min-w-0">
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Kategori</dt>
                        <dd class="mt-0.5 truncate text-slate-700">{{ $asset->categoryAsset?->display_name ?? '-' }}</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Pemegang</dt>
                        <dd class="mt-0.5 truncate text-slate-700">{{ $holder }}</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">No. Akun</dt>
                        <dd class="mt-0.5 truncate text-slate-700">{{ $asset->account_number ?: '-' }}</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Tgl Transaksi</dt>
                        <dd class="mt-0.5 truncate text-slate-700">{{ $asset->accounting_transaction_date?->format('d/m/Y') ?? '-' }}</dd>
                    </div>
                    <div class="col-span-2 min-w-0">
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Bukti</dt>
                        <dd class="mt-0.5 truncate text-slate-700">{{ $asset->accounting_proof ?: '-' }}</dd>
                    </div>
                </dl>

                <div class="mt-3 flex min-w-0 flex-wrap gap-2">
                    @can('view_asset')
                        <a href="{{ route('app.assets.show', $asset) }}" wire:navigate.hover class="min-w-0 flex-1 rounded-xl bg-blue-50 px-3 py-2 text-center text-xs font-semibold text-blue-800">Detail</a>
                    @endcan
                    @can('update_asset')
                        <a href="{{ route('app.assets.edit', $asset) }}" wire:navigate.hover class="shrink-0 rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">Edit</a>
                    @endcan
                    @can('delete_asset')
                        <button type="button" wire:click="requestDelete('{{ $asset->id }}')" class="shrink-0 rounded-xl border border-rose-200 px-3 py-2 text-xs font-medium text-rose-600">Hapus</button>
                    @endcan
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm">
                <p class="text-sm font-medium text-slate-900">Tidak ada aset</p>
                <p class="mt-1 text-xs text-slate-500">Coba ubah kata kunci atau reset filter.</p>
            </div>
        @endforelse

        @if ($assets->hasPages())
            <div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <x-table-pagination :paginator="$assets" />
            </div>
        @endif
        </div>
    </div>

    <div class="hidden 2xl:block">
        <div wire:loading.delay.block wire:target="{{ $listLoadingTarget }}" class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 px-4 py-3">
                <div class="space-y-1.5">
                    <x-skeleton class="h-4 w-28" />
                    <x-skeleton class="h-3 w-48" />
                </div>
                <x-skeleton class="h-6 w-16 rounded-full" />
            </div>
            <div class="divide-y divide-slate-100">
                @for ($i = 0; $i < 8; $i++)
                    <div class="flex items-center gap-3 px-4 py-3">
                        <x-skeleton class="h-4 w-4 shrink-0 rounded" />
                        <x-skeleton class="h-10 w-10 shrink-0 rounded-lg" />
                        <div class="min-w-0 flex-1 space-y-1.5">
                            <x-skeleton class="h-3.5 w-2/3" />
                            <x-skeleton class="h-3 w-1/3" />
                        </div>
                        <x-skeleton class="hidden h-5 w-20 rounded-full lg:block" />
                        <x-skeleton class="hidden h-5 w-24 rounded-full xl:block" />
                        <x-skeleton class="h-4 w-16 shrink-0" />
                    </div>
                @endfor
            </div>
        </div>

        <div wire:loading.remove.delay.block wire:target="{{ $listLoadingTarget }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Daftar Aset</h2>
                <p class="mt-0.5 text-xs text-slate-500">Pilih beberapa aset untuk mencetak label sekaligus.</p>
            </div>
            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">{{ number_format($assets->total(), 0, ',', '.') }} aset</span>
        </div>
        <div class="table-scroll w-full">
            <table class="w-full min-w-[1180px] table-fixed divide-y divide-slate-100 text-sm">
                <colgroup>
                    <col class="w-[4%]">
                    <col class="w-[25%]">
                    <col class="w-[10%]">
                    <col class="w-[13%]">
                    <col class="w-[11%]">
                    <col class="w-[10%]">
                    <col class="w-[10%]">
                    <col class="w-[8%]">
                    <col class="w-[9%]">
                </colgroup>
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">
                    <tr>
                        <th scope="col" class="py-3 pl-4 pr-2"><label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) title="Pilih semua di halaman ini" aria-label="Pilih semua aset di halaman ini" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500"></label></th>
                        <th scope="col" class="px-3 py-3">
                            <button type="button" wire:click="sortBy('name')" class="inline-flex items-center gap-1 transition hover:text-slate-800">
                                Aset
                                @if ($sort === 'name') <span class="text-blue-600">{{ $direction === 'asc' ? '↑' : '↓' }}</span> @endif
                            </button>
                        </th>
                        <th scope="col" class="px-3 py-3">
                            <button type="button" wire:click="sortBy('condition')" class="inline-flex items-center gap-1 transition hover:text-slate-800">
                                Kondisi
                                @if ($sort === 'condition') <span class="text-blue-600">{{ $direction === 'asc' ? '↑' : '↓' }}</span> @endif
                            </button>
                        </th>
                        <th scope="col" class="px-3 py-3">Status / Pemegang</th>
                        <th scope="col" class="px-3 py-3" title="Nomor Akun">No. Akun</th>
                        <th scope="col" class="px-3 py-3" title="Tanggal Transaksi">
                            <button type="button" wire:click="sortBy('transaction_date')" class="inline-flex items-center gap-1 transition hover:text-slate-800">
                                Tgl Transaksi
                                @if ($sort === 'transaction_date') <span class="text-blue-600">{{ $direction === 'asc' ? '↑' : '↓' }}</span> @endif
                            </button>
                        </th>
                        <th scope="col" class="px-3 py-3">Bukti</th>
                        <th scope="col" class="px-3 py-3 text-right">
                            <button type="button" wire:click="sortBy('price')" class="inline-flex items-center gap-1 transition hover:text-slate-800">
                                Harga
                                @if ($sort === 'price') <span class="text-blue-600">{{ $direction === 'asc' ? '↑' : '↓' }}</span> @endif
                            </button>
                        </th>
                        <th scope="col" class="px-3 py-3 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($assets as $asset)
                        @php
                            $mutation = $asset->latestMutation;
                            $holder = $mutation?->AssetsMutationemployee?->name
                                ?? $mutation?->AssetsMutationlocation?->name
                                ?? 'Di Gudang';
                            $conditionName = $asset->conditionAsset?->name;
                            $conditionAttention = (bool) $asset->conditionAsset?->requires_attention;
                            $conditionClass = ! $asset->conditionAsset
                                ? 'bg-slate-100 text-slate-600'
                                : ($conditionAttention ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700');
                            $conditionDot = ! $asset->conditionAsset
                                ? 'bg-slate-400'
                                : ($conditionAttention ? 'bg-amber-500' : 'bg-emerald-500');
                            $statusActive = (bool) $asset->assetsStatus?->is_active;
                            $statusClass = $statusActive
                                ? 'bg-emerald-50 text-emerald-700'
                                : 'bg-slate-100 text-slate-600';
                            $statusDot = $statusActive
                                ? 'bg-emerald-500'
                                : 'bg-slate-400';
                        @endphp
                        <tr wire:key="asset-{{ $asset->id }}" @class([
                            'group transition-colors hover:bg-slate-50/70',
                            'bg-blue-50/40' => in_array((string) $asset->id, $selected, true),
                        ])>
                            <td class="py-3 pl-4 pr-2 align-middle">
                                <input type="checkbox" value="{{ $asset->id }}" wire:model.live="selected" wire:loading.attr="disabled" aria-label="Pilih aset {{ $asset->name }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                            </td>
                            <td class="px-3 py-3 align-middle">
                                <div class="flex min-w-0 items-center gap-3">
                                    <x-asset-thumbnail :asset="$asset" size="sm" />
                                    <div class="min-w-0">
                                        <a href="{{ route('app.assets.show', $asset) }}" wire:navigate.hover title="{{ $asset->name }}" class="block truncate text-[13px] font-semibold leading-5 text-slate-900 transition group-hover:text-blue-700">{{ $asset->name }}</a>
                                        <p class="truncate text-xs leading-4 text-slate-500" title="{{ $asset->assets_number }}@if ($asset->brand) · {{ $asset->brand }} @endif">{{ $asset->assets_number }}@if ($asset->brand) · {{ $asset->brand }} @endif</p>
                                        <p class="mt-0.5 flex min-w-0 items-center gap-1 text-xs leading-4 text-slate-500" title="{{ $asset->categoryAsset?->display_name ?? '-' }}">
                                            <svg aria-hidden="true" focusable="false" class="h-3 w-3 shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>
                                            <span class="truncate">{{ $asset->categoryAsset?->display_name ?? '-' }}</span>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3 align-middle">
                                <span class="inline-flex max-w-full items-center gap-1.5 rounded-full px-2 py-0.5 text-xs font-medium {{ $conditionClass }}">
                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $conditionDot }}"></span>
                                    <span class="truncate">{{ $conditionName ?? '-' }}</span>
                                </span>
                            </td>
                            <td class="px-3 py-3 align-middle">
                                <div class="min-w-0">
                                    <span class="inline-flex max-w-full items-center gap-1.5 rounded-full px-2 py-0.5 text-xs font-medium {{ $statusClass }}">
                                        <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $statusDot }}"></span>
                                        <span class="truncate">{{ $asset->assetsStatus?->name ?? '-' }}</span>
                                    </span>
                                    <p class="mt-1 flex min-w-0 items-center gap-1 text-xs text-slate-500" title="{{ $holder }}">
                                        <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5 shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                        <span class="truncate">{{ $holder }}</span>
                                    </p>
                                </div>
                            </td>
                            <td class="px-3 py-3 align-middle">
                                <span class="block truncate text-xs text-slate-700" title="{{ $asset->account_number ?: '-' }}">{{ $asset->account_number ?: '-' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 align-middle text-xs text-slate-600">{{ $asset->accounting_transaction_date?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-3 py-3 align-middle">
                                <span class="block truncate text-xs text-slate-600" title="{{ $asset->accounting_proof ?: '-' }}">{{ $asset->accounting_proof ?: '-' }}</span>
                            </td>
                            <td class="px-3 py-3 text-right align-middle">
                                <p class="truncate text-[13px] font-semibold tabular-nums text-slate-900" title="Rp {{ number_format((float) $asset->price, 0, ',', '.') }}">{{ $formatAssetValue((float) $asset->price) }}</p>
                            </td>
                            <td class="py-3 pl-1 pr-2 text-right align-middle">
                                <div class="flex items-center justify-end gap-0.5">
                                    @can('view_asset')
                                        <a href="{{ route('app.assets.show', $asset) }}" wire:navigate.hover title="Detail aset" aria-label="Detail aset" class="tap-target inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-500 transition hover:bg-blue-50 hover:text-blue-700">
                                            <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </a>
                                    @endcan
                                    @can('update_asset')
                                        <a href="{{ route('app.assets.edit', $asset) }}" wire:navigate.hover title="Edit aset" aria-label="Edit aset" class="tap-target inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                                            <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </a>
                                    @endcan
                                    @can('delete_asset')
                                        <button type="button" wire:click="requestDelete('{{ $asset->id }}')" title="Hapus aset" aria-label="Hapus aset" class="inline-flex h-7 w-7 items-center justify-center rounded-md text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                            <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                                </div>
                                <p class="mt-3 text-sm font-medium text-slate-900">Tidak ada aset</p>
                                <p class="mt-1 text-xs text-slate-500">Coba ubah kata kunci atau reset filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-table-pagination :paginator="$assets" />
        </div>
    </div>

    @include('partials.confirm-delete-asset')
    @include('partials.confirm-bulk-delete-asset')

    <div
        x-cloak
        x-show="printing"
        x-transition.opacity
        class="fixed inset-0 z-[70] flex items-center justify-center bg-white/80 p-4 backdrop-blur-sm"
        role="status"
        aria-live="polite"
    >
        <div class="w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-5 shadow-2xl">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-800">
                    <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" class="opacity-20"/>
                        <path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold leading-snug text-slate-900" x-text="printing"></p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Dokumen dibuat di tab baru. Mohon tunggu sebentar, halaman ini akan kembali normal setelah selesai.</p>
                </div>
            </div>
            <div class="mt-4 space-y-2">
                <x-skeleton class="h-3 w-full" />
                <x-skeleton class="h-3 w-5/6" />
                <x-skeleton class="h-3 w-2/3" />
            </div>
            <div class="mt-4 flex justify-end">
                <button type="button" x-on:click="stopPrint()" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50">Tutup</button>
            </div>
        </div>
    </div>
</div>
