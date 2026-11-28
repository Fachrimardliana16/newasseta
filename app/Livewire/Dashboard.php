<?php

namespace App\Livewire;

use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\AssetTax;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();
        $permissions = $user?->getAllPermissions()->pluck('name')->sort()->values()->all() ?? [];

        $canAssets = in_array('view_any_asset', $permissions, true);
        $canTaxes = in_array('view_any_asset::tax', $permissions, true);
        $canMutations = in_array('view_any_asset::mutation', $permissions, true);

        $cacheKey = 'dashboard:user:'.sha1(implode('|', $permissions));

        $data = Cache::remember($cacheKey, now()->addSeconds(30), function () use ($canAssets, $canTaxes, $canMutations): array {
            $assetStats = $canAssets
                ? Asset::query()
                    ->leftJoin('master_assets_status as asset_status', 'asset_status.id', '=', 'assets.status_id')
                    ->leftJoin('master_assets_condition as asset_condition', 'asset_condition.id', '=', 'assets.condition_id')
                    ->selectRaw(
                        'count(*) as total_assets,
                        sum(case when asset_status.is_active = 1 then 1 else 0 end) as active_assets,
                        sum(case when asset_condition.requires_attention = 1 then 1 else 0 end) as needs_attention',
                    )
                    ->first()
                : null;

            $taxStats = $canTaxes
                ? AssetTax::query()
                    ->selectRaw(
                        "sum(case when payment_status = 'overdue' or (payment_status = 'pending' and due_date < ?) then 1 else 0 end) as overdue_count,
                        sum(case when payment_status in ('pending', 'overdue') then tax_amount + penalty_amount else 0 end) as outstanding_total",
                        [now()->toDateString()],
                    )
                    ->first()
                : null;

            $recentMutations = $canMutations
                ? AssetMutation::query()
                    ->with([
                        'AssetsMutationemployee',
                        'AssetsMutationlocation',
                        'AssetsMutationtransactionStatus',
                    ])
                    ->latest('mutation_date')
                    ->limit(5)
                    ->get()
                : collect();

            $upcomingTaxes = $canTaxes
                ? AssetTax::query()
                    ->with(['asset', 'taxType'])
                    ->where('payment_status', 'pending')
                    ->whereBetween('due_date', [now()->startOfDay(), now()->addDays(30)])
                    ->orderBy('due_date')
                    ->limit(5)
                    ->get()
                : collect();

            return [
                'totalAssets' => (int) ($assetStats?->total_assets ?? 0),
                'activeAssets' => (int) ($assetStats?->active_assets ?? 0),
                'needsAttention' => (int) ($assetStats?->needs_attention ?? 0),
                'overdueTaxes' => (int) ($taxStats?->overdue_count ?? 0),
                'outstandingTax' => (float) ($taxStats?->outstanding_total ?? 0),
                'recentMutations' => $recentMutations,
                'upcomingTaxes' => $upcomingTaxes,
            ];
        });

        return view('livewire.dashboard', $data + [
            'canAssets' => $canAssets,
            'canTaxes' => $canTaxes,
            'canMutations' => $canMutations,
        ]);
    }
}
