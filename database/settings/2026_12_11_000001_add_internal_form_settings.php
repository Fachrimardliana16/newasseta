<?php

use Illuminate\Support\Str;
use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('internal_forms.complaint_token', Str::random(64));
        $this->migrator->add('internal_forms.complaint_enabled', true);
        $this->migrator->add('internal_forms.atk_token', Str::random(64));
        $this->migrator->add('internal_forms.atk_enabled', true);
    }
};
