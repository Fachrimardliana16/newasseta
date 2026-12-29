<div class="space-y-5" x-data="{ filtersOpen: true }">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Activities</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Log Aktivitas</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Jejak perubahan data dan aktivitas seluruh pengguna.</p>
        </div>
        <button type="button" @click="filtersOpen = !filtersOpen" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/></svg>
            Filter
            @if ($filtersActive > 0)
                <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-blue-900 px-1.5 text-xs font-bold text-white">{{ $filtersActive }}</span>
            @endif
        </button>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ $flashMessage }}</div>
    @endif

    @if ($searched && count($selected) > 0)
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
            <span><strong>{{ count($selected) }}</strong> log dipilih</span>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">Batal pilih</button>
                @can('delete_activity')
                    <button type="button" wire:click="bulkDelete" wire:loading.attr="disabled" wire:confirm="Hapus semua log yang dipilih?" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus terpilih</button>
                @endcan
            </div>
        </div>
    @endif

    <div x-cloak x-show="filtersOpen" x-transition.origin.top class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div class="sm:col-span-2">
                <label for="activity-search" class="mb-1.5 block text-xs font-semibold text-slate-600">Cari</label>
                <input id="activity-search" type="search" wire:model.live.debounce.300ms="q" placeholder="Deskripsi, subjek, atau username…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <label for="activity-log" class="mb-1.5 block text-xs font-semibold text-slate-600">Jenis Log</label>
                <select id="activity-log" wire:model.live="log" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    @foreach ($logNames as $name)
                        <option value="{{ $name }}">{{ ucwords($name) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="activity-event" class="mb-1.5 block text-xs font-semibold text-slate-600">Event</label>
                <select id="activity-event" wire:model.live="event" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    @foreach ($events as $name)
                        <option value="{{ $name }}">{{ ucwords($name) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="activity-date" class="mb-1.5 block text-xs font-semibold text-slate-600">Tanggal <span class="text-rose-600">*</span></label>
                <div class="flex gap-2">
                    <input id="activity-date" type="date" wire:model.live.debounce.400ms="date" class="block min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <button type="button" wire:click="search" class="rounded-xl bg-blue-900 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-800">Tampilkan</button>
                </div>
                @error('date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                <button type="button" wire:click="resetFilters" class="mt-2 text-xs font-semibold text-slate-500 hover:text-slate-800">Reset filter</button>
            </div>
            <div class="sm:col-span-2 lg:col-span-5">
                <label for="activity-subject" class="mb-1.5 block text-xs font-semibold text-slate-600">Subjek</label>
                <select id="activity-subject" wire:model.live="subject" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua subjek</option>
                    @foreach ($subjects as $type)
                        <option value="{{ $type }}">{{ \Illuminate\Support\Str::headline(class_basename($type)) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    @if ($searched)
    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll relative w-full">
            <table class="w-full min-w-[950px] table-fixed text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        @can('delete_activity')
                            <th class="w-10 px-4 py-3"><label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih semua log di halaman ini"></label></th>
                        @endcan
                        <th scope="col" class="w-[110px] px-4 py-3"><button type="button" wire:click="sortBy('log_name')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Jenis @if ($sort === 'log_name')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[100px] px-4 py-3"><button type="button" wire:click="sortBy('event')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Event @if ($sort === 'event')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="px-4 py-3"><button type="button" wire:click="sortBy('description')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Deskripsi @if ($sort === 'description')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[190px] px-4 py-3">Subjek</th>
                        <th scope="col" class="w-[130px] px-4 py-3">Pelaku</th>
                        <th scope="col" class="w-[145px] px-4 py-3"><button type="button" wire:click="sortBy('created_at')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Waktu @if ($sort === 'created_at')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[70px] px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($activities as $activity)
                        <tr wire:key="activity-{{ $activity->id }}" class="transition hover:bg-slate-50/70">
                            @can('delete_activity')
                                <td class="px-4 py-3 align-top"><input type="checkbox" wire:model="selected" value="{{ $activity->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih log {{ $activity->id }}"></td>
                            @endcan
                            <td class="px-4 py-3 align-top"><span class="rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">{{ ucwords($activity->log_name ?? '-') }}</span></td>
                            <td class="px-4 py-3 align-top text-xs font-medium text-slate-600">{{ ucwords($activity->event ?? '-') }}</td>
                            <td class="px-4 py-3 align-top text-slate-700"><span class="line-clamp-2">{{ $activity->description }}</span></td>
                            <td class="px-4 py-3 align-top text-xs text-slate-500"><span class="line-clamp-2">{{ $activity->subject_type ? \Illuminate\Support\Str::headline(class_basename($activity->subject_type)).' #'.$activity->subject_id : '-' }}</span></td>
                            <td class="px-4 py-3 align-top text-xs text-slate-600">{{ $activity->causer?->name ?? 'Sistem' }}</td>
                            <td class="px-4 py-3 align-top text-xs text-slate-500">{{ $activity->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="px-4 py-3 align-top text-right">
                                <button type="button" wire:click="openView({{ $activity->id }})" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700" title="Lihat detail" aria-label="Lihat aktivitas">
                                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ auth()->user()?->can('delete_activity') ? 8 : 7 }}" class="px-4 py-14 text-center text-sm text-slate-500">Tidak ada aktivitas yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($activities->hasPages())
            <div class="md:col-span-2 border-t border-slate-100 px-4 py-3"><x-table-pagination :paginator="$activities" /></div>
        @endif
    </div>

    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($activities as $activity)
            <article wire:key="activity-mobile-{{ $activity->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex min-w-0 items-start gap-2">
                        @can('delete_activity')
                            <input type="checkbox" wire:model="selected" value="{{ $activity->id }}" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih log {{ $activity->id }}">
                        @endcan
                        <div class="min-w-0">
                        <p class="line-clamp-2 text-sm font-semibold text-slate-900">{{ $activity->description }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $activity->causer?->name ?? 'Sistem' }} · {{ $activity->created_at?->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700">{{ ucwords($activity->log_name ?? '-') }}</span>
                </div>
                <div class="mt-3 flex items-center justify-between gap-2 border-t border-slate-100 pt-3">
                    <p class="min-w-0 truncate text-xs text-slate-500">{{ $activity->event ? ucwords($activity->event) : '-' }} · {{ $activity->subject_type ? class_basename($activity->subject_type) : 'Tanpa subjek' }}</p>
                    <button type="button" wire:click="openView({{ $activity->id }})" class="shrink-0 rounded-lg px-2 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-50">Detail</button>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-12 text-center text-sm text-slate-500">Tidak ada aktivitas yang cocok.</div>
        @endforelse
        @if ($activities->hasPages())
            <x-table-pagination :paginator="$activities" />
        @endif
    </div>

    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center shadow-sm">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-700">
                <svg aria-hidden="true" focusable="false" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 18.75V6.75A1.5 1.5 0 015.25 5.25h13.5a1.5 1.5 0 011.5 1.5v12a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5zM3.75 9.75h16.5"/></svg>
            </span>
            <p class="mt-3 text-sm font-semibold text-slate-800">Pilih tanggal terlebih dahulu</p>
            <p class="mt-1 text-xs text-slate-500">Log aktivitas tidak dimuat otomatis agar halaman tetap ringan. Isi tanggal pada form di atas, lalu klik <strong>Tampilkan</strong>.</p>
        </div>
    @endif

    @if ($viewing)
        @php $properties = $viewing->properties; @endphp
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/40 backdrop-blur-sm sm:items-center sm:p-4" wire:click="closeView" x-data @keydown.escape.window="$wire.closeView()">
            <div class="max-h-[92dvh] w-full max-w-3xl overflow-y-auto sheet-safe-bottom rounded-t-3xl bg-white p-5 shadow-2xl sm:rounded-2xl sm:p-6" wire:click.stop>
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-blue-700">Detail Log Aktivitas</p>
                        <h2 class="mt-1 text-lg font-semibold text-slate-900">{{ $viewing->description }}</h2>
                    </div>
                    <button type="button" wire:click="closeView" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" aria-label="Tutup"><svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-500">Jenis Log</dt><dd class="mt-0.5 font-medium text-slate-800">{{ ucwords($viewing->log_name ?? '-') }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Event</dt><dd class="mt-0.5 font-medium text-slate-800">{{ ucwords($viewing->event ?? '-') }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Subjek</dt><dd class="mt-0.5 break-all font-medium text-slate-800">{{ $viewing->subject_type ? $viewing->subject_type.' #'.$viewing->subject_id : '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Pelaku</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $viewing->causer?->name ?? 'Sistem' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Waktu</dt><dd class="mt-0.5 font-medium text-slate-800">{{ $viewing->created_at?->format('d/m/Y H:i:s') }}</dd></div>
                </dl>

                @if ($properties?->count())
                    <div class="mt-5 space-y-4">
                        @foreach (['old' => 'Nilai Lama', 'attributes' => 'Nilai Baru'] as $key => $label)
                            @if ($properties->get($key))
                                <div>
                                    <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</h3>
                                    <div class="overflow-hidden rounded-xl border border-slate-200">
                                        @foreach ($properties->get($key) as $field => $value)
                                            <div class="grid grid-cols-[140px_minmax(0,1fr)] gap-2 border-b border-slate-100 px-3 py-2 text-xs last:border-0">
                                                <span class="font-mono text-slate-500">{{ $field }}</span>
                                                <span class="break-all text-slate-700">{{ is_scalar($value) || $value === null ? ($value ?? 'null') : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                        @php $other = $properties->except(['old', 'attributes']); @endphp
                        @if ($other->count())
                            <div>
                                <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Properti Lain</h3>
                                <pre class="max-h-64 overflow-auto rounded-xl bg-slate-950 p-3 text-xs leading-relaxed text-slate-200">{{ json_encode($other, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                            </div>
                        @endif
                    </div>
                @else
                    <p class="mt-5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs text-slate-500">Tidak ada properti tambahan.</p>
                @endif
            </div>
        </div>
    @endif
</div>
