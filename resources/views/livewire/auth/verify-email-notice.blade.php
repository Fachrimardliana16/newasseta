<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-900/5 sm:p-8">
    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-700">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
    </span>
    <h1 class="mt-5 text-2xl font-semibold tracking-tight text-slate-900">Verifikasi email Anda</h1>
    <p class="mt-2 text-sm leading-relaxed text-slate-500">Kami sudah mengirim tautan verifikasi ke <strong class="font-medium text-slate-700">{{ auth()->user()?->email }}</strong>. Buka tautan tersebut sebelum mengakses aplikasi.</p>

    @if (session('status'))
        <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
    @endif

    <div class="mt-6 flex flex-wrap items-center gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">Kirim Ulang Tautan</button>
        </form>
        <form method="POST" action="{{ route('app.logout') }}">
            @csrf
            <button type="submit" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Keluar</button>
        </form>
    </div>
</div>
