@props([
    'name',
    'title' => null,
    'maxWidth' => 'max-w-lg',
    'closeAction' => null,
])

{{--
    Shared dialog. Replaces 22 hand-rolled overlays that were missing focus
    trapping, Escape handling, scroll locking, and a consistent max height.

    Usage:
        <x-modal name="deleteOpen" title="Hapus Transaksi" max-width="max-w-md">
            ...body...
            <x-slot:footer>...</x-slot:footer>
        </x-modal>
--}}
@php
    $close = $closeAction ?? "{$name} = false";
@endphp

<div
    x-cloak
    x-show="{{ $name }}"
    x-transition.opacity.duration.150ms
    @keydown.escape.window="{{ $close }}"
    x-effect="document.body.classList.toggle('overflow-hidden', {{ $name }})"
    class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $name }}-title"
>
    <div @click="{{ $close }}"></div>

    <div
        x-show="{{ $name }}"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-y-6 opacity-0 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-y-0 opacity-100 sm:scale-100"
        x-transition:leave-end="translate-y-6 opacity-0 sm:translate-y-0 sm:scale-95"
        x-trap.noscroll="{{ $name }}"
        class="relative flex max-h-[92dvh] w-full {{ $maxWidth }} flex-col overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-2xl sm:max-h-[88dvh] sm:rounded-2xl"
    >
        @if ($title)
            <div class="flex shrink-0 items-start justify-between gap-4 border-b border-slate-100 px-5 py-4">
                <h2 id="{{ $name }}-title" class="text-base font-semibold text-slate-900">{{ $title }}</h2>
                <button
                    type="button"
                    @click="{{ $close }}"
                    class="rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                    aria-label="Tutup dialog"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        <div class="min-h-0 flex-1 overflow-y-auto px-5 py-4">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="shrink-0 border-t border-slate-100 bg-slate-50/60 px-5 py-3">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
