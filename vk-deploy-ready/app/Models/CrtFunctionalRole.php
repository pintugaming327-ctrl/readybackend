<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CrtFunctionalRole extends Pivot
{
    public $incrementing = true;
    protected $table = 'fn_role_id';
    protected $fillable = ['crt_id','role_id'];
}
