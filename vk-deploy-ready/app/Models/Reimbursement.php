<?php

namespace App\Models;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reimbursement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_emp_code',
        'financial_year_id',
        'total_course_fees',
        'final_submit',
        'approved_status',
        'approved_by',
        'approved_date',
        'vc_code',
        'acknowledgement_file'
    ];

    /**
     * Relationship: Reimbursement belongs to Financial Year
     */
    public function financialYear()
    {
        return $this->belongsTo(FinancialYear::class, 'financial_year_id');
    }

    /**
     * Relationship: Reimbursement belongs to User using emp_code
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_emp_code', 'emp_code');
    }

    /**
     * If you want: Reimbursement can have many selected courses
     */
    // public function reimbursementCourse()
    // {
    //     return $this->belongsToMany(CourseraUpgrad::class, ReimbursementCourse::class);
    // }


public function reimbursementCourse()
{
    return $this->belongsToMany(CourseraUpgrad::class, 'reimbursement_course')
        ->using(ReimbursementCourse::class) // MUST
        ->withPivot(['id','coursera_upgrad_id'])
        ->withTimestamps();
}
    // public function courses()
    // {
    //     return $this->belongsToMany(
    //         CourseraUpgrad::class,
    //         'reimbursement_courses', // pivot table name
    //         'reimbursement_id',
    //         'coursera_upgrad_id'
    //     )
    //         ->using(ReimbursementCourse::class)
    //         ->withPivot([
    //             'id',
    //             'fee_receipt',
    //             'course_certificate',
    //             'fees_paid'
    //         ]);
    // }


    // public function documents()
    // {
    //     return $this->hasMany(ReimbursementDocument::class);
    // }

    // If reimbursement_courses is pivot between reimbursements & coursera_upgrads
    // public function courses()
    // {
    //     return $this->belongsToMany(
    //         CourseraUpgrad::class,
    //         'reimbursement_course', // pivot table name
    //         'reimbursement_id',
    //         'coursera_upgrad_id'
    //     )->withPivot([
    //         'id'
    //     ])->withTimestamps();
    // }


    public function reimbursementCourses()
    {
        return $this->hasMany(ReimbursementCourse::class, 'reimbursement_id');
    }
}
