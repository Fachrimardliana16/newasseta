<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class MasterAssetsComplaintStatus extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'master_assets_complaint_status';
    protected $fillable = ['name', 'desc', 'users_id',];

    public $timestamps = true;
}
