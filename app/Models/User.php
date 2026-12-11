<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements HasMedia, MustVerifyEmail
{
    use HasApiTokens, HasFactory, LogsActivity, Notifiable;
    use HasRoles {
        checkPermissionTo as protected spatieCheckPermissionTo;
    }
    use HasUuids, SoftDeletes;
    use InteractsWithMedia;

    /**
     * Roles that can be assigned to work on an agenda.
     *
     * @var array<int, string>
     */
    public const AGENDA_ASSIGNABLE_ROLES = [
        'staff',
        'staff_administrasi',
        'staff_ob',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'firstname',
        'lastname',
        'password',
        'email_verified_at',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
        'two_factor_secret' => 'encrypted',
        'two_factor_recovery_codes' => 'encrypted:array',
        'two_factor_confirmed_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['username', 'email', 'firstname', 'lastname'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Define an accessor for the 'name' attribute
    public function getNameAttribute()
    {
        return "{$this->firstname} {$this->lastname}";
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(config('app.super_admin_role', 'super_admin'));
    }

    public function requiresTwoFactorAuthentication(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin']);
    }

    public function hasEnabledTwoFactorAuthentication(): bool
    {
        return filled($this->two_factor_secret) && $this->two_factor_confirmed_at !== null;
    }

    /**
     * @return array<int, string>
     */
    public function twoFactorRecoveryCodes(): array
    {
        return is_array($this->two_factor_recovery_codes)
            ? array_values($this->two_factor_recovery_codes)
            : [];
    }

    /**
     * Deletion permissions are only ever honoured for Super Admins, even if a
     * role is later granted a delete permission through the role editor.
     */
    public function checkPermissionTo($permission, $guardName = null): bool
    {
        if (! $this->isSuperAdmin()
            && is_string($permission)
            && (str_starts_with($permission, 'delete')
                || str_starts_with($permission, 'force_delete')
                || str_starts_with($permission, 'forceDelete'))) {
            return false;
        }

        return $this->spatieCheckPermissionTo($permission, $guardName);
    }

    /**
     * Limit users to the staff roles that can be assigned to agendas.
     *
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeAgendaAssignable(Builder $query): Builder
    {
        return $query
            ->whereNotNull('email_verified_at')
            ->whereHas('roles', function (Builder $query): void {
                $query->whereIn('name', self::AGENDA_ASSIGNABLE_ROLES);
            });
    }

    public function scopeFacilityAssignable(Builder $query): Builder
    {
        return $query
            ->whereNotNull('email_verified_at')
            ->whereHas('roles', function (Builder $query): void {
                $query->whereIn('name', ['staff', 'staff_administrasi', 'staff_ob']);
            })
            ->permission('view_any_facility_care')
            ->permission('complete_facility_care');
    }

    public function isFacilityManager(): bool
    {
        return $this->can('view_all_facility_care')
            || $this->hasAnyRole([
                'super_admin',
                'admin',
                'kasubag',
                'kabag',
                'direksi',
                'kanit',
                'kacab',
                'kasie_teknis',
                'kasie_umum',
            ]);
    }

    public function isAgendaAssignable(): bool
    {
        return $this->email_verified_at !== null
            && $this->hasAnyRole(self::AGENDA_ASSIGNABLE_ROLES);
    }

    /**
     * Super admins and admins always manage the whole agenda, even when the
     * view_all_agenda permission has not been seeded yet.
     */
    public function isAgendaManager(): bool
    {
        return $this->can('view_all_agenda')
            || $this->hasAnyRole(['super_admin', 'admin']);
    }

    /**
     * Free username/email uniqueness before a soft delete so credentials can be reused.
     */
    protected static function booted(): void
    {
        static::deleting(function (User $user): void {
            if (! $user->isForceDeleting()) {
                $user->releaseUniqueCredentials();
            }
        });
    }

    public function releaseUniqueCredentials(): void
    {
        $suffix = '.deleted.'.$this->getKey();

        $this->forceFill([
            'username' => Str::limit($this->username, 255 - strlen($suffix), '').$suffix,
            'email' => 'deleted+'.$this->getKey().'@invalid.local',
        ])->saveQuietly();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatars')
            ->singleFile()
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Contain, 300, 300)
            ->nonQueued();
    }

    /**
     * Get the employee associated with the user
     */
    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class, 'users_id');
    }
}
