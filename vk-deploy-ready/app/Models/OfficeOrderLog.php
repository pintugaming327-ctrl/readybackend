<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeOrderLog extends Model
{
    use HasFactory;

    protected $table = 'office_order_logs';
    protected $fillable = [
        'id','user_id','office_order_id','editor_details','final_submit'
    ];
    
    public function officeOrder()
    {
        return $this->belongsTo(OfficeOrder::class);
    }

}
