<?php

namespace App\Models;

use App\Support\TextNormalizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FuelVehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fuel_vehicles';

    protected $fillable = [
        'license_plate',
        'owner',
        'vehicle_type_id',
        'fuel_type_id',
        'vehicle_model',
        'brand',
        'detail',
        'ownership_type',
        'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function vehicleType(): BelongsTo
    {
        return $this->belongsTo(FuelVehicleType::class, 'vehicle_type_id');
    }

    public function fuelType(): BelongsTo
    {
        return $this->belongsTo(FuelType::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(FuelTransaction::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function setLicensePlateAttribute($value): void
    {
        $this->attributes['license_plate'] = TextNormalizer::licensePlate($value);
    }

    public function setOwnerAttribute($value): void
    {
        $this->attributes['owner'] = TextNormalizer::uppercase((string) $value);
    }
}
