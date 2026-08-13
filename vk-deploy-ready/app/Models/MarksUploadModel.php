<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarksUploadModel extends Model
{
    use HasFactory;
    protected $table = 'marks_upload';
    protected $fillable = [
        'id','userid','crtid','total_marks','marks_obtained','updated_by','status'
       ];
   

       public function training(){
        return $this->belongsTo(Crttraining::class);
       } 
}
