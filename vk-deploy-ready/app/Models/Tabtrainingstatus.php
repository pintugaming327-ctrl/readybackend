<?php

namespace App\Models;
use App\Models\Departments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Tabtrainingstatus extends Model
{
	
    protected $table = 'tab_training_status';
    protected $fillable = [
        'id','crt_id','user_id','reportingmanager_id','role_id','status','nominate_date','withdraw_status','withdraw_reason','withdraw_mode'
    ];
	
	 /* public function location()
    {
        return $this->hasMany('App\Models\Locations');
    }
	*/
	
	 public function departments(){
        return $this->hasMany(Departments::class);
    }

    public  function tabTrainingStatusHistory(){
        $this->hasMany(TabTrainingStatusHistory::class,'tab_status_id');
    }
    public function trainings(){
        return $this->belongsTo(Crttraining::class,'crt_id');
    }
}
