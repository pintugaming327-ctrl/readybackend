<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MandatoryCoursesRequirement extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'mandatory_course_requirement';
    protected $fillable = [
        'id','track_id','year','requirement_count','type','designations_id','created_at','updated_at'
    ];

   
}
