<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExceptionRecord extends Model
{
    protected $table = 'exception_records';

    protected $fillable = [
        'type',
        'code',
        'message',
        'file',
        'line',
        'trace',
        'method',
        'path',
        'query',
        'body',
        'cookies',
        'headers',
        'ip',
    ];
}
