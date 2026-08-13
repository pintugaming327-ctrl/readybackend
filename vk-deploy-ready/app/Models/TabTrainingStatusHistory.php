<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TabTrainingStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'tab_training_status_history';
    protected $fillable=[
            'id','tab_status_id','user_id','reportingmanager_id','role_id','status','action_on'
    ];

}
