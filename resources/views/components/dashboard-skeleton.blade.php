<div aria-hidden="true" class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="space-y-2">
            <x-skeleton class="h-6 w-56" />
            <x-skeleton class="h-3 w-72 max-w-full" />
        </div>
        <div class="flex gap-2">
            <x-skeleton class="h-9 w-32 rounded-xl" />
            <x-skeleton class="h-9 w-36 rounded-xl" />
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        @for ($i = 0; $i < 4; $i++)
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <x-skeleton class="h-3 w-24" />
                    <x-skeleton class="h-8 w-8 rounded-lg" />
                </div>
                <x-skeleton class="mt-3 h-7 w-24" />
                <x-skeleton class="mt-2 h-3 w-28" />
            </div>
        @endfor
    </div>

    <div class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_23rem]">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <div class="space-y-1.5">
                    <x-skeleton class="h-4 w-36" />
                    <x-skeleton class="h-3 w-52" />
                </div>
                <x-skeleton class="h-3 w-28" />
            </div>
            <div class="mt-6 flex h-48 items-end gap-4">
                @for ($i = 0; $i < 6; $i++)
                    <div class="flex flex-1 flex-col items-center gap-2">
                        <div class="flex h-36 w-full items-end justify-center gap-1">
                            <x-skeleton class="h-20 w-1/2 max-w-6 rounded-t-md" />
                            <x-skeleton class="h-14 w-1/2 max-w-6 rounded-t-md" />
                        </div>
                        <x-skeleton class="h-3 w-8" />
                    </div>
                @endfor
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <x-skeleton class="h-4 w-40" />
            <x-skeleton class="mt-1.5 h-3 w-28" />
            <div class="mt-5 space-y-3">
                @for ($i = 0; $i < 5; $i++)
                    <div class="flex items-center gap-3">
                        <x-skeleton class="h-7 w-7 shrink-0 rounded-lg" />
                        <div class="min-w-0 flex-1 space-y-1.5">
                            <x-skeleton class="h-3 w-3/4" />
                            <x-skeleton class="h-2.5 w-1/2" />
                        </div>
                        <x-skeleton class="h-3 w-12" />
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <div class="grid gap-4 xl:grid-cols-2">
        @for ($card = 0; $card < 2; $card++)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <x-skeleton class="h-4 w-40" />
                <x-skeleton class="mt-1.5 h-3 w-32" />
                <div class="mt-4 space-y-3">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 px-3 py-2.5">
                            <div class="min-w-0 flex-1 space-y-1.5">
                                <x-skeleton class="h-3 w-2/3" />
                                <x-skeleton class="h-2.5 w-1/2" />
                            </div>
                            <x-skeleton class="h-5 w-16 rounded-full" />
                        </div>
                    @endfor
                </div>
            </div>
        @endfor
    </div>
</div>
