<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class InternalFormSettings extends Settings
{
    public string $complaint_token;

    public bool $complaint_enabled;

    public string $complaint_expires_at;

    public string $atk_token;

    public bool $atk_enabled;

    public string $atk_expires_at;

    public static function group(): string
    {
        return 'internal_forms';
    }
}
