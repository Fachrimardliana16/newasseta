<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sub lokasi bersifat opsional saat aset ditempatkan langsung.
     */
    public function up(): void
    {
        Schema::table('assets_mutation', function (Blueprint $table) {
            $table->uuid('sub_location_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('assets_mutation', function (Blueprint $table) {
            $table->uuid('sub_location_id')->nullable(false)->change();
        });
    }
};
