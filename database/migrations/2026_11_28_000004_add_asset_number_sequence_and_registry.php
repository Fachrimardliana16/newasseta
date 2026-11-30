<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('asset_number_sequences')) {
            Schema::create('asset_number_sequences', function (Blueprint $table) {
                $table->unsignedSmallInteger('year')->primary();
                $table->unsignedBigInteger('last_number')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('asset_number_registry')) {
            Schema::create('asset_number_registry', function (Blueprint $table) {
                $table->string('number')->primary();
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('asset_purchases', 'sequence_number')) {
            Schema::table('asset_purchases', function (Blueprint $table) {
                $table->unsignedInteger('sequence_number')->nullable()->after('item_index');
            });
        }

        if (Schema::hasTable('asset_purchases')) {
            $yearExpression = DB::getDriverName() === 'sqlite'
                ? "strftime('%Y', purchase_date)"
                : 'YEAR(purchase_date)';

            $years = DB::table('asset_purchases')
                ->selectRaw($yearExpression.' as year, COUNT(DISTINCT assetrequest_id) as total')
                ->whereNotNull('purchase_date')
                ->groupBy('year')
                ->get();

            foreach ($years as $row) {
                DB::table('asset_number_sequences')->updateOrInsert(
                    ['year' => (int) $row->year],
                    ['last_number' => (int) $row->total, 'created_at' => now(), 'updated_at' => now()],
                );
            }
        }

        if (Schema::hasTable('assets') && Schema::hasTable('asset_purchases')) {
            $numbers = DB::table('assets')
                ->whereNotNull('assets_number')
                ->pluck('assets_number')
                ->merge(DB::table('asset_purchases')->whereNotNull('assets_number')->pluck('assets_number'))
                ->unique()
                ->values();

            foreach ($numbers->chunk(500) as $chunk) {
                DB::table('asset_number_registry')->insertOrIgnore(
                    $chunk->map(fn (string $number): array => [
                        'number' => $number,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])->all(),
                );
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('asset_purchases', 'sequence_number')) {
            Schema::table('asset_purchases', function (Blueprint $table) {
                $table->dropColumn('sequence_number');
            });
        }

        Schema::dropIfExists('asset_number_registry');
        Schema::dropIfExists('asset_number_sequences');
    }
};
