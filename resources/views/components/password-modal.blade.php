@props([
    'show' => false,
    'action' => 'save',
    'cancelAction' => 'closePasswordModal',
    'title' => 'Konfirmasi Password',
    'description' => 'Masukkan password akun Anda untuk melanjutkan.',
    'submitLabel' => 'Konfirmasi',
    'loadingLabel' => 'Memproses…',
])

@if ($show)
    <div
        class="fixed inset-0 z-[60] flex items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="password-confirm-title"
        wire:key="password-confirm-modal"
    >
        <div class="absolute inset-0" wire:click="{{ $cancelAction }}"></div>

        <div
            class="relative w-full max-w-md sheet-safe-bottom rounded-t-3xl bg-white p-5 shadow-2xl sm:rounded-2xl"
            x-data="{ showPassword: false }"
        >
            <div class="flex items-start justify-between gap-3">
                <div class="flex min-w-0 items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <h2 id="password-confirm-title" class="text-base font-semibold text-slate-900">{{ $title }}</h2>
                        <p class="mt-0.5 text-xs leading-relaxed text-slate-500">{{ $description }}</p>
                    </div>
                </div>
                <button
                    type="button"
                    wire:click="{{ $cancelAction }}"
                    class="shrink-0 rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                    aria-label="Tutup"
                >
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form wire:submit="{{ $action }}" data-password-gate-skip class="mt-4 space-y-4">
                <div>
                    <label for="password-confirm-input" class="block text-sm font-medium text-slate-700">Password Anda <span class="text-rose-600">*</span></label>
                    <div class="relative mt-1.5">
                        <input
                            id="password-confirm-input"
                            x-bind:type="showPassword ? 'text' : 'password'"
                            type="password"
                            wire:model="adminPassword"
                            autocomplete="current-password"
                            autofocus
                            class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-3 pr-11 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                            placeholder="Masukkan password…"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                            class="tap-target absolute right-2 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"
                        >
                            <svg x-show="! showPassword" aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg x-show="showPassword" x-cloak aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.5a10.522 10.522 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.243 4.243L9.879 9.879"/></svg>
                        </button>
                    </div>
                    @error('adminPassword') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        wire:click="{{ $cancelAction }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="{{ $action }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60"
                    >
                        <svg aria-hidden="true" focusable="false" wire:loading.remove wire:target="{{ $action }}" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        <span wire:loading.remove wire:target="{{ $action }}">{{ $submitLabel }}</span>
                        <span wire:loading wire:target="{{ $action }}">{{ $loadingLabel }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
