<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
///use Illuminate\Database\Eloquent\SoftDeletes;

class TrainingCopy extends Model
{
    use HasFactory;
   // protected $dates = ['deleted_at'];
    protected $fillable = ['id','title','title_hindi','status','venue_id','created_by'];
      public function venue()
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }
}
