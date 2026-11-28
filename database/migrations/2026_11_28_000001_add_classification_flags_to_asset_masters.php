<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('master_assets_status', 'is_active')) {
            Schema::table('master_assets_status', function (Blueprint $table) {
                $table->boolean('is_active')->default(false);
            });
        }

        if (! Schema::hasColumn('master_assets_condition', 'requires_attention')) {
            Schema::table('master_assets_condition', function (Blueprint $table) {
                $table->boolean('requires_attention')->default(false);
            });
        }

        // Preserve the meaning of the existing masters once, so later renames
        // do not change KPI totals. Admins can adjust the flags afterwards.
        DB::table('master_assets_status')
            ->whereIn('name', ['Active', 'Aktif'])
            ->update(['is_active' => true]);

        DB::table('master_assets_condition')
            ->whereIn('name', ['Rusak', 'Perlu Perbaikan'])
            ->update(['requires_attention' => true]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('master_assets_status', 'is_active')) {
            Schema::table('master_assets_status', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }

        if (Schema::hasColumn('master_assets_condition', 'requires_attention')) {
            Schema::table('master_assets_condition', function (Blueprint $table) {
                $table->dropColumn('requires_attention');
            });
        }
    }
};
