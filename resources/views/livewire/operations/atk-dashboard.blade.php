<div class="space-y-5">
    @if ($lowCount > 0 || $outCount > 0)
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            <strong>Perhatian stok ATK.</strong>
            @if ($outCount > 0)
                {{ number_format($outCount, 0, ',', '.') }} barang stoknya habis.
            @endif
            @if ($lowCount > 0)
                {{ number_format($lowCount, 0, ',', '.') }} barang stoknya menipis.
            @endif
            Segera lakukan penambahan stok.
        </div>
    @endif

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-slate-900">Analisa Stok &amp; Pengambilan ATK</h2>
            <p class="mt-0.5 text-xs text-slate-500">Ringkasan persediaan, FIFO, dan pengambilan bulan {{ \App\Support\Wib::now()->translatedFormat('F Y') }}.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('app.atk') }}" wire:navigate class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Daftar Barang</a>
            <a href="{{ route('app.atk.stock') }}" wire:navigate class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800">Stok &amp; Pengambilan</a>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="min-w-0 text-xs font-medium uppercase tracking-wide text-slate-500">Jenis Barang</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75"/></svg>
                </span>
            </div>
            <p class="mt-2 text-lg font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">{{ number_format($itemsTotal, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500">{{ number_format($stockTotal, 0, ',', '.') }} unit stok tersedia</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="min-w-0 text-xs font-medium uppercase tracking-wide text-slate-500">Stok Menipis</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </span>
            </div>
            <p class="mt-2 text-lg font-semibold leading-tight tabular-nums {{ $lowCount > 0 ? 'text-amber-700' : 'text-slate-900' }} sm:text-2xl">{{ number_format($lowCount, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500">Ambang {{ number_format($threshold, 0, ',', '.') }} / min. barang</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="min-w-0 text-xs font-medium uppercase tracking-wide text-slate-500">Stok Habis</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $outCount > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-500' }}">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                </span>
            </div>
            <p class="mt-2 text-lg font-semibold leading-tight tabular-nums {{ $outCount > 0 ? 'text-rose-600' : 'text-slate-900' }} sm:text-2xl">{{ number_format($outCount, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500">Tidak tersedia</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="min-w-0 text-xs font-medium uppercase tracking-wide text-slate-500">Nilai Persediaan</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format($stockValue, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500">Total nilai stok</p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Stok Masuk Bulan Ini</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-emerald-700 sm:text-xl">{{ number_format($inQty, 0, ',', '.') }} <span class="text-xs font-medium text-slate-500">unit</span></p>
            <p class="mt-0.5 text-xs text-slate-500">{{ number_format($inCount, 0, ',', '.') }} transaksi masuk</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Pengambilan Bulan Ini</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-rose-600 sm:text-xl">{{ number_format($outQty, 0, ',', '.') }} <span class="text-xs font-medium text-slate-500">unit</span></p>
            <p class="mt-0.5 text-xs text-slate-500">{{ number_format($outCountMonth, 0, ',', '.') }} transaksi pengambilan</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Rata-rata per Pengambilan</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-slate-900 sm:text-xl">{{ $outCountMonth > 0 ? number_format($outQty / $outCountMonth, 1, ',', '.') : '0' }} <span class="text-xs font-medium text-slate-500">unit</span></p>
            <p class="mt-0.5 text-xs text-slate-500">Bulan berjalan</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Batch FIFO Aktif</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-slate-900 sm:text-xl">{{ $oldestLots->count() }} <span class="text-xs font-medium text-slate-500">batch terlama</span></p>
            <p class="mt-0.5 text-xs text-slate-500">Pengambilan memakai batch tertua</p>
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_23rem]">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Arus Stok 6 Bulan</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Perbandingan stok masuk dan pengambilan (unit).</p>
                </div>
                <div class="flex items-center gap-4 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-emerald-600"></span>Masuk</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-rose-400"></span>Pengambilan</span>
                </div>
            </div>
            <div class="mt-6 flex h-48 items-end gap-3 sm:gap-5">
                @foreach ($months as $month)
                    @php
                        $inHeight = $month['in_qty'] > 0 ? max(3, round($month['in_qty'] / $chartMax * 100)) : 1;
                        $outHeight = $month['out_qty'] > 0 ? max(3, round($month['out_qty'] / $chartMax * 100)) : 1;
                    @endphp
                    <div class="flex min-w-0 flex-1 flex-col items-center gap-2">
                        <div class="flex h-36 w-full items-end justify-center gap-1">
                            <div class="w-1/2 max-w-6 rounded-t-md bg-emerald-600/90 transition hover:bg-emerald-700" style="height: {{ $inHeight }}%" title="Masuk {{ $month['label'] }}: {{ number_format($month['in_qty'], 0, ',', '.') }} unit"></div>
                            <div class="w-1/2 max-w-6 rounded-t-md bg-rose-400 transition hover:bg-rose-500" style="height: {{ $outHeight }}%" title="Pengambilan {{ $month['label'] }}: {{ number_format($month['out_qty'], 0, ',', '.') }} unit"></div>
                        </div>
                        <span class="text-xs font-medium text-slate-500">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Barang Paling Diambil</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Bulan ini.</p>
                </div>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($topItems as $index => $row)
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg {{ $index === 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-500' }} text-xs font-bold">{{ $index + 1 }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-semibold text-slate-800">{{ $row->item?->name ?? 'Barang dihapus' }}</p>
                            <p class="text-xs text-slate-500">{{ $row->item?->category ?: 'Tanpa kategori' }} · {{ number_format((int) $row->transactions_count, 0, ',', '.') }} transaksi</p>
                        </div>
                        <p class="shrink-0 text-xs font-semibold tabular-nums text-slate-700">{{ number_format((int) $row->total_qty, 0, ',', '.') }} {{ $row->item?->unit }}</p>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-500">Belum ada pengambilan bulan ini.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="grid gap-4 xl:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Pengambil Terbanyak</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Total unit bulan ini.</p>
                </div>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($topRecipients as $index => $recipient)
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg {{ $index === 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-500' }} text-xs font-bold">{{ $index + 1 }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-semibold text-slate-800">{{ $recipient->recipient_name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $recipient->department_name ?: 'Tanpa bagian' }} · {{ number_format((int) $recipient->transactions_count, 0, ',', '.') }} transaksi</p>
                        </div>
                        <p class="shrink-0 text-xs font-semibold tabular-nums text-slate-700">{{ number_format((int) $recipient->total_qty, 0, ',', '.') }} unit</p>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-500">Belum ada data pengambil bulan ini.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Stok Perlu Perhatian</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Stok menipis atau habis.</p>
                </div>
                <a href="{{ route('app.atk', ['low' => 1]) }}" wire:navigate class="text-xs font-semibold text-blue-700">Lihat semua</a>
            </div>
            <div class="mt-4 space-y-2">
                @forelse ($lowStockItems as $item)
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-100 px-3 py-2">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-slate-800">{{ $item->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $item->barcode ?: 'Tanpa barcode' }} · min. {{ number_format($item->min_stock, 0, ',', '.') }} {{ $item->unit }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold {{ (int) $item->stock <= 0 ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ (int) $item->stock <= 0 ? 'Habis' : number_format($item->stock, 0, ',', '.').' '.$item->unit }}
                        </span>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-500">Semua stok aman.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="grid gap-4 xl:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Batch FIFO Terlama</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Gunakan stok lama lebih dulu.</p>
                </div>
            </div>
            <div class="mt-4 space-y-2">
                @forelse ($oldestLots as $lot)
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-100 px-3 py-2">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-slate-800">{{ $lot->item?->name ?? 'Barang dihapus' }}</p>
                            <p class="text-xs text-slate-500">Batch masuk {{ $lot->received_date?->format('d/m/Y') }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700">Sisa {{ number_format((int) $lot->remaining, 0, ',', '.') }} {{ $lot->item?->unit }}</span>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-500">Tidak ada batch stok tersisa.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Pengambilan Terbaru</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Transaksi pengambilan terakhir.</p>
                </div>
                <a href="{{ route('app.atk.stock') }}" wire:navigate class="text-xs font-semibold text-blue-700">Riwayat lengkap</a>
            </div>
            <div class="mt-3 divide-y divide-slate-100">
                @forelse ($recentPickups as $movement)
                    <div class="flex items-start justify-between gap-2 py-2.5">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-slate-800">{{ $movement->item?->name ?? 'Barang dihapus' }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }} · {{ $movement->recipient_name ?: 'Tanpa nama' }}@if ($movement->department_name) · {{ $movement->department_name }}@endif</p>
                            @if ($movement->purpose)<p class="mt-0.5 truncate text-xs text-slate-500">{{ $movement->purpose }}</p>@endif
                        </div>
                        <span class="shrink-0 rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-600">-{{ number_format($movement->quantity, 0, ',', '.') }} {{ $movement->item?->unit }}</span>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-500">Belum ada pengambilan ATK.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
