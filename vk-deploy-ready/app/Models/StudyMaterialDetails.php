<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudyMaterialDetails extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $table = 'study_material_details';

    protected $fillable = [
        'id', 'study_id', 'sub_title', 'sub_title_hindi', 'document_file', 'status', 'created_by'
    ];

    public function study(){
        return $this->belongsTo(StudyMaterial::class);
    }
}
