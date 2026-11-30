<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('atk_stock_movements', function (Blueprint $table) {
            $table->string('recipient_name')->nullable()->after('quantity');
            $table->string('photo')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('atk_stock_movements', function (Blueprint $table) {
            $table->dropColumn(['recipient_name', 'photo']);
        });
    }
};
