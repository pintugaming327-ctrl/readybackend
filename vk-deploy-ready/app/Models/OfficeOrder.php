<?php

namespace App\Models;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Model;

class OfficeOrder extends Model
{
    protected $fillable = [
     'id','nomination_type','office_orderno','signing_authority','file_no','department_id','training_id','login_userid','organized_by','institute_id','counter','type_counter','ref_id','expense','logistics_id','budget_head','training_copy_id','coordinator_id','mail_status','coordinator_mail_status'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class,OfficeOrderUser::class);
    }

    public function allUsers()
    {
        return $this->hasMany(OfficeOrderUser::class);
    }
    
    public function officeorderlog()
    {
        return $this->hasMany(OfficeOrderLog::class);
    }

    public function corrigendum()
    {
        return $this->hasMany(Corrigendum::class);
    }

    public function training()
    {
        return $this->belongsTo(Crttraining::class,'training_id');
    }

    public function corrigendumDocument()
    {
        return $this->hasManyThrough(CorrigendumUpload::class,Corrigendum::class);
    }

}
