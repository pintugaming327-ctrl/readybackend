<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NominationCertificateUploads extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'nomination_certificate_uploads';
    protected $fillable = [
        'id','user_id','crt_id','tab_training_id','year','certificate_name'
    ];

   
}
