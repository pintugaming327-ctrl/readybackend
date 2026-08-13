<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ReimbursementCourse extends Pivot
{
    public $incrementing = true;

     public function reimbursement()
    {
        return $this->belongsTo(Reimbursement::class);
    }

    public function course()
    {
        return $this->belongsTo(CourseraUpgrad::class);
    }


   public function documents()
    {
        return $this->hasOne(
            ReimbursementDocument::class,
            'reimbursement_course_id'
        );
    }



}
