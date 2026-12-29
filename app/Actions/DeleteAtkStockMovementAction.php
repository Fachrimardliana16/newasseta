<?php

namespace App\Actions;

use App\Models\AtkItem;
use App\Models\AtkStockLot;
use App\Models\AtkStockMovement;
use App\Support\AtkStockLots;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeleteAtkStockMovementAction
{
    /**
     * Reverse a stock movement and delete its history record.
     *
     * Deleting a pickup ("out") returns its quantity to stock. Deleting a
     * stock-in ("in") subtracts from stock and is only allowed while that
     * quantity is still available, so stock never drops below zero.
     */
    public static function run(AtkStockMovement $movement): void
    {
        DB::transaction(function () use ($movement): void {
            $movement = AtkStockMovement::query()->lockForUpdate()->findOrFail($movement->getKey());
            $item = AtkItem::withTrashed()->lockForUpdate()->findOrFail($movement->atk_item_id);
            $quantity = (int) $movement->quantity;
            $movementDate = $movement->movement_date?->toDateString() ?: now()->toDateString();

            if ($movement->type === 'out') {
                $item->stock = (int) $item->stock + $quantity;
                $item->save();

                AtkStockLots::restoreReverseFifo($item->id, $quantity);
                AtkStockLots::reconcile($item, $movementDate, 'Pengembalian stok dari penghapusan pengambilan');
            } elseif ($movement->type === 'in') {
                if ((int) $item->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'movement' => 'Stok masuk tidak dapat dihapus karena stoknya sudah terpakai (sisa stok '
                            .number_format((int) $item->stock, 0, ',', '.').' '.$item->unit
                            .', jumlah masuk '.number_format($quantity, 0, ',', '.').' '.$item->unit.').',
                    ]);
                }

                $item->stock = (int) $item->stock - $quantity;
                $item->save();

                AtkStockLot::query()
                    ->where('atk_stock_movement_id', $movement->id)
                    ->delete();

                AtkStockLots::reconcile($item, $movementDate);
            } else {
                throw ValidationException::withMessages([
                    'movement' => 'Jenis mutasi stok tidak dikenali.',
                ]);
            }

            $movement->delete();
        });
    }
}
