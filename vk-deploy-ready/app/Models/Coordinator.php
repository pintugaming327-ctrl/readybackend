<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coordinator extends Model
{
    use HasFactory;

    protected $table = 'coordinator';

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
        return $this->belongsTo(Crttraining::class, 'crt_training_id');
    }
    public function institute()
    {
        return $this->belongsTo(InstituteIndustry::class, 'inst_ind_id');
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id')
            ->where('status', 1);
    }
}
