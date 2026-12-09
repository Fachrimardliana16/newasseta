<?php

namespace App\Models;

use App\Support\Wib;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Agenda extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PLANNED = 'planned';

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const CATEGORY_REALISASI_ANGGARAN = 'realisasi_anggaran';

    public const RECURRENCE_NONE = 'none';

    /**
     * @var array<string, string>
     */
    public const RECURRENCES = [
        self::RECURRENCE_NONE => 'Tidak berulang',
        'daily' => 'Harian',
        'weekly' => 'Mingguan',
        'biweekly' => '2 Mingguan',
        'monthly' => 'Bulanan',
        'yearly' => 'Tahunan',
        'custom' => 'Kustom',
    ];

    /**
     * @var array<string, string>
     */
    public const RECURRENCE_UNITS = [
        'day' => 'hari',
        'week' => 'minggu',
        'month' => 'bulan',
        'year' => 'tahun',
    ];

    /**
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'agenda' => 'Agenda',
        'kegiatan' => 'Kegiatan',
        'pajak' => 'Pajak',
        'peringatan' => 'Peringatan',
        self::CATEGORY_REALISASI_ANGGARAN => 'Realisasi Anggaran',
        'lainnya' => 'Lainnya',
    ];

    /**
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_PLANNED => 'Direncanakan',
        self::STATUS_ONGOING => 'Berlangsung',
        self::STATUS_COMPLETED => 'Selesai',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    /**
     * @var array<string, string>
     */
    public const PRIORITIES = [
        'low' => 'Rendah',
        'normal' => 'Normal',
        'high' => 'Tinggi',
        'urgent' => 'Mendesak',
    ];

    /**
     * Module labels used by agendas that were created automatically.
     *
     * @var array<class-string, string>
     */
    public const RELATED_LABELS = [
        AssetRequests::class => 'Permintaan Barang',
        AssetPurchase::class => 'Pembelian Barang',
        AssetMutation::class => 'Mutasi Aset',
        AssetMonitoring::class => 'Monitoring Aset',
        AssetMaintenance::class => 'Pemeliharaan Aset',
        AssetDisposal::class => 'Penghapusan Aset',
        AssetTax::class => 'Pajak Aset',
        FuelBalance::class => 'Saldo & Deposit BBM',
        FuelTransaction::class => 'Transaksi BBM',
        ObWorkReport::class => 'Facility Care',
        PettyCashDeposit::class => 'Pengisian Kas Kecil',
        PettyCashExpense::class => 'Pengeluaran Kas Kecil',
        AtkStockMovement::class => 'Pengelolaan ATK',
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'category',
        'description',
        'location',
        'pic',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'status',
        'priority',
        'reminder_days',
        'completion_notes',
        'completion_photo',
        'completed_at',
        'recurrence',
        'recurrence_interval',
        'recurrence_unit',
        'recurrence_until',
        'recurrence_parent_id',
        'related_type',
        'related_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'reminder_days' => 'integer',
        'recurrence_interval' => 'integer',
        'recurrence_until' => 'date',
        'completed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saved(function (): void {
            self::bumpDashboardVersion();
        });
        static::deleted(function (): void {
            self::bumpDashboardVersion();
        });
        static::restored(function (): void {
            self::bumpDashboardVersion();
        });
    }

    public static function bumpDashboardVersion(): void
    {
        Cache::forever('agenda:dashboard-version', (string) Str::uuid());
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'agenda_user')->withTimestamps();
    }

    public function related(): MorphTo
    {
        return $this->morphTo();
    }

    public function recurrenceParent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'recurrence_parent_id');
    }

    public function recurrenceChildren(): HasMany
    {
        return $this->hasMany(self::class, 'recurrence_parent_id');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereNotIn('status', [self::STATUS_COMPLETED, self::STATUS_CANCELLED]);
    }

    public function scopeActiveOn(Builder $query, Carbon|string $date): Builder
    {
        $date = $date instanceof Carbon ? $date->toDateString() : Carbon::parse($date)->toDateString();

        return $query
            ->whereDate('start_date', '<=', $date)
            ->where(function (Builder $query) use ($date): void {
                $query
                    ->where(function (Builder $query) use ($date): void {
                        $query->whereNull('end_date')->whereDate('start_date', $date);
                    })
                    ->orWhereDate('end_date', '>=', $date);
            });
    }

    public function scopePendingToday(Builder $query): Builder
    {
        return $query->pending()->activeOn(Wib::now());
    }

    public function scopePendingUpcoming(Builder $query, int $days = 7): Builder
    {
        $days = max(1, $days);
        $start = Wib::now()->startOfDay()->addDay()->toDateString();
        $end = Wib::now()->startOfDay()->addDays($days)->toDateString();

        return $query->pending()
            ->whereDate('start_date', '<=', $end)
            ->where(function (Builder $query) use ($start): void {
                $query
                    ->where(function (Builder $query) use ($start): void {
                        $query->whereNull('end_date')->whereDate('start_date', '>=', $start);
                    })
                    ->orWhereDate('end_date', '>=', $start);
            });
    }

    public function scopePendingOverdue(Builder $query): Builder
    {
        $today = Wib::now()->toDateString();

        return $query->pending()->where(function (Builder $query) use ($today): void {
            $query
                ->where(function (Builder $query) use ($today): void {
                    $query->whereNull('end_date')->whereDate('start_date', '<', $today);
                })
                ->orWhereDate('end_date', '<', $today);
        });
    }

    /**
     * Limit agendas to the ones a staff member is assigned to. Managers with
     * view_all_agenda keep seeing every agenda.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAgendaManager()) {
            return $query;
        }

        return $query->whereHas('assignees', function (Builder $query) use ($user): void {
            $query->where('users.id', $user->getKey());
        });
    }

    public function isAssignedTo(User $user): bool
    {
        if ($this->relationLoaded('assignees')) {
            return $this->assignees->contains('id', $user->getKey());
        }

        return $this->assignees()->whereKey($user->getKey())->exists();
    }

    public function canBeCompletedBy(User $user): bool
    {
        return $user->isAgendaManager() || $this->isAssignedTo($user);
    }

    public function relatedUrl(): ?string
    {
        if ($this->related_type === null || $this->related_id === null) {
            return null;
        }

        $permission = match ($this->related_type) {
            AssetRequests::class => 'view_asset::requests',
            AssetPurchase::class => 'view_any_asset::purchase',
            AssetMutation::class => 'view_any_asset::mutation',
            AssetMonitoring::class => 'view_any_asset::monitoring',
            AssetMaintenance::class => 'view_any_asset::maintenance',
            AssetDisposal::class => 'view_any_asset::disposal',
            AssetTax::class => 'view_any_asset::tax',
            FuelBalance::class => 'view_fuel::balance',
            FuelTransaction::class => 'view_fuel::transaction',
            ObWorkReport::class => 'view_any_facility_care',
            PettyCashDeposit::class => 'view_petty_cash::deposit',
            PettyCashExpense::class => 'view_petty_cash::expense',
            AtkStockMovement::class => 'view_any_atk',
            default => null,
        };

        if ($permission !== null && ! (auth()->user()?->can($permission) ?? false)) {
            return null;
        }

        $record = $this->related;

        if ($record === null) {
            return null;
        }

        return match ($this->related_type) {
            AssetRequests::class => route('app.requests.show', $record),
            AssetPurchase::class => route('app.purchases.index'),
            AssetMutation::class => route('app.mutations.index'),
            AssetMonitoring::class => route('app.monitorings.index'),
            AssetMaintenance::class => route('app.maintenances.index'),
            AssetDisposal::class => route('app.disposals.index'),
            AssetTax::class => route('app.taxes.index'),
            FuelBalance::class => route('app.fuel.balances.show', $record),
            FuelTransaction::class => route('app.fuel.transactions.show', $record),
            ObWorkReport::class => route('app.ob-reports'),
            PettyCashDeposit::class => route('app.petty-cash.deposits.index'),
            PettyCashExpense::class => route('app.petty-cash.expenses.show', $record),
            AtkStockMovement::class => route('app.atk.stock'),
            default => null,
        };
    }

    protected function categoryLabel(): Attribute
    {
        return Attribute::get(fn (): string => self::CATEGORIES[$this->category] ?? 'Agenda');
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => self::STATUSES[$this->status] ?? ucfirst($this->status));
    }

    protected function priorityLabel(): Attribute
    {
        return Attribute::get(fn (): string => self::PRIORITIES[$this->priority] ?? ucfirst($this->priority));
    }

    protected function relatedLabel(): Attribute
    {
        return Attribute::get(fn (): ?string => self::RELATED_LABELS[$this->related_type] ?? null);
    }

    protected function completionPhotoUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->completion_photo !== null
            ? Storage::disk('public')->url($this->completion_photo)
            : null);
    }

    protected function recurrenceLabel(): Attribute
    {
        return Attribute::get(fn (): ?string => self::recurrenceDescription(
            $this->recurrence,
            $this->recurrence_interval,
            $this->recurrence_unit,
        ));
    }

    protected function isRecurring(): Attribute
    {
        return Attribute::get(fn (): bool => $this->recurrence !== self::RECURRENCE_NONE
            || $this->recurrence_parent_id !== null);
    }

    protected function recurrenceSummary(): Attribute
    {
        return Attribute::get(function (): ?string {
            $label = $this->recurrence_label;

            if ($label === null) {
                return null;
            }

            return $label.($this->recurrence_until !== null
                ? ' hingga '.$this->recurrence_until->translatedFormat('d M Y')
                : '');
        });
    }

    public static function recurrenceDescription(string $recurrence, int $interval = 1, string $unit = 'day'): ?string
    {
        return match ($recurrence) {
            'daily' => 'Harian',
            'weekly' => 'Mingguan',
            'biweekly' => '2 Mingguan',
            'monthly' => 'Bulanan',
            'yearly' => 'Tahunan',
            'custom' => 'Setiap '.max(1, $interval).' '.(self::RECURRENCE_UNITS[$unit] ?? 'hari'),
            default => null,
        };
    }

    protected function startTimeLabel(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->start_time !== null ? substr($this->start_time, 0, 5) : null);
    }

    protected function endTimeLabel(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->end_time !== null ? substr($this->end_time, 0, 5) : null);
    }

    protected function dateRangeLabel(): Attribute
    {
        return Attribute::get(function (): string {
            $start = $this->start_date?->translatedFormat('d M Y');

            if ($start === null) {
                return '-';
            }

            if ($this->end_date === null || $this->end_date->equalTo($this->start_date)) {
                return $start;
            }

            return $start.' – '.$this->end_date->translatedFormat('d M Y');
        });
    }
}
