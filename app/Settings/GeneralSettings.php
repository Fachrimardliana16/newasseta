<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $brand_name;

    public ?string $brand_logo;

    public string $brand_logoHeight;

    public bool $site_active;

    public ?string $site_favicon;

    public array $site_theme;

    public int $atk_low_stock_threshold;

    public int $petty_cash_max_balance;

    public int $petty_cash_low_balance_threshold;

    public int $fuel_low_balance_threshold;

    public static function group(): string
    {
        return 'general';
    }
}
