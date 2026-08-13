<?php

namespace App\Models\Auth;


use App\Models\Traits\Uuid;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use App\Models\Auth\Traits\Scope\UserScope;
use App\Models\Auth\Traits\Method\UserMethod;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Auth\Traits\SendUserPasswordReset;
use App\Models\Auth\Traits\Attribute\UserAttribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Auth\Traits\Relationship\UserRelationship;
use DB;


/**
 * Class InternshiipUser.
 */
class InternshipUser extends Authenticatable 
{
    use HasRoles,
        Notifiable,
        SendUserPasswordReset,
        SoftDeletes,
        UserAttribute,
        UserMethod,
        UserRelationship,
        UserScope,
        Uuid,
       HasApiTokens;

    protected $table = 'internship_users';

    protected $guarded = ['id'];
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'fname',
        'active',
        'email',
        'email_otp',
        'mobile',
        'mobile_otp',
        'arn_no',
        'city',
        'gender',
        'password',
        'created_on',
        'updated_on',
        'dob',
        'father_name',
		'mother_name',
        'state_id',
        'dist_id',
		'adress',
        'pin',
        'session',
        's_year',
        'statement_purpose',
        'photo',
        'sign',
        'project',
        'education_pattern',
        'institute_category',
        'institute_name',
        'institute_adress',
        'institue_telephone',
        'institute_email',
        'bank_ac_no',
        'bank_name',
        'ifsc_code',
        'branch_name',
        'bank_name',
        'deleted_at',
		'bank_details_flag',
		'status',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = ['password'];


    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'active' => 'boolean',
    ];




}
