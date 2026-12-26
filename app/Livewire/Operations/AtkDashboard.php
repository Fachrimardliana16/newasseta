<?php

namespace App\Livewire\Operations;

use App\Models\AtkItem;
use App\Models\AtkStockLot;
use App\Models\AtkStockMovement;
use App\Settings\GeneralSettings;
use App\Support\Wib;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard ATK')]
class AtkDashboard extends Component
{
    public bool $embedded = false;

    public function mount(bool $embedded = false): void
    {
        $this->embedded = $embedded;

        abort_unless(auth()->user()?->can('view_any_atk'), 403);
    }

    public function render()
    {
        $threshold = (int) app(GeneralSettings::class)->atk_low_stock_threshold;
        $startOfMonth = Wib::now()->startOfMonth();
        $today = Wib::now()->toDateString();
        $start = $startOfMonth->toDateString();

        $itemStats = AtkItem::query()
            ->selectRaw(
                'count(*) as items_total,
                coalesce(sum(stock), 0) as stock_total,
                coalesce(sum(stock * price), 0) as stock_value,
                sum(case when stock <= 0 then 1 else 0 end) as out_count,
                sum(case when stock > 0 and stock <= case when min_stock > 0 then min_stock else ? end then 1 else 0 end) as low_count',
                [$threshold],
            )
            ->first();

        $monthStats = AtkStockMovement::query()
            ->whereBetween('movement_date', [$start, $today])
            ->selectRaw(
                "sum(case when type = 'in' then quantity else 0 end) as in_qty,
                sum(case when type = 'in' then 1 else 0 end) as in_count,
                sum(case when type = 'out' then quantity else 0 end) as out_qty,
                sum(case when type = 'out' then 1 else 0 end) as out_count",
            )
            ->first();

        $topItems = AtkStockMovement::query()
            ->where('type', 'out')
            ->whereBetween('movement_date', [$start, $today])
            ->selectRaw('atk_item_id, sum(quantity) as total_qty, count(*) as transactions_count')
            ->groupBy('atk_item_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->with('item:id,name,unit,category')
            ->get();

        $topRecipients = AtkStockMovement::query()
            ->where('type', 'out')
            ->whereBetween('movement_date', [$start, $today])
            ->whereNotNull('recipient_name')
            ->where('recipient_name', '!=', '')
            ->selectRaw('recipient_name, max(department_name) as department_name, sum(quantity) as total_qty, count(*) as transactions_count')
            ->groupBy('recipient_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $lowStockItems = AtkItem::query()
            ->lowStock($threshold)
            ->orderBy('stock')
            ->orderBy('name')
            ->limit(8)
            ->get(['id', 'name', 'barcode', 'category', 'stock', 'min_stock', 'unit']);

        $recentPickups = AtkStockMovement::query()
            ->with(['item', 'user'])
            ->where('type', 'out')
            ->orderByDesc('movement_date')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $oldestLots = AtkStockLot::query()
            ->where('remaining', '>', 0)
            ->with('item:id,name,unit')
            ->orderBy('received_date')
            ->orderBy('created_at')
            ->limit(5)
            ->get();

        $since = $startOfMonth->copy()->subMonths(5)->toDateString();
        $trendMovements = AtkStockMovement::query()
            ->whereDate('movement_date', '>=', $since)
            ->get(['movement_date', 'type', 'quantity']);

        $months = collect(range(5, 0))->map(function (int $offset) use ($trendMovements): array {
            $month = Wib::now()->startOfMonth()->subMonths($offset);
            $key = $month->format('Y-m');
            $bucket = $trendMovements->filter(fn (AtkStockMovement $movement): bool => $movement->movement_date?->format('Y-m') === $key);

            return [
                'label' => $month->translatedFormat('M'),
                'in_qty' => (int) $bucket->where('type', 'in')->sum('quantity'),
                'out_qty' => (int) $bucket->where('type', 'out')->sum('quantity'),
            ];
        });

        $chartMax = max(1, (int) $months->max(fn (array $month): int => max($month['in_qty'], $month['out_qty'])));

        return view('livewire.operations.atk-dashboard', [
            'itemsTotal' => (int) ($itemStats?->items_total ?? 0),
            'stockTotal' => (int) ($itemStats?->stock_total ?? 0),
            'stockValue' => (float) ($itemStats?->stock_value ?? 0),
            'outCount' => (int) ($itemStats?->out_count ?? 0),
            'lowCount' => (int) ($itemStats?->low_count ?? 0),
            'inQty' => (int) ($monthStats?->in_qty ?? 0),
            'inCount' => (int) ($monthStats?->in_count ?? 0),
            'outQty' => (int) ($monthStats?->out_qty ?? 0),
            'outCountMonth' => (int) ($monthStats?->out_count ?? 0),
            'topItems' => $topItems,
            'topRecipients' => $topRecipients,
            'lowStockItems' => $lowStockItems,
            'recentPickups' => $recentPickups,
            'oldestLots' => $oldestLots,
            'months' => $months,
            'chartMax' => $chartMax,
            'threshold' => $threshold,
        ]);
    }
}
