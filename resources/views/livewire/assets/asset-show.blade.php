@php
    $image = $this->asset->photoUrl();
    $conditionName = $this->asset->conditionAsset?->name;
    $conditionAttention = (bool) $this->asset->conditionAsset?->requires_attention;
    $conditionClass = ! $this->asset->conditionAsset
        ? 'bg-slate-100 text-slate-600'
        : ($conditionAttention ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700');
    $statusClass = $this->asset->assetsStatus?->is_active
        ? 'bg-emerald-50 text-emerald-700'
        : 'bg-slate-100 text-slate-600';
    $mutationType = $latestMutation?->transactionStatus?->name;
    $holder = $latestMutation?->AssetsMutationemployee?->name
        ?? $latestMutation?->AssetsMutationlocation?->name
        ?? 'Di Gudang';
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('app.assets.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Data Aset
        </a>
        <div class="flex flex-wrap gap-2">
            @can('update_asset')
                <a href="{{ route('app.assets.edit', $this->asset) }}" wire:navigate class="rounded-lg bg-blue-900 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-800">
                    Edit Aset
                </a>
            @endcan
            @can('delete_asset')
                <button type="button" wire:click="requestDelete" class="rounded-lg border border-rose-200 bg-white px-3 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50">
                    Hapus
                </button>
            @endcan
            <a href="{{ route('export.asset-profile', $this->asset->id) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                Cetak Profil
            </a>
            <a href="{{ route('asset.print-barcode', $this->asset->id) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-medium text-white hover:bg-slate-800">
                Cetak QR
            </a>
        </div>
    </div>

    <section x-data="{ photoOpen: false }" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-start gap-5">
            @if ($image)
                <button type="button" @click="photoOpen = true" title="Klik untuk memperbesar" aria-label="Perbesar foto aset" class="group relative flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                    <img src="{{ $image }}" alt="{{ $this->asset->name }}" class="h-full w-full object-cover transition duration-200 group-hover:scale-105">
                    <span class="absolute inset-0 flex items-center justify-center bg-slate-950/0 text-white opacity-0 transition group-hover:bg-slate-950/40 group-hover:opacity-100">
                        <svg aria-hidden="true" focusable="false" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    </span>
                </button>
            @else
                <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                    <svg aria-hidden="true" focusable="false" class="h-10 w-10 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.6-4.6a2 2 0 012.8 0L16 16m-2-2l1.6-1.6a2 2 0 012.8 0L20 14M4 6h16v12H4z"/></svg>
                </div>
            @endif

            <div class="min-w-0 flex-1">
                <p class="break-words text-xs font-semibold uppercase tracking-widest text-slate-500">{{ $this->asset->assets_number }}</p>
                <h1 class="mt-1 break-words text-2xl font-semibold tracking-tight text-slate-900">{{ $this->asset->name }}</h1>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $this->asset->categoryAsset?->display_name ?? '-' }}
                    @if ($this->asset->brand) · {{ $this->asset->brand }} @endif
                </p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $conditionClass }}">{{ $conditionName ?? 'Kondisi -' }}</span>
                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $statusClass }}">{{ $this->asset->assetsStatus?->name ?? 'Status -' }}</span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">{{ $holder }}</span>
                    @if ($mutationType)
                        <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">{{ $mutationType }}</span>
                    @endif
                </div>
            </div>
        </div>

        <dl class="mt-6 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Tanggal Pembelian</dt>
                <dd class="mt-1 text-sm font-medium text-slate-900">{{ $this->asset->purchase_date?->format('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Harga</dt>
                <dd class="mt-1 text-sm font-medium text-slate-900">Rp {{ number_format((float) $this->asset->price, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Nilai Buku</dt>
                <dd class="mt-1 text-sm font-medium text-slate-900">Rp {{ number_format((float) $this->asset->book_value, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Akhir Nilai Buku</dt>
                <dd class="mt-1 text-sm font-medium text-slate-900">{{ $this->asset->book_value_expiry?->format('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Sumber Dana</dt>
                <dd class="mt-1 text-sm text-slate-700">{{ $this->asset->funding_source ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Status Transaksi</dt>
                <dd class="mt-1 text-sm text-slate-700">{{ $this->asset->AssetTransactionStatus?->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Dibuat Oleh</dt>
                <dd class="mt-1 text-sm text-slate-700">{{ $this->asset->creator?->username ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Terakhir Diubah</dt>
                <dd class="mt-1 text-sm text-slate-700">{{ $this->asset->updated_at?->format('d M Y H:i') ?? '-' }}</dd>
            </div>
        </dl>

        @if ($this->asset->desc)
            <p class="mt-5 border-t border-slate-100 pt-4 text-sm text-slate-600">{{ $this->asset->desc }}</p>
        @endif

        <div class="mt-5 border-t border-slate-100 pt-4">
            <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Informasi Akuntansi</h3>
            <dl class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-xs uppercase tracking-wide text-slate-500">Nomor Akun</dt>
                    <dd class="mt-0.5 text-sm font-medium text-slate-800">{{ $this->asset->account_number ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-slate-500">Tanggal Transaksi</dt>
                    <dd class="mt-0.5 text-sm font-medium text-slate-800">{{ $this->asset->accounting_transaction_date?->format('d M Y') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-slate-500">Bukti</dt>
                    <dd class="mt-0.5 text-sm font-medium text-slate-800">{{ $this->asset->accounting_proof ?: '-' }}</dd>
                </div>
            </dl>
        </div>

        @php
            $extraFields = $this->asset->categoryAsset?->fields ?? collect();
            $extraMetadata = $this->asset->metadata ?? [];
        @endphp
        @if ($extraFields->contains(fn ($field) => $field->show_in_detail && array_key_exists($field->key, $extraMetadata)))
            <div class="mt-5 border-t border-slate-100 pt-4">
                <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Data Tambahan</h3>
                <dl class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($extraFields as $field)
                        @if ($field->show_in_detail && array_key_exists($field->key, $extraMetadata))
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-slate-500">{{ $field->label }}</dt>
                                <dd class="mt-0.5 text-sm font-medium text-slate-800">{{ $extraMetadata[$field->key] }}{{ $field->unit ? ' '.$field->unit : '' }}</dd>
                            </div>
                        @endif
                    @endforeach
                </dl>
            </div>
        @endif

        @if ($image)
            <div
                x-cloak
                x-show="photoOpen"
                x-transition.opacity
                x-effect="document.body.style.overflow = photoOpen ? 'hidden' : ''"
                @click.self="photoOpen = false"
                @keydown.escape.window="photoOpen = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4 backdrop-blur-sm"
                role="dialog"
                aria-modal="true"
                aria-label="Foto aset {{ $this->asset->name }}"
            >
                <button type="button" @click="photoOpen = false" aria-label="Tutup foto" class="absolute right-4 top-4 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20">
                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <img src="{{ $image }}" alt="{{ $this->asset->name }}" class="max-h-full max-w-full rounded-2xl object-contain shadow-2xl">
            </div>
        @endif
    </section>

    @php
        $boundaryPoints = $this->asset->boundaryPoints();
        $boundaryArea = $this->asset->boundaryAreaSquareMeters();
    @endphp
    @if (count($boundaryPoints) >= 3)
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Batas Area</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Polygon batas aset yang tersimpan.</p>
                </div>
                @if ($boundaryArea)
                    <span class="rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700">Luas ± {{ number_format($boundaryArea, 0, ',', '.') }} m²</span>
                @endif
            </div>

            <div class="mt-4" x-data x-init="window.initAssetBoundaryView($el, @js($boundaryPoints))">
                <div wire:ignore class="overflow-hidden rounded-2xl border border-slate-200">
                    <div data-boundary-view class="h-72 w-full bg-slate-100 sm:h-80"></div>
                </div>
            </div>
        </section>
    @endif

    <livewire:assets.asset-documents :asset="$this->asset" />

    @if ($latestMutation)
        <section class="rounded-2xl border border-slate-200 border-l-4 border-l-blue-500 bg-slate-50 p-5 shadow-sm sm:p-6">
            <div class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100 text-blue-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/></svg>
                </span>
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Mutasi Terakhir</p>
            </div>
            <div class="mt-3 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">Jenis</p>
                    <p class="mt-1 text-sm font-medium text-slate-900">{{ $mutationType ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">Tanggal</p>
                    <p class="mt-1 text-sm font-medium text-slate-900">{{ $latestMutation->mutation_date?->format('d M Y') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">Pemegang</p>
                    <p class="mt-1 text-sm font-medium text-slate-900">{{ $latestMutation->AssetsMutationemployee?->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">Lokasi</p>
                    <p class="mt-1 text-sm font-medium text-slate-900">
                        {{ $latestMutation->AssetsMutationlocation?->name ?? '-' }}
                        @if ($latestMutation->AssetsMutationsubLocation?->name)
                            / {{ $latestMutation->AssetsMutationsubLocation->name }}
                        @endif
                    </p>
                </div>
            </div>
        </section>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap gap-1 border-b border-slate-200 px-3 pt-3" role="tablist" aria-label="Riwayat aset">
            @foreach ([
                'mutasi' => 'Mutasi',
                'monitoring' => 'Monitoring',
                'pemeliharaan' => 'Pemeliharaan',
                'penghapusan' => 'Penghapusan',
                'pajak' => 'Pajak',
            ] as $key => $label)
                <button
                    type="button"
                    wire:click="setTab('{{ $key }}')"
                    role="tab"
                    aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
                    class="-mb-px rounded-t-lg border-b-2 px-3 py-2 text-xs font-medium {{ $tab === $key ? 'border-teal-500 text-teal-700' : 'border-transparent text-slate-500 hover:text-slate-800' }}"
                >
                    {{ $label }} ({{ $tabCounts[$key] ?? 0 }})
                </button>
            @endforeach
        </div>

        @if ($tab === 'mutasi')
        <div class="grid gap-3 p-4 md:grid-cols-2 2xl:hidden">
            @forelse ($items as $mutation)
                <article wire:key="asset-mutation-mobile-{{ $mutation->getKey() }}" class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-3"><div class="min-w-0"><p class="text-sm font-semibold text-slate-900">{{ $mutation->transactionStatus?->name ?? 'Mutasi' }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $mutation->mutation_date?->format('d M Y') ?? '-' }} · {{ $mutation->mutations_number }}</p></div><span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">{{ $mutation->MutationCondition?->name ?? '-' }}</span></div>
                    <dl class="mt-3 grid grid-cols-2 gap-2 border-t border-slate-100 pt-3 text-xs"><div><dt class="text-xs uppercase tracking-wide text-slate-500">Pegawai</dt><dd class="mt-0.5 text-slate-700">{{ $mutation->AssetsMutationemployee?->name ?? '-' }}</dd></div><div><dt class="text-xs uppercase tracking-wide text-slate-500">Lokasi</dt><dd class="mt-0.5 text-slate-700">{{ $mutation->AssetsMutationlocation?->name ?? '-' }}@if ($mutation->AssetsMutationsubLocation?->name) / {{ $mutation->AssetsMutationsubLocation->name }}@endif</dd></div></dl>
                </article>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">Belum ada mutasi.</p>
            @endforelse
            @if ($items->hasPages())<div class="md:col-span-2"><x-table-pagination :paginator="$items" /></div>@endif
        </div>
        <div class="table-scroll relative hidden w-full xl:block">
            <table class="w-full min-w-[760px] divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr><th class="whitespace-nowrap px-5 py-3.5">Tanggal</th><th class="whitespace-nowrap px-5 py-3.5">Jenis</th><th class="whitespace-nowrap px-5 py-3.5">Pegawai</th><th class="whitespace-nowrap px-5 py-3.5">Lokasi</th><th class="whitespace-nowrap px-5 py-3.5">Kondisi</th><th class="whitespace-nowrap px-5 py-3.5">Nomor</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $mutation)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $mutation->mutation_date?->format('d/m/Y') ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $mutation->transactionStatus?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $mutation->AssetsMutationemployee?->name ?? '-' }}</td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $mutation->AssetsMutationlocation?->name ?? '-' }}
                                @if ($mutation->AssetsMutationsubLocation?->name)
                                    / {{ $mutation->AssetsMutationsubLocation->name }}
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $mutation->MutationCondition?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">{{ $mutation->mutations_number }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada mutasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <x-table-pagination :paginator="$items" />
        </div>
        @elseif ($tab === 'monitoring')
        <div class="grid gap-3 p-4 md:grid-cols-2 2xl:hidden">
            @forelse ($items as $item)
                <article wire:key="asset-monitoring-mobile-{{ $item->getKey() }}" class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-3"><div><p class="text-sm font-semibold text-slate-900">{{ $item->monitoring_date ? \Illuminate\Support\Carbon::parse($item->monitoring_date)->format('d M Y') : '-' }}</p><p class="mt-0.5 text-xs text-slate-500">Oleh {{ $item->user?->name ?? '-' }}</p></div><p class="text-xs text-slate-500">{{ $item->MonitoringoldCondition?->name ?? '-' }} <span class="text-slate-400">→</span> <span class="font-semibold text-slate-800">{{ $item->MonitoringNewCondition?->name ?? '-' }}</span></p></div>
                    @if ($item->desc)<p class="mt-3 border-t border-slate-100 pt-2 text-xs text-slate-600">{{ $item->desc }}</p>@endif
                </article>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">Belum ada monitoring.</p>
            @endforelse
            @if ($items->hasPages())<div class="md:col-span-2"><x-table-pagination :paginator="$items" /></div>@endif
        </div>
        <div class="table-scroll relative hidden w-full xl:block">
            <table class="w-full min-w-[760px] divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr><th class="whitespace-nowrap px-5 py-3.5">Tanggal</th><th class="whitespace-nowrap px-5 py-3.5">Kondisi Lama</th><th class="whitespace-nowrap px-5 py-3.5">Kondisi Baru</th><th class="whitespace-nowrap px-5 py-3.5">Oleh</th><th class="whitespace-nowrap px-5 py-3.5">Catatan</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $item->monitoring_date ? \Illuminate\Support\Carbon::parse($item->monitoring_date)->format('d/m/Y') : '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $item->MonitoringoldCondition?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $item->MonitoringNewCondition?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $item->user?->name ?? '-' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->desc ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada monitoring.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <x-table-pagination :paginator="$items" />
        </div>
        @elseif ($tab === 'pemeliharaan')
        <div class="grid gap-3 p-4 md:grid-cols-2 2xl:hidden">
            @forelse ($items as $item)
                <article wire:key="asset-maintenance-mobile-{{ $item->getKey() }}" class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-3"><div><p class="text-sm font-semibold text-slate-900">{{ $item->service_type }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $item->maintenance_date ? \Illuminate\Support\Carbon::parse($item->maintenance_date)->format('d M Y') : '-' }}</p></div><p class="text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $item->service_cost, 0, ',', '.') }}</p></div>
                    <p class="mt-2 text-xs text-slate-600">{{ $item->location_service }}</p>
                    @if ($item->desc)<p class="mt-2 border-t border-slate-100 pt-2 text-xs text-slate-600">{{ $item->desc }}</p>@endif
                </article>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">Belum ada pemeliharaan.</p>
            @endforelse
            @if ($items->hasPages())<div class="md:col-span-2"><x-table-pagination :paginator="$items" /></div>@endif
        </div>
        <div class="table-scroll relative hidden w-full xl:block">
            <table class="w-full min-w-[760px] divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr><th class="whitespace-nowrap px-5 py-3.5">Tanggal</th><th class="whitespace-nowrap px-5 py-3.5">Jenis</th><th class="whitespace-nowrap px-5 py-3.5">Lokasi Service</th><th class="whitespace-nowrap px-5 py-3.5 text-right">Biaya</th><th class="whitespace-nowrap px-5 py-3.5">Catatan</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $item->maintenance_date ? \Illuminate\Support\Carbon::parse($item->maintenance_date)->format('d/m/Y') : '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $item->service_type }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->location_service }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums text-slate-700">Rp {{ number_format((float) $item->service_cost, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->desc ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada pemeliharaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <x-table-pagination :paginator="$items" />
        </div>
        @elseif ($tab === 'penghapusan')
        <div class="grid gap-3 p-4 md:grid-cols-2 2xl:hidden">
            @forelse ($items as $item)
                <article wire:key="asset-disposal-mobile-{{ $item->getKey() }}" class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-3"><div><p class="text-sm font-semibold text-slate-900">{{ ucwords($item->disposal_process) }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $item->disposal_date ? \Illuminate\Support\Carbon::parse($item->disposal_date)->format('d M Y') : '-' }} · {{ $item->disposals_number }}</p></div><p class="text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $item->disposal_value, 0, ',', '.') }}</p></div>
                    <p class="mt-2 border-t border-slate-100 pt-2 text-xs text-slate-600">{{ $item->disposal_reason }}</p>
                </article>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">Belum ada penghapusan.</p>
            @endforelse
            @if ($items->hasPages())<div class="md:col-span-2"><x-table-pagination :paginator="$items" /></div>@endif
        </div>
        <div class="table-scroll relative hidden w-full xl:block">
            <table class="w-full min-w-[760px] divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr><th class="whitespace-nowrap px-5 py-3.5">Tanggal</th><th class="whitespace-nowrap px-5 py-3.5">Nomor</th><th class="whitespace-nowrap px-5 py-3.5">Proses</th><th class="whitespace-nowrap px-5 py-3.5 text-right">Nilai</th><th class="whitespace-nowrap px-5 py-3.5">Alasan</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $item->disposal_date ? \Illuminate\Support\Carbon::parse($item->disposal_date)->format('d/m/Y') : '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">{{ $item->disposals_number }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ ucwords($item->disposal_process) }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums text-slate-700">Rp {{ number_format((float) $item->disposal_value, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->disposal_reason }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada penghapusan.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <x-table-pagination :paginator="$items" />
        </div>
        @elseif ($tab === 'pajak')
        <div class="grid gap-3 p-4 md:grid-cols-2 2xl:hidden">
            @forelse ($items as $tax)
                <article wire:key="asset-tax-mobile-{{ $tax->getKey() }}" class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-3"><div><p class="text-sm font-semibold text-slate-900">{{ $tax->taxType?->name ?? '-' }}</p><p class="mt-0.5 text-xs text-slate-500">Tahun {{ $tax->tax_year }} · jatuh tempo {{ $tax->due_date?->format('d M Y') ?? '-' }}</p></div><span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium {{ $tax->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : ($tax->payment_status === 'overdue' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">{{ ucfirst($tax->payment_status) }}</span></div>
                    <dl class="mt-3 grid grid-cols-2 gap-2 border-t border-slate-100 pt-3 text-xs"><div><dt class="text-xs uppercase tracking-wide text-slate-500">Nominal</dt><dd class="mt-0.5 font-semibold tabular-nums text-slate-800">Rp {{ number_format((float) $tax->tax_amount, 0, ',', '.') }}</dd></div><div><dt class="text-xs uppercase tracking-wide text-slate-500">Denda</dt><dd class="mt-0.5 font-semibold tabular-nums text-slate-800">Rp {{ number_format((float) $tax->penalty_amount, 0, ',', '.') }}</dd></div></dl>
                </article>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">Belum ada pajak.</p>
            @endforelse
            @if ($items->hasPages())<div class="md:col-span-2"><x-table-pagination :paginator="$items" /></div>@endif
        </div>
        <div class="table-scroll relative hidden w-full xl:block">
            <table class="w-full min-w-[760px] divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr><th class="whitespace-nowrap px-5 py-3.5">Jenis</th><th class="whitespace-nowrap px-5 py-3.5">Tahun</th><th class="whitespace-nowrap px-5 py-3.5 text-right">Nominal</th><th class="whitespace-nowrap px-5 py-3.5 text-right">Denda</th><th class="whitespace-nowrap px-5 py-3.5">Jatuh Tempo</th><th class="whitespace-nowrap px-5 py-3.5">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $tax)
                        <tr>
                            <td class="px-5 py-4 text-slate-700">{{ $tax->taxType?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $tax->tax_year }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums text-slate-700">Rp {{ number_format((float) $tax->tax_amount, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums text-slate-700">Rp {{ number_format((float) $tax->penalty_amount, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $tax->due_date?->format('d/m/Y') ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-full px-2.5 py-1 text-xs font-medium
                                    {{ $tax->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : ($tax->payment_status === 'overdue' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ ucfirst($tax->payment_status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada pajak.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <x-table-pagination :paginator="$items" />
        </div>
        @endif
    </section>

    @include('partials.confirm-delete-asset')
</div>
