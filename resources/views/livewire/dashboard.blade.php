<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Ringkasan agenda, aset, dan kas dalam satu tampilan.</p>
        </div>
        <p class="hidden text-xs text-slate-500 sm:block">{{ \App\Support\Wib::now()->translatedFormat('l, d F Y') }}</p>
    </div>

    @if ($canAgenda)
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Agenda Hari Ini</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ \App\Support\Wib::now()->translatedFormat('l, d F Y') }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('app.agenda.index', ['period' => 'week']) }}" wire:navigate class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 transition hover:bg-slate-200">{{ $agendaUpcomingCount }} dalam 7 hari</a>
                    @if ($agendaOverdueCount > 0)
                        <a href="{{ route('app.agenda.index', ['period' => 'overdue']) }}" wire:navigate class="rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">{{ $agendaOverdueCount }} terlambat</a>
                    @endif
                    <a href="{{ route('app.agenda.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Semua agenda</a>
                    @if ($canCreateAgenda)
                        <a href="{{ route('app.agenda.create') }}" wire:navigate class="rounded-xl bg-blue-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-800">+ Tambah</a>
                    @endif
                </div>
            </div>

            <div class="grid xl:grid-cols-[minmax(0,1.7fr)_minmax(0,1fr)]">
                <div class="divide-y divide-slate-100">
                    @forelse ($agendaToday as $agenda)
                        <div class="flex items-start gap-3 px-5 py-3.5">
                            <div class="w-14 shrink-0 rounded-lg bg-slate-50 px-1 py-1.5 text-center">
                                <p class="text-xs font-semibold tabular-nums text-slate-900">{{ $agenda->start_time_label ?? '—' }}</p>
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $agenda->start_date?->translatedFormat('d M') }}</p>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="flex items-center gap-1.5 truncate text-sm font-medium text-slate-900">
                                    @if ($agenda->is_recurring)
                                        <span class="inline-flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-indigo-600" title="Agenda berulang">
                                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                                        </span>
                                    @endif
                                    <span class="truncate">{{ $agenda->title }}</span>
                                </p>
                                <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1">
                                    <x-agenda-category-badge :category="$agenda->category" />
                                    @if ($agenda->location)
                                        <span class="truncate text-xs text-slate-500">{{ $agenda->location }}</span>
                                    @endif
                                    @if ($agenda->pic)
                                        <span class="truncate text-xs text-slate-500">· {{ $agenda->pic }}</span>
                                    @endif
                                </div>
                                <div class="mt-1">
                                    <x-agenda-assignees :assignees="$agenda->assignees" :limit="2" />
                                </div>
                            </div>
                            <x-agenda-status-badge :status="$agenda->status" class="shrink-0" />
                        </div>
                    @empty
                        <div class="px-5 py-10 text-center">
                            <p class="text-sm font-medium text-slate-700">Tidak ada agenda hari ini</p>
                            <p class="mt-1 text-xs text-slate-500">
                                @if (auth()->user()?->isAgendaManager())
                                    Jadwalkan kegiatan atau periksa agenda mendatang.
                                @else
                                    Belum ada agenda yang ditugaskan kepada Anda hari ini.
                                @endif
                            </p>
                        </div>
                    @endforelse
                </div>

                <div class="border-t border-slate-100 bg-slate-50/60 p-5 xl:border-l xl:border-t-0">
                    <div class="grid grid-cols-3 gap-2 text-center">
                        <a href="{{ route('app.agenda.index', ['period' => 'today']) }}" wire:navigate class="rounded-xl bg-white p-3 ring-1 ring-inset ring-slate-200/70 transition hover:ring-blue-200">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Hari Ini</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums text-slate-900">{{ number_format($agendaTodayCount, 0, ',', '.') }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $agendaTodayCompletedCount }} selesai</p>
                        </a>
                        <a href="{{ route('app.agenda.index', ['period' => 'week']) }}" wire:navigate class="rounded-xl bg-white p-3 ring-1 ring-inset ring-slate-200/70 transition hover:ring-blue-200">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">7 Hari</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums text-slate-900">{{ number_format($agendaUpcomingCount, 0, ',', '.') }}</p>
                        </a>
                        <a href="{{ route('app.agenda.index', ['period' => 'overdue']) }}" wire:navigate class="rounded-xl bg-white p-3 ring-1 ring-inset ring-slate-200/70 transition hover:ring-rose-200">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Terlambat</p>
                            <p class="mt-1 text-xl font-semibold tabular-nums {{ $agendaOverdueCount > 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ number_format($agendaOverdueCount, 0, ',', '.') }}</p>
                        </a>
                    </div>

                    <a href="{{ route('app.agenda.index', ['category' => 'realisasi_anggaran', 'period' => 'all']) }}" wire:navigate class="mt-3 block rounded-xl bg-white p-4 ring-1 ring-inset ring-slate-200/70 transition hover:ring-emerald-200">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-medium text-slate-500">Realisasi Anggaran Berikutnya</p>
                            <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </div>
                        @if ($agendaNextRealization !== null)
                            <p class="mt-1.5 text-lg font-semibold tabular-nums text-emerald-700">{{ $agendaNextRealization->start_date->translatedFormat('d M Y') }}</p>
                            <p class="truncate text-xs text-slate-500" title="{{ $agendaNextRealization->title }}">{{ $agendaNextRealization->title }}</p>
                        @else
                            <p class="mt-1.5 text-sm font-semibold text-slate-500">Belum terjadwal</p>
                            <p class="text-xs text-slate-500">Jadwalkan tanggal realisasi RKA pada agenda.</p>
                        @endif
                    </a>
                </div>
            </div>
        </section>
    @endif

    @if (count($tabs) > 1)
        <div class="grid w-full grid-cols-1 gap-1 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-sm sm:flex sm:w-fit" role="tablist" aria-label="Pilih dashboard">
            @foreach ($tabs as $key => $label)
                <button
                    type="button"
                    wire:click="setTab('{{ $key }}')"
                    role="tab"
                    aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40 {{ $tab === $key ? 'bg-blue-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                >
                    @if ($key === 'bbm')
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4 {{ $tab === $key ? 'text-blue-100' : 'text-slate-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.25c-3.6 4.2-6.75 7.35-6.75 11.25a6.75 6.75 0 0013.5 0c0-3.9-3.15-7.05-6.75-11.25z"/></svg>
                    @elseif ($key === 'kas-kecil')
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4 {{ $tab === $key ? 'text-blue-100' : 'text-slate-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75"/></svg>
                    @else
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4 {{ $tab === $key ? 'text-blue-100' : 'text-slate-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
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

    @if (! $canAssets && ! $canTaxes && ! $canMutations && ! $canAgenda)
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-10 text-center">
            <p class="text-sm font-semibold text-slate-700">Belum ada modul yang dapat diringkas</p>
            <p class="mt-1 text-xs text-slate-500">Hubungi administrator untuk mendapatkan akses aset, mutasi, atau pajak.</p>
        </div>
    @endif

    @if ($canAssets || $canTaxes)
        <div class="grid grid-cols-2 gap-2 sm:gap-4 xl:grid-cols-4">
            @if ($canAssets)
                <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-5">
                    <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Total Aset</p>
                    <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-slate-900 sm:mt-2 sm:text-3xl">{{ number_format($totalAssets, 0, ',', '.') }}</p>
                    <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">Seluruh aset terdaftar</p>
                </div>
                <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-5">
                    <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Aset Aktif</p>
                    <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-emerald-700 sm:mt-2 sm:text-3xl">{{ number_format($activeAssets, 0, ',', '.') }}</p>
                    <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">Status ditandai aktif</p>
                </div>
                <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-5">
                    <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Perlu Perhatian</p>
                    <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-amber-700 sm:mt-2 sm:text-3xl">{{ number_format($needsAttention, 0, ',', '.') }}</p>
                    <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">Kondisi butuh perhatian</p>
                </div>
            @endif
            @if ($canTaxes)
                <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-5">
                    <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Pajak Terlambat</p>
                    <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-rose-600 sm:mt-2 sm:text-3xl">{{ number_format($overdueTaxes, 0, ',', '.') }}</p>
                    <p class="mt-1 break-words text-[11px] leading-snug text-slate-500 sm:text-xs">Tunggakan Rp {{ number_format($outstandingTax, 0, ',', '.') }}</p>
                </div>
            @endif
        </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-2">
        @if ($canMutations)
        <section class="min-w-0 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Mutasi Terbaru</h2>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $recentMutations->count() }}</span>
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
                        <time class="shrink-0 text-xs text-slate-500">{{ $mutation->mutation_date?->format('d/m/Y') }}</time>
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
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $upcomingTaxes->count() }}</span>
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
                            <time class="text-xs text-slate-500">{{ $tax->due_date?->format('d/m/Y') }}</time>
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
