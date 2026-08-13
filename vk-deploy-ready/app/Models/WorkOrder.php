<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Services\WorkOrderNumberGenerator;
use DB;

class WorkOrder extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['work_order_no','institute_industry_id', 'faculty_id', 'signing_authority_id', 'training_copy_id', 'template', 'no_of_participants', 'financial_year_id', 'file_no', 'mail', 'created_by', 'reference_type', 'reference_letter_no', 'reference_email_dated'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            // Wrap in transaction for concurrency safety
            DB::transaction(function () use ($model) {
                $model->work_order_no = WorkOrderNumberGenerator::generate();
            });
        });
    }

    public function instituteindustry()
    {
        return $this->belongsTo(InstituteIndustry::class, 'institute_industry_id');
    }

    public function workorderlog()
    {
        return $this->hasMany(WorkOrderLog::class);
    }

    public function revise()
    {
        return $this->hasMany(WorkOrderRevise::class);
    }

    /// ✅ Each WorkOrder belongs to a Financial Year
    public function financialYear()
    {
        return $this->belongsTo(FinancialYear::class, 'financial_year_id');
    }

    public function workOrderDocument()
    {
        return $this->hasOne(WorkOrderUpload::class, 'work_order_id');
    }

    public function trainings()
    {
        return $this->belongsToMany(
            Crttraining::class,          // Related model
            'work_order_training',       // Pivot table name
            'work_order_id',             // Foreign key on pivot table for this model
            'training_id'                // Foreign key on pivot table for related model
        )
            ->withTimestamps();
    }
}
