<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectTechnicalexpertise extends Model
{
     protected $table = 'project_technicalexpertise';
    protected $fillable = [
        'id','technicalexpertise_id', 'title', 'role', 'frontendproject', 'backendproject','databaseproject'
    ];
}
