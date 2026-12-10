<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="min-w-0">
            <a href="{{ route('app.requests.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Permintaan Barang
            </a>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $assetRequest->document_number }}</h1>
                <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $assetRequest->status_request ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                    {{ $assetRequest->status_request ? 'Disetujui Lengkap' : 'Belum Disetujui' }}
                </span>
                <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ match ($assetRequest->purchase_status) {
                    'purchased' => 'bg-emerald-50 text-emerald-700',
                    'in_progress' => 'bg-amber-50 text-amber-700',
                    'cancelled' => 'bg-rose-50 text-rose-700',
                    default => 'bg-slate-100 text-slate-600',
                } }}">{{ $assetRequest->purchase_status_label }}</span>
            </div>
            <p class="mt-1 text-sm text-slate-500">{{ $assetRequest->date?->format('d M Y') }} · {{ $assetRequest->total_items }} jenis · {{ $assetRequest->total_quantity }} unit</p>
        </div>

        <div class="flex flex-wrap gap-2">
            @if ($assetRequest->docs && auth()->user()?->can('view_asset::requests'))
                <a href="{{ route('app.requests.document', $assetRequest) }}" target="_blank" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50" rel="noopener noreferrer">Lampiran</a>
            @endif
            @if (in_array($assetRequest->purchase_status, ['pending', 'in_progress'], true) && ! $assetRequest->status_request && auth()->user()?->can('approve_asset::requests'))
                <a href="{{ route('app.requests.approve', $assetRequest) }}" wire:navigate class="rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2 text-sm font-semibold text-amber-800 hover:bg-amber-100">Kelola Persetujuan</a>
            @endif
            @if ($assetRequest->purchase_status === 'pending' && auth()->user()?->can('update_asset::requests'))
                <a href="{{ route('app.requests.edit', $assetRequest) }}" wire:navigate class="rounded-xl bg-blue-900 px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-800">Edit</a>
            @endif
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <h2 class="text-sm font-semibold text-slate-900">Informasi Permintaan</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Pemohon</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-800">{{ $assetRequest->requestedBy?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Bagian</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $assetRequest->department?->name ?? $assetRequest->cabangUnit?->nama ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Sub Bagian</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $assetRequest->subDepartment?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Asal</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $assetRequest->request_origin_type === 'cabang' ? 'Cabang & Unit' : 'Kantor Pusat' }}</dd>
                </div>
            </dl>
            @if ($assetRequest->desc)
                <p class="mt-4 border-t border-slate-100 pt-4 text-sm text-slate-600">{{ $assetRequest->desc }}</p>
            @endif
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-semibold text-slate-900">Persetujuan</h2>
            <ul class="mt-4 space-y-2.5">
                @foreach ($approvalStages as $field => $label)
                    <li class="flex items-center justify-between gap-2 text-xs">
                        <span class="text-slate-600">{{ $label }}</span>
                        <span class="font-medium {{ $assetRequest->{$field} ? 'text-emerald-700' : 'text-slate-500' }}">{{ $assetRequest->{$field} ? 'Disetujui' : 'Belum' }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-sm font-semibold text-slate-900">Daftar Barang</h2>
            <p class="mt-0.5 text-xs text-slate-500">Jumlah yang diminta dan yang sudah dibeli.</p>
        </div>
        <div class="grid gap-3 p-4 md:grid-cols-2 2xl:hidden">
            @forelse ($assetRequest->items as $item)
                <article class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $item->asset_name }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $item->category?->display_name ?? '-' }} · {{ $item->location?->name ?? '-' }}@if ($item->subLocation?->name) / {{ $item->subLocation->name }}@endif</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ $item->quantity }} diminta</span>
                    </div>
                    @if ($item->purpose)<p class="mt-2 text-xs text-slate-600">{{ $item->purpose }}</p>@endif
                    <dl class="mt-3 grid grid-cols-3 gap-2 border-t border-slate-100 pt-3 text-center">
                        <div><dt class="text-xs uppercase tracking-wide text-slate-500">Diminta</dt><dd class="mt-0.5 text-sm font-semibold tabular-nums text-slate-800">{{ $item->quantity }}</dd></div>
                        <div><dt class="text-xs uppercase tracking-wide text-slate-500">Dibeli</dt><dd class="mt-0.5 text-sm font-semibold tabular-nums text-slate-800">{{ $item->purchased_count }}</dd></div>
                        <div><dt class="text-xs uppercase tracking-wide text-slate-500">Sisa</dt><dd class="mt-0.5 text-sm font-semibold tabular-nums {{ $item->remaining_quantity > 0 ? 'text-amber-700' : 'text-emerald-700' }}">{{ $item->remaining_quantity }}</dd></div>
                    </dl>
                </article>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">Belum ada barang.</p>
            @endforelse
        </div>
        <div class="table-scroll hidden xl:block">
            <table class="w-full min-w-[680px] divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/90 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3">Barang</th>
                        <th class="whitespace-nowrap px-5 py-3">Kategori</th>
                        <th class="whitespace-nowrap px-5 py-3">Lokasi</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Diminta</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Dibeli</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Sisa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($assetRequest->items as $item)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-900">{{ $item->asset_name }}</p>
                                @if ($item->purpose)
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $item->purpose }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->category?->display_name ?? '-' }}</td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->location?->name ?? '-' }}
                                @if ($item->subLocation?->name)
                                    <span class="block text-xs text-slate-500">{{ $item->subLocation->name }}</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums text-slate-700">{{ $item->quantity }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums font-semibold text-slate-900">{{ $item->purchased_count }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right tabular-nums {{ $item->remaining_quantity > 0 ? 'text-amber-700' : 'text-emerald-700' }}">{{ $item->remaining_quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-sm font-semibold text-slate-900">Riwayat Pembelian</h2>
            <p class="mt-0.5 text-xs text-slate-500">Aset yang dihasilkan dari permintaan ini.</p>
        </div>
        <div class="grid gap-3 p-4 md:grid-cols-2 2xl:hidden">
            @forelse ($assetRequest->purchases as $purchase)
                <article class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $purchase->asset_name }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $purchase->purchase_date?->format('d M Y') ?? '-' }} · {{ $purchase->brand ?? '-' }}</p>
                        </div>
                        <p class="shrink-0 text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $purchase->price, 0, ',', '.') }}</p>
                    </div>
                    <p class="mt-2 font-mono text-xs text-slate-500">{{ $purchase->assets_number }}</p>
                    @if ($purchase->asset)
                        <a href="{{ route('app.assets.show', $purchase->asset) }}" wire:navigate class="mt-2 inline-flex text-xs font-semibold text-blue-700 hover:underline">Lihat aset →</a>
                    @endif
                </article>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">Belum ada pembelian.</p>
            @endforelse
        </div>
        <div class="table-scroll hidden xl:block">
            <table class="w-full min-w-[760px] divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/90 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3">Tanggal</th>
                        <th class="whitespace-nowrap px-5 py-3">Nomor Aset</th>
                        <th class="whitespace-nowrap px-5 py-3">Barang</th>
                        <th class="whitespace-nowrap px-5 py-3">Merek</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($assetRequest->purchases as $purchase)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $purchase->purchase_date?->format('d M Y') ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 font-mono text-xs text-slate-600">{{ $purchase->assets_number }}</td>
                            <td class="px-5 py-4 text-slate-700">
                                @if ($purchase->asset)
                                    <a href="{{ route('app.assets.show', $purchase->asset) }}" wire:navigate class="font-medium text-blue-700 hover:underline">{{ $purchase->asset_name }}</a>
                                @else
                                    {{ $purchase->asset_name }}
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $purchase->brand ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $purchase->price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada pembelian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
