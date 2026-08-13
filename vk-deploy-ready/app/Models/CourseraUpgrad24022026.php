<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class CourseraUpgrad extends Model
{
	 use SoftDeletes;
	
    protected $table = 'coursera_upgrad';
    protected $fillable = [
        'id','year_id', 'course_name','provider','theme','mapped_roles','platform','duration','course_fee','competency_area','status','created_by',
    ];
	
	 
	public function reimbursements()
{
    return $this->belongsToMany(
        Reimbursement::class,
        'reimbursement_course',
        'coursera_upgrad_id',
        'reimbursement_id'
    )->withTimestamps();
}
	 

}
