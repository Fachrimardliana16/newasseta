@php
    $sessionAlerts = [
        'status' => ['role' => 'status', 'classes' => 'border-emerald-200 bg-emerald-50 text-emerald-800'],
        'success' => ['role' => 'status', 'classes' => 'border-emerald-200 bg-emerald-50 text-emerald-800'],
        'error' => ['role' => 'alert', 'classes' => 'border-rose-200 bg-rose-50 text-rose-800'],
        'warning' => ['role' => 'alert', 'classes' => 'border-amber-200 bg-amber-50 text-amber-800'],
        'info' => ['role' => 'status', 'classes' => 'border-blue-200 bg-blue-50 text-blue-800'],
    ];
@endphp

<div
    x-data="{
        toasts: [],
        push(detail) {
            const id = Date.now() + Math.random();
            this.toasts.push({ id, type: detail?.type ?? 'success', message: detail?.message ?? '' });
            setTimeout(() => this.remove(id), 6000);
        },
        remove(id) {
            this.toasts = this.toasts.filter((toast) => toast.id !== id);
        },
    }"
    x-on:app-notification.window="push($event.detail)"
>
    @foreach ($sessionAlerts as $key => $alert)
        @if (session()->has($key))
            <div x-data="{ show: true }" x-show="show" role="{{ $alert['role'] }}" class="mx-4 mt-4 flex items-start gap-2 rounded-xl border px-4 py-3 text-sm sm:mx-6 lg:mx-8 {{ $alert['classes'] }}">
                <span class="min-w-0 flex-1">{{ session($key) }}</span>
                <button type="button" x-on:click="show = false" class="rounded-lg p-1 hover:bg-black/5" aria-label="Tutup notifikasi">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif
    @endforeach

    <div x-cloak x-show="toasts.length > 0" class="space-y-2 px-4 pt-4 sm:px-6 lg:px-8">
        <template x-for="toast in toasts" :key="toast.id">
            <div
                class="flex items-start gap-2 rounded-xl border px-4 py-3 text-sm"
                :class="toast.type === 'error'
                    ? 'border-rose-200 bg-rose-50 text-rose-800'
                    : (toast.type === 'warning'
                        ? 'border-amber-200 bg-amber-50 text-amber-800'
                        : (toast.type === 'info'
                            ? 'border-blue-200 bg-blue-50 text-blue-800'
                            : 'border-emerald-200 bg-emerald-50 text-emerald-800'))"
                role="status"
            >
                <span class="min-w-0 flex-1" x-text="toast.message"></span>
                <button type="button" x-on:click="remove(toast.id)" class="rounded-lg p-1 hover:bg-black/5" aria-label="Tutup notifikasi">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </template>
    </div>
</div>
