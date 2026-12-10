<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <a href="{{ route('app.taxes.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Pajak Aset
        </a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Bayar Pajak</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">Catat pembayaran pajak aset.</p>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ $tax->asset?->assets_number ?? '-' }}</p>
                <h2 class="mt-1 text-lg font-semibold text-slate-900">{{ $tax->asset?->name ?? '-' }}</h2>
                <p class="mt-0.5 text-sm text-slate-500">{{ $tax->taxType?->name ?? 'Pajak' }} · Tahun {{ $tax->tax_year }}</p>
            </div>
            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
                {{ $tax->payment_status === 'paid' ? 'Sudah Dibayar' : 'Menunggu Pembayaran' }}
            </span>
        </div>

        <dl class="mt-4 grid gap-4 sm:grid-cols-3">
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Nilai Pajak</dt>
                <dd class="mt-1 text-lg font-semibold tabular-nums text-slate-900">Rp {{ number_format((float) $tax->tax_amount, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Jatuh Tempo</dt>
                <dd class="mt-1 text-sm font-medium text-slate-900">{{ $tax->due_date?->format('d M Y') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Denda</dt>
                <dd class="mt-1 text-sm font-medium text-slate-900">Rp {{ number_format((float) $tax->penalty_amount, 0, ',', '.') }}</dd>
            </div>
        </dl>
    </section>

    <form wire:submit="save" class="space-y-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="payment_date" class="block text-sm font-medium text-slate-700">Tanggal Pembayaran <span class="text-rose-600">*</span></label>
                    <input id="payment_date" type="date" max="{{ now()->toDateString() }}" wire:model="payment_date" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('payment_date') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="proof" class="block text-sm font-medium text-slate-700">Bukti Pembayaran</label>
                    <input id="proof" type="file" wire:model="proof" accept=".pdf,image/jpeg,image/png,image/webp" class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                    <p class="mt-1.5 text-xs text-slate-500">PDF atau gambar, maksimal 5 MB.</p>
                    <div wire:loading wire:target="proof" class="mt-1 text-xs font-medium text-blue-700">Mengunggah…</div>
                    @error('proof') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="payment_notes" class="block text-sm font-medium text-slate-700">Catatan Pembayaran</label>
                    <textarea id="payment_notes" rows="3" wire:model="payment_notes" placeholder="Catatan tambahan (opsional)…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                    @error('payment_notes') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            @if ($tax->getMedia('payment_proofs')->isNotEmpty())
                <div class="mt-4 border-t border-slate-100 pt-4">
                    <p class="text-xs font-medium text-slate-500">Bukti pembayaran sebelumnya</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach ($tax->getMedia('payment_proofs') as $media)
                            <a href="{{ $media->getUrl() }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-slate-50">
                                {{ $media->file_name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <div class="flex flex-wrap items-center justify-end gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
            <a href="{{ route('app.taxes.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Batal</a>
            <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-blue-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                <span wire:loading.remove wire:target="save">Tandai Lunas</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </button>
        </div>
    </form>
</div>
