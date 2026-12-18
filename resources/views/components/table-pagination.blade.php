@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $pages = [1];

        if ($current > 3) {
            $pages[] = '…';
        }

        for ($page = max(2, $current - 1); $page <= min($last - 1, $current + 1); $page++) {
            $pages[] = $page;
        }

        if ($current < $last - 2) {
            $pages[] = '…';
        }

        if ($last > 1) {
            $pages[] = $last;
        }

        $pages = array_values(array_unique($pages, SORT_REGULAR));
        $pageName = $paginator->getPageName();
    @endphp

    <div class="flex flex-col gap-3 border-t border-slate-100 bg-white px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs text-slate-500">
            Menampilkan
            <span class="font-semibold text-slate-700">{{ $paginator->firstItem() }}</span>
            –
            <span class="font-semibold text-slate-700">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-slate-700">{{ $paginator->total() }}</span>
            data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1 sm:justify-end">
            <button
                type="button"
                @if ($paginator->onFirstPage())
                    disabled
                @else
                    wire:click="previousPage('{{ $pageName }}')"
                @endif
                aria-label="Halaman sebelumnya"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:bg-slate-50 hover:text-slate-900 disabled:cursor-not-allowed disabled:opacity-40"
            >
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </button>

            @foreach ($pages as $page)
                @if ($page === '…')
                    <span class="inline-flex h-8 w-8 items-center justify-center text-xs text-slate-500">…</span>
                @elseif ($page === $current)
                    <span aria-current="page" class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg bg-blue-900 px-2 text-xs font-semibold text-white shadow-sm">{{ $page }}</span>
                @else
                    <button
                        type="button"
                        wire:click="gotoPage({{ $page }}, '{{ $pageName }}')"
                        class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg border border-transparent px-2 text-xs font-medium text-slate-600 transition hover:border-slate-200 hover:bg-slate-50 hover:text-slate-900"
                    >
                        {{ $page }}
                    </button>
                @endif
            @endforeach

            <button
                type="button"
                @if (! $paginator->hasMorePages())
                    disabled
                @else
                    wire:click="nextPage('{{ $pageName }}')"
                @endif
                aria-label="Halaman berikutnya"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:bg-slate-50 hover:text-slate-900 disabled:cursor-not-allowed disabled:opacity-40"
            >
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
@endif
