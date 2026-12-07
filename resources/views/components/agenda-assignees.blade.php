@props(['assignees', 'limit' => 2])

@php
    $shown = $assignees->take($limit);
    $remaining = $assignees->count() - $shown->count();
    $names = $shown->map(fn ($user): string => $user->name)->implode(', ');
@endphp

@if ($assignees->isEmpty())
    <span class="text-[11px] text-slate-400">Belum ditugaskan</span>
@else
    <span class="inline-flex min-w-0 items-center gap-1.5" title="{{ $assignees->map(fn ($user): string => $user->name)->implode(', ') }}">
        <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
        </svg>
        <span class="truncate text-[11px] text-slate-600">{{ $names }}@if ($remaining > 0) +{{ $remaining }}@endif</span>
    </span>
@endif
