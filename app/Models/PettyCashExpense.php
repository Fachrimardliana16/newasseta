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

    protected $table = 'petty_cash_expenses';

    protected $fillable = [
        'expense_number',
        'date',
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
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(PettyCashCategory::class, 'category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
