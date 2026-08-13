<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterMode_of_training extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'mode_of_training';
    protected $fillable = [
        'id','name','status','created_by'
    ];

   
}
