<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FuelType extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fuel_types';

    protected $fillable = ['name', 'desc', 'max_deposit', 'is_active'];

    protected $casts = [
        'max_deposit' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function fuels(): HasMany
    {
        return $this->hasMany(Fuel::class);
    }

    public function balances(): HasMany
    {
        return $this->hasMany(FuelBalance::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(FuelTransaction::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function latestBalance(): ?FuelBalance
    {
        return $this->balances()->orderByDesc('date')->orderByDesc('id')->first();
    }
}
