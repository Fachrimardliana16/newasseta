<?php

namespace App\Livewire;

use App\Models\Agenda;
use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\AssetTax;
use App\Models\AtkItem;
use App\Models\AtkStockMovement;
use App\Models\FuelBalance;
use App\Models\FuelTransaction;
use App\Models\PettyCashDeposit;
use App\Models\PettyCashExpense;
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
    public string $tab = 'semua';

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
        ]) ?? false;
        $canFuelTab = $user?->can('view_any_fuel') ?? false;
        $canPettyCashTab = $user?->can('view_any_petty_cash') ?? false;
        $canAtkTab = $user?->can('view_any_atk') ?? false;

        $allowed = ['semua'];

        if ($canAssetTab) {
            $allowed[] = 'aset';
        }

        if ($canFuelTab) {
            $allowed[] = 'bbm';
        }

        if ($canPettyCashTab) {
            $allowed[] = 'kas-kecil';
        }

        if ($canAtkTab) {
            $allowed[] = 'atk';
        }

        if (in_array($tab, $allowed, true)) {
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

        $canAssetTab = $canAssets || $canTaxes || $canMutations;
        $hasOverview = $canAssetTab || $canAtk || $canFuel || $canPettyCash || $canAgenda;
        $tabs = [];

        if ($hasOverview) {
            $tabs['semua'] = 'Ringkasan';
        }

        if ($canAssetTab) {
            $tabs['aset'] = 'Aset';
        }

        if ($canFuel) {
            $tabs['bbm'] = 'BBM';
        }

        if ($canPettyCash) {
            $tabs['kas-kecil'] = 'Kas Kecil';
        }

        if ($canAtk) {
            $tabs['atk'] = 'ATK';
        }

        $tab = array_key_exists($this->tab, $tabs) ? $this->tab : (array_key_first($tabs) ?? '');

        $atkLowStockThreshold = (int) app(GeneralSettings::class)->atk_low_stock_threshold;

        $cacheKey = 'dashboard:user:'.$user->getKey().':'.sha1(implode('|', $permissions).'|atk-low:'.$atkLowStockThreshold.'|date:'.Wib::now()->toDateString().'|agenda:'.Cache::get('agenda:dashboard-version', '0'));

        $data = Cache::remember($cacheKey, now()->addSeconds(30), function () use ($user, $canAssets, $canTaxes, $canMutations, $canAtk, $canFuel, $canPettyCash, $canAgenda, $atkLowStockThreshold): array {
            $assetStats = $canAssets
                ? Asset::query()
                    ->leftJoin('master_assets_status as asset_status', 'asset_status.id', '=', 'assets.status_id')
                    ->leftJoin('master_assets_condition as asset_condition', 'asset_condition.id', '=', 'assets.condition_id')
                    ->selectRaw(
                        'count(*) as total_assets,
                        sum(case when asset_status.is_active = 1 then 1 else 0 end) as active_assets,
                        sum(case when asset_condition.requires_attention = 1 then 1 else 0 end) as needs_attention,
                        coalesce(sum(assets.price), 0) as purchase_value',
                    )
                    ->first()
                : null;

            $assetByCondition = $canAssets
                ? Asset::query()
                    ->leftJoin('master_assets_condition as asset_condition', 'asset_condition.id', '=', 'assets.condition_id')
                    ->selectRaw(
                        'coalesce(asset_condition.name, ?) as name,
                        max(case when asset_condition.requires_attention = 1 then 1 else 0 end) as needs_attention,
                        count(*) as total',
                        ['Tanpa kondisi'],
                    )
                    ->groupBy('asset_condition.name')
                    ->orderByDesc('total')
                    ->get()
                : collect();

            $assetByCategory = $canAssets
                ? Asset::query()
                    ->leftJoin('master_assets_category as asset_category', 'asset_category.id', '=', 'assets.category_id')
                    ->selectRaw(
                        'coalesce(asset_category.name, ?) as name,
                        count(*) as total,
                        coalesce(sum(assets.price), 0) as total_value',
                        ['Tanpa kategori'],
                    )
                    ->groupBy('asset_category.name')
                    ->orderByDesc('total')
                    ->limit(6)
                    ->get()
                : collect();

            $assetByFunding = $canAssets
                ? Asset::query()
                    ->selectRaw('funding_source as name, count(*) as total, coalesce(sum(price), 0) as total_value')
                    ->groupBy('funding_source')
                    ->orderByDesc('total')
                    ->limit(5)
                    ->get()
                : collect();

            $recentAssets = $canAssets
                ? Asset::query()
                    ->leftJoin('master_assets_category as asset_category', 'asset_category.id', '=', 'assets.category_id')
                    ->orderByDesc('assets.created_at')
                    ->orderByDesc('assets.id')
                    ->limit(5)
                    ->get([
                        'assets.id',
                        'assets.assets_number',
                        'assets.name',
                        'assets.purchase_date',
                        'assets.price',
                        'asset_category.name as category_name',
                    ])
                : collect();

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

            $todayDate = Wib::now()->toDateString();
            $monthStart = Wib::now()->startOfMonth()->toDateString();

            $atkOverview = null;

            if ($canAtk) {
                $atkStats = AtkItem::query()
                    ->selectRaw(
                        'count(*) as items_total,
                        coalesce(sum(stock), 0) as stock_total,
                        coalesce(sum(stock * price), 0) as stock_value,
                        sum(case when stock <= 0 then 1 else 0 end) as out_count,
                        sum(case when stock > 0 and stock <= case when min_stock > 0 then min_stock else ? end then 1 else 0 end) as low_count',
                        [$atkLowStockThreshold],
                    )
                    ->first();

                $recentAtkPickups = AtkStockMovement::query()
                    ->with(['item:id,name,unit'])
                    ->where('type', 'out')
                    ->orderByDesc('movement_date')
                    ->orderByDesc('created_at')
                    ->limit(4)
                    ->get();

                $atkOverview = [
                    'items_total' => (int) ($atkStats?->items_total ?? 0),
                    'stock_total' => (int) ($atkStats?->stock_total ?? 0),
                    'stock_value' => (float) ($atkStats?->stock_value ?? 0),
                    'out_count' => (int) ($atkStats?->out_count ?? 0),
                    'low_count' => (int) ($atkStats?->low_count ?? 0),
                    'recent_pickups' => $recentAtkPickups,
                ];
            }

            $fuelOverview = null;

            if ($canFuel) {
                $latestBalanceIds = FuelBalance::query()
                    ->selectRaw('max(id) as id')
                    ->groupBy('fuel_type_id');

                $latestBalances = FuelBalance::query()
                    ->whereIn('id', $latestBalanceIds)
                    ->with('fuelType:id,name')
                    ->get();

                $fuelThreshold = (int) app(GeneralSettings::class)->fuel_low_balance_threshold;
                $fuelUsageMonth = (float) FuelTransaction::query()
                    ->whereBetween('usage_date', [$monthStart, $todayDate])
                    ->sum('amount');
                $recentFuel = FuelTransaction::query()
                    ->with(['fuelType:id,name'])
                    ->orderByDesc('usage_date')
                    ->orderByDesc('id')
                    ->limit(3)
                    ->get();

                $fuelOverview = [
                    'total_balance' => (float) $latestBalances->sum('remaining_balance'),
                    'low_count' => $latestBalances->filter(fn (FuelBalance $balance): bool => $fuelThreshold > 0 && (float) $balance->remaining_balance <= $fuelThreshold)->count(),
                    'threshold' => $fuelThreshold,
                    'usage_month' => $fuelUsageMonth,
                    'recent' => $recentFuel,
                ];
            }

            $pettyCashOverview = null;

            if ($canPettyCash) {
                $expenseStats = PettyCashExpense::query()
                    ->selectRaw(
                        'coalesce(sum(amount), 0) as total_expense,
                        coalesce(sum(case when status = ? then amount else 0 end), 0) as bon,
                        sum(case when status = ? then 1 else 0 end) as bon_count,
                        coalesce(sum(case when date between ? and ? then amount else 0 end), 0) as expense_month,
                        sum(case when date between ? and ? then 1 else 0 end) as expense_month_count',
                        [PettyCashExpense::STATUS_BON, PettyCashExpense::STATUS_BON, $monthStart, $todayDate, $monthStart, $todayDate],
                    )
                    ->first();

                $depositStats = PettyCashDeposit::query()
                    ->selectRaw(
                        'coalesce(sum(amount), 0) as total_deposit,
                        coalesce(sum(case when date between ? and ? then amount else 0 end), 0) as deposit_month',
                        [$monthStart, $todayDate],
                    )
                    ->first();

                $recentExpenses = PettyCashExpense::query()
                    ->with(['category:id,name'])
                    ->orderByDesc('date')
                    ->orderByDesc('id')
                    ->limit(3)
                    ->get();

                $pettyCashOverview = [
                    'balance' => round((float) ($depositStats?->total_deposit ?? 0) - (float) ($expenseStats?->total_expense ?? 0), 2),
                    'bon' => (float) ($expenseStats?->bon ?? 0),
                    'bon_count' => (int) ($expenseStats?->bon_count ?? 0),
                    'deposit_month' => (float) ($depositStats?->deposit_month ?? 0),
                    'expense_month' => (float) ($expenseStats?->expense_month ?? 0),
                    'expense_month_count' => (int) ($expenseStats?->expense_month_count ?? 0),
                    'recent' => $recentExpenses,
                ];
            }

            return [
                'totalAssets' => (int) ($assetStats?->total_assets ?? 0),
                'activeAssets' => (int) ($assetStats?->active_assets ?? 0),
                'needsAttention' => (int) ($assetStats?->needs_attention ?? 0),
                'purchaseValue' => (float) ($assetStats?->purchase_value ?? 0),
                'assetByCondition' => $assetByCondition,
                'assetByCategory' => $assetByCategory,
                'assetByFunding' => $assetByFunding,
                'recentAssets' => $recentAssets,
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
                'atkOverview' => $atkOverview,
                'fuelOverview' => $fuelOverview,
                'pettyCashOverview' => $pettyCashOverview,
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
