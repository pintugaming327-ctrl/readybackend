<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrigendumLog extends Model
{
    use HasFactory;
    protected $fillable = [
        'id','user_id','corrigendum_id','editor_details','final_submit'
    ];
    public function corrigedum()
    {
        return $this->belongsTo(Corrigendum::class);
    }
}
