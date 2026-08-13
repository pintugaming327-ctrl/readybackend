<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MandatoryAlternatesTitle extends Model
{     
     protected $fillable = [
        'id',
        'alternates_id',
        'title',
    ];

}
