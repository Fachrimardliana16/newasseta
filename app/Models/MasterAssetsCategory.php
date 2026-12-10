<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read string $display_name
 */
class MasterAssetsCategory extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'master_assets_category';

    protected $fillable = ['kode', 'name', 'desc', 'boundary_enabled', 'users_id'];

    public $timestamps = true;

    protected $casts = [
        'boundary_enabled' => 'boolean',
    ];

    protected function displayName(): Attribute
    {
        return Attribute::get(fn (): string => trim(($this->kode ? $this->kode.' — ' : '').$this->name));
    }

    public function fields(): HasMany
    {
        return $this->hasMany(AssetCategoryField::class, 'category_id')->orderBy('sort_order')->orderBy('id');
    }

    public function categoryAsset()
    {
        return $this->hasMany(Asset::class, 'category_id');
    }
}
