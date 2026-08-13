<?php

namespace App\Models;

use App\Models\Departments;
use Illuminate\Database\Eloquent\Model;

class OfficeOrderDocument extends Model
{
	 
    protected $fillable = [
        'id','track_id','department_id','title','description','status','corrigendum','allowance_status'
    ];
	
	 /* public function location()
    {
        return $this->hasMany('App\Models\Locations');
    }
	*/
	
	 public function departments(){
        return $this->hasMany(Departments::class);
    }

}
