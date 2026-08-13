<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrderUpload extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'work_order_id', 'file_name','year','created_by'
    ];

}
