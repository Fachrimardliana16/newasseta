@props(['status'])

@php
    $label = \App\Models\Agenda::STATUSES[$status] ?? ucfirst((string) $status);

    $tone = match ($status) {
        'ongoing' => 'border-blue-200 bg-blue-50 text-blue-700',
        'completed' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'cancelled' => 'border-slate-200 bg-white text-slate-400',
        default => 'border-slate-200 bg-slate-100 text-slate-600',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[10px] font-semibold leading-none '.$tone]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
    {{ $label }}
</span>
