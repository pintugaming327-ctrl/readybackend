<?php

namespace App\Models\Auth;

use App\Models\Designations;
use App\Models\Locations;
use App\Models\DepartmentRole;
use App\Models\States;
use Illuminate\Database\Eloquent\Model;

class UserDetails extends Model
{
        protected $fillable = [
        'id',
        'user_id',
        'ministry_id',
        'department_id',
		'office_id',
	    'designation_id',
        'hog_id',
        'hod_id',
        'reportingmanager_id',
        'organisationaldept_id',
        'organisationaldept_role',
        'default_profile',
    ];

    /**
     * Rishabh - 25/04/2022
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reportingManager()
    {
        return $this->hasOne(User::class,'emp_code','reportingmanager_id',);
    }

    public function location()
    {
        return $this->hasOne(Locations::class,'id','office_id');
    }

    public function designation()
    {
        return $this->hasOne(Designations::class,'id','designation_id');
    }

    public function role()
    {
        return $this->belongsToMany(DepartmentRole::class,'emp_user_function','empcode','function_as','organisationaldept_role','role_name');
    }
    /**
     * end
     */
    public function state()
    {
        return $this->hasOneThrough(States::class,Locations::class, 'id','id','office_id','state_id');
    }
}
