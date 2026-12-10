<?php

namespace App\Services;

use App\Models\FuelType;
use App\Services\Fuel\FuelLedgerService;
use App\Services\Fuel\PettyCashLedgerService;
use App\Settings\GeneralSettings;

class LowBalanceService
{
    /**
     * @return array<int, array{label: string, balance: float, threshold: int, state: string}>
     */
    public function fuelAlerts(): array
    {
        $threshold = (int) app(GeneralSettings::class)->fuel_low_balance_threshold;

        if ($threshold <= 0) {
            return [];
        }

        // One query for every fuel type's newest balance, instead of one
        // query per type (N+1 that grew with the number of fuel types).
        $latestBalances = \App\Models\FuelBalance::query()
            ->whereIn('fuel_type_id', FuelType::query()->select('id'))
            ->whereNotExists(function ($query) {
                $query->select(\Illuminate\Support\Facades\DB::raw(1))
                    ->from('fuel_balances as newer')
                    ->whereColumn('newer.fuel_type_id', 'fuel_balances.fuel_type_id')
                    ->where(function ($query) {
                        $query->whereColumn('newer.date', '>', 'fuel_balances.date')
                            ->orWhere(function ($query) {
                                $query->whereColumn('newer.date', '=', 'fuel_balances.date')
                                    ->whereColumn('newer.id', '>', 'fuel_balances.id');
                            });
                    });
            })
            ->get()
            ->keyBy('fuel_type_id');

        return FuelType::query()
            ->orderBy('name')
            ->get()
            ->map(function (FuelType $fuelType) use ($threshold, $latestBalances): array {
                $balance = (float) ($latestBalances->get($fuelType->getKey())?->remaining_balance ?? 0);

                return [
                    'label' => 'BBM '.$fuelType->name,
                    'balance' => $balance,
                    'threshold' => $threshold,
                    'state' => $balance <= 0 ? 'habis' : 'menipis',
                ];
            })
            ->filter(fn (array $alert): bool => $alert['balance'] <= $alert['threshold'])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{label: string, balance: float, threshold: int, state: string}>
     */
    public function pettyCashAlerts(): array
    {
        $threshold = (int) app(GeneralSettings::class)->petty_cash_low_balance_threshold;

        if ($threshold <= 0) {
            return [];
        }

        $balance = PettyCashLedgerService::balance();

        if ($balance > $threshold) {
            return [];
        }

        return [
            [
                'label' => 'Kas Kecil',
                'balance' => $balance,
                'threshold' => $threshold,
                'state' => $balance <= 0 ? 'habis' : 'menipis',
            ],
        ];
    }
}
