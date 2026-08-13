<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrderReviseLog extends Model
{
    use HasFactory;
     protected $fillable=['id','created_by','work_order_revise_id','editor_details','final_submit'];

    public function workorderRevise(){
        return $this->belongsTo(WorkOrderRevise::class);
    } 
}
