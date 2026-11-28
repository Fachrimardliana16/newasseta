<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql' || ! Schema::hasTable('assets') || $this->hasIndex('idx_assets_fulltext_search')) {
            return;
        }

        Schema::table('assets', function (Blueprint $table) {
            $table->fullText(['name', 'brand'], 'idx_assets_fulltext_search');
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql' || ! Schema::hasTable('assets') || ! $this->hasIndex('idx_assets_fulltext_search')) {
            return;
        }

        Schema::table('assets', function (Blueprint $table) {
            $table->dropFullText('idx_assets_fulltext_search');
        });
    }

    private function hasIndex(string $index): bool
    {
        return collect(DB::select('SHOW INDEX FROM `assets`'))
            ->pluck('Key_name')
            ->contains($index);
    }
};
