<div class="space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <a href="{{ route('app.petty-cash.expenses.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800"><svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Pengeluaran Kas Kecil</a>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ $expense->expense_number }}</h1>
            <span class="mt-2 inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold uppercase tracking-wide ring-1 ring-inset {{ $expense->isBon() ? 'bg-amber-50 text-amber-700 ring-amber-200' : 'bg-emerald-50 text-emerald-700 ring-emerald-200' }}">{{ $expense->isBon() ? 'BON — Menunggu SPJ' : 'Selesai — Terverifikasi' }}</span>
            <p class="mt-1 text-sm text-slate-500">{{ $expense->date?->translatedFormat('d F Y') }} · {{ $expense->category?->name ?? '-' }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('app.petty-cash.reports.expense-detail', $expense) }}" target="_blank" rel="noopener" class="rounded-xl border border-emerald-200 bg-white px-3.5 py-2 text-sm font-medium text-emerald-700 shadow-sm hover:bg-emerald-50">PDF</a>
            @if ($expense->isBon()) @can('update_petty_cash::expense')<a href="{{ route('app.petty-cash.expenses.edit', $expense) }}" wire:navigate class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">Edit</a>@endcan @endif
            @can('delete_petty_cash::expense')<button type="button" wire:click="requestDelete" class="rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-medium text-rose-600 shadow-sm hover:bg-rose-50">Hapus</button>@endcan
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="grid gap-0 sm:grid-cols-3">
                    <div class="border-b border-slate-100 p-5 sm:border-b-0 sm:border-r"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nominal</p><p class="mt-1 text-2xl font-semibold tabular-nums text-rose-600">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</p></div>
                    <div class="border-b border-slate-100 p-5 sm:border-b-0 sm:border-r"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Penerima</p><p class="mt-1 text-lg font-semibold text-slate-900">{{ $expense->recipient }}</p></div>
                    <div class="p-5"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori</p><p class="mt-1 text-lg font-semibold text-slate-900">{{ $expense->category?->name ?? '-' }}</p></div>
                </div>
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h2 class="text-sm font-semibold text-slate-900">Keterangan</h2><p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $expense->description }}</p></section>
            @php
                $receiptUrl = $expense->spj_receipt
                    ? route('app.petty-cash.expenses.spj-document', [$expense, 'receipt'])
                    : ($expense->receipt ? \Illuminate\Support\Facades\Storage::disk('public')->url($expense->receipt) : null);
                $documentUrl = $expense->spj_request_document
                    ? route('app.petty-cash.expenses.spj-document', [$expense, 'request_document'])
                    : ($expense->request_document ? \Illuminate\Support\Facades\Storage::disk('public')->url($expense->request_document) : null);
            @endphp
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-900">Dokumen SPJ</h2>
                @if ($expense->isBon())
                    <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs leading-relaxed text-amber-800">
                        BON ini belum diverifikasi. Foto nota/struk dan form permintaan yang disetujui diunggah saat verifikasi SPJ.
                        @can('verify_petty_cash::expense')
                            <a href="{{ route('app.petty-cash.expenses.index', ['verify' => $expense->id, 'status' => 'bon']) }}" wire:navigate class="mt-2 block font-semibold text-amber-900 underline">Verifikasi BON ini</a>
                        @endcan
                    </div>
                @else
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div><p class="text-xs font-medium text-slate-500">Nota / Bukti / Struk</p>
                            @if ($receiptUrl)
                                <a href="{{ $receiptUrl }}" target="_blank" class="mt-2 block overflow-hidden rounded-xl border border-slate-200" rel="noopener noreferrer"><img src="{{ $receiptUrl }}" alt="Bukti SPJ" class="h-44 w-full object-contain"></a>
                            @else
                                <div class="mt-2 flex h-44 items-center justify-center rounded-xl border border-dashed border-slate-200 text-xs text-slate-500">Tidak ada bukti</div>
                            @endif
                        </div>
                        <div><p class="text-xs font-medium text-slate-500">Form Permintaan Disetujui</p>
                            @if ($documentUrl)
                                <a href="{{ $documentUrl }}" target="_blank" class="mt-2 flex h-44 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold text-blue-700" rel="noopener noreferrer">Buka Dokumen</a>
                            @else
                                <div class="mt-2 flex h-44 items-center justify-center rounded-xl border border-dashed border-slate-200 text-xs text-slate-500">Tidak ada form</div>
                            @endif
                        </div>
                    </div>
                @endif
            </section>
        </div>
        <aside class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Informasi</p><dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-3"><dt class="text-slate-500">Nomor</dt><dd class="text-right font-medium text-slate-800">{{ $expense->expense_number }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">Tanggal</dt><dd class="text-right font-medium text-slate-800">{{ $expense->date?->translatedFormat('d M Y') }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">Dicatat oleh</dt><dd class="text-right font-medium text-slate-800">{{ $expense->user?->name ?? '-' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-slate-500">Dibuat</dt><dd class="text-right font-medium text-slate-800">{{ $expense->created_at?->format('d M Y H:i') }}</dd></div>
            </dl></section>
        </aside>
    </div>

    @if ($deleteOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4" role="dialog" aria-modal="true" aria-labelledby="pc-show-delete-title"><div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <h2 id="pc-show-delete-title" class="text-lg font-semibold text-slate-900">Hapus Pengeluaran</h2><p class="mt-1 text-sm text-slate-500">Pengeluaran {{ $expense->expense_number }} akan diarsipkan dan saldo dikembalikan.</p>
            <form wire:submit="confirmDelete" class="mt-4 space-y-4">
                <div><label for="pc-expense-delete-reason" class="block text-sm font-medium text-slate-700">Alasan Penghapusan <span class="text-rose-600">*</span></label><textarea id="pc-expense-delete-reason" rows="3" wire:model="deleteReason" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm shadow-sm"></textarea>@error('deleteReason')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label for="pc-expense-delete-password" class="block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-600">*</span></label><input id="pc-expense-delete-password" type="password" wire:model="deletePassword" autocomplete="current-password" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm shadow-sm">@error('deletePassword')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div class="flex justify-end gap-2"><button type="button" wire:click="cancelDelete" class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-600">Batal</button><button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white">Hapus</button></div>
            </form>
        </div></div>
    @endif
</div>
