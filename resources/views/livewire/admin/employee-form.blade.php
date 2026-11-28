@php $editing = $employee?->exists ?? false; @endphp

<div class="mx-auto max-w-4xl space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <a href="{{ route('app.admin.employees.index') }}" wire:navigate class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-800">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Pegawai
            </a>
            <h1 class="mt-1.5 text-2xl font-semibold tracking-tight text-slate-900">{{ $editing ? 'Ubah Pegawai' : 'Pegawai Baru' }}</h1>
            <p class="mt-1 text-sm text-slate-500">Lengkapi data kepegawaian dan unit kerja.</p>
        </div>
        @if ($editing && auth()->user()->can('delete_employee'))
            <button type="button" wire:click="deleteEmployee" wire:confirm="Hapus pegawai {{ $employee->name }}?" class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-100">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                Hapus
            </button>
        @endif
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</div>
    @endif

    <form wire:submit="save" class="space-y-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-sm font-semibold text-slate-900">Data Pegawai</h2>
                <p class="mt-0.5 text-xs text-slate-500">NIPPAM harus unik. Nama diisi tanpa gelar.</p>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="employee-nippam" class="mb-1.5 block text-sm font-medium text-slate-700">NIPPAM <span class="text-rose-500">*</span></label>
                    <input id="employee-nippam" type="text" wire:model="form.nippam" maxlength="20" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 font-mono text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.nippam') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="employee-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input id="employee-name" type="text" wire:model="form.name" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="employee-location-type" class="mb-1.5 block text-sm font-medium text-slate-700">Lokasi Kerja <span class="text-rose-500">*</span></label>
                    <select id="employee-location-type" wire:model.live="form.work_location_type" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="pusat">Kantor Pusat</option>
                        <option value="cabang">Cabang & Unit</option>
                    </select>
                    @error('form.work_location_type') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            @if ($form['work_location_type'] === 'pusat')
                <div class="mt-4 grid gap-4 rounded-xl border border-slate-200 bg-slate-50/60 p-4 sm:grid-cols-2">
                    <div>
                        <label for="employee-department" class="mb-1.5 block text-sm font-medium text-slate-700">Bagian <span class="text-rose-500">*</span></label>
                        <select id="employee-department" wire:model.live="form.departments_id" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Pilih bagian</option>
                            @foreach ($departments as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('form.departments_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="employee-sub-department" class="mb-1.5 block text-sm font-medium text-slate-700">Sub Bagian</label>
                        <select id="employee-sub-department" wire:model="form.sub_department_id" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" @disabled($subDepartments->isEmpty())>
                            <option value="">Pilih sub bagian</option>
                            @foreach ($subDepartments as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('form.sub_department_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            @else
                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                    <label for="employee-cabang" class="mb-1.5 block text-sm font-medium text-slate-700">Cabang & Unit <span class="text-rose-500">*</span></label>
                    <select id="employee-cabang" wire:model="form.cabang_unit_id" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Pilih cabang atau unit</option>
                        @foreach ($cabangs as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('form.cabang_unit_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            @endif

            <div class="mt-4">
                <div class="mb-1.5 flex items-center justify-between gap-2">
                    <label for="employee-position" class="block text-sm font-medium text-slate-700">Jabatan <span class="text-rose-500">*</span></label>
                    <button type="button" wire:click="openPositionModal" class="text-xs font-semibold text-blue-700 hover:text-blue-900">+ Jabatan baru</button>
                </div>
                <select id="employee-position" wire:model="form.employee_position_id" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Pilih jabatan</option>
                    @foreach ($positions as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
                @error('form.employee_position_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-2 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Akun User</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Opsional. Hubungkan pegawai dengan akun pengguna yang sudah ada.</p>
                </div>
                @if (auth()->user()->can('create_user'))
                    <button type="button" wire:click="openUserModal" class="text-xs font-semibold text-blue-700 hover:text-blue-900">+ Buat user baru</button>
                @endif
            </div>
            <div class="mt-4">
                <label for="employee-user" class="mb-1.5 block text-sm font-medium text-slate-700">User</label>
                <select id="employee-user" wire:model="form.users_id" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Tidak dihubungkan</option>
                    @foreach ($users as $userOption)
                        <option value="{{ $userOption->id }}">{{ $userOption->name }} · {{ $userOption->username }} · {{ $userOption->email }}</option>
                    @endforeach
                </select>
                @error('form.users_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </section>

        <div class="flex flex-wrap items-center justify-end gap-2">
            <a href="{{ route('app.admin.employees.index') }}" wire:navigate class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</a>
            <button type="submit" wire:loading.attr="disabled" wire:target="save" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                <svg wire:loading.remove wire:target="save" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                <span wire:loading.remove wire:target="save">{{ $editing ? 'Simpan Perubahan' : 'Simpan Pegawai' }}</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </button>
        </div>
    </form>

    @if ($showUserModal)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/40 backdrop-blur-sm sm:items-center sm:p-4" wire:click="closeUserModal" x-data @keydown.escape.window="$wire.closeUserModal()">
            <div class="max-h-[92dvh] w-full max-w-lg overflow-y-auto rounded-t-3xl bg-white p-5 shadow-2xl sm:rounded-2xl" wire:click.stop>
                <div class="flex items-start justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Akun User Baru</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Akun langsung diverifikasi dan dipilih untuk pegawai ini.</p>
                    </div>
                    <button type="button" wire:click="closeUserModal" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100" aria-label="Tutup"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <form wire:submit="saveUser" class="mt-4 space-y-3">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="new-user-username" class="mb-1.5 block text-sm font-medium text-slate-700">Username <span class="text-rose-500">*</span></label>
                            <input id="new-user-username" type="text" wire:model="userForm.username" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('userForm.username') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new-user-email" class="mb-1.5 block text-sm font-medium text-slate-700">Email <span class="text-rose-500">*</span></label>
                            <input id="new-user-email" type="email" wire:model="userForm.email" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('userForm.email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new-user-firstname" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Depan <span class="text-rose-500">*</span></label>
                            <input id="new-user-firstname" type="text" wire:model="userForm.firstname" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('userForm.firstname') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new-user-lastname" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Belakang <span class="text-rose-500">*</span></label>
                            <input id="new-user-lastname" type="text" wire:model="userForm.lastname" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('userForm.lastname') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="new-user-role" class="mb-1.5 block text-sm font-medium text-slate-700">Role <span class="text-rose-500">*</span></label>
                        <select id="new-user-role" wire:model="userForm.role_id" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <option value="">Pilih role</option>
                            @foreach ($roles as $roleOption)
                                <option value="{{ $roleOption->id }}">{{ \Illuminate\Support\Str::headline($roleOption->name) }}</option>
                            @endforeach
                        </select>
                        @error('userForm.role_id') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="new-user-password" class="mb-1.5 block text-sm font-medium text-slate-700">Password <span class="text-rose-500">*</span></label>
                            <input id="new-user-password" type="password" wire:model="userForm.password" autocomplete="new-password" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('userForm.password') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new-user-password-confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi <span class="text-rose-500">*</span></label>
                            <input id="new-user-password-confirmation" type="password" wire:model="userForm.password_confirmation" autocomplete="new-password" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            @error('userForm.password_confirmation') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-3">
                        <label for="employee-admin-password" class="mb-1.5 block text-xs font-semibold text-amber-900">Konfirmasi password Anda <span class="text-rose-500">*</span></label>
                        <input id="employee-admin-password" type="password" wire:model="adminPassword" autocomplete="current-password" class="block w-full rounded-xl border border-amber-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                        <p class="mt-1 text-[11px] text-amber-800">Diperlukan untuk membuat akun dengan role.</p>
                        @error('adminPassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" wire:click="closeUserModal" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="saveUser" class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white disabled:cursor-wait disabled:opacity-60">
                            <span wire:loading.remove wire:target="saveUser">Buat & Pilih</span>
                            <span wire:loading wire:target="saveUser">Menyimpan…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showPositionModal)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/40 backdrop-blur-sm sm:items-center sm:p-4" wire:click="closePositionModal" x-data @keydown.escape.window="$wire.closePositionModal()">
            <div class="w-full max-w-md rounded-t-3xl bg-white p-5 shadow-2xl sm:rounded-2xl" wire:click.stop>
                <div class="flex items-start justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Jabatan Baru</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Jabatan akan langsung dipilih untuk pegawai ini.</p>
                    </div>
                    <button type="button" wire:click="closePositionModal" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100" aria-label="Tutup"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <form wire:submit="savePosition" class="mt-4 space-y-3">
                    <div>
                        <label for="position-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Jabatan <span class="text-rose-500">*</span></label>
                        <input id="position-name" type="text" wire:model="positionForm.name" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @error('positionForm.name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="position-desc" class="mb-1.5 block text-sm font-medium text-slate-700">Keterangan</label>
                        <textarea id="position-desc" rows="2" wire:model="positionForm.desc" class="block w-full resize-y rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"></textarea>
                        @error('positionForm.desc') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" wire:click="closePositionModal" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600">Batal</button>
                        <button type="submit" class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
