<div class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Agenda &amp; Kegiatan</h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola agenda, kegiatan, pengingat pajak, peringatan, dan jadwal realisasi anggaran (RKA).
            </p>
            @unless (auth()->user()?->can('view_all_agenda'))
                <p class="mt-1 text-xs font-medium text-blue-700">Menampilkan agenda yang ditugaskan kepada Anda.</p>
            @endunless
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <p class="mr-1 text-xs text-slate-400">{{ $records->total() }} agenda</p>
            @if ($canCreate)
                <a href="{{ route('app.agenda.create') }}" wire:navigate class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">
                    + Tambah Agenda
                </a>
            @endif
        </div>
    </div>

    @if (session('status'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">
            {{ $flashMessage }}
        </div>
    @endif

    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <button
            type="button"
            wire:click="setPeriod('today')"
            class="rounded-2xl border bg-white p-4 text-left shadow-sm transition hover:border-blue-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40 sm:p-5 {{ $period === 'today' ? 'border-blue-300 ring-1 ring-blue-200' : 'border-slate-200' }}"
        >
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Agenda Hari Ini</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900 sm:text-3xl">{{ number_format($summary['today'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">Scheduled &amp; berlangsung</p>
        </button>

        <button
            type="button"
            wire:click="setPeriod('week')"
            class="rounded-2xl border bg-white p-4 text-left shadow-sm transition hover:border-blue-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40 sm:p-5 {{ $period === 'week' ? 'border-blue-300 ring-1 ring-blue-200' : 'border-slate-200' }}"
        >
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">7 Hari ke Depan</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900 sm:text-3xl">{{ number_format($summary['upcoming'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">Agenda terjadwal</p>
        </button>

        <button
            type="button"
            wire:click="setPeriod('overdue')"
            class="rounded-2xl border bg-white p-4 text-left shadow-sm transition hover:border-rose-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40 sm:p-5 {{ $period === 'overdue' ? 'border-rose-300 ring-1 ring-rose-200' : 'border-slate-200' }}"
        >
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Terlambat</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums sm:text-3xl {{ $summary['overdue'] > 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ number_format($summary['overdue'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">Belum diselesaikan</p>
        </button>

        <button
            type="button"
            wire:click="focusCategory('realisasi_anggaran')"
            class="rounded-2xl border bg-white p-4 text-left shadow-sm transition hover:border-emerald-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500/40 sm:p-5 {{ $category === 'realisasi_anggaran' ? 'border-emerald-300 ring-1 ring-emerald-200' : 'border-slate-200' }}"
        >
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Realisasi Anggaran</p>
            @if ($nextRealization !== null)
                <p class="mt-2 text-lg font-semibold tabular-nums text-emerald-700">{{ $nextRealization->start_date->translatedFormat('d M Y') }}</p>
                <p class="mt-1 truncate text-[11px] text-slate-500" title="{{ $nextRealization->title }}">{{ $nextRealization->title }}</p>
            @else
                <p class="mt-2 text-lg font-semibold text-slate-400">Belum terjadwal</p>
                <p class="mt-1 text-[11px] text-slate-500">Jadwalkan realisasi RKA pada agenda.</p>
            @endif
        </button>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid gap-3 sm:grid-cols-2 {{ $assigneeOptions->isNotEmpty() ? 'xl:grid-cols-[minmax(0,1.6fr)_repeat(4,minmax(0,1fr))_auto]' : 'xl:grid-cols-[minmax(0,1.6fr)_repeat(3,minmax(0,1fr))_auto]' }}">
            <div>
                <label for="agenda-search" class="block text-xs font-medium text-slate-500">Cari</label>
                <div class="relative mt-1">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    <input
                        id="agenda-search"
                        type="search"
                        wire:model.live.debounce.300ms="q"
                        placeholder="Judul, lokasi, atau PIC…"
                        class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>
            </div>

            <div>
                <label for="agenda-category" class="block text-xs font-medium text-slate-500">Kategori</label>
                <select id="agenda-category" wire:model.live="category" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="agenda-status" class="block text-xs font-medium text-slate-500">Status</label>
                <select id="agenda-status" wire:model.live="status" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="agenda-period" class="block text-xs font-medium text-slate-500">Periode</label>
                <select id="agenda-period" wire:model.live="period" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @foreach ($periodOptions as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            @if ($assigneeOptions->isNotEmpty())
                <div>
                    <label for="agenda-assignee" class="block text-xs font-medium text-slate-500">Ditugaskan</label>
                    <select id="agenda-assignee" wire:model.live="assignee" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Semua pengguna</option>
                        @foreach ($assigneeOptions as $option)
                            <option value="{{ $option->id }}">{{ $option->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="flex items-end">
                <button type="button" wire:click="resetFilters" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 transition hover:bg-slate-50 xl:w-auto">
                    Reset
                </button>
            </div>
        </div>
    </section>

    {{-- Mobile cards --}}
    <div class="grid gap-3 md:grid-cols-2 xl:hidden">
        @forelse ($records as $agenda)
            @php
                $relatedUrl = $agenda->relatedUrl();
                $canComplete = auth()->user() !== null && $agenda->canBeCompletedBy(auth()->user());
            @endphp
            <article wire:key="agenda-mobile-{{ $agenda->getKey() }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">{{ $agenda->date_range_label }}</p>
                        <h2 class="mt-1 text-sm font-semibold leading-snug text-slate-900">{{ $agenda->title }}</h2>
                    </div>
                    <x-agenda-status-badge :status="$agenda->status" class="shrink-0" />
                </div>

                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                    <x-agenda-category-badge :category="$agenda->category" />
                    @if ($agenda->is_recurring)
                        <span class="inline-flex items-center gap-1 rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-semibold text-indigo-700" title="{{ $agenda->recurrence_parent_id ? 'Bagian dari agenda berulang' : $agenda->recurrence_summary }}">
                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                            {{ $agenda->recurrence_parent_id ? 'Seri berulang' : $agenda->recurrence_label }}
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1 text-[11px] text-slate-500">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $agenda->start_time_label ?? 'Sepanjang hari' }}@if ($agenda->end_time_label) – {{ $agenda->end_time_label }}@endif
                    </span>
                    @if ($agenda->related_label)
                        @if ($relatedUrl)
                            <a href="{{ $relatedUrl }}" wire:navigate class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700">
                                Dari {{ $agenda->related_label }}
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700">Dari {{ $agenda->related_label }}</span>
                        @endif
                    @endif
                </div>

                @if ($agenda->description)
                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-slate-500">{{ $agenda->description }}</p>
                @endif

                <dl class="mt-3 grid grid-cols-2 gap-x-3 gap-y-2 border-t border-slate-100 pt-3 text-xs">
                    <div>
                        <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">PIC</dt>
                        <dd class="mt-0.5 truncate text-slate-700">{{ $agenda->pic ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Lokasi</dt>
                        <dd class="mt-0.5 truncate text-slate-700">{{ $agenda->location ?: '-' }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Ditugaskan</dt>
                        <dd class="mt-1">
                            <x-agenda-assignees :assignees="$agenda->assignees" :limit="3" />
                        </dd>
                    </div>
                </dl>

                <div class="mt-3 flex flex-wrap justify-end gap-2">
                    @if ($canComplete)
                        @if ($agenda->status !== \App\Models\Agenda::STATUS_COMPLETED)
                            <button type="button" wire:click="complete('{{ $agenda->getKey() }}')" class="rounded-xl border border-emerald-200 px-3 py-2 text-xs font-medium text-emerald-700">Tandai Selesai</button>
                        @else
                            <button type="button" wire:click="reopen('{{ $agenda->getKey() }}')" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">Buka Kembali</button>
                        @endif
                    @endif
                    @if ($canManage)
                        <a href="{{ route('app.agenda.edit', $agenda) }}" wire:navigate class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">Edit</a>
                    @endif
                    @if ($canDelete)
                        <button type="button" wire:click="delete('{{ $agenda->getKey() }}')" wire:confirm="{{ $agenda->recurrence !== \App\Models\Agenda::RECURRENCE_NONE ? 'Hapus seluruh rangkaian agenda berulang ini?' : 'Hapus agenda ini?' }}" class="rounded-xl border border-rose-200 px-3 py-2 text-xs font-medium text-rose-600">Hapus</button>
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm md:col-span-2">
                <p class="text-sm font-medium text-slate-900">Belum ada agenda</p>
                <p class="mt-1 text-xs text-slate-500">
                    @if ($canCreate)
                        Tambahkan agenda, kegiatan, atau pengingat lewat tombol Tambah Agenda.
                    @else
                        Belum ada agenda yang ditugaskan kepada Anda pada filter ini.
                    @endif
                </p>
            </div>
        @endforelse

        @if ($records->hasPages())
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:col-span-2">
                <x-table-pagination :paginator="$records" />
            </div>
        @endif
    </div>

    {{-- Desktop table --}}
    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:block">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        <th class="whitespace-nowrap py-3.5 pl-6 pr-5">
                            <button type="button" wire:click="sortBy('start_date')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">
                                Tanggal
                                @if ($sort === 'start_date')
                                    <span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </button>
                        </th>
                        <th class="px-5 py-3.5">
                            <button type="button" wire:click="sortBy('title')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">
                                Agenda
                                @if ($sort === 'title')
                                    <span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </button>
                        </th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Ditugaskan</th>
                        <th class="py-3.5 pl-5 pr-6 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($records as $agenda)
                        @php
                            $relatedUrl = $agenda->relatedUrl();
                            $canComplete = auth()->user() !== null && $agenda->canBeCompletedBy(auth()->user());
                        @endphp
                        <tr wire:key="agenda-{{ $agenda->getKey() }}" class="transition hover:bg-slate-50/60">
                            <td class="whitespace-nowrap py-4 pl-6 pr-5 align-top">
                                <p class="font-medium text-slate-900">{{ $agenda->start_date->translatedFormat('d M Y') }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-400">
                                    {{ $agenda->start_time_label ?? 'Sepanjang hari' }}@if ($agenda->end_time_label) – {{ $agenda->end_time_label }}@endif
                                </p>
                                @if ($agenda->end_date && ! $agenda->end_date->equalTo($agenda->start_date))
                                    <p class="mt-0.5 text-[11px] text-slate-400">s.d. {{ $agenda->end_date->translatedFormat('d M Y') }}</p>
                                @endif
                            </td>
                            <td class="max-w-sm px-5 py-4 align-top">
                                <p class="font-medium text-slate-900">{{ $agenda->title }}</p>
                                @if ($agenda->description)
                                    <p class="mt-0.5 line-clamp-2 text-xs leading-relaxed text-slate-500">{{ $agenda->description }}</p>
                                @endif
                                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-400">
                                    @if ($agenda->location)
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                            {{ $agenda->location }}
                                        </span>
                                    @endif
                                    @if ($agenda->pic)
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                            {{ $agenda->pic }}
                                        </span>
                                    @endif
                                </div>
                                @if ($agenda->related_label)
                                    @if ($relatedUrl)
                                        <a href="{{ $relatedUrl }}" wire:navigate class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700 hover:bg-blue-100">
                                            Dari {{ $agenda->related_label }}
                                        </a>
                                    @else
                                        <span class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700">Dari {{ $agenda->related_label }}</span>
                                    @endif
                                @endif
                                @if ($agenda->is_recurring)
                                    <span class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-semibold text-indigo-700" title="{{ $agenda->recurrence_parent_id ? 'Bagian dari agenda berulang' : $agenda->recurrence_summary }}">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                                        {{ $agenda->recurrence_parent_id ? 'Seri berulang' : $agenda->recurrence_label }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 align-top">
                                <x-agenda-category-badge :category="$agenda->category" />
                            </td>
                            <td class="px-5 py-4 align-top">
                                <x-agenda-status-badge :status="$agenda->status" />
                                @if ($agenda->priority === 'urgent' || $agenda->priority === 'high')
                                    <p class="mt-1.5 text-[10px] font-semibold uppercase tracking-wide {{ $agenda->priority === 'urgent' ? 'text-rose-600' : 'text-amber-600' }}">
                                        Prioritas {{ $agenda->priority_label }}
                                    </p>
                                @endif
                            </td>
                            <td class="max-w-[14rem] px-5 py-4 align-top">
                                <x-agenda-assignees :assignees="$agenda->assignees" :limit="2" />
                            </td>
                            <td class="whitespace-nowrap py-4 pl-5 pr-6 text-right align-top">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($canComplete)
                                        @if ($agenda->status !== \App\Models\Agenda::STATUS_COMPLETED)
                                            <button type="button" wire:click="complete('{{ $agenda->getKey() }}')" title="Tandai selesai" aria-label="Tandai selesai" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            </button>
                                        @else
                                            <button type="button" wire:click="reopen('{{ $agenda->getKey() }}')" title="Buka kembali" aria-label="Buka kembali" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>
                                            </button>
                                        @endif
                                    @endif
                                    @if ($canManage)
                                        <a href="{{ route('app.agenda.edit', $agenda) }}" wire:navigate title="Edit" aria-label="Edit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </a>
                                    @endif
                                    @if ($canDelete)
                                        <button type="button" wire:click="delete('{{ $agenda->getKey() }}')" wire:confirm="{{ $agenda->recurrence !== \App\Models\Agenda::RECURRENCE_NONE ? 'Hapus seluruh rangkaian agenda berulang ini?' : 'Hapus agenda ini?' }}" title="Hapus" aria-label="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                </div>
                                <p class="mt-3 text-sm font-medium text-slate-900">Belum ada agenda pada filter ini</p>
                                <p class="mt-1 text-xs text-slate-500">Ubah periode atau tambahkan agenda baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-table-pagination :paginator="$records" />
    </div>
</div>
