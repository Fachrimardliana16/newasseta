<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql' || ! Schema::hasTable('assets_requests') || $this->hasIndex()) {
            return;
        }

        Schema::table('assets_requests', function (Blueprint $table) {
            $table->fullText(['document_number', 'desc'], 'idx_assets_requests_search_fulltext');
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql' || ! Schema::hasTable('assets_requests') || ! $this->hasIndex()) {
            return;
        }

        Schema::table('assets_requests', function (Blueprint $table) {
            $table->dropFullText('idx_assets_requests_search_fulltext');
        });
    }

    private function hasIndex(): bool
    {
        return collect(DB::select('SHOW INDEX FROM `assets_requests`'))
            ->pluck('Key_name')
            ->contains('idx_assets_requests_search_fulltext');
    }
};
