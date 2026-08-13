<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MandatoryCoursesFresh extends Model
{
     protected $table = 'mandatory_courses_fresh';
     
     protected $fillable = [
        'id',
        'duration',
        'category_grouping',
        'alternates_grouping',
        'mandatory_category',
        'mandatory_difficulty',
        'display_title',
        'created_at',
        'updated_at',
        'work_area',
        'mandatory_year',
    ];

    public function alotted_for_designations()
    {
        return $this->belongsToMany(Designations::class,'mandatory_designation_pivot');
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class,'mandatory_course_list_pivot');
    }

    public function difficulty()
    {
        return $this->hasOne(Cdiff::class,'id','mandatory_difficulty');
    }

    public function category()
    {
        return $this->hasOne(WorkAreaCategories::class,'id','mandatory_category');
    }

    public function alternates_title()
    {
        return $this->belongsTo(MandatoryAlternatesTitle::class,'alternates_grouping','alternates_id');
    }

}
