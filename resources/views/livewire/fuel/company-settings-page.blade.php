<div class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Pengaturan Dokumen</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Kop, logo, kontak, dan tanda tangan dokumen.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @can('view_any_fuel::signature')
                <a href="{{ route('app.fuel.signatures.index') }}" wire:navigate.hover class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Kelola Tanda Tangan</a>
            @endcan
            <a href="{{ route('app.dashboard', ['tab' => 'bbm']) }}" wire:navigate class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">Dashboard BBM</a>
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">{{ $flashMessage }}</div>
    @endif

    <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_21rem]">
        <form wire:submit="save" class="space-y-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Identitas Instansi</h2>
                        <p class="text-xs text-slate-500">Tampil sebagai kop pada dokumen PDF.</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="government_name" class="block text-sm font-medium text-slate-700">Nama Pemerintah Daerah</label>
                        <input id="government_name" type="text" wire:model="form.government_name" placeholder="Pemerintah Kota…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.government_name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="company_type" class="block text-sm font-medium text-slate-700">Bentuk Instansi</label>
                        <input id="company_type" type="text" wire:model="form.company_type" placeholder="Perusahaan Daerah Air Minum" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="company_name" class="block text-sm font-medium text-slate-700">Nama Instansi <span class="text-rose-600">*</span></label>
                        <input id="company_name" type="text" wire:model="form.company_name" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm font-semibold shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.company_name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="street_address" class="block text-sm font-medium text-slate-700">Alamat</label>
                        <input id="street_address" type="text" wire:model="form.street_address" placeholder="Jalan, nomor…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>
                    <div>
                        <label for="village" class="block text-sm font-medium text-slate-700">Kelurahan / Desa</label>
                        <input id="village" type="text" wire:model="form.village" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label for="district" class="block text-sm font-medium text-slate-700">Kecamatan</label>
                        <input id="district" type="text" wire:model="form.district" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label for="regency" class="block text-sm font-medium text-slate-700">Kabupaten / Kota</label>
                        <input id="regency" type="text" wire:model="form.regency" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label for="province" class="block text-sm font-medium text-slate-700">Provinsi</label>
                        <input id="province" type="text" wire:model="form.province" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label for="postal_code" class="block text-sm font-medium text-slate-700">Kode Pos</label>
                        <input id="postal_code" type="text" wire:model="form.postal_code" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                        @error('form.postal_code') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tax_number" class="block text-sm font-medium text-slate-700">NPWP</label>
                        <input id="tax_number" type="text" wire:model="form.tax_number" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Kontak &amp; Media</h2>
                        <p class="text-xs text-slate-500">Kontak yang tampil pada dokumen.</p>
                    </div>
                </div>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-slate-700">Telepon</label>
                        <input id="phone_number" type="text" wire:model="form.phone_number" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                        <input id="email" type="email" inputmode="email" wire:model="form.email" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                        @error('form.email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="website" class="block text-sm font-medium text-slate-700">Website</label>
                        <input id="website" type="text" wire:model="form.website" placeholder="https://…" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                        @error('form.website') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="facebook" class="block text-sm font-medium text-slate-700">Facebook</label>
                        <input id="facebook" type="text" wire:model="form.facebook" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label for="instagram" class="block text-sm font-medium text-slate-700">Instagram</label>
                        <input id="instagram" type="text" wire:model="form.instagram" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label for="twitter" class="block text-sm font-medium text-slate-700">Twitter / X</label>
                        <input id="twitter" type="text" wire:model="form.twitter" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label for="youtube" class="block text-sm font-medium text-slate-700">YouTube</label>
                        <input id="youtube" type="text" wire:model="form.youtube" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label for="linkedin" class="block text-sm font-medium text-slate-700">LinkedIn</label>
                        <input id="linkedin" type="text" wire:model="form.linkedin" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi Singkat</label>
                        <textarea id="description" rows="3" wire:model="form.description" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                        @error('form.description') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <div class="flex flex-wrap items-center justify-end gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                <button type="submit" wire:loading.attr="disabled" wire:target="save" class="rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="save">Simpan Pengaturan</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            </div>
        </form>

        <aside class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Logo Instansi</p>
                <div class="mt-4 flex h-32 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 p-3">
                    @if ($logoUpload)
                        <img src="{{ $logoUpload->temporaryUrl() }}" alt="Pratinjau logo" class="max-h-full max-w-full object-contain">
                    @elseif ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="Logo instansi" class="max-h-full max-w-full object-contain">
                    @else
                        <p class="text-xs text-slate-500">Belum ada logo</p>
                    @endif
                </div>
                <label class="mt-3 flex cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
                    Pilih Logo
                    <input type="file" wire:model="logoUpload" accept="image/jpeg,image/png,image/webp" class="sr-only">
                </label>
                <div wire:loading wire:target="logoUpload" class="mt-2 text-xs font-medium text-blue-700">Mengunggah…</div>
                @if ($form['company_logo'])
                    <button type="button" wire:click="removeLogo" class="mt-2 w-full rounded-xl px-3 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">Hapus logo</button>
                @endif
                @error('logoUpload') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
                <p class="mt-2 text-xs text-slate-500">JPG/PNG/WebP, maksimal 2 MB.</p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Tanda Tangan</p>
                    @can('view_any_fuel::signature')
                        <a href="{{ route('app.fuel.signatures.index') }}" wire:navigate class="text-xs font-semibold text-blue-700">Kelola</a>
                    @endcan
                </div>
                <div class="mt-3 space-y-2">
                    @forelse ($signatures as $signature)
                        <div class="rounded-xl border border-slate-100 px-3 py-2.5">
                            <p class="text-xs font-semibold text-slate-800">{{ $signature->name }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $signature->position }} · {{ $signature->title }}</p>
                        </div>
                    @empty
                        <p class="py-4 text-center text-xs text-slate-500">Belum ada tanda tangan.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl border border-blue-100 bg-blue-50 p-4 shadow-sm">
                <p class="text-xs font-semibold text-blue-900">Dokumen PDF</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-800/80">Data ini dipakai untuk kop laporan BBM, surat pengajuan, buku kas kecil, dan detail transaksi. Pengaturan Umum di panel admin tetap dipakai untuk brand, tema, dan status situs.</p>
            </section>
        </aside>
    </div>
</div>
