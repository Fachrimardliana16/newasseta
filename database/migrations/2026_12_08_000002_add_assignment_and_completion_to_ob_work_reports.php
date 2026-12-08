<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ob_work_reports', function (Blueprint $table) {
            $table->uuid('assigned_to')->nullable()->after('users_id');
            $table->timestamp('completed_at')->nullable()->after('assigned_to');
            $table->uuid('completed_by')->nullable()->after('completed_at');
            $table->text('completion_notes')->nullable()->after('completed_by');

            $table->index('assigned_to');
            $table->foreign('assigned_to')->references('id')->on('users')->nullOnDelete();
            $table->foreign('completed_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ob_work_reports', function (Blueprint $table) {
            $table->dropForeign(['assigned_to']);
            $table->dropForeign(['completed_by']);
            $table->dropIndex(['assigned_to']);
            $table->dropColumn(['assigned_to', 'completed_at', 'completed_by', 'completion_notes']);
        });
    }
};
