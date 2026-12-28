<div x-data @open-create.window="$wire.openCreate()" class="mx-auto max-w-[1200px] space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="flex min-w-0 items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-900 text-white shadow-sm">
                <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
            </span>
            <div class="min-w-0">
                <h1 class="text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Atribut Kategori Aset</h1>
                <p class="hidden mt-0.5 text-sm text-slate-500 sm:block">Tentukan field tambahan per kategori, misalnya luas tanah dan nomor sertifikat.</p>
            </div>
        </div>
        <button type="button" wire:click="openCreate" class="hide-mobile-create rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-800">Tambah Data</button>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</div>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <label for="attribute-category" class="mb-1.5 block text-xs font-semibold text-slate-600">Kategori Aset</label>
        <select id="attribute-category" wire:model.live="categoryId" class="block w-full max-w-md rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            @forelse ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->display_name }}</option>
            @empty
                <option value="">Belum ada kategori</option>
            @endforelse
        </select>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-start gap-2.5">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75l5.25 16.5 3.75-6.75 6.75 6.75 4.5-16.5z"/></svg>
                </span>
                <div>
                    <p class="text-sm font-semibold text-slate-900">Batas Area (Polygon)</p>
                    <p class="mt-0.5 text-xs text-slate-500">Aktifkan agar aset kategori ini dapat memiliki batas area di peta. Satu aset menyimpan satu polygon.</p>
                </div>
            </div>
            <button type="button" wire:click="toggleBoundary" aria-pressed="{{ $boundaryEnabled ? 'true' : 'false' }}" class="inline-flex shrink-0 items-center gap-2 rounded-xl border px-3 py-2 text-xs font-semibold transition {{ $boundaryEnabled ? 'border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100' : 'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100' }}">
                <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition {{ $boundaryEnabled ? 'bg-indigo-600' : 'bg-slate-300' }}">
                    <span class="absolute left-0.5 h-4 w-4 rounded-full bg-white shadow-sm transition {{ $boundaryEnabled ? 'translate-x-4' : '' }}"></span>
                </span>
                {{ $boundaryEnabled ? 'Aktif' : 'Nonaktif' }}
            </button>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="table-scroll">
            <table class="w-full min-w-[640px] table-fixed text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="w-[70px] px-3 py-3 sm:px-4">Urutan</th>
                        <th class="w-[130px] px-3 py-3 sm:px-4">Key</th>
                        <th class="px-3 py-3 sm:px-4">Label</th>
                        <th class="w-[100px] px-3 py-3 sm:px-4">Tipe</th>
                        <th class="w-[72px] px-3 py-3 sm:px-4">Wajib</th>
                        <th class="w-[88px] px-3 py-3 text-right sm:px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($fields as $field)
                        <tr wire:key="field-{{ $field->id }}" class="hover:bg-slate-50/60">
                            <td class="px-3 py-3 text-slate-500 sm:px-4">{{ $field->sort_order }}</td>
                            <td class="truncate px-3 py-3 font-mono text-xs text-slate-700 sm:px-4">{{ $field->key }}</td>
                            <td class="px-3 py-3 font-medium text-slate-900 sm:px-4">{{ $field->label }} @if ($field->unit)<span class="text-xs font-normal text-slate-500">({{ $field->unit }})</span>@endif</td>
                            <td class="px-3 py-3 text-slate-600 sm:px-4">{{ $types[$field->type] ?? $field->type }}</td>
                            <td class="px-3 py-3 sm:px-4">{{ $field->is_required ? 'Ya' : 'Tidak' }}</td>
                            <td class="px-3 py-3 sm:px-4">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" wire:click="edit({{ $field->id }})" class="rounded-lg p-1.5 text-slate-500 hover:bg-blue-50 hover:text-blue-700" title="Ubah atribut">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                    </button>
                                    <button type="button" wire:click="delete({{ $field->id }})" wire:confirm="Hapus atribut {{ $field->label }}?" class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-50 hover:text-rose-600" title="Hapus atribut">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-12 text-center text-sm text-slate-500">Belum ada atribut untuk kategori ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if ($formOpen)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/40 backdrop-blur-sm sm:items-center sm:p-4" role="dialog" aria-modal="true" wire:click.self="cancel">
            <div class="max-h-[92dvh] w-full max-w-lg overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-xl sm:rounded-2xl">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-900">{{ $editingId ? 'Ubah' : 'Tambah' }} Atribut</h2>
                    <button type="button" wire:click="cancel" class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100" aria-label="Tutup">×</button>
                </div>
                <form wire:submit="save" @if ($editingId !== null) data-edit-password @endif class="max-h-[75dvh] space-y-4 overflow-y-auto p-4">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-slate-700">Key <span class="text-rose-600">*</span></label>
                            <input type="text" wire:model="form.key" placeholder="luas_tanah" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('form.key') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-slate-700">Label <span class="text-rose-600">*</span></label>
                            <input type="text" wire:model="form.label" placeholder="Luas Tanah" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('form.label') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-slate-700">Tipe</label>
                            <select wire:model.live="form.type" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
                                @foreach ($types as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-slate-700">Satuan</label>
                            <input type="text" wire:model="form.unit" placeholder="m²" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
                        </div>
                    </div>
                    @if ($form['type'] === 'select')
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-slate-700">Pilihan (satu per baris)</label>
                            <textarea rows="3" wire:model="form.optionsText" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500"></textarea>
                            @error('form.optionsText') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    @endif
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Bantuan</label>
                        <input type="text" wire:model="form.help_text" class="block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
                    </div>
                    <div class="grid gap-2 sm:grid-cols-3">
                        <label class="flex items-center gap-2 text-xs text-slate-700"><input type="checkbox" wire:model="form.is_required" class="h-4 w-4 rounded border-slate-300 text-blue-700"> Wajib</label>
                        <label class="flex items-center gap-2 text-xs text-slate-700"><input type="checkbox" wire:model="form.show_in_detail" class="h-4 w-4 rounded border-slate-300 text-blue-700"> Tampil di detail</label>
                        <label class="flex items-center gap-2 text-xs text-slate-700"><input type="checkbox" wire:model="form.show_in_pdf" class="h-4 w-4 rounded border-slate-300 text-blue-700"> Tampil di PDF</label>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Urutan</label>
                        <input type="number" inputmode="numeric" min="0" wire:model="form.sort_order" class="block w-32 rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
                        @error('form.sort_order') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" wire:click="cancel" class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-600">Batal</button>
                        <button type="submit" class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
