<?php

namespace App\Models;

use App\Models\Concerns\CreatesAgenda;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PettyCashDeposit extends Model
{
    use CreatesAgenda, HasFactory, SoftDeletes;

    protected $table = 'petty_cash_deposits';

    protected $fillable = ['deposit_number', 'date', 'amount', 'description', 'receipt', 'user_id'];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
