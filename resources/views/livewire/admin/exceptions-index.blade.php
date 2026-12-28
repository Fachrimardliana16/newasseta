@php
    $pretty = function ($value) {
        if (! $value) {
            return '-';
        }

        $decoded = json_decode((string) $value, true);

        return json_encode($decoded ?? $value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: (string) $value;
    };
@endphp

<div class="space-y-5" x-data="{ filtersOpen: {{ $filtersActive > 0 ? 'true' : 'false' }} }">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Sistem</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Exception</h1>
            <p class="hidden mt-1 text-sm text-slate-500 sm:block">Error aplikasi tersimpan untuk investigasi.</p>
        </div>
        <button type="button" @click="filtersOpen = !filtersOpen" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/></svg>
            Filter
            @if ($filtersActive > 0)
                <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-blue-900 px-1.5 text-xs font-bold text-white">{{ $filtersActive }}</span>
            @endif
        </button>
    </div>

    @if ($flashMessage !== '')
        <div class="rounded-xl border px-4 py-3 text-sm {{ $flashType === 'error' ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">{{ $flashMessage }}</div>
    @endif

    @if (count($selected) > 0)
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
            <span><strong>{{ count($selected) }}</strong> exception dipilih</span>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="clearSelection" wire:loading.attr="disabled" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">Batal pilih</button>
                @can('delete_exception')
                    <button type="button" wire:click="bulkDelete" wire:loading.attr="disabled" wire:confirm="Hapus semua exception yang dipilih?" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus terpilih</button>
                @endcan
            </div>
        </div>
    @endif

    <div x-cloak x-show="filtersOpen" x-transition.origin.top class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_180px_auto]">
            <div>
                <label for="exception-search" class="mb-1.5 block text-xs font-semibold text-slate-600">Cari</label>
                <input id="exception-search" type="search" wire:model.live.debounce.300ms="q" placeholder="Path, tipe, pesan, atau IP…" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <label for="exception-method" class="mb-1.5 block text-xs font-semibold text-slate-600">Method</label>
                <select id="exception-method" wire:model.live="method" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    @foreach ($methods as $methodOption)
                        <option value="{{ $methodOption }}">{{ $methodOption }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" wire:click="resetFilters" class="mt-auto rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Reset</button>
        </div>
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm 2xl:block">
        <div class="table-scroll relative w-full">
            <table class="w-full min-w-[950px] table-fixed text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        @can('delete_exception')
                            <th class="w-10 px-4 py-3"><label class="tap-target inline-flex cursor-pointer items-center justify-center"><input type="checkbox" wire:model.live="selectPage" wire:loading.attr="disabled" @checked($selectPage) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih semua exception di halaman ini"></label></th>
                        @endcan
                        <th scope="col" class="w-[90px] px-4 py-3"><button type="button" wire:click="sortBy('method')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Method @if ($sort === 'method')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[190px] px-4 py-3"><button type="button" wire:click="sortBy('path')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Path @if ($sort === 'path')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="px-4 py-3"><button type="button" wire:click="sortBy('type')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Tipe @if ($sort === 'type')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[85px] px-4 py-3"><button type="button" wire:click="sortBy('code')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Kode @if ($sort === 'code')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[125px] px-4 py-3"><button type="button" wire:click="sortBy('ip')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">IP @if ($sort === 'ip')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[145px] px-4 py-3"><button type="button" wire:click="sortBy('created_at')" class="inline-flex items-center gap-1 font-semibold uppercase tracking-wide hover:text-blue-700">Waktu @if ($sort === 'created_at')<span>{{ $direction === 'asc' ? '↑' : '↓' }}</span>@endif</button></th>
                        <th scope="col" class="w-[105px] px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($exceptions as $exception)
                        <tr wire:key="exception-{{ $exception->id }}" class="transition hover:bg-slate-50/70">
                            @can('delete_exception')
                                <td class="px-4 py-3 align-top"><input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $exception->id }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih exception {{ $exception->id }}"></td>
                            @endcan
                            <td class="px-4 py-3 align-top">
                                <span class="rounded-full px-2 py-0.5 text-xs font-bold ring-1 ring-inset {{ $exception->method === 'GET' ? 'bg-blue-50 text-blue-700 ring-blue-200' : ($exception->method === 'POST' ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' : 'bg-amber-50 text-amber-700 ring-amber-200') }}">{{ $exception->method }}</span>
                            </td>
                            <td class="px-4 py-3 align-top"><span class="block truncate font-mono text-xs text-slate-600" title="{{ $exception->path }}">{{ $exception->path }}</span></td>
                            <td class="px-4 py-3 align-top"><span class="line-clamp-2 text-xs font-medium text-slate-800" title="{{ $exception->type }}">{{ class_basename($exception->type) }}</span></td>
                            <td class="px-4 py-3 align-top font-mono text-xs text-slate-500">{{ $exception->code }}</td>
                            <td class="px-4 py-3 align-top font-mono text-xs text-slate-500">{{ $exception->ip }}</td>
                            <td class="px-4 py-3 align-top text-xs text-slate-500">{{ $exception->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="px-4 py-3 align-top">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" wire:click="openView({{ $exception->id }})" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-blue-50 hover:text-blue-700" title="Lihat exception" aria-label="Lihat exception">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </button>
                                    @can('delete_exception')
                                        <button type="button" wire:click="delete({{ $exception->id }})" wire:confirm="Hapus exception ini?" class="rounded-lg p-1.5 text-slate-500 transition hover:bg-rose-50 hover:text-rose-600" title="Hapus exception" aria-label="Hapus exception">
                                            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916"/></svg>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ auth()->user()?->can('delete_exception') ? 8 : 7 }}" class="px-4 py-14 text-center text-sm text-slate-500">Tidak ada exception yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($exceptions->hasPages())
            <div class="md:col-span-2 border-t border-slate-100 px-4 py-3"><x-table-pagination :paginator="$exceptions" /></div>
        @endif
    </div>

    <div class="grid gap-3 md:grid-cols-2 2xl:hidden">
        @forelse ($exceptions as $exception)
            <article wire:key="exception-mobile-{{ $exception->id }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex min-w-0 items-start gap-2">
                        @can('delete_exception')
                            <input type="checkbox" wire:model.live.debounce.250ms="selected" value="{{ $exception->id }}" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-700 focus:ring-blue-500" aria-label="Pilih exception {{ $exception->id }}">
                        @endcan
                        <div class="min-w-0">
                        <p class="truncate font-mono text-xs font-semibold text-slate-900">{{ $exception->path }}</p>
                        <p class="mt-1 line-clamp-2 text-xs text-slate-500">{{ class_basename($exception->type) }} · {{ $exception->code }}</p>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-600">{{ $exception->method }}</span>
                </div>
                <div class="mt-3 flex items-center justify-between gap-2 border-t border-slate-100 pt-3 text-xs text-slate-500">
                    <span>{{ $exception->ip }} · {{ $exception->created_at?->format('d/m/Y H:i') }}</span>
                    <button type="button" wire:click="openView({{ $exception->id }})" class="rounded-lg px-2 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-50">Detail</button>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-12 text-center text-sm text-slate-500">Tidak ada exception yang cocok.</div>
        @endforelse
        @if ($exceptions->hasPages())
            <x-table-pagination :paginator="$exceptions" />
        @endif
    </div>

    @if ($viewing)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/50 backdrop-blur-sm sm:items-center sm:p-4" wire:click="closeView" x-data @keydown.escape.window="$wire.closeView()">
            <div class="max-h-[94dvh] w-full max-w-4xl overflow-y-auto sheet-safe-bottom rounded-t-3xl bg-white p-5 shadow-2xl sm:rounded-2xl sm:p-6" wire:click.stop>
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-rose-600">Exception #{{ $viewing->id }}</p>
                        <h2 class="mt-1 break-all text-base font-semibold text-slate-900">{{ $viewing->type }}</h2>
                        <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $viewing->method }} {{ $viewing->path }} · {{ $viewing->code }}</p>
                    </div>
                    <button type="button" wire:click="closeView" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" aria-label="Tutup"><svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>

                <div class="mt-4 space-y-4">
                    <div class="rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-800 ring-1 ring-inset ring-rose-200">
                        <pre class="whitespace-pre-wrap break-words font-sans">{{ $viewing->message }}</pre>
                    </div>

                    <dl class="grid gap-2 text-xs sm:grid-cols-2">
                        <div><dt class="text-slate-500">File</dt><dd class="mt-0.5 break-all font-mono text-slate-700">{{ $viewing->file }}:{{ $viewing->line }}</dd></div>
                        <div><dt class="text-slate-500">IP</dt><dd class="mt-0.5 font-mono text-slate-700">{{ $viewing->ip }}</dd></div>
                        <div><dt class="text-slate-500">Waktu</dt><dd class="mt-0.5 text-slate-700">{{ $viewing->created_at?->format('d/m/Y H:i:s') }}</dd></div>
                    </dl>

                    <details class="rounded-xl border border-slate-200">
                        <summary class="cursor-pointer px-3 py-2 text-xs font-semibold text-slate-700">Trace</summary>
                        <pre class="max-h-80 overflow-auto border-t border-slate-200 bg-slate-950 p-3 text-xs leading-relaxed text-slate-200">{{ $viewing->trace }}</pre>
                    </details>

                    @foreach (['query' => 'Queries', 'headers' => 'Headers', 'cookies' => 'Cookies', 'body' => 'Body'] as $field => $label)
                        @if ($viewing->{$field})
                            <details class="rounded-xl border border-slate-200">
                                <summary class="cursor-pointer px-3 py-2 text-xs font-semibold text-slate-700">{{ $label }}</summary>
                                <pre class="max-h-64 overflow-auto border-t border-slate-200 bg-slate-950 p-3 text-xs leading-relaxed text-slate-200">{{ $pretty($viewing->{$field}) }}</pre>
                            </details>
                        @endif
                    @endforeach

                    <div class="flex justify-end border-t border-slate-100 pt-3">
                        @can('delete_exception')
                            <button type="button" wire:click="delete({{ $viewing->id }})" wire:confirm="Hapus exception ini?" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-100">Hapus Exception</button>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
