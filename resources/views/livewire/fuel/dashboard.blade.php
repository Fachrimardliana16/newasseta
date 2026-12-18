<div class="space-y-5">
    @if ($anyLow)
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <strong>Saldo BBM menipis.</strong> Saldo sudah berada pada atau di bawah ambang Rp {{ number_format($lowThreshold, 0, ',', '.') }}. Segera ajukan deposit.
        </div>
    @endif

    <div class="flex flex-wrap items-end justify-between gap-3">
        @unless ($embedded)
            <div>
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-900 text-white shadow-sm">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.25c-3.6 4.2-6.75 7.35-6.75 11.25a6.75 6.75 0 0013.5 0c0-3.9-3.15-7.05-6.75-11.25z"/></svg>
                    </span>
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Dashboard BBM</h1>
                        <p class="hidden mt-0.5 text-sm text-slate-500 sm:block">Ringkasan saldo, pemakaian, dan kendaraan bulan {{ now()->translatedFormat('F Y') }}.</p>
                    </div>
                </div>
            </div>
        @endunless
        <div class="flex flex-wrap items-center gap-2 {{ $embedded ? 'ml-auto' : '' }}">
            @can('create_fuel::balance')
                <a href="{{ route('app.fuel.balances.create') }}" wire:navigate.hover class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Tambah Deposit</a>
            @endcan
            @can('create_fuel::transaction')
                <a href="{{ route('app.fuel.transactions.create') }}" wire:navigate.hover class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    Catat Transaksi
                </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="min-w-0 text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Total Saldo</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75"/></svg>
                </span>
            </div>
            <p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format($totalBalance, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500 sm:text-xs">Seluruh jenis BBM</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="min-w-0 text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Pemakaian Bulan Ini</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                </span>
            </div>
            <p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format($usageMonth, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500 sm:text-xs">{{ number_format($volumeMonth, 2, ',', '.') }} L · {{ $transactionsMonth }} transaksi</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="min-w-0 text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Deposit Bulan Ini</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                </span>
            </div>
            <p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-emerald-700 sm:text-2xl">Rp {{ number_format($depositsMonth, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500 sm:text-xs">Dana masuk bulan ini</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <p class="min-w-0 text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Kendaraan &amp; Peringatan</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $lowBalanceCount > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-500' }}">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </span>
            </div>
            <p class="mt-2 text-lg font-semibold tabular-nums text-slate-900 sm:text-2xl">{{ $vehicleCount }} <span class="text-xs font-medium text-slate-500">kendaraan</span></p>
            <p class="mt-0.5 text-xs sm:text-xs {{ $lowBalanceCount > 0 ? 'font-medium text-rose-600' : 'text-slate-500' }}">{{ $lowBalanceCount > 0 ? $lowBalanceCount.' jenis BBM saldo menipis' : 'Semua saldo aman' }}</p>
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_23rem]">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Arus Dana 6 Bulan</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Perbandingan deposit dan pemakaian.</p>
                </div>
                <div class="flex items-center gap-4 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-blue-700"></span>Deposit</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-amber-400"></span>Pemakaian</span>
                </div>
            </div>
            <div class="mt-6 flex h-48 items-end gap-3 sm:gap-5">
                @foreach ($months as $month)
                    @php
                        $depositHeight = $month['deposit'] > 0 ? max(3, round($month['deposit'] / $chartMax * 100)) : 1;
                        $usageHeight = $month['usage'] > 0 ? max(3, round($month['usage'] / $chartMax * 100)) : 1;
                    @endphp
                    <div class="flex min-w-0 flex-1 flex-col items-center gap-2">
                        <div class="flex h-36 w-full items-end justify-center gap-1">
                            <div class="w-1/2 max-w-6 rounded-t-md bg-blue-700/90 transition hover:bg-blue-800" style="height: {{ $depositHeight }}%" title="Deposit {{ $month['label'] }}: Rp {{ number_format($month['deposit'], 0, ',', '.') }}"></div>
                            <div class="w-1/2 max-w-6 rounded-t-md bg-amber-400 transition hover:bg-amber-500" style="height: {{ $usageHeight }}%" title="Pemakaian {{ $month['label'] }}: Rp {{ number_format($month['usage'], 0, ',', '.') }}"></div>
                        </div>
                        <span class="text-xs font-medium text-slate-500 sm:text-xs">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Kendaraan Teratas</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Pemakaian bulan ini.</p>
                </div>
                <a href="{{ route('app.fuel.vehicles.index') }}" wire:navigate class="text-xs font-semibold text-blue-700 hover:text-blue-900">Semua</a>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($topVehicles as $index => $vehicle)
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg {{ $index === 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-500' }} text-xs font-bold">{{ $index + 1 }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-semibold text-slate-800">{{ $vehicle->license_plate }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $vehicle->owner }} · {{ $vehicle->transactions_count }} trx</p>
                        </div>
                        <p class="shrink-0 text-xs font-semibold tabular-nums text-slate-700">Rp {{ number_format((float) $vehicle->amount_total, 0, ',', '.') }}</p>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-500">Belum ada pemakaian bulan ini.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="grid gap-4 xl:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Saldo per Jenis BBM</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Batas deposit dan pemakaian bulan ini.</p>
                </div>
                <a href="{{ route('app.fuel.balances.index') }}" wire:navigate class="text-xs font-semibold text-blue-700 hover:text-blue-900">Saldo →</a>
            </div>
            <div class="mt-4 space-y-4">
                @forelse ($cards as $card)
                    <div wire:key="fuel-card-{{ $card['type']->id }}" class="rounded-xl border {{ $card['is_low'] ? 'border-rose-200 bg-rose-50' : 'border-slate-200 bg-white' }} p-4">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $card['type']->name }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">Pemakaian bulan ini Rp {{ number_format($card['usage_month'], 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold tabular-nums {{ $card['is_low'] ? 'text-rose-700' : 'text-slate-900' }}">Rp {{ number_format($card['remaining'], 0, ',', '.') }}</p>
                                <p class="text-xs text-slate-500">dari Rp {{ number_format($card['max'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full {{ $card['is_low'] ? 'bg-rose-500' : 'bg-blue-700' }}" style="width: {{ min(100, $card['percent']) }}%"></div>
                        </div>
                        <div class="mt-2 flex flex-wrap items-center justify-between gap-x-2 gap-y-1 text-xs text-slate-500">
                            <span>{{ $card['percent'] }}% terisi · {{ $card['capacity'] === null ? 'tanpa batas' : 'kapasitas Rp '.number_format($card['capacity'], 0, ',', '.') }}</span>
                            @if ($card['is_low'])
                                <span class="font-semibold text-rose-600">Saldo menipis</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs text-slate-500">Belum ada jenis BBM. Tambahkan lewat menu Master.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Transaksi Terbaru</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Enam transaksi terakhir.</p>
                </div>
                <a href="{{ route('app.fuel.transactions.index') }}" wire:navigate class="text-xs font-semibold text-blue-700 hover:text-blue-900">Semua →</a>
            </div>
            <div class="mt-3 divide-y divide-slate-100">
                @forelse ($recentTransactions as $transaction)
                    <a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate.hover class="flex items-center gap-3 py-3 transition hover:bg-slate-50/60">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-xs font-semibold text-slate-800">{{ $transaction->license_plate }} <span class="font-normal text-slate-500">· {{ $transaction->fuel?->name }}</span></p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $transaction->usage_date?->translatedFormat('d M Y') }} · {{ $transaction->transaction_number ?: '#'.$transaction->id }}</p>
                        </div>
                        <p class="shrink-0 text-xs font-semibold tabular-nums text-slate-800">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</p>
                    </a>
                @empty
                    <p class="py-10 text-center text-xs text-slate-500">Belum ada transaksi BBM.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
