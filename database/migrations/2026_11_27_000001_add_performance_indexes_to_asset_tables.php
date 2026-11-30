<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $this->addIndex('assets', ['assets_number'], 'idx_assets_number_lookup');
        $this->addIndex('assets', ['name'], 'idx_assets_name_lookup');
        $this->addIndex('assets', ['brand'], 'idx_assets_brand_lookup');

        $this->addIndex('assets_requests', ['document_number'], 'idx_assets_requests_document_lookup');
        $this->addIndex('assets_requests', ['purchase_status'], 'idx_assets_requests_purchase_status');
        $this->addIndex('assets_requests', ['date'], 'idx_assets_requests_date');

        $this->addIndex('assets_mutation', ['mutation_date'], 'idx_assets_mutation_date');
        $this->addIndex('assets_mutation', ['transaction_status_id'], 'idx_assets_mutation_transaction_status');

        $this->addIndex('assets_maintenance', ['maintenance_date'], 'idx_assets_maintenance_date');
        $this->addIndex('assets_monitoring', ['monitoring_date'], 'idx_assets_monitoring_date');
        $this->addIndex('assets_disposals', ['disposal_date'], 'idx_assets_disposals_date');
        $this->addIndex('employees', ['name'], 'idx_employees_name_lookup');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach ([
            ['assets', 'idx_assets_number_lookup'],
            ['assets', 'idx_assets_name_lookup'],
            ['assets', 'idx_assets_brand_lookup'],
            ['assets_requests', 'idx_assets_requests_document_lookup'],
            ['assets_requests', 'idx_assets_requests_purchase_status'],
            ['assets_requests', 'idx_assets_requests_date'],
            ['assets_mutation', 'idx_assets_mutation_date'],
            ['assets_mutation', 'idx_assets_mutation_transaction_status'],
            ['assets_maintenance', 'idx_assets_maintenance_date'],
            ['assets_monitoring', 'idx_assets_monitoring_date'],
            ['assets_disposals', 'idx_assets_disposals_date'],
            ['employees', 'idx_employees_name_lookup'],
        ] as [$table, $index]) {
            if ($this->hasIndex($table, $index)) {
                Schema::table($table, fn (Blueprint $table) => $table->dropIndex($index));
            }
        }
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function addIndex(string $table, array $columns, string $index): void
    {
        if (! Schema::hasTable($table) || $this->hasIndex($table, $index)) {
            return;
        }

        Schema::table($table, fn (Blueprint $blueprint) => $blueprint->index($columns, $index));
    }

    private function hasIndex(string $table, string $index): bool
    {
        return collect(DB::select('SHOW INDEX FROM `'.$table.'`'))
            ->pluck('Key_name')
            ->contains($index);
    }
};
