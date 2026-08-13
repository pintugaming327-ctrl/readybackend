<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterFeedbackType extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = [
        'id','master_feedback_type_id','title','status','created_by'
    ];

    public function FeedbackSubType(){
        return $this->hasMany(MasterFeedbackSubType::class);
    }
}
