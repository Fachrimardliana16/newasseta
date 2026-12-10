<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var array<int, string>
     */
    private array $tables = [
        'master_assets_category',
        'master_assets_complaint_status',
        'master_assets_condition',
        'master_assets_locations',
        'master_assets_status',
        'master_assets_sub_locations',
        'master_assets_transaction_status',
        'master_cabang_unit',
        'master_departments',
        'master_employee_position',
        'master_sub_departments',
        'master_tax_types',
        'atk_items',
        'atk_stock_movements',
        'ob_work_reports',
        'asset_category_fields',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'deleted_at')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'deleted_at')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropSoftDeletes();
            });
        }
    }
};
