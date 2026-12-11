<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ob_work_reports') && ! Schema::hasColumn('ob_work_reports', 'source')) {
            Schema::table('ob_work_reports', function (Blueprint $table): void {
                $table->string('source', 20)->default('app')->after('report_type');
                $table->index('source');
            });
        }

        if (Schema::hasTable('atk_stock_movements') && ! Schema::hasColumn('atk_stock_movements', 'source')) {
            Schema::table('atk_stock_movements', function (Blueprint $table): void {
                $table->string('source', 20)->default('app')->after('type');
                $table->index(['source', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ob_work_reports') && Schema::hasColumn('ob_work_reports', 'source')) {
            Schema::table('ob_work_reports', function (Blueprint $table): void {
                $table->dropIndex(['source']);
                $table->dropColumn('source');
            });
        }

        if (Schema::hasTable('atk_stock_movements') && Schema::hasColumn('atk_stock_movements', 'source')) {
            Schema::table('atk_stock_movements', function (Blueprint $table): void {
                $table->dropIndex(['source', 'created_at']);
                $table->dropColumn('source');
            });
        }
    }
};
