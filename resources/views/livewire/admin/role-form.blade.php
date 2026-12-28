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

    <form wire:submit="save" data-password-gate-skip class="space-y-5">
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

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Menu Navigasi Role</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Atur menu yang tampil dan urutannya untuk role ini. Bila belum diubah, menu memakai pengaturan bawaan saat ini.</p>
                </div>
                <button type="button" wire:click="resetMenuConfig" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">Reset ke default</button>
            </div>

            <div class="mt-4 grid gap-4 xl:grid-cols-2">
                @foreach ($menuScopes as $scopeKey => $scope)
                    @php
                        $menuItems = $scope['items'];
                        $menuIndexes = [];
                        foreach ($menuItems as $flatIndex => $menuItem) {
                            $menuIndexes[$menuItem['key']] = $flatIndex;
                        }
                        $groupedMenu = collect($menuItems)->groupBy('group');
                    @endphp
                    <div class="min-w-0 rounded-xl border border-slate-200 bg-slate-50/40 p-3">
                        <div class="mb-3">
                            <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-700">{{ $scope['title'] }}</h3>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $scope['description'] }}</p>
                        </div>

                        <div class="space-y-2">
                            @foreach ($groupedMenu as $groupLabel => $items)
                                <details class="rounded-xl border border-slate-200 bg-white" open>
                                    <summary class="flex cursor-pointer list-none items-center justify-between gap-2 px-3 py-2 text-xs font-semibold text-slate-700">
                                        <span>{{ $groupLabel }}</span>
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-500">{{ $items->count() }}</span>
                                    </summary>
                                    <div class="space-y-1 border-t border-slate-100 p-2">
                                        @foreach ($items as $item)
                                            @php
                                                $flatIndex = $menuIndexes[$item['key']] ?? 0;
                                                $isFirst = $loop->first;
                                                $isLast = $loop->last;
                                            @endphp
                                            <div wire:key="role-menu-{{ $scopeKey }}-{{ $item['key'] }}" class="flex items-center gap-2 rounded-lg border border-slate-100 px-2 py-1.5">
                                                <label class="tap-target inline-flex cursor-pointer items-center justify-center">
                                                    <input type="checkbox" wire:model="menuForm.{{ $scopeKey }}.{{ $flatIndex }}.visible" class="h-3.5 w-3.5 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                                                </label>
                                                <span class="min-w-0 flex-1 truncate text-xs font-medium {{ $item['visible'] ? 'text-slate-800' : 'text-slate-400 line-through' }}">{{ $item['label'] }}</span>
                                                <button type="button" wire:click="moveMenuItem('{{ $scopeKey }}', '{{ $item['key'] }}', -1)" @disabled($isFirst) class="inline-flex h-7 w-7 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 disabled:cursor-not-allowed disabled:opacity-30" title="Naikkan" aria-label="Naikkan {{ $item['label'] }}">
                                                    <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/></svg>
                                                </button>
                                                <button type="button" wire:click="moveMenuItem('{{ $scopeKey }}', '{{ $item['key'] }}', 1)" @disabled($isLast) class="inline-flex h-7 w-7 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 disabled:cursor-not-allowed disabled:opacity-30" title="Turunkan" aria-label="Turunkan {{ $item['label'] }}">
                                                    <svg aria-hidden="true" focusable="false" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="mt-3 text-xs text-slate-500">Menu hanya tampil bila role juga memiliki izin untuk membuka halaman tersebut. Menu baru yang ditambahkan di masa depan otomatis tampil kecuali Anda menyembunyikannya di sini.</p>
        </section>

        <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs leading-relaxed text-slate-500">Menyimpan perubahan nama, guard, permission, atau menu role akan meminta konfirmasi password.</p>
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

    <x-password-modal
        :show="$showPasswordModal"
        action="save"
        cancel-action="closePasswordModal"
        :title="$editing ? 'Konfirmasi Simpan Role' : 'Konfirmasi Buat Role'"
        description="Masukkan password akun Anda untuk menyimpan perubahan role."
        submit-label="Konfirmasi & Simpan"
        loading-label="Menyimpan…"
    />
</div>
