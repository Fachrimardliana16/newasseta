<?php

namespace App\Models;

use App\Models\Concerns\CreatesAgenda;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FuelBalance extends Model
{
    use CreatesAgenda, HasFactory, SoftDeletes;

    protected $table = 'fuel_balances';

    protected $fillable = ['user_id', 'fuel_type_id', 'date', 'deposit_amount', 'remaining_balance'];

    protected $casts = [
        'date' => 'date',
        'deposit_amount' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fuelType(): BelongsTo
    {
        return $this->belongsTo(FuelType::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(FuelTransaction::class, 'balance_id');
    }
}
