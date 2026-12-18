<?php

namespace App\Models;

use App\Support\TextNormalizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PettyCashCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'petty_cash_categories';

    protected $fillable = ['name', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = TextNormalizer::titleCase((string) $value);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(PettyCashExpense::class, 'category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
