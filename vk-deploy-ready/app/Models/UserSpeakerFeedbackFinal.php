<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class UserSpeakerFeedbackFinal extends Model
{
 
    protected $fillable=['id','training_id','user_id','final_submit'];

}
