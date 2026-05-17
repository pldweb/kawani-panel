<?php

namespace App\Models\Concerns;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

abstract class EnterpriseModel extends Model
{
    use HasUuid, SoftDeletes;

    protected $guarded = ['id'];
}
