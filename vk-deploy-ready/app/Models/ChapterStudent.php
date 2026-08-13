<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChapterStudent extends Model
{
    protected $table = "chapter_students";
    protected $fillable = [
        'id',
        'model_type',
        'model_id',
        'user_id',
        'course_id',
        'created_at',
        'updated_at',
        'c_status',
    ];
    protected $guarded = [];

    public function model()
    {
        return $this->morphTo();
    }

}
