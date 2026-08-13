<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstituteIndustry extends Model
{
    protected $table = 'institute_industry';
    protected $fillable = [
        'id',
        'type_id',
        'name',
        'phone',
        'email',
        'address',
        'address_hindi',
        'status',
        'department_id'
    ];


    public function workorders()
    {
        return $this->hasMany(WorkOrder::class, 'institute_industry_id');
    }

    // public function workOrderDocument()
    // {
    //     return $this->hasOne(WorkOrderUpload::class, 'institute_industry_id');
    // }
    public function faculty()
    {
        return $this->hasMany(Faculty::class, 'institute_industry_id')
        ->where('status', 1);
    }
    public function resourceperson()
    {
        return $this->hasMany(ResourcePerson::class, 'inst_ind_id');
    }

    public function externalcoordinator()
    {
        return $this->hasMany(Coordinator::class, 'inst_ind_id');
    }
}
