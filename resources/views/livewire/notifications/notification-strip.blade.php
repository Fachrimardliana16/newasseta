<div>
@if ($unreadCount > 0)
    <div class="border-b border-amber-100 bg-amber-50/70 px-4 py-2.5 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-amber-700">{{ $unreadCount }} notifikasi belum dibaca</p>
            <button type="button" wire:click="markAllAsRead" class="text-[11px] font-semibold text-amber-800 underline">Tandai semua dibaca</button>
        </div>
        <ul class="mt-1.5 space-y-1.5">
            @foreach ($notifications as $notification)
                <li wire:key="notification-{{ $notification['id'] }}" class="flex items-start gap-2 rounded-xl bg-white/80 px-3 py-2 text-xs text-slate-700 ring-1 ring-amber-100">
                    <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full {{ $notification['type'] === 'low_cash_balance' ? 'bg-amber-500' : ($notification['type'] === 'tax_overdue' ? 'bg-rose-500' : 'bg-blue-500') }}"></span>
                    <div class="min-w-0 flex-1">
                        @if ($notification['url'])
                            <a href="{{ $notification['url'] }}" class="font-medium text-slate-800 underline decoration-slate-300">{{ $notification['message'] }}</a>
                        @else
                            <span class="font-medium text-slate-800">{{ $notification['message'] }}</span>
                        @endif
                        <span class="ml-1 text-[10px] text-slate-400">{{ $notification['created_at']?->diffForHumans() }}</span>
                    </div>
                    <button type="button" wire:click="markAsRead('{{ $notification['id'] }}')" class="rounded-lg p-1 text-slate-400 hover:bg-emerald-50 hover:text-emerald-700" aria-label="Tandai dibaca" title="Tandai dibaca">×</button>
                </li>
            @endforeach
        </ul>
    </div>
@endif
</div>
