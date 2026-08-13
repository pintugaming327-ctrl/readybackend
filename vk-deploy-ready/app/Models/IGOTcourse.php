<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IGOTcourse extends Model
{
    use HasFactory;
    protected $table = 'igot_courses';
    protected $fillable = ['id','course_id','course_name','course_provider','status'];
}
