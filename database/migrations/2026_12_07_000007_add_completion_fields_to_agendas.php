<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->text('completion_notes')->nullable()->after('reminder_days');
            $table->string('completion_photo')->nullable()->after('completion_notes');
            $table->timestamp('completed_at')->nullable()->after('completion_photo');
        });
    }

    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->dropColumn(['completion_notes', 'completion_photo', 'completed_at']);
        });
    }
};
