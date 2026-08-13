<?php

namespace App\Aicc\Models;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Model;

class AiccHacpCourseDescription extends Model
{

    protected $fillable = [
        'id','course_id','lesson_id','course_creator','course_system','course_title','level','max_fields_cst','max_fields_ort','total_aus','total_blocks','total_objectives','total_complex_obj','version','max_normal','course_description'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function assignableUnits()
    {
        return $this->hasMany(AiccHacpAsignableUnit::class);
    }

    public function descriptor()
    {
        return $this->hasMany(AiccHacpContentDescriptor::class);
    }

    public function structure()
    {
        return $this->hasMany(AiccHacpCourseStructure::class);
    }

    public function objectivesRelations()
    {
        return $this->hasMany(AiccHacpObjectivesRelationship::class);
    }

}
