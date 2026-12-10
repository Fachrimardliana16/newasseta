<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetCategoryField extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPES = [
        'text' => 'Teks',
        'number' => 'Angka',
        'date' => 'Tanggal',
        'select' => 'Pilihan',
    ];

    protected $fillable = [
        'category_id',
        'key',
        'label',
        'type',
        'options',
        'unit',
        'help_text',
        'is_required',
        'show_in_detail',
        'show_in_pdf',
        'sort_order',
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
        'show_in_detail' => 'boolean',
        'show_in_pdf' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(MasterAssetsCategory::class, 'category_id');
    }
}
