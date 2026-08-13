<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IgotCertificateUploads extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'igot_certificate_uploads';
    protected $fillable = [
        'id','user_id','masterigotcourses_id','certificate_name','year'
    ];

   
}
