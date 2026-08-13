<?php

namespace App\Aicc\Models;

use Illuminate\Database\Eloquent\Model;

class AiccComment extends Model
{

    protected $fillable = [
        'id','aicc_hacp_sessions_id','date','time','location','comments'
    ];

    protected $casts = [
        'date' => 'datetime:Y/m/d',
        'time' => 'datetime:H:i:s',
    ];
}
