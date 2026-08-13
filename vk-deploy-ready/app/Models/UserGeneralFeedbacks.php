<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserGeneralFeedbacks extends Model
{
    use HasFactory;
    protected $fillable=['training_id','user_id','master_feedback_id','mark'];
}
