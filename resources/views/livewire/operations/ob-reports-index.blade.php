@php
    $statusMeta = [
        'pending' => ['label' => 'Menunggu', 'classes' => 'bg-amber-50 text-amber-700 ring-amber-200'],
        'in_progress' => ['label' => 'Dikerjakan', 'classes' => 'bg-blue-50 text-blue-700 ring-blue-200'],
        'completed' => ['label' => 'Selesai', 'classes' => 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
    ];
@endphp

<div class="mx-auto max-w-[1500px] space-y-5" x-data="{ filtersOpen: {{ $q !== '' || $status !== '' ? 'true' : 'false' }} }" @facility-form-opened.window="$nextTick(() => document.getElementById('facility-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' }))">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="flex min-w-0 items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-900 text-white shadow-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </span>
            <div class="min-w-0">
                <h1 class="text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Laporan Facility Care</h1>
                <p class="hidden mt-0.5 text-sm text-slate-500 sm:block">Pekerjaan rutin dan pengaduan fasilitas.</p>
            </div>
        </div>

        <div class="flex w-full items-center gap-2 sm:w-auto">
            <button
                type="button"
                @click="filtersOpen = !filtersOpen"
                class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 sm:flex-none"
                :aria-expanded="filtersOpen.toString()"
            >
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/></svg>
                Filter
                @if ($q !== '' || $status !== '')
                    <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-blue-900 px-1.5 text-xs font-bold text-white">!</span>
                @endif
            </button>
            <button
                type="button"
                wire:click="openCreate"
                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-blue-900 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 sm:flex-none"
            >
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Laporan Baru
            </button>
        </div>
    </div>

    @if (auth()->user()?->hasRole('staff_ob') && $assignedTo === auth()->id())
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-xs text-blue-900">
            <span><strong>Tugas Saya:</strong> menampilkan laporan yang ditugaskan kepada Anda.</span>
            <button type="button" wire:click="$set('assignedTo', '')" class="rounded-lg bg-white px-2.5 py-1 text-[11px] font-semibold text-blue-800 ring-1 ring-blue-200 transition hover:bg-blue-100">Tampilkan semua</button>
        </div>
    @endif

    @if ($flashMessage !== '')
        <div class="flex items-start gap-2 rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
            <svg aria-hidden="true" focusable="false" class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ $flashMessage }}</span>
        </div>
    @endif


    <div class="grid gap-5 xl:grid-cols-[minmax(0,340px)_minmax(0,1fr)] xl:items-start">
        <section id="facility-form" class="{{ $formOpen ? '' : 'hidden' }} xl:sticky xl:top-24 xl:block scroll-mt-24">
            <div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">{{ $editingId ? 'Ubah Laporan' : 'Form Laporan' }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $editingId ? 'Perbarui detail laporan facility care.' : 'Isi detail pekerjaan facility care.' }}</p>
                    </div>
                    <button type="button" wire:click="cancelForm" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 xl:hidden" aria-label="Tutup form">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="save" @if ($editingId !== null) data-edit-password @endif class="space-y-4 px-5 py-5">
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                        <div>
                            <label for="ob-date" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal <span class="text-rose-600">*</span></label>
                            <input id="ob-date" type="date" wire:model="form.report_date" max="{{ \App\Support\Wib::now()->toDateString() }}" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('form.report_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        @if ($canChooseOfficer)
                            <div>
                                <label for="ob-officer" class="mb-1.5 block text-sm font-medium text-slate-700">Petugas <span class="text-rose-600">*</span></label>
                                <select id="ob-officer" wire:model="form.officer_name" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    <option value="">Pilih petugas…</option>
                                    @if ($form['officer_name'] !== '' && ! $officerOptions->contains(fn ($officer) => $officer->name === $form['officer_name']))
                                        <option value="{{ $form['officer_name'] }}">{{ $form['officer_name'] }}</option>
                                    @endif
                                    @foreach ($officerOptions as $officer)
                                        <option value="{{ $officer->name }}">{{ $officer->name }} ({{ $officer->username }})</option>
                                    @endforeach
                                </select>
                                <p class="mt-1.5 text-xs text-slate-500">Pilih staff yang mengerjakan laporan ini.</p>
                                @error('form.officer_name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        @endif
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                        <div>
                            <label for="ob-location" class="mb-1.5 block text-sm font-medium text-slate-700">Lokasi <span class="text-rose-600">*</span></label>
                            <input id="ob-location" type="text" wire:model="form.location" placeholder="Contoh: Kantor Pusat, Lantai 2" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('form.location') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="ob-status-field" class="mb-1.5 block text-sm font-medium text-slate-700">Status <span class="text-rose-600">*</span></label>
                            <select id="ob-status-field" wire:model="form.status" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                <option value="pending">Menunggu</option>
                                <option value="in_progress">Dikerjakan</option>
                                <option value="completed">Selesai</option>
                            </select>
                            @error('form.status') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                    <div>
                        <label for="ob-assigned-to" class="mb-1.5 block text-sm font-medium text-slate-700">Ditugaskan kepada</label>
                        <select id="ob-assigned-to" wire:model="form.assigned_to" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Belum ditugaskan</option>
                            @foreach ($assigneeOptions as $assignee)
                                <option value="{{ $assignee->id }}">{{ $assignee->name }} ({{ $assignee->username }})</option>
                            @endforeach
                        </select>
                        @error('form.assigned_to') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="ob-type" class="mb-1.5 block text-sm font-medium text-slate-700">Jenis Laporan <span class="text-rose-600">*</span></label>
                            <select id="ob-type" wire:model.live="form.report_type" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @foreach ($reportTypes as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('form.report_type') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="ob-category" class="mb-1.5 block text-sm font-medium text-slate-700">Kategori</label>
                            <select id="ob-category" wire:model="form.category" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                <option value="">Pilih kategori…</option>
                                @foreach ($categories as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('form.category') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="ob-task" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $form['report_type'] === 'complaint' ? 'Judul Pengaduan' : 'Pekerjaan' }} <span class="text-rose-600">*</span></label>
                        <input id="ob-task" type="text" wire:model="form.task" placeholder="Contoh: Pintu ruang meeting rusak" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.task') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="ob-description" class="mb-1.5 block text-sm font-medium text-slate-700">Keterangan</label>
                        <textarea id="ob-description" rows="3" wire:model="form.description" placeholder="Detail pekerjaan, kendala, atau catatan tambahan…" class="block w-full resize-y rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                        @error('form.description') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="ob-photo" class="mb-1.5 block text-sm font-medium text-slate-700">Foto Dokumentasi</label>
                        @if ($photo)
                            <div class="mb-2 flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-2">
                                <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau foto" class="h-14 w-14 rounded-lg object-cover">
                                <span class="min-w-0 flex-1 truncate text-xs text-slate-600">{{ $photo->getClientOriginalName() }}</span>
                                <button type="button" wire:click="$set('photo', null)" class="rounded-lg p-1.5 text-slate-500 hover:bg-white hover:text-rose-600" aria-label="Hapus foto">
                                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @elseif ($editingPhotoUrl)
                            <a href="{{ $editingPhotoUrl }}" target="_blank" rel="noopener" class="mb-2 flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-2">
                                <img src="{{ $editingPhotoUrl }}" alt="Foto saat ini" class="h-14 w-14 rounded-lg object-cover">
                                <span class="text-xs font-medium text-blue-700">Lihat foto saat ini</span>
                            </a>
                        @endif
                        <input id="ob-photo" type="file" wire:model="photo" accept="image/jpeg,image/png,image/webp" class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        <p class="mt-1.5 text-xs text-slate-500">JPG, PNG, atau WebP. Maksimal 4 MB.</p>
                        <div wire:loading wire:target="photo" class="mt-1 text-xs font-medium text-blue-700">Mengunggah…</div>
                        @error('photo') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="cancelForm" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="save,photo" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                            <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="save" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            <span wire:loading.remove wire:target="save">Simpan</span>
                            <span wire:loading wire:target="save">Menyimpan…</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <div class="min-w-0 space-y-4">
            <div x-cloak x-show="filtersOpen" x-transition.origin.top class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_140px_140px_140px_150px_auto] xl:items-end">
                    <div>
                        <label for="ob-search" class="mb-1.5 block text-xs font-semibold text-slate-600">Cari</label>
                        <div class="relative">
                            <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                            <input id="ob-search" type="search" wire:model.live.debounce.300ms="q" placeholder="Petugas, lokasi, atau pekerjaan…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        </div>
                    </div>
                    <div>
                        <label for="ob-status" class="mb-1.5 block text-xs font-semibold text-slate-600">Status</label>
                        <select id="ob-status" wire:model.live="status" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Semua status</option>
                            <option value="pending">Menunggu</option>
                            <option value="in_progress">Dikerjakan</option>
                            <option value="completed">Selesai</option>
                        </select>
                    </div>
                    <div>
                        <label for="ob-type-filter" class="mb-1.5 block text-xs font-semibold text-slate-600">Jenis</label>
                        <select id="ob-type-filter" wire:model.live="type" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Semua jenis</option>
                            @foreach ($reportTypes as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="ob-category-filter" class="mb-1.5 block text-xs font-semibold text-slate-600">Kategori</label>
                        <select id="ob-category-filter" wire:model.live="category" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="ob-assignee-filter" class="mb-1.5 block text-xs font-semibold text-slate-600">Ditugaskan</label>
                        <select id="ob-assignee-filter" wire:model.live="assignedTo" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Semua petugas</option>
                            @foreach ($assigneeOptions as $assignee)
                                <option value="{{ $assignee->id }}">{{ $assignee->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" wire:click="resetFilters" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992V4.356M2.985 19.644v-4.992h4.992m0 0a8.25 8.25 0 0013.803-3.66m-18.56 1.008a8.25 8.25 0 0113.803-3.66"/></svg>
                        Reset
                    </button>
                </div>
            </div>

            @if ($selected !== [])
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3">
                    <p class="text-sm font-medium text-blue-900">{{ count($selected) }} laporan dipilih</p>
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-xl border border-blue-200 bg-white px-3 py-1.5 text-xs font-semibold text-blue-800 transition hover:bg-blue-50">Batal pilih</button>
                        @can('delete_facility_care')
                            <button type="button" wire:click="bulkDelete" wire:loading.attr="disabled" wire:confirm="Hapus {{ count($selected) }} laporan terpilih?" class="rounded-xl bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-rose-700">Hapus terpilih</button>
                        @endcan
                    </div>
                </div>
            @endif

            <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
                <div class="table-scroll relative w-full">
                    <table class="w-full min-w-[780px] table-fixed text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th scope="col" class="w-10 px-3 py-3"><label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) title="Pilih semua di halaman ini" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500"></label></th>
                                <th scope="col" class="w-[95px] px-4 py-3"><button type="button" wire:click="sortBy('report_date')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Tanggal @if ($sort === 'report_date')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                                <th scope="col" class="w-[140px] px-4 py-3"><button type="button" wire:click="sortBy('officer_name')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Petugas @if ($sort === 'officer_name')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                                <th scope="col" class="px-4 py-3"><button type="button" wire:click="sortBy('task')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Pekerjaan @if ($sort === 'task')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                                <th scope="col" class="w-[130px] px-4 py-3"><button type="button" wire:click="sortBy('location')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Lokasi @if ($sort === 'location')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                                <th scope="col" class="w-[120px] px-4 py-3">Ditugaskan</th>
                                <th scope="col" class="w-[105px] px-4 py-3"><button type="button" wire:click="sortBy('status')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Status @if ($sort === 'status')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                                <th scope="col" class="w-[160px] px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($reports as $report)
                                @php $meta = $statusMeta[$report->status] ?? ['label' => $report->status, 'classes' => 'bg-slate-100 text-slate-600 ring-slate-200']; @endphp
                                <tr id="report-{{ $report->id }}" wire:key="ob-desktop-{{ $report->id }}" class="transition hover:bg-slate-50/70">
                                    <td class="px-3 py-3 align-top">
                                        <input type="checkbox" value="{{ $report->id }}" wire:model.live="selected" wire:loading.attr="disabled" aria-label="Pilih laporan {{ $report->task }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                                    </td>
                                    <td class="px-4 py-3 align-top text-xs text-slate-500">
                                        <span class="font-semibold text-slate-700">{{ $report->report_date?->translatedFormat('d M Y') }}</span>
                                        <span class="mt-0.5 block text-xs text-slate-500">{{ $report->created_at?->diffForHumans() }}</span>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <span class="block truncate font-medium text-slate-900" title="{{ $report->officer_name }}">{{ $report->officer_name }}</span>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-start gap-2.5">
                                            @if ($report->photo_url)
                                                <a href="{{ $report->photo_url }}" target="_blank" rel="noopener" class="group relative mt-0.5 h-9 w-9 shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-slate-100" title="Lihat dokumentasi">
                                                    <img src="{{ $report->photo_url }}" alt="Foto {{ $report->task }}" class="h-full w-full object-cover transition group-hover:scale-105" loading="lazy">
                                                </a>
                                            @endif
                                            <div class="min-w-0">
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <span class="rounded-full px-1.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $report->report_type === 'complaint' ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-blue-50 text-blue-700 ring-blue-200' }}">{{ $report->report_type === 'complaint' ? 'Pengaduan' : 'Pekerjaan' }}</span>
                                                    @if ($report->is_internal_submission)
                                                        <span class="rounded-full bg-amber-50 px-1.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Tautan internal</span>
                                                    @endif
                                                    @if ($report->category)
                                                        <span class="text-xs font-medium text-slate-500">{{ $categories[$report->category] ?? $report->category }}</span>
                                                    @endif
                                                </div>
                                                <p class="mt-0.5 truncate font-medium text-slate-900" title="{{ $report->task }}">{{ $report->task }}</p>
                                                @if ($report->description)
                                                    <p class="mt-0.5 line-clamp-1 text-xs text-slate-500" title="{{ $report->description }}">{{ $report->description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top text-slate-600">
                                        <span class="line-clamp-2" title="{{ $report->location }}">{{ $report->location }}</span>
                                    </td>
                                    <td class="px-4 py-3 align-top text-xs text-slate-600">
                                        @if ($report->assignee)
                                            <span class="font-medium text-slate-800">{{ $report->assignee->name }}</span>
                                        @else
                                            <span class="text-slate-500">Belum ditugaskan</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $meta['classes'] }}">{{ $meta['label'] }}</span>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-center justify-end gap-1">
                                            @if (auth()->user() && $report->canBeCompletedBy(auth()->user()))
                                                <button type="button" wire:click="openComplete('{{ $report->id }}')" class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100" title="Selesaikan laporan" aria-label="Selesaikan laporan {{ $report->task }}">
                                                    <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
                                                    Selesaikan
                                                </button>
                                            @endif
                                            @if (auth()->user()?->can('update_facility_care') && $report->canBeManagedBy(auth()->user()))
                                                <button type="button" wire:click="openEdit('{{ $report->id }}')" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700" title="Ubah laporan" aria-label="Ubah laporan {{ $report->task }}">
                                                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                                                </button>
                                            @endif
                                            @if (auth()->user()?->can('delete_facility_care') && $report->canBeManagedBy(auth()->user()))
                                                <button type="button" wire:click="delete('{{ $report->id }}')" wire:confirm="Hapus laporan ini?" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus laporan" aria-label="Hapus laporan {{ $report->task }}">
                                                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-14 text-center">
                                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                            <svg aria-hidden="true" focusable="false" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </span>
                                        <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada laporan</p>
                                        <p class="mt-1 text-xs text-slate-500">Buat laporan facility care pertama Anda.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($reports->hasPages())
                    <div class="md:col-span-2 border-t border-slate-100 px-4 py-3">
                        <x-table-pagination :paginator="$reports" />
                    </div>
                @endif
            </div>

            <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
                @forelse ($reports as $report)
                    @php $meta = $statusMeta[$report->status] ?? ['label' => $report->status, 'classes' => 'bg-slate-100 text-slate-600 ring-slate-200']; @endphp
                    <article id="report-{{ $report->id }}" wire:key="ob-mobile-{{ $report->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex min-w-0 items-center gap-2">
                                @if ($report->photo_url)
                                    <a href="{{ $report->photo_url }}" target="_blank" rel="noopener" class="h-11 w-11 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                                        <img src="{{ $report->photo_url }}" alt="Foto {{ $report->task }}" class="h-full w-full object-cover" loading="lazy">
                                    </a>
                                @else
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-800">
                                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </span>
                                @endif
                                <div class="min-w-0">
                                    <h2 class="truncate text-sm font-semibold text-slate-900">{{ $report->task }}</h2>
                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $report->officer_name }} · {{ $report->report_date?->translatedFormat('d M Y') }}</p>
                                    <p class="mt-0.5 truncate text-xs text-slate-500">Ditugaskan: {{ $report->assignee?->name ?? 'Belum ditugaskan' }}</p>
                                    <div class="mt-1 flex flex-wrap items-center gap-1">
                                        <span class="rounded-full px-1.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $report->report_type === 'complaint' ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-blue-50 text-blue-700 ring-blue-200' }}">{{ $report->report_type === 'complaint' ? 'Pengaduan' : 'Pekerjaan' }}</span>
                                        @if ($report->is_internal_submission)
                                            <span class="rounded-full bg-amber-50 px-1.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Tautan internal</span>
                                        @endif
                                        @if ($report->category)
                                            <span class="text-xs font-medium text-slate-500">{{ $categories[$report->category] ?? $report->category }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <input type="checkbox" value="{{ $report->id }}" wire:model.live="selected" wire:loading.attr="disabled" aria-label="Pilih laporan {{ $report->task }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                                <span class="inline-flex shrink-0 items-center rounded-full px-2 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $meta['classes'] }}">{{ $meta['label'] }}</span>
                            </div>
                        </div>

                        @if ($report->description)
                            <p class="mt-3 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $report->description }}</p>
                        @endif

                        <div class="mt-3 flex items-center justify-between gap-2 border-t border-slate-100 pt-3">
                            <p class="flex min-w-0 items-center gap-1.5 text-xs text-slate-500">
                                <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                <span class="truncate">{{ $report->location }}</span>
                            </p>
                            <div class="flex shrink-0 items-center gap-1">
                                @if (auth()->user()?->can('update_facility_care') && $report->canBeManagedBy(auth()->user()))
                                    <button type="button" wire:click="openEdit('{{ $report->id }}')" class="rounded-lg p-2 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700" aria-label="Ubah laporan {{ $report->task }}">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                                    </button>
                                @endif
                                @if (auth()->user()?->can('delete_facility_care') && $report->canBeManagedBy(auth()->user()))
                                    <button type="button" wire:click="delete('{{ $report->id }}')" wire:confirm="Hapus laporan ini?" class="rounded-lg p-2 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus laporan {{ $report->task }}">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                                    </button>
                                @endif
                            </div>
                        </div>

                        @if (auth()->user() && $report->canBeCompletedBy(auth()->user()))
                            <button type="button" wire:click="openComplete('{{ $report->id }}')" class="mt-3 flex w-full items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700" aria-label="Selesaikan laporan {{ $report->task }}">
                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
                                Selesaikan Laporan
                            </button>
                        @endif
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-12 text-center">
                        <p class="text-sm font-semibold text-slate-700">Belum ada laporan</p>
                        <p class="mt-1 text-xs text-slate-500">Buat laporan facility care pertama Anda.</p>
                    </div>
                @endforelse

                @if ($reports->hasPages())
                    <x-table-pagination :paginator="$reports" />
                @endif
            </div>
        </div>
    </div>

    @if ($completionOpen)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-4 sm:items-center" role="dialog" aria-modal="true" aria-labelledby="completion-title" wire:click.self="cancelComplete">
            <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="min-w-0">
                        <h2 id="completion-title" class="text-base font-semibold text-slate-900">Selesaikan Laporan</h2>
                        <p class="mt-0.5 truncate text-xs text-slate-500" title="{{ $completingTask }}">{{ $completingTask }}</p>
                    </div>
                    <button type="button" wire:click="cancelComplete" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup form penyelesaian">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="confirmComplete" class="space-y-4 px-5 py-5">
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs leading-relaxed text-emerald-800">
                        Tuliskan tindakan yang sudah dilakukan. Catatan ini tersimpan pada riwayat laporan.
                    </div>

                    <div>
                        <label for="completion-notes" class="mb-1.5 block text-sm font-medium text-slate-700">Catatan Penyelesaian <span class="text-rose-600">*</span></label>
                        <textarea id="completion-notes" rows="4" wire:model="completionNotes" placeholder="Contoh: Lampu sudah diganti dan area kerja dibersihkan." class="block w-full resize-y rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"></textarea>
                        @error('completionNotes') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="cancelComplete" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="confirmComplete" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 disabled:cursor-wait disabled:opacity-60">
                            <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="confirmComplete" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            <span wire:loading.remove wire:target="confirmComplete">Tandai Selesai</span>
                            <span wire:loading wire:target="confirmComplete">Menyimpan…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
