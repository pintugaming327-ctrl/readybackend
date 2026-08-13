<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cities extends Model
{
    protected $table = 'cities';
    protected $fillable = [
        'id','state_id','city', 'status','created_by'
    ];

    public function venues()
    {
        return $this->hasMany(Venue::class,'city');
    }
}
