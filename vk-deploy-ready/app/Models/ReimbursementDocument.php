<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReimbursementDocument extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reimbursement_id',
        'reimbursement_course_id',
        'course_id',
        'fee_paid',
        'receipt_file',
        'certificate_file',
        'documents_uploaded',
        'created_by',
        'updated_by',
        'bill_date',
        'bill_no'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Document belongs to Reimbursement
    public function reimbursement()
    {
        return $this->belongsTo(Reimbursement::class);
    }

    // Document belongs to Courses
    public function reimbursementCourse()
    {
        return $this->belongsTo(ReimbursementCourse::class, 'course_id');
    }

    // Created By User
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Updated By User
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    
}