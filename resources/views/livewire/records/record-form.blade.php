<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <a href="{{ route($config['index_route']) }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800">
            <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ $title }}</h1>
        <p class="hidden mt-1 text-sm text-slate-500 sm:block">{{ $recordId ? 'Perbarui data yang sudah ada.' : 'Lengkapi data di bawah ini.' }}</p>
    </div>

    <form wire:submit="save" class="space-y-5">
        @foreach ($sections as $section)
            <section wire:key="section-{{ $loop->index }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                    <span class="mt-0.5 h-8 w-1 shrink-0 rounded-full bg-blue-900"></span>
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">{{ $section['title'] }}</h2>
                        @if ($section['description'])
                            <p class="mt-0.5 text-xs text-slate-500">{{ $section['description'] }}</p>
                        @endif
                    </div>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach ($section['fields'] as $field)
                        @php
                            $key = $field['key'];
                            $type = $field['type'] ?? 'text';
                            $errorKey = $type === 'file' ? 'files.'.$key : 'form.'.$key;
                            $colSpan = match ($field['col_span'] ?? 1) {
                                3 => 'sm:col-span-2 lg:col-span-3',
                                2 => 'sm:col-span-2',
                                default => '',
                            };
                            $inputClass = 'mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20';
                            $disabled = (bool) ($field['disabled'] ?? false);
                            if ($field['edit_disabled'] ?? false) {
                                $disabled = $recordId !== null;
                            }
                        @endphp
                        <div wire:key="field-{{ $key }}" class="{{ $colSpan }}">
                            @if ($type === 'toggle')
                                <label for="field-{{ $key }}" class="flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" wire:model="form.{{ $key }}" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-500">
                                    {{ $field['label'] }}
                                </label>
                            @else
                                <label for="field-{{ $key }}" class="block text-sm font-medium text-slate-700">
                                    {{ $field['label'] }}
                                    @if ($field['required'] ?? false)
                                        <span class="text-rose-600">*</span>
                                    @endif
                                </label>

                                @if ($type === 'textarea')
                                    <textarea id="field-{{ $key }}" rows="{{ $field['rows'] ?? 3 }}" wire:model="form.{{ $key }}" @disabled($disabled) class="{{ $inputClass }} disabled:bg-slate-50 disabled:text-slate-500"></textarea>
                                @elseif ($type === 'select')
                                    <x-searchable-select
                                        :id="'field-'.$key"
                                        :model="'form.'.$key"
                                        :value="$form[$key] ?? ''"
                                        :options="$field['options']"
                                        :placeholder="$field['placeholder'] ?? 'Pilih…'"
                                        :disabled="$disabled"
                                        :invalid="$errors->has($errorKey)"
                                        class="mt-1.5"
                                    />
                                @elseif ($type === 'file')
                                    <input id="field-{{ $key }}" type="file" wire:model="files.{{ $key }}" accept="{{ $field['accept'] ?? '' }}" class="mt-1.5 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                                    @if ($existing = $this->storedFile($key))
                                        <a href="{{ asset('storage/'.$existing) }}" target="_blank" class="mt-1.5 inline-block text-xs font-medium text-blue-700 hover:underline" rel="noopener noreferrer">Lihat file saat ini</a>
                                    @endif
                                    <div wire:loading wire:target="files.{{ $key }}" class="mt-1 text-xs font-medium text-blue-700">Mengunggah…</div>
                                @elseif ($type === 'display')
                                    <input id="field-{{ $key }}" type="text" value="{{ $this->form[$key] ?? '' }}" disabled class="{{ $inputClass }} bg-slate-50 text-slate-500">
                                @else
                                    <input
                                        id="field-{{ $key }}"
                                        type="{{ $type === 'number' ? 'number' : ($type === 'date' ? 'date' : 'text') }}"
                                        @if ($type === 'number') step="{{ $field['step'] ?? 'any' }}" min="{{ $field['min'] ?? 0 }}" @endif
                                        wire:model="form.{{ $key }}"
                                        @disabled($disabled)
                                        class="{{ $inputClass }} disabled:bg-slate-50 disabled:text-slate-500"
                                    >
                                @endif

                                @if ($field['help'] ?? null)
                                    <p class="mt-1.5 text-xs text-slate-500">{{ $field['help'] }}</p>
                                @endif

                                @error($errorKey)
                                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        <div class="flex flex-wrap items-center justify-end gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
            <a href="{{ route($config['index_route']) }}" wire:navigate class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                Batal
            </a>
            <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-blue-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                <span wire:loading.remove wire:target="save">Simpan</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </button>
        </div>
    </form>
</div>
