<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->json('metadata')->nullable()->after('map_address');
        });

        Schema::create('asset_category_fields', function (Blueprint $table) {
            $table->id();
            $table->uuid('category_id');
            $table->string('key', 50);
            $table->string('label');
            $table->string('type', 20)->default('text');
            $table->json('options')->nullable();
            $table->string('unit', 30)->nullable();
            $table->string('help_text')->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('show_in_detail')->default(true);
            $table->boolean('show_in_pdf')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('master_assets_category')->cascadeOnDelete();
            $table->unique(['category_id', 'key']);
            $table->index(['category_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_category_fields');

        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn('metadata');
        });
    }
};
