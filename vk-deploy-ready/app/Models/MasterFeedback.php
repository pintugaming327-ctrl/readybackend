<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterFeedback extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'master_feedbacks';
    protected $fillable = [
        'id','feedback_sub_type','title','status','created_by'
    ];

   
}
