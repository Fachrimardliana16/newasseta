@props(['status'])

@php
    $label = \App\Models\Agenda::STATUSES[$status] ?? ucfirst((string) $status);

    $tone = match ($status) {
        'completed' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'cancelled' => 'border-slate-200 bg-white text-slate-400',
        default => 'border-rose-200 bg-rose-50 text-rose-700',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[10px] font-semibold leading-none '.$tone]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
    {{ $label }}
</span>
