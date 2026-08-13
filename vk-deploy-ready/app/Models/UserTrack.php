<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTrack extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'user_id',
        'track_id',
        'state_id',
        'created_at',
        'updated_at',
    ];

   
}
