<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorrigendumUpload extends Model
{

    protected $fillable = [
        'id', 'office_order_id', 'corrigendum_id', 'file_name','year','created_by'
    ];

    public function officeOrder()
    {
        return $this->belongsTo(OfficeOrderUpload::class);
    }

    public function corrigendum()
    {
        return $this->belongsTo(Corrigendum::class);
    }

}
