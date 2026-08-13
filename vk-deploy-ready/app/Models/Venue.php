<?php

namespace App\Models;

use App\Models\Departments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Venue extends Model
{

    protected $table = 'venues';
    protected $fillable = [
        'id',
        'department_id',
        'state',
        'city',
        'address',
        'venue_short_name',
        'venue_address_hindi',
        'venue_short_name_hindi',
        'status'
    ];

    /* public function location()
    {
        return $this->hasMany('App\Models\Locations');
    }
	*/

    public function departments()
    {
        return $this->hasMany(Departments::class);
    }
    public function trainingCopies()
    {
        return $this->hasMany(TrainingCopy::class, 'venue_id')
        ->where('status', 1);
    }
}
