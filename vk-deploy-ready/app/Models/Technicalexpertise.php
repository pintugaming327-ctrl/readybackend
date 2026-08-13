<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Technicalexpertise extends Model
{
     protected $table = 'technicalexpertise';
    protected $fillable = [
        'id','track_id', 'user_id', 'interested'
    ];

   


}
