<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacultyTechnicalexpertise extends Model
{
     protected $table = 'faculty_technicalexpertise';
    protected $fillable = [
        'id','technicalexpertise_id', 'sub_domain', 'domains', 'remarks'
    ];
}
