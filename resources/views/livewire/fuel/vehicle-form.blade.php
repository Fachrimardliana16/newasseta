<div class="mx-auto max-w-5xl space-y-6">
    @php
        $vehicleTypeOptions = $vehicleTypes->pluck('name', 'id')->all();
        $fuelTypeOptions = $fuelTypes->pluck('name', 'id')->all();
    @endphp

    <div>
        <a href="{{ $vehicle ? route('app.fuel.vehicles.show', $vehicle) : route('app.fuel.vehicles.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            {{ $vehicle ? 'Kembali ke Riwayat Kendaraan' : 'Kembali ke Kendaraan BBM' }}
        </a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ $vehicle ? 'Ubah Kendaraan' : 'Tambah Kendaraan' }}</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">Dipakai sebagai snapshot saat transaksi BBM dibuat.</p>
    </div>

    <form wire:submit="save" class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <section class="space-y-5">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Identitas Kendaraan</h2>
                        <p class="text-xs text-slate-500">Nomor polisi dan pemilik kendaraan.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="license_plate" class="block text-sm font-medium text-slate-700">Nomor Kendaraan <span class="text-rose-600">*</span></label>
                        <input id="license_plate" type="text" wire:model.blur="form.license_plate" oninput="assetaFormatPlate(this)" placeholder="B 1234 ABC" autocomplete="off" spellcheck="false" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm font-semibold uppercase tracking-wide shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <p class="mt-1.5 text-xs text-slate-500">Format <strong class="font-semibold text-slate-600">XX YYYY ZZZ</strong> — kode wilayah 1–2 huruf, nomor 1–4 angka, akhiran 1–3 huruf. Otomatis kapital dan spasi.</p>
                        @error('form.license_plate') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="owner" class="block text-sm font-medium text-slate-700">Pemilik <span class="text-rose-600">*</span></label>
                        <input id="owner" type="text" wire:model="form.owner" oninput="assetaFormatUppercase(this)" placeholder="Nama pemilik atau unit" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.owner') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="vehicle_type_id" class="block text-sm font-medium text-slate-700">Jenis Kendaraan <span class="text-rose-600">*</span></label>
                        <x-searchable-select
                            id="vehicle_type_id"
                            model="form.vehicle_type_id"
                            :value="$form['vehicle_type_id'] ?? ''"
                            :options="$vehicleTypeOptions"
                            placeholder="Pilih jenis kendaraan"
                            :invalid="$errors->has('form.vehicle_type_id')"
                            class="mt-1.5"
                        />
                        @error('form.vehicle_type_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="fuel_type_id" class="block text-sm font-medium text-slate-700">Jenis BBM Utama</label>
                        <x-searchable-select
                            id="fuel_type_id"
                            model="form.fuel_type_id"
                            :value="$form['fuel_type_id'] ?? ''"
                            :options="$fuelTypeOptions"
                            placeholder="Semua jenis BBM"
                            :invalid="$errors->has('form.fuel_type_id')"
                            class="mt-1.5"
                        />
                        <p class="mt-1.5 text-xs text-slate-500">Kosongkan bila kendaraan boleh memakai semua jenis BBM.</p>
                        @error('form.fuel_type_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Detail Kendaraan</h2>
                        <p class="text-xs text-slate-500">Merek, model, dan keterangan tambahan.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="brand" class="block text-sm font-medium text-slate-700">Merek</label>
                        <input id="brand" type="text" list="brand-options" wire:model="form.brand" placeholder="Toyota, Honda, Suzuki…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <datalist id="brand-options">
                            <option value="Toyota"></option><option value="Honda"></option><option value="Suzuki"></option><option value="Mitsubishi"></option><option value="Daihatsu"></option><option value="Nissan"></option><option value="Yamaha"></option><option value="Kawasaki"></option>
                        </datalist>
                        @error('form.brand') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="vehicle_model" class="block text-sm font-medium text-slate-700">Model / Tipe</label>
                        <input id="vehicle_model" type="text" list="model-options" wire:model="form.vehicle_model" placeholder="Pickup, Matic, SUV, MPV…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <datalist id="model-options">
                            <option value="Pickup"></option><option value="Bebek"></option><option value="Matic"></option><option value="SUV"></option><option value="MPV"></option><option value="Sport"></option><option value="Truk"></option>
                        </datalist>
                        @error('form.vehicle_model') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="detail" class="block text-sm font-medium text-slate-700">Detail Kendaraan</label>
                        <input id="detail" type="text" wire:model="form.detail" placeholder="Contoh: Isuzu Panther Touring, Toyota Kijang Innova V 2.4" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.detail') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Kepemilikan &amp; Status</h2>
                        <p class="text-xs text-slate-500">Tentukan jenis kepemilikan dan ketersediaan kendaraan.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="ownership_type" class="block text-sm font-medium text-slate-700">Jenis Kepemilikan <span class="text-rose-600">*</span></label>
                        <select id="ownership_type" wire:model="form.ownership_type" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="Inventaris">Inventaris</option>
                            <option value="Pribadi">Pribadi</option>
                        </select>
                        @error('form.ownership_type') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 px-4 py-3">
                        <div>
                            <p class="text-sm font-medium text-slate-700">Kendaraan Aktif</p>
                            <p class="text-xs text-slate-500">Kendaraan nonaktif tidak muncul di form transaksi.</p>
                        </div>
                        <button type="button" wire:click="toggleActive" role="switch" aria-checked="{{ $form['is_active'] ? 'true' : 'false' }}" class="tap-target relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition {{ $form['is_active'] ? 'bg-blue-700' : 'bg-slate-300' }}">
                            <span class="sr-only">Ubah status aktif</span>
                            <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition {{ $form['is_active'] ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                <a href="{{ $vehicle ? route('app.fuel.vehicles.show', $vehicle) : route('app.fuel.vehicles.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Batal</a>
                <button type="submit" wire:loading.attr="disabled" wire:target="save" class="rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="save">Simpan Kendaraan</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            </div>
        </section>

        <aside class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Pratinjau</p>
                <div class="mt-4 rounded-xl bg-blue-900 p-4 text-white">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-200">Nomor Kendaraan</p>
                    <p class="mt-1 text-2xl font-bold tracking-wider">{{ $form['license_plate'] ?: 'B 1234 ABC' }}</p>
                    <p class="mt-2 truncate text-xs text-blue-200">{{ $form['owner'] ?: 'Nama pemilik' }}</p>
                </div>
                <dl class="mt-4 space-y-3 text-xs">
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">Jenis</dt><dd class="text-right font-medium text-slate-800">{{ collect($vehicleTypes)->firstWhere('id', (int) $form['vehicle_type_id'])?->name ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">BBM utama</dt><dd class="text-right font-medium text-slate-800">{{ collect($fuelTypes)->firstWhere('id', (int) $form['fuel_type_id'])?->name ?? 'Semua jenis' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-slate-500">Kepemilikan</dt><dd class="text-right font-medium text-slate-800">{{ $form['ownership_type'] }}</dd></div>
                </dl>
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs leading-relaxed text-slate-500">Perubahan data kendaraan tidak mengubah snapshot pada transaksi lama. Riwayat tetap menyimpan plat dan pemilik saat transaksi dibuat.</p>
            </section>
        </aside>
    </form>
</div>
