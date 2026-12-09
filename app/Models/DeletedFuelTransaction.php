<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeletedFuelTransaction extends Model
{
    use HasFactory;

    protected $table = 'deleted_fuel_transactions';

    protected $fillable = [
        'original_id',
        'transaction_number',
        'user_id',
        'fuel_vehicle_id',
        'fuel_vehicle_type_id',
        'license_plate',
        'owner',
        'usage_date',
        'status',
        'verified_at',
        'spj_receipt',
        'spj_request_document',
        'fuel_id',
        'fuel_type_id',
        'amount',
        'volume',
        'usage_description',
        'fuel_receipt',
        'invoice',
        'balance_id',
        'deleted_by',
        'deletion_reason',
        'deleted_at',
    ];

    protected $casts = [
        'usage_date' => 'date',
        'verified_at' => 'datetime',
        'amount' => 'decimal:2',
        'volume' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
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

    public function balance(): BelongsTo
    {
        return $this->belongsTo(FuelBalance::class, 'balance_id');
    }
}
