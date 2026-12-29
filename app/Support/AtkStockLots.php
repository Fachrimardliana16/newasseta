<?php

namespace App\Support;

use App\Models\AtkItem;
use App\Models\AtkStockLot;

final class AtkStockLots
{
    /**
     * Keep FIFO lot balances aligned with the item's running stock.
     */
    public static function reconcile(AtkItem $item, string $fallbackDate, string $openingNote = 'Saldo awal stok lama (FIFO)'): void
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
                'notes' => $openingNote,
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

    public static function consumeFifo(string $itemId, int $quantity): void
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

    /**
     * Undo FIFO consumption by refilling the most recently consumed lots first.
     *
     * @return int quantity that could not be attributed to any existing lot
     */
    public static function restoreReverseFifo(string $itemId, int $quantity): int
    {
        $leftover = $quantity;

        $lots = AtkStockLot::query()
            ->where('atk_item_id', $itemId)
            ->orderByDesc('received_date')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->lockForUpdate()
            ->get();

        foreach ($lots as $lot) {
            if ($leftover <= 0) {
                break;
            }

            $consumed = (int) $lot->quantity - (int) $lot->remaining;

            if ($consumed <= 0) {
                continue;
            }

            $restore = min($consumed, $leftover);
            $lot->remaining = (int) $lot->remaining + $restore;
            $lot->save();
            $leftover -= $restore;
        }

        return $leftover;
    }
}
