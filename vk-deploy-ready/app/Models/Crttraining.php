<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crttraining extends Model
{
    protected $table = 'crttrainings';
    protected $fillable = [
        'id',
        'department_id',
        'event_type',
        'track_id',
        'category_id',
        'year_id',
        'state_id',
        'city_id',
        'venue_id',
        'designationid',
        'training_hosting',
        'designation_id',
        'mode_of_training',
        'title',
        'title_hindi',
        'description',
        'corempcode',
        'corinst_id',
        'resourceempcode',
        'resourceinst_id',
        'timing',
        'slot',
        'training_for',
        'training_type',
        'start_date',
        'end_date',
        'lastnominne',
        'nomination_required',
        'last_approval',
        'feedback',
        'file_no',
        'created_by',
        'status',
        'venue_state_id',
        'subcategory_id',
        'tier',
        'batch',
        'workex_text',
        'workex_title',
        'test_of_training',
        'training_for_id',
        'training_short_title',
        'training_short_title_hindi',
        'approved_amount',
        'ifd_no',
        'ifd_date',
        'competency_level',
        
    ];


    public function tracks()
    {
        return $this->belongsTo(Track::class);
    }
    public function track()
    {
        return $this->belongsTo(Track::class);
    }
    public function tabtrainingstatus()
    {
        return $this->hasMany(Tabtrainingstatus::class, 'crt_id');
    }

    public function forDesignations()
    {
        return $this->belongsToMany(Designations::class, CrtDesignation::class, 'crt_id', 'designation_id');
    }
    public function forFunctionalRoles()
    {
        return $this->belongsToMany(FunctionalRole::class, CrtFunctionalRole::class, 'crt_id', 'role_id');
    }
    public function nominationOffices()
    {
        return $this->belongsToMany(Locations::class, CrtNominationOffice::class, 'crt_id', 'office_id');
    }
    public function coordinators()
    {
        return $this->hasMany(Coordinator::class, 'crt_training_id');
    }
    public function resourcePersons()
    {
        return $this->hasMany(ResourcePerson::class, 'crt_training_id');
    }
    public function officeOrderDocument()
    {
        return $this->hasOne(OfficeOrderUpload::class, 'training_id');
    }
    public function officeOrder()
    {
        return $this->hasOne(OfficeOrder::class, 'training_id');
    }
    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }
    public function state()
    {
        return $this->belongsTo(States::class);
    }

    public function trainingSessions()
    {
        return $this->hasMany(TrainingSession::class, 'crt_id');
    }

    public function modeOfTraining()
    {
        return $this->belongsTo(ModeTrainging::class);
    }
    public function resoursePerson()
    {
        return $this->hasMany(ResourcePerson::class, 'crt_training_id');
    }

    public function attendanceUpload()
    {
        return $this->hasOne(AttendanceUpload::class, 'training_id');
    }
    public function curriculum()
    {
        return $this->hasOne(TrainingCurriculum::class, 'crt_id');
    }

    public function groupphoto()
    {
        return $this->hasOne(TrainingGroupPhoto::class, 'training_id');
    }
    public function marks()
    {
        return $this->hasOne(MarksUploadModel::class, 'crtid');
    }
    public function estimate()
    {
        return $this->hasOne(TrainingEstimate::class, 'training_id');
    }

    public function workOrders()
    {
        return $this->belongsToMany(
            WorkOrder::class,
            'work_order_training',
            'training_id',
            'work_order_id'
        );
    }
}
