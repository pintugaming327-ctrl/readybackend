<?php

namespace App\Models;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserSpeakerFeedbacks extends Model
{
    use HasFactory;
    protected $fillable=['training_id','user_id','speaker_id','master_feedback_id','mark'];

    // public function getSpekerGivenFeedback(){
    //     return $this->belongsToMany(Crttraining::class,User::class,'training_id','user_id');
    // }

    // public function userSpeakerFeedbackFinal(){
    //     return $this->hasMany()
    // }

}
