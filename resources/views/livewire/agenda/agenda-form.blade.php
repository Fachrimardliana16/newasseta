<div class="mx-auto max-w-6xl space-y-4">
    @php
        $startPreview = rescue(fn () => \Illuminate\Support\Carbon::parse($form['start_date'])->translatedFormat('d M Y'), '—', false);
        $endPreview = $form['end_date'] ? rescue(fn () => \Illuminate\Support\Carbon::parse($form['end_date'])->translatedFormat('d M Y'), null, false) : null;
        $timePreview = $form['start_time'] ? $form['start_time'].($form['end_time'] ? ' – '.$form['end_time'] : '') : 'Sepanjang hari';
        $relatedUrl = $agenda?->relatedUrl();
        $recurrencePreview = \App\Models\Agenda::recurrenceDescription(
            $form['recurrence'] ?? 'none',
            (int) ($form['recurrence_interval'] ?? 1),
            (string) ($form['recurrence_unit'] ?? 'day'),
        );
        $recurrenceUntilPreview = ($form['recurrence_until'] ?? null)
            ? rescue(fn () => \Illuminate\Support\Carbon::parse($form['recurrence_until'])->translatedFormat('d M Y'), null, false)
            : null;
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <a href="{{ route('app.agenda.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Agenda
            </a>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">{{ $agenda ? 'Ubah Agenda' : 'Tambah Agenda' }}</h1>
        </div>
        <p class="text-xs text-slate-500">{{ $agenda ? 'Perubahan hanya pada agenda ini.' : 'Isi detail agenda, tugaskan staff, lalu simpan.' }}</p>
    </div>

    @if ($agenda?->related_label)
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm text-blue-900">
            <span>Agenda otomatis dari modul <strong>{{ $agenda->related_label }}</strong>.</span>
            @if ($relatedUrl)
                <a href="{{ $relatedUrl }}" wire:navigate class="rounded-lg bg-blue-900 px-2.5 py-1.5 text-xs font-semibold text-white">Buka modul</a>
            @endif
        </div>
    @endif

    <form wire:submit="save" class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_17rem]">
        <div class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="sm:col-span-2 xl:col-span-4">
                        <label for="title" class="block text-xs font-medium text-slate-600">Judul <span class="text-rose-600">*</span></label>
                        <input id="title" type="text" wire:model="form.title" maxlength="180" placeholder="Contoh: Rapat koordinasi bulanan" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-xs font-medium text-slate-600">Kategori <span class="text-rose-600">*</span></label>
                        <select id="category" wire:model.live="form.category" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('form.category') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-medium text-slate-600">Status <span class="text-rose-600">*</span></label>
                        <select id="status" wire:model.live="form.status" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('form.status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="priority" class="block text-xs font-medium text-slate-600">Prioritas <span class="text-rose-600">*</span></label>
                        <select id="priority" wire:model="form.priority" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @foreach ($priorities as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('form.priority') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="pic" class="block text-xs font-medium text-slate-600">PIC</label>
                        <input id="pic" type="text" wire:model="form.pic" maxlength="255" placeholder="Nama PIC" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.pic') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="start_date" class="block text-xs font-medium text-slate-600">Tanggal Mulai <span class="text-rose-600">*</span></label>
                        <input id="start_date" type="date" wire:model.live.debounce.400ms="form.start_date" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.start_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="start_time" class="block text-xs font-medium text-slate-600">Waktu Mulai</label>
                        <input id="start_time" type="time" wire:model="form.start_time" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.start_time') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="end_date" class="block text-xs font-medium text-slate-600">Tanggal Selesai</label>
                        <input id="end_date" type="date" wire:model.live.debounce.400ms="form.end_date" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.end_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="end_time" class="block text-xs font-medium text-slate-600">Waktu Selesai</label>
                        <input id="end_time" type="time" wire:model="form.end_time" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.end_time') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="location" class="block text-xs font-medium text-slate-600">Lokasi</label>
                        <input id="location" type="text" wire:model="form.location" maxlength="255" placeholder="Ruang rapat, cabang, atau tautan daring" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.location') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="reminder_days" class="block text-xs font-medium text-slate-600">Pengingat (hari)</label>
                        <input id="reminder_days" type="number" inputmode="numeric" min="0" max="365" step="1" wire:model="form.reminder_days" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.reminder_days') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2 xl:col-span-4">
                        <label for="description" class="block text-xs font-medium text-slate-600">Deskripsi</label>
                        <textarea id="description" rows="2" wire:model="form.description" maxlength="2000" placeholder="Detail kegiatan atau catatan penting…" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                        @error('form.description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                @if (($form['category'] ?? null) === \App\Models\Agenda::CATEGORY_REALISASI_ANGGARAN)
                    <p class="mt-3 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs leading-relaxed text-emerald-800">
                        <strong>Realisasi Anggaran</strong> dipakai untuk menjadwalkan tanggal realisasi RKA, bukan nilai anggaran per kegiatan.
                    </p>
                @endif
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Penugasan Staff</h2>
                        <p class="text-xs text-slate-500">Cari dan pilih staff yang mengerjakan agenda ini. Hanya staff yang dapat ditugaskan.</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ count($assignees) }} dipilih</span>
                </div>

                <div class="relative mt-3" x-data="{ open: false }" @click.outside="open = false">
                    <div class="flex min-h-[2.75rem] flex-wrap items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-2 py-1.5 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20" @click="open = true">
                        @foreach ($assigneeSelected as $staff)
                            <span wire:key="assignee-chip-{{ $staff->id }}" class="inline-flex items-center gap-1 rounded-full bg-blue-50 py-1 pl-2 pr-1 text-xs font-medium text-blue-800">
                                {{ $staff->name }}
                                <button type="button" wire:click.stop="removeAssignee('{{ $staff->id }}')" class="rounded-full px-1 text-blue-500 transition hover:text-blue-900" aria-label="Hapus {{ $staff->name }}">×</button>
                            </span>
                        @endforeach

                        <input
                            type="search"
                            wire:model.live.debounce.300ms="assigneeSearch"
                            @focus="open = true"
                            placeholder="{{ $assigneeSelected->isEmpty() ? 'Cari nama staff…' : 'Tambah staff…' }}"
                            aria-label="Cari staff untuk ditugaskan"
                            class="min-w-[9rem] flex-1 border-0 bg-transparent px-1 py-1 text-sm outline-none placeholder:text-slate-500 focus:ring-0"
                        >
                    </div>

                    <div x-cloak x-show="open" x-transition class="absolute z-20 mt-1 max-h-52 w-full overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-lg">
                        @forelse ($assigneeResults as $staff)
                            <button type="button" wire:key="assignee-result-{{ $staff->id }}" wire:click="addAssignee('{{ $staff->id }}')" class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left transition hover:bg-slate-50">
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-medium text-slate-800">{{ $staff->name }}</span>
                                    <span class="block truncate text-xs text-slate-500">{{ $staff->roles->pluck('name')->implode(', ') ?: $staff->username }}</span>
                                </span>
                                <span class="text-sm font-semibold text-blue-700">+</span>
                            </button>
                        @empty
                            <p class="px-3 py-4 text-center text-xs text-slate-500">
                                @if ($assigneeSearchActive)
                                    Staff tidak ditemukan.
                                @elseif ($assigneeSelected->isEmpty())
                                    Belum ada staff yang dapat ditugaskan.
                                @else
                                    Semua staff sudah dipilih.
                                @endif
                            </p>
                        @endforelse
                    </div>
                </div>

                @error('assignees') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                @error('assignees.*') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </section>

            @if (! $agenda)
                <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">Pengulangan</h2>
                            <p class="text-xs text-slate-500">Buat agenda berulang; pertemuan berikutnya dibuat otomatis (maksimal {{ \App\Support\AgendaRecurrence::MAX_OCCURRENCES }} pertemuan).</p>
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap items-end gap-3">
                        <div class="w-full sm:w-44">
                            <label for="recurrence" class="block text-xs font-medium text-slate-600">Ulangi</label>
                            <select id="recurrence" wire:model.live="form.recurrence" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @foreach ($recurrences as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('form.recurrence') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        @if (($form['recurrence'] ?? 'none') === 'custom')
                            <div class="w-full sm:w-60">
                                <label for="recurrence_interval" class="block text-xs font-medium text-slate-600">Setiap</label>
                                <div class="mt-1 flex gap-2">
                                    <input id="recurrence_interval" type="number" inputmode="numeric" min="1" max="365" step="1" wire:model="form.recurrence_interval" class="block w-20 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    <select wire:model="form.recurrence_unit" class="block flex-1 rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                        @foreach ($recurrenceUnits as $key => $label)
                                            <option value="{{ $key }}">{{ ucfirst($label) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('form.recurrence_interval') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                @error('form.recurrence_unit') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        @if (($form['recurrence'] ?? 'none') !== 'none')
                            <div class="w-full sm:w-52">
                                <label for="recurrence_until" class="block text-xs font-medium text-slate-600">Berulang Sampai <span class="text-rose-600">*</span></label>
                                <input id="recurrence_until" type="date" wire:model="form.recurrence_until" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @error('form.recurrence_until') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        @endif
                    </div>
                </section>
            @elseif ($agenda->recurrence !== \App\Models\Agenda::RECURRENCE_NONE || $agenda->recurrence_parent_id)
                <div class="rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-3 text-xs leading-relaxed text-indigo-800">
                    @if ($agenda->recurrence !== \App\Models\Agenda::RECURRENCE_NONE)
                        Agenda ini induk rangkaian <strong>{{ $agenda->recurrence_summary }}</strong>. Perubahan hanya berlaku untuk agenda ini.
                    @else
                        Agenda ini bagian dari rangkaian berulang. Perubahan hanya berlaku untuk agenda ini.
                    @endif
                </div>
            @endif

            <div class="flex flex-wrap items-center justify-end gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                <a href="{{ route('app.agenda.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-blue-900 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800 disabled:opacity-60">
                    {{ $agenda ? 'Simpan Perubahan' : 'Simpan Agenda' }}
                </button>
            </div>
        </div>

        <aside class="hidden h-fit rounded-2xl border border-slate-200 bg-white p-4 shadow-sm lg:sticky lg:top-24 lg:block">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Ringkasan</p>

            <div class="mt-3 flex flex-wrap items-center gap-1.5">
                <x-agenda-category-badge :category="$form['category'] ?? 'agenda'" />
                <x-agenda-status-badge :status="$form['status'] ?? 'planned'" />
            </div>

            <p class="mt-2 text-sm font-semibold leading-snug text-slate-900">{{ $form['title'] ?: 'Judul agenda belum diisi' }}</p>

            <dl class="mt-3 space-y-2 border-t border-slate-100 pt-3 text-xs">
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-slate-500">Tanggal</dt>
                    <dd class="text-right font-medium text-slate-700">
                        {{ $startPreview }}@if ($endPreview && $endPreview !== $startPreview) – {{ $endPreview }}@endif
                    </dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-slate-500">Waktu</dt>
                    <dd class="text-right font-medium text-slate-700">{{ $timePreview }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-slate-500">PIC</dt>
                    <dd class="text-right font-medium text-slate-700">{{ $form['pic'] ?: '—' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-slate-500">Pengingat</dt>
                    <dd class="text-right font-medium text-slate-700">{{ (int) ($form['reminder_days'] ?? 0) }} hari</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-slate-500">Staff</dt>
                    <dd class="text-right font-medium text-slate-700">{{ $assigneeSelected->count() }} orang</dd>
                </div>
                @if ($agenda)
                    @if ($agenda->recurrence !== \App\Models\Agenda::RECURRENCE_NONE || $agenda->recurrence_parent_id)
                        <div class="flex items-start justify-between gap-3">
                            <dt class="text-slate-500">Pengulangan</dt>
                            <dd class="text-right font-medium text-slate-700">
                                {{ $agenda->recurrence !== \App\Models\Agenda::RECURRENCE_NONE ? $agenda->recurrence_summary : 'Bagian rangkaian' }}
                            </dd>
                        </div>
                    @endif
                @elseif ($recurrencePreview !== null)
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-slate-500">Pengulangan</dt>
                        <dd class="text-right font-medium text-slate-700">
                            {{ $recurrencePreview }}@if ($recurrenceUntilPreview) hingga {{ $recurrenceUntilPreview }}@endif
                        </dd>
                    </div>
                @endif
            </dl>

            <div class="mt-3 border-t border-slate-100 pt-3">
                <p class="text-xs text-slate-500">Staff ditugaskan</p>
                <div class="mt-1.5">
                    <x-agenda-assignees :assignees="$assigneeSelected" :limit="4" />
                </div>
            </div>

            @if ($agenda?->related_label)
                <div class="mt-3 border-t border-slate-100 pt-3">
                    <p class="text-xs text-slate-500">Sumber</p>
                    <p class="mt-0.5 text-sm font-medium text-slate-800">{{ $agenda->related_label }}</p>
                    @if ($relatedUrl)
                        <a href="{{ $relatedUrl }}" wire:navigate class="mt-1 inline-flex text-xs font-semibold text-blue-700 hover:text-blue-900">Buka modul sumber →</a>
                    @endif
                </div>
            @endif
        </aside>
    </form>
</div>
