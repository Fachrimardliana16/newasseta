<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FuelVehicleType extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fuel_vehicle_types';

    protected $fillable = ['name', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function vehicles(): HasMany
    {
        return $this->hasMany(FuelVehicle::class, 'vehicle_type_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
