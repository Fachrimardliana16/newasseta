<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Duplicate of 2026_04_15_080649_add_sub_department_to_assets_requests_table.php.
        // Guarded so a clean database can migrate without a duplicate-column error.
        if (Schema::hasColumn('assets_requests', 'sub_department_id')) {
            return;
        }

        Schema::table('assets_requests', function (Blueprint $table) {
            $table->uuid('sub_department_id')->nullable()->after('department_id');
            $table->foreign('sub_department_id')->references('id')->on('master_sub_departments')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The column is owned by 2026_04_15_080649; this duplicate created nothing to undo.
    }
};
