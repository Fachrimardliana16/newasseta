@php
    $mapCategories = collect($mapAssets)->pluck('category')->filter()->unique()->sort()->values();
    $mapStatuses = collect($mapAssets)->pluck('status')->filter()->unique()->sort()->values();
    $mapConditions = collect($mapAssets)->pluck('condition')->filter()->unique()->sort()->values();
@endphp

<div
    class="space-y-5"
    x-data="{
        assets: @js($mapAssets),
        searchOpen: false,
        filtersOpen: false,
        search: '',
        category: '',
        status: '',
        condition: '',
        areaType: '',
        matches(asset) {
            const term = this.search.trim().toLowerCase();

            if (term !== '') {
                const haystack = [asset.name, asset.assets_number, asset.category, asset.holder, asset.address, asset.condition, asset.status]
                    .filter(Boolean)
                    .join(' ')
                    .toLowerCase();

                if (! haystack.includes(term)) {
                    return false;
                }
            }

            if (this.category && asset.category !== this.category) {
                return false;
            }

            if (this.status && asset.status !== this.status) {
                return false;
            }

            if (this.condition && asset.condition !== this.condition) {
                return false;
            }

            if (this.areaType === 'point' && ! asset.has_point) {
                return false;
            }

            if (this.areaType === 'area' && ! asset.has_area) {
                return false;
            }

            if (this.areaType === 'both' && ! (asset.has_point && asset.has_area)) {
                return false;
            }

            return true;
        },
        visibleIds() {
            return this.assets.filter((asset) => this.matches(asset)).map((asset) => String(asset.id));
        },
        syncFilteredMap() {
            const ids = this.visibleIds();

            if (window.syncAssetMapVisibility) {
                window.syncAssetMapVisibility(ids);
            }
        },
        get filteredAssets() {
            return this.assets.filter((asset) => this.matches(asset));
        },
        get activeFilterCount() {
            let count = 0;

            if (this.search.trim() !== '') count++;
            if (this.category !== '') count++;
            if (this.status !== '') count++;
            if (this.condition !== '') count++;
            if (this.areaType !== '') count++;

            return count;
        },
        get hasActiveFilters() {
            return this.activeFilterCount > 0;
        },
        resetFilters() {
            this.search = '';
            this.category = '';
            this.status = '';
            this.condition = '';
            this.areaType = '';
        }
    }"
    x-effect="syncFilteredMap()"
    @asset-map-ready.window="syncFilteredMap()"
