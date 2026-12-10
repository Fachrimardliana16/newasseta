<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-sm font-semibold text-slate-900">Dokumen Pendukung</h2>
            <p class="mt-0.5 text-xs text-slate-500">Sertifikat, bukti kepemilikan, atau dokumen lain. Bersifat privat.</p>
        </div>
        @if ($flashMessage !== '')
            <span class="rounded-lg px-2.5 py-1 text-xs font-semibold {{ $flashType === 'error' ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</span>
        @endif
    </div>

    @if ($documents->isNotEmpty())
        <div class="mt-4 divide-y divide-slate-100">
            @foreach ($documents as $item)
                <div wire:key="asset-document-{{ $item->id }}" class="flex flex-wrap items-center gap-2 py-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-slate-800">{{ $item->title }}</p>
                        <p class="text-xs text-slate-500">{{ $item->type ?: 'Dokumen' }} · {{ $item->created_at?->format('d M Y') }}</p>
                    </div>
                    <a href="{{ route('app.assets.documents.download', [$asset, $item]) }}" target="_blank" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50" rel="noopener noreferrer">Buka</a>
                    @if ($canUpload)
                        <button type="button" wire:click="delete({{ $item->id }})" wire:confirm="Hapus dokumen ini?" class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus dokumen">×</button>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if ($documents->isEmpty())
        <p class="mt-4 rounded-xl border border-dashed border-slate-200 px-4 py-6 text-center text-xs text-slate-500">
            {{ $canUpload ? 'Belum ada dokumen. Unggah sertifikat atau dokumen pendukung di bawah.' : 'Belum ada dokumen pendukung.' }}
        </p>
    @endif

    @if ($canUpload)
        <form wire:submit="upload" class="mt-4 rounded-xl border border-slate-200 bg-slate-50/60 p-3">
            <p class="text-xs font-semibold text-slate-700">Tambah dokumen (opsional)</p>
            <div class="mt-2 grid gap-2 sm:grid-cols-2">
                <input type="text" wire:model="title" placeholder="Judul dokumen" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500">
                <input type="text" wire:model="type" placeholder="Jenis (mis. Sertifikat)" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500">
            </div>
            <input type="file" wire:model="document" accept="application/pdf,image/jpeg,image/png,image/webp" class="mt-2 block w-full text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700">
            @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            @error('document') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            <button type="submit" wire:loading.attr="disabled" class="mt-2 rounded-xl bg-blue-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-800 disabled:opacity-60">Unggah Dokumen</button>
        </form>
    @endif
</div>
