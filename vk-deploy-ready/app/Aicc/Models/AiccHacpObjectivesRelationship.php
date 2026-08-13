<?php

namespace App\Aicc\Models;

use Illuminate\Database\Eloquent\Model;

class AiccHacpObjectivesRelationship extends Model
{

    protected $fillable = [
        'id','aicc_hacp_course_description_id','course_element','member'
    ];

    public function aiccCourse()
    {
        return $this->belongsTo(AiccHacpCourseDescription::class);
    }

}
