<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan aset, aktivitas, kas bahan bakar, dan kas kecil dalam satu tampilan.</p>
        </div>
        <p class="text-xs text-slate-400">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    @if (count($tabs) > 1)
        <div class="flex w-full gap-1 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-1.5 shadow-sm sm:w-fit" role="tablist" aria-label="Pilih dashboard">
            @foreach ($tabs as $key => $label)
                <button
                    type="button"
                    wire:click="setTab('{{ $key }}')"
                    role="tab"
                    aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
                    class="inline-flex shrink-0 items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40 {{ $tab === $key ? 'bg-blue-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                >
                    @if ($key === 'bbm')
                        <svg class="h-4 w-4 {{ $tab === $key ? 'text-blue-100' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.25c-3.6 4.2-6.75 7.35-6.75 11.25a6.75 6.75 0 0013.5 0c0-3.9-3.15-7.05-6.75-11.25z"/></svg>
                    @elseif ($key === 'kas-kecil')
                        <svg class="h-4 w-4 {{ $tab === $key ? 'text-blue-100' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75"/></svg>
                    @else
                        <svg class="h-4 w-4 {{ $tab === $key ? 'text-blue-100' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                    @endif
                    Dashboard {{ $label }}
                </button>
            @endforeach
        </div>
    @endif

    @if ($tab === 'aset')
    @if ($canAtk && $lowStockCount > 0)
        <section class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex min-w-0 items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-sm font-semibold text-amber-950">Stok ATK Menipis</h2>
                        <p class="mt-0.5 text-xs leading-relaxed text-amber-800">{{ number_format($lowStockCount, 0, ',', '.') }} barang berada pada atau di bawah ambang notifikasi {{ number_format($atkLowStockThreshold, 0, ',', '.') }} (atau stok minimum barang). Segera lakukan penambahan stok.</p>
                    </div>
                </div>
                <a href="{{ route('app.atk', ['low' => 1]) }}" wire:navigate class="rounded-xl bg-amber-900 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-amber-800">Lihat ATK</a>
            </div>
            <div class="mt-3 grid gap-2 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($lowStockItems as $item)
                    <div class="flex items-center justify-between gap-2 rounded-xl bg-white/70 px-3 py-2 text-xs ring-1 ring-inset ring-amber-200/70">
                        <span class="min-w-0 truncate font-medium text-amber-950">{{ $item->name }}</span>
                        <span class="shrink-0 font-semibold tabular-nums text-amber-800">{{ number_format($item->stock, 0, ',', '.') }} {{ $item->unit }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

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
    @elseif ($tab === 'bbm' && $canFuel)
        @livewire('fuel.dashboard', ['embedded' => true])
    @elseif ($tab === 'kas-kecil' && $canPettyCash)
        @livewire('petty-cash.dashboard', ['embedded' => true])
    @endif
</div>
