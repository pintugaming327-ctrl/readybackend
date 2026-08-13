<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpdateBanner extends Model
{
    use HasFactory;
    protected $table = 'home_banner';
    protected $fillable=['id','banner','start_date','end_date','status','img_url'];


    /* Scope for active banners */
    public function scopeActive($query)
    {
        return $query->where('status', 1)
            ->whereDate('start_date', '<=', Carbon::today())
            ->whereDate('end_date', '>=', Carbon::today());
    }

}