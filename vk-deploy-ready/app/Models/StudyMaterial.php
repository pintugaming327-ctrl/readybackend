<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudyMaterial extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $table = 'study_material';

    protected $fillable = [
        'id', 'title', 'title_hindi','status','created_by','page',
    ];

    public function getStudyMaterialDetails(){
         return $this->hasMany(StudyMaterialDetails::class,'study_id');

    }
    
}
