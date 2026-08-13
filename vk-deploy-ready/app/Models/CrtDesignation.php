<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CrtDesignation extends Pivot
{
    public $incrementing = true;
    protected $table = 'crt_designations';
    protected $fillable = ['crt_id','designation_id'];
}
