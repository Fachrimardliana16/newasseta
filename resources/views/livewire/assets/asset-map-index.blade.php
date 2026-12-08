<div class="space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <a href="{{ route('app.assets.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-800">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Data Aset
            </a>
            <h1 class="mt-1.5 text-2xl font-semibold tracking-tight text-slate-900">Peta Aset</h1>
            <p class="mt-1 text-sm text-slate-500">Sebaran aset yang sudah memiliki titik koordinat atau batas area. Klik marker/polygon atau kartu aset untuk melihat datanya.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">{{ $mapAssets->count() }} aset di peta</span>
            @if ($unmappedCount > 0)
                <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">{{ $unmappedCount }} belum ada titik/area</span>
            @endif
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_340px]">
        <div x-data x-init="window.initAssetMap($el, @js($mapAssets))" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div wire:ignore>
                <div data-asset-map class="h-[420px] w-full bg-slate-100 sm:h-[560px]"></div>
            </div>
        </div>

        <aside class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-4 py-3">
                <h2 class="text-sm font-semibold text-slate-900">Daftar Aset di Peta</h2>
                <p class="mt-0.5 text-xs text-slate-500">Klik kartu untuk membuka popup marker.</p>
            </div>

            <div class="max-h-[560px] space-y-2 overflow-y-auto p-3">
                @forelse ($mapAssets as $mapAsset)
                    <div
                        wire:key="map-asset-{{ $mapAsset['id'] }}"
                        role="button"
                        tabindex="0"
                        @click="window.focusAssetMarker && window.focusAssetMarker('{{ $mapAsset['id'] }}')"
                        @keydown.enter="window.focusAssetMarker && window.focusAssetMarker('{{ $mapAsset['id'] }}')"
                        class="cursor-pointer rounded-xl border border-slate-200 p-3 transition hover:border-blue-300 hover:bg-blue-50/40"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $mapAsset['name'] }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $mapAsset['assets_number'] }}</p>
                            </div>
                            <a href="{{ $mapAsset['url'] }}" @click.stop class="shrink-0 text-[11px] font-semibold text-blue-700 hover:underline">Detail</a>
                        </div>
                        <p class="mt-2 truncate text-xs text-slate-600">{{ $mapAsset['category'] ?? '-' }} · {{ $mapAsset['holder'] }}</p>
                        @if ($mapAsset['area'])
                            <p class="mt-1 text-[11px] font-medium text-indigo-600">Luas area ± {{ number_format($mapAsset['area'], 0, ',', '.') }} m²</p>
                        @endif
                        @if ($mapAsset['address'])
                            <p class="mt-1 truncate text-[11px] text-slate-400">{{ $mapAsset['address'] }}</p>
                        @endif
                    </div>
                @empty
                    <div class="px-3 py-10 text-center">
                        <p class="text-sm font-semibold text-slate-700">Belum ada aset bertitik peta</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">Buka aset, edit, lalu tandai lokasi atau gambar batas area pada bagian peta.</p>
                        <a href="{{ route('app.assets.index') }}" class="mt-3 inline-flex rounded-xl bg-blue-900 px-3 py-2 text-xs font-semibold text-white">Buka Data Aset</a>
                    </div>
                @endforelse
            </div>
        </aside>
    </div>

    @if ($unmappedCount > 0)
        <p class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
            {{ $unmappedCount }} aset belum memiliki koordinat maupun batas area. Edit aset dan tandai lokasinya pada peta agar muncul di halaman ini.
        </p>
    @endif
</div>
