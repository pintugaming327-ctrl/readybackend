<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Professionalexpertise extends Model
{
     protected $table = 'professional_expertise';
    protected $fillable = [
        'id','degree_type', 'user_id', 'branch_type','year_passing','name_university','marks','frontendproject','backendproject','databaseproject','othertechnologies','area_of_interest'
    ];

   


}
