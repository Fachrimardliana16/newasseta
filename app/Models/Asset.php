<?php

namespace App\Models;

use App\Support\GeoBoundary;
use App\Support\TextNormalizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Asset extends Model
{
    use HasFactory, HasUuids, LogsActivity, SoftDeletes;

    protected $table = 'assets';

    protected $fillable = [
        'assets_number',
        'name',
        'category_id',
        'purchase_date',
        'condition_id',
        'img',
        'price',
        'funding_source',
        'brand',
        'book_value',
        'book_value_expiry',
        'account_number',
        'accounting_transaction_date',
        'accounting_proof',
        'status_id',
        'transaction_status_id',
        'desc',
        'latitude',
        'longitude',
        'map_address',
        'boundary_geojson',
        'metadata',
        'users_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'book_value_expiry' => 'date',
        'accounting_transaction_date' => 'date',
        'latitude' => 'float',
        'longitude' => 'float',
        'boundary_geojson' => 'array',
        'metadata' => 'array',
    ];

    /**
     * @return array<int, array{lat: float, lng: float}>
     */
    public function boundaryPoints(): array
    {
        return GeoBoundary::fromGeoJson($this->getAttribute('boundary_geojson'));
    }

    public function boundaryAreaSquareMeters(): ?float
    {
        $points = $this->boundaryPoints();

        return count($points) >= 3 ? GeoBoundary::areaSquareMeters($points) : null;
    }

    /**
     * Search names/brands with the full-text index and asset numbers by prefix.
     * Short terms fall back to indexed prefix matches because MySQL ignores
     * full-text tokens shorter than its configured minimum.
     */
    public function scopeSearch(Builder $query, ?string $term): void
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

        $query->where(function (Builder $query) use ($prefix, $words, $numberLike): void {
            // InnoDB does not expose rows written in the current transaction to
            // its full-text index until commit, so prefix indexes are used there.
            $useFullText = DB::getDriverName() === 'mysql'
                && $words !== []
                && ! $numberLike
                && DB::transactionLevel() === 0;

            if ($useFullText) {
                $boolean = implode(' ', array_map(fn (string $word): string => $word.'*', $words));

                $query->whereRaw('match (assets.name, assets.brand) against (? in boolean mode)', [$boolean]);

                return;
            }

            $query->where('assets.assets_number', 'like', $prefix)
                ->orWhere('assets.name', 'like', $prefix)
                ->orWhere('assets.brand', 'like', $prefix);
        });
    }

    public function documents()
    {
        return $this->hasMany(AssetDocument::class, 'asset_id');
    }

    public function categoryAsset(): BelongsTo
    {
        return $this->belongsTo(MasterAssetsCategory::class, 'category_id');
    }

    /**
     * @return array<int, string>
     */
    public function photoPaths(): array
    {
        $image = $this->getAttribute('img');

        if (is_string($image) && str_starts_with(ltrim($image), '[')) {
            $decoded = json_decode($image, true);

            return is_array($decoded)
                ? array_values(array_filter($decoded, fn ($path): bool => is_string($path) && $path !== ''))
                : [];
        }

        return is_string($image) && $image !== '' ? [$image] : [];
    }

    public function photoPath(): ?string
    {
        return $this->photoPaths()[0] ?? null;
    }

    public function photoDisk(): ?string
    {
        $path = $this->photoPath();

        if ($path === null) {
            return null;
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return $disk;
            }
        }

        return null;
    }

    public function photoUrl(): ?string
    {
        return $this->photoPath() !== null ? route('app.assets.photo', $this) : null;
    }

    public function photoAbsolutePath(): ?string
    {
        $path = $this->photoPath();
        $disk = $this->photoDisk();

        return $path !== null && $disk !== null ? Storage::disk($disk)->path($path) : null;
    }

    public function conditionAsset(): BelongsTo
    {
        return $this->belongsTo(MasterAssetsCondition::class, 'condition_id');
    }

    public function setAssetsNumberAttribute($value): void
    {
        $this->attributes['assets_number'] = TextNormalizer::uppercase((string) $value);
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = TextNormalizer::uppercase((string) $value);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['assets_number', 'name', 'category_id', 'purchase_date', 'condition_id', 'price', 'status_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function condition(): BelongsTo
    {
        return $this->belongsTo(MasterAssetsCondition::class, 'condition_id');
    }

    public function AssetMaintenance(): HasMany
    {
        return $this->hasMany(AssetMaintenance::class, 'assets_id', 'id');
    }

    public function assetMonitoring(): HasMany
    {
        return $this->hasMany(AssetMonitoring::class, 'assets_id', 'id');
    }

    public function AssetsMutation(): HasMany
    {
        return $this->hasMany(AssetMutation::class, 'assets_id');
    }

    /**
     * Get the latest mutation for this asset
     */
    public function latestMutation(): HasOne
    {
        return $this->hasOne(AssetMutation::class, 'assets_id')->ofMany([
            'mutation_date' => 'max',
            'created_at' => 'max',
        ]);
    }

    public function assetDisposals(): HasMany
    {
        return $this->hasMany(AssetDisposal::class, 'assets_id', 'id');
    }

    public function assetsStatus(): BelongsTo
    {
        return $this->belongsTo(MasterAssetsStatus::class, 'status_id', 'id');
    }

    public function AssetTransactionStatus(): BelongsTo
    {
        return $this->belongsTo(MasterAssetsTransactionStatus::class, 'transaction_status_id', 'id');
    }

    /**
     * Get all taxes for this asset
     */
    public function taxes(): HasMany
    {
        return $this->hasMany(AssetTax::class, 'asset_id', 'id');
    }

    /**
     * Get active/unpaid taxes for this asset
     */
    public function activeTaxes(): HasMany
    {
        return $this->hasMany(AssetTax::class, 'asset_id', 'id')
            ->whereIn('payment_status', ['pending', 'overdue']);
    }

    /**
     * Get paid taxes for this asset
     */
    public function paidTaxes(): HasMany
    {
        return $this->hasMany(AssetTax::class, 'asset_id', 'id')
            ->where('payment_status', 'paid');
    }

    /**
     * Get latest tax for this asset
     */
    public function latestTax(): HasOne
    {
        return $this->hasOne(AssetTax::class, 'asset_id', 'id')
            ->latestOfMany();
    }

    /**
     * User Tracking Relations
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
