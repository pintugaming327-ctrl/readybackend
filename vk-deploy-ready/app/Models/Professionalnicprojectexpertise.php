<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Professionalnicprojectexpertise extends Model
{
     protected $table = 'professional_nic_expertise';
    protected $fillable = [
        'id','project_title', 'duration_nic', 'responsibilities_describe_nic','professionalexpertise_id'
    ];

   


}
