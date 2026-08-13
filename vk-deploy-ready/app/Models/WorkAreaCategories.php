<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkAreaCategories extends Model
{
     protected $table = 'work_area_categories';
     
     protected $fillable = [
        'id',
        'name',
        'trackid',
        'status',

    ];

    public function mandatoryCourses()
    {
        return $this->hasMany(MandatoryCoursesFresh::class,'mandatory_category');
    }


}
