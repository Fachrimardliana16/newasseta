<div class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Agenda &amp; Kegiatan</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">
                Agenda, kegiatan, pengingat pajak, dan jadwal RKA.
            </p>
            @unless (auth()->user()?->isAgendaManager())
                <p class="mt-1 text-xs font-medium text-blue-700">Menampilkan agenda yang ditugaskan kepada Anda.</p>
            @endunless
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <p class="mr-1 text-xs text-slate-500">{{ number_format($monthAgendaCount, 0, ',', '.') }} agenda bulan ini</p>
            <button
                type="button"
                wire:click="toggleFilters"
                aria-expanded="{{ $showFilters ? 'true' : 'false' }}"
                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/></svg>
                Filter
                @if ($activeFilterCount > 0)
                    <span class="rounded-full bg-blue-900 px-1.5 py-0.5 text-xs font-semibold leading-none text-white">{{ $activeFilterCount }}</span>
                @endif
                <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5 text-slate-500 transition {{ $showFilters ? 'rotate-180' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
            </button>
            @if ($canCreate)
                <a href="{{ route('app.agenda.create') }}" wire:navigate class="hide-mobile-create rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">
                    Tambah Data
                </a>
            @endif
        </div>
    </div>

    @if ($showFilters)
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid gap-3 sm:grid-cols-2 {{ $assigneeOptions->isNotEmpty() ? 'xl:grid-cols-[minmax(0,1.6fr)_repeat(3,minmax(0,1fr))_auto]' : 'xl:grid-cols-[minmax(0,1.6fr)_repeat(2,minmax(0,1fr))_auto]' }}">
                <div>
                    <label for="agenda-search" class="block text-xs font-medium text-slate-500">Cari</label>
                    <div class="relative mt-1">
                        <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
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

                @if ($assigneeOptions->isNotEmpty())
                    <div>
                        <label for="agenda-assignee" class="block text-xs font-medium text-slate-500">Ditugaskan</label>
                        <select id="agenda-assignee" wire:model.live="assignee" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Semua staff</option>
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
    @endif

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">
            {{ $flashMessage }}
        </div>
    @endif

    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <button
            type="button"
            wire:click="openDay('{{ $today }}')"
            class="rounded-2xl border bg-white p-4 text-left shadow-sm transition hover:border-blue-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40 sm:p-5 {{ $selectedDate === $today ? 'border-blue-300 ring-1 ring-blue-200' : 'border-slate-200' }}"
        >
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Agenda Hari Ini</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900 sm:text-3xl">{{ number_format($summary['today'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $summary['today_pending'] }} belum · {{ $summary['today_completed'] }} selesai</p>
        </button>

        <button
            type="button"
            wire:click="openUpcoming"
            class="rounded-2xl border bg-white p-4 text-left shadow-sm transition hover:border-blue-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/40 sm:p-5 {{ $quickList === 'upcoming' ? 'border-blue-300 ring-1 ring-blue-200' : 'border-slate-200' }}"
        >
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">7 Hari ke Depan</p>
            <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900 sm:text-3xl">{{ number_format($summary['upcoming'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">Agenda terjadwal</p>
        </button>

        <button
            type="button"
            wire:click="openOverdue"
            class="rounded-2xl border bg-white p-4 text-left shadow-sm transition hover:border-rose-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40 sm:p-5 {{ $quickList === 'overdue' ? 'border-rose-300 ring-1 ring-rose-200' : 'border-slate-200' }}"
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
                <p class="mt-2 text-lg font-semibold tabular-nums text-emerald-700">
                    {{ $nextRealization->start_date->format('d') }} {{ $monthNames[$nextRealization->start_date->month] }} {{ $nextRealization->start_date->year }}
                </p>
                <p class="mt-1 truncate text-xs text-slate-500" title="{{ $nextRealization->title }}">{{ $nextRealization->title }}</p>
            @else
                <p class="mt-2 text-lg font-semibold text-slate-500">Belum terjadwal</p>
                <p class="mt-1 text-xs text-slate-500">Jadwalkan realisasi RKA pada agenda.</p>
            @endif
        </button>
    </div>


    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-3">
            <div class="flex items-center gap-1.5">
                <button type="button" wire:click="previousMonth" aria-label="Bulan sebelumnya" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:bg-slate-50 hover:text-slate-900">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" wire:click="nextMonth" aria-label="Bulan berikutnya" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:bg-slate-50 hover:text-slate-900">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
                <h2 class="ml-1 text-sm font-semibold text-slate-900">{{ $monthLabel }}</h2>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="currentMonth" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Bulan Ini</button>
            </div>
        </div>

        <div class="grid grid-cols-7 border-slate-200 bg-slate-50/80">
            @foreach ($weekdayLabels as $label)
                <div class="border-r border-slate-200 px-1 py-2 text-center text-xs font-semibold uppercase tracking-wide text-slate-500 last:border-r-0">{{ $label }}</div>
            @endforeach
        </div>

        @foreach ($weeks as $week)
            <div class="grid grid-cols-7 border-t border-slate-200">
                @foreach ($week as $day)
                    <button
                        type="button"
                        wire:key="day-{{ $day['date']->toDateString() }}"
                        wire:click="openDay('{{ $day['date']->toDateString() }}')"
                        aria-label="{{ $day['date']->format('d/m/Y') }} — {{ $day['events']->count() }} agenda"
                        class="relative flex min-h-20 flex-col border-r border-slate-100 p-1.5 text-left transition last:border-r-0 sm:min-h-28 sm:p-2 {{ $day['in_month'] ? 'bg-white hover:bg-slate-50' : 'bg-slate-50/60 hover:bg-slate-100/60' }}"
                    >
                        <div class="flex items-center justify-between gap-1">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full text-xs font-semibold {{ $day['is_today'] ? 'bg-blue-900 text-white' : ($day['in_month'] ? 'text-slate-700' : 'text-slate-500') }}">
                                {{ $day['date']->day }}
                            </span>
                            @if ($day['events']->isNotEmpty())
                                <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-xs font-semibold text-slate-500">{{ $day['events']->count() }}</span>
                            @endif
                        </div>

                        <div class="mt-1 flex flex-wrap gap-1 sm:hidden">
                            @foreach ($day['events']->take(4) as $agenda)
                                @php
                                    $dot = match ($agenda->status) {
                                        \App\Models\Agenda::STATUS_COMPLETED => 'bg-emerald-500',
                                        \App\Models\Agenda::STATUS_CANCELLED => 'bg-slate-300',
                                        default => 'bg-rose-500',
                                    };
                                @endphp
                                <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
                            @endforeach
                            @if ($day['events']->count() > 4)
                                <span class="text-xs font-semibold text-slate-500">+{{ $day['events']->count() - 4 }}</span>
                            @endif
                        </div>

                        <div class="mt-1 hidden space-y-1 sm:block">
                            @foreach ($day['events']->take(2) as $agenda)
                                @php
                                    $tone = match ($agenda->status) {
                                        \App\Models\Agenda::STATUS_COMPLETED => 'bg-emerald-50 text-emerald-700',
                                        \App\Models\Agenda::STATUS_CANCELLED => 'bg-slate-100 text-slate-500 line-through',
                                        default => 'bg-rose-50 text-rose-700',
                                    };
                                @endphp
                                <span class="block truncate rounded-md px-1.5 py-0.5 text-xs font-medium {{ $tone }}">
                                    @if ($agenda->start_time_label)
                                        <span class="tabular-nums">{{ $agenda->start_time_label }}</span>
                                    @endif
                                    {{ $agenda->title }}
                                </span>
                            @endforeach
                            @if ($day['events']->count() > 2)
                                <span class="block px-1 text-xs font-medium text-slate-500">+{{ $day['events']->count() - 2 }} agenda lagi</span>
                            @endif
                        </div>
                    </button>
                @endforeach
            </div>
        @endforeach

        <div class="border-t border-slate-100 px-4 py-2.5 text-xs text-slate-500">
            Klik tanggal untuk melihat rincian agenda.
            @if ($monthAgendaCount === 0)
                <span class="font-medium text-slate-500">Tidak ada agenda pada bulan ini.</span>
            @endif
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-4 py-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Agenda Bulan Ini</h2>
                <p class="text-xs text-slate-500">{{ $monthLabel }} · {{ number_format($monthAgendaCount, 0, ',', '.') }} agenda</p>
            </div>
        </div>

        @if ($monthList->isEmpty())
            <p class="px-4 py-8 text-center text-xs text-slate-500">Belum ada agenda bulan ini.</p>
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($monthList as $agenda)
                    <button
                        type="button"
                        wire:key="month-agenda-{{ $agenda->getKey() }}"
                        wire:click="openDay('{{ $agenda->start_date->toDateString() }}')"
                        class="flex w-full items-start gap-3 px-4 py-3 text-left transition hover:bg-slate-50"
                    >
                        <span class="w-11 shrink-0 rounded-lg bg-slate-50 px-1 py-1.5 text-center">
                            <span class="block text-sm font-semibold tabular-nums text-slate-800">{{ $agenda->start_date->format('d') }}</span>
                            <span class="block text-xs font-medium uppercase tracking-wide text-slate-500">{{ substr($monthNames[$agenda->start_date->month], 0, 3) }}</span>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="flex flex-wrap items-center gap-1.5">
                                <span class="text-sm font-medium text-slate-900">{{ $agenda->title }}</span>
                                <x-agenda-category-badge :category="$agenda->category" />
                            </span>
                            <span class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500">
                                <span>{{ $agenda->start_time_label ?? 'Sepanjang hari' }}@if ($agenda->end_time_label) – {{ $agenda->end_time_label }}@endif</span>
                                @if ($agenda->location)
                                    <span>· {{ $agenda->location }}</span>
                                @endif
                                <x-agenda-assignees :assignees="$agenda->assignees" :limit="2" />
                            </span>
                        </span>
                        <x-agenda-status-badge :status="$agenda->status" class="shrink-0" />
                    </button>
                @endforeach
            </div>
        @endif
    </section>

    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/40 backdrop-blur-sm sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="agenda-modal-title" wire:click.self="closeModal">
            <div class="max-h-[85dvh] w-full max-w-lg overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="min-w-0">
                        <h2 id="agenda-modal-title" class="text-sm font-semibold text-slate-900">{{ $modalTitle }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $modalAgendas->count() }} agenda</p>
                    </div>
                    <button type="button" wire:click="closeModal" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="max-h-[65dvh] space-y-2 overflow-y-auto p-4">
                    @forelse ($modalAgendas as $agenda)
                        @php
                            $relatedUrl = $agenda->relatedUrl();
                            $canComplete = auth()->user() !== null && $agenda->canBeCompletedBy(auth()->user());
                            $statusCard = match ($agenda->status) {
                                \App\Models\Agenda::STATUS_COMPLETED => 'border-emerald-200 bg-emerald-50/50',
                                \App\Models\Agenda::STATUS_CANCELLED => 'border-slate-200 bg-slate-50',
                                default => 'border-rose-200 bg-rose-50/50',
                            };
                        @endphp
                        <article wire:key="modal-agenda-{{ $agenda->getKey() }}" class="rounded-xl border p-3 {{ $statusCard }}">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-slate-900">{{ $agenda->title }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ $agenda->start_time_label ?? 'Sepanjang hari' }}@if ($agenda->end_time_label) – {{ $agenda->end_time_label }}@endif
                                        · {{ $agenda->start_date->format('d') }} {{ $monthNames[$agenda->start_date->month] }} {{ $agenda->start_date->year }}
                                        @if ($agenda->end_date && ! $agenda->end_date->equalTo($agenda->start_date))
                                            – {{ $agenda->end_date->format('d') }} {{ $monthNames[$agenda->end_date->month] }} {{ $agenda->end_date->year }}
                                        @endif
                                    </p>
                                </div>
                                <x-agenda-status-badge :status="$agenda->status" class="shrink-0" />
                            </div>

                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                <x-agenda-category-badge :category="$agenda->category" />
                                <x-agenda-assignees :assignees="$agenda->assignees" :limit="2" />
                                @if ($agenda->related_label)
                                    @if ($relatedUrl)
                                        <a href="{{ $relatedUrl }}" wire:navigate class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">Dari {{ $agenda->related_label }}</a>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700">Dari {{ $agenda->related_label }}</span>
                                    @endif
                                @endif
                            </div>

                            @if ($agenda->location || $agenda->pic)
                                <p class="mt-1.5 text-xs text-slate-500">
                                    @if ($agenda->location) {{ $agenda->location }} @endif
                                    @if ($agenda->location && $agenda->pic) · @endif
                                    @if ($agenda->pic) PIC {{ $agenda->pic }} @endif
                                </p>
                            @endif

                            @if ($agenda->status === \App\Models\Agenda::STATUS_COMPLETED && ($agenda->completion_notes || $agenda->completion_photo_url))
                                <div class="mt-2 rounded-lg border border-emerald-200 bg-white p-2.5">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Bukti Penyelesaian</p>
                                    @if ($agenda->completion_notes)
                                        <p class="mt-1 whitespace-pre-line text-xs leading-relaxed text-slate-700">{{ $agenda->completion_notes }}</p>
                                    @endif
                                    @if ($agenda->completion_photo_url)
                                        <a href="{{ $agenda->completion_photo_url }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white p-1.5">
                                            <img src="{{ $agenda->completion_photo_url }}" alt="Foto penyelesaian {{ $agenda->title }}" class="h-14 w-14 rounded object-cover">
                                            <span class="text-xs font-semibold text-blue-700">Lihat foto</span>
                                        </a>
                                    @endif
                                    @if ($agenda->completed_at)
                                        <p class="mt-1.5 text-xs text-slate-500">Diselesaikan {{ $agenda->completed_at->format('d/m/Y H:i') }} WIB</p>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-2 flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-2">
                                @if ($canComplete && $agenda->status !== \App\Models\Agenda::STATUS_COMPLETED)
                                    <button type="button" wire:click="openCompletion('{{ $agenda->getKey() }}')" class="rounded-lg border border-emerald-200 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50">Tandai Selesai</button>
                                @endif
                                @if ($canManage && $agenda->status === \App\Models\Agenda::STATUS_COMPLETED)
                                    <button type="button" wire:click="reopen('{{ $agenda->getKey() }}')" wire:confirm="Buka kembali agenda ini? Bukti penyelesaian yang tersimpan akan dihapus." class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Buka Kembali</button>
                                @endif
                                @if ($canManage)
                                    <button type="button" wire:click="openShare('{{ $agenda->getKey() }}')" class="rounded-lg border border-blue-200 px-2.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-50">Bagikan</button>
                                @endif
                                @if ($canManage)
                                    <a href="{{ route('app.agenda.edit', $agenda) }}" wire:navigate class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Edit</a>
                                @endif
                                @if ($canDelete)
                                    <button type="button" wire:click="delete('{{ $agenda->getKey() }}')" wire:confirm="{{ $agenda->recurrence !== \App\Models\Agenda::RECURRENCE_NONE ? 'Hapus seluruh rangkaian agenda berulang ini?' : 'Hapus agenda ini?' }}" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">Hapus</button>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="px-4 py-10 text-center">
                            <p class="text-sm font-medium text-slate-700">Tidak ada agenda</p>
                            <p class="mt-1 text-xs text-slate-500">Belum ada agenda pada tanggal atau filter ini.</p>
                            @if ($canCreate)
                                <a href="{{ route('app.agenda.create', $selectedDate !== '' ? ['date' => $selectedDate] : []) }}" wire:navigate class="mt-3 inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-800">
                                    Tambah Data
                                </a>
                            @endif
                        </div>
                    @endforelse

                </div>
            </div>
        </div>
    @endif

    @if ($completionOpen && $completionAgenda)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/40 backdrop-blur-sm sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="completion-modal-title" wire:click.self="cancelCompletion">
            <div class="max-h-[90dvh] w-full max-w-md overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="min-w-0">
                        <h2 id="completion-modal-title" class="text-sm font-semibold text-slate-900">Selesaikan Agenda</h2>
                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $completionAgenda->title }}</p>
                        <p class="mt-0.5 text-xs text-slate-500">
                            {{ $completionAgenda->start_date->format('d') }} {{ $monthNames[$completionAgenda->start_date->month] }} {{ $completionAgenda->start_date->year }}
                            · {{ $completionAgenda->start_time_label ?? 'Sepanjang hari' }}
                        </p>
                    </div>
                    <button type="button" wire:click="cancelCompletion" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="submitCompletion" class="max-h-[75dvh] space-y-4 overflow-y-auto p-4">
                    <div>
                        <label for="completion-notes" class="block text-xs font-medium text-slate-600">Data / Catatan Penyelesaian <span class="text-rose-600">*</span></label>
                        <textarea id="completion-notes" rows="3" wire:model="completionNotes" maxlength="2000" placeholder="Jelaskan hasil pelaksanaan agenda…" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                        <p class="mt-1 text-xs text-slate-500">Minimal 10 karakter.</p>
                        @error('completionNotes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <p class="block text-xs font-medium text-slate-600">Foto Pendukung <span class="text-rose-600">*</span></p>
                        <p class="mt-0.5 text-xs text-slate-500">Unggah foto sebagai bukti agenda sudah dikerjakan. Foto dikompres otomatis saat disimpan.</p>

                        @if ($completionPhoto)
                            <div class="mt-2 flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2">
                                @if ($completionPhoto->isPreviewable())
                                    <img src="{{ $completionPhoto->temporaryUrl() }}" alt="Pratinjau foto pendukung" class="h-16 w-16 rounded-lg object-cover">
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-medium text-slate-700">{{ $completionPhoto->getClientOriginalName() }}</p>
                                    <p class="text-xs text-slate-500">Siap diunggah</p>
                                </div>
                                <button type="button" wire:click="$set('completionPhoto', null)" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus foto">×</button>
                            </div>
                        @endif

                        <div class="mt-2 grid grid-cols-2 gap-2">
                            <label class="flex cursor-pointer items-center justify-center rounded-xl border border-slate-200 px-3 py-2.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                                Unggah
                                <input type="file" wire:model="completionPhoto" accept="image/jpeg,image/png,image/webp" class="sr-only">
                            </label>
                            <label class="flex cursor-pointer items-center justify-center rounded-xl border border-blue-200 bg-blue-50 px-3 py-2.5 text-xs font-semibold text-blue-800 transition hover:bg-blue-100">
                                Kamera
                                <input type="file" wire:model="completionPhoto" accept="image/*" capture="environment" class="sr-only">
                            </label>
                        </div>
                        <div wire:loading wire:target="completionPhoto" class="mt-1 text-xs text-blue-700">Mengunggah…</div>
                        @error('completionPhoto') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" wire:click="cancelCompletion" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="submitCompletion" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-800 disabled:opacity-60">Simpan &amp; Selesaikan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($shareOpen && $shareAgenda)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/40 backdrop-blur-sm sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="share-modal-title" wire:click.self="closeShare">
            <div class="w-full max-w-md overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="min-w-0">
                        <h2 id="share-modal-title" class="text-sm font-semibold text-slate-900">Bagikan Agenda</h2>
                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $shareAgenda->title }}</p>
                    </div>
                    <button type="button" wire:click="closeShare" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div
                    class="space-y-3 p-4"
                    x-data="{
                        copied: false,
                        copy() {
                            const input = this.$refs.shareUrl;
                            const done = () => {
                                this.copied = true;
                                setTimeout(() => { this.copied = false; }, 2000);
                            };

                            input.focus();
                            input.select();
                            input.setSelectionRange(0, input.value.length);

                            if (navigator.clipboard && window.isSecureContext) {
                                navigator.clipboard.writeText(input.value).then(done).catch(() => {
                                    document.execCommand('copy');
                                    done();
                                });
                            } else {
                                document.execCommand('copy');
                                done();
                            }
                        }
                    }"
                >
                    <p class="text-xs leading-relaxed text-slate-500">Siapa pun yang memiliki tautan ini dapat melihat agenda tanpa perlu masuk. Bukti penyelesaian dan data penugasan tidak ditampilkan.</p>

                    <div class="flex gap-2">
                        <input x-ref="shareUrl" type="text" readonly value="{{ $shareUrl }}" class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <button type="button" @click="copy()" class="shrink-0 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-800 transition hover:bg-blue-100" x-text="copied ? 'Tersalin' : 'Salin'">Salin</button>
                    </div>

                    <a href="{{ $shareUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 hover:text-blue-900">Buka halaman publik</a>

                    <p class="text-xs leading-relaxed text-slate-500">Tautan ini bersifat rahasia. Cabut kapan saja agar tidak bisa diakses lagi.</p>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 p-4">
                    <button type="button" wire:click="revokeShare" wire:confirm="Cabut tautan publik agenda ini? Tautan lama tidak akan bisa dibuka lagi." class="rounded-xl border border-rose-200 px-4 py-2 text-sm font-medium text-rose-600 transition hover:bg-rose-50">Cabut Tautan</button>
                    <button type="button" wire:click="closeShare" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>
