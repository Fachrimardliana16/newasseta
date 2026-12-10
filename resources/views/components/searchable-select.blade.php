@props([
    'model',
    'options' => [],
    'value' => '',
    'placeholder' => 'Pilih…',
    'live' => false,
    'disabled' => false,
    'compact' => false,
    'invalid' => false,
    'allowEmpty' => true,
])

@php
    $optionData = collect($options)
        ->map(fn ($label, $optionValue): array => [
            'value' => (string) $optionValue,
            'label' => (string) $label,
        ])
        ->values();

    $valueString = $value === null ? '' : (string) $value;
    $selectedLabel = $optionData->firstWhere('value', $valueString)['label'] ?? '';
    $stateKey = 'searchable-'.md5($model.'|'.$valueString.'|'.$optionData->toJson());
    $buttonSizing = $compact ? 'rounded-lg px-3 py-2' : 'rounded-xl px-3 py-2';
@endphp

<div
    wire:key="{{ $stateKey }}"
    x-data="assetSearchSelect({
        value: @js($valueString),
        options: @js($optionData),
        placeholder: @js($placeholder),
        allowEmpty: {{ $allowEmpty ? 'true' : 'false' }}
    })"
    x-on:click.outside="close()"
    x-on:keydown.escape="close()"
    {{ $attributes->except(['id'])->merge(['class' => 'relative']) }}
>
    @if ($live)
        <input type="hidden" x-ref="modelInput" value="{{ $valueString }}" wire:model.live="{{ $model }}">
    @else
        <input type="hidden" x-ref="modelInput" value="{{ $valueString }}" wire:model="{{ $model }}">
    @endif

    <button
        type="button"
        x-ref="trigger"
        @if (! empty($attributes->get('id'))) id="{{ $attributes->get('id') }}" @endif
        x-on:click="toggle()"
        x-on:keydown.down.prevent="openAndFocus()"
        x-on:keydown.enter.prevent="toggle()"
        :aria-expanded="open.toString()"
        aria-haspopup="listbox"
        @disabled($disabled)
        class="{{ $buttonSizing }} flex w-full items-center justify-between gap-2 border bg-white text-left text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 {{ $invalid ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300' }}"
    >
        <span class="min-w-0 truncate {{ $selectedLabel === '' ? 'text-slate-500' : 'font-medium text-slate-800' }}" x-text="selectedLabel || placeholder">{{ $selectedLabel ?: $placeholder }}</span>
        <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
    </button>

    <div
        x-cloak
        x-show="open"
        x-transition
        class="absolute left-0 right-0 z-50 mt-1 origin-top overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl"
    >
        <div class="border-b border-slate-100 p-2">
            <div class="relative">
                <svg class="pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                <input
                    x-ref="searchInput"
                    x-model="search"
                    x-on:input="activeIndex = 0"
                    x-on:keydown.down.prevent="move(1)"
                    x-on:keydown.up.prevent="move(-1)"
                    x-on:keydown.enter.prevent="chooseActive()"
                    type="search"
                    autocomplete="off"
                    placeholder="Cari pilihan…"
                    aria-label="Cari pilihan"
                    class="block w-full rounded-lg border border-slate-200 bg-slate-50 py-1.5 pl-8 pr-2 text-xs text-slate-700 outline-none focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-500/15"
                >
            </div>
        </div>

        <ul role="listbox" class="max-h-56 overflow-y-auto py-1">
            <li x-show="allowEmpty && value !== ''">
                <button
                    type="button"
                    x-on:click="clear()"
                    class="flex w-full items-center gap-2 px-3 py-2 text-left text-xs font-medium text-slate-500 transition hover:bg-slate-50 hover:text-slate-800"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    Kosongkan pilihan
                </button>
            </li>

            <template x-for="(option, index) in filteredOptions" :key="option.value">
                <li role="option" :aria-selected="isSelected(option.value).toString()">
                    <button
                        type="button"
                        x-on:click="choose(option)"
                        x-on:mouseenter="activeIndex = index"
                        :class="{ 'bg-blue-50 text-blue-900': activeIndex === index, 'text-slate-700': activeIndex !== index }"
                        class="flex w-full items-center justify-between gap-2 px-3 py-2 text-left text-xs transition"
                    >
                        <span class="min-w-0 truncate" x-text="option.label"></span>
                        <svg x-show="isSelected(option.value)" class="h-3.5 w-3.5 shrink-0 text-blue-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                    </button>
                </li>
            </template>

            <li x-show="filteredOptions.length === 0" class="px-3 py-5 text-center text-xs text-slate-500">
                Tidak ada pilihan yang cocok.
            </li>
        </ul>
    </div>
</div>
