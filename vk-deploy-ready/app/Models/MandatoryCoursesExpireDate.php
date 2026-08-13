<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MandatoryCoursesExpireDate extends Model
{
    use HasFactory;
    protected $fillable =['id','expire_date','status'];
}
