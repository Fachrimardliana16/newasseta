<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <a href="{{ route('app.dashboard') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Dashboard
        </a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Profil Saya</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">Data akun dan keamanan akun.</p>
    </div>

    <form wire:submit="saveProfile" class="space-y-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="mt-0.5 h-8 w-1 shrink-0 rounded-full bg-blue-900"></span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Informasi Profil</h2>
                    <p class="text-xs text-slate-500">Nama, username, email, dan foto profil.</p>
                </div>
            </div>

            @if ($profileMessage !== '')
                <div class="mt-4 rounded-xl border px-4 py-3 text-sm {{ $profileMessageType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $profileMessage }}</div>
            @endif

            <div class="mt-5 flex flex-wrap items-center gap-4">
                <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-full border border-slate-200 bg-slate-50">
                    @if ($photo)
                        <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau foto" class="h-full w-full object-cover">
                    @elseif ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                    @else
                        <span class="text-2xl font-semibold text-blue-900">{{ strtoupper(substr($user->firstname ?? 'U', 0, 1)) }}</span>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <label for="photo" class="block text-sm font-medium text-slate-700">Foto Profil</label>
                    <input id="photo" type="file" wire:model="photo" accept="image/jpeg,image/png,image/webp" class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                    <p class="mt-1.5 text-xs text-slate-500">JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                    <div wire:loading wire:target="photo" class="mt-1 text-xs font-medium text-blue-700">Mengunggah…</div>
                    @error('photo') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="firstname" class="block text-sm font-medium text-slate-700">Nama Depan <span class="text-rose-600">*</span></label>
                    <input id="firstname" type="text" wire:model="form.firstname" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.firstname') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="lastname" class="block text-sm font-medium text-slate-700">Nama Belakang</label>
                    <input id="lastname" type="text" wire:model="form.lastname" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.lastname') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700">Username <span class="text-rose-600">*</span></label>
                    <input id="username" type="text" wire:model="form.username" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.username') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email <span class="text-rose-600">*</span></label>
                    <input id="email" type="email" inputmode="email" wire:model="form.email" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-5 flex justify-end border-t border-slate-100 pt-4">
                <button type="submit" wire:loading.attr="disabled" wire:target="saveProfile,photo" class="rounded-xl bg-blue-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="saveProfile">Simpan Profil</span>
                    <span wire:loading wire:target="saveProfile">Menyimpan…</span>
                </button>
            </div>
        </section>
    </form>

    <form wire:submit="savePassword" class="space-y-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="mt-0.5 h-8 w-1 shrink-0 rounded-full bg-slate-900"></span>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Ganti Password</h2>
                    <p class="text-xs text-slate-500">Gunakan minimal 8 karakter.</p>
                </div>
            </div>

            @if ($passwordMessage !== '')
                <div class="mt-4 rounded-xl border px-4 py-3 text-sm {{ $passwordMessageType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $passwordMessage }}</div>
            @endif

            <div class="mt-5 grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="current-password" class="block text-sm font-medium text-slate-700">Password Saat Ini <span class="text-rose-600">*</span></label>
                    <input id="current-password" type="password" wire:model="currentPassword" autocomplete="current-password" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('currentPassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="new-password" class="block text-sm font-medium text-slate-700">Password Baru <span class="text-rose-600">*</span></label>
                    <input id="new-password" type="password" wire:model="newPassword" autocomplete="new-password" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('newPassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="new-password-confirmation" class="block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-600">*</span></label>
                    <input id="new-password-confirmation" type="password" wire:model="newPasswordConfirmation" autocomplete="new-password" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>

            <div class="mt-5 flex justify-end border-t border-slate-100 pt-4">
                <button type="submit" wire:loading.attr="disabled" wire:target="savePassword" class="rounded-xl bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="savePassword">Ubah Password</span>
                    <span wire:loading wire:target="savePassword">Menyimpan…</span>
                </button>
            </div>
        </section>
    </form>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Verifikasi Dua Faktor (2FA)</h2>
                <p class="mt-0.5 text-xs text-slate-500">Lapisan keamanan tambahan saat masuk menggunakan aplikasi autentikator.</p>
            </div>
            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ auth()->user()?->hasEnabledTwoFactorAuthentication() ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-amber-50 text-amber-700 ring-amber-200' }}">
                {{ auth()->user()?->hasEnabledTwoFactorAuthentication() ? 'Aktif' : 'Belum aktif' }}
            </span>
        </div>

        @if (! auth()->user()?->hasEnabledTwoFactorAuthentication())
            <a href="{{ route('app.two-factor.setup') }}" wire:navigate class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                Aktifkan 2FA
            </a>
        @elseif (auth()->user()?->requiresTwoFactorAuthentication())
            <p class="mt-3 text-xs text-slate-500">2FA wajib aktif untuk akun administrator. Simpan kode pemulihan di tempat aman.</p>
        @endif

        @if (auth()->user()?->hasEnabledTwoFactorAuthentication())
            <form wire:submit="regenerateRecoveryCodes" class="mt-4 flex flex-wrap items-end gap-3 border-t border-slate-100 pt-4">
                <div class="min-w-0 flex-1 sm:max-w-xs">
                    <label for="recovery-password" class="block text-sm font-medium text-slate-700">Password saat ini</label>
                    <input id="recovery-password" type="password" wire:model="recoveryPassword" autocomplete="current-password" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" placeholder="Untuk membuat kode baru">
                    @error('recoveryPassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" wire:loading.attr="disabled" wire:target="regenerateRecoveryCodes" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="regenerateRecoveryCodes">Buat ulang kode pemulihan</span>
                    <span wire:loading wire:target="regenerateRecoveryCodes">Membuat…</span>
                </button>
            </form>

            @if ($recoveryMessage !== '')
                <p class="mt-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800">{{ $recoveryMessage }}</p>
            @endif

            @if ($newRecoveryCodes !== [])
                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach ($newRecoveryCodes as $recoveryCode)
                        <code class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-center font-mono text-sm tracking-widest text-slate-800">{{ $recoveryCode }}</code>
                    @endforeach
                </div>
            @endif
        @endif
    </section>
</div>
