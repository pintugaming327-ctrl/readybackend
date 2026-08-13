<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourcePerson extends Model
{
    use HasFactory;

    protected $table = 'resource_person';

    protected $fillable = [
        'crt_training_id',
        'internalexternal',
        'emp_code',
        'inst_ind_id',
        'faculty_id',
        'status',
    ];

    public function crttraining()
    {
        return $this->belongsTo(Crttraining::class);
    }
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
       
    }
}
