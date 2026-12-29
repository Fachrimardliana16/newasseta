<div class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Aktivitas Saya</h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-500">Jejak aktivitas akun {{ auth()->user()?->name }} — hanya menampilkan aktivitas milik Anda.</p>
        </div>
        @if ($searched)
            <a href="{{ route('export.activity-log', ['start_date' => $start_date, 'end_date' => $end_date]) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5z"/></svg>
                Cetak PDF
            </a>
        @endif
    </div>

    <form wire:submit="search" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex flex-wrap items-end gap-3">
            <div class="min-w-0 flex-1 sm:max-w-[11rem]">
                <label for="activity-start-date" class="mb-1.5 block text-xs font-semibold text-slate-600">Dari Tanggal</label>
                <input id="activity-start-date" type="date" wire:model="start_date" max="{{ \App\Support\Wib::now()->toDateString() }}" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                @error('start_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div class="min-w-0 flex-1 sm:max-w-[11rem]">
                <label for="activity-end-date" class="mb-1.5 block text-xs font-semibold text-slate-600">Sampai Tanggal</label>
                <input id="activity-end-date" type="date" wire:model="end_date" max="{{ \App\Support\Wib::now()->toDateString() }}" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                @error('end_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                Tampilkan
            </button>
        </div>
        <p class="mt-2 text-xs text-slate-500">Pilih rentang tanggal terlebih dahulu untuk menampilkan aktivitas Anda.</p>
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
            <div class="table-scroll relative w-full">
                <table class="w-full min-w-[560px] table-fixed divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50/90 text-left text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">
                        <tr>
                            <th scope="col" class="w-[92px] py-3 pl-4 pr-2 sm:pl-5 sm:pr-3">Waktu</th>
                            <th scope="col" class="w-[96px] px-2 py-3 sm:px-3">Event</th>
                            <th scope="col" class="px-2 py-3 sm:px-3">Deskripsi</th>
                            <th scope="col" class="w-[104px] px-2 py-3 pr-4 sm:px-3 sm:pr-5">Subjek</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($activities as $activity)
                            <tr wire:key="user-activity-{{ $activity->id }}" class="transition hover:bg-slate-50/70">
                                <td class="py-3 pl-4 pr-2 text-xs tabular-nums text-slate-600 sm:pl-5 sm:pr-3">{{ $activity->created_at?->copy()->timezone(\App\Support\Wib::TIMEZONE)->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="px-2 py-3 text-xs font-medium text-slate-700 sm:px-3">{{ \App\Livewire\UserActivityLog::eventLabel($activity->event) }}</td>
                                <td class="px-2 py-3 text-slate-700 sm:px-3">{{ \App\Livewire\UserActivityLog::descriptionLabel($activity) }}</td>
                                <td class="truncate px-2 py-3 pr-4 text-xs text-slate-500 sm:px-3 sm:pr-5">{{ $activity->subject_type ? class_basename($activity->subject_type) : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-14 text-center">
                                    <p class="text-sm font-medium text-slate-900">Tidak ada aktivitas</p>
                                    <p class="mt-1 text-xs text-slate-500">Belum ada aktivitas pada rentang tanggal tersebut.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($activities->hasPages())
                <x-table-pagination :paginator="$activities" />
            @endif
        </div>
    @endif
</div>
