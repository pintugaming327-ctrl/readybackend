<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileUploadMaxSize extends Model
{
    use HasFactory;
    protected $fillable=['id','title','size','status'];
}
