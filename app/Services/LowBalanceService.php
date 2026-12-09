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

        return FuelType::query()
            ->orderBy('name')
            ->get()
            ->map(function (FuelType $fuelType) use ($threshold): array {
                $balance = (float) (FuelLedgerService::latestBalance($fuelType->getKey())?->remaining_balance ?? 0);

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
