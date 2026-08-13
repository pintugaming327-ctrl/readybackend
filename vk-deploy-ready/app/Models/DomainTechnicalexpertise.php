<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DomainTechnicalexpertise extends Model
{
     protected $table = 'domain_technicalexpertise';
    protected $fillable = [
        'id','technicalexpertise_id', 'domains', 'subresourcetype','other_domain_training'
    ];
}
