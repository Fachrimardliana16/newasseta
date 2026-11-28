<div x-data="{ filtersOpen: false }" class="space-y-5">
    @php $activeFilters = $q !== '' ? 1 : 0; @endphp
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $config['title'] }}</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola data referensi {{ strtolower($config['title']) }}.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <p class="mr-1 text-xs text-slate-400">{{ $records->total() }} data</p>
            <button
                type="button"
                @click="filtersOpen = !filtersOpen"
                :aria-expanded="filtersOpen.toString()"
                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                Cari
                @if ($activeFilters > 0)
                    <span class="rounded-full bg-blue-900 px-1.5 py-0.5 text-[10px] font-semibold text-white">{{ $activeFilters }}</span>
                @endif
            </button>
            @can('create_'.$config['permission'])
            <button type="button" wire:click="openCreate" class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">
                + Tambah
            </button>
            @endcan
        </div>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }}">
            {{ $flashMessage }}
        </div>
    @endif

    <div x-cloak x-show="filtersOpen" x-transition class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="mb-3 flex items-center justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pencarian</p>
            <button type="button" @click="filtersOpen = false" class="text-xs font-medium text-slate-400 hover:text-slate-700">Tutup</button>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-0 flex-1">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                <input
                    type="search"
                    wire:model.live.debounce.300ms="q"
                    placeholder="Cari data…"
                    class="block w-full rounded-xl border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >
            </div>
            <button type="button" wire:click="resetFilters" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                Reset
            </button>
        </div>
    </div>

    {{-- Mobile cards --}}
    <div class="space-y-3 md:hidden">
        @forelse ($records as $record)
            @php
                $titleKey = $config['mobile_title'] ?? $config['columns'][0]['key'];
                $subtitleKey = $config['mobile_subtitle'] ?? null;
            @endphp

            <article wire:key="master-mobile-{{ $record->getKey() }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-900">{{ data_get($record, $titleKey) ?? '-' }}</p>
                    @if ($subtitleKey)
                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ data_get($record, $subtitleKey) ?? '-' }}</p>
                    @endif
                </div>

                <dl class="mt-3 grid grid-cols-2 gap-x-3 gap-y-2 border-t border-slate-100 pt-3 text-xs">
                    @foreach ($config['columns'] as $column)
                        @if (in_array($column['key'], array_filter([$titleKey, $subtitleKey]), true))
                            @continue
                        @endif
                        @php $value = data_get($record, $column['key']); @endphp
                        <div class="min-w-0 {{ ($column['key'] === 'desc') ? 'col-span-2' : '' }}">
                            <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-400">{{ $column['label'] }}</dt>
                            <dd class="mt-0.5 truncate text-slate-700">
                                @if (($column['format'] ?? null) === 'bool')
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[10px] font-medium {{ $value ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $value ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $value ? 'Ya' : 'Tidak' }}
                                    </span>
                                @else
                                    {{ $value ?? '-' }}
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>

                <div class="mt-3 flex justify-end gap-2">
                    @can('update_'.$config['permission'])
                        <button type="button" wire:click="openEdit('{{ $record->getKey() }}')" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">Edit</button>
                    @endcan
                    @can('delete_'.$config['permission'])
                        <button type="button" wire:click="delete('{{ $record->getKey() }}')" wire:confirm="Hapus data ini?" class="rounded-xl border border-rose-200 px-3 py-2 text-xs font-medium text-rose-600">Hapus</button>
                    @endcan
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm">
                <p class="text-sm font-medium text-slate-900">Belum ada data</p>
                <p class="mt-1 text-xs text-slate-500">Tambahkan data referensi lewat tombol Tambah.</p>
            </div>
        @endforelse

        @if ($records->hasPages())
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <x-table-pagination :paginator="$records" />
            </div>
        @endif
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
        <p class="border-b border-slate-100 px-4 py-2 text-[11px] text-slate-400 sm:hidden">Geser tabel ke samping untuk melihat kolom lainnya.</p>
        <div class="relative w-full overflow-x-auto">
            <table class="w-full min-w-[680px] divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                    <tr>
                        @foreach ($config['columns'] as $column)
                            <th class="whitespace-nowrap px-5 py-3.5 {{ $loop->first ? 'pl-6' : '' }}">{{ $column['label'] }}</th>
                        @endforeach
                        <th class="py-3.5 pl-5 pr-6 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($records as $record)
                        <tr wire:key="master-{{ $record->getKey() }}" class="transition hover:bg-slate-50/60">
                            @foreach ($config['columns'] as $column)
                                @php $value = data_get($record, $column['key']); @endphp
                                <td class="max-w-xs truncate px-5 py-4 align-middle {{ $loop->first ? 'pl-6 font-medium text-slate-900' : 'text-slate-600' }}">
                                    @if (($column['format'] ?? null) === 'bool')
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-medium {{ $value ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $value ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                            {{ $value ? 'Ya' : 'Tidak' }}
                                        </span>
                                    @else
                                        {{ $value ?? '-' }}
                                    @endif
                                </td>
                            @endforeach
                            <td class="whitespace-nowrap py-4 pl-5 pr-6 text-right align-middle">
                                <div class="flex items-center justify-end gap-1">
                                    @can('update_'.$config['permission'])
                                        <button type="button" wire:click="openEdit('{{ $record->getKey() }}')" title="Edit" aria-label="Edit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </button>
                                    @endcan
                                    @can('delete_'.$config['permission'])
                                        <button type="button" wire:click="delete('{{ $record->getKey() }}')" wire:confirm="Hapus data ini?" title="Hapus" aria-label="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($config['columns']) + 1 }}" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                                </div>
                                <p class="mt-3 text-sm font-medium text-slate-900">Belum ada data</p>
                                <p class="mt-1 text-xs text-slate-500">Tambahkan data referensi lewat tombol Tambah.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        <x-table-pagination :paginator="$records" />
    </div>

    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
                <h2 class="text-lg font-semibold text-slate-900">
                    {{ $editingId ? 'Edit' : 'Tambah' }} {{ $config['title'] }}
                </h2>

                <form wire:submit="save" class="mt-4 space-y-4">
                    @foreach ($config['fields'] as $field)
                        @php $type = $field['type'] ?? 'text'; @endphp
                        <div wire:key="field-{{ $field['key'] }}">
                            <label for="field-{{ $field['key'] }}" class="block text-sm font-medium text-slate-700">
                                {{ $field['label'] }}
                                @if ($field['required'] ?? false)
                                    <span class="text-rose-500">*</span>
                                @endif
                            </label>

                            @if ($type === 'textarea')
                                <textarea
                                    id="field-{{ $field['key'] }}"
                                    wire:model="form.{{ $field['key'] }}"
                                    rows="3"
                                    class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                                ></textarea>
                            @elseif ($type === 'select')
                                <select
                                    id="field-{{ $field['key'] }}"
                                    wire:model="form.{{ $field['key'] }}"
                                    class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                                >
                                    @if (! ($field['required'] ?? false))
                                        <option value="">-</option>
                                    @endif
                                    @foreach ($selectOptions[$field['key']] ?? [] as $optionValue => $optionLabel)
                                        <option value="{{ $optionValue }}">{{ $optionLabel }}</option>
                                    @endforeach
                                </select>
                            @elseif ($type === 'toggle')
                                <label class="mt-2 flex items-center gap-2 text-sm text-slate-600">
                                    <input
                                        id="field-{{ $field['key'] }}"
                                        type="checkbox"
                                        wire:model="form.{{ $field['key'] }}"
                                        class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500"
                                    >
                                    {{ $field['label'] }}
                                </label>
                            @else
                                <input
                                    id="field-{{ $field['key'] }}"
                                    type="{{ $type === 'number' ? 'number' : 'text' }}"
                                    @if ($type === 'number') step="any" @endif
                                    wire:model="form.{{ $field['key'] }}"
                                    class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                                >
                            @endif

                            @error('form.'.$field['key'])
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    @error('form')
                        <p class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700">{{ $message }}</p>
                    @enderror

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="closeModal" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 disabled:opacity-60">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
