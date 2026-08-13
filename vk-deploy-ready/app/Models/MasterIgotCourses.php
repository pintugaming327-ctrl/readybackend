<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterIgotCourses extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'master_igot_courses';
    protected $fillable = [
        'id','title','status'
    ];

   
}
