<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingSessionsMaterial extends Model
{
    use HasFactory;


    protected $fillable = [
        'id', 'training_session_id', 'file_name','storage_path',
    ];

    public function trainingSession()
    {
        return $this->belongsTo(TrainingSession::class);
    }

    
}
