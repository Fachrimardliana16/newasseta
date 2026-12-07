@props(['category'])

@php
    $label = \App\Models\Agenda::CATEGORIES[$category] ?? 'Agenda';

    $tone = match ($category) {
        'kegiatan' => 'border-indigo-200 bg-indigo-50 text-indigo-700',
        'pajak' => 'border-amber-200 bg-amber-50 text-amber-700',
        'peringatan' => 'border-rose-200 bg-rose-50 text-rose-700',
        'realisasi_anggaran' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'lainnya' => 'border-slate-200 bg-slate-100 text-slate-600',
        default => 'border-blue-200 bg-blue-50 text-blue-700',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-semibold leading-none '.$tone]) }}>
    {{ $label }}
</span>
