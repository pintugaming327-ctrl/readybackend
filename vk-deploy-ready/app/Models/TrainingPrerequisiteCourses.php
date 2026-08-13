<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class TrainingPrerequisiteCourses extends Model
{
	 use SoftDeletes;
	
    protected $table = 'training_prerequisitecourses';
    protected $fillable = [
        'id','course_id','crt_id','status','updated_at','created_at'
    ];
	
	
	
	 
}
