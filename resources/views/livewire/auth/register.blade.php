<div class="w-full" x-data="{ showPassword: false }">
    <div class="mb-7 flex items-center gap-3 lg:hidden">
        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-900 text-lg font-bold text-white shadow-lg shadow-blue-900/20">A</span>
        <div>
            <p class="text-base font-semibold tracking-tight text-slate-900">Asseta</p>
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-slate-500">Manajemen Aset</p>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-8">
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold uppercase tracking-[0.16em] text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Registrasi Akun
            </span>
            <h1 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900">Buat akun baru</h1>
            <p class="hidden mt-1.5 text-sm text-slate-500 sm:block">Isi data diri Anda. Akun akan aktif setelah diverifikasi Super Admin.</p>
        </div>

        <form wire:submit="register" class="mt-6 space-y-4">
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="firstname" class="mb-1.5 block text-sm font-medium text-slate-700">Nama depan</label>
                    <input
                        id="firstname"
                        type="text"
                        wire:model="firstname"
                        autocomplete="given-name"
                        autofocus
                        class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                        placeholder="Nama depan"
                    >
                    @error('firstname') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="lastname" class="mb-1.5 block text-sm font-medium text-slate-700">Nama belakang <span class="font-normal text-slate-500">(opsional)</span></label>
                    <input
                        id="lastname"
                        type="text"
                        wire:model="lastname"
                        autocomplete="family-name"
                        class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                        placeholder="Nama belakang"
                    >
                    @error('lastname') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="register-username" class="mb-1.5 block text-sm font-medium text-slate-700">Username</label>
                <div class="relative">
                    <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    <input
                        id="register-username"
                        type="text"
                        wire:model="username"
                        autocomplete="username"
                        class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3 text-sm shadow-sm outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                        placeholder="contoh: nama.pegawai"
                    >
                </div>
                <p class="mt-1 text-xs text-slate-500">4–30 karakter, huruf kecil, angka, titik, garis bawah, atau tanda hubung.</p>
                @error('username') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="register-email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                <div class="relative">
                    <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    <input
                        id="register-email"
                        type="email" inputmode="email"
                        wire:model="email"
                        autocomplete="email"
                        class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3 text-sm shadow-sm outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                        placeholder="nama@perusahaan.co.id"
                    >
                </div>
                @error('email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="register-password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                    <div class="relative">
                        <input
                            id="register-password"
                            x-bind:type="showPassword ? 'text' : 'password'"
                            type="password"
                            wire:model="password"
                            autocomplete="new-password"
                            class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 pr-10 text-sm shadow-sm outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                            placeholder="Minimal 8 karakter"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                            class="tap-target absolute right-2 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                        >
                            <svg aria-hidden="true" focusable="false" x-show="! showPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg aria-hidden="true" focusable="false" x-show="showPassword" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                    @error('password') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="register-password-confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Ulangi password</label>
                    <input
                        id="register-password-confirmation"
                        x-bind:type="showPassword ? 'text' : 'password'"
                        type="password"
                        wire:model="passwordConfirmation"
                        autocomplete="new-password"
                        class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm outline-none transition placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                        placeholder="Ulangi password"
                    >
                </div>
            </div>
            <p class="-mt-2 text-xs text-slate-500">Password minimal 8 karakter, mengandung huruf dan angka.</p>

            <div class="absolute -left-[9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                <label for="website">Website</label>
                <input id="website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-2.5 text-xs leading-relaxed text-amber-800">
                Setelah mendaftar, akun belum bisa digunakan. Super Admin akan memverifikasi akun Anda melalui Panel Admin.
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="register"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/15 transition hover:bg-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-60"
            >
                <span wire:loading.remove wire:target="register">Daftar</span>
                <span wire:loading wire:target="register">Memproses…</span>
                <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="register" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6-6m6 6l-6 6"/></svg>
            </button>
        </form>

        <div class="mt-5 border-t border-slate-100 pt-4 text-center text-xs leading-relaxed text-slate-500">
            Sudah punya akun?
            <a href="{{ route('app.login') }}" wire:navigate class="font-semibold text-blue-700 transition hover:text-blue-900">Masuk di sini</a>
        </div>
    </div>

    <p class="mt-6 text-center text-xs text-slate-500">Asseta · Sistem Manajemen Aset</p>
</div>
