<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OtherTraining extends Model
{
     protected $table = 'tab_other_training';
    protected $fillable = [
        'id','user_id', 'training_id', 'tab_training_id','briefly_describe'
    ];

   


}
