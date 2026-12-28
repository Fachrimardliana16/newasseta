<div class="min-w-0 space-y-5" x-data="{ filtersOpen: {{ $q !== '' ? 'true' : 'false' }} }">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Akses</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Manajemen Pengguna</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Akun, role, dan status verifikasi email.</p>
        </div>
        <div class="flex w-full items-center gap-2 sm:w-auto">
            <button type="button" @click="filtersOpen = !filtersOpen" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 sm:flex-none">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                Cari
            </button>
            @can('create_user')
                <a href="{{ route('app.admin.users.create') }}" wire:navigate class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-blue-900 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 sm:flex-none">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Pengguna
                </a>
            @endcan
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</div>
    @endif

    <div class="grid grid-cols-2 gap-2 sm:gap-3 xl:grid-cols-4">
        <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Total Pengguna</p>
            <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-slate-900 sm:mt-2 sm:text-2xl">{{ number_format($stats['total'], 0, ',', '.') }}</p>
            <p class="mt-0.5 text-[11px] leading-snug text-slate-500 sm:text-xs">Akun terlihat oleh Anda</p>
        </div>
        <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Terverifikasi</p>
            <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-emerald-700 sm:mt-2 sm:text-2xl">{{ number_format($stats['verified'], 0, ',', '.') }}</p>
            <p class="mt-0.5 text-[11px] leading-snug text-slate-500 sm:text-xs">Email sudah diverifikasi</p>
        </div>
        <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Belum Verifikasi</p>
            <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums {{ $stats['unverified'] > 0 ? 'text-amber-700' : 'text-slate-900' }} sm:mt-2 sm:text-2xl">{{ number_format($stats['unverified'], 0, ',', '.') }}</p>
            <p class="mt-0.5 text-[11px] leading-snug text-slate-500 sm:text-xs">Perlu tindakan admin</p>
        </div>
        <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <p class="break-words text-[11px] font-medium uppercase leading-tight tracking-wide text-slate-500 sm:text-xs">Role Aktif</p>
            <p class="mt-1.5 break-words text-xl font-semibold leading-tight tabular-nums text-blue-700 sm:mt-2 sm:text-2xl">{{ number_format($roleTabs->count(), 0, ',', '.') }}</p>
            <p class="mt-0.5 text-[11px] leading-snug text-slate-500 sm:text-xs">Role dengan pengguna</p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex flex-wrap gap-1.5">
            <button type="button" wire:click="$set('tab', 'all')" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $tab === 'all' ? 'bg-blue-900 text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-inset ring-slate-200 hover:bg-slate-50' }}">
                Semua ({{ number_format($stats['total'], 0, ',', '.') }})
            </button>
            @foreach ($roleTabs as $role)
                <button type="button" wire:click="$set('tab', '{{ $role->name }}')" class="max-w-full whitespace-normal break-words rounded-lg px-3 py-1.5 text-left text-xs font-semibold transition {{ $tab === $role->name ? 'bg-blue-900 text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-inset ring-slate-200 hover:bg-slate-50' }}">
                    {{ $roleLabel($role->name) }} ({{ number_format($roleCounts[$role->name] ?? 0, 0, ',', '.') }})
                </button>
            @endforeach
        </div>
        <p class="text-xs text-slate-500">{{ $users->total() }} pengguna</p>
    </div>

    @if (count($selected) > 0)
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
            <span><strong>{{ count($selected) }}</strong> pengguna dipilih</span>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">Batal pilih</button>
                @can('delete_user')
                    <button type="button" wire:click="bulkDelete" wire:loading.attr="disabled" wire:confirm="Hapus semua pengguna yang dipilih?" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus terpilih</button>
                @endcan
            </div>
        </div>
    @endif

    <div x-cloak x-show="filtersOpen" x-transition.origin.top class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="relative">
            <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
            <input type="search" wire:model.live.debounce.300ms="q" placeholder="Cari username, email, nama, atau pegawai…" class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
        </div>
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll relative w-full">
            <table class="w-full min-w-[1080px] table-fixed text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="w-10 px-4 py-3">
                            <label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih semua pengguna di halaman ini"></label>
                        </th>
                        <th scope="col" class="px-4 py-3">
                            <button type="button" wire:click="sortBy('username')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Pengguna @if ($sort === 'username')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th scope="col" class="w-[210px] px-4 py-3">
                            <button type="button" wire:click="sortBy('email')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Email @if ($sort === 'email')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th scope="col" class="w-[135px] px-4 py-3">Role</th>
                        <th scope="col" class="w-[165px] px-4 py-3">Pegawai</th>
                        <th scope="col" class="w-[150px] px-4 py-3">
                            <button type="button" wire:click="sortBy('last_login_at')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Login Terakhir @if ($sort === 'last_login_at')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th scope="col" class="w-[125px] px-4 py-3">
                            <button type="button" wire:click="sortBy('email_verified_at')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Email Verified @if ($sort === 'email_verified_at')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button>
                        </th>
                        <th scope="col" class="w-[125px] px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        @php $avatar = $user->getFirstMediaUrl('avatars', 'thumb'); @endphp
                        <tr wire:key="admin-user-{{ $user->id }}" class="transition hover:bg-slate-50/70">
                            <td class="px-4 py-3 align-top">
                                <input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $user->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih {{ $user->username }}">
                            </td>
                            <td class="px-4 py-3 align-top">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-blue-600 to-blue-900 text-xs font-semibold text-white">
                                        @if ($avatar)
                                            <img src="{{ $avatar }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                                        @else
                                            {{ strtoupper(substr($user->firstname ?: $user->username, 0, 1)) }}
                                        @endif
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate font-medium text-slate-900" title="{{ $user->name }}">{{ $user->name }}</p>
                                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $user->username }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <span class="block truncate text-slate-600" title="{{ $user->email }}">{{ $user->email }}</span>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($user->roles as $role)
                                        <span class="inline-flex rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">{{ $roleLabel($role->name) }}</span>
                                    @empty
                                        <span class="text-xs text-slate-500">Tanpa role</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-4 py-3 align-top">
                                @if ($user->employee)
                                    <span class="inline-flex max-w-full truncate rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200" title="{{ $user->employee->name }}">{{ $user->employee->name }}</span>
                                @else
                                    <span class="text-xs text-slate-500">Tidak terhubung</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-top text-xs text-slate-600">
                                {{ $user->last_login_at?->format('d M Y H:i') ?? 'Belum pernah' }}
                            </td>
                            <td class="px-4 py-3 align-top">
                                @if ($user->email_verified_at)
                                    <span class="text-xs font-medium text-emerald-700">{{ $user->email_verified_at->format('d M Y') }}</span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Belum</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-top">
                                <div class="flex items-center justify-end gap-1">
                                    @if (! $user->email_verified_at && $isSuperAdmin)
                                        <button type="button" wire:click="verifyEmail('{{ $user->id }}')" wire:confirm="Verifikasi akun {{ $user->username }}?" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700" title="Verifikasi akun" aria-label="Verifikasi akun {{ $user->username }}">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </button>
                                    @endif
                                    @can('update_user')
                                        <a href="{{ route('app.admin.users.edit', $user) }}" wire:navigate class="rounded-lg p-1.5 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700" title="Ubah pengguna" aria-label="Ubah pengguna {{ $user->username }}">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                                        </a>
                                    @endcan
                                    @can('delete_user')
                                        @if (! $user->hasRole('super_admin') || $isSuperAdmin)
                                            <button type="button" wire:click="delete('{{ $user->id }}')" wire:confirm="Hapus pengguna {{ $user->username }}?" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus pengguna" aria-label="Hapus pengguna {{ $user->username }}">
                                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                                            </button>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-14 text-center text-sm text-slate-500">Tidak ada pengguna yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="md:col-span-2 border-t border-slate-100 px-4 py-3"><x-table-pagination :paginator="$users" /></div>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($users as $user)
            @php $avatar = $user->getFirstMediaUrl('avatars', 'thumb'); @endphp
            <article wire:key="admin-user-mobile-{{ $user->id }}" class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex min-w-0 flex-1 items-center gap-2.5">
                        <input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $user->id }}" class="h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih {{ $user->username }}">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-blue-600 to-blue-900 text-xs font-semibold text-white">
                            @if ($avatar)
                                <img src="{{ $avatar }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                            @else
                                {{ strtoupper(substr($user->firstname ?: $user->username, 0, 1)) }}
                            @endif
                        </span>
                        <div class="min-w-0">
                            <h2 class="truncate text-sm font-semibold text-slate-900">{{ $user->name }}</h2>
                            <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                        </div>
                    </div>
                    @if ($user->email_verified_at)
                        <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">Verified</span>
                    @else
                        <span class="shrink-0 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Belum</span>
                    @endif
                </div>
                <p class="mt-2 text-xs text-slate-500">Login terakhir: {{ $user->last_login_at?->format('d M Y H:i') ?? 'Belum pernah' }}</p>
                <div class="mt-3 flex min-w-0 flex-wrap gap-1.5">
                    @foreach ($user->roles as $role)
                        <span class="max-w-full truncate rounded-full bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-200" title="{{ $roleLabel($role->name) }}">{{ $roleLabel($role->name) }}</span>
                    @endforeach
                    @if ($user->employee)
                        <span class="max-w-full truncate rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700" title="{{ $user->employee->name }}">{{ $user->employee->name }}</span>
                    @endif
                </div>
                <div class="mt-3 flex flex-wrap items-center justify-end gap-1 border-t border-slate-100 pt-3">
                    @if (! $user->email_verified_at && $isSuperAdmin)
                        <button type="button" wire:click="verifyEmail('{{ $user->id }}')" wire:confirm="Verifikasi akun {{ $user->username }}?" class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-50">Verifikasi</button>
                    @endif
                    @can('update_user')
                        <a href="{{ route('app.admin.users.edit', $user) }}" wire:navigate class="rounded-lg p-2 text-slate-500 hover:bg-blue-50 hover:text-blue-700" aria-label="Ubah pengguna {{ $user->username }}">
                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                        </a>
                    @endcan
                    @can('delete_user')
                        @if (! $user->hasRole('super_admin') || $isSuperAdmin)
                            <button type="button" wire:click="delete('{{ $user->id }}')" wire:confirm="Hapus pengguna {{ $user->username }}?" class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600" aria-label="Hapus pengguna {{ $user->username }}">
                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                            </button>
                        @endif
                    @endcan
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-12 text-center text-sm text-slate-500">Tidak ada pengguna yang cocok.</div>
        @endforelse
        @if ($users->hasPages())
            <div class="md:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <x-table-pagination :paginator="$users" />
            </div>
        @endif
    </div>
</div>
