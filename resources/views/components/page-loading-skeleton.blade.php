<div
    id="page-loading-skeleton"
    aria-hidden="true"
    class="pointer-events-none absolute inset-0 z-20 hidden bg-white px-4 pt-6 sm:px-6 lg:px-8"
>
    <div class="space-y-5" role="status" aria-live="polite">
        <span class="sr-only">Memuat data…</span>

        <div class="flex flex-wrap items-end justify-between gap-3">
            <div class="space-y-2">
                <x-skeleton class="h-7 w-48 sm:w-64" />
                <x-skeleton class="h-3 w-40 sm:w-72" />
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-skeleton class="h-9 w-24 rounded-xl" />
                <x-skeleton class="h-9 w-24 rounded-xl" />
                <x-skeleton class="h-9 w-28 rounded-xl" />
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:grid-cols-4">
            @for ($i = 0; $i < 4; $i++)
                <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                    <div class="flex items-center justify-between gap-1">
                        <x-skeleton class="h-3 w-24" />
                        <x-skeleton class="hidden h-8 w-8 shrink-0 rounded-lg sm:block" />
                    </div>
                    <x-skeleton class="mt-2 h-6 w-20 sm:h-7 sm:w-28" />
                    <x-skeleton class="mt-1.5 h-3 w-24 sm:w-32" />
                </div>
            @endfor
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <x-skeleton class="h-10 min-w-0 flex-1 rounded-xl sm:max-w-md" />
            <x-skeleton class="h-10 w-24 rounded-xl" />
            <x-skeleton class="h-10 w-24 rounded-xl" />
        </div>

        <x-skeleton-list :cards="4" :rows="6" />
    </div>
</div>
