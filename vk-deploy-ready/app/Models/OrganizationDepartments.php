<?php

namespace App\Models;

use App\Models\Departments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class OrganizationDepartments extends Model
{
	
    protected $table = 'organization_departments';
    protected $fillable = [
        'id','department_id','digital_id','department_name','is_group','parent_id','status','created_by'
    ];
	
    /* public function location()
    {
        return $this->hasMany('App\Models\Locations');
    }
	*/
	
	 public function departments(){
        return $this->belongsTo(Departments::class);
    }

}
