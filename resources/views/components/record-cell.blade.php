@props(['record', 'column'])

@php
    $format = $column['format'] ?? 'text';
    $value = data_get($record, $column['key'] ?? '');
    $secondaryValue = isset($column['secondary_key']) ? data_get($record, $column['secondary_key']) : null;
    $text = is_scalar($value) ? (string) $value : '';
    $secondaryText = is_scalar($secondaryValue) ? (string) $secondaryValue : '';

    $money = static fn ($amount): string => 'Rp '.number_format((float) $amount, 0, ',', '.');

    $date = static function ($value): string {
        if (! $value) {
            return '-';
        }

        $carbon = $value instanceof \Carbon\CarbonInterface
            ? $value
            : \Illuminate\Support\Carbon::parse($value);

        $months = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return $carbon->format('d').' '.$months[(int) $carbon->format('n')].' '.$carbon->format('Y');
    };

    $badge = static function (string $value): array {
        $normalized = mb_strtolower($value);

        return match (true) {
            in_array($normalized, ['paid', 'purchased', 'dijual', 'transaksi masuk', 'perawatan berkala', 'approved'], true) => ['bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
            in_array($normalized, ['pending', 'in_progress', 'dihapus dari inventaris', 'perlu perbaikan', 'perbaikan ringan', 'perbaikan sedang'], true) => ['bg-amber-50 text-amber-700', 'bg-amber-500'],
            in_array($normalized, ['overdue', 'cancelled', 'dimusnahkan', 'perbaikan berat', 'transaksi keluar', 'rejected'], true) => ['bg-rose-50 text-rose-700', 'bg-rose-500'],
            default => ['bg-slate-100 text-slate-600', 'bg-slate-400'],
        };
    };
@endphp

<div {{ $attributes->class(['min-w-0']) }}>
    @if ($format === 'date')
        <span class="whitespace-nowrap tabular-nums text-slate-600">{{ $date($value) }}</span>
    @elseif ($format === 'money')
        <span class="whitespace-nowrap font-semibold tabular-nums text-slate-900">{{ $money($value) }}</span>
    @elseif ($format === 'money_pair')
        <span class="block whitespace-nowrap font-semibold tabular-nums text-slate-900">{{ $money($value) }}</span>
        @if ((float) $secondaryValue > 0)
            <span class="mt-0.5 block whitespace-nowrap text-xs font-medium text-rose-600">
                {{ $column['secondary_label'] ?? 'Tambahan' }} {{ $money($secondaryValue) }}
            </span>
        @endif
    @elseif ($format === 'code')
        <span class="inline-flex max-w-full items-center truncate rounded-md bg-slate-100 px-2 py-1 font-mono text-xs font-medium text-slate-600" title="{{ $text }}">
            {{ $text !== '' ? $text : '-' }}
        </span>
    @elseif ($format === 'badge')
        @if ($text !== '')
            @php
                [$badgeClass, $dotClass] = $badge($text);
                $badgeLabel = $column['labels'][$text] ?? (str_contains($text, '_') || $text === mb_strtolower($text)
                    ? ucwords(str_replace('_', ' ', $text))
                    : $text);
            @endphp
            <span class="inline-flex max-w-full items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium {{ $badgeClass }}">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $dotClass }}"></span>
                <span class="truncate">{{ $badgeLabel }}</span>
            </span>
        @else
            <span class="text-slate-500">-</span>
        @endif
    @elseif ($format === 'condition_change')
        @if ($text !== '' || $secondaryText !== '')
            <span class="inline-flex flex-wrap items-center gap-1.5">
                <span class="whitespace-nowrap rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">{{ $text !== '' ? $text : '-' }}</span>
                <svg aria-hidden="true" focusable="false" class="h-3 w-3 shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16m-6-6l6 6-6 6"/></svg>
                <span class="whitespace-nowrap rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">{{ $secondaryText !== '' ? $secondaryText : '-' }}</span>
            </span>
        @else
            <span class="text-slate-500">-</span>
        @endif
    @elseif ($format === 'stacked')
        <span class="block truncate text-slate-700" title="{{ $text }}">{{ $text !== '' ? $text : '-' }}</span>
        @if ($secondaryText !== '')
            <span class="mt-0.5 block truncate text-xs text-slate-500" title="{{ $secondaryText }}">{{ $secondaryText }}</span>
        @endif
    @elseif ($format === 'approval')
        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium {{ $value ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
            <span class="h-1.5 w-1.5 rounded-full {{ $value ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
            {{ $value ? 'Disetujui' : 'Belum' }}
        </span>
    @elseif ($format === 'progress')
        @php
            $done = (int) $value;
            $total = (int) $secondaryValue;
            $percent = $total > 0 ? min(100, (int) round(($done / $total) * 100)) : 0;
        @endphp
        <div class="min-w-[92px]">
            <div class="flex items-center justify-between gap-2 text-xs">
                <span class="font-semibold tabular-nums text-slate-700">{{ $done }} / {{ $total }} unit</span>
                <span class="tabular-nums text-slate-500">{{ $percent }}%</span>
            </div>
            <div class="mt-1 h-1.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-blue-700" style="width: {{ $percent }}%"></div>
            </div>
        </div>
    @else
        <span class="block truncate" title="{{ $text }}">{{ $text !== '' ? $text : '-' }}</span>
    @endif
</div>
