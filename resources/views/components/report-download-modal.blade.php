@props([
    'reports' => [],
    'fields' => [],
    'buttonLabel' => 'Laporan',
    'title' => 'Cetak Laporan',
    'description' => 'Pilih jenis laporan dan filter yang ingin dipakai.',
])

@php
    $reportOptions = collect($reports)
        ->map(fn (array $report, string $key): array => [
            'label' => $report['label'] ?? $key,
            'route' => $report['route'] ?? '',
            'help' => $report['help'] ?? '',
        ])
        ->all();
    $defaultReport = array_key_first($reportOptions);
@endphp

<div
    x-data="{
        open: false,
        selectedReport: @js($defaultReport),
        reports: @js($reportOptions),
        get currentReport() {
            return this.reports[this.selectedReport] || { label: '', route: '', help: '' };
        }
    }"
    x-on:keydown.escape.window="open = false"
    {{ $attributes->merge(['class' => 'relative']) }}
>
    <button
        type="button"
        x-on:click="open = true"
        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
    >
        <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
        {{ $buttonLabel }}
    </button>

    <div
        x-cloak
        x-show="open"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="report-download-title"
        x-on:click.self="open = false"
    >
        <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 id="report-download-title" class="text-base font-semibold text-slate-900">{{ $title }}</h2>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $description }}</p>
                </div>
                <button type="button" x-on:click="open = false" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup dialog laporan">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="GET" :action="currentReport.route" target="_blank" rel="noopener" class="space-y-4 px-5 py-4">
                <div>
                    <label for="report-download-type" class="block text-xs font-medium text-slate-600">Jenis Laporan</label>
                    <select id="report-download-type" x-model="selectedReport" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        @foreach ($reportOptions as $reportKey => $report)
                            <option value="{{ $reportKey }}">{{ $report['label'] }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-[11px] leading-relaxed text-slate-500" x-text="currentReport.help"></p>
                </div>

                @if ($fields !== [])
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($fields as $field)
                            <div class="{{ ! empty($field['full']) ? 'sm:col-span-2' : '' }}">
                                <label for="report-download-field-{{ $loop->index }}" class="block text-xs font-medium text-slate-600">{{ $field['label'] }}</label>
                                @if (($field['type'] ?? 'date') === 'select')
                                    <select id="report-download-field-{{ $loop->index }}" name="{{ $field['name'] }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                        <option value="">{{ $field['placeholder'] ?? 'Semua' }}</option>
                                        @foreach (($field['options'] ?? []) as $optionValue => $optionLabel)
                                            <option value="{{ $optionValue }}" @selected((string) ($field['value'] ?? '') === (string) $optionValue)>{{ $optionLabel }}</option>
                                        @endforeach
                                    </select>
                                @elseif (($field['type'] ?? 'date') === 'text')
                                    <input id="report-download-field-{{ $loop->index }}" type="search" name="{{ $field['name'] }}" value="{{ $field['value'] ?? '' }}" placeholder="{{ $field['placeholder'] ?? '' }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @else
                                    <input id="report-download-field-{{ $loop->index }}" type="date" name="{{ $field['name'] }}" value="{{ $field['value'] ?? '' }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <p class="rounded-xl bg-slate-50 px-3 py-2 text-[11px] leading-relaxed text-slate-500">Laporan akan dibuka sebagai PDF A4 dengan kop, watermark, dan QR verifikasi di tab baru. Filter yang sama juga tersedia di halaman ini.</p>

                <div class="flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" x-on:click="open = false" class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Batal</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5z"/></svg>
                        Cetak PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
