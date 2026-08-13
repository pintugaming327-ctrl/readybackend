<?php

namespace App\Aicc\Models;

use Illuminate\Database\Eloquent\Model;

class AiccHacpContentDescriptor extends Model
{
    protected $table = 'aicc_hacp_content_descriptor';

    protected $fillable = [
        'id','aicc_hacp_course_description_id','system_id','developer_id','title','description',
    ];

    public function aiccCourse()
    {
        return $this->belongsTo(AiccHacpCourseDescription::class);
    }

}
