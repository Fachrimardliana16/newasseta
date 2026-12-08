<?php

namespace App\Console\Commands;

use App\Models\FuelType;
use App\Models\User;
use App\Notifications\LowCashBalanceNotification;
use App\Services\Fuel\FuelLedgerService;
use App\Services\Fuel\PettyCashLedgerService;
use App\Settings\GeneralSettings;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;

class CheckLowCashBalances extends Command
{
    protected $signature = 'cash:check-low-balance';

    protected $description = 'Send database notifications when petty cash or fuel balances are low';

    public function handle(): int
    {
        $settings = app(GeneralSettings::class);
        $sent = 0;

        $pettyCashThreshold = (int) $settings->petty_cash_low_balance_threshold;

        if ($pettyCashThreshold > 0) {
            $balance = PettyCashLedgerService::balance();

            if ($balance <= $pettyCashThreshold) {
                $sent += $this->notifyPermission(
                    'view_any_petty_cash',
                    new LowCashBalanceNotification(
                        cashType: 'petty_cash',
                        label: 'Kas Kecil',
                        balance: $balance,
                        threshold: $pettyCashThreshold,
                        dedupeKey: 'petty_cash',
                        url: route('app.petty-cash.dashboard'),
                    ),
                    'petty_cash',
                );
            }
        }

        $fuelThreshold = (int) $settings->fuel_low_balance_threshold;

        if ($fuelThreshold > 0) {
            foreach (FuelType::query()->orderBy('name')->get() as $fuelType) {
                $balance = (float) (FuelLedgerService::latestBalance($fuelType->getKey())?->remaining_balance ?? 0);

                if ($balance > $fuelThreshold) {
                    continue;
                }

                $sent += $this->notifyPermission(
                    'view_any_fuel',
                    new LowCashBalanceNotification(
                        cashType: 'fuel',
                        label: 'Kas BBM '.$fuelType->name,
                        balance: $balance,
                        threshold: $fuelThreshold,
                        dedupeKey: 'fuel:'.$fuelType->getKey(),
                        url: route('app.fuel.dashboard'),
                    ),
                    'fuel:'.$fuelType->getKey(),
                );
            }
        }

        $this->info("Sent {$sent} low balance notification(s).");

        return self::SUCCESS;
    }

    private function notifyPermission(string $permission, LowCashBalanceNotification $notification, string $dedupeKey): int
    {
        if (! Permission::query()->where('name', $permission)->where('guard_name', 'web')->exists()) {
            return 0;
        }

        $sent = 0;

        User::query()->permission($permission)->get()->each(function (User $user) use ($notification, $dedupeKey, &$sent): void {
            $alreadySent = $user->notifications()
                ->where('data->type', 'low_cash_balance')
                ->where('data->dedupe_key', $dedupeKey)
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
