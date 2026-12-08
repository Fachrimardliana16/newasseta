<?php

namespace App\Models;

use App\Models\Concerns\CreatesAgenda;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PettyCashExpense extends Model
{
    use CreatesAgenda, HasFactory, SoftDeletes;

    public const STATUS_BON = 'bon';

    public const STATUS_SELESAI = 'selesai';

    public const STATUSES = [
        self::STATUS_BON => 'BON',
        self::STATUS_SELESAI => 'Selesai',
    ];

    protected $table = 'petty_cash_expenses';

    protected $fillable = [
        'expense_number',
        'date',
        'status',
        'verified_by',
        'verified_at',
        'verification_note',
        'spj_receipt',
        'spj_request_document',
        'category_id',
        'amount',
        'recipient',
        'description',
        'receipt',
        'request_document',
        'user_id',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(PettyCashCategory::class, 'category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isBon(): bool
    {
        return $this->status === self::STATUS_BON;
    }
}
