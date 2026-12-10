<div class="space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <a href="{{ route('app.fuel.balances.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Saldo BBM
            </a>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Deposit {{ $balance->fuelType?->name ?? 'BBM' }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $balance->date?->translatedFormat('d F Y') }} · diinput oleh {{ $balance->user?->name ?? '-' }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('app.fuel.reports.fuel-request-letter', $balance) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-white px-3.5 py-2 text-sm font-medium text-emerald-700 shadow-sm transition hover:bg-emerald-50">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                Surat Pengajuan
            </a>
            @can('update_fuel::balance')
                <a href="{{ route('app.fuel.balances.edit', $balance) }}" wire:navigate.hover class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Edit</a>
            @endcan
            @can('delete_fuel::balance')
                <button type="button" wire:click="requestDelete" class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-medium text-rose-600 shadow-sm transition hover:bg-rose-50">Hapus</button>
            @endcan
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">{{ $flashMessage }}</div>
    @endif

    <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-blue-900 to-blue-800 px-5 py-5 text-white sm:px-6">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-200">Sisa Saldo</p>
                <p class="mt-1 text-3xl font-semibold tabular-nums">Rp {{ number_format((float) $balance->remaining_balance, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-blue-200">Deposit Rp {{ number_format((float) $balance->deposit_amount, 0, ',', '.') }} · {{ $balance->fuelType?->name ?? '-' }}</p>
            </div>
            <dl class="grid gap-0 sm:grid-cols-3">
                <div class="border-b border-slate-100 p-5 sm:border-b-0 sm:border-r">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jumlah Deposit</dt>
                    <dd class="mt-1 text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $balance->deposit_amount, 0, ',', '.') }}</dd>
                </div>
                <div class="border-b border-slate-100 p-5 sm:border-b-0 sm:border-r">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Terpakai</dt>
                    <dd class="mt-1 text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $balance->transactions_sum_amount, 0, ',', '.') }}</dd>
                </div>
                <div class="p-5">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Sisa Kapasitas</dt>
                    <dd class="mt-1 text-sm font-semibold tabular-nums {{ $capacity === null ? 'text-slate-700' : ($capacity > 0 ? 'text-emerald-700' : 'text-rose-600') }}">{{ $capacity === null ? 'Tidak dibatasi' : 'Rp '.number_format($capacity, 0, ',', '.') }}</dd>
                </div>
            </dl>
        </section>

        <aside class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Informasi Deposit</p>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Tanggal</dt><dd class="text-right font-medium text-slate-800">{{ $balance->date?->translatedFormat('d M Y') ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Jenis BBM</dt><dd class="text-right font-medium text-slate-800">{{ $balance->fuelType?->name ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Batas Maksimal</dt><dd class="text-right font-medium tabular-nums text-slate-800">Rp {{ number_format((float) ($balance->fuelType?->max_deposit ?? 0), 0, ',', '.') }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Diinput</dt><dd class="text-right font-medium text-slate-800">{{ $balance->user?->name ?? '-' }}</dd></div>
                    <div class="flex items-start justify-between gap-3"><dt class="text-slate-500">Dibuat</dt><dd class="text-right font-medium text-slate-800">{{ $balance->created_at?->format('d M Y H:i') ?? '-' }}</dd></div>
                </dl>
            </section>
        </aside>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Transaksi yang Memakai Deposit Ini</h2>
                <p class="mt-0.5 text-xs text-slate-500">{{ $transactions->total() }} transaksi terkait.</p>
            </div>
            <a href="{{ route('app.fuel.transactions.index', ['fuel_type' => $balance->fuel_type_id]) }}" wire:navigate class="text-xs font-semibold text-blue-700 hover:text-blue-900">Lihat semua transaksi →</a>
        </div>
        <div class="grid gap-3 p-4 md:grid-cols-2 2xl:hidden">
            @forelse ($transactions as $transaction)
                <article wire:key="balance-trx-mobile-{{ $transaction->id }}" class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-3"><div class="min-w-0"><a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate class="block truncate text-sm font-semibold text-slate-900">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</a><p class="mt-0.5 text-xs text-slate-500">{{ $transaction->usage_date?->translatedFormat('d M Y') }} · {{ $transaction->license_plate }}</p></div><p class="shrink-0 text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</p></div>
                    <p class="mt-2 text-xs text-slate-600">{{ $transaction->owner }} · {{ number_format((float) $transaction->volume, 2, ',', '.') }} L</p>
                </article>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-500">Belum ada transaksi yang memakai deposit ini.</p>
            @endforelse
            @if ($transactions->hasPages())<div class="md:col-span-2"><x-table-pagination :paginator="$transactions" /></div>@endif
        </div>
        <div class="table-scroll hidden xl:block">
            <table class="w-full min-w-[720px] divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Kendaraan</th>
                        <th class="px-5 py-3 text-right">Jumlah</th>
                        <th class="px-5 py-3 text-right">Volume</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $transaction)
                        <tr wire:key="balance-trx-{{ $transaction->id }}" class="hover:bg-slate-50/60">
                            <td class="px-5 py-3.5"><a href="{{ route('app.fuel.transactions.show', $transaction) }}" wire:navigate class="font-medium text-slate-900 hover:text-blue-700">{{ $transaction->transaction_number ?: '#'.$transaction->id }}</a></td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $transaction->usage_date?->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-3.5"><p class="font-medium text-slate-800">{{ $transaction->license_plate }}</p><p class="text-xs text-slate-500">{{ $transaction->owner }}</p></td>
                            <td class="px-5 py-3.5 text-right tabular-nums text-slate-800">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-right tabular-nums text-slate-600">{{ number_format((float) $transaction->volume, 2, ',', '.') }} L</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada transaksi yang memakai deposit ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($transactions->hasPages())
            <x-table-pagination :paginator="$transactions" />
        @endif
    </section>

    @if ($deleteOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" role="dialog" aria-modal="true" aria-labelledby="delete-balance-title">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 id="delete-balance-title" class="text-lg font-semibold text-slate-900">Hapus Deposit</h2>
                <p class="mt-1 text-sm text-slate-500">Deposit {{ $balance->fuelType?->name }} tanggal {{ $balance->date?->translatedFormat('d M Y') }} akan dihapus dan saldo dihitung ulang.</p>
                <form wire:submit="confirmDelete" class="mt-4 space-y-4">
                    <div>
                        <label for="delete-password" class="block text-sm font-medium text-slate-700">Konfirmasi Password</label>
                        <input id="delete-password" type="password" wire:model="deletePassword" autocomplete="current-password" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20">
                        @error('deletePassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" wire:click="cancelDelete" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 disabled:cursor-wait disabled:opacity-60">Hapus Deposit</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
