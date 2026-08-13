<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrderLog extends Model
{
    use HasFactory;
     protected $fillable=['id','user_id','work_order_id','editor_details','final_submit'];

    public function workorder(){
        return $this->belongsTo(WorkOrder::class);
    } 
}
