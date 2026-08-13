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
        'approved_date'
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
        public function reimbursementCourse(){
            return $this->belongsToMany(CourseraUpgrad::class,ReimbursementCourse::class);
        }

}
