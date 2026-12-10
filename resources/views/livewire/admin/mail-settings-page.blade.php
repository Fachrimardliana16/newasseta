<div class="mx-auto max-w-5xl space-y-5" x-data="{ showPassword: false }">
    <div>
        <a href="{{ route('app.admin.dashboard') }}" wire:navigate class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Administrasi
        </a>
        <h1 class="mt-1.5 text-2xl font-semibold tracking-tight text-slate-900">Pengaturan Mail</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">SMTP, pengirim, dan uji kirim email.</p>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</div>
    @endif

    <form wire:submit="save" class="space-y-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-sm font-semibold text-slate-900">Configuration</h2>
                <p class="mt-0.5 text-xs text-slate-500">Detail server email yang dipakai aplikasi.</p>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label for="mail-driver" class="mb-1.5 block text-sm font-medium text-slate-700">Driver <span class="text-rose-600">*</span></label>
                    <select id="mail-driver" wire:model="form.driver" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="smtp">SMTP (Recommended)</option>
                        <option value="mailgun">Mailgun</option>
                        <option value="ses">Amazon SES</option>
                        <option value="postmark">Postmark</option>
                    </select>
                    @error('form.driver') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="mail-host" class="mb-1.5 block text-sm font-medium text-slate-700">Host <span class="text-rose-600">*</span></label>
                    <input id="mail-host" type="text" wire:model="form.host" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.host') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="mail-port" class="mb-1.5 block text-sm font-medium text-slate-700">Port</label>
                    <input id="mail-port" type="number" inputmode="numeric" wire:model="form.port" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.port') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="mail-encryption" class="mb-1.5 block text-sm font-medium text-slate-700">Encryption</label>
                    <select id="mail-encryption" wire:model="form.encryption" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Tanpa enkripsi</option>
                        <option value="ssl">SSL</option>
                        <option value="tls">TLS</option>
                    </select>
                    @error('form.encryption') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="mail-timeout" class="mb-1.5 block text-sm font-medium text-slate-700">Timeout (detik)</label>
                    <input id="mail-timeout" type="number" inputmode="numeric" wire:model="form.timeout" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.timeout') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="mail-username" class="mb-1.5 block text-sm font-medium text-slate-700">Username</label>
                    <input id="mail-username" type="text" wire:model="form.username" autocomplete="off" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.username') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="mail-password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                    <div class="relative">
                        <input id="mail-password" x-bind:type="showPassword ? 'text' : 'password'" type="password" wire:model="form.password" autocomplete="new-password" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-10 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg p-1 text-slate-500 hover:text-slate-700" aria-label="Tampilkan password">
                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </button>
                    </div>
                    @error('form.password') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-sm font-semibold text-slate-900">From (Sender)</h2>
                <p class="mt-0.5 text-xs text-slate-500">Alamat dan nama pengirim email.</p>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="mail-from-address" class="mb-1.5 block text-sm font-medium text-slate-700">Email Pengirim <span class="text-rose-600">*</span></label>
                    <input id="mail-from-address" type="email" inputmode="email" wire:model="form.from_address" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.from_address') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="mail-from-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Pengirim <span class="text-rose-600">*</span></label>
                    <input id="mail-from-name" type="text" wire:model="form.from_name" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.from_name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-sm font-semibold text-slate-900">Kirim Email Uji</h2>
                <p class="mt-0.5 text-xs text-slate-500">Gunakan konfigurasi di atas tanpa harus menyimpan terlebih dahulu.</p>
            </div>
            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="min-w-0 flex-1">
                    <label for="mail-to" class="mb-1.5 block text-sm font-medium text-slate-700">Kirim ke</label>
                    <input id="mail-to" type="email" inputmode="email" wire:model="form.mail_to" placeholder="alamat@contoh.com" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.mail_to') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <button type="button" wire:click="sendTestMail" wire:loading.attr="disabled" wire:target="sendTestMail" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-amber-300 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-800 transition hover:bg-amber-100 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="sendTestMail">Kirim Tes</span>
                    <span wire:loading wire:target="sendTestMail">Mengirim…</span>
                </button>
            </div>
        </section>

        <div class="flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0 flex-1">
                <label for="mail-admin-password" class="mb-1.5 block text-sm font-semibold text-amber-900">Konfirmasi password Anda <span class="text-rose-600">*</span></label>
                <input id="mail-admin-password" type="password" wire:model="adminPassword" autocomplete="current-password" class="block w-full rounded-xl border border-amber-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                <p class="mt-1 text-xs text-amber-800">Diperlukan untuk menyimpan konfigurasi mail.</p>
                @error('adminPassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" wire:loading.attr="disabled" wire:target="save" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="save" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                <span wire:loading.remove wire:target="save">Simpan Pengaturan</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </button>
        </div>
    </form>
</div>
