<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportVerificationRecord extends Model
{
    protected $table = 'report_verifications';

    protected $fillable = [
        'code',
        'report',
        'reference',
        'issued_by',
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];
}
