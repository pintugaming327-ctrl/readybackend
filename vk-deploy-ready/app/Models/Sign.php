<?php

namespace App\Models;

use App\Models\Departments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Sign extends Model
{
	 //use SoftDeletes;
	
    protected $table = 'signs';
    protected $fillable = [
        'id','department_id','track_id','office_id','officer_id','status','designation_division_eng','designation_division_hindi','created_by','deleted_at'
    ];
	
	
	 public function departments(){
        return $this->hasMany(Departments::class);
    }

}
