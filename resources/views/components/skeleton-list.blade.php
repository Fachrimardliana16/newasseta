@props([
    'cards' => 4,
    'rows' => 6,
])

<div class="2xl:hidden">
    <div class="grid gap-3 md:grid-cols-2">
        @for ($i = 0; $i < $cards; $i++)
            <div class="w-full min-w-0 max-w-full overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex min-w-0 items-start gap-3">
                    <x-skeleton class="h-11 w-11 shrink-0 rounded-xl" />
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <x-skeleton class="h-4 w-3/4" />
                        <x-skeleton class="h-3 w-1/2" />
                        <div class="flex gap-1.5 pt-1">
                            <x-skeleton class="h-4 w-16 rounded-full" />
                            <x-skeleton class="h-4 w-14 rounded-full" />
                        </div>
                    </div>
                    <x-skeleton class="h-4 w-14 shrink-0" />
                </div>
                <div class="mt-3 grid grid-cols-2 gap-3 border-t border-slate-100 pt-3">
                    @for ($j = 0; $j < 4; $j++)
                        <div class="space-y-1">
                            <x-skeleton class="h-2.5 w-16" />
                            <x-skeleton class="h-3 w-24" />
                        </div>
                    @endfor
                </div>
            </div>
        @endfor
    </div>
</div>

<div class="hidden 2xl:block">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between gap-2 border-b border-slate-100 px-4 py-3">
            <div class="space-y-1.5">
                <x-skeleton class="h-4 w-28" />
                <x-skeleton class="h-3 w-48" />
            </div>
            <x-skeleton class="h-6 w-16 rounded-full" />
        </div>
        <div class="divide-y divide-slate-100">
            @for ($i = 0; $i < $rows; $i++)
                <div class="flex items-center gap-3 px-4 py-3">
                    <x-skeleton class="h-4 w-4 shrink-0 rounded" />
                    <x-skeleton class="h-10 w-10 shrink-0 rounded-lg" />
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <x-skeleton class="h-3.5 w-2/3" />
                        <x-skeleton class="h-3 w-1/3" />
                    </div>
                    <x-skeleton class="hidden h-5 w-20 rounded-full lg:block" />
                    <x-skeleton class="hidden h-5 w-24 rounded-full xl:block" />
                    <x-skeleton class="h-4 w-16 shrink-0" />
                </div>
            @endfor
        </div>
    </div>
</div>
