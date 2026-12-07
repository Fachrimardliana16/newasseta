<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->string('related_type', 100)->nullable()->after('reminder_days');
            $table->string('related_id', 100)->nullable()->after('related_type');
            $table->unique(['related_type', 'related_id']);
        });

        Schema::create('agenda_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_id')->constrained('agendas')->cascadeOnDelete();
            $table->uuid('user_id');
            $table->timestamps();

            $table->unique(['agenda_id', 'user_id']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('agendas', function (Blueprint $table) {
            $table->dropColumn(['budget_amount', 'realized_amount']);
        });
    }

    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->decimal('budget_amount', 15, 2)->nullable()->after('priority');
            $table->decimal('realized_amount', 15, 2)->nullable()->after('budget_amount');
        });

        Schema::dropIfExists('agenda_user');

        Schema::table('agendas', function (Blueprint $table) {
            $table->dropUnique(['related_type', 'related_id']);
            $table->dropColumn(['related_type', 'related_id']);
        });
    }
};
