<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterFeedbackSubType extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'master_feedback_sub_types';
    protected $fillable = [
        'id','master_feedback_type_id','title','status','created_by'
    ];
}
