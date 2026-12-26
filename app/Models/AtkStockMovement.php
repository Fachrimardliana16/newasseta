<?php

namespace App\Models;

use App\Models\Concerns\CreatesAgenda;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class AtkStockMovement extends Model
{
    use CreatesAgenda, HasFactory, HasUuids, SoftDeletes;

    public const SOURCE_APP = 'app';

    public const SOURCE_INTERNAL_FORM = 'internal_form';

    protected $fillable = [
        'atk_item_id',
        'type',
        'source',
        'quantity',
        'recipient_name',
        'employee_id',
        'department_name',
        'purpose',
        'movement_date',
        'notes',
        'photo',
        'users_id',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'movement_date' => 'date',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(AtkItem::class, 'atk_item_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function lot(): HasOne
    {
        return $this->hasOne(AtkStockLot::class, 'atk_stock_movement_id');
    }

    public function shouldAutoCreateAgenda(): bool
    {
        return $this->source !== self::SOURCE_INTERNAL_FORM;
    }
}
