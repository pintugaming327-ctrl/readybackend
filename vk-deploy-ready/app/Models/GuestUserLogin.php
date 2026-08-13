<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestUserLogin extends Model
{
    use HasFactory;
    protected $table = 'guest_user_login';

    protected $fillable = [
        'id', 'ip_address', 'status','created_by'
    ];

    
}
