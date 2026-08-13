<?php

namespace App\Aicc\Models;

use Illuminate\Database\Eloquent\Model;

class AiccHacpCourseStructure extends Model
{

    protected $fillable = [
        'id','aicc_hacp_course_description_id','block','member'
    ];

    public function aiccCourse()
    {
        return $this->belongsTo(AiccHacpCourseDescription::class);
    }

}
