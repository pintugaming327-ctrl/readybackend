<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModeTrainging extends Model
{
    use HasFactory;
    protected $table = 'mode_of_training';
    protected $fillable = ['id','name','status'];
}
