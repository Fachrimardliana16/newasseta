<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterAssetsStatus extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'master_assets_status';

    protected $fillable = [
        'name',
        'desc',
        'is_active',
        'users_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function AssetsMutationlocation()
    {
        return $this->hasMany(AssetMutation::class, 'location_id');
    }

    public function AssetTransactionStatus()
    {
        return $this->hasMany(Asset::class, 'transaction_status_id', 'id');
    }
}
