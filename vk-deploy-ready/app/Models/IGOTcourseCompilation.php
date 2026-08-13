<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IGOTcourseCompilation extends Model
{
    use HasFactory;
    protected $table = 'igot_courses_compilation';
    protected $fillable = ['id', 'emp_code', 'user_id', 'course_id', 'mdo_id', 'course_name', 'content_type', 'course_provider', 'enrolled_on', 'completed_on', 'content_progress_percentage', 'certificate_generated'];

    public function user()
    {
        return $this->belongsTo(IGOTcourse::class, 'user_id');
    }
}
