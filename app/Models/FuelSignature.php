<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelSignature extends Model
{
    protected $table = 'fuel_signatures';

    protected $fillable = ['position', 'title', 'name', 'nip', 'order', 'show_stamp'];

    protected $casts = [
        'order' => 'integer',
        'show_stamp' => 'boolean',
    ];
}
