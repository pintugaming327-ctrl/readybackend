<?php

namespace App\Models;

use App\Models\Departments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Crtbatch extends Model
{
	//  use SoftDeletes;
	
    protected $table = 'crt_batch_type';
    protected $fillable = [
        'id','batch_name', 'status','created_by'
    ];
	
	 /* public function location()
    {
        return $this->hasMany('App\Models\Locations');
    }
	*/
	
	 

}
