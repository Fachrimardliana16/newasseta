@php
    $editing = $user?->exists ?? false;
    $roleOptions = $roles
        ->mapWithKeys(fn ($role) => [$role->id => \Illuminate\Support\Str::headline($role->name)])
        ->all();
@endphp

<div class="mx-auto max-w-5xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <a href="{{ route('app.admin.users.index') }}" wire:navigate class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-800">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Pengguna
            </a>
            <h1 class="mt-1.5 text-2xl font-semibold tracking-tight text-slate-900">{{ $editing ? 'Ubah Pengguna' : 'Pengguna Baru' }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $editing ? 'Perbarui profil, role, avatar, atau password pengguna.' : 'Buat akun pengguna dan tetapkan satu role akses.' }}</p>
        </div>
        @if ($editing && auth()->user()->can('delete_user') && $user->id !== auth()->id() && (! $user->hasRole('super_admin') || auth()->user()->isSuperAdmin()))
            <button type="button" wire:click="deleteUser" wire:confirm="Hapus pengguna {{ $user->username }}? Tindakan ini tidak dapat dibatalkan." class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-100">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                Hapus
            </button>
        @endif
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</div>
    @endif

    <form wire:submit="save" class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_320px]">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-sm font-semibold text-slate-900">Informasi Akun</h2>
                <p class="mt-0.5 text-xs text-slate-500">Avatar, identitas, dan kredensial login.</p>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-4">
                <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-full border border-slate-200 bg-slate-50">
                    @if ($photo)
                        <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau avatar" class="h-full w-full object-cover">
                    @elseif ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                    @else
                        <span class="text-2xl font-semibold text-blue-900">{{ strtoupper(substr($form['firstname'] ?: 'U', 0, 1)) }}</span>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <label for="user-photo" class="block text-sm font-medium text-slate-700">Avatar</label>
                    <input id="user-photo" type="file" wire:model="photo" accept="image/jpeg,image/png,image/webp" class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                    <div wire:loading wire:target="photo" class="mt-1 text-xs font-medium text-blue-700">Mengunggah…</div>
                    @error('photo') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="user-username" class="mb-1.5 block text-sm font-medium text-slate-700">Username <span class="text-rose-500">*</span></label>
                    <input id="user-username" type="text" wire:model="form.username" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.username') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="user-email" class="mb-1.5 block text-sm font-medium text-slate-700">Email <span class="text-rose-500">*</span></label>
                    <input id="user-email" type="email" wire:model="form.email" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="user-firstname" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Depan <span class="text-rose-500">*</span></label>
                    <input id="user-firstname" type="text" wire:model="form.firstname" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.firstname') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="user-lastname" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Belakang <span class="text-rose-500">*</span></label>
                    <input id="user-lastname" type="text" wire:model="form.lastname" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.lastname') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            @if (! $editing)
                <div class="mt-5 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
                    <div>
                        <label for="user-password" class="mb-1.5 block text-sm font-medium text-slate-700">Password <span class="text-rose-500">*</span></label>
                        <input id="user-password" type="password" wire:model="form.password" autocomplete="new-password" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.password') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="user-password-confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-rose-500">*</span></label>
                        <input id="user-password-confirmation" type="password" wire:model="form.password_confirmation" autocomplete="new-password" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('form.password_confirmation') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif
        </section>

        <div class="space-y-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-900">Role</h2>
                <p class="mt-0.5 text-xs text-slate-500">Maksimal satu role per pengguna.</p>

                @if ($canManageRoles)
                    <x-searchable-select
                        model="form.role_id"
                        :value="$form['role_id'] ?? ''"
                        :options="$roleOptions"
                        placeholder="Tanpa role"
                        :invalid="$errors->has('form.role_id')"
                        live
                        class="mt-4"
                    />
                    @error('form.role_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                @else
                    <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5">
                        <p class="text-sm font-semibold text-slate-800">{{ $roleLabel($currentRoleName) }}</p>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-slate-500">
                            {{ $isSelf ? 'Role akun Anda sendiri tidak dapat diubah dari halaman ini.' : 'Hanya super admin yang dapat mengubah role pengguna.' }}
                        </p>
                    </div>
                @endif

                @if ($needsRolePassword)
                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3">
                        <label for="admin-password-role" class="mb-1.5 block text-xs font-semibold text-amber-900">Konfirmasi password Anda <span class="text-rose-500">*</span></label>
                        <input id="admin-password-role" type="password" wire:model="adminPassword" autocomplete="current-password" class="block w-full rounded-xl border border-amber-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                        <p class="mt-1 text-[11px] text-amber-800">Diperlukan karena perubahan role adalah aksi sensitif.</p>
                        @error('adminPassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                @endif

                @if (! $editing)
                    <label class="mt-4 flex items-start gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5">
                        <input type="checkbox" wire:model="form.verify_email_now" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                        <span>
                            <span class="block text-xs font-semibold text-slate-700">Verifikasi email sekarang</span>
                            <span class="mt-0.5 block text-[11px] text-slate-500">Email langsung dianggap terverifikasi.</span>
                        </span>
                    </label>
                @endif
            </section>

            @if ($editing)
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-semibold text-slate-900">Status Akun</h2>
                    <dl class="mt-3 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-500">Email</dt>
                            <dd>
                                @if ($user->email_verified_at)
                                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">{{ $user->email_verified_at->format('d M Y H:i') }}</span>
                                @else
                                    <span class="rounded-full bg-amber-50 px-2 py-0.5 font-semibold text-amber-700">Belum diverifikasi</span>
                                @endif
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-500">Pegawai</dt>
                            <dd class="truncate text-right font-medium text-slate-700">{{ $user->employee?->name ?? 'Tidak terhubung' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-500">Dibuat</dt>
                            <dd class="font-medium text-slate-700">{{ $user->created_at?->format('d M Y') ?? '-' }}</dd>
                        </div>
                    </dl>

                    @if (! $user->email_verified_at)
                        <button type="button" wire:click="resendVerification" wire:loading.attr="disabled" wire:target="resendVerification" class="mt-3 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100 disabled:cursor-wait disabled:opacity-60">
                            <span wire:loading.remove wire:target="resendVerification">Kirim Ulang Verifikasi</span>
                            <span wire:loading wire:target="resendVerification">Mengirim…</span>
                        </button>
                    @endif
                </section>
            @endif

            <div class="flex flex-col gap-2">
                <button type="submit" wire:loading.attr="disabled" wire:target="save,photo" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                    <svg wire:loading.remove wire:target="save" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    <span wire:loading.remove wire:target="save">{{ $editing ? 'Simpan Perubahan' : 'Buat Pengguna' }}</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
                <a href="{{ route('app.admin.users.index') }}" wire:navigate class="inline-flex w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</a>
            </div>
        </div>
    </form>

    @if ($editing)
        <form wire:submit="updatePassword" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-sm font-semibold text-slate-900">Ubah Password</h2>
                <p class="mt-0.5 text-xs text-slate-500">Password baru minimal 8 karakter. Pengguna tidak perlu memasukkan password lama.</p>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="admin-password" class="mb-1.5 block text-sm font-medium text-slate-700">Password Baru</label>
                    <input id="admin-password" type="password" wire:model="password" autocomplete="new-password" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('password') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="admin-password-confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi Password</label>
                    <input id="admin-password-confirmation" type="password" wire:model="passwordConfirmation" autocomplete="new-password" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('passwordConfirmation') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-4 flex justify-end border-t border-slate-100 pt-4">
                <button type="submit" wire:loading.attr="disabled" wire:target="updatePassword" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 disabled:cursor-wait disabled:opacity-60">
                    <span wire:loading.remove wire:target="updatePassword">Ubah Password</span>
                    <span wire:loading wire:target="updatePassword">Menyimpan…</span>
                </button>
            </div>
        </form>
    @endif
</div>
