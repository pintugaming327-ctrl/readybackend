<?php

namespace App\Models;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

/**
 * Class Course
 *
 * @package App
 * @property string $title
 * @property string $slug
 * @property text $description
 * @property decimal $price
 * @property string $course_image
 * @property string $start_date
 * @property tinyInteger $published
 */
class Course extends Model
{
    use SoftDeletes;

    protected $fillable = ['category_id','track_id', 'sub_cat_id', 'difficulty_id', 'course_type_id', 'moodle_course_ref_id', 'title', 'slug', 'short_name', 'description', 'price', 'course_image','course_video', 'start_date', 'published', 'free', 'course_enrollment_type_id','featured', 'trending', 'popular', 'meta_title', 'meta_description', 'meta_keywords',
        'course_id',
        'course_license_id',
        'course_ip',
        'course_status',
        'course_version',
        'course_schema',
        'course_filename',
        'file_size',
        'uploaded_bytes',
        'uploaded_time',
        'course_mode',
        'coursecode',
        'course_path',
        'scorm_course',
        'statuss',
        'created_by',
        'course_mod_type',
        'igot_course_url',
    ];

    protected $appends = ['image'];


    protected static function boot()
    {
        parent::boot();
        if (auth()->check()) {
            if (auth()->user()->hasRole('teacher')) {
                static::addGlobalScope('filter', function (Builder $builder) {
                    $builder->whereHas('teachers', function ($q) {
                        $q->where('course_user.user_id', '=', auth()->user()->id);
                    });
                });
            }
        }

        static::deleting(function ($course) { // before delete() method call this
            if ($course->isForceDeleting()) {
                if (File::exists(public_path('/storage/uploads/' . $course->course_image))) {
                    File::delete(public_path('/storage/uploads/' . $course->course_image));
                    File::delete(public_path('/storage/uploads/thumb/' . $course->course_image));
                }
            }
        });


    }

    public function students2()
    {
        return $this->belongsToMany(User::class, 'course_student');
    }

    public function ratingCourse()
    {
        return $this->morphMany(Review::class,'reviews','reviewable_type','reviewable_id');
    }

    public function difficultyCourse()
    {
        return $this->hasOne(Cdiff::class,'id','difficulty_id');
    }

    public function userCertificates()
    {
        return $this->hasOne(Certificate::class);
    }
    
    public function categoryCourse()
    {
        return $this->hasOne(Category::class,'id','category_id');
    }

    public function getImageAttribute()
    {
        if ($this->course_image != null) {
            return url('storage/uploads/'.$this->course_image);
        }
        return NULL;
    }

    public function getPriceAttribute()
    {
        if (($this->attributes['price'] == null)) {
            return round(0.00);
        }
        return $this->attributes['price'];
    }

    /**
     * Set attribute to money format
     * @param $input
     */
    public function setPriceAttribute($input)
    {
        $this->attributes['price'] = $input ? $input : null;
    }

    /**
     * Set attribute to date format
     * @param $input
     */
    public function setStartDateAttribute($input)
    {
        if ($input != null && $input != '') {
            
            $cdate = date("Y-m-d", strtotime($input));
            $this->attributes['start_date'] = Carbon::createFromFormat(config('app.date_format'), $cdate)->format('Y-m-d');
        } else {
            $this->attributes['start_date'] = null;
        }
    }

    /**
     * Get attribute from date format
     * @param $input
     *
     * @return string
     */
    public function getStartDateAttribute($input)
    {
        $zeroDate = str_replace(['Y', 'm', 'd'], ['0000', '00', '00'], config('app.date_format'));

        if ($input != $zeroDate && $input != null) {
            return Carbon::createFromFormat('Y-m-d', $input)->format(config('app.date_format'));
        } else {
            return '';
        }
    }

    public function teachers()
    {
        return $this->belongsToMany(User::class, 'course_user')->withPivot('user_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'course_student')->groupBy('course_student.user_id')->withTimestamps()->withPivot(['rating']);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('position');
    }

    public function publishedLessons()
    {
        return $this->hasMany(Lesson::class)->where('published', 1);
    }

     
     public function difficulty()
    {
        return $this->hasMany(Cdiff::class);
    }
    
    public function scopeOfTeacher($query)
    {
        if (!Auth::user()->isAdmin()) {
            return $query->whereHas('teachers', function ($q) {
                $q->where('user_id', Auth::user()->id);
            });
        }
        return $query;
    }

    public function getTrimmedNameAttribute(){
        if( strlen(strip_tags($this->title,null)) > 58){
            return substr(strip_tags(ucwords($this->title)), 0, 61).'...';
        }else {
            return strip_tags(ucwords($this->title));
        }
    }

    public function getRatingAttribute()
    {
        return $this->reviews->avg('rating');
    }

    public function orderItem()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(SubCategories::class,'sub_cat_id');
    }
    
    public function track()
    {
        return $this->belongsTo(Track::class);
    }

    public function tests()
    {
        return $this->hasMany('App\Models\Test');
    }

    public function courseTimeline()
    {
        return $this->hasMany(CourseTimeline::class);
    }

    public function getIsAddedToCart(){
        if(auth()->check() && (auth()->user()->hasRole('student')) && (\Cart::session(auth()->user()->id)->get( $this->id))){
            return true;
        }
        return false;
    }


    public function reviews()
    {
        return $this->morphMany('App\Models\Review', 'reviewable')->orderBy('id','desc');
    }

    
    public function progress()
    {
        $completed_lessons = \Auth::user()->chapters()->where('course_id', $this->id)->where('c_status', '1')->get()->pluck('model_id')->toArray();
       
        if (count($completed_lessons) > 0) {
            //if(count($completed_lessons)>1){
                $this->courseTimeline->load('model');
                $total_lessons = $this->courseTimeline->filter(function ($value){
                    return !empty($value->model) && $value->model->published == 1;
                });
                return intval(count($completed_lessons) / $total_lessons->count() * 100);
            //}
            //else
            //{
                //return 100;
            //}
            
        } else {
            return 0;
        }
    }

    public function isUserCertified()
    {
        $status = false;
        $certified = auth()->user()->certificates()->where('course_id', '=', $this->id)->first();
        if ($certified != null) {
            $status = true;
        }
        return $status;
    }

    public function item()
    {
        return $this->morphMany(OrderItem::class, 'item');
    }

    public function bundles()
    {
        return $this->belongsToMany(Bundle::class, 'bundle_courses');
    }

    public function chapterCount() 
    {
        $timeline = $this->courseTimeline->where('model_type', 'App\Models\Lesson');
        $chapters = 0;
        //dd($timeline);
        foreach ($timeline as $item) {
            //$item->model->published == 1
            if ($item->model->published == 1) {
                $chapters++;
            }
        }
        return $chapters;
    }

    

    

    public function mediaVideo()
    {
        $types = ['youtube', 'vimeo', 'upload', 'embed'];
        return $this->morphOne(Media::class, 'model')
            ->whereIn('type', $types);

    }



}
