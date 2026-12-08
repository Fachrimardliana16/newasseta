<?php

namespace App\Livewire\Fuel;

use App\Models\FuelBalance;
use App\Models\FuelTransaction;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Services\Fuel\FuelLedgerService;
use App\Settings\GeneralSettings;
use App\Support\Wib;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard BBM')]
class Dashboard extends Component
{
    public bool $embedded = false;

    public function mount(bool $embedded = false): void
    {
        $this->embedded = $embedded;
        abort_unless(auth()->user()?->can('view_any_fuel'), 403);
    }

    public function render()
    {
        $startOfMonth = now()->startOfMonth();
        $lowThreshold = (int) app(GeneralSettings::class)->fuel_low_balance_threshold;
        $fuelTypes = FuelType::query()->orderBy('name')->get();

        $cards = $fuelTypes->map(function (FuelType $type) use ($startOfMonth, $lowThreshold): array {
            $latest = FuelLedgerService::latestBalance($type->getKey());
            $remaining = (float) ($latest?->remaining_balance ?? 0);
            $max = (float) $type->max_deposit;
            $percent = $max > 0 ? min(100, round($remaining / $max * 100, 1)) : 0;
            $usage = (float) FuelTransaction::query()
                ->where('fuel_type_id', $type->getKey())
                ->whereBetween('usage_date', [$startOfMonth->toDateString(), Wib::now()->toDateString()])
                ->sum('amount');

            return [
                'type' => $type,
                'remaining' => $remaining,
                'max' => $max,
                'percent' => $percent,
                'usage_month' => $usage,
                'capacity' => FuelLedgerService::depositCapacity($type, $remaining),
                'is_low' => $lowThreshold > 0 && $remaining <= $lowThreshold,
            ];
        });

        $totalBalance = (float) $cards->sum('remaining');
        $anyLow = $cards->contains(fn (array $card): bool => $card['is_low']);
        $depositsMonth = (float) FuelBalance::query()
            ->whereBetween('date', [$startOfMonth->toDateString(), Wib::now()->toDateString()])
            ->sum('deposit_amount');
        $usageMonth = (float) FuelTransaction::query()
            ->whereBetween('usage_date', [$startOfMonth->toDateString(), Wib::now()->toDateString()])
            ->sum('amount');
        $volumeMonth = (float) FuelTransaction::query()
            ->whereBetween('usage_date', [$startOfMonth->toDateString(), Wib::now()->toDateString()])
            ->sum('volume');
        $transactionsMonth = (int) FuelTransaction::query()
            ->whereBetween('usage_date', [$startOfMonth->toDateString(), Wib::now()->toDateString()])
            ->count();

        $months = collect(range(5, 0))->map(function (int $offset): array {
            $month = Carbon::now()->startOfMonth()->subMonths($offset);

            return [
                'label' => $month->translatedFormat('M'),
                'deposit' => (float) FuelBalance::query()
                    ->whereBetween('date', [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()])
                    ->sum('deposit_amount'),
                'usage' => (float) FuelTransaction::query()
                    ->whereBetween('usage_date', [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()])
                    ->sum('amount'),
            ];
        });

        $chartMax = max(1, (float) $months->max(fn (array $month): float => max($month['deposit'], $month['usage'])));

        $topVehicles = FuelTransaction::query()
            ->whereBetween('usage_date', [$startOfMonth->toDateString(), Wib::now()->toDateString()])
            ->selectRaw('license_plate, owner, count(*) as transactions_count, sum(amount) as amount_total')
            ->groupBy('license_plate', 'owner')
            ->orderByDesc('amount_total')
            ->limit(5)
            ->get();

        $recentTransactions = FuelTransaction::query()
            ->with(['fuel', 'fuelType', 'vehicle'])
            ->orderByDesc('usage_date')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('livewire.fuel.dashboard', [
            'cards' => $cards,
            'anyLow' => $anyLow,
            'lowThreshold' => $lowThreshold,
            'totalBalance' => $totalBalance,
            'depositsMonth' => $depositsMonth,
            'usageMonth' => $usageMonth,
            'volumeMonth' => $volumeMonth,
            'transactionsMonth' => $transactionsMonth,
            'months' => $months,
            'chartMax' => $chartMax,
            'topVehicles' => $topVehicles,
            'recentTransactions' => $recentTransactions,
            'vehicleCount' => FuelVehicle::query()->where('is_active', true)->count(),
            'lowBalanceCount' => $cards->where('is_low', true)->count(),
        ]);
    }
}
