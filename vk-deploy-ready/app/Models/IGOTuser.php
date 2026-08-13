<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IGOTuser extends Model
{
    use HasFactory;
    protected $table = 'igot_user_details';
    protected $fillable = ['id', 'emp_code', 'mdo_id', 'user_id', 'status', 'updated_at', 'created_at'];

    public function courseComplilation()
    {
        return $this->hasMany(IGOTcourseCompilation::class, 'user_id', 'user_id');
    }
}
