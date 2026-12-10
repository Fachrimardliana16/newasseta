<div class="mx-auto max-w-5xl space-y-6">
    <div>
        <a href="{{ route('app.purchases.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Pembelian Barang
        </a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Proses Pembelian</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">Catat pembelian dan buat aset dari permintaan {{ $assetRequest->document_number }}.</p>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ $assetRequest->document_number }}</p>
                <h2 class="mt-1 text-lg font-semibold text-slate-900">{{ $assetRequest->department?->name ?? 'Permintaan Barang' }}</h2>
                <p class="mt-0.5 text-sm text-slate-500">{{ $assetRequest->date?->format('d M Y') }} · {{ $assetRequest->total_items }} jenis · {{ $assetRequest->total_quantity }} unit</p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-medium {{ match ($assetRequest->purchase_status) {
                'purchased' => 'bg-emerald-50 text-emerald-700',
                'cancelled' => 'bg-rose-50 text-rose-700',
                default => 'bg-amber-50 text-amber-700',
            } }}">{{ $assetRequest->purchase_status_label }}</span>
        </div>
    </section>

    <form wire:submit="save" class="space-y-5">
        @error('purchase')
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $message }}</div>
        @enderror

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="mt-0.5 h-8 w-1 shrink-0 rounded-full bg-blue-900"></span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Data Pembelian</h2>
                    <p class="text-xs text-slate-500">Data ini diterapkan ke semua aset yang dibuat.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label for="purchase_date" class="block text-sm font-medium text-slate-700">Tanggal Pembelian <span class="text-rose-600">*</span></label>
                    <input id="purchase_date" type="date" max="{{ now()->toDateString() }}" wire:model="form.purchase_date" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.purchase_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="funding_source" class="block text-sm font-medium text-slate-700">Sumber Dana <span class="text-rose-600">*</span></label>
                    <input id="funding_source" type="text" wire:model="form.funding_source" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.funding_source') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="condition_id" class="block text-sm font-medium text-slate-700">Kondisi Aset <span class="text-rose-600">*</span></label>
                    <x-searchable-select
                        id="condition_id"
                        model="form.condition_id"
                        :value="$form['condition_id'] ?? ''"
                        :options="$conditions->pluck('name', 'id')->all()"
                        placeholder="Pilih kondisi…"
                        :invalid="$errors->has('form.condition_id')"
                        class="mt-1.5"
                    />
                    @error('form.condition_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="status_id" class="block text-sm font-medium text-slate-700">Status Aset <span class="text-rose-600">*</span></label>
                    <x-searchable-select
                        id="status_id"
                        model="form.status_id"
                        :value="$form['status_id'] ?? ''"
                        :options="$statuses->pluck('name', 'id')->all()"
                        placeholder="Pilih status…"
                        :invalid="$errors->has('form.status_id')"
                        class="mt-1.5"
                    />
                    @error('form.status_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="book_value_expiry" class="block text-sm font-medium text-slate-700">Habis Nilai Buku <span class="text-rose-600">*</span></label>
                    <input id="book_value_expiry" type="date" wire:model="form.book_value_expiry" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.book_value_expiry') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="purchase_location" class="block text-sm font-medium text-slate-700">Lokasi Pembelian</label>
                    <input id="purchase_location" type="text" wire:model="form.purchase_location" placeholder="Contoh: Toko ABC, Jakarta" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.purchase_location') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="vendor" class="block text-sm font-medium text-slate-700">Vendor / Supplier</label>
                    <input id="vendor" type="text" wire:model="form.vendor" placeholder="Contoh: PT ABC Supplier" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.vendor') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="purchase_notes" class="block text-sm font-medium text-slate-700">Catatan Pembelian</label>
                    <input id="purchase_notes" type="text" wire:model="form.purchase_notes" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.purchase_notes') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        @foreach ($items as $itemId => $itemState)
            @php
                $requestItem = $this->assetRequest->items->firstWhere('id', $itemId);
                $itemTaxTypes = $taxTypes[$requestItem?->category_id] ?? collect();
            @endphp
            <section wire:key="purchase-item-{{ $itemId }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 h-8 w-1 shrink-0 rounded-full bg-blue-900"></span>
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">{{ $requestItem?->asset_name }}</h2>
                            <p class="text-xs text-slate-500">{{ $requestItem?->category?->display_name ?? '-' }} · {{ $requestItem?->location?->name ?? '-' }} · {{ count($itemState['units']) }} unit</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">{{ count($itemState['units']) }} aset akan dibuat</span>
                </div>

                <div class="mt-4 space-y-4">
                    @foreach ($itemState['units'] as $unitIndex => $unit)
                        <div wire:key="purchase-unit-{{ $itemId }}-{{ $unitIndex }}" class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Unit {{ $unitIndex + 1 }}</p>
                            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                                <div>
                                    <label for="unit-{{ $itemId }}-{{ $unitIndex }}-brand" class="block text-xs font-medium text-slate-600">Merk / Tipe</label>
                                    <input id="unit-{{ $itemId }}-{{ $unitIndex }}-brand" type="text" wire:model="items.{{ $itemId }}.units.{{ $unitIndex }}.brand" placeholder="Contoh: Dell Latitude 5420" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    @error('items.'.$itemId.'.units.'.$unitIndex.'.brand') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="unit-{{ $itemId }}-{{ $unitIndex }}-price" class="block text-xs font-medium text-slate-600">Harga Satuan</label>
                                    <input id="unit-{{ $itemId }}-{{ $unitIndex }}-price" type="number" inputmode="decimal" step="any" min="0" wire:model="items.{{ $itemId }}.units.{{ $unitIndex }}.price" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    @error('items.'.$itemId.'.units.'.$unitIndex.'.price') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="unit-{{ $itemId }}-{{ $unitIndex }}-book" class="block text-xs font-medium text-slate-600">Nilai Buku</label>
                                    <input id="unit-{{ $itemId }}-{{ $unitIndex }}-book" type="number" inputmode="decimal" step="any" min="0" wire:model="items.{{ $itemId }}.units.{{ $unitIndex }}.book_value" placeholder="Default: harga" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    @error('items.'.$itemId.'.units.'.$unitIndex.'.book_value') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="unit-{{ $itemId }}-{{ $unitIndex }}-photo" class="block text-xs font-medium text-slate-600">Foto Aset</label>
                                    <input id="unit-{{ $itemId }}-{{ $unitIndex }}-photo" type="file" wire:model="items.{{ $itemId }}.units.{{ $unitIndex }}.photo" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                                    <div wire:loading wire:target="items.{{ $itemId }}.units.{{ $unitIndex }}.photo" class="mt-1 text-xs font-medium text-blue-700">Mengunggah…</div>
                                    @error('items.'.$itemId.'.units.'.$unitIndex.'.photo') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($itemTaxTypes->isNotEmpty())
                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                            <input type="checkbox" @checked($itemState['has_taxes']) wire:change="toggleTaxes('{{ $itemId }}', $event.target.checked)" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                            Catat pajak aset (opsional)
                        </label>

                        @if ($itemState['has_taxes'])
                            <div class="mt-3 space-y-3">
                                @foreach ($itemState['taxes'] as $taxIndex => $tax)
                                    <div wire:key="purchase-tax-{{ $itemId }}-{{ $taxIndex }}" class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/60 p-4 sm:grid-cols-3">
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600">Jenis Pajak</label>
                                            <x-searchable-select
                                                :model="'items.'.$itemId.'.taxes.'.$taxIndex.'.tax_type_id'"
                                                :value="$tax['tax_type_id'] ?? ''"
                                                :options="$itemTaxTypes->pluck('name', 'id')->all()"
                                                placeholder="Pilih jenis pajak…"
                                                :invalid="$errors->has('items.'.$itemId.'.taxes.'.$taxIndex.'.tax_type_id')"
                                                compact
                                                class="mt-1"
                                            />
                                            @error('items.'.$itemId.'.taxes.'.$taxIndex.'.tax_type_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600">Nilai Pajak</label>
                                            <input type="number" inputmode="decimal" step="any" min="0" wire:model="items.{{ $itemId }}.taxes.{{ $taxIndex }}.tax_amount" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                            @error('items.'.$itemId.'.taxes.'.$taxIndex.'.tax_amount') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600">Jatuh Tempo</label>
                                            <input type="date" wire:model="items.{{ $itemId }}.taxes.{{ $taxIndex }}.due_date" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                            @error('items.'.$itemId.'.taxes.'.$taxIndex.'.due_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="block text-xs font-medium text-slate-600">Catatan</label>
                                            <input type="text" wire:model="items.{{ $itemId }}.taxes.{{ $taxIndex }}.notes" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                        </div>
                                        <div class="flex items-end justify-end">
                                            <button type="button" wire:click="removeTax('{{ $itemId }}', {{ $taxIndex }})" class="text-xs font-medium text-rose-600 hover:underline">Hapus pajak</button>
                                        </div>
                                    </div>
                                @endforeach

                                @error('items.'.$itemId.'.taxes') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

                                <button type="button" wire:click="addTax('{{ $itemId }}')" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-800 hover:bg-blue-100">
                                    + Tambah Pajak
                                </button>
                            </div>
                        @endif
                    </div>
                @endif
            </section>
        @endforeach

        @php
            $totalUnits = collect($items)->sum(fn ($item) => count($item['units']));
            $totalPrice = collect($items)->sum(fn ($item) => collect($item['units'])->sum(fn ($unit) => (float) ($unit['price'] ?: 0)));
        @endphp

        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
            <div class="text-sm text-slate-500">
                <span class="font-semibold text-slate-900">{{ $totalUnits }} aset</span> akan dibuat
                @if ($totalPrice > 0)
                    · Total <span class="font-semibold text-slate-900">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                @endif
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('app.purchases.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Batal</a>
                <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-blue-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="save">Simpan Pembelian</span>
                    <span wire:loading wire:target="save">Memproses…</span>
                </button>
            </div>
        </div>
    </form>
</div>
