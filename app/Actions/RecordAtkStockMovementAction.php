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
        ?string $notes = null,
        ?string $photo = null,
        ?string $userId = null,
    ): AtkStockMovement {
        return DB::transaction(function () use ($itemId, $type, $quantity, $movementDate, $recipientName, $notes, $photo, $userId): AtkStockMovement {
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
                'quantity' => $quantity,
                'recipient_name' => $recipientName ?: null,
                'movement_date' => $movementDate,
                'notes' => $notes ?: null,
                'photo' => $photo,
                'users_id' => $userId,
            ]);
        });
    }
}
