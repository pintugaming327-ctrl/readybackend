<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceUpload extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'training_id', 'file_name','created_by',
    ];


    public function training(){
     return $this->belongsTo(Crttraining::class);
    }
}
