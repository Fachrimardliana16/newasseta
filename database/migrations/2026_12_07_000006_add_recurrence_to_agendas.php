<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->string('recurrence', 20)->default('none')->after('reminder_days');
            $table->unsignedSmallInteger('recurrence_interval')->default(1)->after('recurrence');
            $table->string('recurrence_unit', 10)->default('day')->after('recurrence_interval');
            $table->date('recurrence_until')->nullable()->after('recurrence_unit');
            $table->foreignId('recurrence_parent_id')
                ->nullable()
                ->after('recurrence_until')
                ->constrained('agendas')
                ->nullOnDelete();
        });

        $assignableIds = User::query()
            ->whereHas('roles', function ($query): void {
                $query->whereIn('name', ['staff', 'staff_administrasi', 'staff_ob']);
            })
            ->pluck('id');

        if ($assignableIds->isEmpty()) {
            DB::table('agenda_user')->delete();
        } else {
            DB::table('agenda_user')->whereNotIn('user_id', $assignableIds->all())->delete();
        }
    }

    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            $table->dropForeign(['recurrence_parent_id']);
            $table->dropColumn([
                'recurrence',
                'recurrence_interval',
                'recurrence_unit',
                'recurrence_until',
                'recurrence_parent_id',
            ]);
        });
    }
};
