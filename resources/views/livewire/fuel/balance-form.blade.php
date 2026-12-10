<div class="mx-auto max-w-5xl space-y-6">
    @php $fuelTypeOptions = $fuelTypes->pluck('name', 'id')->all(); @endphp

    <div>
        <a href="{{ $balance ? route('app.fuel.balances.show', $balance) : route('app.fuel.balances.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            {{ $balance ? 'Kembali ke Detail Deposit' : 'Kembali ke Saldo BBM' }}
        </a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ $balance ? 'Ubah Deposit BBM' : 'Tambah Deposit BBM' }}</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">Dana BBM masuk; sisa saldo dihitung otomatis.</p>
    </div>

    <form wire:submit="save" class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="fuel_type_id" class="block text-sm font-medium text-slate-700">Jenis BBM <span class="text-rose-600">*</span></label>
                    <x-searchable-select
                        id="fuel_type_id"
                        model="form.fuel_type_id"
                        :value="$form['fuel_type_id'] ?? ''"
                        :options="$fuelTypeOptions"
                        placeholder="Pilih jenis BBM"
                        :disabled="(bool) $balance"
                        :invalid="$errors->has('form.fuel_type_id')"
                        live
                        class="mt-1.5"
                    />
                    @if ($balance)
                        <p class="mt-1.5 text-xs text-slate-500">Jenis BBM tidak dapat diubah karena deposit sudah memiliki riwayat saldo.</p>
                    @endif
                    @error('form.fuel_type_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="date" class="block text-sm font-medium text-slate-700">Tanggal Deposit <span class="text-rose-600">*</span></label>
                    <input id="date" type="date" max="{{ now()->toDateString() }}" wire:model.live="form.date" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="deposit_amount" class="block text-sm font-medium text-slate-700">Jumlah Deposit <span class="text-rose-600">*</span></label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm font-medium text-slate-500">Rp</span>
                        <input id="deposit_amount" type="number" inputmode="numeric" min="1" step="1" @if ($editableCapacity !== null) max="{{ max(0, (int) $editableCapacity) }}" @endif wire:model.live.debounce.300ms="form.deposit_amount" placeholder="0" class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-9 pr-3 text-sm font-semibold tabular-nums shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    @if ($selectedType)
                        <p class="mt-1.5 text-xs text-slate-500">Maksimal yang bisa {{ $balance ? 'diisi' : 'ditambahkan' }}: <span class="font-semibold text-slate-700">{{ $editableCapacity === null ? 'Tidak dibatasi' : 'Rp '.number_format($editableCapacity, 0, ',', '.') }}</span></p>
                    @endif
                    @error('form.deposit_amount') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 rounded-xl border border-blue-100 bg-blue-50/70 p-4">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-blue-700 shadow-sm">
                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                        </span>
                        <div class="text-xs leading-relaxed text-blue-900">
                            <p class="font-semibold">Saldo baru akan menjadi Rp {{ number_format($projectedRemaining, 0, ',', '.') }}</p>
                            <p class="mt-0.5 text-blue-800/80">Deposit menambah saldo terakhir. Pemakaian BBM mengurangi saldo dan tercatat pada transaksi.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 pt-5">
                <a href="{{ $balance ? route('app.fuel.balances.show', $balance) : route('app.fuel.balances.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Batal</a>
                <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="save">Simpan Deposit</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            </div>
        </section>

        <aside class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Ringkasan Saldo</p>
                <dl class="mt-4 space-y-4">
                    <div>
                        <dt class="text-xs text-slate-500">Jenis BBM</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $selectedType?->name ?? 'Belum dipilih' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Saldo Saat Ini</dt>
                        <dd class="mt-0.5 text-lg font-semibold tabular-nums text-slate-900">Rp {{ number_format($latestRemaining, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Batas Maksimal</dt>
                        <dd class="mt-0.5 text-sm font-medium tabular-nums text-slate-700">{{ (float) ($selectedType?->max_deposit ?? 0) > 0 ? 'Rp '.number_format((float) $selectedType->max_deposit, 0, ',', '.') : 'Tidak dibatasi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Sisa Kapasitas</dt>
                        <dd class="mt-0.5 text-sm font-medium tabular-nums {{ $capacity === null ? 'text-slate-700' : ($capacity > 0 ? 'text-emerald-700' : 'text-rose-600') }}">{{ $capacity === null ? 'Tidak dibatasi' : 'Rp '.number_format($capacity, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
                <div class="flex gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-amber-700 shadow-sm">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    </span>
                    <p class="text-xs leading-relaxed text-amber-900">Deposit tidak bisa dihapus jika sudah dipakai transaksi. Koreksi nominal akan menghitung ulang saldo sesudahnya.</p>
                </div>
            </section>
        </aside>
    </form>
</div>
