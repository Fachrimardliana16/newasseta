<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.petty_cash_max_balance', 100000000);
        $this->migrator->add('general.petty_cash_low_balance_threshold', 10000000);
        $this->migrator->add('general.fuel_low_balance_threshold', 1000000);
    }
};
