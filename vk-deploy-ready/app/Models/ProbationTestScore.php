<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProbationTestScore extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'probation_test_score';
    protected $fillable = [
        'id','total_marks','marks_obtained','userid','test_date','created_at','updated_at','deleted_at','created_by'
    ];

   
}
