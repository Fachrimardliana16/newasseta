<?php

namespace App\Models;

use App\Models\Concerns\CreatesAgenda;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetMonitoring extends Model
{
    use CreatesAgenda, HasFactory, HasUuids, SoftDeletes;

    protected $table = 'assets_monitoring';

    protected $fillable = [
        'monitoring_date',
        'assets_id',
        'name',
        'assets_number',
        'old_condition_id',
        'new_condition_id',
        'user_id',
        'desc',
        'users_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function assetMonitoring(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'assets_id', 'id');
    }

    public function employeeAssetMonitoring(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employees_id');
    }

    public function monitoringLocation(): BelongsTo
    {
        return $this->belongsTo(MasterAssetsLocation::class, 'location_id', 'id');
    }

    public function monitoringSubLocation(): BelongsTo
    {
        return $this->belongsTo(MasterAssetsSubLocation::class, 'sub_location_id', 'id');
    }

    public function MonitoringoldCondition(): BelongsTo
    {
        return $this->belongsTo(MasterAssetsCondition::class, 'old_condition_id', 'id');
    }

    public function MonitoringNewCondition(): BelongsTo
    {
        return $this->belongsTo(MasterAssetsCondition::class, 'new_condition_id', 'id');
    }

    public function newCondition(): BelongsTo
    {
        return $this->belongsTo(MasterAssetsCondition::class, 'new_condition_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
