<?php

namespace App\Models;

use App\Models\Concerns\CreatesAgenda;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class ObWorkReport extends Model
{
    use CreatesAgenda, HasFactory, HasUuids, SoftDeletes;

    public const SOURCE_APP = 'app';

    public const SOURCE_INTERNAL_FORM = 'internal_form';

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
        'assigned_to',
        'completed_at',
        'completed_by',
        'completion_notes',
        'source',
    ];

    protected $casts = [
        'report_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isFacilityManager()) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($user): void {
            $query
                ->where('assigned_to', $user->getKey())
                ->orWhere('users_id', $user->getKey())
                ->orWhere('source', self::SOURCE_INTERNAL_FORM);
        });
    }

    public function canBeCompletedBy(User $user): bool
    {
        if ($this->status === 'completed') {
            return false;
        }

        if ($user->isFacilityManager()) {
            return true;
        }

        if ($this->canBeManagedBy($user) && $user->can('complete_facility_care')) {
            return true;
        }

        return $this->source === self::SOURCE_INTERNAL_FORM
            && $user->can('complete_facility_care')
            && ($this->assigned_to === null || $this->assigned_to === $user->getKey());
    }

    public function canBeManagedBy(User $user): bool
    {
        return $user->isFacilityManager()
            || $this->assigned_to === $user->getKey()
            || $this->users_id === $user->getKey();
    }

    public function getIsInternalSubmissionAttribute(): bool
    {
        return $this->source === self::SOURCE_INTERNAL_FORM;
    }

    public function shouldAutoCreateAgenda(): bool
    {
        return $this->report_type !== 'complaint'
            && $this->source !== self::SOURCE_INTERNAL_FORM;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }
}
