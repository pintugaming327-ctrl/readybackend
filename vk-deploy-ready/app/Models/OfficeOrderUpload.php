<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficeOrderUpload extends Model
{

    protected $fillable = [
        'id', 'training_id', 'file_name','year','created_by'
    ];

    public function training()
    {
        return $this->belongsTo(Crttraining::class,'training_id');
    }

}
