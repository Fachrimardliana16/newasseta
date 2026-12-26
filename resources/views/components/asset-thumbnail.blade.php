@props([
    'asset',
    'size' => 'md',
])

@php
    $photoUrl = $asset->photoUrl();
    $frameClasses = $size === 'sm'
        ? 'h-10 w-10 rounded-lg'
        : 'h-11 w-11 rounded-xl';
    $spinnerClasses = $size === 'sm' ? 'h-4 w-4' : 'h-5 w-5';
@endphp

@if ($photoUrl)
    <span
        x-data="{ loaded: false, failed: false }"
        x-init="$nextTick(() => { if ($refs.img.complete && $refs.img.naturalWidth > 0) loaded = true })"
        class="relative flex shrink-0 items-center justify-center overflow-hidden border border-slate-200 bg-slate-50 {{ $frameClasses }}"
    >
        <span
            x-show="! loaded && ! failed"
            class="pointer-events-none absolute inset-0 flex items-center justify-center"
            aria-hidden="true"
        >
            <span class="animate-spin rounded-full border-2 border-slate-200 border-t-blue-700 {{ $spinnerClasses }}"></span>
        </span>

        <svg
            x-cloak
            x-show="failed"
            aria-hidden="true"
            focusable="false"
            class="h-5 w-5 text-slate-400"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.6"
        ><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>

        <img
            x-ref="img"
            src="{{ $photoUrl }}"
            alt="{{ $asset->name }}"
            loading="lazy"
            decoding="async"
            x-on:load="loaded = true; failed = false"
            x-on:error="failed = true"
            x-bind:class="{ 'opacity-100': loaded, 'opacity-0': ! loaded }"
            class="h-full w-full object-cover transition-opacity duration-200"
        >
    </span>
@else
    <span class="flex shrink-0 items-center justify-center bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-100 {{ $frameClasses }}">
        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>
    </span>
@endif
