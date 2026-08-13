<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillSanctionOrder extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $table = 'bill_sanction_orders';
    protected $fillable = [
        'id','training_id','bill_no','bill_date','gst_bill_amount','bill_amount','bill_file','sanction_order_no','sanction_order_date','sanction_order_amount','sanction_order_file','utr_no','utr_date','amount','status','sponsored_by','created_by'
    ];
}
