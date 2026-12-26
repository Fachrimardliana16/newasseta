<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('atk_stock_lots')) {
            Schema::create('atk_stock_lots', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('atk_item_id');
                $table->uuid('atk_stock_movement_id')->nullable();
                $table->date('received_date');
                $table->integer('quantity');
                $table->integer('remaining');
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->foreign('atk_item_id')->references('id')->on('atk_items')->cascadeOnDelete();
                $table->foreign('atk_stock_movement_id')->references('id')->on('atk_stock_movements')->nullOnDelete();
                $table->index(['atk_item_id', 'received_date']);
            });
        }

        $now = now();

        $items = DB::table('atk_items')
            ->where('stock', '>', 0)
            ->get(['id', 'stock', 'created_at']);

        foreach ($items as $item) {
            $alreadyHasLot = DB::table('atk_stock_lots')
                ->where('atk_item_id', $item->id)
                ->exists();

            if ($alreadyHasLot) {
                continue;
            }

            DB::table('atk_stock_lots')->insert([
                'id' => (string) Str::uuid(),
                'atk_item_id' => $item->id,
                'atk_stock_movement_id' => null,
                'received_date' => $item->created_at ? substr((string) $item->created_at, 0, 10) : $now->toDateString(),
                'quantity' => (int) $item->stock,
                'remaining' => (int) $item->stock,
                'notes' => 'Saldo awal stok lama (FIFO)',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('atk_stock_lots');
    }
};
