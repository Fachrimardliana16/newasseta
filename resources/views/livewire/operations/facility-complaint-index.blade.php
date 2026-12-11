@php
    $statusMeta = [
        'pending' => ['label' => 'Menunggu', 'classes' => 'bg-amber-50 text-amber-700 ring-amber-200'],
        'in_progress' => ['label' => 'Dikerjakan', 'classes' => 'bg-blue-50 text-blue-700 ring-blue-200'],
        'completed' => ['label' => 'Selesai', 'classes' => 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
    ];
@endphp

<div class="mx-auto max-w-[1400px] space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="flex min-w-0 items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-700 text-white shadow-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
            </span>
            <div class="min-w-0">
                <a href="{{ route('app.ob-reports') }}" wire:navigate class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-800">
                    <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Kembali ke Laporan Facility Care
                </a>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Pengaduan Fasilitas</h1>
                <p class="hidden mt-0.5 text-sm text-slate-500 sm:block">Catat kerusakan atau keluhan fasilitas.</p>
            </div>
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</div>
    @endif

    <div class="grid gap-5 xl:grid-cols-[minmax(0,420px)_minmax(0,1fr)] xl:items-start">
        <section class="xl:sticky xl:top-24">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">Form Pengaduan</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Contoh: WC mampet, pintu rusak, AC tidak dingin, atau fasilitas lain.</p>
                </div>

                <form wire:submit="save" class="space-y-4 px-5 py-5">
                    <div>
                        <label for="complaint-location" class="mb-1.5 block text-sm font-medium text-slate-700">Lokasi <span class="text-rose-600">*</span></label>
                        <input id="complaint-location" type="text" wire:model="form.location" placeholder="Contoh: Gedung A, lantai 2, ruang rapat" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20">
                        @error('form.location') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="complaint-category" class="mb-1.5 block text-sm font-medium text-slate-700">Kategori <span class="text-rose-600">*</span></label>
                        <select id="complaint-category" wire:model="form.category" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20">
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('form.category') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="complaint-title" class="mb-1.5 block text-sm font-medium text-slate-700">Judul Pengaduan <span class="text-rose-600">*</span></label>
                        <input id="complaint-title" type="text" wire:model="form.task" placeholder="Contoh: Pintu ruang rapat rusak" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20">
                        @error('form.task') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="complaint-description" class="mb-1.5 block text-sm font-medium text-slate-700">Keterangan</label>
                        <textarea id="complaint-description" rows="4" wire:model="form.description" placeholder="Jelaskan kondisi dan dampaknya…" class="block w-full resize-y rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20"></textarea>
                        @error('form.description') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="complaint-photo" class="mb-1.5 block text-sm font-medium text-slate-700">Foto Kondisi</label>
                        @if ($photo)
                            <div class="mb-2 flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-2">
                                <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau foto" class="h-14 w-14 rounded-lg object-cover">
                                <span class="min-w-0 flex-1 truncate text-xs text-slate-600">{{ $photo->getClientOriginalName() }}</span>
                                <button type="button" wire:click="$set('photo', null)" class="rounded-lg p-1.5 text-slate-500 hover:bg-white hover:text-rose-600" aria-label="Hapus foto">
                                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endif
                        <input id="complaint-photo" type="file" wire:model="photo" accept="image/jpeg,image/png,image/webp" class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        <p class="mt-1.5 text-xs text-slate-500">JPG, PNG, atau WebP. Maksimal 4 MB.</p>
                        <div wire:loading wire:target="photo" class="mt-1 text-xs font-medium text-rose-700">Mengunggah…</div>
                        @error('photo') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-600">
                        Pelapor otomatis: <span class="font-semibold text-slate-800">{{ auth()->user()?->name }}</span>
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="resetForm" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Reset</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="save,photo" class="inline-flex items-center gap-1.5 rounded-xl bg-rose-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-800 disabled:cursor-wait disabled:opacity-60">
                            <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="save" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            <span wire:loading.remove wire:target="save">Kirim Pengaduan</span>
                            <span wire:loading wire:target="save">Menyimpan…</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <section class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Daftar Pengaduan</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Klik pengaduan untuk melihat detail dan menugaskan petugas.</p>
                    </div>
                    <a href="{{ route('app.ob-reports', ['type' => 'complaint']) }}" wire:navigate class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Facility Care</a>
                </div>

                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach (['' => 'Semua', 'unassigned' => 'Belum ditugaskan', 'assigned' => 'Sudah ditugaskan'] as $value => $label)
                        <button type="button" wire:click="$set('assignmentFilter', '{{ $value }}')" class="rounded-full px-3 py-1.5 text-[11px] font-semibold transition {{ $assignmentFilter === $value ? 'bg-rose-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">{{ $label }}</button>
                    @endforeach
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentComplaints as $complaint)
                    @php $meta = $statusMeta[$complaint->status] ?? ['label' => $complaint->status, 'classes' => 'bg-slate-100 text-slate-600 ring-slate-200']; @endphp
                    <button type="button" wire:click="openView('{{ $complaint->id }}')" class="flex w-full items-start gap-3 px-5 py-4 text-left transition hover:bg-slate-50/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-rose-500">
                        <span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-700">
                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="truncate text-sm font-semibold text-slate-900">{{ $complaint->task }}</h3>
                                <span class="rounded-full px-1.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $meta['classes'] }}">{{ $meta['label'] }}</span>
                            </div>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $complaint->location }} · {{ $complaint->report_date?->translatedFormat('d M Y') }} · {{ $complaint->officer_name }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">Ditugaskan: {{ $complaint->assignee?->name ?? 'Belum ditugaskan' }}</p>
                            @if ($complaint->category)
                                <p class="mt-1 text-xs font-medium text-rose-700">{{ $categories[$complaint->category] ?? $complaint->category }}</p>
                            @endif
                        </div>
                        <svg class="mt-1 h-4 w-4 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                @empty
                    <div class="px-5 py-12 text-center">
                        <p class="text-sm font-semibold text-slate-700">Belum ada pengaduan</p>
                        <p class="mt-1 text-xs text-slate-500">Pengaduan yang dikirim akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            @if ($recentComplaints->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">
                    <x-table-pagination :paginator="$recentComplaints" />
                </div>
            @endif
        </section>
    </div>

    <div x-data="{ viewOpen: @entangle('viewOpen').live }">
        <x-modal name="viewOpen" title="Detail Pengaduan" max-width="max-w-lg" close-action="$wire.closeView()">
            @if ($viewing)
                @php $viewMeta = $statusMeta[$viewing->status] ?? ['label' => $viewing->status, 'classes' => 'bg-slate-100 text-slate-600 ring-slate-200']; @endphp

                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $viewMeta['classes'] }}">{{ $viewMeta['label'] }}</span>
                        @if ($viewing->category)
                            <span class="rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-200">{{ $categories[$viewing->category] ?? $viewing->category }}</span>
                        @endif
                        @if ($viewing->is_internal_submission)
                            <span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Tautan internal</span>
                        @endif
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold leading-tight text-slate-900">{{ $viewing->task }}</h3>
                        <p class="mt-1 text-xs text-slate-500">Referensi {{ strtoupper(substr((string) $viewing->id, 0, 8)) }}</p>
                    </div>

                    <dl class="grid grid-cols-2 gap-x-3 gap-y-3 rounded-xl bg-slate-50 p-3 text-sm">
                        <div class="min-w-0"><dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Lokasi</dt><dd class="mt-0.5 truncate font-medium text-slate-900">{{ $viewing->location }}</dd></div>
                        <div class="min-w-0"><dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Tanggal</dt><dd class="mt-0.5 font-medium text-slate-900">{{ $viewing->report_date?->translatedFormat('d M Y') }}</dd></div>
                        <div class="min-w-0"><dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Pelapor</dt><dd class="mt-0.5 truncate font-medium text-slate-900">{{ $viewing->officer_name }}</dd></div>
                        <div class="min-w-0"><dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Ditugaskan</dt><dd class="mt-0.5 truncate font-medium text-slate-900">{{ $viewing->assignee?->name ?? 'Belum ditugaskan' }}</dd></div>
                        @if ($viewing->completed_at)
                            <div class="min-w-0"><dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Selesai</dt><dd class="mt-0.5 font-medium text-slate-900">{{ $viewing->completed_at->timezone(\App\Support\Wib::TIMEZONE)->format('d/m/Y H:i') }}</dd></div>
                            <div class="min-w-0"><dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Oleh</dt><dd class="mt-0.5 truncate font-medium text-slate-900">{{ $viewing->completedBy?->name ?? '-' }}</dd></div>
                        @endif
                    </dl>

                    @if ($canAssignComplaints)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                            <label for="view-assignee" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-wide text-slate-500">Tugaskan kepada</label>
                            <div class="flex flex-wrap gap-2">
                                <select id="view-assignee" wire:model="assigneeDraft" class="min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    <option value="">Belum ditugaskan</option>
                                    @foreach ($assigneeOptions as $assignee)
                                        <option value="{{ $assignee->id }}">{{ $assignee->name }} ({{ $assignee->username }})</option>
                                    @endforeach
                                    @if ($viewing->assignee && ! $assigneeOptions->contains('id', $viewing->assigned_to))
                                        <option value="{{ $viewing->assigned_to }}">{{ $viewing->assignee->name }}</option>
                                    @endif
                                </select>
                                <button type="button" wire:click="assignViewed" wire:loading.attr="disabled" wire:target="assignViewed" class="inline-flex min-h-10 items-center justify-center rounded-xl bg-rose-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-rose-800 disabled:cursor-wait disabled:opacity-60">Simpan</button>
                            </div>
                            <p class="mt-1 text-[10px] text-slate-500">Petugas ini akan menerima notifikasi dan agenda, lalu mengerjakannya di Facility Care.</p>
                            @error('assigneeDraft') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @if ($assignMessage)
                                <p class="mt-1 rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-medium text-emerald-700">{{ $assignMessage }}</p>
                            @endif
                        </div>
                    @endif

                    @if ($viewing->description)
                        <div>
                            <p class="text-[10px] font-medium uppercase tracking-wide text-slate-400">Keterangan</p>
                            <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $viewing->description }}</p>
                        </div>
                    @endif

                    @if ($viewing->photo_url)
                        <a href="{{ $viewing->photo_url }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-xl border border-slate-200">
                            <img src="{{ $viewing->photo_url }}" alt="Foto {{ $viewing->task }}" class="max-h-72 w-full object-contain">
                        </a>
                    @endif
                </div>
            @endif

            <x-slot:footer>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    @if ($viewing)
                        <a href="{{ route('app.ob-reports', ['type' => 'complaint']).'#report-'.$viewing->id }}" class="text-xs font-semibold text-blue-700 hover:text-blue-900">Buka di Facility Care</a>
                    @endif
                    <button type="button" wire:click="closeView" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Tutup</button>
                </div>
            </x-slot:footer>
        </x-modal>
    </div>
</div>
