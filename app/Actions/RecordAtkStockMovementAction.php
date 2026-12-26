<?php

namespace App\Actions;

use App\Models\AtkItem;
use App\Models\AtkStockLot;
use App\Models\AtkStockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecordAtkStockMovementAction
{
    public static function run(
        string $itemId,
        string $type,
        int $quantity,
        string $movementDate,
        ?string $recipientName = null,
        ?string $employeeId = null,
        ?string $departmentName = null,
        ?string $purpose = null,
        ?string $notes = null,
        ?string $photo = null,
        ?string $userId = null,
        string $source = 'app',
    ): AtkStockMovement {
        return DB::transaction(function () use ($itemId, $type, $quantity, $movementDate, $recipientName, $employeeId, $departmentName, $purpose, $notes, $photo, $userId, $source): AtkStockMovement {
            $item = AtkItem::query()->lockForUpdate()->findOrFail($itemId);

            if ($type === 'out' && $quantity > (int) $item->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah keluar melebihi stok tersedia ('.$item->stock.' '.$item->unit.').',
                ]);
            }

            self::reconcileLotsWithStock($item, $movementDate);

            $item->stock = $type === 'in'
                ? (int) $item->stock + $quantity
                : (int) $item->stock - $quantity;
            $item->save();

            $movement = AtkStockMovement::query()->create([
                'atk_item_id' => $item->id,
                'type' => $type,
                'source' => in_array($source, [AtkStockMovement::SOURCE_APP, AtkStockMovement::SOURCE_INTERNAL_FORM], true)
                    ? $source
                    : AtkStockMovement::SOURCE_APP,
                'quantity' => $quantity,
                'recipient_name' => $recipientName ?: null,
                'employee_id' => $employeeId ?: null,
                'department_name' => $departmentName ?: null,
                'purpose' => $purpose ?: null,
                'movement_date' => $movementDate,
                'notes' => $notes ?: null,
                'photo' => $photo,
                'users_id' => $userId,
            ]);

            if ($type === 'in') {
                AtkStockLot::query()->create([
                    'atk_item_id' => $item->id,
                    'atk_stock_movement_id' => $movement->id,
                    'received_date' => $movementDate,
                    'quantity' => $quantity,
                    'remaining' => $quantity,
                    'notes' => $notes ?: null,
                ]);
            } else {
                self::consumeLotsFifo($item->id, $quantity);
            }

            return $movement;
        });
    }

    private static function reconcileLotsWithStock(AtkItem $item, string $fallbackDate): void
    {
        $lots = AtkStockLot::query()
            ->where('atk_item_id', $item->id)
            ->where('remaining', '>', 0)
            ->lockForUpdate()
            ->get();

        $lotRemaining = (int) $lots->sum('remaining');
        $stock = (int) $item->stock;

        if ($lotRemaining < $stock) {
            $difference = $stock - $lotRemaining;
            $receivedDate = $item->created_at?->toDateString() ?: $fallbackDate;

            AtkStockLot::query()->create([
                'atk_item_id' => $item->id,
                'atk_stock_movement_id' => null,
                'received_date' => $receivedDate,
                'quantity' => $difference,
                'remaining' => $difference,
                'notes' => 'Saldo awal stok lama (FIFO)',
            ]);

            return;
        }

        if ($lotRemaining > $stock) {
            $excess = $lotRemaining - $stock;

            foreach ($lots->sortByDesc(fn (AtkStockLot $lot) => $lot->received_date?->timestamp ?? 0) as $lot) {
                if ($excess <= 0) {
                    break;
                }

                $take = min((int) $lot->remaining, $excess);
                $lot->remaining = (int) $lot->remaining - $take;
                $lot->save();
                $excess -= $take;
            }
        }
    }

    private static function consumeLotsFifo(string $itemId, int $quantity): void
    {
        $toConsume = $quantity;

        $lots = AtkStockLot::query()
            ->where('atk_item_id', $itemId)
            ->where('remaining', '>', 0)
            ->orderBy('received_date')
            ->orderBy('created_at')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($lots as $lot) {
            if ($toConsume <= 0) {
                break;
            }

            $take = min((int) $lot->remaining, $toConsume);
            $lot->remaining = (int) $lot->remaining - $take;
            $lot->save();
            $toConsume -= $take;
        }
    }
}
