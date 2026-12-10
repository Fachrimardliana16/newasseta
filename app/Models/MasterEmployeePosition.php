<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterEmployeePosition extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'master_employee_position';

    protected $fillable = [
        'name',
        'desc',
        'users_id',
    ];
}
