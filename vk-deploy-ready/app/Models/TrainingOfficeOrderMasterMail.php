<?php

namespace App\Models;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingOfficeOrderMasterMail extends Model
{
    use HasFactory;
    protected $fillable = [
        'id','emp_code','email','status','created_by'
       ];

        public function user(){
            return $this->belongsTo(User::class,'emp_code','emp_code');
        }

    }
