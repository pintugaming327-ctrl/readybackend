<?php

namespace App\Aicc\Models;

use Illuminate\Database\Eloquent\Model;

class AiccHacpAsignableUnit extends Model
{

    protected $fillable = [
        'id','aicc_hacp_course_description_id','system_id','command_line','file_name','web_launch','mastery_score','type','max_time_allowed','time_limit_action','max_score','system_vendor','core_vendor','au_password'
    ];

    public function aiccCourse()
    {
        return $this->belongsTo(AiccHacpCourseDescription::class);
    }

}
