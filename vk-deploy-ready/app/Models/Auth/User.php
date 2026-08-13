<?php

namespace App\Models\Auth;

use App\Models\Bundle;
use App\Models\Certificate;
use App\Models\ChapterStudent;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Media;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Traits\Uuid;
use App\Models\VideoProgress;
use Illuminate\Support\Collection;
use App\Models\Locations;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use App\Models\Auth\Traits\Scope\UserScope;
use App\Models\Auth\Traits\Method\UserMethod;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Auth\Traits\SendUserPasswordReset;
use App\Models\Auth\Traits\Attribute\UserAttribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Auth\Traits\Relationship\UserRelationship;
use App\Models\DigitalUserDetails;
use Laravel\Sanctum\HasApiTokens;
use DB;


/**
 * Class User.
 */
class User extends Authenticatable
{
    use HasRoles,
        Notifiable,
        SendUserPasswordReset,
        SoftDeletes,
        UserAttribute,
        UserMethod,
        UserRelationship,
        UserScope,
         HasApiTokens,
        Uuid;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'name_hindi',
        'is_admin',
        'emp_code',
        'email',
        'dob',
        'phone',
        'gender',
        'address',
        'city',
        'city_hindi',
        'pincode',
        'state',
        'country',
        'avatar_type',
        'avatar_location',
        'emp_code',
        'password',
        'is_admin',
        'registration_type',
        'password_changed_at',
        'active',
        'confirmation_code',
        'confirmed',
        'timezone',
        'last_login_at',
        'last_login_ip',
        'session_id',
        'c_password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * @var array
     */
    protected $dates = ['last_login_at', 'deleted_at'];

    /**
     * The dynamic attributes from mutators that should be returned with the user object.
     * @var array
     */
    protected $appends = ['full_name', 'image'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'active' => 'boolean',
        'confirmed' => 'boolean',
    ];

    public function userItems()
    {
        return $this->hasManyThrough(OrderItem::class, Order::class);
    }

    public function lessons()
    {
        return $this->belongsToMany(Lesson::class, 'lesson_student');
    }

    public function chapters()
    {
        return $this->hasMany(ChapterStudent::class, 'user_id');
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_user');
    }

    public function bundles()
    {
        return $this->hasMany(Bundle::class);
    }


    public function crts()
    {
        return $this->hasMany(Crt::class);
    }

    public function getImageAttribute()
    {
        return $this->picture;
    }

    public function getCmiStudentNameAttribute()
    {
        return $this->last_name . "," . $this->first_name;
    }

    //Calc Watch Time
    public function getWatchTime()
    {
        $watch_time = VideoProgress::where('user_id', '=', $this->id)->sum('progress');
        return $watch_time;
    }

    //Check Participation Percentage
    public function getParticipationPercentage()
    {
        $videos = Media::featured()->where('status', '!=', 0)->get();
        $count = $videos->count();
        $total_percentage = 0;
        if ($count > 0) {
            foreach ($videos as $video) {
                $total_percentage = $total_percentage + $video->getProgressPercentage($this->id);
            }
            $percentage = $total_percentage / $count;
        } else {
            $percentage = 0;
        }
        return round($percentage, 2);
    }

    //Get Certificates
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function pendingOrders()
    {
        $orders = Order::where('status', '=', 0)
            ->where('user_id', '=', $this->id)
            ->get();

        return $orders;
    }

    public function purchasedCourses()
    {
        $orders = Order::where('status', '=', 1)
            ->where('user_id', '=', $this->id)
            ->pluck('id');
        $courses_id = OrderItem::whereIn('order_id', $orders)
            ->where('item_type', '=', "App\Models\Course")
            ->pluck('item_id');
        $courses = Course::whereIn('id', $courses_id)
            ->get();
        return $courses;
    }

    public function purchasedCoursesFilter($course_year)
    {
        $orders = Order::where('status', '=', 1)
            ->where('user_id', '=', $this->id)
            ->pluck('id');
        $courses_id = OrderItem::whereIn('order_id', $orders)
            ->where('item_type', '=', "App\Models\Course")
            ->pluck('item_id');
        $courses = Course::whereIn('id', $courses_id)->whereYear('created_at', $course_year)
            ->get();
        return $courses;
    }

    public function CompletedCourses()
    {
        $orders = Order::where('status', '=', 1)
            ->where('user_id', '=', $this->id)
            ->pluck('id');
        $courses_id = OrderItem::whereIn('order_id', $orders)
            ->where('item_type', '=', "App\Models\Course")
            ->pluck('item_id');
        $courses_ids = ChapterStudent::where('user_id', '=', $this->id)
            ->whereIn('course_id', $courses_id)
            ->pluck('course_id');
        $courses = Course::whereIn('id', $courses_ids)
            ->get();
        return $courses;
    }

    public function purchasedBundles()
    {
        $orders = Order::where('status', '=', 1)
            ->where('user_id', '=', $this->id)
            ->pluck('id');
        $bundles_id = OrderItem::whereIn('order_id', $orders)
            ->where('item_type', '=', "App\Models\Bundle")
            ->pluck('item_id');
        $bundles = Bundle::whereIn('id', $bundles_id)
            ->get();

        return $bundles;
    }


    public function purchases()
    {
        $orders = Order::where('status', '=', 1)
            ->where('user_id', '=', $this->id)
            ->pluck('id');
        $courses_id = OrderItem::whereIn('order_id', $orders)
            ->pluck('item_id');
        $purchases = Course::where('published', '=', 1)
            ->whereIn('id', $courses_id)
            ->get();
        return $purchases;
    }

    /**
     * Rishabh - 25/04/2022
     */
    public function userDetails()
    {
        return $this->hasOne(\App\Models\Auth\UserDetails::class);
    }


    public function officeLocation()
    {
        return $this->hasOneThrough(Locations::class, UserDetails::class, 'user_id', 'id', 'id', 'office_id');
    }

    public function reportingManager()
    {
        return $this->hasManyThrough(User::class, UserDetails::class, 'user_id', 'emp_code', null, 'reportingmanager_id');
    }

    public function subordinates()
    {
        return $this->belongsToMany(User::class, 'user_details', 'reportingmanager_id', 'user_id', 'emp_code');
    }
    public function allRoles()
    {
        return $this->hasMany(\App\Models\EmpUserFunction::class, 'empcode', 'emp_code');
    }
    public function divisions()
    {
        return $this->belongsToMany(\App\Models\OrganizationDepartments::class, \App\Models\OrganizationDepartmentsUser::class);
    }
    /**
     * end
     */
    public function designation()
    {
        return $this->belongsToMany(\App\Models\Designations::class, \App\Models\Userdetail::class, relatedPivotKey: "designation_id")->latest();
    }
    public function userAttendance()
    {
        return $this->belongsToMany(Attendance::class,AttendancesHistory::class);
    }
   
    public function mastermail(){
        return $this->hasOne(TrainingOfficeOrderMasterMail::class,'emp_code');
    }

    public function userDigital()
    {
        return $this->hasOne(DigitalUserDetails::class, 'empcode', 'emp_code');
    }


    public function reimbursements()
    {
        return $this->hasMany(Reimbursement::class, 'user_emp_code', 'emp_code');
    }
}
