<div class="mx-auto max-w-[1400px] space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="flex min-w-0 items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-600 text-white shadow-sm">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
            </span>
            <div class="min-w-0">
                <h1 class="text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Verifikasi SPJ</h1>
                <p class="mt-0.5 text-sm text-slate-500">Periksa BON kas kecil, lalu lampirkan nota/struk dan form permintaan yang sudah disetujui.</p>
            </div>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-right">
            <p class="text-[10px] font-semibold uppercase tracking-wide text-amber-700">Total BON Belum SPJ</p>
            <p class="mt-0.5 text-lg font-semibold tabular-nums text-amber-900">Rp {{ number_format($bonTotal, 0, ',', '.') }}</p>
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</div>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_220px_auto] sm:items-end">
            <div>
                <label for="spj-search" class="mb-1.5 block text-xs font-semibold text-slate-600">Cari</label>
                <input id="spj-search" type="search" wire:model.live.debounce.300ms="q" placeholder="Nomor BON, penerima, atau keterangan…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <label for="spj-category" class="mb-1.5 block text-xs font-semibold text-slate-600">Kategori</label>
                <select id="spj-category" wire:model.live="category" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $categoryOption)
                        <option value="{{ $categoryOption->id }}">{{ $categoryOption->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" wire:click="$set('q', ''); $set('category', '')" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</button>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="divide-y divide-slate-100">
            @forelse ($expenses as $expense)
                <div wire:key="spj-{{ $expense->id }}" class="flex flex-wrap items-center gap-3 px-4 py-4 sm:px-5">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-amber-700 ring-1 ring-inset ring-amber-200">BON</span>
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $expense->recipient }}</p>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">{{ $expense->expense_number }} · {{ $expense->category?->name }} · {{ $expense->date?->translatedFormat('d M Y') }}</p>
                        <p class="mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $expense->description }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</p>
                        <p class="text-[10px] text-slate-400">Dicatat {{ $expense->user?->name }}</p>
                    </div>
                    <button type="button" wire:click="openVerify('{{ $expense->id }}')" class="rounded-xl bg-emerald-700 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-800">Verifikasi</button>
                </div>
            @empty
                <div class="px-5 py-14 text-center">
                    <p class="text-sm font-semibold text-slate-700">Tidak ada BON menunggu SPJ</p>
                    <p class="mt-1 text-xs text-slate-500">Semua pengeluaran kas kecil sudah diverifikasi.</p>
                </div>
            @endforelse
        </div>

        @if ($expenses->hasPages())
            <div class="border-t border-slate-100 px-4 py-3"><x-table-pagination :paginator="$expenses" /></div>
        @endif
    </section>

    @if ($verifyingExpense)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/40 backdrop-blur-sm sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="spj-modal-title" wire:click.self="cancelVerify">
            <div class="max-h-[92vh] w-full max-w-lg overflow-hidden rounded-t-3xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="min-w-0">
                        <h2 id="spj-modal-title" class="text-sm font-semibold text-slate-900">Verifikasi SPJ</h2>
                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $verifyingExpense->expense_number }} · {{ $verifyingExpense->recipient }}</p>
                        <p class="mt-0.5 text-sm font-semibold text-slate-900">Rp {{ number_format((float) $verifyingExpense->amount, 0, ',', '.') }}</p>
                    </div>
                    <button type="button" wire:click="cancelVerify" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="submitVerify" class="max-h-[75vh] space-y-4 overflow-y-auto p-4">
                    <div>
                        <label for="spj-receipt" class="mb-1.5 block text-xs font-semibold text-slate-700">Foto Nota / Bukti / Struk <span class="text-rose-500">*</span></label>
                        @if ($spjReceipt)
                            <div class="mb-2 flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2">
                                <img src="{{ $spjReceipt->temporaryUrl() }}" alt="Pratinjau nota" class="h-14 w-14 rounded-lg object-cover">
                                <span class="min-w-0 flex-1 truncate text-xs text-slate-600">{{ $spjReceipt->getClientOriginalName() }}</span>
                                <button type="button" wire:click="$set('spjReceipt', null)" class="rounded-lg p-1.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus nota">×</button>
                            </div>
                        @endif
                        <input id="spj-receipt" type="file" wire:model="spjReceipt" accept="image/jpeg,image/png,image/webp" class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        <div wire:loading wire:target="spjReceipt" class="mt-1 text-xs text-blue-700">Mengunggah…</div>
                        @error('spjReceipt') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="spj-request-document" class="mb-1.5 block text-xs font-semibold text-slate-700">Form Permintaan yang Disetujui <span class="text-rose-500">*</span></label>
                        <input id="spj-request-document" type="file" wire:model="spjRequestDocument" accept="application/pdf,image/jpeg,image/png,image/webp" class="block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                        <div wire:loading wire:target="spjRequestDocument" class="mt-1 text-xs text-blue-700">Mengunggah…</div>
                        @error('spjRequestDocument') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="spj-note" class="mb-1.5 block text-xs font-semibold text-slate-700">Catatan Verifikasi</label>
                        <textarea id="spj-note" rows="2" wire:model="verificationNote" maxlength="1000" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" placeholder="Opsional…"></textarea>
                        @error('verificationNote') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" wire:click="cancelVerify" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="submitVerify" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800 disabled:opacity-60">Verifikasi &amp; Selesaikan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
