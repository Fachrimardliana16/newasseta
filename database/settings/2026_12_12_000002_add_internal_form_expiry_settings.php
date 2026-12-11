<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('internal_forms.complaint_expires_at', '');
        $this->migrator->add('internal_forms.atk_expires_at', '');
    }
};
