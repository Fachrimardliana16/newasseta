<div class="space-y-5" x-data="{ filtersOpen: {{ $q !== '' ? 'true' : 'false' }} }">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Akses</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Role & Permission</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Role pengguna dan matriks izin per resource.</p>
        </div>
        <div class="flex w-full items-center gap-2 sm:w-auto">
            <button type="button" @click="filtersOpen = !filtersOpen" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 sm:flex-none">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                Cari
            </button>
            @if ($canManageRoles && auth()->user()->can('create_shield::role'))
                <a href="{{ route('app.admin.roles.create') }}" wire:navigate class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-blue-900 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 sm:flex-none">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Role
                </a>
            @endif
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</div>
    @endif

    @if ($canManageRoles && count($selected) > 0)
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
            <span><strong>{{ count($selected) }}</strong> role dipilih</span>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">Batal pilih</button>
                <button type="button" wire:click="bulkDelete" wire:loading.attr="disabled" wire:confirm="Hapus semua role yang dipilih?" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus terpilih</button>
            </div>
        </div>
    @endif

    <div x-cloak x-show="filtersOpen" x-transition.origin.top class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="relative">
            <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
            <input type="search" wire:model.live.debounce.300ms="q" placeholder="Cari nama role…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
        </div>
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll relative w-full">
            <table class="w-full min-w-[760px] table-fixed text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        @if ($canManageRoles)
                            <th class="w-10 px-4 py-3"><label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih semua role di halaman ini"></label></th>
                        @endif
                        <th scope="col" class="px-4 py-3"><button type="button" wire:click="sortBy('name')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Role @if ($sort === 'name')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[130px] px-4 py-3"><button type="button" wire:click="sortBy('guard_name')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Guard @if ($sort === 'guard_name')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[145px] px-4 py-3"><button type="button" wire:click="sortBy('permissions_count')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Permission @if ($sort === 'permissions_count')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[110px] px-4 py-3"><button type="button" wire:click="sortBy('users_count')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Pengguna @if ($sort === 'users_count')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[110px] px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($roles as $role)
                        <tr wire:key="admin-role-{{ $role->id }}" class="transition hover:bg-slate-50/70">
                            @if ($canManageRoles)
                                <td class="px-4 py-3 align-top"><input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $role->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih role {{ $role->name }}"></td>
                            @endif
                            <td class="px-4 py-3 align-top">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-800">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z"/></svg>
                                    </span>
                                    <span class="font-medium text-slate-900">{{ $roleLabel($role->name) }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600">{{ $role->guard_name }}</span>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold tabular-nums text-emerald-700">{{ number_format($role->permissions_count, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-4 py-3 align-top tabular-nums text-slate-600">{{ number_format($role->users_count, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 align-top">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($canManageRoles && $role->name !== $superAdminName)
                                        @can('update_shield::role')
                                            <a href="{{ route('app.admin.roles.edit', $role) }}" wire:navigate class="rounded-lg p-1.5 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700" title="Ubah role" aria-label="Ubah role {{ $role->name }}">
                                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                                            </a>
                                        @endcan
                                        @can('delete_shield::role')
                                            <button type="button" wire:click="delete('{{ $role->id }}')" wire:confirm="Hapus role {{ $role->name }}?" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus role" aria-label="Hapus role {{ $role->name }}">
                                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                                            </button>
                                        @endcan
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $canManageRoles ? 6 : 5 }}" class="px-4 py-14 text-center text-sm text-slate-500">Tidak ada role yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($roles->hasPages())
            <div class="md:col-span-2 border-t border-slate-100 px-4 py-3"><x-table-pagination :paginator="$roles" /></div>
        @endif
    </div>

    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($roles as $role)
            <article wire:key="admin-role-mobile-{{ $role->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex min-w-0 items-start gap-2">
                        @if ($canManageRoles)
                            <input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $role->id }}" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih role {{ $role->name }}">
                        @endif
                        <div class="min-w-0">
                        <h2 class="truncate text-sm font-semibold text-slate-900">{{ $roleLabel($role->name) }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $role->guard_name }} · {{ $role->users_count }} pengguna</p>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700">{{ $role->permissions_count }} izin</span>
                </div>
                <div class="mt-3 flex justify-end gap-1 border-t border-slate-100 pt-3">
                    @if ($canManageRoles && $role->name !== $superAdminName)
                        @can('update_shield::role')
                            <a href="{{ route('app.admin.roles.edit', $role) }}" wire:navigate class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50">Ubah</a>
                        @endcan
                        @can('delete_shield::role')
                            <button type="button" wire:click="delete('{{ $role->id }}')" wire:confirm="Hapus role {{ $role->name }}?" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                        @endcan
                    @endif
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-12 text-center text-sm text-slate-500">Tidak ada role yang cocok.</div>
        @endforelse
        @if ($roles->hasPages())
            <x-table-pagination :paginator="$roles" />
        @endif
    </div>
</div>
