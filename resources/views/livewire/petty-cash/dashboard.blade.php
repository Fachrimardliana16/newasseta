<div class="space-y-5">
    @if ($isLowBalance)
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <strong>Saldo kas kecil menipis.</strong> Saldo Rp {{ number_format($summary['cash'], 0, ',', '.') }} sudah berada pada atau di bawah ambang Rp {{ number_format($lowThreshold, 0, ',', '.') }}. Segera ajukan pengisian kas.
        </div>
    @endif

    <div class="flex flex-wrap items-end justify-between gap-3">
        @unless ($embedded)
            <div class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500 text-white shadow-sm">
                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75"/></svg>
                </span>
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Dashboard Kas Kecil</h1>
                    <p class="hidden mt-0.5 text-sm text-slate-500 sm:block">Saldo, pengisian, dan pengeluaran kas kecil bulan {{ now()->translatedFormat('F Y') }}.</p>
                </div>
            </div>
        @endunless
        <div class="flex flex-wrap items-center gap-2 {{ $embedded ? 'ml-auto' : '' }}">
            @can('create_petty_cash::deposit')<a href="{{ route('app.petty-cash.deposits.create') }}" wire:navigate.hover class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">Tambah Pengisian</a>@endcan
            @can('create_petty_cash::expense')<a href="{{ route('app.petty-cash.expenses.create') }}" wire:navigate.hover class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-800">Catat Pengeluaran</a>@endcan
        </div>
    </div>

    <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Saldo Kas Kecil</p><p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums {{ $balance < 0 ? 'text-rose-600' : 'text-slate-900' }} sm:text-2xl">Rp {{ number_format($balance, 0, ',', '.') }}</p><p class="mt-0.5 text-xs text-slate-500 sm:text-xs">Saldo tersedia</p></div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm"><p class="text-xs font-medium uppercase tracking-wide text-amber-700 sm:text-xs">BON Belum SPJ</p><p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-amber-800 sm:text-2xl">Rp {{ number_format($summary['bon'], 0, ',', '.') }}</p><p class="mt-0.5 text-xs text-amber-700 sm:text-xs">{{ $summary['bon_count'] }} BON menunggu verifikasi</p></div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm"><p class="text-xs font-medium uppercase tracking-wide text-emerald-700 sm:text-xs">Sudah SPJ</p><p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-emerald-800 sm:text-2xl">Rp {{ number_format($summary['spj'], 0, ',', '.') }}</p><p class="mt-0.5 text-xs text-emerald-700 sm:text-xs">Pengeluaran terverifikasi</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Pengisian Bulan Ini</p><p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-emerald-700 sm:text-2xl">Rp {{ number_format($depositsMonth, 0, ',', '.') }}</p><p class="mt-0.5 text-xs text-slate-500 sm:text-xs">Dana masuk</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Pengeluaran Bulan Ini</p><p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-rose-600 sm:text-2xl">Rp {{ number_format($expensesMonth, 0, ',', '.') }}</p><p class="mt-0.5 text-xs text-slate-500 sm:text-xs">{{ $expenseCount }} transaksi</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Total Aktivitas</p><p class="mt-2 text-lg font-semibold tabular-nums text-slate-900 sm:text-2xl">{{ $depositCount + $expenseTotalCount }}</p><p class="mt-0.5 text-xs text-slate-500 sm:text-xs">{{ $depositCount }} pengisian · {{ $expenseTotalCount }} pengeluaran</p></div>
    </div>

    <div class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_23rem]">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2"><div><h2 class="text-sm font-semibold text-slate-900">Arus Kas 6 Bulan</h2><p class="mt-0.5 text-xs text-slate-500">Perbandingan pengisian dan pengeluaran.</p></div><div class="flex items-center gap-4 text-xs text-slate-500"><span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-emerald-500"></span>Pengisian</span><span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-amber-400"></span>Pengeluaran</span></div></div>
            <div class="mt-6 flex h-48 items-end gap-3 sm:gap-5">@foreach ($months as $month)<div class="flex min-w-0 flex-1 flex-col items-center gap-2"><div class="flex h-36 w-full items-end justify-center gap-1"><div class="w-1/2 max-w-6 rounded-t-md bg-emerald-500" style="height: {{ $month['deposit'] > 0 ? max(3, round($month['deposit'] / $chartMax * 100)) : 1 }}%" title="Pengisian {{ $month['label'] }}: Rp {{ number_format($month['deposit'], 0, ',', '.') }}"></div><div class="w-1/2 max-w-6 rounded-t-md bg-amber-400" style="height: {{ $month['expense'] > 0 ? max(3, round($month['expense'] / $chartMax * 100)) : 1 }}%" title="Pengeluaran {{ $month['label'] }}: Rp {{ number_format($month['expense'], 0, ',', '.') }}"></div></div><span class="text-xs font-medium text-slate-500 sm:text-xs">{{ $month['label'] }}</span></div>@endforeach</div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2"><div><h2 class="text-sm font-semibold text-slate-900">Kategori Bulan Ini</h2><p class="mt-0.5 text-xs text-slate-500">Pengeluaran per kategori.</p></div><a href="{{ route('app.petty-cash.expenses.index') }}" wire:navigate class="text-xs font-semibold text-blue-700">Semua</a></div>
            <div class="mt-4 space-y-3">@forelse ($categoryTotals as $total)<div class="flex items-center justify-between gap-3"><div class="min-w-0"><p class="truncate text-xs font-semibold text-slate-800">{{ $categories->get($total->category_id)?->name ?? '-' }}</p><p class="text-xs text-slate-500">{{ $total->expenses_count }} transaksi</p></div><p class="shrink-0 text-xs font-semibold tabular-nums text-slate-700">Rp {{ number_format((float) $total->amount_total, 0, ',', '.') }}</p></div>@empty<p class="py-8 text-center text-xs text-slate-500">Belum ada pengeluaran bulan ini.</p>@endforelse</div>
        </section>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between gap-2"><div><h2 class="text-sm font-semibold text-slate-900">Pengeluaran Terbaru</h2><p class="mt-0.5 text-xs text-slate-500">Enam pengeluaran terakhir.</p></div><a href="{{ route('app.petty-cash.expenses.index') }}" wire:navigate class="text-xs font-semibold text-blue-700">Semua →</a></div>
        <div class="mt-3 divide-y divide-slate-100">@forelse ($recentExpenses as $expense)<a href="{{ route('app.petty-cash.expenses.show', $expense) }}" wire:navigate.hover class="flex items-center gap-3 py-3 hover:bg-slate-50/60"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700"><svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75"/></svg></span><div class="min-w-0 flex-1"><p class="truncate text-xs font-semibold text-slate-800">{{ $expense->recipient }} <span class="font-normal text-slate-500">· {{ $expense->category?->name }}</span></p><p class="mt-0.5 text-xs text-slate-500">{{ $expense->date?->translatedFormat('d M Y') }} · {{ $expense->expense_number }}</p></div><p class="shrink-0 text-xs font-semibold tabular-nums text-rose-600">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</p></a>@empty<p class="py-10 text-center text-xs text-slate-500">Belum ada pengeluaran kas kecil.</p>@endforelse</div>
    </section>
</div>
