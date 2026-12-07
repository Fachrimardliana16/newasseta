<?php

namespace App\Models;

use App\Models\Concerns\CreatesAgenda;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ObWorkReport extends Model
{
    use CreatesAgenda, HasFactory, HasUuids;

    protected $fillable = [
        'report_date',
        'officer_name',
        'location',
        'task',
        'description',
        'status',
        'report_type',
        'category',
        'photo',
        'users_id',
    ];

    protected $casts = [
        'report_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }
}
