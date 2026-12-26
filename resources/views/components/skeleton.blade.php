@props(['class' => ''])

<span aria-hidden="true" {{ $attributes->merge(['class' => 'block animate-pulse rounded bg-slate-200 '.$class]) }}></span>
