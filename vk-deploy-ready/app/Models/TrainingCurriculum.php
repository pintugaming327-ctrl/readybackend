<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrainingCurriculum extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $table = 'crt_curriculum';

    protected $fillable = [
        'id', 'crt_id', 'curriculum_file'
    ];


}