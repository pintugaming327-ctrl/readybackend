<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingEstimate extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'training_id', 'without_gst_amount','gst_percentage','total_amount','created_by'
    ];

    public function training(){
        return $this->belongsTo(Crttraining::class);
    }
}
