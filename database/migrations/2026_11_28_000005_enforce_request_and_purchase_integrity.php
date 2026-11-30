<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('assets_requests') && ! $this->hasIndex('assets_requests', 'uniq_assets_requests_document_number')) {
            Schema::table('assets_requests', function (Blueprint $table) {
                $table->unique('document_number', 'uniq_assets_requests_document_number');
            });
        }

        if (DB::getDriverName() === 'mysql' && Schema::hasTable('asset_purchases') && $this->hasForeignKey('asset_purchases', 'fk_asset_purchases_request_item')) {
            Schema::table('asset_purchases', function (Blueprint $table) {
                $table->dropForeign('fk_asset_purchases_request_item');
            });

            Schema::table('asset_purchases', function (Blueprint $table) {
                $table->foreign('asset_request_item_id', 'fk_asset_purchases_request_item')
                    ->references('id')
                    ->on('asset_request_items')
                    ->onDelete('restrict');
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql' && Schema::hasTable('asset_purchases') && $this->hasForeignKey('asset_purchases', 'fk_asset_purchases_request_item')) {
            Schema::table('asset_purchases', function (Blueprint $table) {
                $table->dropForeign('fk_asset_purchases_request_item');
            });

            Schema::table('asset_purchases', function (Blueprint $table) {
                $table->foreign('asset_request_item_id', 'fk_asset_purchases_request_item')
                    ->references('id')
                    ->on('asset_request_items')
                    ->onDelete('cascade');
            });
        }

        if (Schema::hasTable('assets_requests') && $this->hasIndex('assets_requests', 'uniq_assets_requests_document_number')) {
            Schema::table('assets_requests', function (Blueprint $table) {
                $table->dropUnique('uniq_assets_requests_document_number');
            });
        }
    }

    private function hasIndex(string $table, string $index): bool
    {
        if (DB::getDriverName() === 'sqlite') {
            return collect(DB::select("PRAGMA index_list('".$table."')"))
                ->pluck('name')
                ->contains($index);
        }

        return collect(DB::select('SHOW INDEX FROM `'.$table.'`'))
            ->pluck('Key_name')
            ->contains($index);
    }

    private function hasForeignKey(string $table, string $constraint): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $constraint)
            ->exists();
    }
};
