<?php

namespace App\Livewire;

use App\Models\Agenda;
use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\AssetTax;
use App\Models\AtkItem;
use App\Models\User;
use App\Settings\GeneralSettings;
use App\Support\Wib;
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
        abort_unless($user instanceof User, 403);

        $permissions = $user->getAllPermissions()->pluck('name')->sort()->values()->all();

        $canAssets = in_array('view_any_asset', $permissions, true);
        $canTaxes = in_array('view_any_asset::tax', $permissions, true);
        $canMutations = in_array('view_any_asset::mutation', $permissions, true);
        $canAtk = in_array('view_any_atk', $permissions, true);
        $canFuel = in_array('view_any_fuel', $permissions, true);
        $canPettyCash = in_array('view_any_petty_cash', $permissions, true);
        $canAgenda = in_array('view_any_agenda', $permissions, true);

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

        $cacheKey = 'dashboard:user:'.$user->getKey().':'.sha1(implode('|', $permissions).'|atk-low:'.$atkLowStockThreshold.'|date:'.Wib::now()->toDateString().'|agenda:'.Cache::get('agenda:dashboard-version', '0'));

        $data = Cache::remember($cacheKey, now()->addSeconds(30), function () use ($user, $canAssets, $canTaxes, $canMutations, $canAtk, $canAgenda, $atkLowStockThreshold): array {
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
                        [Wib::now()->toDateString()],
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
                    ->whereBetween('due_date', [Wib::now()->startOfDay(), Wib::now()->addDays(30)])
                    ->orderBy('due_date')
                    ->limit(5)
                    ->get()
                : collect();

            $visibleAgenda = fn () => Agenda::query()->visibleTo($user);
            $today = Wib::now()->toDateString();

            $agendaToday = $canAgenda
                ? $visibleAgenda()
                    ->with('assignees:id,firstname,lastname,username')
                    ->activeOn($today)
                    ->where('status', '!=', Agenda::STATUS_CANCELLED)
                    ->orderByRaw('start_time is null')
                    ->orderBy('start_time')
                    ->orderBy('title')
                    ->limit(5)
                    ->get()
                : collect();

            $agendaTodayCount = $canAgenda
                ? $visibleAgenda()
                    ->activeOn($today)
                    ->where('status', '!=', Agenda::STATUS_CANCELLED)
                    ->count()
                : 0;
            $agendaTodayCompletedCount = $canAgenda
                ? $visibleAgenda()
                    ->activeOn($today)
                    ->where('status', Agenda::STATUS_COMPLETED)
                    ->count()
                : 0;
            $agendaUpcomingCount = $canAgenda ? $visibleAgenda()->pendingUpcoming(7)->count() : 0;
            $agendaOverdueCount = $canAgenda ? $visibleAgenda()->pendingOverdue()->count() : 0;

            $agendaNextRealization = $canAgenda
                ? $visibleAgenda()
                    ->with('assignees:id,firstname,lastname,username')
                    ->pending()
                    ->where('category', Agenda::CATEGORY_REALISASI_ANGGARAN)
                    ->whereDate('start_date', '>=', Wib::now()->toDateString())
                    ->orderBy('start_date')
                    ->orderByRaw('start_time is null')
                    ->orderBy('start_time')
                    ->first()
                : null;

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
                'agendaToday' => $agendaToday,
                'agendaTodayCount' => $agendaTodayCount,
                'agendaTodayCompletedCount' => $agendaTodayCompletedCount,
                'agendaUpcomingCount' => $agendaUpcomingCount,
                'agendaOverdueCount' => $agendaOverdueCount,
                'agendaNextRealization' => $agendaNextRealization,
            ];
        });

        return view('livewire.dashboard', $data + [
            'canAssets' => $canAssets,
            'canTaxes' => $canTaxes,
            'canMutations' => $canMutations,
            'canAtk' => $canAtk,
            'canFuel' => $canFuel,
            'canPettyCash' => $canPettyCash,
            'canAgenda' => $canAgenda,
            'canCreateAgenda' => $user->can('create_agenda') && $user->isAgendaManager(),
            'tabs' => $tabs,
            'tab' => $tab,
            'atkLowStockThreshold' => $atkLowStockThreshold,
        ]);
    }
}
