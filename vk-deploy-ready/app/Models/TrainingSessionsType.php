<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingSessionsType extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'title',
        'status'
    ];
}