>
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <a href="{{ route('app.assets.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-800">
                <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Data Aset
            </a>
            <h1 class="mt-1.5 text-2xl font-semibold tracking-tight text-slate-900">Peta Aset</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Sebaran aset berdasarkan koordinat atau area.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">{{ $mapAssets->count() }} aset di peta</span>
            @if ($unmappedCount > 0)
                <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">{{ $unmappedCount }} belum ada titik/area</span>
            @endif
        </div>
    </div>

    @if ($unmappedCount > 0)
        <div class="flex flex-col gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800 sm:flex-row sm:items-center sm:justify-between">
            <p class="leading-relaxed">
                <strong>{{ $unmappedCount }} aset</strong> belum memiliki koordinat maupun batas area. Edit aset dan tandai lokasinya pada peta agar muncul di halaman ini.
            </p>
            <a href="{{ route('app.assets.index') }}" class="inline-flex shrink-0 items-center justify-center rounded-lg border border-amber-300 bg-white px-3 py-1.5 text-xs font-semibold text-amber-900 transition hover:bg-amber-100">
                Buka Data Aset
            </a>
        </div>
    @endif

    <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_360px]">
        <div x-data x-init="window.initAssetMap($el, @js($mapAssets))" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div wire:ignore>
                <div data-asset-map class="h-[420px] w-full bg-slate-100 sm:h-[560px]"></div>
            </div>
        </div>

        <aside class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-start justify-between gap-2 border-b border-slate-100 px-4 py-3">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900">Daftar Aset di Peta</h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        <span x-text="hasActiveFilters ? filteredAssets.length + ' dari ' + assets.length + ' aset' : '{{ $mapAssets->count() }} aset'"></span>
                        · klik kartu untuk membuka marker.
                    </p>
                </div>
                <div class="flex shrink-0 items-center gap-1">
                    <button
                        type="button"
                        @click="searchOpen = ! searchOpen; if (searchOpen) { $nextTick(() => $refs.listSearch?.focus()) }"
                        :aria-expanded="searchOpen.toString()"
                        :class="searchOpen || search.trim() !== '' ? 'border-blue-200 bg-blue-50 text-blue-800' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                        class="relative inline-flex h-8 w-8 items-center justify-center rounded-lg border transition"
                        title="Cari aset di daftar"
                        aria-label="Cari aset di daftar"
                    >
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    </button>
                    <button
                        type="button"
                        @click="filtersOpen = ! filtersOpen"
                        :aria-expanded="filtersOpen.toString()"
                        :class="filtersOpen || hasActiveFilters ? 'border-blue-200 bg-blue-50 text-blue-800' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                        class="relative inline-flex h-8 w-8 items-center justify-center rounded-lg border transition"
                        title="Filter daftar aset"
                        aria-label="Filter daftar aset"
                    >
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 6.75h15M7.5 12h9M10.5 17.25h3"/></svg>
                        <span x-show="activeFilterCount > 0" x-text="activeFilterCount" class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-blue-900 px-1 text-[10px] font-bold leading-none text-white"></span>
                    </button>
                    <button
                        type="button"
                        x-show="hasActiveFilters"
                        @click="resetFilters()"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 bg-rose-50 text-rose-600 transition hover:bg-rose-100"
                        title="Reset filter"
                        aria-label="Reset filter"
                    >
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <div x-show="searchOpen" x-cloak class="border-b border-slate-100 px-3 py-2.5">
                <div class="relative">
                    <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    <input x-ref="listSearch" x-model="search" type="search" placeholder="Cari nama, kode, kategori, alamat…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>

            <div x-show="filtersOpen" x-cloak class="grid gap-2 border-b border-slate-100 px-3 py-3 sm:grid-cols-2">
                <label class="block sm:col-span-2">
                    <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Kategori</span>
                    <select x-model="category" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Semua kategori</option>
                        @foreach ($mapCategories as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Status</span>
                    <select x-model="status" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Semua status</option>
                        @foreach ($mapStatuses as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Kondisi</span>
                    <select x-model="condition" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Semua kondisi</option>
                        @foreach ($mapConditions as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block sm:col-span-2">
                    <span class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-500">Jenis lokasi</span>
                    <select x-model="areaType" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Semua lokasi</option>
                        <option value="point">Hanya titik koordinat</option>
                        <option value="area">Hanya batas area</option>
                        <option value="both">Punya titik dan area</option>
                    </select>
                </label>
            </div>

            <div class="max-h-[560px] space-y-2 overflow-y-auto p-3">
                <div x-show="filteredAssets.length === 0" x-cloak class="rounded-xl border border-dashed border-slate-300 px-3 py-8 text-center">
                    <p class="text-sm font-semibold text-slate-700">Tidak ada aset yang cocok</p>
                    <p class="mt-1 text-xs text-slate-500">Ubah kata kunci atau reset filter.</p>
                    <button type="button" @click="resetFilters()" class="mt-3 inline-flex rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Reset filter</button>
                </div>

                @foreach ($mapAssets as $mapAsset)
                    <div
                        wire:key="map-asset-{{ $mapAsset['id'] }}"
                        x-show="matches(@js($mapAsset))"
                        role="button"
                        tabindex="0"
                        @click="window.focusAssetMarker && window.focusAssetMarker('{{ $mapAsset['id'] }}')"
                        @keydown.enter="window.focusAssetMarker && window.focusAssetMarker('{{ $mapAsset['id'] }}')"
                        class="cursor-pointer rounded-xl border border-slate-200 p-3 transition hover:border-blue-300 hover:bg-blue-50/40"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $mapAsset['name'] }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $mapAsset['assets_number'] }}</p>
                            </div>
                            <a href="{{ $mapAsset['url'] }}" @click.stop class="shrink-0 text-xs font-semibold text-blue-700 hover:underline">Detail</a>
                        </div>
                        <p class="mt-2 truncate text-xs text-slate-600">{{ $mapAsset['category'] ?? '-' }} · {{ $mapAsset['holder'] }}</p>
                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                            @if ($mapAsset['has_point'])
                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Titik</span>
                            @endif
                            @if ($mapAsset['has_area'])
                                <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-semibold text-indigo-700">Area</span>
                            @endif
                            @if ($mapAsset['status'])
                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-medium text-slate-600">{{ $mapAsset['status'] }}</span>
                            @endif
                        </div>
                        @if ($mapAsset['area'])
                            <p class="mt-1 text-xs font-medium text-indigo-600">Luas area ± {{ number_format($mapAsset['area'], 0, ',', '.') }} m²</p>
                        @endif
                        @if ($mapAsset['address'])
                            <p class="mt-1 truncate text-xs text-slate-500">{{ $mapAsset['address'] }}</p>
                        @endif
                    </div>
                @endforeach

                @if ($mapAssets->isEmpty())
                    <div class="px-3 py-10 text-center">
                        <p class="text-sm font-semibold text-slate-700">Belum ada aset bertitik peta</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">Buka aset, edit, lalu tandai lokasi atau gambar batas area pada bagian peta.</p>
                        <a href="{{ route('app.assets.index') }}" class="mt-3 inline-flex rounded-xl bg-blue-900 px-3 py-2 text-xs font-semibold text-white">Buka Data Aset</a>
                    </div>
                @endif
            </div>
        </aside>
    </div>
</div>
