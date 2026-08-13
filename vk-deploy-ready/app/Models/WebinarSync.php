<?php

namespace App\Models;

use App\Models\Departments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class WebinarSync extends Model
{
	
    protected $table = 'webinar_sync';
    protected $fillable = [
        'id','present_date','emp_code','subject','subject_keyword','participantlist','technology_category'
    ];
	
}
