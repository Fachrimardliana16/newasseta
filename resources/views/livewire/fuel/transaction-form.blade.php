<div class="mx-auto max-w-6xl space-y-6">
    @php
        $fuelTypeOptions = $fuelTypes->pluck('name', 'id')->all();
        $fuelOptions = $fuels
            ->mapWithKeys(fn ($fuel) => [$fuel->id => $fuel->name.' — Rp '.number_format((float) $fuel->price, 0, ',', '.').'/'.($fuel->unit ?: 'L')])
            ->all();
        $vehicleOptions = $vehicles
            ->mapWithKeys(fn ($vehicle) => [$vehicle->id => $vehicle->license_plate.' — '.$vehicle->owner.' ('.($vehicle->vehicleType?->name ?? '-').')'])
            ->all();
    @endphp

    <div>
        <a href="{{ $transaction ? route('app.fuel.transactions.show', $transaction) : route('app.fuel.transactions.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            {{ $transaction ? 'Kembali ke Detail Transaksi' : 'Kembali ke Transaksi BBM' }}
        </a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ $transaction ? 'Ubah Transaksi BBM' : 'Catat Transaksi BBM' }}</h1>
        <p class="mt-1 text-sm text-slate-500">Pemakaian BBM akan mengurangi saldo jenis BBM yang dipilih dan volume dihitung dari harga produk.</p>
    </div>

    <form wire:submit="save" class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_21rem]">
        <div class="space-y-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Informasi Pemakaian</h2>
                        <p class="text-xs text-slate-500">Tanggal, jenis BBM, dan produk.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="usage_date" class="block text-sm font-medium text-slate-700">Tanggal Penggunaan <span class="text-rose-500">*</span></label>
                        <input id="usage_date" type="date" max="{{ now()->toDateString() }}" wire:model.live="form.usage_date" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.usage_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="fuel_type_id" class="block text-sm font-medium text-slate-700">Jenis BBM <span class="text-rose-500">*</span></label>
                        <x-searchable-select
                            id="fuel_type_id"
                            model="form.fuel_type_id"
                            :value="$form['fuel_type_id'] ?? ''"
                            :options="$fuelTypeOptions"
                            placeholder="Pilih jenis BBM"
                            :invalid="$errors->has('form.fuel_type_id')"
                            live
                            class="mt-1.5"
                        />
                        @error('form.fuel_type_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="fuel_id" class="block text-sm font-medium text-slate-700">Produk BBM <span class="text-rose-500">*</span></label>
                        <x-searchable-select
                            id="fuel_id"
                            model="form.fuel_id"
                            :value="$form['fuel_id'] ?? ''"
                            :options="$fuelOptions"
                            :placeholder="$form['fuel_type_id'] === '' ? 'Pilih jenis BBM terlebih dahulu' : 'Pilih produk BBM'"
                            :disabled="$form['fuel_type_id'] === ''"
                            :invalid="$errors->has('form.fuel_id')"
                            live
                            class="mt-1.5"
                        />
                        @if ($selectedFuel)
                            <p class="mt-1.5 text-xs text-slate-500">Harga satuan Rp {{ number_format((float) $selectedFuel->price, 0, ',', '.') }} per {{ $selectedFuel->unit ?: 'liter' }}.</p>
                        @endif
                        @error('form.fuel_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="amount" class="block text-sm font-medium text-slate-700">Jumlah Penggunaan <span class="text-rose-500">*</span></label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm font-medium text-slate-400">Rp</span>
                            <input id="amount" type="number" min="1" step="1" wire:model.live.debounce.300ms="form.amount" placeholder="0" class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-9 pr-3 text-sm font-semibold tabular-nums shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        </div>
                        @if ($selectedBalance)
                            <p class="mt-1.5 text-xs text-slate-500">Saldo tersedia: <span class="font-semibold {{ $availableBalance <= 0 ? 'text-rose-600' : 'text-slate-700' }}">Rp {{ number_format($availableBalance, 0, ',', '.') }}</span></p>
                            @if ((float) ($form['amount'] ?: 0) > $availableBalance)
                                <p class="mt-1.5 text-xs font-medium text-rose-600">Nominal melebihi saldo tersedia. Kurangi jumlah atau tambah deposit.</p>
                            @endif
                        @endif
                        @error('form.amount') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="volume" class="block text-sm font-medium text-slate-700">Volume (otomatis)</label>
                        <div class="relative mt-1.5">
                            <input id="volume" type="text" readonly value="{{ $form['volume'] !== '' ? number_format((float) $form['volume'], 2, ',', '.') : '0,00' }}" class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 pr-8 text-sm font-semibold tabular-nums text-slate-700 outline-none">
                            <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xs font-medium text-slate-400">L</span>
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">Dihitung dari jumlah dibagi harga produk.</p>
                    </div>
                </div>

                @if (! $selectedBalance || $availableBalance <= 0)
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                        <span>{{ ! $selectedBalance ? 'Belum ada deposit untuk jenis BBM ini.' : 'Saldo jenis BBM ini habis.' }} Transaksi tidak dapat disimpan sebelum ada deposit.</span>
                        @can('create_fuel::balance')
                            <a href="{{ route('app.fuel.balances.create') }}" wire:navigate class="rounded-lg bg-amber-900 px-2.5 py-1.5 text-[11px] font-semibold text-white">Tambah Deposit</a>
                        @endcan
                    </div>
                @endif
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                        </span>
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">Kendaraan</h2>
                            <p class="text-xs text-slate-500">Kendaraan difilter menurut jenis BBM.</p>
                        </div>
                    </div>
                    @can('create_fuel::vehicle')
                        <a href="{{ route('app.fuel.vehicles.create') }}" wire:navigate class="text-xs font-semibold text-blue-700 hover:text-blue-900">+ Kendaraan baru</a>
                    @endcan
                </div>

                <div class="mt-5">
                    <label for="fuel_vehicle_id" class="block text-sm font-medium text-slate-700">Nomor Kendaraan <span class="text-rose-500">*</span></label>
                    <x-searchable-select
                        id="fuel_vehicle_id"
                        model="form.fuel_vehicle_id"
                        :value="$form['fuel_vehicle_id'] ?? ''"
                        :options="$vehicleOptions"
                        :placeholder="$form['fuel_type_id'] === '' ? 'Pilih jenis BBM terlebih dahulu' : 'Pilih kendaraan'"
                        :disabled="$form['fuel_type_id'] === ''"
                        :invalid="$errors->has('form.fuel_vehicle_id')"
                        live
                        class="mt-1.5"
                    />
                    @error('form.fuel_vehicle_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.526 1.526 0 011.037-.443 48.282 48.282 0 005.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Keterangan &amp; Dokumen</h2>
                        <p class="text-xs text-slate-500">Jelaskan penggunaan dan lampirkan bukti.</p>
                    </div>
                </div>

                <div class="mt-5" x-data="{ count: {{ strlen((string) ($form['usage_description'] ?? '')) }} }">
                    <label for="usage_description" class="block text-sm font-medium text-slate-700">Keterangan Penggunaan <span class="text-rose-500">*</span></label>
                    <textarea id="usage_description" rows="3" wire:model="form.usage_description" @input="count = $event.target.value.length" placeholder="Contoh: Perjalanan dinas ke cabang unit wilayah utara…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                    <div class="mt-1.5 flex items-center justify-between gap-2">
                        <p class="text-xs text-slate-500">Minimal 10 karakter.</p>
                        <p class="text-[11px] tabular-nums text-slate-400"><span x-text="count"></span>/1000</p>
                    </div>
                    @error('form.usage_description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 p-4">
                        <p class="text-sm font-medium text-slate-800">Struk BBM</p>
                        <p class="mt-0.5 text-xs text-slate-500">Foto struk atau nota pembelian.</p>

                        @if ($form['fuel_receipt'])
                            <div class="mt-3 flex items-center gap-2 rounded-lg bg-slate-50 p-2">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($form['fuel_receipt']) }}" alt="Struk BBM" class="h-12 w-12 rounded-lg object-cover">
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($form['fuel_receipt']) }}" target="_blank" rel="noopener" class="min-w-0 flex-1 truncate text-xs font-medium text-blue-700">Lihat struk</a>
                                <button type="button" wire:click="removeReceipt" class="rounded-lg p-1.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus struk">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endif

                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <label class="flex cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                                <svg class="h-3.5 w-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                Unggah
                                <input type="file" wire:model="receiptUpload" accept="image/jpeg,image/png,image/webp" class="sr-only">
                            </label>
                            <label class="flex cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-800 transition hover:bg-blue-100">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                                Kamera
                                <input type="file" wire:model="receiptUpload" accept="image/*" capture="environment" class="sr-only">
                            </label>
                        </div>
                        <div wire:loading wire:target="receiptUpload" class="mt-2 text-xs font-medium text-blue-700">Mengunggah…</div>
                        @error('receiptUpload') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="rounded-xl border border-slate-200 p-4">
                        <p class="text-sm font-medium text-slate-800">Form Permintaan</p>
                        <p class="mt-0.5 text-xs text-slate-500">Dokumen permintaan BBM yang ditandatangani.</p>

                        @if ($form['invoice'])
                            <div class="mt-3 flex items-center gap-2 rounded-lg bg-slate-50 p-2">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($form['invoice']) }}" alt="Form permintaan" class="h-12 w-12 rounded-lg object-cover">
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($form['invoice']) }}" target="_blank" rel="noopener" class="min-w-0 flex-1 truncate text-xs font-medium text-blue-700">Lihat form</a>
                                <button type="button" wire:click="removeInvoice" class="rounded-lg p-1.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus form permintaan">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endif

                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <label class="flex cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                                <svg class="h-3.5 w-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                Unggah
                                <input type="file" wire:model="invoiceUpload" accept="image/jpeg,image/png,image/webp" class="sr-only">
                            </label>
                            <label class="flex cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-800 transition hover:bg-blue-100">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                                Kamera
                                <input type="file" wire:model="invoiceUpload" accept="image/*" capture="environment" class="sr-only">
                            </label>
                        </div>
                        <div wire:loading wire:target="invoiceUpload" class="mt-2 text-xs font-medium text-blue-700">Mengunggah…</div>
                        @error('invoiceUpload') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <div class="flex flex-wrap items-center justify-end gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                <a href="{{ $transaction ? route('app.fuel.transactions.show', $transaction) : route('app.fuel.transactions.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Batal</a>
                <button type="submit" wire:loading.attr="disabled" wire:target="save" @disabled($selectedBalance === null || $availableBalance <= 0) title="{{ $selectedBalance === null || $availableBalance <= 0 ? 'Tambahkan deposit terlebih dahulu' : 'Simpan transaksi' }}" class="rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">Simpan Transaksi</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            </div>
        </div>

        <aside class="space-y-4">
            <section class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Ringkasan BBM</p>
                <dl class="mt-4 space-y-4">
                    <div>
                        <dt class="text-xs text-slate-500">Saldo tersedia</dt>
                        <dd class="mt-0.5 text-lg font-semibold tabular-nums {{ $availableBalance <= 0 ? 'text-rose-600' : 'text-slate-900' }}">Rp {{ number_format($availableBalance, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Jumlah pemakaian</dt>
                        <dd class="mt-0.5 text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) ($form['amount'] ?: 0), 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Harga produk</dt>
                        <dd class="mt-0.5 text-sm font-medium tabular-nums text-slate-800">{{ $selectedFuel ? 'Rp '.number_format((float) $selectedFuel->price, 0, ',', '.').' / '.($selectedFuel->unit ?: 'L') : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Volume</dt>
                        <dd class="mt-0.5 text-sm font-medium tabular-nums text-emerald-700">{{ $form['volume'] !== '' ? number_format((float) $form['volume'], 2, ',', '.').' L' : '-' }}</dd>
                    </div>
                    <div class="border-t border-slate-100 pt-4">
                        <dt class="text-xs text-slate-500">Sisa setelah transaksi</dt>
                        @php $remainingAfter = $availableBalance - (float) ($form['amount'] ?: 0); @endphp
                        <dd class="mt-0.5 text-sm font-semibold tabular-nums {{ $remainingAfter < 0 ? 'text-rose-600' : 'text-blue-800' }}">
                            Rp {{ number_format($remainingAfter, 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>
                <p class="mt-4 border-t border-slate-100 pt-4 text-[11px] leading-relaxed text-slate-500">Pastikan jenis BBM dan kendaraan sesuai. Saldo tidak dapat menjadi negatif.</p>
            </section>
        </aside>
    </form>
</div>
