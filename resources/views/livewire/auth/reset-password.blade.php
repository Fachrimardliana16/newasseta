<div class="w-full" x-data="{ showPassword: false }">
    <div class="mb-7 flex items-center gap-3 lg:hidden">
        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-900 text-lg font-bold text-white shadow-lg shadow-blue-900/20">A</span>
        <div>
            <p class="text-base font-semibold tracking-tight text-slate-900">Asseta</p>
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-slate-500">Manajemen Aset</p>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-8">
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-800">
            <svg aria-hidden="true" focusable="false" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z"/></svg>
        </div>
        <h1 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900">Buat password baru</h1>
        <p class="mt-1.5 text-sm leading-relaxed text-slate-500">Gunakan minimal 8 karakter. Setelah disimpan, masuk kembali dengan password baru.</p>

        <form wire:submit="resetPassword" class="mt-6 space-y-4">
            <div>
                <label for="reset-email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                <input id="reset-email" type="email" inputmode="email" wire:model="email" autocomplete="email" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                @error('email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="reset-password" class="mb-1.5 block text-sm font-medium text-slate-700">Password Baru</label>
                <div class="relative">
                    <input id="reset-password" x-bind:type="showPassword ? 'text' : 'password'" type="password" wire:model="password" autocomplete="new-password" class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-3 pr-11 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <button type="button" @click="showPassword = !showPassword" aria-label="Tampilkan atau sembunyikan password" class="tap-target absolute right-2 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700">
                        <svg aria-hidden="true" focusable="false" x-show="! showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <svg aria-hidden="true" focusable="false" x-show="showPassword" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                    </button>
                </div>
                @error('password') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="reset-password-confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi Password</label>
                <input id="reset-password-confirmation" x-bind:type="showPassword ? 'text' : 'password'" type="password" wire:model="passwordConfirmation" autocomplete="new-password" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                @error('passwordConfirmation') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" wire:loading.attr="disabled" wire:target="resetPassword" class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/15 transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                <span wire:loading.remove wire:target="resetPassword">Simpan Password Baru</span>
                <span wire:loading wire:target="resetPassword">Menyimpan…</span>
            </button>
        </form>

        <a href="{{ route('app.login') }}" wire:navigate class="mt-5 flex items-center justify-center text-xs font-semibold text-slate-500 hover:text-slate-800">Kembali ke login</a>
    </div>

    <p class="mt-6 text-center text-xs text-slate-500">Asseta · Sistem Manajemen Aset</p>
</div>
