<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrderReviseUpload extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'work_order_revise_id', 'file_name','year','created_by'
    ];

    // public function institute()
    // {
    //     return $this->belongsTo(InstituteIndustry::class,'institute_industry_id');
    // }
}
