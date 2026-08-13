<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Professionalprojectexpertise extends Model
{
     protected $table = 'professional_project_expertise';
    protected $fillable = [
        'id','professionalexpertise_id', 'project_company_title', 'duration','responsibilities_describe'
    ];

   


}
