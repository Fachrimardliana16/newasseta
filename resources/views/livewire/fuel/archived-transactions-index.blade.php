<div x-data="{ filtersOpen: false }" class="space-y-5">
    @php $activeFilters = collect([$q, $fuel_type, $start_date, $end_date])->filter(fn ($value) => trim((string) $value) !== '')->count(); @endphp

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <a href="{{ route('app.fuel.transactions.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Transaksi BBM
            </a>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Arsip Transaksi</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Transaksi yang dihapus tetap tersimpan untuk audit beserta alasan dan pelakunya.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <p class="mr-1 text-xs text-slate-500">{{ $transactions->total() }} arsip</p>
            <button type="button" @click="filtersOpen = !filtersOpen" :aria-expanded="filtersOpen.toString()" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M6 12h12M10 19h4"/></svg>
                Filter
                @if ($activeFilters > 0)<span class="rounded-full bg-blue-900 px-1.5 py-0.5 text-xs font-semibold text-white">{{ $activeFilters }}</span>@endif
            </button>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 sm:gap-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Total Arsip</p>
            <p class="mt-2 text-lg font-semibold tabular-nums text-slate-900 sm:text-2xl">{{ number_format((int) ($stats->transactions_count ?? 0), 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Nilai Dihapus</p>
            <p class="mt-2 break-words text-base font-semibold tabular-nums text-slate-900 sm:text-xl">Rp {{ number_format((float) ($stats->amount_total ?? 0), 0, ',', '.') }}</p>
        </div>
        <div class="col-span-2 rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm sm:col-span-1">
            <p class="text-xs font-medium uppercase tracking-wide text-amber-800 sm:text-xs">Catatan Audit</p>
            <p class="mt-1 text-xs leading-relaxed text-amber-800">Arsip tidak dapat dipulihkan dari halaman ini.</p>
        </div>
    </div>

    <div x-cloak x-show="filtersOpen" x-transition class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="mb-3 flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pencarian &amp; Filter</p>
            <button type="button" @click="filtersOpen = false" class="text-xs font-medium text-slate-500 hover:text-slate-700">Tutup</button>
        </div>
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <div class="xl:col-span-2">
                <div class="relative">
                    <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    <input type="search" wire:model.live.debounce.300ms="q" placeholder="Nomor, plat, alasan…" aria-label="Cari arsip" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>
            <select wire:model.live="fuel_type" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
                <option value="">Semua jenis BBM</option>
                @foreach ($fuelTypes as $type)<option value="{{ $type->id }}">{{ $type->name }}</option>@endforeach
            </select>
            <div class="grid grid-cols-2 gap-2">
                <input type="date" wire:model.live.debounce.400ms="start_date" aria-label="Dari tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
                <input type="date" wire:model.live.debounce.400ms="end_date" aria-label="Sampai tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
            </div>
        </div>
        <div class="mt-3 flex items-center justify-between gap-2">
            <button type="button" wire:click="resetFilters" class="text-xs font-medium text-slate-500 hover:text-slate-800">Reset filter</button>
            <select wire:model.live="perPage" class="w-20 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs">
                @foreach ([10, 25, 50] as $size)<option value="{{ $size }}">{{ $size }}</option>@endforeach
            </select>
        </div>
    </div>

    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($transactions as $transaction)
            <article wire:key="archive-mobile-{{ $transaction->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $transaction->transaction_number ?: '#'.$transaction->original_id }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $transaction->usage_date?->translatedFormat('d M Y') }} · {{ $transaction->license_plate }}</p>
                    </div>
                    <p class="shrink-0 text-sm font-semibold tabular-nums text-slate-700">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</p>
                </div>
                <div class="mt-3 rounded-xl bg-rose-50 px-3 py-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-rose-700">Alasan</p>
                    <p class="mt-0.5 text-xs leading-relaxed text-rose-800">{{ $transaction->deletion_reason ?: '-' }}</p>
                </div>
                <p class="mt-2 text-xs text-slate-500">Dihapus {{ $transaction->deleted_at?->format('d M Y H:i') }} oleh {{ $transaction->deletedBy?->name ?? '-' }}</p>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm"><p class="text-sm font-medium text-slate-900">Arsip kosong</p><p class="mt-1 text-xs text-slate-500">Belum ada transaksi yang dihapus.</p></div>
        @endforelse
        @if ($transactions->hasPages())
            <div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><x-table-pagination :paginator="$transactions" /></div>
        @endif
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll">
            <table class="w-full min-w-[900px] divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Nomor</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Kendaraan</th>
                        <th class="px-5 py-3.5 text-right">Jumlah</th>
                        <th class="px-5 py-3.5">Alasan</th>
                        <th class="px-5 py-3.5">Dihapus</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $transaction)
                        <tr wire:key="archive-row-{{ $transaction->id }}" class="hover:bg-slate-50/60">
                            <td class="px-5 py-4"><p class="font-medium text-slate-900">{{ $transaction->transaction_number ?: '#'.$transaction->original_id }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $transaction->fuel?->name }}</p></td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $transaction->usage_date?->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-4"><p class="font-medium text-slate-800">{{ $transaction->license_plate }}</p><p class="text-xs text-slate-500">{{ $transaction->owner }}</p></td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-medium tabular-nums text-slate-700">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
                            <td class="max-w-[18rem] px-5 py-4"><p class="line-clamp-2 text-xs text-slate-600" title="{{ $transaction->deletion_reason }}">{{ $transaction->deletion_reason ?: '-' }}</p></td>
                            <td class="px-5 py-4 text-xs text-slate-500"><p>{{ $transaction->deletedBy?->name ?? '-' }}</p><p class="text-xs">{{ $transaction->deleted_at?->format('d M Y H:i') }}</p></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-16 text-center"><p class="text-sm font-medium text-slate-900">Arsip kosong</p><p class="mt-1 text-xs text-slate-500">Belum ada transaksi yang dihapus.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-table-pagination :paginator="$transactions" />
    </div>
</div>
