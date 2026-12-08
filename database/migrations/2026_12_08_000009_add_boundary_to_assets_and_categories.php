<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->json('boundary_geojson')->nullable()->after('map_address');
        });

        Schema::table('master_assets_category', function (Blueprint $table) {
            $table->boolean('boundary_enabled')->default(false)->after('desc');
        });
    }

    public function down(): void
    {
        Schema::table('master_assets_category', function (Blueprint $table) {
            $table->dropColumn('boundary_enabled');
        });

        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn('boundary_geojson');
        });
    }
};
