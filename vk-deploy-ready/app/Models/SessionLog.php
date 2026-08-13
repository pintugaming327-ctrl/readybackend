<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'session_logs_type',
        'session_id',
        'session_logs_key',
        'user_agent',
        'city',
        'country',
        'created_at',
        'updated_at',
    ];
}
