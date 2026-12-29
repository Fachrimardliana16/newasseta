<div class="mx-auto max-w-5xl space-y-6">
    @php
        $subLocationOptions = $subLocations
            ->filter(fn ($sub) => ($form['location_id'] ?? '') === '' || $sub->location_id === $form['location_id'])
            ->pluck('name', 'id')
            ->all();
        $employeeOptions = $employees
            ->mapWithKeys(fn ($employee) => [$employee->id => $employee->name.($employee->position ? ' — '.$employee->position->name : '')])
            ->all();

        $errorTabFor = function (string $key): string {
            if (str_starts_with($key, 'taxes.') || in_array($key, ['form.purchase_date', 'form.price', 'form.funding_source', 'form.brand', 'form.book_value', 'form.book_value_expiry'], true)) {
                return 'nilai';
            }

            if (in_array($key, ['form.latitude', 'form.longitude', 'form.map_address', 'boundaryPoints'], true)) {
                return 'lokasi';
            }

            if ($key === 'form.desc' || $key === 'photo' || str_starts_with($key, 'documentUploads')) {
                return 'dokumen';
            }

            return 'utama';
        };

        $errorTabCounts = ['utama' => 0, 'lokasi' => 0, 'nilai' => 0, 'dokumen' => 0];

        foreach ($errors->getBag('default')->keys() as $errorKey) {
            $errorTabCounts[$errorTabFor($errorKey)]++;
        }
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('app.assets.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Data Aset
            </a>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ $title }}</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">{{ $this->asset ? 'Perbarui identitas dan data aset.' : 'Lengkapi data aset baru.' }}</p>
        </div>
    </div>

    <form
        wire:submit="save"
        @if ($this->asset) data-edit-password @endif
        class="space-y-5"
        x-data="{
            tab: 'utama',
            photoUploading: false,
            photoProgress: 0,
            async handlePhotoUpload(event) {
                const input = event.target;
                const file = input.files && input.files[0];
                input.value = '';
                if (!file) return;

                this.photoUploading = true;
                this.photoProgress = 0;

                try {
                    const prepared = typeof window.prepareImageUpload === 'function'
                        ? await window.prepareImageUpload(file)
                        : file;

                    $wire.upload(
                        'photo',
                        prepared,
                        () => { this.photoUploading = false; this.photoProgress = 100; },
                        () => { this.photoUploading = false; },
                        (progressEvent) => { this.photoProgress = Math.round(progressEvent.detail?.progress ?? 0); },
                    );
                } catch (error) {
                    console.warn(error);
                    this.photoUploading = false;
                }
            },
        }"
        x-on:asset-form-validation-failed.window="tab = $event.detail.tab"
        x-init="$watch('tab', () => setTimeout(() => window.dispatchEvent(new Event('resize')), 80))"
    >
        <div class="table-scroll rounded-2xl border border-slate-200 bg-white p-1.5 shadow-sm">
            <div class="flex min-w-max gap-1">
                @foreach ([
                    ['key' => 'utama', 'label' => 'Informasi Dasar'],
                    ['key' => 'lokasi', 'label' => 'Peta & Area'],
                    ['key' => 'nilai', 'label' => 'Nilai & Pajak'],
                    ['key' => 'dokumen', 'label' => 'Foto & Dokumen'],
                ] as $tab)
                    <button type="button" @click="tab = '{{ $tab['key'] }}'" :class="tab === '{{ $tab['key'] }}' ? 'bg-blue-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'" class="inline-flex items-center gap-1 rounded-xl px-3.5 py-2 text-xs font-semibold transition">
                        {{ $tab['label'] }}
                        @if (($errorTabCounts[$tab['key']] ?? 0) > 0)
                            <span class="inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-bold leading-none text-white">{{ $errorTabCounts[$tab['key']] }}</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <div x-show="tab === 'utama'" class="space-y-5" x-cloak>
        <div class="grid items-start gap-5 lg:grid-cols-3">
        <div class="lg:col-span-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/></svg>
                </span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Informasi Dasar</h2>
                    <p class="text-xs text-slate-500">Identitas utama aset.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="assets_number" class="block text-sm font-medium text-slate-700">Nomor Aset <span class="text-rose-600">*</span></label>
                    <input id="assets_number" type="text" wire:model="form.assets_number" oninput="assetaFormatUppercase(this)" placeholder="Contoh: AST-2025-001" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.assets_number') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Nama Aset <span class="text-rose-600">*</span></label>
                    <input id="name" type="text" wire:model="form.name" oninput="assetaFormatUppercase(this)" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="category_id" class="block text-sm font-medium text-slate-700">Kategori Aset <span class="text-rose-600">*</span></label>
                    <x-searchable-select
                        id="category_id"
                        model="form.category_id"
                        :value="$form['category_id'] ?? ''"
                        :options="$categories->pluck('display_name', 'id')->all()"
                        placeholder="Pilih kategori…"
                        :invalid="$errors->has('form.category_id')"
                        live
                        class="mt-1.5"
                    />
                    @error('form.category_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="account_number" class="block text-sm font-medium text-slate-700">Nomor Akun</label>
                    <input id="account_number" type="text" maxlength="255" wire:model="form.account_number" placeholder="Contoh: 1.1.01.04" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.account_number') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="accounting_transaction_date" class="block text-sm font-medium text-slate-700">Tanggal Transaksi</label>
                    <input id="accounting_transaction_date" type="date" wire:model="form.accounting_transaction_date" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.accounting_transaction_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="accounting_proof" class="block text-sm font-medium text-slate-700">Bukti</label>
                    <input id="accounting_proof" type="text" maxlength="255" wire:model="form.accounting_proof" placeholder="Contoh: Kuitansi No. 123" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.accounting_proof') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                @foreach ($categoryFields as $field)
                    <div class="sm:col-span-2" wire:key="category-field-{{ $field['key'] }}">
                        <label for="asset-field-{{ $field['key'] }}" class="block text-sm font-medium text-slate-700">
                            {{ $field['label'] }} @if ($field['is_required'])<span class="text-rose-600">*</span>@endif
                            @if ($field['unit'])<span class="font-normal text-slate-500">({{ $field['unit'] }})</span>@endif
                        </label>
                        @if ($field['type'] === 'select')
                            <select id="asset-field-{{ $field['key'] }}" wire:model="form.metadata.{{ $field['key'] }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                <option value="">Pilih…</option>
                                @foreach ($field['options'] as $option)
                                    <option value="{{ $option }}">{{ $option }}</option>
                                @endforeach
                            </select>
                        @elseif ($field['type'] === 'date')
                            <input id="asset-field-{{ $field['key'] }}" type="date" wire:model="form.metadata.{{ $field['key'] }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @elseif ($field['type'] === 'number')
                            <input id="asset-field-{{ $field['key'] }}" type="text" inputmode="decimal" wire:model="form.metadata.{{ $field['key'] }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @else
                            <input id="asset-field-{{ $field['key'] }}" type="text" wire:model="form.metadata.{{ $field['key'] }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @endif
                        @if ($field['help_text'])
                            <p class="mt-1.5 text-xs text-slate-500">{{ $field['help_text'] }}</p>
                        @endif
                        @error('form.metadata.'.$field['key']) <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>
        </section>
        </div>

        <div>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/></svg>
                </span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Status &amp; Kondisi</h2>
                    <p class="text-xs text-slate-500">Status operasional dan kondisi fisik saat ini.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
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
                    <label for="condition_id" class="block text-sm font-medium text-slate-700">Kondisi Fisik <span class="text-rose-600">*</span></label>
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
            </div>
        </section>
        </div>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-violet-50 text-violet-700">
                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        </span>
                        <div>
                            <h2 class="flex flex-wrap items-center gap-2 text-sm font-semibold text-slate-900">
                                {{ $this->asset ? 'Penempatan & Kepemilikan' : 'Penempatan Awal' }}
                                <span class="rounded-full bg-violet-50 px-2 py-0.5 text-xs font-semibold uppercase tracking-wide text-violet-700">{{ $this->asset ? 'Saat Ini' : 'Advance' }}</span>
                            </h2>
                            <p class="text-xs text-slate-500">
                                @if ($this->asset)
                                    Ubah lokasi atau penanggung jawab. Perubahan dicatat sebagai mutasi baru.
                                @else
                                    Opsional. Tempatkan aset langsung tanpa membuat mutasi manual.
                                @endif
                            </p>
                        </div>
                    </div>

                    @if (! $this->asset)
                    <label class="inline-flex shrink-0 cursor-pointer select-none items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                        <span class="text-xs font-semibold {{ $advancedPlacement ? 'text-blue-700' : 'text-slate-500' }}">{{ $advancedPlacement ? 'Aktif' : 'Nonaktif' }}</span>
                        <input type="checkbox" wire:model.live="advancedPlacement" class="peer sr-only">
                        <span class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full bg-slate-200 transition after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition after:content-[''] peer-checked:bg-blue-700 peer-checked:after:translate-x-5 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-blue-500"></span>
                    </label>
                    @endif
                </div>

                @if (! $this->asset && ! $advancedPlacement)
                    <div class="mt-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-3">
                        <p class="text-xs leading-relaxed text-slate-500">Aset akan disimpan sebagai <strong class="text-slate-700">stok gudang</strong>. Aktifkan toggle di atas jika aset sudah memiliki lokasi dan penanggung jawab.</p>
                    </div>
                @else
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="location_id" class="block text-sm font-medium text-slate-700">Lokasi @if (! $this->asset)<span class="text-rose-600">*</span>@endif</label>
                            <x-searchable-select
                                id="location_id"
                                model="form.location_id"
                                :value="$form['location_id'] ?? ''"
                                :options="$locations->pluck('name', 'id')->all()"
                                placeholder="Pilih lokasi…"
                                :invalid="$errors->has('form.location_id')"
                                live
                                class="mt-1.5"
                            />
                            @error('form.location_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="sub_location_id" class="block text-sm font-medium text-slate-700">Sub Lokasi <span class="text-xs font-normal text-slate-400">(opsional)</span></label>
                            <x-searchable-select
                                id="sub_location_id"
                                model="form.sub_location_id"
                                :value="$form['sub_location_id'] ?? ''"
                                :options="$subLocationOptions"
                                placeholder="Pilih sub lokasi (opsional)…"
                                :disabled="($form['location_id'] ?? '') === ''"
                                :invalid="$errors->has('form.sub_location_id')"
                                class="mt-1.5"
                            />
                            @error('form.sub_location_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="employees_id" class="block text-sm font-medium text-slate-700">Penanggung Jawab / Pemegang @if (! $this->asset)<span class="text-rose-600">*</span>@endif</label>
                            <x-searchable-select
                                id="employees_id"
                                model="form.employees_id"
                                :value="$form['employees_id'] ?? ''"
                                :options="$employeeOptions"
                                placeholder="Pilih penanggung jawab…"
                                :disabled="($form['location_id'] ?? '') === ''"
                                :invalid="$errors->has('form.employees_id')"
                                class="mt-1.5"
                            />
                            @error('form.employees_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <p class="sm:col-span-2 rounded-xl bg-violet-50 px-3 py-2.5 text-xs leading-relaxed text-violet-800">
                            @if ($this->asset)
                                Isi lokasi dan penanggung jawab untuk memindahkan aset. Perubahan disimpan sebagai <strong>mutasi baru</strong>; biarkan seperti semula jika tidak ada perubahan.
                            @else
                                Jika lokasi diisi, sistem otomatis mencatat <strong>mutasi awal dari gudang ke lokasi</strong> yang dipilih. Sub lokasi opsional dan bisa diisi belakangan lewat mutasi.
                            @endif
                        </p>
                    </div>
                @endif
            </section>
        </div>

        <div x-show="tab === 'lokasi'" class="space-y-5" x-cloak>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Lokasi Peta</h2>
                        <p class="text-xs text-slate-500">Aktifkan lalu pilih titik atau polygon.</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($mapPickerEnabled)
                        <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-0.5 text-xs font-semibold">
                            <button type="button" wire:click="$set('boundaryMode', 'point')" @class(['rounded-lg px-2.5 py-1.5 transition', 'bg-blue-900 text-white shadow-sm' => $boundaryMode === 'point', 'text-slate-600' => $boundaryMode !== 'point'])>Titik</button>
                            <button type="button" wire:click="$set('boundaryMode', 'polygon')" @class(['rounded-lg px-2.5 py-1.5 transition', 'bg-blue-900 text-white shadow-sm' => $boundaryMode === 'polygon', 'text-slate-600' => $boundaryMode !== 'polygon'])>Polygon</button>
                        </div>
                    @endif

                    <label class="inline-flex shrink-0 cursor-pointer select-none items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                        <span class="text-xs font-semibold {{ $mapPickerEnabled ? 'text-blue-700' : 'text-slate-500' }}">{{ $mapPickerEnabled ? 'Aktif' : 'Nonaktif' }}</span>
                        <input type="checkbox" wire:model.live="mapPickerEnabled" class="peer sr-only">
                        <span class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full bg-slate-200 transition after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition after:content-[''] peer-checked:bg-blue-700 peer-checked:after:translate-x-5 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-blue-500"></span>
                    </label>
                </div>
            </div>

            @if (! $mapPickerEnabled)
                <div class="mt-4 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-xs leading-relaxed text-slate-500">Aset ini tidak akan ditampilkan di halaman <strong class="text-slate-700">Peta Aset</strong>. Aktifkan toggle di atas untuk menyimpan titik atau polygon.</p>
                </div>
            @else
                <div class="mt-5">
                    @if ($boundaryMode === 'point')
                        <div x-data x-init="window.initAssetMapPicker($el, @js($form['latitude'] ?? null), @js($form['longitude'] ?? null), $wire)">
                            <div wire:ignore class="overflow-hidden rounded-2xl border border-slate-200">
                                <div data-map-picker class="h-64 w-full bg-slate-100 sm:h-72"></div>
                            </div>

                            <div class="mt-2 flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xs text-slate-500">Klik peta untuk menaruh pin; klik titik lain untuk memindahkan.</p>
                                <button type="button" @click="window.clearAssetMapPicker($el, $wire)" class="text-xs font-medium text-rose-600 hover:underline">Hapus pin</button>
                            </div>

                            <p class="mt-2 text-xs leading-relaxed text-slate-500">Satu titik lokasi disimpan sebagai pin. Anda dapat mengganti ke mode Polygon kapan saja.</p>

                            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                                <div>
                                    <label for="asset-latitude" class="block text-xs font-medium text-slate-600">Latitude</label>
                                    <input id="asset-latitude" type="text" wire:model="form.latitude" readonly placeholder="Belum dipilih" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-600 shadow-sm outline-none">
                                    @error('form.latitude') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="asset-longitude" class="block text-xs font-medium text-slate-600">Longitude</label>
                                    <input id="asset-longitude" type="text" wire:model="form.longitude" readonly placeholder="Belum dipilih" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-600 shadow-sm outline-none">
                                    @error('form.longitude') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="asset-map-address" class="block text-xs font-medium text-slate-600">Alamat / Patokan</label>
                                    <input id="asset-map-address" type="text" wire:model="form.map_address" placeholder="Contoh: Gedung A, lantai 2" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    @error('form.map_address') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    @else
                        <div wire:key="asset-boundary-editor-{{ $form['category_id'] ?? '' }}" x-data x-init="window.initAssetBoundaryEditor($el, @js($boundaryPoints), $wire)">
                            <div wire:ignore class="overflow-hidden rounded-2xl border border-slate-200">
                                <div data-boundary-editor class="h-64 w-full bg-slate-100 sm:h-72"></div>
                            </div>

                            <div class="mt-2 flex flex-wrap items-center justify-between gap-2">
                                <p data-boundary-status class="text-xs text-slate-500">Klik peta untuk menambahkan titik batas.</p>
                                <div class="flex items-center gap-3">
                                    <button type="button" data-boundary-undo class="text-xs font-medium text-slate-600 hover:underline">Batalkan titik</button>
                                    <button type="button" data-boundary-clear class="text-xs font-medium text-rose-600 hover:underline">Hapus semua</button>
                                </div>
                            </div>

                            <p class="mt-2 text-xs leading-relaxed text-slate-500">Minimal 3 titik yang berbeda, maksimal 500 titik. Polygon disimpan sebagai GeoJSON.</p>
                            @error('boundaryPoints') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    @endif
                </div>
            @endif
        </section>
        </div>

        <div x-show="tab === 'nilai'" class="space-y-5" x-cloak>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>
                </span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Data Pembelian &amp; Nilai Buku</h2>
                    <p class="text-xs text-slate-500">Sumber perolehan dan nilai akuntansi.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label for="purchase_date" class="block text-sm font-medium text-slate-700">Tanggal Pembelian <span class="text-rose-600">*</span></label>
                    <input id="purchase_date" type="date" wire:model="form.purchase_date" max="{{ now()->toDateString() }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.purchase_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-slate-700">Harga Beli <span class="text-rose-600">*</span></label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs font-medium text-slate-500">Rp</span>
                        <input id="price" type="number" inputmode="decimal" step="any" min="0" wire:model="form.price" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    @error('form.price') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="funding_source" class="block text-sm font-medium text-slate-700">Sumber Dana <span class="text-rose-600">*</span></label>
                    <input id="funding_source" type="text" wire:model="form.funding_source" placeholder="Contoh: RKA 2025" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.funding_source') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 lg:col-span-1">
                    <label for="brand" class="block text-sm font-medium text-slate-700">Merk <span class="text-rose-600">*</span></label>
                    <input id="brand" type="text" wire:model="form.brand" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.brand') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="book_value" class="block text-sm font-medium text-slate-700">Nilai Buku <span class="text-rose-600">*</span></label>
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs font-medium text-slate-500">Rp</span>
                        <input id="book_value" type="number" inputmode="decimal" step="any" min="0" wire:model="form.book_value" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    @error('form.book_value') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="book_value_expiry" class="block text-sm font-medium text-slate-700">Akhir Nilai Buku <span class="text-rose-600">*</span></label>
                    <input id="book_value_expiry" type="date" wire:model="form.book_value_expiry" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.book_value_expiry') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        @if ($taxes !== [])
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008V13.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Pajak Aset</h2>
                        <p class="text-xs text-slate-500">Kategori ini memiliki kewajiban pajak. Isi nominal dan jatuh tempo; hilangkan centang jika pajak tidak berlaku.</p>
                    </div>
                </div>

                <div class="mt-5 space-y-3">
                    @foreach ($taxes as $index => $tax)
                        <div wire:key="asset-tax-{{ $tax['tax_type_id'] }}" class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                            <label for="asset-tax-amount-{{ $index }}" class="flex cursor-pointer items-start gap-2.5">
                                <input type="checkbox" wire:model.live="taxes.{{ $index }}.enabled" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold text-slate-900">{{ $tax['name'] }}</span>
                                    <span class="mt-0.5 block text-xs text-slate-500">
                                        {{ $tax['code'] ? $tax['code'].' · ' : '' }}{{ $tax['period_label'] }}
                                    </span>
                                </span>
                            </label>

                            @if ($tax['enabled'])
                                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="asset-tax-amount-{{ $index }}" class="block text-xs font-medium text-slate-600">Nilai Pajak <span class="text-rose-600">*</span></label>
                                        <div class="relative mt-1">
                                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs font-medium text-slate-500">Rp</span>
                                            <input id="asset-tax-amount-{{ $index }}" type="number" inputmode="decimal" step="any" min="0.01" wire:model="taxes.{{ $index }}.tax_amount" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                        </div>
                                        @error('taxes.'.$index.'.tax_amount') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="asset-tax-due-{{ $index }}" class="block text-xs font-medium text-slate-600">Jatuh Tempo <span class="text-rose-600">*</span></label>
                                        <input id="asset-tax-due-{{ $index }}" type="date" wire:model="taxes.{{ $index }}.due_date" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                        @error('taxes.'.$index.'.due_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            @else
                                <p class="mt-2 text-xs text-slate-500">Tidak dicatat untuk aset ini.</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <p class="mt-4 rounded-xl bg-indigo-50 px-3 py-2.5 text-xs leading-relaxed text-indigo-800">
                    Pajak yang dicentang otomatis dibuat saat aset disimpan. Status awalnya <strong>Menunggu Pembayaran</strong> dan dapat dibayar atau diubah dari menu Pajak Aset.
                </p>
            </section>
        @endif
        </div>

        <div x-show="tab === 'dokumen'" class="space-y-5" x-cloak>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0021.75 19.5V4.5A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21z"/></svg>
                </span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Deskripsi &amp; Foto</h2>
                    <p class="text-xs text-slate-500">Spesifikasi dan dokumentasi visual aset.</p>
                </div>
            </div>

            <div class="mt-5 space-y-4">
                <div>
                    <label for="desc" class="block text-sm font-medium text-slate-700">Deskripsi / Spesifikasi</label>
                    <textarea id="desc" rows="4" wire:model="form.desc" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                    @error('form.desc') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                        @if ($photo)
                            <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau foto" class="h-full w-full object-cover">
                        @elseif ($this->asset?->photoUrl())
                            <img src="{{ $this->asset->photoUrl() }}" alt="{{ $this->asset->name }}" class="h-full w-full object-cover">
                        @else
                            <svg aria-hidden="true" focusable="false" class="h-9 w-9 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0021.75 19.5V4.5A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21z"/></svg>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <label for="photo-camera" class="block text-sm font-medium text-slate-700">Foto Aset</label>
                        <div class="mt-1.5 flex flex-wrap gap-2">
                            <input id="photo-camera" type="file" x-on:change="handlePhotoUpload($event)" accept="image/*" capture="environment" class="sr-only">
                            <label for="photo-camera" class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-blue-900 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-800">
                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                                Ambil Foto
                            </label>
                            <input id="photo" type="file" x-on:change="handlePhotoUpload($event)" accept="image/jpeg,image/png,image/webp" class="sr-only">
                            <label for="photo" class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                Unggah File
                            </label>
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">Di ponsel, tombol <strong>Ambil Foto</strong> langsung membuka kamera. Foto otomatis dikompres (maks. 1920 px, WebP) sebelum diunggah. JPG, PNG, atau WebP. Maksimal 5 MB.</p>
                        <div x-show="photoUploading" x-cloak class="mt-1 text-xs font-medium text-blue-700">Mengompres &amp; mengunggah… <span x-text="photoProgress + '%'"></span></div>
                        @error('photo') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                </span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Dokumen Pendukung</h2>
                    <p class="text-xs text-slate-500">Sertifikat, bukti kepemilikan, atau dokumen lain. Disimpan privat dan hanya dapat dibuka pengguna berizin.</p>
                </div>
            </div>

            @if ($this->asset && $this->asset->documents->isNotEmpty())
                <div class="mt-4 divide-y divide-slate-100">
                    @foreach ($this->asset->documents as $item)
                        <div class="flex flex-wrap items-center gap-2 py-2.5">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-800">{{ $item->title }}</p>
                                <p class="text-xs text-slate-500">{{ $item->created_at?->format('d M Y') }}</p>
                            </div>
                            <a href="{{ route('app.assets.documents.download', [$this->asset, $item]) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50">Buka</a>
                        </div>
                    @endforeach
                </div>
                <p class="mt-1 text-xs text-slate-500">Untuk menghapus dokumen, gunakan bagian Dokumen Pendukung di halaman detail aset.</p>
            @endif

            <div class="mt-4">
                <label for="document-uploads" class="block text-sm font-medium text-slate-700">Tambah Dokumen</label>
                <input id="document-uploads" type="file" wire:model="documentUploads" multiple accept="application/pdf,image/jpeg,image/png,image/webp" class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                <p class="mt-1 text-xs text-slate-500">PDF, JPG, PNG, atau WebP. Maksimal 10 file per penyimpanan, 10 MB per file. Judul otomatis memakai nama file.</p>
                <div wire:loading wire:target="documentUploads" class="mt-1 text-xs font-medium text-blue-700">Mengunggah…</div>
                @error('documentUploads') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                @error('documentUploads.*') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                @if ($documentUploads !== [])
                    <ul class="mt-2 space-y-1 text-xs text-slate-600">
                        @foreach ($documentUploads as $file)
                            <li class="truncate">• {{ $file->getClientOriginalName() }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
            <a href="{{ route('app.assets.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" wire:loading.attr="disabled" wire:target="save,photo" x-bind:disabled="photoUploading" class="rounded-xl bg-blue-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                <span wire:loading.remove wire:target="save">Simpan Aset</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </button>
        </div>
    </form>
</div>
