<?php

namespace App\Models;

use App\Models\Concerns\CreatesAgenda;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FuelTransaction extends Model
{
    use CreatesAgenda, HasFactory, SoftDeletes;

    protected $table = 'fuel_transactions';

    protected $fillable = [
        'user_id',
        'transaction_number',
        'fuel_vehicle_id',
        'fuel_vehicle_type_id',
        'license_plate',
        'owner',
        'usage_date',
        'fuel_id',
        'fuel_type_id',
        'amount',
        'volume',
        'usage_description',
        'fuel_receipt',
        'invoice',
        'balance_id',
    ];

    protected $casts = [
        'usage_date' => 'date',
        'amount' => 'decimal:2',
        'volume' => 'decimal:2',
    ];

    public function balance(): BelongsTo
    {
        return $this->belongsTo(FuelBalance::class, 'balance_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(FuelVehicle::class, 'fuel_vehicle_id');
    }

    public function vehicleType(): BelongsTo
    {
        return $this->belongsTo(FuelVehicleType::class, 'fuel_vehicle_type_id');
    }

    public function fuel(): BelongsTo
    {
        return $this->belongsTo(Fuel::class);
    }

    public function fuelType(): BelongsTo
    {
        return $this->belongsTo(FuelType::class);
    }
}
