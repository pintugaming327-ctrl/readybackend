<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Services\WorkOrderNumberGenerator;
use DB;

class WorkOrderRevise extends Model
{

    use HasFactory;
    use SoftDeletes;
    protected $fillable = ['work_order_id', 'work_order_revise_no', 'signing_authority_id', 'template_action_status', 'mail_status', 'created_by'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->work_order_revise_no = WorkOrderNumberGenerator::generate();
            });
        });
    }

    public function workorder()
    {
        return $this->belongsTo(WorkOrder::class,'work_order_id');
    }

       public function workorderreviselog()
    {
        return $this->hasMany(WorkOrderReviseLog::class);
    }
    public function workOrderReviseDocument()
    {
        return $this->hasOne(WorkOrderReviseUpload::class, 'work_order_revise_id');
    }

  
}
