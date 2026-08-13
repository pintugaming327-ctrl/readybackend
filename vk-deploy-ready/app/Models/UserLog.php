<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'session_logs_key',
        'ip',
        'user_id',
        'pageurl',
        'created_at',
        'updated_at',
    ];
}
