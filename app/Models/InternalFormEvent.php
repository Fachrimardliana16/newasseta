<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternalFormEvent extends Model
{
    public const FORM_COMPLAINT = 'complaint';

    public const FORM_ATK = 'atk';

    public const EVENT_ACCESS = 'access';

    public const EVENT_SUBMISSION = 'submission';

    public const EVENT_BLOCKED = 'blocked';

    public $timestamps = false;

    protected $fillable = [
        'form',
        'event',
        'ip',
        'user_agent',
        'name',
        'reference',
        'details',
        'created_at',
    ];

    protected $casts = [
        'details' => 'array',
        'created_at' => 'datetime',
    ];
}
