<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FunctionalRole extends Model
{
    use HasFactory;

    protected $table = 'functional_role';

    protected $fillable = [
        'function_id',
        'role_name',
        'status',
    ];
}
