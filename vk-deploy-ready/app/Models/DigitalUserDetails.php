<?php

namespace App\Models;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DigitalUserDetails extends Model
{
    use HasFactory;
    protected $fillable=['id','empcode','emp_title','fullname','fullname_hindi','designation','hog_email','superannuation_date','join_nic'];


     public function user(){
        return $this->belongsTo(User::class);
    } 
}
