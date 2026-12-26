<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('atk_items', function (Blueprint $table) {
            $table->string('barcode')->nullable()->after('name');
        });

        Schema::table('atk_items', function (Blueprint $table) {
            $table->unique('barcode');
        });

        $next = 1;

        DB::table('atk_items')
            ->whereNull('barcode')
            ->orderBy('created_at')
            ->orderBy('id')
            ->pluck('id')
            ->each(function ($id) use (&$next): void {
                do {
                    $code = 'ATK-'.str_pad((string) $next, 5, '0', STR_PAD_LEFT);
                    $next++;
                } while (DB::table('atk_items')->where('barcode', $code)->exists());

                DB::table('atk_items')->where('id', $id)->update(['barcode' => $code]);
            });

        Schema::table('atk_stock_movements', function (Blueprint $table) {
            $table->uuid('employee_id')->nullable()->after('recipient_name');
            $table->string('department_name')->nullable()->after('employee_id');
            $table->string('purpose')->nullable()->after('department_name');
        });
    }

    public function down(): void
    {
        Schema::table('atk_stock_movements', function (Blueprint $table) {
            $table->dropColumn(['employee_id', 'department_name', 'purpose']);
        });

        Schema::table('atk_items', function (Blueprint $table) {
            $table->dropUnique(['barcode']);
            $table->dropColumn('barcode');
        });
    }
};
