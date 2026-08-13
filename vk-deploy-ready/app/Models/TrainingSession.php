<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{

    use HasFactory;

    protected $fillable=[
        'crt_id', 'session_date', 'session_from', 'session_to', 'title', 'resource_type', 'resource_person','remark','session_type','final_submit','created_by'
    ];


    public function training()
    {
        return $this->belongsTo(Crttraining::class,'crt_id');
    }

    public function trainingSessionDocument()
    {
        return $this->hasMany(TrainingSessionsMaterial::class);
    }
    
  
}
