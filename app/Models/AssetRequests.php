<?php

namespace App\Models;

use App\Models\Concerns\CreatesAgenda;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class AssetRequests extends Model
{
    use CreatesAgenda, HasFactory, HasUuids, LogsActivity, SoftDeletes;

    protected $table = 'assets_requests';

    protected $fillable = [
        'document_number',
        'request_origin_type',
        'date',
        'total_items',
        'total_quantity',
        'department_id',
        'sub_department_id',
        'cabang_unit_id',
        'requested_by',
        'desc',
        'kepala_sub_bagian',
        'kepala_bagian_umum',
        'kepala_bagian_keuangan',
        'direktur_umum',
        'direktur_utama',
        'docs',
        'users_id',
        'status_request',
        'purchase_status',
        'purchase_date',
        'purchase_notes',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'date' => 'date',
        'purchase_date' => 'date',
        'kepala_sub_bagian' => 'boolean',
        'kepala_bagian_umum' => 'boolean',
        'kepala_bagian_keuangan' => 'boolean',
        'direktur_umum' => 'boolean',
        'direktur_utama' => 'boolean',
        'status_request' => 'boolean',
        'total_items' => 'integer',
        'total_quantity' => 'integer',
    ];

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            return;
        }

        $employeeId = $user->employee?->getKey();

        $query->where(function (Builder $query) use ($user, $employeeId): void {
            $query->where('users_id', $user->getKey());

            if ($employeeId !== null) {
                $query->orWhere('requested_by', $employeeId);
            }
        });
    }

    public function isVisibleTo(User $user): bool
    {
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            return true;
        }

        return (string) $this->users_id === (string) $user->getKey()
            || ($user->employee?->getKey() !== null && (string) $this->requested_by === (string) $user->employee->getKey());
    }

    public function scopeSearchText(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
        $prefix = $escaped.'%';
        $words = preg_split('/\s+/u', preg_replace('/[+\-><()~*"@]+/u', ' ', $term) ?: '', -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $words = array_values(array_filter($words, fn (string $word): bool => mb_strlen($word) >= 3));
        $numberLike = preg_match('/[\d\-\/]/', $term) === 1 || $term === mb_strtoupper($term);
        $useFullText = DB::getDriverName() === 'mysql'
            && $words !== []
            && ! $numberLike
            && DB::transactionLevel() === 0;

        if ($useFullText) {
            $boolean = implode(' ', array_map(fn (string $word): string => $word.'*', $words));
            $query->whereRaw('match (assets_requests.document_number, assets_requests.desc) against (? in boolean mode)', [$boolean]);

            return;
        }

        $query->where(function (Builder $query) use ($prefix, $escaped): void {
            $query->where('assets_requests.document_number', 'like', $prefix)
                ->orWhere('assets_requests.desc', 'like', '%'.$escaped.'%');
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'document_number',
                'date',
                'request_origin_type',
                'department_id',
                'sub_department_id',
                'cabang_unit_id',
                'requested_by',
                'desc',
                'total_items',
                'total_quantity',
                'kepala_sub_bagian',
                'kepala_bagian_umum',
                'kepala_bagian_keuangan',
                'direktur_umum',
                'direktur_utama',
                'status_request',
                'purchase_status',
                'purchase_date',
                'purchase_notes',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Booted method for model events
     */
    protected static function booted()
    {
        static::saving(function ($model) {
            // Evaluasi status_request: true jika 5 layer approval terpenuhi
            if ($model->kepala_sub_bagian &&
                $model->kepala_bagian_umum &&
                $model->kepala_bagian_keuangan &&
                $model->direktur_umum &&
                $model->direktur_utama) {

                $model->status_request = true;
            } else {
                $model->status_request = false;
            }
        });
    }

    /**
     * Relasi ke Items (Detail)
     */
    public function items(): HasMany
    {
        return $this->hasMany(AssetRequestItem::class, 'asset_request_id');
    }

    /**
     * Relasi ke Department
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(MasterDepartments::class, 'department_id');
    }

    /**
     * Relasi ke Sub Department
     */
    public function subDepartment(): BelongsTo
    {
        return $this->belongsTo(MasterSubDepartments::class, 'sub_department_id');
    }

    /**
     * Relasi ke Employee Pemohon
     */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'requested_by');
    }

    /**
     * Relasi ke User Pembuat
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    /**
     * Relasi ke Cabang & Unit
     */
    public function cabangUnit(): BelongsTo
    {
        return $this->belongsTo(MasterCabangUnit::class, 'cabang_unit_id');
    }

    /**
     * Relasi ke Purchases (melalui items)
     */
    public function purchases(): HasManyThrough
    {
        return $this->hasManyThrough(
            AssetPurchase::class,
            AssetRequestItem::class,
            'asset_request_id', // FK di asset_request_items
            'asset_request_item_id', // FK di asset_purchases
            'id', // PK di assets_requests
            'id' // PK di asset_request_items
        );
    }

    /**
     * Helper untuk mendapatkan label status
     */
    public function getPurchaseStatusLabelAttribute(): string
    {
        return match ($this->purchase_status) {
            'pending' => 'Belum Dibeli',
            'in_progress' => 'Dibeli Sebagian',
            'purchased' => 'Sudah Dibeli',
            'cancelled' => 'Dibatalkan',
            default => 'Belum Dibeli',
        };
    }

    /**
     * Helper untuk mendapatkan warna badge
     */
    public function getPurchaseStatusColorAttribute(): string
    {
        return match ($this->purchase_status) {
            'pending' => 'warning',
            'in_progress' => 'info',
            'purchased' => 'success',
            'cancelled' => 'danger',
            default => 'warning',
        };
    }

    /**
     * Helper untuk menghitung total items setelah update
     */
    public function updateTotals(): void
    {
        $this->update([
            'total_items' => $this->items()->count(),
            'total_quantity' => $this->items()->sum('quantity'),
        ]);
    }

    /**
     * Helper untuk cek apakah semua item sudah dibeli lengkap
     */
    public function isAllItemsPurchased(): bool
    {
        $totalItems = $this->items()->count();
        if ($totalItems === 0) {
            return false;
        }

        $completedItems = $this->items()->get()->filter(function ($item) {
            return $item->isPurchasedComplete();
        })->count();

        return $completedItems === $totalItems;
    }

    /**
     * Helper untuk progress pembelian (%)
     */
    public function getPurchaseProgressAttribute(): int
    {
        $totalQuantity = $this->total_quantity;
        if ($totalQuantity === 0) {
            return 0;
        }

        $purchasedQuantity = $this->purchases()->count();

        return (int) min(100, ($purchasedQuantity / $totalQuantity) * 100);
    }
}
