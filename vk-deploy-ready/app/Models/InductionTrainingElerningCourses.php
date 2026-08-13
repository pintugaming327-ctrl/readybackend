<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InductionTrainingElerningCourses extends Model
{
    use HasFactory;
    protected $table = 'induction_training_elerning_courses';

    protected $fillable = [
        'id', 'crt_id', 'course_id','status','created_by',
    ];

    
}
