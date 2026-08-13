<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtherTrainingProject extends Model
{
     protected $table = 'tab_other_training_project';
    protected $fillable = [
        'id','othertraining_id', 'project_title', 'responsibilitytype','briefly_describe'
    ];
}
