<?php

namespace App\Services;

use App\Models\FuelType;
use App\Models\User;
use App\Notifications\LowCashBalanceNotification;
use App\Services\Fuel\FuelLedgerService;
use App\Services\Fuel\PettyCashLedgerService;
use App\Settings\GeneralSettings;
use Spatie\Permission\Models\Permission;

class LowBalanceNotifier
{
    public function checkPettyCash(): int
    {
        $threshold = (int) app(GeneralSettings::class)->petty_cash_low_balance_threshold;

        if ($threshold <= 0) {
            return 0;
        }

        $balance = PettyCashLedgerService::balance();

        if ($balance > $threshold) {
            return 0;
        }

        $state = $balance <= 0 ? 'habis' : 'menipis';

        return $this->notifyPermission(
            'view_any_petty_cash',
            new LowCashBalanceNotification(
                cashType: 'petty_cash',
                label: 'Kas Kecil',
                balance: $balance,
                threshold: $threshold,
                dedupeKey: 'petty_cash',
                url: route('app.petty-cash.dashboard'),
            ),
            'petty_cash',
            $state,
        );
    }

    public function checkFuel(int|string $fuelTypeId): int
    {
        $threshold = (int) app(GeneralSettings::class)->fuel_low_balance_threshold;

        if ($threshold <= 0) {
            return 0;
        }

        $fuelType = FuelType::query()->find($fuelTypeId);

        if ($fuelType === null) {
            return 0;
        }

        $balance = (float) (FuelLedgerService::latestBalance($fuelType->getKey())?->remaining_balance ?? 0);

        if ($balance > $threshold) {
            return 0;
        }

        $state = $balance <= 0 ? 'habis' : 'menipis';

        return $this->notifyPermission(
            'view_any_fuel',
            new LowCashBalanceNotification(
                cashType: 'fuel',
                label: 'Kas BBM '.$fuelType->name,
                balance: $balance,
                threshold: $threshold,
                dedupeKey: 'fuel:'.$fuelType->getKey(),
                url: route('app.fuel.dashboard'),
            ),
            'fuel:'.$fuelType->getKey(),
            $state,
        );
    }

    private function notifyPermission(string $permission, LowCashBalanceNotification $notification, string $dedupeKey, string $state): int
    {
        if (! Permission::query()->where('name', $permission)->where('guard_name', 'web')->exists()) {
            return 0;
        }

        $sent = 0;

        User::permission($permission)->get()->each(function (User $user) use ($notification, $dedupeKey, $state, &$sent): void {
            $alreadySent = $user->notifications()
                ->where('data->type', 'low_cash_balance')
                ->where('data->dedupe_key', $dedupeKey)
                ->where('data->state', $state)
                ->where('created_at', '>=', now()->subDay())
                ->exists();

            if ($alreadySent) {
                return;
            }

            $user->notify($notification);
            $sent++;
        });

        return $sent;
    }
}
