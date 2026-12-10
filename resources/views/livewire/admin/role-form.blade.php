@php $editing = $role?->exists ?? false; @endphp

<div class="mx-auto max-w-6xl space-y-5" x-data="{ search: '' }">
    <div>
        <a href="{{ route('app.admin.roles.index') }}" wire:navigate class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Role
        </a>
        <h1 class="mt-1.5 text-2xl font-semibold tracking-tight text-slate-900">{{ $editing ? 'Ubah Role' : 'Role Baru' }}</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">Tentukan nama role dan izin yang dimiliki.</p>
    </div>

    <form wire:submit="save" class="space-y-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="role-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Role <span class="text-rose-600">*</span></label>
                    <input id="role-name" type="text" wire:model="form.name" placeholder="Contoh: admin" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="role-guard" class="mb-1.5 block text-sm font-medium text-slate-700">Guard <span class="text-rose-600">*</span></label>
                    <input id="role-guard" type="text" wire:model.live.debounce.400ms="form.guard_name" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @error('form.guard_name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <div>
                    <p class="text-sm font-semibold text-slate-800">Matriks Permission</p>
                    <p class="mt-0.5 text-xs text-slate-500">{{ count($selectedPermissions) }} izin dipilih dari {{ collect($permissionGroups)->sum(fn ($group) => count($group['items'])) }} izin tersedia.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" wire:click="selectAll" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">Pilih Semua</button>
                    <button type="button" wire:click="clearAll" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">Kosongkan</button>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Permission</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Centang izin yang boleh dilakukan oleh role ini.</p>
                </div>
                <div class="relative w-full sm:w-64">
                    <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    <input type="search" x-model="search" placeholder="Filter permission…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>
            @error('form.permissions') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror

            @if ($permissionGroups === [])
                <p class="mt-5 rounded-xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500">Tidak ada permission untuk guard ini.</p>
            @else
                <div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($permissionGroups as $group)
                        <details class="group rounded-xl border border-slate-200 bg-slate-50/40" open>
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-2 px-3 py-2.5 text-xs font-semibold text-slate-700">
                                <span>{{ $group['label'] }}</span>
                                <span class="rounded-full bg-white px-2 py-0.5 text-xs font-semibold text-slate-500">{{ count($group['items']) }}</span>
                            </summary>
                            <div class="space-y-1.5 border-t border-slate-200 px-3 py-2.5">
                                @foreach ($group['items'] as $permission)
                                    <label
                                        class="flex cursor-pointer items-start gap-2 rounded-lg px-1.5 py-1 text-xs text-slate-600 transition hover:bg-white"
                                        data-search="{{ strtolower($group['label'].' '.$permission['label'].' '.$permission['name']) }}"
                                        x-show="search === '' || $el.dataset.search.includes(search.toLowerCase())"
                                    >
                                        <label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" value="{{ $permission['name'] }}" wire:model="form.permissions" class="mt-0.5 h-3.5 w-3.5 rounded border-slate-300 text-blue-700 focus:ring-blue-500"></label>
                                        <span class="min-w-0">
                                            <span class="block font-medium text-slate-700">{{ $permission['label'] }}</span>
                                            <span class="block truncate font-mono text-xs text-slate-500" title="{{ $permission['name'] }}">{{ $permission['name'] }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0 flex-1">
                <label for="role-admin-password" class="mb-1.5 block text-sm font-semibold text-amber-900">Konfirmasi password Anda <span class="text-rose-600">*</span></label>
                <input id="role-admin-password" type="password" wire:model="adminPassword" autocomplete="current-password" class="block w-full rounded-xl border border-amber-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                <p class="mt-1 text-xs text-amber-800">Diperlukan untuk menyimpan perubahan nama, guard, atau permission role.</p>
                @error('adminPassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-wrap items-center justify-end gap-2">
                <a href="{{ route('app.admin.roles.index') }}" wire:navigate class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</a>
            <button type="submit" wire:loading.attr="disabled" wire:target="save" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="save" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                <span wire:loading.remove wire:target="save">{{ $editing ? 'Simpan Role' : 'Buat Role' }}</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            </div>
        </div>
    </form>
</div>
