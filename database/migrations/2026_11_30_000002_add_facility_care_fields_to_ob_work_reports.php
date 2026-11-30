<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ob_work_reports', function (Blueprint $table) {
            $table->string('report_type', 20)->default('task')->after('status');
            $table->string('category', 50)->nullable()->after('report_type');

            $table->index('report_type');
        });
    }

    public function down(): void
    {
        Schema::table('ob_work_reports', function (Blueprint $table) {
            $table->dropIndex(['report_type']);
            $table->dropColumn(['report_type', 'category']);
        });
    }
};
