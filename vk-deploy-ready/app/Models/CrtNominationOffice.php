<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CrtNominationOffice extends Pivot
{
    public $incrementing = true;
    protected $table = 'crt_nomination_office';
}
