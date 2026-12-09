<?php

namespace App\Console\Commands;

use App\Models\FuelType;
use App\Services\LowBalanceNotifier;
use Illuminate\Console\Command;

class CheckLowCashBalances extends Command
{
    protected $signature = 'cash:check-low-balance';

    protected $description = 'Send database notifications when petty cash or fuel balances are low';

    public function handle(): int
    {
        $notifier = app(LowBalanceNotifier::class);
        $sent = $notifier->checkPettyCash();

        foreach (FuelType::query()->orderBy('name')->get() as $fuelType) {
            $sent += $notifier->checkFuel($fuelType->getKey());
        }

        $this->info("Sent {$sent} low balance notification(s).");

        return self::SUCCESS;
    }
}
