<div x-data="{ filtersOpen: false }" class="space-y-5">
    @php $activeFilters = collect([$q, $start_date, $end_date])->filter(fn ($value) => trim((string) $value) !== '')->count(); @endphp

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Pengisian Kas Kecil</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Dana masuk dan saldo kas kecil.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <p class="mr-1 text-xs text-slate-500">{{ $deposits->total() }} pengisian</p>
            <button type="button" @click="filtersOpen = !filtersOpen" :aria-expanded="filtersOpen.toString()" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M6 12h12M10 19h4"/></svg>
                Filter
                @if ($activeFilters > 0)<span class="rounded-full bg-blue-900 px-1.5 py-0.5 text-xs font-semibold text-white">{{ $activeFilters }}</span>@endif
            </button>
            <x-report-download-modal
                title="Laporan Kas Kecil"
                description="Pilih laporan dan periode pengisian kas kecil."
                :reports="[
                    'deposits' => [
                        'label' => 'Laporan Pengisian Kas Kecil',
                        'route' => route('app.petty-cash.reports.deposits'),
                        'help' => 'Daftar pengisian dana kas kecil beserta nominal dan keterangannya.',
                    ],
                    'cash-book' => [
                        'label' => 'Buku Kas Kecil',
                        'route' => route('app.petty-cash.reports.cash-book'),
                        'help' => 'Mutasi kas kecil: pengisian, pengeluaran, dan saldo berjalan.',
                    ],
                ]"
                :fields="[
                    ['name' => 'start_date', 'label' => 'Dari Tanggal', 'type' => 'date', 'value' => $start_date],
                    ['name' => 'end_date', 'label' => 'Sampai Tanggal', 'type' => 'date', 'value' => $end_date],
                    ['name' => 'q', 'label' => 'Pencarian', 'type' => 'text', 'value' => $q, 'placeholder' => 'Nomor atau keterangan…', 'full' => true],
                ]"
            />
            @can('create_petty_cash::deposit')
                <a href="{{ route('app.petty-cash.deposits.create') }}" wire:navigate.hover class="hide-mobile-create inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    Tambah Data
                </a>
            @endcan
        </div>
    </div>

    @include('partials.low-balance-alerts', ['lowBalances' => $lowBalances])

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">{{ $flashMessage }}</div>
    @endif

    <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Saldo Kas Kecil</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums {{ $balance < 0 ? 'text-rose-600' : 'text-slate-900' }}">Rp {{ number_format($balance, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500">Saldo saat ini</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Pengisian Terfilter</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums text-emerald-700">Rp {{ number_format((float) ($stats->amount_total ?? 0), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500">{{ $activeFilters > 0 ? 'Sesuai filter aktif' : 'Seluruh pengisian' }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Jumlah Pengisian</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ number_format((int) ($stats->deposits_count ?? 0), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-500">Dokumen pengisian</p>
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
                    <input type="search" wire:model.live.debounce.300ms="q" aria-label="Cari pengisian" placeholder="Nomor, keterangan, petugas…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none focus:border-blue-500">
                </div>
            </div>
            <input type="date" wire:model.live.debounce.400ms="start_date" aria-label="Dari tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
            <input type="date" wire:model.live.debounce.400ms="end_date" aria-label="Sampai tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
        </div>
        <div class="mt-3 flex items-center justify-between gap-2">
            <button type="button" wire:click="resetFilters" class="text-xs font-medium text-slate-500 hover:text-slate-800">Reset filter</button>
            <select wire:model.live="perPage" class="w-20 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs">@foreach ([10, 25, 50] as $size)<option value="{{ $size }}">{{ $size }}</option>@endforeach</select>
        </div>
    </div>

    @if ($selected !== [])
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3">
            <p class="text-sm font-medium text-blue-900">{{ count($selected) }} pengisian dipilih</p>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-xl border border-blue-200 bg-white px-3 py-1.5 text-xs font-semibold text-blue-800">Batal pilih</button>
                @can('delete_petty_cash::deposit')
                    <button type="button" wire:click="requestBulkDelete" wire:loading.attr="disabled" class="rounded-xl bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white">Hapus terpilih</button>
                @endcan
            </div>
        </div>
    @endif

    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($deposits as $deposit)
            <article wire:key="pc-deposit-mobile-{{ $deposit->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start gap-2.5">
                    <input type="checkbox" value="{{ $deposit->id }}" wire:model.live="selected" wire:loading.attr="disabled" aria-label="Pilih pengisian {{ $deposit->deposit_number }}" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $deposit->deposit_number }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $deposit->date?->translatedFormat('d M Y') }} · {{ $deposit->user?->name ?? '-' }}</p>
                        <p class="mt-2 line-clamp-2 text-xs text-slate-600">{{ $deposit->description ?: 'Tanpa keterangan' }}</p>
                    </div>
                    <p class="shrink-0 text-sm font-semibold tabular-nums text-emerald-700">Rp {{ number_format((float) $deposit->amount, 0, ',', '.') }}</p>
                </div>
                <div class="mt-3 flex gap-2 border-t border-slate-100 pt-3">
                    @can('update_petty_cash::deposit')
                        <a href="{{ route('app.petty-cash.deposits.edit', $deposit) }}" wire:navigate.hover class="flex-1 rounded-xl bg-blue-50 px-3 py-2 text-center text-xs font-semibold text-blue-800">Edit</a>
                    @endcan
                    <a href="{{ route('app.petty-cash.deposits.letter', $deposit) }}" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">Surat</a>
                    @if ($deposit->receipt)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($deposit->receipt) }}" target="_blank" rel="noopener" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">Bukti</a>
                    @endif
                    @can('delete_petty_cash::deposit')
                        <button type="button" wire:click="delete('{{ $deposit->id }}')" wire:confirm="Hapus pengisian kas ini?" class="rounded-xl border border-rose-200 px-3 py-2 text-xs font-medium text-rose-600">Hapus</button>
                    @endcan
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm"><p class="text-sm font-medium text-slate-900">Belum ada pengisian kas</p><p class="mt-1 text-xs text-slate-500">Tambahkan dana kas kecil pertama.</p></div>
        @endforelse
        @if ($deposits->hasPages())<div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><x-table-pagination :paginator="$deposits" /></div>@endif
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll">
            <table class="w-full min-w-[860px] table-fixed divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        <th class="w-10 py-3.5 pl-6 pr-2"><label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700" aria-label="Pilih semua"></label></th>
                        <th class="w-[140px] px-3 py-3.5">Nomor</th>
                        <th class="w-[100px] px-3 py-3.5">Tanggal</th>
                        <th class="px-3 py-3.5">Keterangan</th>
                        <th class="w-[130px] px-3 py-3.5">Petugas</th>
                        <th class="w-[130px] px-3 py-3.5 text-right">Nominal</th>
                        <th class="w-[80px] px-3 py-3.5 text-center">Bukti</th>
                        <th class="w-[90px] py-3.5 pl-3 pr-6 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($deposits as $deposit)
                        <tr wire:key="pc-deposit-row-{{ $deposit->id }}" class="hover:bg-slate-50/60">
                            <td class="py-4 pl-6 pr-2"><input type="checkbox" value="{{ $deposit->id }}" wire:model.live="selected" wire:loading.attr="disabled" class="h-4 w-4 rounded border-slate-300 text-blue-700" aria-label="Pilih {{ $deposit->deposit_number }}"></td>
                            <td class="px-3 py-4 font-medium text-slate-900">{{ $deposit->deposit_number }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-slate-600">{{ $deposit->date?->translatedFormat('d M Y') }}</td>
                            <td class="max-w-[20rem] px-3 py-4"><p class="line-clamp-2 text-xs text-slate-600">{{ $deposit->description ?: '—' }}</p></td>
                            <td class="px-3 py-4 text-slate-600">{{ $deposit->user?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-right font-semibold tabular-nums text-emerald-700">Rp {{ number_format((float) $deposit->amount, 0, ',', '.') }}</td>
                            <td class="px-3 py-4 text-center">
                                @if ($deposit->receipt)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($deposit->receipt) }}" target="_blank" rel="noopener" class="text-xs font-semibold text-blue-700">Lihat</a>
                                @else<span class="text-slate-400">—</span>@endif
                            </td>
                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('app.petty-cash.deposits.letter', $deposit) }}" title="Surat Pengajuan" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900"><svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3.75h7.5l3 3v13.5h-10.5V3.75Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M14.25 3.75v3h3M9 11.25h6M9 14.25h6M9 17.25h4.5"/></svg></a>
                                    @can('update_petty_cash::deposit')
                                        <a href="{{ route('app.petty-cash.deposits.edit', $deposit) }}" wire:navigate.hover title="Edit" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900"><svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></a>
                                    @endcan
                                    @can('delete_petty_cash::deposit')
                                        <button type="button" wire:click="delete('{{ $deposit->id }}')" wire:confirm="Hapus pengisian kas ini?" title="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-rose-50 hover:text-rose-600"><svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg></button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-6 py-16 text-center"><p class="text-sm font-medium text-slate-900">Belum ada pengisian kas</p><p class="mt-1 text-xs text-slate-500">Tambahkan dana kas kecil pertama.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-table-pagination :paginator="$deposits" />
    </div>

    @if ($bulkOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" role="dialog" aria-modal="true" aria-labelledby="pc-bulk-deposit-title">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 id="pc-bulk-deposit-title" class="text-lg font-semibold text-slate-900">Hapus {{ count($selected) }} Pengisian</h2>
                <p class="mt-1 text-sm text-slate-500">Pengisian yang membuat saldo negatif akan dilewati.</p>
                <form wire:submit="confirmBulkDelete" class="mt-4 space-y-4">
                    <div>
                        <label for="pc-bulk-deposit-password" class="block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-600">*</span></label>
                        <input id="pc-bulk-deposit-password" type="password" wire:model="bulkPassword" autocomplete="current-password" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-rose-500">
                        @error('bulkPassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" wire:click="cancelBulkDelete" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 disabled:opacity-60">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
