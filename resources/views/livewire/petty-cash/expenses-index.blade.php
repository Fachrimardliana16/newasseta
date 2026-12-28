<div x-data="{ filtersOpen: false }" class="space-y-5">
    @php $activeFilters = collect([$q, $category, $start_date, $end_date])->filter(fn ($value) => trim((string) $value) !== '')->count(); @endphp

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Pengeluaran Kas Kecil</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Pemakaian kas kecil, status BON/Selesai, SPJ.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <p class="mr-1 text-xs text-slate-500">{{ $expenses->total() }} pengeluaran</p>
            <button type="button" @click="filtersOpen = !filtersOpen" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">Filter @if ($activeFilters > 0)<span class="rounded-full bg-blue-900 px-1.5 py-0.5 text-xs text-white">{{ $activeFilters }}</span>@endif</button>
            @can('view_any_petty_cash::expense')
            <x-report-download-modal
                title="Laporan Pengeluaran Kas Kecil"
                description="Pilih laporan dan filter pengeluaran kas kecil."
                :reports="[
                    'expenses' => [
                        'label' => 'Laporan Pengeluaran',
                        'route' => route('app.petty-cash.reports.expenses'),
                        'help' => 'Daftar pengeluaran kas kecil beserta kategori, penerima, dan nominal.',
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
                    [
                        'name' => 'category',
                        'label' => 'Kategori',
                        'type' => 'select',
                        'value' => $category,
                        'placeholder' => 'Semua kategori',
                        'options' => $categories->pluck('name', 'id')->all(),
                    ],
                    ['name' => 'q', 'label' => 'Pencarian', 'type' => 'text', 'value' => $q, 'placeholder' => 'Nomor, penerima, keterangan…'],
                ]"
            />
            @endcan
            @can('create_petty_cash::expense')
                <a href="{{ route('app.petty-cash.expenses.create') }}" wire:navigate.hover class="hide-mobile-create inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-800">Tambah Data</a>
            @endcan
        </div>
    </div>

    @include('partials.low-balance-alerts', ['lowBalances' => $lowBalances])

    <div class="flex flex-wrap gap-1.5 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-sm">
        @foreach ([['value' => '', 'label' => 'Semua'], ['value' => 'bon', 'label' => 'BON'], ['value' => 'selesai', 'label' => 'Selesai']] as $tab)
            <button type="button" wire:click="$set('status', '{{ $tab['value'] }}')" @class([
                'inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-sm font-medium transition',
                'bg-blue-900 text-white shadow-sm' => $status === $tab['value'],
                'text-slate-600 hover:bg-slate-50' => $status !== $tab['value'],
            ])>
                {{ $tab['label'] }}
                @if ($tab['value'] === 'bon' && $bonCount > 0)
                    <span class="rounded-full px-1.5 py-0.5 text-xs font-semibold {{ $status === 'bon' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-700' }}">{{ number_format($bonCount, 0, ',', '.') }}</span>
                @endif
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Saldo Kas Kecil</p><p class="mt-2 text-xl font-semibold tabular-nums {{ $balance < 0 ? 'text-rose-600' : 'text-slate-900' }}">Rp {{ number_format($balance, 0, ',', '.') }}</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Pengeluaran Terfilter</p><p class="mt-2 text-xl font-semibold tabular-nums text-rose-600">Rp {{ number_format((float) ($stats->amount_total ?? 0), 0, ',', '.') }}</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Jumlah Pengeluaran</p><p class="mt-2 text-xl font-semibold tabular-nums text-slate-900">{{ number_format((int) ($stats->expenses_count ?? 0), 0, ',', '.') }}</p></div>
        <button type="button" wire:click="$set('status', 'bon')" class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-left shadow-sm transition hover:border-amber-300 hover:bg-amber-100/60">
            <p class="text-xs font-medium uppercase tracking-wide text-amber-700 sm:text-xs">BON Belum SPJ</p>
            <p class="mt-2 text-xl font-semibold tabular-nums text-amber-900">Rp {{ number_format($bonTotal, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-amber-700">{{ number_format($bonCount, 0, ',', '.') }} BON menunggu verifikasi</p>
        </button>
    </div>

    <div x-cloak x-show="filtersOpen" x-transition class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="mb-3 flex items-center justify-between"><p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pencarian &amp; Filter</p><button type="button" @click="filtersOpen = false" class="text-xs text-slate-500 hover:text-slate-700">Tutup</button></div>
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <input type="search" wire:model.live.debounce.300ms="q" placeholder="Nomor, penerima, keterangan…" aria-label="Cari pengeluaran" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
            <select wire:model.live="category" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500"><option value="">Semua kategori</option>@foreach ($categories as $item)<option value="{{ $item->id }}">{{ $item->name }}</option>@endforeach</select>
            <input type="date" wire:model.live.debounce.400ms="start_date" aria-label="Dari tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
            <input type="date" wire:model.live.debounce.400ms="end_date" aria-label="Sampai tanggal" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500">
        </div>
        <div class="mt-3 flex items-center justify-between gap-2"><div class="flex gap-3"><button type="button" wire:click="resetFilters" class="text-xs font-medium text-slate-500 hover:text-slate-800">Reset filter</button>@can('view_any_petty_cash::expense')<a href="{{ route('app.petty-cash.expenses.archive') }}" wire:navigate class="text-xs font-medium text-slate-500 hover:text-slate-800">Arsip →</a>@endcan</div><select wire:model.live="perPage" class="w-20 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs">@foreach ([10, 25, 50] as $size)<option value="{{ $size }}">{{ $size }}</option>@endforeach</select></div>
    </div>

    @if ($selected !== [])
        @can('delete_petty_cash::expense')
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3"><p class="text-sm font-medium text-blue-900">{{ count($selected) }} pengeluaran dipilih</p><div class="flex gap-2"><button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-xl border border-blue-200 bg-white px-3 py-1.5 text-xs font-semibold text-blue-800">Batal pilih</button><button type="button" wire:click="requestBulkDelete" wire:loading.attr="disabled" class="rounded-xl bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white">Hapus terpilih</button></div></div>
        @endcan
    @endif

    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($expenses as $expense)
            <article wire:key="pc-expense-mobile-{{ $expense->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start gap-2.5">
                    @can('delete_petty_cash::expense')
                    <input type="checkbox" value="{{ $expense->id }}" wire:model.live="selected" wire:loading.attr="disabled" aria-label="Pilih {{ $expense->expense_number }}" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700">
                    @endcan
                    <div class="min-w-0 flex-1">
                        @can('view_petty_cash::expense')
                        <a href="{{ route('app.petty-cash.expenses.show', $expense) }}" wire:navigate.hover class="block truncate text-sm font-semibold text-slate-900">{{ $expense->expense_number }}</a>
                        @else
                        <span class="block truncate text-sm font-semibold text-slate-900">{{ $expense->expense_number }}</span>
                        @endcan
                        <p class="mt-0.5 text-xs text-slate-500">{{ $expense->date?->translatedFormat('d M Y') }} · {{ $expense->category?->name ?? '-' }} · <span class="font-semibold {{ $expense->isBon() ? 'text-amber-700' : 'text-emerald-700' }}">{{ $expense->isBon() ? 'BON' : 'Selesai' }}</span></p>
                        <p class="mt-2 truncate text-xs text-slate-600">{{ $expense->recipient }}</p>
                    </div>
                    <p class="shrink-0 text-sm font-semibold tabular-nums text-rose-600">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</p>
                </div>
                <p class="mt-2 line-clamp-2 border-t border-slate-100 pt-2 text-xs text-slate-600">{{ $expense->description }}</p>
                <div class="mt-3 flex gap-2">
                    @can('verify_petty_cash::expense')
                        @if ($expense->isBon())
                            <button type="button" wire:click="openVerify('{{ $expense->id }}')" class="flex-1 rounded-xl bg-emerald-700 px-3 py-2 text-center text-xs font-semibold text-white shadow-sm">Verifikasi</button>
                        @endif
                    @endcan
                    @can('view_petty_cash::expense')
                    <a href="{{ route('app.petty-cash.expenses.show', $expense) }}" wire:navigate.hover class="flex-1 rounded-xl bg-blue-50 px-3 py-2 text-center text-xs font-semibold text-blue-800">Detail</a>
                    @endcan
                    @can('update_petty_cash::expense')<a href="{{ route('app.petty-cash.expenses.edit', $expense) }}" wire:navigate.hover class="rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-600">Edit</a>@endcan
                    @can('delete_petty_cash::expense')<button type="button" wire:click="requestDelete('{{ $expense->id }}')" class="rounded-xl border border-rose-200 px-3 py-2 text-xs text-rose-600">Hapus</button>@endcan
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm"><p class="text-sm font-medium text-slate-900">Belum ada pengeluaran</p><p class="mt-1 text-xs text-slate-500">Catat pengeluaran pertama jika saldo tersedia.</p></div>
        @endforelse
        @if ($expenses->hasPages())<div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><x-table-pagination :paginator="$expenses" /></div>@endif
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll">
            <table class="w-full min-w-[960px] table-fixed divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        <th class="w-10 py-3.5 pl-6 pr-2">@can('delete_petty_cash::expense')<label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700" aria-label="Pilih semua"></label>@endcan</th>
                        <th class="w-[150px] px-3 py-3.5">Nomor</th><th class="w-[100px] px-3 py-3.5">Tanggal</th><th class="w-[120px] px-3 py-3.5">Kategori</th><th class="w-[140px] px-3 py-3.5">Penerima</th><th class="px-3 py-3.5">Keterangan</th><th class="w-[130px] px-3 py-3.5 text-right">Nominal</th><th class="w-[90px] py-3.5 pl-3 pr-6 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($expenses as $expense)
                        <tr wire:key="pc-expense-row-{{ $expense->id }}" class="hover:bg-slate-50/60">
                            <td class="py-4 pl-6 pr-2">@can('delete_petty_cash::expense')<input type="checkbox" value="{{ $expense->id }}" wire:model.live="selected" wire:loading.attr="disabled" class="h-4 w-4 rounded border-slate-300 text-blue-700" aria-label="Pilih {{ $expense->expense_number }}">@endcan</td>
                            <td class="px-3 py-4">@can('view_petty_cash::expense')<a href="{{ route('app.petty-cash.expenses.show', $expense) }}" wire:navigate.hover class="font-medium text-slate-900 hover:text-blue-700">{{ $expense->expense_number }}</a>@else<span class="font-medium text-slate-900">{{ $expense->expense_number }}</span>@endcan<p class="mt-0.5 text-xs text-slate-500">{{ $expense->user?->name ?? '-' }}</p></td>
                            <td class="whitespace-nowrap px-3 py-4 text-slate-600">{{ $expense->date?->translatedFormat('d M Y') }}</td>
                            <td class="px-3 py-4 text-slate-600">{{ $expense->category?->name ?? '-' }}<span class="ml-1 text-xs font-semibold {{ $expense->isBon() ? 'text-amber-700' : 'text-emerald-700' }}">· {{ $expense->isBon() ? 'BON' : 'Selesai' }}</span></td>
                            <td class="px-3 py-4 text-slate-700">{{ $expense->recipient }}</td>
                            <td class="max-w-[15rem] px-3 py-4"><p class="line-clamp-2 text-xs text-slate-600">{{ $expense->description }}</p></td>
                            <td class="whitespace-nowrap px-3 py-4 text-right font-semibold tabular-nums text-rose-600">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right"><div class="flex items-center justify-end gap-1">
                                @can('verify_petty_cash::expense')
                                    @if ($expense->isBon())
                                        <button type="button" wire:click="openVerify('{{ $expense->id }}')" title="Verifikasi SPJ" aria-label="Verifikasi SPJ" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-emerald-50 hover:text-emerald-700"><svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg></button>
                                    @endif
                                @endcan
                                @can('view_petty_cash::expense')
                                <a href="{{ route('app.petty-cash.reports.expense-detail', $expense) }}" target="_blank" title="PDF" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-emerald-50 hover:text-emerald-700" rel="noopener noreferrer"><svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg></a>
                                <a href="{{ route('app.petty-cash.expenses.show', $expense) }}" wire:navigate.hover title="Detail" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-blue-50 hover:text-blue-700"><svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></a>
                                @endcan
                                @can('update_petty_cash::expense')<a href="{{ route('app.petty-cash.expenses.edit', $expense) }}" wire:navigate.hover title="Edit" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100"><svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></a>@endcan
                                @can('delete_petty_cash::expense')<button type="button" wire:click="requestDelete('{{ $expense->id }}')" title="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-rose-50 hover:text-rose-600"><svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg></button>@endcan
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-6 py-16 text-center"><p class="text-sm font-medium text-slate-900">Belum ada pengeluaran</p><p class="mt-1 text-xs text-slate-500">Catat pengeluaran pertama jika saldo tersedia.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-table-pagination :paginator="$expenses" />
    </div>

    @if ($deleteOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" role="dialog" aria-modal="true" aria-labelledby="pc-delete-title"><div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <h2 id="pc-delete-title" class="text-lg font-semibold text-slate-900">Hapus Pengeluaran</h2><p class="mt-1 text-sm text-slate-500">Pengeluaran <strong>{{ $deletingNumber }}</strong> akan diarsipkan dan saldo dikembalikan.</p>
            <form wire:submit="confirmDelete" class="mt-4 space-y-4">
                <div><label for="pc-delete-reason" class="block text-sm font-medium text-slate-700">Alasan Penghapusan <span class="text-rose-600">*</span></label><textarea id="pc-delete-reason" rows="3" wire:model="deleteReason" placeholder="Minimal 10 karakter…" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm shadow-sm outline-none focus:border-rose-500"></textarea>@error('deleteReason')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label for="pc-delete-password" class="block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-600">*</span></label><input id="pc-delete-password" type="password" wire:model="deletePassword" autocomplete="current-password" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm shadow-sm outline-none focus:border-rose-500">@error('deletePassword')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div class="flex justify-end gap-2"><button type="button" wire:click="cancelDelete" class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Batal</button><button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">Hapus</button></div>
            </form>
        </div></div>
    @endif

    @if ($bulkOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" role="dialog" aria-modal="true" aria-labelledby="pc-bulk-title"><div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <h2 id="pc-bulk-title" class="text-lg font-semibold text-slate-900">Hapus {{ count($selected) }} Pengeluaran</h2><p class="mt-1 text-sm text-slate-500">Semua pengeluaran terpilih akan diarsipkan.</p>
            <form wire:submit="confirmBulkDelete" class="mt-4 space-y-4">
                <div><label for="pc-bulk-reason" class="block text-sm font-medium text-slate-700">Alasan Penghapusan <span class="text-rose-600">*</span></label><textarea id="pc-bulk-reason" rows="3" wire:model="bulkReason" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm shadow-sm"></textarea>@error('bulkReason')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label for="pc-bulk-password" class="block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-600">*</span></label><input id="pc-bulk-password" type="password" wire:model="bulkPassword" autocomplete="current-password" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm shadow-sm">@error('bulkPassword')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div class="flex justify-end gap-2"><button type="button" wire:click="cancelBulkDelete" class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-600">Batal</button><button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white">Hapus</button></div>
            </form>
        </div></div>
    @endif

    @if ($verifyingExpense)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/40 backdrop-blur-sm sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="spj-modal-title" wire:click.self="cancelVerify">
            <div class="max-h-[92dvh] w-full max-w-lg overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="min-w-0">
                        <h2 id="spj-modal-title" class="text-sm font-semibold text-slate-900">Verifikasi SPJ</h2>
                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $verifyingExpense->expense_number }} · {{ $verifyingExpense->recipient }}</p>
                        <p class="mt-0.5 text-sm font-semibold text-slate-900">Rp {{ number_format((float) $verifyingExpense->amount, 0, ',', '.') }}</p>
                    </div>
                    <button type="button" wire:click="cancelVerify" class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="submitVerify" class="max-h-[75dvh] space-y-4 overflow-y-auto p-4">
                    <div>
                        <label for="spj-receipt" class="mb-1.5 block text-xs font-semibold text-slate-700">Foto Nota / Bukti / Struk <span class="text-rose-600">*</span></label>
                        @if ($spjReceipt)
                            <div class="mb-2 flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2">
                                <img src="{{ $spjReceipt->temporaryUrl() }}" alt="Pratinjau nota" class="h-14 w-14 rounded-lg object-cover">
                                <span class="min-w-0 flex-1 truncate text-xs text-slate-600">{{ $spjReceipt->getClientOriginalName() }}</span>
                                <button type="button" wire:click="$set('spjReceipt', null)" class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus nota">×</button>
                            </div>
                        @endif
                        <input id="spj-receipt" type="file" wire:model="spjReceipt" accept="image/jpeg,image/png,image/webp" class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        <div wire:loading wire:target="spjReceipt" class="mt-1 text-xs text-blue-700">Mengunggah…</div>
                        @error('spjReceipt') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="spj-request-document" class="mb-1.5 block text-xs font-semibold text-slate-700">Form Permintaan yang Disetujui <span class="text-rose-600">*</span></label>
                        <input id="spj-request-document" type="file" wire:model="spjRequestDocument" accept="application/pdf,image/jpeg,image/png,image/webp" class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        <div wire:loading wire:target="spjRequestDocument" class="mt-1 text-xs text-blue-700">Mengunggah…</div>
                        @error('spjRequestDocument') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="spj-note" class="mb-1.5 block text-xs font-semibold text-slate-700">Catatan Verifikasi</label>
                        <textarea id="spj-note" rows="2" wire:model="verificationNote" maxlength="1000" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" placeholder="Opsional…"></textarea>
                        @error('verificationNote') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" wire:click="cancelVerify" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="submitVerify" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800 disabled:opacity-60">Verifikasi &amp; Selesaikan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
