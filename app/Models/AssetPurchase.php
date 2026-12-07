<?php

namespace App\Models;

use App\Models\Concerns\CreatesAgenda;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class AssetPurchase extends Model
{
    use CreatesAgenda, HasFactory, HasUuids, LogsActivity, SoftDeletes;

    protected $table = 'asset_purchases';

    protected $fillable = [
        'assetrequest_id',
        'asset_request_item_id',
        'document_number',
        'assets_number',
        'asset_name',
        'category_id',
        'employee_id',
        'location_id',
        'sub_location_id',
        'purchase_date',
        'condition_id',
        'status_id',
        'img',
        'price',
        'book_value',
        'book_value_expiry',
        'funding_source',
        'vendor',
        'purchase_location',
        'purchase_notes',
        'brand',
        'item_index',
        'sequence_number',
        'users_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'book_value_expiry' => 'date',
        'price' => 'decimal:2',
        'book_value' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['assets_number', 'asset_name', 'brand', 'price', 'book_value', 'purchase_date', 'condition_id', 'status_id', 'item_index'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    /**
     * Relasi ke Asset Request (Master) - Backward compatibility
     */
    public function assetRequest()
    {
        return $this->belongsTo(AssetRequests::class, 'assetrequest_id');
    }

    /**
     * Relasi ke Asset Request Item (Detail) - NEW
     */
    public function requestItem()
    {
        return $this->belongsTo(AssetRequestItem::class, 'asset_request_item_id');
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'assets_number', 'assets_number');
    }

    public function category()
    {
        return $this->belongsTo(MasterAssetsCategory::class, 'category_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function location()
    {
        return $this->belongsTo(MasterAssetsLocation::class, 'location_id');
    }

    public function subLocation()
    {
        return $this->belongsTo(MasterAssetsSubLocation::class, 'sub_location_id');
    }

    public function condition()
    {
        return $this->belongsTo(MasterAssetsCondition::class, 'condition_id');
    }

    public function status()
    {
        return $this->belongsTo(MasterAssetsStatus::class, 'status_id');
    }
}
