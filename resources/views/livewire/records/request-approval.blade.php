<div class="mx-auto max-w-4xl space-y-5">
    <div>
        <a href="{{ route('app.requests.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Permintaan Barang
        </a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Persetujuan Permintaan</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">Lima tahap persetujuan sebelum diproses.</p>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ $request->document_number }}</p>
                <h2 class="mt-1 text-lg font-semibold text-slate-900">{{ $request->requestedBy?->name ?? $request->department?->name ?? 'Permintaan Barang' }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $request->date?->format('d M Y') }} · {{ $request->total_items }} jenis · {{ $request->total_quantity }} unit</p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-medium {{ $request->status_request ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                {{ $request->status_request ? 'Disetujui Lengkap' : 'Belum Lengkap' }}
            </span>
        </div>
    </section>

    <form wire:submit="save" class="space-y-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-sm font-semibold text-slate-900">Tahap Persetujuan</h2>
                <p class="mt-0.5 text-xs text-slate-500">Centang tahap yang sudah disetujui. Setiap perubahan dicatat di log aktivitas.</p>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                @foreach ($stages as $field => $label)
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 transition hover:border-blue-200 hover:bg-blue-50/40">
                        <input type="checkbox" wire:model="approvals.{{ $field }}" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                        <span class="min-w-0">
                            <span class="block text-sm font-medium text-slate-800">{{ $label }}</span>
                            <span class="mt-0.5 block text-xs text-slate-500">Persetujuan tahap {{ strtolower($label) }}.</span>
                        </span>
                    </label>
                @endforeach
            </div>

            @error('approvals')
                <p class="mt-3 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700">{{ $message }}</p>
            @enderror
        </section>

        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
            <p class="text-xs text-slate-500">Permintaan yang belum lengkap tidak dapat diproses di halaman Pembelian Barang.</p>
            <div class="flex items-center gap-2">
                <a href="{{ route('app.requests.index') }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-blue-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="save">Simpan Persetujuan</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            </div>
        </div>
    </form>
</div>
