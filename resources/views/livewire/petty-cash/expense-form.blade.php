<div class="mx-auto max-w-5xl space-y-6">
    @php
        $categoryOptions = $categories
            ->mapWithKeys(fn ($category) => [$category->id => $category->name.(! $category->is_active ? ' (nonaktif)' : '')])
            ->all();
    @endphp

    <div>
        <a href="{{ $expense ? route('app.petty-cash.expenses.show', $expense) : route('app.petty-cash.expenses.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            {{ $expense ? 'Kembali ke Detail' : 'Kembali ke Pengeluaran Kas Kecil' }}
        </a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ $expense ? 'Ubah Pengeluaran Kas Kecil' : 'Catat Pengeluaran Kas Kecil' }}</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">Mengurangi saldo kas kecil.</p>
    </div>

    <form wire:submit="save" class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <div class="space-y-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="date" class="block text-sm font-medium text-slate-700">Tanggal Pengeluaran <span class="text-rose-600">*</span></label>
                        <input id="date" type="date" max="{{ now()->toDateString() }}" wire:model.live="form.date" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-slate-700">Kategori <span class="text-rose-600">*</span></label>
                        <x-searchable-select
                            id="category_id"
                            model="form.category_id"
                            :value="$form['category_id'] ?? ''"
                            :options="$categoryOptions"
                            placeholder="Pilih kategori"
                            :invalid="$errors->has('form.category_id')"
                            class="mt-1.5"
                        />
                        @error('form.category_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="amount" class="block text-sm font-medium text-slate-700">Nominal <span class="text-rose-600">*</span></label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm font-medium text-slate-500">Rp</span>
                            <input id="amount" type="number" inputmode="numeric" min="1" step="1" wire:model.live.debounce.300ms="form.amount" class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-9 pr-3 text-sm font-semibold tabular-nums shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        </div>
                        @if ($available > 0)
                            <p class="mt-1.5 text-xs text-slate-500">Saldo tersedia: <span class="font-semibold text-slate-700">Rp {{ number_format($available, 0, ',', '.') }}</span></p>
                        @endif
                        @error('form.amount') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="recipient" class="block text-sm font-medium text-slate-700">Penerima <span class="text-rose-600">*</span></label>
                        <input id="recipient" type="text" wire:model="form.recipient" placeholder="Nama penerima atau toko" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.recipient') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="description" class="block text-sm font-medium text-slate-700">Keterangan <span class="text-rose-600">*</span></label>
                        <textarea id="description" rows="3" wire:model="form.description" placeholder="Jelaskan penggunaan kas kecil minimal 10 karakter…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500"></textarea>
                        @error('form.description') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                @if ($available <= 0)
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                        <span>Saldo kas kecil kosong. Tambahkan pengisian kas terlebih dahulu.</span>
                        @can('create_petty_cash::deposit')<a href="{{ route('app.petty-cash.deposits.create') }}" wire:navigate class="rounded-lg bg-amber-900 px-2.5 py-1.5 text-xs font-semibold text-white">Tambah Pengisian</a>@endcan
                    </div>
                @endif
            </section>

            <section class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm sm:p-6">
                <h2 class="text-sm font-semibold text-amber-900">BON Kas Kecil</h2>
                <p class="mt-1 text-xs leading-relaxed text-amber-800">Pengeluaran ini dicatat sebagai BON. Unggah nota/struk dan form permintaan yang sudah disetujui saat verifikasi di halaman <strong>Pengeluaran Kas Kecil</strong>, bukan di sini.</p>
            </section>

            <div class="flex flex-wrap items-center justify-end gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                <a href="{{ $expense ? route('app.petty-cash.expenses.show', $expense) : route('app.petty-cash.expenses.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" wire:loading.attr="disabled" @disabled($available <= 0) class="rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50">Simpan BON</button>
            </div>
        </div>

        <aside class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Ringkasan Kas</p>
            <dl class="mt-4 space-y-4">
                <div><dt class="text-xs text-slate-500">Saldo saat ini</dt><dd class="mt-0.5 text-lg font-semibold tabular-nums text-slate-900">Rp {{ number_format($balance, 0, ',', '.') }}</dd></div>
                <div><dt class="text-xs text-slate-500">Nominal pengeluaran</dt><dd class="mt-0.5 text-sm font-semibold tabular-nums text-rose-600">Rp {{ number_format((float) ($form['amount'] ?: 0), 0, ',', '.') }}</dd></div>
                <div class="border-t border-slate-100 pt-4"><dt class="text-xs text-slate-500">Sisa setelah pengeluaran</dt><dd class="mt-0.5 text-sm font-semibold tabular-nums {{ $available - (float) ($form['amount'] ?: 0) < 0 ? 'text-rose-600' : 'text-emerald-700' }}">Rp {{ number_format($available - (float) ($form['amount'] ?: 0), 0, ',', '.') }}</dd></div>
            </dl>
        </aside>
    </form>
</div>
