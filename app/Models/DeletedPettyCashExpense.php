<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeletedPettyCashExpense extends Model
{
    use HasFactory;

    protected $table = 'deleted_petty_cash_expenses';

    protected $fillable = [
        'original_id',
        'expense_number',
        'date',
        'status',
        'verified_at',
        'spj_receipt',
        'spj_request_document',
        'category_id',
        'amount',
        'recipient',
        'description',
        'receipt',
        'request_document',
        'user_id',
        'deleted_by',
        'deletion_reason',
        'deleted_at',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
        'verified_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(PettyCashCategory::class, 'category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
