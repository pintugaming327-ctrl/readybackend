<?php

namespace App\Aicc\Models;

use App\Models\Auth\User;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AiccHacpSession extends Model
{
    use HasUuids;

    protected $primaryKey = 'session_id';
    protected $fillable = [
        'session_id','user_id','lesson_id','lesson_location','credit','lesson_status','score','time','lessom_mode','core_lesson','core_vendor'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function comments()
    {
        return $this->hasMany(AiccComment::class,'aicc_hacp_sessions_id');
    }
}
