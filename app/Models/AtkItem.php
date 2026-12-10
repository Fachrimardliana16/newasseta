<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AtkItem extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'category',
        'unit',
        'stock',
        'min_stock',
        'price',
        'notes',
        'users_id',
    ];

    protected $casts = [
        'stock' => 'integer',
        'min_stock' => 'integer',
        'price' => 'decimal:2',
    ];

    public function movements(): HasMany
    {
        return $this->hasMany(AtkStockMovement::class, 'atk_item_id');
    }

    public function latestMovement(): HasOne
    {
        return $this->hasOne(AtkStockMovement::class, 'atk_item_id')->latestOfMany('movement_date');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function isLowStock(int $fallbackThreshold = 5): bool
    {
        $threshold = $this->min_stock > 0 ? $this->min_stock : $fallbackThreshold;

        return $this->stock <= $threshold;
    }

    public function scopeLowStock(Builder $query, int $fallbackThreshold = 5): void
    {
        $query->whereRaw(
            'stock <= case when min_stock > 0 then min_stock else ? end',
            [$fallbackThreshold],
        );
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->isLowStock();
    }
}
