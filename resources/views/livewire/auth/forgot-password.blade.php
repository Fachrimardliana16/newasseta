<div class="w-full">
    <div class="mb-7 flex items-center gap-3 lg:hidden">
        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-900 text-lg font-bold text-white shadow-lg shadow-blue-900/20">A</span>
        <div>
            <p class="text-base font-semibold tracking-tight text-slate-900">Asseta</p>
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-slate-500">Manajemen Aset</p>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-8">
        <a href="{{ route('app.login') }}" wire:navigate class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke login
        </a>

        <div class="mt-6 flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-800">
            <svg aria-hidden="true" focusable="false" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m9 0h-9A2.25 2.25 0 006.75 12.75v6A2.25 2.25 0 009 21h6a2.25 2.25 0 002.25-2.25v-6A2.25 2.25 0 0015 10.5z"/></svg>
        </div>
        <h1 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900">Lupa password?</h1>
        <p class="mt-1.5 text-sm leading-relaxed text-slate-500">Masukkan email akun Anda. Kami akan mengirim tautan aman untuk membuat password baru.</p>

        @if ($statusMessage !== '')
            <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-relaxed text-emerald-800">
                {{ $statusMessage }}
            </div>
            <a href="{{ route('app.login') }}" wire:navigate class="mt-4 flex w-full items-center justify-center rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">Kembali ke Login</a>
        @else
            <form wire:submit="send" class="mt-6 space-y-4">
                <div>
                    <label for="forgot-email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                    <div class="relative">
                        <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        <input id="forgot-email" type="email" inputmode="email" wire:model="email" autocomplete="email" autofocus class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" placeholder="nama@perusahaan.co.id">
                    </div>
                    @error('email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" wire:loading.attr="disabled" wire:target="send" class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-900/15 transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="send">Kirim Tautan Reset</span>
                    <span wire:loading wire:target="send">Mengirim…</span>
                </button>
            </form>
        @endif

        <div class="mt-5 rounded-xl border border-slate-100 bg-slate-50 px-3.5 py-3 text-xs leading-relaxed text-slate-500">
            Demi keamanan, kami tidak memberi tahu apakah suatu email terdaftar. Jika email tidak menerima tautan, hubungi administrator untuk verifikasi akun.
        </div>
    </div>

    <p class="mt-6 text-center text-xs text-slate-500">Asseta · Sistem Manajemen Aset</p>
</div>
