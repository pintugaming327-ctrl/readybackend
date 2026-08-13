<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterTrainingWithdrawMode extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'training_withdraw_mode';
    protected $fillable = [
        'id','name','status','created_by'
    ];

   
}
