<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class EmpUserFunction extends Model
{
	
    protected $table = 'emp_user_function';
    protected $fillable = [
        'id',
        'empcode',
        'email',
        'function_post_unique_id',
        'function_as_id',
        'function_as',
        'reporting_officer',
        'div_name',
        'div_code',
        'state_name',
        'hog',
        'div_head',
        'div_type',
        'created_at',
    ];
	
}
