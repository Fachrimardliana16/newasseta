@php
    $rupiah = fn ($value) => 'Rp '.number_format((float) $value, 0, ',', '.');
@endphp

<div class="mx-auto max-w-[1500px] space-y-5" x-data="{ filtersOpen: {{ $q !== '' || $category !== '' || $low !== '' ? 'true' : 'false' }} }" @open-create.window="$wire.openCreate()" @atk-usage-opened.window="$nextTick(() => document.getElementById('atk-usage-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' }))">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="flex min-w-0 items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-900 text-white shadow-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75m6 3h4.5"/>
                </svg>
            </span>
            <div class="min-w-0">
                <h1 class="text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Pengelolaan ATK</h1>
                <p class="hidden mt-0.5 text-sm text-slate-500 sm:block">Pengambilan ATK dan pemantauan stok.</p>
            </div>
        </div>

        <div class="grid w-full grid-cols-2 gap-2 sm:flex sm:w-auto sm:items-center">
            <button
                type="button"
                @click="filtersOpen = !filtersOpen"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 sm:w-auto"
                :aria-expanded="filtersOpen.toString()"
            >
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/></svg>
                Filter
                @if ($q !== '' || $category !== '' || $low !== '')
                    <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-blue-900 px-1.5 text-xs font-bold text-white">!</span>
                @endif
            </button>
            <a href="{{ route('app.atk.stock') }}" wire:navigate class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:bg-emerald-100 sm:w-auto">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m0 0l-6.75-6.75M12 19.5l6.75-6.75"/></svg>
                Stock
            </a>
            <button
                type="button"
                wire:click="openUsage"
                class="col-span-2 inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-blue-900 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 sm:col-span-1 sm:w-auto"
            >
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Ambil ATK
            </button>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-2 sm:gap-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <div class="flex items-center justify-between gap-1">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Jenis Barang</p>
                <span class="hidden h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-800 sm:flex">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75"/></svg>
                </span>
            </div>
            <p class="mt-1.5 text-lg font-semibold leading-tight tabular-nums text-slate-900 sm:mt-2 sm:text-2xl">{{ number_format($stats['items'], 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">Barang terdaftar</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <div class="flex items-center justify-between gap-1">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Stok Menipis</p>
                <span class="hidden h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700 sm:flex">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </span>
            </div>
            <p class="mt-1.5 text-lg font-semibold leading-tight tabular-nums {{ $stats['low'] > 0 ? 'text-amber-700' : 'text-slate-900' }} sm:mt-2 sm:text-2xl">{{ number_format($stats['low'], 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">Di bawah ambang</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <div class="flex items-center justify-between gap-1">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500 sm:text-xs">Nilai Persediaan</p>
                <span class="hidden h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 sm:flex">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="mt-1.5 break-words text-[13px] font-semibold leading-tight tabular-nums text-slate-900 sm:mt-2 sm:text-2xl" title="{{ $rupiah($stats['value']) }}">{{ $rupiah($stats['value']) }}</p>
            <p class="mt-0.5 text-xs leading-tight text-slate-500 sm:text-xs">Stok × harga</p>
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="flex items-start gap-2 rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
            <svg aria-hidden="true" focusable="false" class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ $flashMessage }}</span>
        </div>
    @endif

    <div class="grid gap-5 xl:grid-cols-[minmax(0,340px)_minmax(0,1fr)] xl:items-start">
        <section id="atk-usage-form" class="{{ $usageOpen ? '' : 'hidden' }} xl:sticky xl:top-24 xl:block scroll-mt-24">
            <div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Pengambilan ATK</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Catat barang yang diambil dari persediaan.</p>
                    </div>
                    <button type="button" wire:click="cancelUsage" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 xl:hidden" aria-label="Tutup form">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="saveUsage" class="space-y-4 px-5 py-5">
                    <div>
                        <label for="usage-item" class="mb-1.5 block text-sm font-medium text-slate-700">Barang <span class="text-rose-600">*</span></label>
                        <x-searchable-select
                            id="usage-item"
                            model="usageForm.atk_item_id"
                            :value="$usageForm['atk_item_id'] ?? ''"
                            :options="$itemOptions->mapWithKeys(fn ($option) => [$option->id => $option->name.' — stok '.number_format($option->stock, 0, ',', '.').' '.$option->unit])->all()"
                            placeholder="Pilih barang…"
                            :invalid="$errors->has('usageForm.atk_item_id')"
                            live
                        />
                        @error('usageForm.atk_item_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    @if ($selectedUsageItem)
                        <div class="rounded-xl border border-blue-100 bg-blue-50/60 px-3 py-2.5 text-xs text-blue-900">
                            <div class="flex items-center justify-between gap-2">
                                <span>Stok tersedia</span>
                                <span class="font-semibold tabular-nums">{{ number_format($selectedUsageItem->stock, 0, ',', '.') }} {{ $selectedUsageItem->unit }}</span>
                            </div>
                            @if ($selectedUsageItem->isLowStock($lowStockThreshold))
                                <p class="mt-1 font-medium text-amber-700">Stok sudah menipis.</p>
                            @endif
                        </div>
                    @endif

                    <div>
                        <label for="usage-recipient" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Pengambil <span class="text-rose-600">*</span></label>
                        <input id="usage-recipient" type="text" wire:model="usageForm.recipient_name" placeholder="Nama orang yang mengambil ATK" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('usageForm.recipient_name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                        <div>
                            <label for="usage-quantity" class="mb-1.5 block text-sm font-medium text-slate-700">Jumlah <span class="text-rose-600">*</span></label>
                            <input id="usage-quantity" type="number" inputmode="numeric" min="1" max="{{ $selectedUsageItem?->stock ?? 1000000 }}" wire:model="usageForm.quantity" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('usageForm.quantity') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="usage-date" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal <span class="text-rose-600">*</span></label>
                            <input id="usage-date" type="date" wire:model="usageForm.movement_date" max="{{ now()->toDateString() }}" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('usageForm.movement_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="usage-photo" class="mb-1.5 block text-sm font-medium text-slate-700">Foto Verifikasi <span class="text-rose-600">*</span></label>
                        @if ($usagePhoto)
                            <div class="mb-2 flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-2">
                                <img src="{{ $usagePhoto->temporaryUrl() }}" alt="Pratinjau foto verifikasi" class="h-14 w-14 rounded-lg object-cover">
                                <span class="min-w-0 flex-1 truncate text-xs text-slate-600">{{ $usagePhoto->getClientOriginalName() }}</span>
                                <button type="button" wire:click="$set('usagePhoto', null)" class="rounded-lg p-1.5 text-slate-500 hover:bg-white hover:text-rose-600" aria-label="Hapus foto">
                                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endif
                        <input id="usage-photo" type="file" wire:model="usagePhoto" accept="image/jpeg,image/png,image/webp" capture="environment" class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        <p class="mt-1.5 text-xs text-slate-500">Wajib: foto barang bersama orang yang mengambil. Maksimal 5 MB.</p>
                        <div wire:loading wire:target="usagePhoto" class="mt-1 text-xs font-medium text-blue-700">Mengunggah…</div>
                        @error('usagePhoto') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="usage-notes" class="mb-1.5 block text-sm font-medium text-slate-700">Catatan</label>
                        <textarea id="usage-notes" rows="2" wire:model="usageForm.notes" placeholder="Contoh: Untuk rapat bagian umum" class="block w-full resize-y rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                        @error('usageForm.notes') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="cancelUsage" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="saveUsage" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                            <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="saveUsage" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            <span wire:loading.remove wire:target="saveUsage">Simpan Pengambilan</span>
                            <span wire:loading wire:target="saveUsage">Menyimpan…</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <div class="min-w-0 space-y-4">
            <div x-cloak x-show="filtersOpen" x-transition.origin.top class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_190px_190px_auto] sm:items-end">
                    <div>
                        <label for="atk-search" class="mb-1.5 block text-xs font-semibold text-slate-600">Cari</label>
                        <div class="relative">
                            <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                            <input id="atk-search" type="search" wire:model.live.debounce.300ms="q" placeholder="Nama barang atau catatan…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        </div>
                    </div>
                    <div>
                        <label for="atk-category" class="mb-1.5 block text-xs font-semibold text-slate-600">Kategori</label>
                        <select id="atk-category" wire:model.live="category" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="atk-low" class="mb-1.5 block text-xs font-semibold text-slate-600">Kondisi Stok</label>
                        <select id="atk-low" wire:model.live="low" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Semua stok</option>
                            <option value="1">Stok menipis</option>
                        </select>
                    </div>
                    <button type="button" wire:click="resetFilters" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992V4.356M2.985 19.644v-4.992h4.992m0 0a8.25 8.25 0 0013.803-3.66m-18.56 1.008a8.25 8.25 0 0113.803-3.66"/></svg>
                        Reset
                    </button>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Daftar ATK</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Ambang notifikasi: stok minimum barang atau {{ number_format($lowStockThreshold, 0, ',', '.') }} unit.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('app.atk.stock', ['report' => 1]) }}" wire:navigate class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                        Laporan
                    </a>
                    <button type="button" wire:click="openCreate" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Barang
                    </button>
                </div>
            </div>

            @if ($selected !== [])
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3">
                    <p class="text-sm font-medium text-blue-900">{{ count($selected) }} barang dipilih</p>
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="clearSelection" class="rounded-xl border border-blue-200 bg-white px-3 py-1.5 text-xs font-semibold text-blue-800 transition hover:bg-blue-50">Batal pilih</button>
                        @can('delete_atk')
                            <button type="button" wire:click="bulkDelete" wire:confirm="Hapus {{ count($selected) }} barang ATK terpilih beserta riwayat stoknya?" class="rounded-xl bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-700">Hapus terpilih</button>
                        @endcan
                    </div>
                </div>
            @endif

            <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
                <div class="table-scroll relative w-full">
                    <table class="w-full min-w-[760px] table-fixed text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th scope="col" class="w-10 px-3 py-3"><label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:click="toggleSelectPage" @checked($selectPage && count($selected) === count($pageIds)) title="Pilih semua di halaman ini" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500"></label></th>
                                <th scope="col" class="px-4 py-3"><button type="button" wire:click="sortBy('name')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Barang @if ($sort === 'name')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                                <th scope="col" class="w-[110px] px-4 py-3"><button type="button" wire:click="sortBy('stock')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Stok @if ($sort === 'stock')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                                <th scope="col" class="w-[105px] px-4 py-3"><button type="button" wire:click="sortBy('price')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Harga @if ($sort === 'price')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                                <th scope="col" class="w-[105px] px-4 py-3">Nilai</th>
                                <th scope="col" class="w-[90px] px-4 py-3">Status</th>
                                <th scope="col" class="w-[125px] px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($items as $item)
                                @php $isLow = $item->isLowStock($lowStockThreshold); @endphp
                                <tr wire:key="atk-desktop-{{ $item->id }}" class="transition hover:bg-slate-50/70">
                                    <td class="px-3 py-3 align-top">
                                        <input type="checkbox" value="{{ $item->id }}" wire:model.live="selected" aria-label="Pilih {{ $item->name }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $isLow ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-blue-800' }}">
                                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75"/></svg>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate font-medium text-slate-900" title="{{ $item->name }}">{{ $item->name }}</p>
                                                <p class="mt-0.5 line-clamp-1 text-xs text-slate-500" title="{{ $item->category ?: 'Tanpa kategori' }}">{{ $item->category ?: 'Tanpa kategori' }}@if ($item->notes) · {{ $item->notes }}@endif</p>
                                                @if ($item->barcode)
                                                    <p class="mt-0.5 line-clamp-1 text-xs font-medium text-emerald-700" title="Barcode {{ $item->barcode }}">{{ $item->barcode }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <span class="font-semibold tabular-nums {{ $isLow ? 'text-amber-700' : 'text-slate-900' }}">{{ number_format($item->stock, 0, ',', '.') }}</span>
                                        <span class="text-xs text-slate-500">/ min {{ number_format($item->min_stock, 0, ',', '.') }} {{ $item->unit }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 align-top tabular-nums text-slate-600">{{ $rupiah($item->price) }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 align-top font-medium tabular-nums text-slate-800">{{ $rupiah((float) $item->stock * (float) $item->price) }}</td>
                                    <td class="px-4 py-3 align-top">
                                        @if ($isLow)
                                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Menipis</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">Aman</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-center justify-end gap-1">
                                            <button type="button" wire:click="openUsage('{{ $item->id }}')" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700" title="Ambil ATK" aria-label="Ambil {{ $item->name }}">
                                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                            </button>
                                            <button type="button" wire:click="openEdit('{{ $item->id }}')" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700" title="Ubah barang" aria-label="Ubah barang {{ $item->name }}">
                                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                                            </button>
                                            <button type="button" wire:click="delete('{{ $item->id }}')" wire:confirm="Hapus barang ini beserta seluruh riwayat stoknya?" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus barang" aria-label="Hapus barang {{ $item->name }}">
                                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-14 text-center">
                                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                            <svg aria-hidden="true" focusable="false" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75"/></svg>
                                        </span>
                                        <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada barang ATK</p>
                                        <p class="mt-1 text-xs text-slate-500">Tambahkan barang untuk mulai memantau persediaan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($items->hasPages())
                    <div class="md:col-span-2 border-t border-slate-100 px-4 py-3">
                        <x-table-pagination :paginator="$items" />
                    </div>
                @endif
            </div>

            <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
                @forelse ($items as $item)
                    @php $isLow = $item->isLowStock($lowStockThreshold); @endphp
                    <article wire:key="atk-mobile-{{ $item->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex min-w-0 items-center gap-2.5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $isLow ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-blue-800' }}">
                                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="truncate text-sm font-semibold text-slate-900">{{ $item->name }}</h2>
                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $item->category ?: 'Tanpa kategori' }}@if ($item->barcode) · {{ $item->barcode }}@endif</p>
                                </div>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <input type="checkbox" value="{{ $item->id }}" wire:model.live="selected" aria-label="Pilih {{ $item->name }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                                @if ($isLow)
                                    <span class="inline-flex shrink-0 items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Menipis</span>
                                @else
                                    <span class="inline-flex shrink-0 items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">Aman</span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-2 rounded-xl bg-slate-50 px-3 py-2.5 text-xs">
                            <div>
                                <p class="text-slate-500">Stok tersedia</p>
                                <p class="mt-0.5 font-semibold tabular-nums {{ $isLow ? 'text-amber-700' : 'text-slate-900' }}">{{ number_format($item->stock, 0, ',', '.') }} {{ $item->unit }}</p>
                                <p class="text-xs text-slate-500">Min. {{ number_format($item->min_stock, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-slate-500">Nilai persediaan</p>
                                <p class="mt-0.5 truncate font-semibold tabular-nums text-slate-900">{{ $rupiah((float) $item->stock * (float) $item->price) }}</p>
                                <p class="text-xs text-slate-500">{{ $rupiah($item->price) }} / {{ $item->unit }}</p>
                            </div>
                        </div>

                        <div class="mt-3 flex items-center justify-end gap-1 border-t border-slate-100 pt-3">
                            <button type="button" wire:click="openUsage('{{ $item->id }}')" class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-50">
                                <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                Ambil
                            </button>
                            <button type="button" wire:click="openEdit('{{ $item->id }}')" class="rounded-lg p-2 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700" aria-label="Ubah barang {{ $item->name }}">
                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                            </button>
                            <button type="button" wire:click="delete('{{ $item->id }}')" wire:confirm="Hapus barang ini beserta seluruh riwayat stoknya?" class="rounded-lg p-2 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus barang {{ $item->name }}">
                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                            </button>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-12 text-center">
                        <p class="text-sm font-semibold text-slate-700">Belum ada barang ATK</p>
                        <p class="mt-1 text-xs text-slate-500">Tambahkan barang untuk mulai memantau persediaan.</p>
                    </div>
                @endforelse

                @if ($items->hasPages())
                    <x-table-pagination :paginator="$items" />
                @endif
            </div>
        </div>
    </div>

    @if ($showModal)
        <div
            class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/40 p-0 backdrop-blur-sm sm:items-center sm:p-4"
            wire:click="closeModal"
            x-data
            @keydown.escape.window="$wire.closeModal()"
        >
            <div class="flex max-h-[92dvh] w-full max-w-2xl flex-col overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-2xl sm:max-h-[90dvh] sm:rounded-2xl" wire:click.stop>
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">{{ $editingId ? 'Ubah Barang ATK' : 'Barang ATK Baru' }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $editingId ? 'Perbarui informasi barang dan stok minimum.' : 'Tambahkan barang baru ke persediaan.' }}</p>
                    </div>
                    <button type="button" wire:click="closeModal" class="rounded-xl p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="saveItem" class="flex min-h-0 flex-1 flex-col">
                    <div class="min-h-0 flex-1 space-y-4 overflow-y-auto px-5 py-5">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="atk-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Barang <span class="text-rose-600">*</span></label>
                                <input id="atk-name" type="text" wire:model="form.name" placeholder="Contoh: Kertas A4 70gsm" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @error('form.name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="atk-barcode" class="mb-1.5 block text-sm font-medium text-slate-700">Barcode</label>
                                <input id="atk-barcode" type="text" wire:model="form.barcode" placeholder="Kosongkan untuk dibuat otomatis (contoh: ATK-00001)" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium tracking-wide shadow-sm outline-none placeholder:font-normal placeholder:tracking-normal placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                <p class="mt-1.5 text-xs text-slate-500">Kode unik barang untuk scan di halaman Stock ATK. Barcode otomatis memakai format ATK-00001.</p>
                                @error('form.barcode') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="atk-category-field" class="mb-1.5 block text-sm font-medium text-slate-700">Kategori</label>
                                <input id="atk-category-field" type="text" wire:model="form.category" placeholder="Contoh: Kertas" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @error('form.category') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="atk-unit" class="mb-1.5 block text-sm font-medium text-slate-700">Satuan <span class="text-rose-600">*</span></label>
                                <input id="atk-unit" type="text" wire:model="form.unit" placeholder="pcs, rim, box…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @error('form.unit') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="atk-stock" class="mb-1.5 block text-sm font-medium text-slate-700">Stok {{ $editingId ? 'Saat Ini' : 'Awal' }}</label>
                                <input id="atk-stock" type="number" inputmode="numeric" min="0" wire:model="form.stock" @disabled($editingId) class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500">
                                @if ($editingId)
                                    <p class="mt-1.5 text-xs text-slate-500">Gunakan halaman <a href="{{ route('app.atk.stock') }}" wire:navigate class="font-semibold text-blue-700 hover:underline">Stock</a> untuk menambah stok.</p>
                                @endif
                                @error('form.stock') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="atk-min-stock" class="mb-1.5 block text-sm font-medium text-slate-700">Stok Minimum <span class="text-rose-600">*</span></label>
                                <input id="atk-min-stock" type="number" inputmode="numeric" min="0" wire:model="form.min_stock" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @error('form.min_stock') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="atk-price" class="mb-1.5 block text-sm font-medium text-slate-700">Harga Satuan <span class="text-rose-600">*</span></label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm font-medium text-slate-500">Rp</span>
                                    <input id="atk-price" type="number" inputmode="decimal" min="0" step="0.01" wire:model="form.price" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-10 pr-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                </div>
                                @error('form.price') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="atk-notes" class="mb-1.5 block text-sm font-medium text-slate-700">Catatan</label>
                                <textarea id="atk-notes" rows="2" wire:model="form.notes" placeholder="Merek, ukuran, atau keterangan lain…" class="block w-full resize-y rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                                @error('form.notes') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        @if ($editingId && $editingMovements->isNotEmpty())
                            <div class="rounded-xl border border-slate-200 bg-slate-50/70">
                                <p class="border-b border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600">Riwayat Stok Terakhir</p>
                                <ul class="divide-y divide-slate-100">
                                    @foreach ($editingMovements as $movement)
                                        <li class="flex items-start justify-between gap-2 px-3 py-2 text-xs">
                                            <div class="min-w-0">
                                                <p class="font-medium text-slate-700">
                                                    <span class="{{ $movement->type === 'in' ? 'text-emerald-700' : 'text-rose-600' }}">{{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}</span>
                                                    {{ number_format($movement->quantity, 0, ',', '.') }}
                                                </p>
                                                <p class="mt-0.5 truncate text-slate-500">{{ $movement->notes ?: 'Tanpa catatan' }}</p>
                                            </div>
                                            <span class="shrink-0 text-xs text-slate-500">{{ $movement->movement_date?->format('d/m/Y') }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-slate-200 bg-slate-50/60 px-5 py-3">
                        <button type="button" wire:click="closeModal" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="saveItem" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                            <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="saveItem" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            <span wire:loading.remove wire:target="saveItem">Simpan</span>
                            <span wire:loading wire:target="saveItem">Menyimpan…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
