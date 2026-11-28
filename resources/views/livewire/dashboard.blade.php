<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan aset, pajak, dan aktivitas terbaru.</p>
        </div>
        <p class="text-xs text-slate-400">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    @if (! $canAssets && ! $canTaxes && ! $canMutations)
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-10 text-center">
            <p class="text-sm font-semibold text-slate-700">Belum ada modul yang dapat diringkas</p>
            <p class="mt-1 text-xs text-slate-500">Hubungi administrator untuk mendapatkan akses aset, mutasi, atau pajak.</p>
        </div>
    @endif

    @if ($canAssets || $canTaxes)
        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            @if ($canAssets)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Aset</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums sm:text-3xl text-slate-900">{{ number_format($totalAssets, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">Seluruh aset terdaftar</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Aset Aktif</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums sm:text-3xl text-emerald-600">{{ number_format($activeAssets, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">Status ditandai aktif</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Perlu Perhatian</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums sm:text-3xl text-amber-600">{{ number_format($needsAttention, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">Kondisi butuh perhatian</p>
                </div>
            @endif
            @if ($canTaxes)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Pajak Terlambat</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums sm:text-3xl text-rose-600">{{ number_format($overdueTaxes, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">Tunggakan Rp {{ number_format($outstandingTax, 0, ',', '.') }}</p>
                </div>
            @endif
        </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-2">
        @if ($canMutations)
        <section class="min-w-0 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Mutasi Terbaru</h2>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-600">{{ $recentMutations->count() }}</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentMutations as $mutation)
                    <div class="flex items-start gap-3 px-5 py-3">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $mutation->AssetsMutationtransactionStatus?->name === 'Transaksi Keluar' ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-slate-900">
                                {{ $mutation->assets_number }} · {{ $mutation->name }}
                            </p>
                            <p class="mt-0.5 truncate text-xs text-slate-500">
                                {{ $mutation->AssetsMutationtransactionStatus?->name ?? 'Mutasi' }}
                                @if ($mutation->AssetsMutationemployee?->name)
                                    · {{ $mutation->AssetsMutationemployee->name }}
                                @endif
                                @if ($mutation->AssetsMutationlocation?->name)
                                    · {{ $mutation->AssetsMutationlocation->name }}
                                @endif
                            </p>
                        </div>
                        <time class="shrink-0 text-[11px] text-slate-400">{{ $mutation->mutation_date?->format('d/m/Y') }}</time>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate-500">Belum ada mutasi.</p>
                @endforelse
            </div>
        </section>
        @endif

        @if ($canTaxes)
        <section class="min-w-0 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Pajak Jatuh Tempo 30 Hari</h2>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-600">{{ $upcomingTaxes->count() }}</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($upcomingTaxes as $tax)
                    <div class="flex items-start gap-3 px-5 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-slate-900">{{ $tax->asset?->name ?? '-' }}</p>
                            <p class="mt-0.5 truncate text-xs text-slate-500">
                                {{ $tax->taxType?->name ?? 'Pajak' }} · {{ $tax->asset?->assets_number }}
                            </p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-xs font-medium text-slate-900">Rp {{ number_format((float) $tax->tax_amount, 0, ',', '.') }}</p>
                            <time class="text-[11px] text-slate-400">{{ $tax->due_date?->format('d/m/Y') }}</time>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate-500">Tidak ada pajak jatuh tempo.</p>
                @endforelse
            </div>
        </section>
        @endif
    </div>
</div>
