<?php

namespace App\Models;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Corrigendum extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'office_order_id','signing_authority_id', 'template_action_status','created_by','mail_status' 
    ];

    public function corrigendumUser()
    {
        return $this->belongsToMany(User::class,CorrigendumUser::class);
    }

    public function corrigendumlog()
    {
        return $this->hasMany(CorrigendumLog::class);
    }

    public function corrigendumUpload()
    {
        return $this->hasOne(CorrigendumUpload::class);
    }

    public function training()
    
    {
        return $this->hasOneThrough(Crttraining::class,OfficeOrder::class,firstKey:'id',secondKey:'id',secondLocalKey: 'training_id',localKey: 'office_order_id');
    }

}
