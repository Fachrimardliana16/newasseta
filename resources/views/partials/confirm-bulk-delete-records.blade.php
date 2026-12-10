@if ($bulkOpen)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="bulk-delete-records-title">
        <div class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm" wire:click="cancelBulkDelete"></div>

        <form wire:submit="confirmBulkDelete" class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-2xl sm:p-6">
            <div class="flex items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </span>
                <div class="min-w-0">
                    <h2 id="bulk-delete-records-title" class="text-base font-semibold text-slate-900">Hapus {{ count($selected) }} data terpilih?</h2>
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">Data yang tidak memenuhi syarat penghapusan akan dilewati. Masukkan password akun Anda untuk melanjutkan.</p>
                </div>
            </div>

            <div class="mt-5">
                <label for="bulk-delete-records-password" class="block text-sm font-medium text-slate-700">Password Anda</label>
                <input
                    id="bulk-delete-records-password"
                    type="password"
                    wire:model="bulkPassword"
                    autocomplete="current-password"
                    autofocus
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20"
                >
                @error('bulkPassword')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" wire:click="cancelBulkDelete" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" wire:loading.attr="disabled" wire:target="confirmBulkDelete" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="confirmBulkDelete">Hapus Data</span>
                    <span wire:loading wire:target="confirmBulkDelete">Menghapus…</span>
                </button>
            </div>
        </form>
    </div>
@endif
