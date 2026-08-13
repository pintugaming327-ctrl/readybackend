<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterTrainingWithdrawReason extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'training_withdraw_reason';
    protected $fillable = [
        'id','name','status','created_by'
    ];

   
}
