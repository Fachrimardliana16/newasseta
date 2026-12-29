<?php

namespace App\Actions;

use App\Models\AtkItem;
use App\Models\AtkStockLot;
use App\Models\AtkStockMovement;
use App\Support\AtkStockLots;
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

            AtkStockLots::reconcile($item, $movementDate);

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
                AtkStockLots::consumeFifo($item->id, $quantity);
            }

            return $movement;
        });
    }
}
