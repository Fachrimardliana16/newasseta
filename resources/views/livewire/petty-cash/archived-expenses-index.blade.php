<div class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <a href="{{ route('app.petty-cash.expenses.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800"><svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Pengeluaran Kas Kecil</a>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Arsip Pengeluaran Kas Kecil</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Pengeluaran yang dihapus tetap tersimpan untuk audit.</p>
        </div>
        <p class="text-xs text-slate-500">{{ $expenses->total() }} arsip</p>
    </div>

    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 sm:gap-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Total Arsip</p><p class="mt-2 text-xl font-semibold tabular-nums text-slate-900">{{ number_format((int) ($stats->expenses_count ?? 0), 0, ',', '.') }}</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Nilai Dihapus</p><p class="mt-2 text-xl font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) ($stats->amount_total ?? 0), 0, ',', '.') }}</p></div>
        <div class="col-span-2 rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm sm:col-span-1"><p class="text-xs font-medium uppercase tracking-wide text-amber-800 sm:text-xs">Catatan Audit</p><p class="mt-1 text-xs leading-relaxed text-amber-800">Arsip tidak dapat dipulihkan dari halaman ini.</p></div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <input type="search" wire:model.live.debounce.300ms="q" placeholder="Nomor, penerima, alasan…" aria-label="Cari arsip" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
            <select wire:model.live="category" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500"><option value="">Semua kategori</option>@foreach ($categories as $item)<option value="{{ $item->id }}">{{ $item->name }}</option>@endforeach</select>
            <input type="date" wire:model.live.debounce.400ms="start_date" aria-label="Dari tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
            <input type="date" wire:model.live.debounce.400ms="end_date" aria-label="Sampai tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
        </div>
        <div class="mt-3 flex items-center justify-between"><button type="button" wire:click="resetFilters" class="text-xs font-medium text-slate-500 hover:text-slate-800">Reset filter</button><select wire:model.live="perPage" class="w-20 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs">@foreach ([10, 25, 50] as $size)<option value="{{ $size }}">{{ $size }}</option>@endforeach</select></div>
    </div>

    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($expenses as $expense)
            <article wire:key="pc-archive-mobile-{{ $expense->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $expense->expense_number ?: '#'.$expense->original_id }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $expense->date?->translatedFormat('d M Y') }} · {{ $expense->category?->name ?? '-' }}</p>
                        <p class="mt-1 truncate text-xs text-slate-700">{{ $expense->recipient }}</p>
                    </div>
                    <p class="shrink-0 text-sm font-semibold tabular-nums text-slate-700">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</p>
                </div>
                <div class="mt-3 rounded-xl bg-rose-50 px-3 py-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-rose-700">Alasan</p>
                    <p class="mt-0.5 line-clamp-3 text-xs text-rose-800">{{ $expense->deletion_reason ?: '-' }}</p>
                </div>
                <p class="mt-2 text-xs text-slate-500">Dihapus {{ $expense->deleted_at?->format('d M Y H:i') }} oleh {{ $expense->deletedBy?->name ?? '-' }}</p>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm md:col-span-2"><p class="text-sm font-medium text-slate-900">Arsip kosong</p><p class="mt-1 text-xs text-slate-500">Belum ada pengeluaran yang dihapus.</p></div>
        @endforelse
        @if ($expenses->hasPages())<div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><x-table-pagination :paginator="$expenses" /></div>@endif
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll"><table class="w-full min-w-[860px] divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500"><tr><th class="px-5 py-3.5">Nomor</th><th class="px-5 py-3.5">Tanggal</th><th class="px-5 py-3.5">Kategori</th><th class="px-5 py-3.5">Penerima</th><th class="px-5 py-3.5 text-right">Nominal</th><th class="px-5 py-3.5">Alasan</th><th class="px-5 py-3.5">Dihapus</th></tr></thead>
            <tbody class="divide-y divide-slate-100">@forelse ($expenses as $expense)<tr wire:key="pc-archive-{{ $expense->id }}" class="hover:bg-slate-50/60"><td class="px-5 py-4 font-medium text-slate-900">{{ $expense->expense_number ?: '#'.$expense->original_id }}</td><td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $expense->date?->translatedFormat('d M Y') }}</td><td class="px-5 py-4 text-slate-600">{{ $expense->category?->name ?? '-' }}</td><td class="px-5 py-4 text-slate-700">{{ $expense->recipient }}</td><td class="whitespace-nowrap px-5 py-4 text-right font-medium tabular-nums text-slate-700">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</td><td class="max-w-[18rem] px-5 py-4"><p class="line-clamp-2 text-xs text-slate-600">{{ $expense->deletion_reason ?: '-' }}</p></td><td class="px-5 py-4 text-xs text-slate-500">{{ $expense->deletedBy?->name ?? '-' }}<br><span class="text-xs">{{ $expense->deleted_at?->format('d M Y H:i') }}</span></td></tr>@empty<tr><td colspan="7" class="px-6 py-16 text-center text-sm text-slate-500">Arsip kosong.</td></tr>@endforelse</tbody>
        </table></div>
        <x-table-pagination :paginator="$expenses" />
    </div>
</div>
