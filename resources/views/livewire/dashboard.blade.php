<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Ringkasan agenda, aset, BBM, kas kecil, dan ATK dalam satu tampilan.</p>
        </div>
        <p class="hidden text-xs text-slate-500 sm:block">{{ \App\Support\Wib::now()->translatedFormat('l, d F Y') }}</p>
    </div>

    @if (count($tabs) > 0)
        <div class="grid w-full grid-cols-1 gap-1 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-sm sm:flex sm:w-fit sm:flex-wrap" role="tablist" aria-label="Pilih dashboard">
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
                    @elseif ($key === 'atk')
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4 {{ $tab === $key ? 'text-blue-100' : 'text-slate-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75"/></svg>
                    @elseif ($key === 'aset')
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4 {{ $tab === $key ? 'text-blue-100' : 'text-slate-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75"/></svg>
                    @else
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4 {{ $tab === $key ? 'text-blue-100' : 'text-slate-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                    @endif
                    {{ $key === 'semua' ? 'Ringkasan Semua' : 'Dashboard '.$label }}
                </button>
            @endforeach
        </div>
    @endif

    {{-- Skeleton loading saat pindah tab --}}
    <div wire:loading.block wire:target="setTab" class="hidden">
        <x-dashboard-skeleton />
    </div>

    <div wire:loading.remove.block wire:target="setTab" class="space-y-5">
        @if ($tab === 'semua')
            {{-- AGENDA HARI INI --}}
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
                                    <p class="mt-1 text-xs text-slate-500">Jadwalkan kegiatan atau periksa agenda mendatang.</p>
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

            {{-- RINGKASAN ASET --}}
            @if ($canAssets || $canTaxes || $canMutations)
                <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-800">
                                <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75"/></svg>
                            </span>
                            <div>
                                <h2 class="text-sm font-semibold text-slate-900">Ringkasan Aset</h2>
                                <p class="mt-0.5 text-xs text-slate-500">Preview data aset, mutasi, dan pajak.</p>
                            </div>
                        </div>
                        @if ($canAssets || $canTaxes || $canMutations)
                            <button type="button" wire:click="setTab('aset')" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">Buka Dashboard Aset →</button>
                        @endif
                    </div>
                    <div class="space-y-4 p-5">
                        @if ($canAssets || $canTaxes)
                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 sm:gap-3 xl:grid-cols-5">
                                @if ($canAssets)
                                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                        <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Total Aset</p>
                                        <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">{{ number_format($totalAssets, 0, ',', '.') }}</p>
                                        <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">Seluruh aset terdaftar</p>
                                    </div>
                                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                        <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Aset Aktif</p>
                                        <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-emerald-700 sm:text-2xl">{{ number_format($activeAssets, 0, ',', '.') }}</p>
                                        <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">Status ditandai aktif</p>
                                    </div>
                                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                        <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Perlu Perhatian</p>
                                        <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-amber-700 sm:text-2xl">{{ number_format($needsAttention, 0, ',', '.') }}</p>
                                        <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">Kondisi butuh perhatian</p>
                                    </div>
                                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                        <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Nilai Perolehan</p>
                                        <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format($purchaseValue, 0, ',', '.') }}</p>
                                        <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">Total harga perolehan</p>
                                    </div>
                                @endif
                                @if ($canTaxes)
                                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                        <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Pajak Terlambat</p>
                                        <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-rose-600 sm:text-2xl">{{ number_format($overdueTaxes, 0, ',', '.') }}</p>
                                        <p class="mt-1 break-words text-[11px] leading-snug text-slate-500 sm:text-xs">Tunggakan Rp {{ number_format($outstandingTax, 0, ',', '.') }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="grid gap-4 xl:grid-cols-2">
                            @if ($canMutations)
                                <div class="min-w-0 rounded-xl border border-slate-200">
                                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-2.5">
                                        <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-600">Mutasi Terbaru</h3>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">{{ $recentMutations->count() }}</span>
                                    </div>
                                    <div class="divide-y divide-slate-100">
                                        @forelse ($recentMutations as $mutation)
                                            <div class="flex items-start gap-3 px-4 py-2.5">
                                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $mutation->AssetsMutationtransactionStatus?->name === 'Transaksi Keluar' ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                                                <div class="min-w-0 flex-1">
                                                    <p class="truncate text-sm font-medium text-slate-900">{{ $mutation->assets_number }} · {{ $mutation->name }}</p>
                                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $mutation->AssetsMutationtransactionStatus?->name ?? 'Mutasi' }}@if ($mutation->AssetsMutationemployee?->name) · {{ $mutation->AssetsMutationemployee->name }}@endif @if ($mutation->AssetsMutationlocation?->name) · {{ $mutation->AssetsMutationlocation->name }}@endif</p>
                                                </div>
                                                <time class="shrink-0 text-xs text-slate-500">{{ $mutation->mutation_date?->format('d/m/Y') }}</time>
                                            </div>
                                        @empty
                                            <p class="px-4 py-6 text-center text-xs text-slate-500">Belum ada mutasi.</p>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if ($canTaxes)
                                <div class="min-w-0 rounded-xl border border-slate-200">
                                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-2.5">
                                        <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-600">Pajak Jatuh Tempo 30 Hari</h3>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">{{ $upcomingTaxes->count() }}</span>
                                    </div>
                                    <div class="divide-y divide-slate-100">
                                        @forelse ($upcomingTaxes as $tax)
                                            <div class="flex items-start gap-3 px-4 py-2.5">
                                                <div class="min-w-0 flex-1">
                                                    <p class="truncate text-sm font-medium text-slate-900">{{ $tax->asset?->name ?? '-' }}</p>
                                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $tax->taxType?->name ?? 'Pajak' }} · {{ $tax->asset?->assets_number }}</p>
                                                </div>
                                                <div class="shrink-0 text-right">
                                                    <p class="text-xs font-medium text-slate-900">Rp {{ number_format((float) $tax->tax_amount, 0, ',', '.') }}</p>
                                                    <time class="text-xs text-slate-500">{{ $tax->due_date?->format('d/m/Y') }}</time>
                                                </div>
                                            </div>
                                        @empty
                                            <p class="px-4 py-6 text-center text-xs text-slate-500">Tidak ada pajak jatuh tempo.</p>
                                        @endforelse
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
            @endif

            {{-- RINGKASAN ATK --}}
            @if ($canAtk && $atkOverview)
                <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75"/></svg>
                            </span>
                            <div>
                                <h2 class="text-sm font-semibold text-slate-900">Ringkasan ATK</h2>
                                <p class="mt-0.5 text-xs text-slate-500">Preview stok, FIFO, dan pengambilan ATK.</p>
                            </div>
                        </div>
                        <button type="button" wire:click="setTab('atk')" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">Buka Dashboard ATK →</button>
                    </div>
                    <div class="space-y-4 p-5">
                        @if ($lowStockCount > 0)
                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h3 class="text-sm font-semibold text-amber-950">Stok ATK Menipis</h3>
                                        <p class="mt-0.5 text-xs leading-relaxed text-amber-800">{{ number_format($lowStockCount, 0, ',', '.') }} barang berada pada atau di bawah ambang notifikasi {{ number_format($atkLowStockThreshold, 0, ',', '.') }} (atau stok minimum barang).</p>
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
                            </div>
                        @endif

                        <div class="grid grid-cols-2 gap-2 sm:gap-3 xl:grid-cols-4">
                            <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Jenis Barang</p>
                                <p class="mt-1.5 text-xl font-semibold tabular-nums text-slate-900 sm:text-2xl">{{ number_format($atkOverview['items_total'], 0, ',', '.') }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ number_format($atkOverview['stock_total'], 0, ',', '.') }} unit stok</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Stok Perlu Restock</p>
                                <p class="mt-1.5 text-xl font-semibold tabular-nums {{ ($atkOverview['low_count'] + $atkOverview['out_count']) > 0 ? 'text-amber-700' : 'text-slate-900' }} sm:text-2xl">{{ number_format($atkOverview['low_count'] + $atkOverview['out_count'], 0, ',', '.') }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $atkOverview['out_count'] }} habis · {{ $atkOverview['low_count'] }} menipis</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Nilai Persediaan</p>
                                <p class="mt-1.5 break-words text-xl font-semibold tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format($atkOverview['stock_value'], 0, ',', '.') }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">Total nilai stok</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Stok Habis</p>
                                <p class="mt-1.5 text-xl font-semibold tabular-nums {{ $atkOverview['out_count'] > 0 ? 'text-rose-600' : 'text-slate-900' }} sm:text-2xl">{{ number_format($atkOverview['out_count'], 0, ',', '.') }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">Barang tidak tersedia</p>
                            </div>
                        </div>

                        @if ($atkOverview['recent_pickups']->isNotEmpty())
                            <div class="rounded-xl border border-slate-200">
                                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-2.5">
                                    <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-600">Pengambilan Terbaru</h3>
                                    <a href="{{ route('app.atk.stock') }}" wire:navigate class="text-xs font-semibold text-blue-700">Riwayat lengkap</a>
                                </div>
                                <div class="divide-y divide-slate-100">
                                    @foreach ($atkOverview['recent_pickups'] as $movement)
                                        <div class="flex items-start justify-between gap-3 px-4 py-2.5">
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-medium text-slate-900">{{ $movement->item?->name ?? 'Barang dihapus' }}</p>
                                                <p class="mt-0.5 truncate text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }} · {{ $movement->recipient_name ?: 'Tanpa nama' }}@if ($movement->department_name) · {{ $movement->department_name }}@endif</p>
                                            </div>
                                            <span class="shrink-0 rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-600">-{{ number_format($movement->quantity, 0, ',', '.') }} {{ $movement->item?->unit }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- RINGKASAN BBM & KAS KECIL --}}
            <div class="grid gap-5 xl:grid-cols-2">
                @if ($canFuel && $fuelOverview)
                    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.25c-3.6 4.2-6.75 7.35-6.75 11.25a6.75 6.75 0 0013.5 0c0-3.9-3.15-7.05-6.75-11.25z"/></svg>
                                </span>
                                <div>
                                    <h2 class="text-sm font-semibold text-slate-900">Ringkasan BBM</h2>
                                    <p class="mt-0.5 text-xs text-slate-500">Preview saldo dan pemakaian BBM.</p>
                                </div>
                            </div>
                            <button type="button" wire:click="setTab('bbm')" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">Buka Dashboard BBM →</button>
                        </div>
                        <div class="space-y-4 p-5">
                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                                <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
                                    <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">Total Saldo</p>
                                    <p class="mt-1.5 break-words text-lg font-semibold tabular-nums text-slate-900">Rp {{ number_format($fuelOverview['total_balance'], 0, ',', '.') }}</p>
                                </div>
                                <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
                                    <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">Pemakaian Bulan Ini</p>
                                    <p class="mt-1.5 break-words text-lg font-semibold tabular-nums text-slate-900">Rp {{ number_format($fuelOverview['usage_month'], 0, ',', '.') }}</p>
                                </div>
                                <div class="col-span-2 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:col-span-1">
                                    <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">Saldo Menipis</p>
                                    <p class="mt-1.5 text-lg font-semibold tabular-nums {{ $fuelOverview['low_count'] > 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ number_format($fuelOverview['low_count'], 0, ',', '.') }} <span class="text-xs font-medium text-slate-500">jenis</span></p>
                                </div>
                            </div>
                            @if ($fuelOverview['recent']->isNotEmpty())
                                <div class="divide-y divide-slate-100 rounded-xl border border-slate-200">
                                    @foreach ($fuelOverview['recent'] as $transaction)
                                        <div class="flex items-center justify-between gap-3 px-3 py-2.5">
                                            <div class="min-w-0">
                                                <p class="truncate text-xs font-semibold text-slate-800">{{ $transaction->license_plate ?: '-' }} <span class="font-normal text-slate-500">· {{ $transaction->fuelType?->name ?? 'BBM' }}</span></p>
                                                <p class="mt-0.5 text-xs text-slate-500">{{ $transaction->usage_date?->translatedFormat('d M Y') }}</p>
                                            </div>
                                            <p class="shrink-0 text-xs font-semibold tabular-nums text-slate-700">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </section>
                @endif

                @if ($canPettyCash && $pettyCashOverview)
                    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-500 text-white">
                                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75"/></svg>
                                </span>
                                <div>
                                    <h2 class="text-sm font-semibold text-slate-900">Ringkasan Kas Kecil</h2>
                                    <p class="mt-0.5 text-xs text-slate-500">Preview saldo, BON, dan pengeluaran.</p>
                                </div>
                            </div>
                            <button type="button" wire:click="setTab('kas-kecil')" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">Buka Dashboard Kas Kecil →</button>
                        </div>
                        <div class="space-y-4 p-5">
                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                                <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
                                    <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">Saldo Kas Kecil</p>
                                    <p class="mt-1.5 break-words text-lg font-semibold tabular-nums {{ $pettyCashOverview['balance'] < 0 ? 'text-rose-600' : 'text-slate-900' }}">Rp {{ number_format($pettyCashOverview['balance'], 0, ',', '.') }}</p>
                                </div>
                                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-3 shadow-sm">
                                    <p class="text-[11px] font-medium uppercase tracking-wide text-amber-700">BON Belum SPJ</p>
                                    <p class="mt-1.5 break-words text-lg font-semibold tabular-nums text-amber-800">Rp {{ number_format($pettyCashOverview['bon'], 0, ',', '.') }}</p>
                                    <p class="text-xs text-amber-700">{{ $pettyCashOverview['bon_count'] }} BON</p>
                                </div>
                                <div class="col-span-2 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:col-span-1">
                                    <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">Pengeluaran Bulan Ini</p>
                                    <p class="mt-1.5 break-words text-lg font-semibold tabular-nums text-rose-600">Rp {{ number_format($pettyCashOverview['expense_month'], 0, ',', '.') }}</p>
                                    <p class="text-xs text-slate-500">{{ $pettyCashOverview['expense_month_count'] }} transaksi</p>
                                </div>
                            </div>
                            @if ($pettyCashOverview['recent']->isNotEmpty())
                                <div class="divide-y divide-slate-100 rounded-xl border border-slate-200">
                                    @foreach ($pettyCashOverview['recent'] as $expense)
                                        <div class="flex items-center justify-between gap-3 px-3 py-2.5">
                                            <div class="min-w-0">
                                                <p class="truncate text-xs font-semibold text-slate-800">{{ $expense->recipient }} <span class="font-normal text-slate-500">· {{ $expense->category?->name }}</span></p>
                                                <p class="mt-0.5 text-xs text-slate-500">{{ $expense->date?->translatedFormat('d M Y') }}</p>
                                            </div>
                                            <p class="shrink-0 text-xs font-semibold tabular-nums text-rose-600">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </section>
                @endif
            </div>
        @elseif ($tab === 'aset')
            <div class="space-y-5">
                @if ($canAssets || $canTaxes)
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 sm:gap-3">
                        @if ($canAssets)
                            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Total Aset</p>
                                <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">{{ number_format($totalAssets, 0, ',', '.') }}</p>
                                <p class="mt-1 text-[11px] leading-snug text-slate-500">Seluruh aset terdaftar</p>
                            </div>
                            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Aset Aktif</p>
                                <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-emerald-700 sm:text-2xl">{{ number_format($activeAssets, 0, ',', '.') }}</p>
                                <p class="mt-1 text-[11px] leading-snug text-slate-500">Status ditandai aktif</p>
                            </div>
                            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Perlu Perhatian</p>
                                <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-amber-700 sm:text-2xl">{{ number_format($needsAttention, 0, ',', '.') }}</p>
                                <p class="mt-1 text-[11px] leading-snug text-slate-500">Kondisi butuh perhatian</p>
                            </div>
                            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Nilai Perolehan</p>
                                <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-slate-900 sm:text-2xl">Rp {{ number_format($purchaseValue, 0, ',', '.') }}</p>
                                <p class="mt-1 text-[11px] leading-snug text-slate-500">Total harga perolehan</p>
                            </div>
                        @endif
                        @if ($canTaxes)
                            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Pajak Terlambat</p>
                                <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-rose-600 sm:text-2xl">{{ number_format($overdueTaxes, 0, ',', '.') }}</p>
                                <p class="mt-1 text-[11px] leading-snug text-slate-500">Tagihan melewati jatuh tempo</p>
                            </div>
                            <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                                <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Tunggakan Pajak</p>
                                <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-rose-600 sm:text-2xl">Rp {{ number_format($outstandingTax, 0, ',', '.') }}</p>
                                <p class="mt-1 text-[11px] leading-snug text-slate-500">Pajak pending + terlambat</p>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($canAssets)
                    <div class="grid gap-4 xl:grid-cols-2">
                        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h2 class="text-sm font-semibold text-slate-900">Aset per Kategori</h2>
                                    <p class="mt-0.5 text-xs text-slate-500">Jumlah dan nilai perolehan kategori terbanyak.</p>
                                </div>
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $assetByCategory->count() }} kategori</span>
                            </div>
                            @php $maxCategory = max(1, (int) $assetByCategory->max('total')); @endphp
                            <div class="mt-4 space-y-3">
                                @forelse ($assetByCategory as $row)
                                    <div>
                                        <div class="flex items-center justify-between gap-2 text-xs">
                                            <p class="min-w-0 truncate font-semibold text-slate-800">{{ $row->name }}</p>
                                            <p class="shrink-0 tabular-nums text-slate-500">{{ number_format((int) $row->total, 0, ',', '.') }} aset</p>
                                        </div>
                                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full bg-blue-700" style="width: {{ round((int) $row->total / $maxCategory * 100) }}%"></div>
                                        </div>
                                        <p class="mt-1 text-[11px] text-slate-500">Nilai Rp {{ number_format((float) $row->total_value, 0, ',', '.') }}</p>
                                    </div>
                                @empty
                                    <p class="py-8 text-center text-xs text-slate-500">Belum ada data aset.</p>
                                @endforelse
                            </div>
                        </section>

                        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h2 class="text-sm font-semibold text-slate-900">Kondisi Aset</h2>
                                    <p class="mt-0.5 text-xs text-slate-500">Sebaran kondisi seluruh aset.</p>
                                </div>
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $assetByCondition->count() }} kondisi</span>
                            </div>
                            @php $maxCondition = max(1, (int) $assetByCondition->max('total')); @endphp
                            <div class="mt-4 space-y-3">
                                @forelse ($assetByCondition as $row)
                                    <div>
                                        <div class="flex items-center justify-between gap-2 text-xs">
                                            <p class="min-w-0 truncate font-semibold text-slate-800">{{ $row->name }} @if ((int) $row->needs_attention === 1)<span class="ml-1 rounded-full bg-amber-50 px-1.5 py-0.5 text-[10px] font-semibold text-amber-700">Perlu perhatian</span>@endif</p>
                                            <p class="shrink-0 tabular-nums text-slate-500">{{ number_format((int) $row->total, 0, ',', '.') }} aset</p>
                                        </div>
                                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full {{ (int) $row->needs_attention === 1 ? 'bg-amber-500' : 'bg-emerald-500' }}" style="width: {{ round((int) $row->total / $maxCondition * 100) }}%"></div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="py-8 text-center text-xs text-slate-500">Belum ada data aset.</p>
                                @endforelse
                            </div>
                        </section>
                    </div>

                    <div class="grid gap-4 xl:grid-cols-2">
                        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h2 class="text-sm font-semibold text-slate-900">Sumber Dana</h2>
                                    <p class="mt-0.5 text-xs text-slate-500">Sebaran aset berdasarkan sumber dana.</p>
                                </div>
                            </div>
                            @php $maxFunding = max(1, (int) $assetByFunding->max('total')); @endphp
                            <div class="mt-4 space-y-3">
                                @forelse ($assetByFunding as $row)
                                    <div>
                                        <div class="flex items-center justify-between gap-2 text-xs">
                                            <p class="min-w-0 truncate font-semibold text-slate-800">{{ $row->name ?: 'Tidak diketahui' }}</p>
                                            <p class="shrink-0 tabular-nums text-slate-500">{{ number_format((int) $row->total, 0, ',', '.') }} aset</p>
                                        </div>
                                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full bg-indigo-500" style="width: {{ round((int) $row->total / $maxFunding * 100) }}%"></div>
                                        </div>
                                        <p class="mt-1 text-[11px] text-slate-500">Nilai Rp {{ number_format((float) $row->total_value, 0, ',', '.') }}</p>
                                    </div>
                                @empty
                                    <p class="py-8 text-center text-xs text-slate-500">Belum ada data sumber dana.</p>
                                @endforelse
                            </div>
                        </section>

                        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h2 class="text-sm font-semibold text-slate-900">Aset Terbaru</h2>
                                    <p class="mt-0.5 text-xs text-slate-500">Lima aset yang terakhir ditambahkan.</p>
                                </div>
                                <a href="{{ route('app.assets.index') }}" wire:navigate class="text-xs font-semibold text-blue-700">Semua</a>
                            </div>
                            <div class="mt-3 divide-y divide-slate-100">
                                @forelse ($recentAssets as $asset)
                                    <div class="flex items-center gap-3 py-2.5">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-800">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75"/></svg>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-xs font-semibold text-slate-800">{{ $asset->name }}</p>
                                            <p class="mt-0.5 truncate text-xs text-slate-500">{{ $asset->assets_number }} · {{ $asset->category_name ?: 'Tanpa kategori' }}</p>
                                        </div>
                                        <div class="shrink-0 text-right">
                                            <p class="text-xs font-medium tabular-nums text-slate-700">Rp {{ number_format((float) $asset->price, 0, ',', '.') }}</p>
                                            <p class="text-[11px] text-slate-500">{{ $asset->purchase_date?->format('d/m/Y') ?? '-' }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="py-8 text-center text-xs text-slate-500">Belum ada data aset.</p>
                                @endforelse
                            </div>
                        </section>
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
                                            <p class="truncate text-sm font-medium text-slate-900">{{ $mutation->assets_number }} · {{ $mutation->name }}</p>
                                            <p class="mt-0.5 truncate text-xs text-slate-500">{{ $mutation->AssetsMutationtransactionStatus?->name ?? 'Mutasi' }}@if ($mutation->AssetsMutationemployee?->name) · {{ $mutation->AssetsMutationemployee->name }}@endif @if ($mutation->AssetsMutationlocation?->name) · {{ $mutation->AssetsMutationlocation->name }}@endif</p>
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
                                            <p class="mt-0.5 truncate text-xs text-slate-500">{{ $tax->taxType?->name ?? 'Pajak' }} · {{ $tax->asset?->assets_number }}</p>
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
            </div>
        @elseif ($tab === 'bbm' && $canFuel)
            @livewire('fuel.dashboard', ['embedded' => true])
        @elseif ($tab === 'kas-kecil' && $canPettyCash)
            @livewire('petty-cash.dashboard', ['embedded' => true])
        @elseif ($tab === 'atk' && $canAtk)
            @livewire('operations.atk-dashboard', ['embedded' => true])
        @elseif ($tab === '')
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-10 text-center">
                <p class="text-sm font-semibold text-slate-700">Belum ada modul yang dapat diringkas</p>
                <p class="mt-1 text-xs text-slate-500">Hubungi administrator untuk mendapatkan akses aset, mutasi, pajak, BBM, kas kecil, atau ATK.</p>
            </div>
        @endif
    </div>
</div>
