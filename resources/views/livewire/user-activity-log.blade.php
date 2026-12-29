<div class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Aktivitas Saya</h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-500">Jejak aktivitas akun {{ auth()->user()?->name }}. Hanya menampilkan aktivitas milik Anda.</p>
        </div>
        @if ($searched)
            <a href="{{ route('export.activity-log', ['start_date' => $start_date, 'end_date' => $end_date]) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5z"/></svg>
                Cetak PDF
            </a>
        @endif
    </div>

    <form wire:submit="search" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="min-w-0 sm:col-span-2">
                <label for="activity-search" class="mb-1.5 block text-xs font-semibold text-slate-600">Cari</label>
                <input id="activity-search" type="search" wire:model.live.debounce.300ms="q" placeholder="Deskripsi, subjek, atau event…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="min-w-0">
                <label for="activity-log" class="mb-1.5 block text-xs font-semibold text-slate-600">Jenis Log</label>
                <select id="activity-log" wire:model.live="log" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    @foreach ($logNames as $name)
                        <option value="{{ $name }}">{{ ucwords($name) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-0">
                <label for="activity-event" class="mb-1.5 block text-xs font-semibold text-slate-600">Event</label>
                <select id="activity-event" wire:model.live="event" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    @foreach ($events as $name)
                        <option value="{{ $name }}">{{ ucwords($name) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-0 sm:col-span-2">
                <label for="activity-subject" class="mb-1.5 block text-xs font-semibold text-slate-600">Subjek</label>
                <select id="activity-subject" wire:model.live="subject" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua subjek</option>
                    @foreach ($subjects as $type)
                        <option value="{{ $type }}">{{ \Illuminate\Support\Str::headline(class_basename($type)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-0">
                <label for="activity-start-date" class="mb-1.5 block text-xs font-semibold text-slate-600">Dari Tanggal</label>
                <input id="activity-start-date" type="date" wire:model="start_date" max="{{ \App\Support\Wib::now()->toDateString() }}" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                @error('start_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div class="min-w-0">
                <label for="activity-end-date" class="mb-1.5 block text-xs font-semibold text-slate-600">Sampai Tanggal</label>
                <input id="activity-end-date" type="date" wire:model="end_date" max="{{ \App\Support\Wib::now()->toDateString() }}" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                @error('end_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-4">
            <p class="text-xs text-slate-500">Pilih rentang tanggal, lalu klik Tampilkan. Filter lain langsung diterapkan.</p>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" wire:click="resetFilters" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                    Reset Filter
                </button>
                <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    Tampilkan
                </button>
            </div>
        </div>
    </form>

    @if (! $searched)
        <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm">
            <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="mt-3 text-sm font-medium text-slate-900">Pilih rentang tanggal</p>
            <p class="mt-1 text-xs text-slate-500">Aktivitas Anda akan muncul setelah memilih rentang tanggal dan menekan Tampilkan.</p>
        </div>
    @else
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-2 border-b border-slate-100 px-4 py-3 sm:px-5">
                <p class="text-sm font-semibold text-slate-900">Riwayat Aktivitas</p>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                    <p class="text-xs text-slate-500">
                        {{ number_format($activities->total(), 0, ',', '.') }} aktivitas
                        <span aria-hidden="true">·</span>
                        {{ \Illuminate\Support\Carbon::parse($start_date)->format('d/m/Y') }} sampai {{ \Illuminate\Support\Carbon::parse($end_date)->format('d/m/Y') }}
                    </p>
                    <label for="activity-per-page" class="flex items-center gap-1.5 text-xs text-slate-500">
                        Baris
                        <select id="activity-per-page" wire:model.live="perPage" class="rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @foreach ($perPageOptions as $option)
                                <option value="{{ $option }}" @selected((int) $perPage === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </div>

            <div class="hidden md:block">
                <div class="table-scroll relative w-full">
                    <table class="w-full min-w-[720px] table-fixed text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <tr>
                                <th scope="col" class="w-[150px] px-5 py-3">Waktu</th>
                                <th scope="col" class="w-[132px] px-4 py-3">Event</th>
                                <th scope="col" class="px-4 py-3">Deskripsi</th>
                                <th scope="col" class="w-[170px] px-5 py-3">Subjek</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($activities as $activity)
                                @php $activityTime = $activity->created_at?->copy()->timezone(\App\Support\Wib::TIMEZONE); @endphp
                                <tr wire:key="user-activity-{{ $activity->id }}" class="align-top transition hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5">
                                        <p class="whitespace-nowrap text-xs font-semibold tabular-nums text-slate-700">{{ $activityTime?->format('d/m/Y') ?? '-' }}</p>
                                        <p class="mt-0.5 text-xs tabular-nums text-slate-500">{{ $activityTime?->format('H:i') ?? '-' }} WIB</p>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold ring-1 ring-inset {{ \App\Livewire\UserActivityLog::eventTone($activity->event) }}">
                                            {{ \App\Livewire\UserActivityLog::eventLabel($activity->event) }}
                                        </span>
                                    </td>
                                    <td class="break-words px-4 py-3.5 text-sm leading-relaxed text-slate-800">{{ \App\Livewire\UserActivityLog::descriptionLabel($activity) }}</td>
                                    <td class="px-5 py-3.5">
                                        @if ($activity->subject_type)
                                            <span class="inline-flex max-w-full truncate rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600" title="{{ $activity->subject_type }}">
                                                {{ \Illuminate\Support\Str::headline(class_basename($activity->subject_type)) }}
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-14 text-center">
                                        <p class="text-sm font-medium text-slate-900">Tidak ada aktivitas</p>
                                        <p class="mt-1 text-xs text-slate-500">Coba perluas rentang tanggal untuk melihat aktivitas lainnya.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="divide-y divide-slate-100 md:hidden">
                @forelse ($activities as $activity)
                    @php $activityTime = $activity->created_at?->copy()->timezone(\App\Support\Wib::TIMEZONE); @endphp
                    <article wire:key="user-activity-mobile-{{ $activity->id }}" class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold ring-1 ring-inset {{ \App\Livewire\UserActivityLog::eventTone($activity->event) }}">
                                {{ \App\Livewire\UserActivityLog::eventLabel($activity->event) }}
                            </span>
                            <time class="shrink-0 whitespace-nowrap text-xs tabular-nums text-slate-500">{{ $activityTime?->format('d/m/Y H:i') ?? '-' }} WIB</time>
                        </div>
                        <p class="mt-2 break-words text-sm leading-relaxed text-slate-800">{{ \App\Livewire\UserActivityLog::descriptionLabel($activity) }}</p>
                        @if ($activity->subject_type)
                            <p class="mt-2">
                                <span class="inline-flex max-w-full truncate rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">{{ \Illuminate\Support\Str::headline(class_basename($activity->subject_type)) }}</span>
                            </p>
                        @endif
                    </article>
                @empty
                    <div class="px-6 py-14 text-center">
                        <p class="text-sm font-medium text-slate-900">Tidak ada aktivitas</p>
                        <p class="mt-1 text-xs text-slate-500">Coba perluas rentang tanggal untuk melihat aktivitas lainnya.</p>
                    </div>
                @endforelse
            </div>

            @if ($activities->hasPages())
                <x-table-pagination :paginator="$activities" />
            @elseif ($activities->isNotEmpty())
                <div class="border-t border-slate-100 px-4 py-3 text-xs text-slate-500 sm:px-5">
                    Menampilkan <span class="font-semibold text-slate-700">{{ $activities->count() }}</span> dari <span class="font-semibold text-slate-700">{{ $activities->total() }}</span> aktivitas
                </div>
            @endif
        </div>
    @endif
</div>
