<?php

use Database\Seeders\AssetCategoryFieldSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        app(AssetCategoryFieldSeeder::class)->run();
    }

    public function down(): void
    {
        // Seeded category fields are left in place so admin edits are not lost.
    }
};
