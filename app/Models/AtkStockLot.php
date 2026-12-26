<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AtkStockLot extends Model
{
    use HasUuids;

    protected $table = 'atk_stock_lots';

    protected $fillable = [
        'atk_item_id',
        'atk_stock_movement_id',
        'received_date',
        'quantity',
        'remaining',
        'notes',
    ];

    protected $casts = [
        'received_date' => 'date',
        'quantity' => 'integer',
        'remaining' => 'integer',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(AtkItem::class, 'atk_item_id');
    }

    public function movement(): BelongsTo
    {
        return $this->belongsTo(AtkStockMovement::class, 'atk_stock_movement_id');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('remaining', '>', 0);
    }
}
