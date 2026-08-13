<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Trainingcompetencylevel extends Model
{
	//  use SoftDeletes;
	
    protected $table = 'master_training_competency_level';
    protected $fillable = [
        'id','title_level', 'status','created_by','created_at'
    ];
	
	 /* public function location()
    {
        return $this->hasMany('App\Models\Locations');
    }
	*/
	
	 

}
