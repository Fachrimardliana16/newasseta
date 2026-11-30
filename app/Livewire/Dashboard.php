<?php

namespace App\Livewire;

use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\AssetTax;
use App\Models\AtkItem;
use App\Settings\GeneralSettings;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    #[Url]
    public string $tab = 'aset';

    public function mount(): void
    {
        $user = auth()->user();

        if ($user?->hasRole('staff_ob') && ! $user->hasAnyRole(['super_admin', 'admin', 'staff_administrasi'])) {
            $this->redirectRoute('app.ob-reports', navigate: true);
        }
    }

    public function setTab(string $tab): void
    {
        $user = auth()->user();
        $canAssetTab = $user?->canAny([
            'view_any_asset',
            'view_any_asset::tax',
            'view_any_asset::mutation',
            'view_any_atk',
        ]) ?? false;
        $canFuelTab = $user?->can('view_any_fuel') ?? false;
        $canPettyCashTab = $user?->can('view_any_petty_cash') ?? false;

        if (($tab === 'aset' && $canAssetTab)
            || ($tab === 'bbm' && $canFuelTab)
            || ($tab === 'kas-kecil' && $canPettyCashTab)) {
            $this->tab = $tab;
        }
    }

    public function render()
    {
        $user = auth()->user();
        $permissions = $user?->getAllPermissions()->pluck('name')->sort()->values()->all() ?? [];

        $canAssets = in_array('view_any_asset', $permissions, true);
        $canTaxes = in_array('view_any_asset::tax', $permissions, true);
        $canMutations = in_array('view_any_asset::mutation', $permissions, true);
        $canAtk = in_array('view_any_atk', $permissions, true);
        $canFuel = in_array('view_any_fuel', $permissions, true);
        $canPettyCash = in_array('view_any_petty_cash', $permissions, true);

        $tabs = [];

        if ($canAssets || $canTaxes || $canMutations || $canAtk) {
            $tabs['aset'] = 'Aset';
        }

        if ($canFuel) {
            $tabs['bbm'] = 'BBM';
        }

        if ($canPettyCash) {
            $tabs['kas-kecil'] = 'Kas Kecil';
        }

        $tab = array_key_exists($this->tab, $tabs) ? $this->tab : (array_key_first($tabs) ?? 'aset');

        $atkLowStockThreshold = (int) app(GeneralSettings::class)->atk_low_stock_threshold;

        $cacheKey = 'dashboard:user:'.sha1(implode('|', $permissions).'|atk-low:'.$atkLowStockThreshold);

        $data = Cache::remember($cacheKey, now()->addSeconds(30), function () use ($canAssets, $canTaxes, $canMutations, $canAtk, $atkLowStockThreshold): array {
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

            $lowStockQuery = $canAtk ? AtkItem::query()->lowStock($atkLowStockThreshold) : null;

            $lowStockItems = $lowStockQuery
                ? (clone $lowStockQuery)
                    ->orderBy('stock')
                    ->orderBy('name')
                    ->limit(5)
                    ->get(['id', 'name', 'stock', 'min_stock', 'unit'])
                : collect();

            $lowStockCount = $lowStockQuery ? (clone $lowStockQuery)->count() : 0;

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
                'lowStockItems' => $lowStockItems,
                'lowStockCount' => $lowStockCount,
            ];
        });

        return view('livewire.dashboard', $data + [
            'canAssets' => $canAssets,
            'canTaxes' => $canTaxes,
            'canMutations' => $canMutations,
            'canAtk' => $canAtk,
            'canFuel' => $canFuel,
            'canPettyCash' => $canPettyCash,
            'tabs' => $tabs,
            'tab' => $tab,
            'atkLowStockThreshold' => $atkLowStockThreshold,
        ]);
    }
}
