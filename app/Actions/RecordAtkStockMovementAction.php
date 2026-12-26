<?php

namespace App\Actions;

use App\Models\AtkItem;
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

            $item->stock = $type === 'in'
                ? (int) $item->stock + $quantity
                : (int) $item->stock - $quantity;
            $item->save();

            return AtkStockMovement::query()->create([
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
        });
    }
}
