<div class="mx-auto max-w-5xl space-y-6">
    @php
        $departmentOptions = $departments->pluck('name', 'id')->all();
        $subDepartmentOptions = $subDepartments->pluck('name', 'id')->all();
        $cabangOptions = $cabangUnits->pluck('nama', 'id')->all();
        $categoryOptions = $categories->pluck('display_name', 'id')->all();
        $locationOptions = $locations->pluck('name', 'id')->all();
    @endphp

    <div>
        <a href="{{ route('app.requests.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Permintaan Barang
        </a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ $title }}</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">{{ $recordId ? 'Perbarui data permintaan dan daftar barang.' : 'Lengkapi data permohonan dan daftar barang yang diminta.' }}</p>
    </div>

    <form wire:submit="save" class="space-y-5">
        @error('request')
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $message }}</div>
        @enderror

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="mt-0.5 h-8 w-1 shrink-0 rounded-full bg-blue-900"></span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Informasi Permintaan</h2>
                    <p class="text-xs text-slate-500">Nomor dokumen dan tanggal pengajuan.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="document_number" class="block text-sm font-medium text-slate-700">Nomor DBP <span class="text-rose-600">*</span></label>
                    <input id="document_number" type="text" wire:model="form.document_number" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.document_number') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="date" class="block text-sm font-medium text-slate-700">Tanggal Permintaan <span class="text-rose-600">*</span></label>
                    <input id="date" type="date" wire:model="form.date" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="request_origin_type" class="block text-sm font-medium text-slate-700">Asal Permintaan <span class="text-rose-600">*</span></label>
                    <select id="request_origin_type" wire:model.live="form.request_origin_type" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="pusat">Kantor Pusat</option>
                        <option value="cabang">Cabang &amp; Unit</option>
                    </select>
                    @error('form.request_origin_type') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="mt-0.5 h-8 w-1 shrink-0 rounded-full bg-blue-900"></span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Asal Pemohon</h2>
                    <p class="text-xs text-slate-500">Bagian, cabang, dan pegawai yang mengajukan.</p>
                </div>
            </div>

            @if ($form['request_origin_type'] === 'pusat')
                <div class="mt-5 grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="department_id" class="block text-sm font-medium text-slate-700">Bagian / Departemen <span class="text-rose-600">*</span></label>
                        <x-searchable-select
                            id="department_id"
                            model="form.department_id"
                            :value="$form['department_id'] ?? ''"
                            :options="$departmentOptions"
                            placeholder="Pilih bagian…"
                            :invalid="$errors->has('form.department_id')"
                            live
                            class="mt-1.5"
                        />
                        @error('form.department_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="sub_department_id" class="block text-sm font-medium text-slate-700">Sub Bagian</label>
                        <x-searchable-select
                            id="sub_department_id"
                            model="form.sub_department_id"
                            :value="$form['sub_department_id'] ?? ''"
                            :options="$subDepartmentOptions"
                            placeholder="Pilih sub bagian…"
                            :disabled="! $form['department_id']"
                            :invalid="$errors->has('form.sub_department_id')"
                            live
                            class="mt-1.5"
                        />
                        @error('form.sub_department_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="requested_by_pusat" class="block text-sm font-medium text-slate-700">Pemohon <span class="text-rose-600">*</span></label>
                        <x-searchable-select
                            id="requested_by_pusat"
                            model="form.requested_by_pusat"
                            :value="$form['requested_by_pusat'] ?? ''"
                            :options="$employeesPusat"
                            placeholder="Pilih pemohon…"
                            :disabled="! $form['department_id']"
                            :invalid="$errors->has('form.requested_by_pusat')"
                            class="mt-1.5"
                        />
                        @error('form.requested_by_pusat') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            @else
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="cabang_unit_id" class="block text-sm font-medium text-slate-700">Cabang &amp; Unit <span class="text-rose-600">*</span></label>
                        <x-searchable-select
                            id="cabang_unit_id"
                            model="form.cabang_unit_id"
                            :value="$form['cabang_unit_id'] ?? ''"
                            :options="$cabangOptions"
                            placeholder="Pilih cabang / unit…"
                            :invalid="$errors->has('form.cabang_unit_id')"
                            live
                            class="mt-1.5"
                        />
                        @error('form.cabang_unit_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="requested_by_cabang" class="block text-sm font-medium text-slate-700">Pemohon <span class="text-rose-600">*</span></label>
                        <x-searchable-select
                            id="requested_by_cabang"
                            model="form.requested_by_cabang"
                            :value="$form['requested_by_cabang'] ?? ''"
                            :options="$employeesCabang"
                            placeholder="Pilih pemohon…"
                            :disabled="! $form['cabang_unit_id']"
                            :invalid="$errors->has('form.requested_by_cabang')"
                            class="mt-1.5"
                        />
                        @error('form.requested_by_cabang') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif

            <div class="mt-4">
                <label for="desc" class="block text-sm font-medium text-slate-700">Keterangan Umum</label>
                <textarea id="desc" rows="2" wire:model="form.desc" placeholder="Contoh: Masuk RKA 2026 / Pengalihan RKA 2026" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                @error('form.desc') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 h-8 w-1 shrink-0 rounded-full bg-blue-900"></span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Daftar Barang</h2>
                        <p class="text-xs text-slate-500">Tambahkan satu atau lebih barang yang diminta.</p>
                    </div>
                </div>
                <button type="button" wire:click="addItem" class="rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-800 transition hover:bg-blue-100">
                    + Tambah Barang
                </button>
            </div>

            @error('items') <p class="mt-3 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700">{{ $message }}</p> @enderror

            <div class="mt-4 space-y-4">
                @foreach ($items as $index => $item)
                    <div wire:key="request-item-{{ $index }}" class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Barang {{ $index + 1 }}</p>
                            @if (count($items) > 1)
                                <button type="button" wire:click="removeItem({{ $index }})" class="text-xs font-medium text-rose-600 hover:underline">Hapus</button>
                            @endif
                        </div>

                        <div class="mt-3 grid gap-3 sm:grid-cols-3">
                            <div>
                                <label for="item-{{ $index }}-name" class="block text-xs font-medium text-slate-600">Nama Barang</label>
                                <input id="item-{{ $index }}-name" type="text" wire:model="items.{{ $index }}.asset_name" oninput="assetaFormatUppercase(this)" placeholder="Contoh: Laptop Dell Latitude" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @error('items.'.$index.'.asset_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="item-{{ $index }}-category" class="block text-xs font-medium text-slate-600">Kategori</label>
                                <x-searchable-select
                                    :id="'item-'.$index.'-category'"
                                    :model="'items.'.$index.'.category_id'"
                                    :value="$item['category_id'] ?? ''"
                                    :options="$categoryOptions"
                                    placeholder="Pilih kategori…"
                                    :invalid="$errors->has('items.'.$index.'.category_id')"
                                    compact
                                    class="mt-1"
                                />
                                @error('items.'.$index.'.category_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="item-{{ $index }}-quantity" class="block text-xs font-medium text-slate-600">Jumlah</label>
                                <input id="item-{{ $index }}-quantity" type="number" inputmode="numeric" min="1" max="100" wire:model="items.{{ $index }}.quantity" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @error('items.'.$index.'.quantity') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-3">
                                <label for="item-{{ $index }}-purpose" class="block text-xs font-medium text-slate-600">Keperluan</label>
                                <input id="item-{{ $index }}-purpose" type="text" wire:model="items.{{ $index }}.purpose" placeholder="Contoh: Untuk staff baru" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @error('items.'.$index.'.purpose') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="item-{{ $index }}-location" class="block text-xs font-medium text-slate-600">Lokasi</label>
                                <x-searchable-select
                                    :id="'item-'.$index.'-location'"
                                    :model="'items.'.$index.'.location_id'"
                                    :value="$item['location_id'] ?? ''"
                                    :options="$locationOptions"
                                    placeholder="Pilih lokasi…"
                                    :invalid="$errors->has('items.'.$index.'.location_id')"
                                    compact
                                    live
                                    class="mt-1"
                                />
                                @error('items.'.$index.'.location_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="item-{{ $index }}-sublocation" class="block text-xs font-medium text-slate-600">Sub Lokasi</label>
                                <x-searchable-select
                                    :id="'item-'.$index.'-sublocation'"
                                    :model="'items.'.$index.'.sub_location_id'"
                                    :value="$item['sub_location_id'] ?? ''"
                                    :options="$subLocations->where('location_id', $item['location_id'] ?? null)->pluck('name', 'id')->all()"
                                    placeholder="Pilih sub lokasi…"
                                    :disabled="empty($item['location_id'])"
                                    :invalid="$errors->has('items.'.$index.'.sub_location_id')"
                                    compact
                                    class="mt-1"
                                />
                                @error('items.'.$index.'.sub_location_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="item-{{ $index }}-notes" class="block text-xs font-medium text-slate-600">Catatan</label>
                                <input id="item-{{ $index }}-notes" type="text" wire:model="items.{{ $index }}.notes" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @error('items.'.$index.'.notes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 flex flex-wrap gap-4 border-t border-slate-100 pt-4 text-sm">
                <p class="text-slate-500">Total jenis: <span class="font-semibold text-slate-900">{{ count($items) }}</span></p>
                <p class="text-slate-500">Total unit: <span class="font-semibold text-slate-900">{{ array_sum(array_map(fn ($item) => (int) ($item['quantity'] ?? 0), $items)) }}</span></p>
                <p class="text-slate-500">Maksimal 20 jenis dan 250 unit.</p>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 h-8 w-1 shrink-0 rounded-full bg-blue-900"></span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Persetujuan &amp; Lampiran</h2>
                        <p class="text-xs text-slate-500">Persetujuan dikelola terpisah dari form edit agar tidak berubah saat data diperbarui.</p>
                    </div>
                </div>
                @if ($requestModel && auth()->user()?->can('approve_asset::requests'))
                    <a href="{{ route('app.requests.approve', $requestModel) }}" wire:navigate class="rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2 text-xs font-semibold text-amber-800 transition hover:bg-amber-100">Kelola Persetujuan</a>
                @endif
            </div>

            <div class="mt-4 rounded-xl border px-4 py-3 text-sm {{ $requestModel?->status_request ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-700' }}">
                @if (! $requestModel)
                    Persetujuan dapat dilengkapi setelah permintaan disimpan.
                @elseif ($requestModel->status_request)
                    Seluruh persetujuan sudah lengkap. Permintaan siap diproses di Pembelian Barang.
                @else
                    Persetujuan belum lengkap. Lengkapi melalui tombol Kelola Persetujuan.
                @endif
            </div>

            <div class="mt-5">
                <label for="docs" class="block text-sm font-medium text-slate-700">Bukti Lampiran</label>
                <input id="docs" type="file" wire:model="docs" accept=".pdf,image/jpeg,image/png,image/webp" class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                @if ($existingDocs)
                    <a href="{{ route('app.requests.document', $requestModel) }}" target="_blank" class="mt-1.5 inline-block text-xs font-medium text-blue-700 hover:underline" rel="noopener noreferrer">Lihat lampiran saat ini</a>
                @endif
                <p class="mt-1.5 text-xs text-slate-500">PDF atau gambar, maksimal 5 MB. Lampiran disimpan privat.</p>
                <div wire:loading wire:target="docs" class="mt-1 text-xs font-medium text-blue-700">Mengunggah…</div>
                @error('docs') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </section>

        <div class="flex flex-wrap items-center justify-end gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
            <a href="{{ route('app.requests.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-blue-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                <span wire:loading.remove wire:target="save">Simpan Permintaan</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </button>
        </div>
    </form>
</div>
