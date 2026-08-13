<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Bundle;
use App\Models\Category;
use App\Models\Course;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\TestsResult;
use Stripe\Stripe;
use Stripe\Charge;
use Stripe\Customer;
use Cart;
use Auth;
use App\Models\Departments;
use App\Models\Ministry;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Input;
use Carbon\Carbon;
use DB;
use App\Models\SettingManage;
use App\Models\Auth\User;
use App\Models\Crttraining;
use App\Models\Lesson;
use App\Models\Track;
use App\Models\Designations;
use App\Aicc\Models\AiccHacpSession;
use App\Models\GuestUserLogin;
use Mail;

class CoursesController extends Controller
{

    private $path;

    public function __construct()
    {
        $path = 'frontend';
        if (session()->has('display_type')) {
            if (session('display_type') == 'rtl') {
                $path = 'frontend-rtl';
            } else {
                $path = 'frontend';
            }
        } else if (config('app.display_type') == 'rtl') {
            $path = 'frontend-rtl';
        }
        $this->path = $path;
    }

    public function all()
    {

        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            //$request->session()->put('department_id', $department_id);
            session(['department_id' => $department_id]);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }


        if (request('type') == 'cG9wdWxhcg==') {
            $courses = Course::withoutGlobalScope('filter')
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->where('course_department.department_id', $department_id)
                ->where('courses.published', 1)->where('popular', '=', 1)
                ->orderBy('courses.title')->groupBy('courses.id')->paginate(10);

            $coursescountt = Course::withoutGlobalScope('filter')
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->where('course_department.department_id', $department_id)
                ->where('courses.published', 1)->where('popular', '=', 1)
                ->orderBy('courses.title')->groupBy('courses.id')->get();
            $coursescountt = count($coursescountt);
        } else if (request('type') == 'dHJlbmRpbmc=') {
            $courses = Course::withoutGlobalScope('filter')
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->where('course_department.department_id', $department_id)
                ->where('courses.published', 1)->where('trending', '=', 1)->orderBy('courses.title')->groupBy('courses.id')->paginate(9)->onEachSide(1);

            $coursescountt = Course::withoutGlobalScope('filter')
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)

                ->where('course_department.department_id', $department_id)
                ->where('courses.published', 1)->where('trending', '=', 1)->orderBy('courses.title')->groupBy('courses.id')->get();
            $coursescountt = count($coursescountt);
        } else if (request('type') == 'ZmVhdHVyZWQ=') {
            $courses = Course::withoutGlobalScope('filter')
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)

                ->where('course_department.department_id', $department_id)
                ->where('courses.published', 1)->where('featured', '=', 1)->orderBy('courses.title')->groupBy('courses.id')->paginate(9)->onEachSide(1);
            $coursescountt = Course::withoutGlobalScope('filter')
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)

                ->where('course_department.department_id', $department_id)
                ->where('courses.published', 1)->where('featured', '=', 1)->orderBy('courses.title')->groupBy('courses.id')->get();
            $coursescountt = count($coursescountt);
        } else if (request('type') == 'Z29vZA==') {
            $courses = Course::withoutGlobalScope('filter')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('reviews', 'courses.id', '=', 'reviews.reviewable_id')
                ->where('course_department.department_id', $department_id)->where('reviews.rating', '=', 1)->where('courses.published', 1)->orderBy('courses.title')->groupBy('courses.id')->paginate(9)->onEachSide(1);

            $coursescountt = Course::withoutGlobalScope('filter')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('reviews', 'courses.id', '=', 'reviews.reviewable_id')
                ->where('course_department.department_id', $department_id)->where('reviews.rating', '=', 1)->where('courses.published', 1)->orderBy('courses.title')->groupBy('courses.id')->get();
            $coursescountt = count($coursescountt);
        } else if (request('type') == 'YXZlcmFnZQ==') {
            $courses = Course::withoutGlobalScope('filter')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('reviews', 'courses.id', '=', 'reviews.reviewable_id')
                ->where('course_department.department_id', $department_id)->where('reviews.rating', '=', 2)->where('courses.published', 1)->orderBy('courses.title')->groupBy('courses.id')->paginate(9)->onEachSide(1);

            $coursescountt =  Course::withoutGlobalScope('filter')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('reviews', 'courses.id', '=', 'reviews.reviewable_id')
                ->where('course_department.department_id', $department_id)->where('reviews.rating', '=', 2)->where('courses.published', 1)->orderBy('courses.title')->groupBy('courses.id')->get();
            $coursescountt = count($coursescountt);
        } else if (request('type') == 'Y2xhc3NpYw==') {
            $courses = Course::withoutGlobalScope('filter')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('reviews', 'courses.id', '=', 'reviews.reviewable_id')
                ->where('course_department.department_id', $department_id)->where('reviews.rating', '=', 3)->where('courses.published', 1)->orderBy('courses.title')->groupBy('courses.id')->paginate(9)->onEachSide(1);

            $coursescountt = Course::withoutGlobalScope('filter')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('reviews', 'courses.id', '=', 'reviews.reviewable_id')
                ->where('course_department.department_id', $department_id)->where('reviews.rating', '=', 3)->where('courses.published', 1)->orderBy('courses.title')->groupBy('courses.id')->get();
            $coursescountt = count($coursescountt);
        } else if (request('type') == 'YmVzdA==') {
            $courses = Course::withoutGlobalScope('filter')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('reviews', 'courses.id', '=', 'reviews.reviewable_id')
                ->where('course_department.department_id', $department_id)->where('reviews.rating', '=', 4)->where('courses.published', 1)->orderBy('courses.title')->groupBy('courses.id')->paginate(9)->onEachSide(1);

            $coursescountt = Course::withoutGlobalScope('filter')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('reviews', 'courses.id', '=', 'reviews.reviewable_id')
                ->where('course_department.department_id', $department_id)->where('reviews.rating', '=', 4)->where('courses.published', 1)->orderBy('courses.title')->groupBy('courses.id')->get();
            $coursescountt = count($coursescountt);
        } else if (request('type') == 'cGVyZmVjdA==') {
            $courses = Course::withoutGlobalScope('filter')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('reviews', 'courses.id', '=', 'reviews.reviewable_id')
                ->where('course_department.department_id', $department_id)->where('reviews.rating', '=', 5)->where('courses.published', 1)->orderBy('courses.title')->groupBy('courses.id')->paginate(9)->onEachSide(1);

            $coursescountt = Course::withoutGlobalScope('filter')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('reviews', 'courses.id', '=', 'reviews.reviewable_id')
                ->where('course_department.department_id', $department_id)->where('reviews.rating', '=', 5)->where('courses.published', 1)->orderBy('courses.title')->groupBy('courses.id')->get();
            $coursescountt = count($coursescountt);
        } else {


            $courses = Course::withoutGlobalScope('filter')
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->where('course_department.department_id', $department_id)->where('courses.published', 1)->orderBy('courses.title')->paginate(10)->onEachSide(1);

            $coursescountt = Course::withoutGlobalScope('filter')
                ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                ->join('tracks', 'tracks.id', 'courses.track_id')->where('tracks.published', 1)->where('tracks.status', '=', 1)
                ->where('course_department.department_id', $department_id)->where('courses.published', 1)->orderBy('courses.title')->groupBy('courses.id')->get();
            $coursescountt = count($coursescountt);
        }

        $purchased_courses = NULL;
        $purchased_bundles = NULL;
        //$categories = Category::
        //join('department_categories', 'categories.id', '=', 'department_categories.cat_id')
        //->where('department_categories.department_id',$department_id)
        //->get();
        $categories = Category::where('status', '=', 1)->get();
        if (\Auth::check()) {
            $purchased_courses = Course::withoutGlobalScope('filter')->whereHas('students', function ($query) {
                $query->where('id', \Auth::id());
            })
                ->with('lessons')
                ->orderBy('id', 'desc')
                ->get();
        }
        $featured_courses = Course::withoutGlobalScope('filter')
            ->join('course_department', 'courses.id', '=', 'course_department.course_id')
            ->where('course_department.department_id', $department_id)->where('published', '=', 1)
            ->where('featured', '=', 1)->take(8)->get();

        $coursescount = Course::count();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $tracks = DB::table('tracks')->where('department_id', '=', $department_id)->where('status', '=', 1)->where('published', 1)->get();
        $designation = Designations::where('status', 1)->where('department_id', '=', $department_id)->get();
        $coursetype = DB::table('course_type')->where('status', '=', 1)->get();
        $coursedifficulty = DB::table('course_difficulty')->where('status', '=', 1)->get();

        $rating = DB::table('reviews')
            ->select('reviewable_id', DB::raw('AVG(rating) as rating'))
            ->groupBy('reviewable_id')->get();
        $level = DB::table('course_difficulty')
            ->select('id', 'name')
            ->get();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();
        $cat = "";
        //return $currentcoursecount = count($courses);

        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();

        return view($this->path . '.courses.index', compact('guestUserIPaddress', 'coursedifficulty', 'courses', 'purchased_courses', 'recent_news', 'featured_courses', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'logo', 'coursescount', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'executivebrifing', 'tracks', 'rating', 'designation', 'coursetype', 'level', 'coursescountt', 'lastupdateddate', 'visitor', 'cat'));
    }


    public function show($course_slug)
    {

        $is_reviewed = false;
        $purchased_course = false;
        $completed_lessons = array();
        $completedLessons_modelId = array();
        $lessons_completed_status = array();
        $aicc_lesson_complated_status = array();
        $user = auth()->user();
        $course = Course::withoutGlobalScope('filter')
            ->withCount(['students', 'reviews', 'courseTimeline'])
            ->with(['reviews.user', 'difficultyCourse', 'courseTimeline' => function ($query) {
                $query->whereHasMorph('model', [\App\Models\Lesson::class, \App\Models\Test::class], function ($query) {
                    $query->where('published', 1);
                });
            }])->where('slug', $course_slug)->with('publishedLessons')->first();


        // get review 
        $reviews = $course?->reviews?->groupBy('rating');
        $course_rating = 0;
        $total_ratings = 0;
        if ($course->reviews->count() > 0) {
            $course_rating = $course->reviews->avg('rating');
            $total_ratings = $course->reviews()->where('rating', '!=', "")->get()->count();
        }

        // test of the course
        $tests = $course->courseTimeline->filter(function ($value, $key) {
            return $value->model_type == 'App\Models\Test';
        })->pluck('model.id');

        // All lessons of particular course
        $lessons = $course->courseTimeline->filter(function ($value, $key) {
            return $value->model_type == 'App\Models\Lesson';
        })->pluck('model.id');

        ///  Related course
        $relatedCourse = Course::join('categories', 'courses.category_id', '=', 'categories.id')
            ->join('sub_categories', 'courses.sub_cat_id', '=', 'sub_categories.id')
            ->select('courses.id', 'courses.title', 'courses.description', 'courses.course_image', 'courses.slug', 'categories.name', 'sub_categories.name as subname')
            ->whereNotIn('courses.id', [$course->id])
            ->where('published', '1')
            ->where('courses.category_id', $course->category->id)
            ->get();

        // continue course 
        $continue_course = $course->courseTimeline()->orderby('sequence', 'asc')->first();

        // check user auth
        if (auth()->check()) {

            $allotedcourses = Course::Join('order_items', 'order_items.item_id', '=', 'courses.id')
                ->Join('orders', 'order_items.order_id', '=', 'orders.id')
                ->select('order_items.expiry_date as completion_date')
                ->where('courses.id', $course->id)
                ->where('orders.user_id', auth()->user()->id)
                ->groupBy('courses.id')
                ->first();

            $currentDate = date('Y-m-d');
            $enrolled_courses = $user->userItems()->where('orders.status', 1)->whereDate('order_items.expiry_date', '>=', $currentDate/*'2021-01-01'*/)->distinct()->pluck('item_id')->toArray();
            $completed_courses = DB::table('certificates')->where('user_id', $user->id)->whereIn('course_id', $enrolled_courses)->pluck('course_id')->toArray();

            //  Complated course 
            $completed_lessons = DB::table('chapter_students')
                ->join('course_timeline', function ($query) {
                    $query->on('course_timeline.model_id', 'chapter_students.model_id');
                    $query->on('chapter_students.course_id', 'course_timeline.course_id');
                    // $query->On(function ($query2) {
                    //   $query2->on('chapter_students.model_type', '=', 'course_timeline.model_type');
                    // $query2->orOn('course_timeline.model_id', 'chapter_students.model_id');
                    //});
                })
                //->select('*', DB::raw('count(*) as total'))
                ->select('*')
                ->where('course_timeline.practicetype', '1')
                ->where('chapter_students.user_id', $user->id)
                //->where('chapter_students.c_status', 1)
                ->whereIn('chapter_students.course_id', $enrolled_courses)
                //->groupBy('chapter_students.course_id')
                ->get();
            //->keyBy('course_id');
            // ->toArray();

            $completedLessons_modelId = $completed_lessons->pluck('model_id')->toArray();

            $continue_course  = $course->courseTimeline->sortBy('sequence')->whereNotIn('model_id', $completedLessons_modelId)->first();
            $completed_lessons = $completed_lessons->pluck('course_id')->toArray();

            //  total lesson 
            $totalLessonCount = DB::query()->select('*', DB::raw('count(*) as total'))->fromSub(function ($queryF) use ($enrolled_courses) {
                $queryF->from('course_timeline')
                    ->leftjoin('lessons', function ($query) {
                        $query->on('lessons.id', 'course_timeline.model_id');
                        $query->where('course_timeline.model_type', 'App\\Models\\Lesson');
                    })
                    ->leftjoin('tests', function ($query) {
                        $query->on('tests.id', 'course_timeline.model_id');
                        $query->where('course_timeline.model_type', 'App\\Models\\Test');
                    })
                    ->select('course_timeline.course_id', 'course_timeline.course_id as courseId', 'lessons.published as lessonStatus', 'tests.published as testStatus')
                    ->whereIn('course_timeline.course_id', $enrolled_courses)
                    ->where('practicetype', 1)
                    ->having('lessonStatus', 1)
                    ->orHaving('testStatus', 1);
            }, 'table')
                ->groupBy('table.course_id')
                ->get()
                ->keyBy('courseId')
                ->toArray();

            // reviewed by user
            if (auth()->check() && $course->reviews->where('user_id', auth()->user()->id)) {
                $is_reviewed = true;
            }
            $purchased_course = $course->students()->where('user_id', Auth::id())->count() > 0;

            /// Scorm lesson test score and status 
            $lessons_completed_status = DB::table('chapter_students')
                ->join('lessons', 'chapter_students.model_id', '=', 'lessons.id')
                ->join('content', 'content.lessons_ID', '=', 'lessons.lessoncode')
                ->join('scorm_data_2004', 'scorm_data_2004.content_ID', '=', 'content.id')
                ->select('scorm_data_2004.score as score', 'lessons.id', 'chapter_students.c_status', 'lessons.scrom_test')
                ->where('chapter_students.course_id', $course->id)
                ->whereIn('chapter_students.model_id', $lessons)
                ->where('chapter_students.user_id', auth()->user()->id)
                ->where('scorm_data_2004.users_LOGIN', auth()->user()->id)
                // ->where('scorm_data_2004.completion_status', 'completed')
                ->get()->keyBy('id');

            /// Aicc lesson test score  

            $aicc_lesson_complated_status = AiccHacpSession::select(
                'chapter_students.user_id',
                'aicc_hacp_sessions.user_id as aicc_user_id',
                'aicc_hacp_sessions.score',
                'lessons.id',
                'chapter_students.c_status',
                'lessons.scrom_test',
                'lessons.course_id',
                'aicc_hacp_sessions.lesson_status'
            )
                ->join('lessons', 'lessons.id', '=', 'aicc_hacp_sessions.lesson_id')
                ->join('chapter_students', function ($join) {
                    $join->on('chapter_students.model_id', '=', 'aicc_hacp_sessions.lesson_id')
                        ->on('chapter_students.user_id', '=', 'aicc_hacp_sessions.user_id');
                })
                ->where('lessons.course_id', $course->id)
                ->where('aicc_hacp_sessions.user_id', '=', auth()->user()->id)
                ->get()
                ->keyBy('id');
            // ->toSql();


        }


        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();
        return view($this->path . '.courses.course', compact('guestUserIPaddress', 'course', 'reviews', 'purchased_course', 'course_rating', 'completed_lessons', 'total_ratings', 'is_reviewed', 'lessons', 'continue_course',  'relatedCourse', 'completedLessons_modelId', 'lessons_completed_status', 'aicc_lesson_complated_status'));
    }



    /*
    public function show($course_slug)
    {
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = auth()->user()->userDetails;

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departments->ministry_id;
            $department_id = $departments->id;
            $logo = $departments->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            session()->put('department_id', $department_id);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }


        $continue_course = NULL;
        // DB::enableQueryLog();
        $course = Course::withoutGlobalScope('filter')
        ->withCount(['students', 'reviews','courseTimeline'])
        ->with(['reviews.user', 'difficultyCourse','courseTimeline' => function($query){
            $query->whereHasMorph('model', [\App\Models\Lesson::class,\App\Models\Test::class] ,function ($query) {
                $query->where('published', 1);
            });
        }])->where('slug', $course_slug)->with('publishedLessons')->first();
        
        // $course->course_timeline_count = $course->courseTimeline->count();
        
        $reviews = $course->reviews->groupBy('rating');

        $tests = $course->courseTimeline->filter(function ($value, $key) {
            return $value->model_type == 'App\Models\Test';
        })->pluck('model.id');

        $lessons = $course->courseTimeline->filter(function ($value, $key) {
            return $value->model_type == 'App\Models\Lesson';
        })->pluck('model.id');

        if(auth()->check())
        {
            $tests_completed_status = DB::table('tests')
            ->join('tests_results', 'tests_results.test_id', '=', 'tests.id')
            ->leftJoin('chapter_students', 'chapter_students.model_id', 'tests.id')
            ->where('chapter_students.model_type', 'App\Models\Test')
            ->where('tests.course_id', $course->id)
            ->where('tests_results.user_id', Auth::user()->id)
            ->select('tests_results.test_result', 'tests.test_score', 'tests.id', 'chapter_students.c_status')
            ->get()->keyBy('id');

        $lessons_completed_status = DB::table('chapter_students')
            ->join('lessons', 'chapter_students.model_id', '=', 'lessons.id')
            ->join('content', 'content.lessons_ID', '=', 'lessons.lessoncode')
            ->join('scorm_data_2004', 'scorm_data_2004.content_ID', '=', 'content.id')
            ->select('scorm_data_2004.score as score', 'lessons.id', 'chapter_students.c_status', 'lessons.scrom_test')
            ->where('chapter_students.course_id', $course->id)
                ->whereIn('chapter_students.model_id', $lessons)
                ->where('chapter_students.user_id', auth()->user()->id)
                ->where('scorm_data_2004.users_LOGIN', auth()->user()->id)
                // ->where('scorm_data_2004.completion_status', 'completed')
                ->get()->keyBy('id');

        // $aicc_lessons_completed_status = DB::table('aicc_hacp_sessions')->join('chapter_students',aicc_hacp_sessions)
        }

        // dd($tests,$tests_completed_status,$lessons,$lessons_completed_status,DB::getQueryLog());

        // $tests_status = 
        // dd($course->courseTimeline,$reviews,DB::getQueryLog());
        if ($course != "") {

            if (Auth::check()) {
                $allotedcourses = Course::Join('order_items', 'order_items.item_id', '=', 'courses.id')
                ->Join('orders', 'order_items.order_id', '=', 'orders.id')
                ->select('order_items.expiry_date as completion_date')
                ->where('courses.id', $course->id)
                    ->where('orders.user_id', auth()->user()->id)
                    ->groupBy('courses.id')
                    ->first();
                $allotedcoursecount = isset($allotedcourses);
                //dd(count($allotedcourses));        
            } else {
                /*$allotedcourses = Course::Join('order_items', 'order_items.item_id', '=', 'courses.id')
								->Join('orders', 'order_items.order_id', '=', 'orders.id')
							->select('order_items.expiry_date as completion_date')
                            ->where('courses.id', $course->id)
							->groupBy('courses.id')
                            ->get(); *
                $allotedcoursecount = "0";
            }


            //$allotedcoursecount=count($allotedcourses);   
            if ($allotedcoursecount) {

                $coursid = $course->id;

                $subcourse = Course::rightjoin('categories', 'courses.category_id', '=', 'categories.id')
                ->leftjoin('sub_categories', 'courses.sub_cat_id', '=', 'sub_categories.id')
                ->select('courses.id', 'courses.title', 'courses.description', 'courses.course_image', 'courses.slug', 'categories.name', 'sub_categories.name as subname')
                ->whereNotIn('courses.id', [$coursid])
                    ->where('published', '1')
                    ->where('courses.category_id', $course->category->id)
                    ->get();

                $completed_lessons = "";
                $is_reviewed = false;
                if (auth()->check() && $course->reviews->where('user_id',auth()->user()->id)) {
                    $is_reviewed = true;
                }

                if (\Auth::check()) {

                    $completed_lessons = \Auth::user()->chapters()->where('course_id', $course->id)->get()->pluck('model_id')->toArray();
                    $continue_course  = $course->courseTimeline->sortBy('sequence')->whereNotIn('model_id', $completed_lessons)->first();
                    if ($continue_course == null) {
                        $continue_course = $course->courseTimeline()->orderby('sequence', 'asc')->first();
                    }
                }
                $purchased_course = true;
                return view($this->path . '.courses.course', compact('course', 'reviews', 'lessons_completed_status', 'tests_completed_status', 'purchased_course', 'completed_lessons', 'is_reviewed', 'continue_course', 'ministry', 'departments', 'allministry', 'alldepartments', 'logo', 'subcourse'));
            } else {

                $subcourse = Course::join('categories', 'courses.category_id', '=', 'categories.id')
                ->join('sub_categories', 'courses.sub_cat_id', '=', 'sub_categories.id')
                ->select('courses.id', 'courses.title', 'courses.description', 'courses.course_image', 'courses.slug', 'categories.name', 'sub_categories.name as subname')
                ->whereNotIn('courses.id', [$course->id])
                    //->whereNotIn('courses.id', [$coursid])
                    ->where('published', '1')
                    ->where('courses.category_id', $course->category->id)
                    ->get();
                //dd($subcourse);

                $purchased_course = \Auth::check() && $course->students()->where('user_id', \Auth::id())->count() > 0;
                if (($course->published == 0) && ($purchased_course == false)) {
                    abort(404);
                }
                $course_rating = 0;
                $total_ratings = 0;
                $completed_lessons = "";
                $is_reviewed = false;
                if (auth()->check() && $course->reviews()->where('user_id', '=', auth()->user()->id)->first()) {
                    $is_reviewed = true;
                }
                if ($course->reviews->count() > 0) {
                    $course_rating = $course->reviews->avg('rating');
                    $total_ratings = $course->reviews()->where('rating', '!=', "")->get()->count();
                }
                $lessons = $course->courseTimeline()->orderby('sequence', 'asc')->get();

                if (\Auth::check()) {

                    $completed_lessons = \Auth::user()->chapters()->where('course_id', $course->id)->get()->pluck('model_id')->toArray();
                    $continue_course  = $course->courseTimeline()->orderby('sequence', 'asc')->whereNotIn('model_id', $completed_lessons)->first();
                    if ($continue_course == null) {
                        $continue_course = $course->courseTimeline()->orderby('sequence', 'asc')->first();
                    }
                }


                if (Auth::check()) {
                    $test_result = DB::table('tests')
                        ->join('tests_results', 'tests_results.test_id', '=', 'tests.id')
                        ->where('tests.course_id', $course->id)
                        ->where('tests_results.user_id', Auth::user()->id)
                        ->select('tests_results.test_result')
                        ->get();
                } else {
                    $test_result = DB::table('tests')
                        ->join('tests_results', 'tests_results.test_id', '=', 'tests.id')
                        ->where('tests.course_id', $course->id)
                        ->select('tests_results.test_result')
                        ->get();
                }

                return view($this->path . '.courses.course', compact('course', 'reviews', 'purchased_course', 'course_rating', 'completed_lessons', 'total_ratings', 'is_reviewed', 'lessons', 'continue_course', 'ministry', 'departments', 'allministry', 'alldepartments', 'logo', 'subcourse',));
            }
        } else {
            abort("404");
        }

    }
*/

    //course preview for superadmin and hq admin
    public function coursePreview($course_slug)
    {

        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            session()->put('department_id', $department_id);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }


        $continue_course = NULL;
        $purchased_course = false;
        $course = Course::withoutGlobalScope('filter')
            ->withCount(['students', 'courseTimeline', 'reviews'])
            ->with(['reviews.user', 'difficultyCourse', 'courseTimeline.model' => function ($query) {
                $query->where('published', 1);
            }])
            // ->join('course_department', 'courses.id', '=', 'course_department.course_id')
            //    ->where('course_department.department_id',$department_id)
            ->where('slug', $course_slug)->with('publishedLessons')->first();

        $reviews = $course->reviews->groupBy('rating');

        $tests = $course->courseTimeline->filter(function ($value, $key) {
            return $value->model_type == 'App\Models\Test';
        })->pluck('model.id');

        $lessons = $course->courseTimeline->filter(function ($value, $key) {
            return $value->model_type == 'App\Models\Lesson';
        })->pluck('model.id');

        $coursid = $course->id;

        $subcourse = Course::rightjoin('categories', 'courses.category_id', '=', 'categories.id')
            ->leftjoin('sub_categories', 'courses.sub_cat_id', '=', 'sub_categories.id')
            ->select('courses.id', 'courses.title', 'courses.description', 'courses.course_image', 'courses.slug', 'categories.name', 'sub_categories.name as subname')
            ->whereNotIn('courses.id', [$coursid])
            ->where('published', '1')
            ->where('courses.category_id', $course->category->id)
            ->get();

        $completed_lessons = "";
        $is_reviewed = false;
        if (auth()->check() && $course->reviews->where('user_id', auth()->user()->id)) {
            $is_reviewed = true;
        }

        if (\Auth::check()) {

            $completed_lessons = \Auth::user()->chapters()->where('course_id', $course->id)->get()->pluck('model_id')->toArray();
            $continue_course  = $course->courseTimeline->sortBy('sequence')->whereNotIn('model_id', $completed_lessons)->first();
            if ($continue_course == null) {
                $continue_course = $course->courseTimeline()->orderby('sequence', 'asc')->first();
            }
        }

        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();
        return view($this->path . '.courses.course', compact('guestUserIPaddress', 'course', 'purchased_course', 'completed_lessons', 'is_reviewed', 'lessons', 'continue_course', 'ministry', 'departments', 'allministry', 'alldepartments', 'logo', 'subcourse'));



        //dd($lessons);

    }

    public function dateDiffInDays($date1, $date2)
    {
        // Creates DateTime objects 
        $datetime1 = date_create($date1);
        $datetime2 = date_create($date2);

        // Calculates the difference between DateTime objects 
        $interval = date_diff($datetime2, $datetime1);
        return  $interval->format('%R%a');
    }

    public function rating($course_id, Request $request)
    {
        $course = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
            ->where('course_department.department_id', $department_id)->findOrFail($course_id);
        $course->students()->updateExistingPivot(\Auth::id(), ['rating' => $request->get('rating')]);
        return redirect()->back()->with('success', 'Thank you for rating.');
    }

    public function getByCategory(Request $request)
    {
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $request->session()->put('department_id', $department_id);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }

        $category = Category::where('slug', '=', $request->category)
            ->where('status', '=', 1)
            ->first();
        $categories = Category::where('status', '=', 1)->get();

        if ($category != "") {
            $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
            $featured_courses = Course::where('published', '=', 1)
                ->where('featured', '=', 1)->take(8)->get();

            if (request('type') == 'popular') {
                $courses = $category->courses()->withoutGlobalScope('filter')
                    ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                    ->where('course_department.department_id', $department_id)->where('published', 1)->where('popular', '=', 1)->orderBy('courses.id', 'desc')->paginate(9);

                $coursescountt = $category->courses()->withoutGlobalScope('filter')
                    ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                    ->where('course_department.department_id', $department_id)->where('published', 1)->where('popular', '=', 1)->orderBy('courses.id', 'desc')->count(9);
            } else if (request('type') == 'trending') {
                $courses = $category->courses()->withoutGlobalScope('filter')
                    ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                    ->where('course_department.department_id', $department_id)->where('published', 1)->where('trending', '=', 1)->orderBy('courses.id', 'desc')->paginate(9);

                $coursescountt = $category->courses()->withoutGlobalScope('filter')
                    ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                    ->where('course_department.department_id', $department_id)->where('published', 1)->where('trending', '=', 1)->orderBy('courses.id', 'desc')->count();
            } else if (request('type') == 'featured') {
                $courses = $category->courses()->withoutGlobalScope('filter')
                    ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                    ->where('course_department.department_id', $department_id)->where('published', 1)->where('featured', '=', 1)->orderBy('courses.id', 'desc')->paginate(9);

                $coursescountt = $category->courses()->withoutGlobalScope('filter')
                    ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                    ->where('course_department.department_id', $department_id)->where('published', 1)->where('featured', '=', 1)->orderBy('courses.id', 'desc')->count();
            } else {
                $courses = $category->courses()->withoutGlobalScope('filter')
                    ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                    ->where('course_department.department_id', $department_id)->where('published', 1)->orderBy('courses.id', 'desc')->paginate(9);

                $coursescountt = $category->courses()->withoutGlobalScope('filter')
                    ->join('course_department', 'courses.id', '=', 'course_department.course_id')
                    ->where('course_department.department_id', $department_id)->where('published', 1)->orderBy('courses.id', 'desc')->count();
            }
            $coursescount = Course::count();

            $usercount =  User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
            $crttrainingcount = Crttraining::count();
            $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
            $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
            $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
            $tracks = DB::table('tracks')->where('department_id', '=', $department_id)->where('status', '=', 1)->get();

            $rating = DB::table('reviews')
                ->select('reviewable_id', DB::raw('AVG(rating) as rating'))
                ->groupBy('reviewable_id')->get();
            $designation = Designations::where('status', 1)->where('department_id', '=', $department_id)->get();
            $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
            $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();

            $visitor = DB::table('visitor_count')->count();
            $coursedifficulty = DB::table('course_difficulty')
                ->select('id', 'name')
                ->get();
            $cat = "catpage";

            $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();

            return view($this->path . '.courses.index', compact('guestUserIPaddress', 'courses', 'category', 'recent_news', 'featured_courses', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'logo', 'coursescount', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'executivebrifing', 'recent_news', 'tracks', 'rating', 'designation', 'coursescount', 'coursescountt', 'lastupdateddate', 'visitor', 'coursedifficulty', 'cat'));
        }
        return abort(404);
    }

    public function addReview(Request $request)
    {
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $request->session()->put('department_id', $department_id);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $this->validate($request, [
            'review' => 'required'
        ]);
        $course = Course::findORFail($request->id);
        $review = new Review();
        $review->user_id = auth()->user()->id;
        $review->reviewable_id = $course->id;
        $review->reviewable_type = Course::class;
        $review->rating = $request->rating;
        $review->content = $request->review;
        $review->save();

        return back()->with('success', 'Thank you for rating.');
    }

    public function editReview(Request $request)
    {
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $request->session()->put('department_id', $department_id);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $review = Review::where('id', '=', $request->id)->where('user_id', '=', auth()->user()->id)->first();
        if ($review) {
            $course = $review->reviewable;

            $subcourseid =  $course->sub_cat_id;
            $dif = $course->difficulty_id;
            $courseid = $course->id;

            $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
            $purchased_course = \Auth::check() && $course->students()->where('user_id', \Auth::id())->count() > 0;
            $course_rating = 0;
            $total_ratings = 0;
            $lessons = $course->courseTimeline()->orderby('sequence', 'asc')->get();
            $diffname = DB::table('course_difficulty')->where('id', $dif)->first();

            if ($course->reviews->count() > 0) {
                $course_rating = $course->reviews->avg('rating');
                $total_ratings = $course->reviews()->where('rating', '!=', "")->get()->count();
            }
            if (\Auth::check()) {

                $completed_lessons = \Auth::user()->chapters()->where('course_id', $course->id)->get()->pluck('model_id')->toArray();
                $continue_course  = $course->courseTimeline()->orderby('sequence', 'asc')->whereNotIn('model_id', $completed_lessons)->first();
                if ($continue_course == "") {
                    $continue_course = $course->courseTimeline()->orderby('sequence', 'asc')->first();
                }

                $subcourse = DB::table('courses')
                    ->join('categories', 'courses.category_id', '=', 'categories.id')
                    ->join('sub_categories', 'courses.sub_cat_id', '=', 'sub_categories.id')
                    ->select('courses.id', 'courses.slug', 'courses.title', 'courses.description', 'courses.course_image', 'categories.name', 'sub_categories.name as subname')
                    ->where('courses.sub_cat_id', $subcourseid)
                    ->get();

                $rating = DB::table('reviews')
                    ->select('reviewable_id', DB::raw('AVG(rating) as rating'))
                    ->groupBy('reviewable_id')->get();
            }

            if (Auth::check()) {
                $test_result = DB::table('tests')
                    ->join('tests_results', 'tests_results.test_id', '=', 'tests.id')
                    ->join('question_test', 'tests_results.test_id', '=', 'question_test.test_id')
                    ->join('questions', 'questions.id', '=', 'question_test.question_id')
                    ->where('tests.course_id', $courseid)
                    ->where('tests_results.user_id', Auth::user()->id)
                    ->select('tests_results.test_result', DB::raw('SUM(questions.score) as totalmarks'))
                    ->groupBy('tests.id')
                    ->get();
            }

            $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();

            return view($this->path . '.courses.course', compact('guestUserIPaddress', 'test_result', 'subcourse', 'diffname', 'course', 'purchased_course', 'recent_news', 'completed_lessons', 'continue_course', 'course_rating', 'total_ratings', 'lessons', 'review', 'ministry', 'departments', 'allministry', 'alldepartments', 'logo', 'subcourse', 'rating'));
        }
        return abort(404);
    }


    public function updateReview(Request $request)
    {
        $review = Review::where('id', '=', $request->id)->where('user_id', '=', auth()->user()->id)->first();
        if ($review) {
            $review->rating = $request->rating;
            $review->content = $request->review;
            $review->save();

            return redirect()->route('courses.show', ['slug' => $review->reviewable->slug])->with('success', 'Thank you for rating.');
        }
        return abort(404);
    }

    public function deleteReview(Request $request)
    {
        $review = Review::where('id', '=', $request->id)->where('user_id', '=', auth()->user()->id)->first();
        if ($review) {
            $slug = $review->reviewable->slug;
            $review->delete();
            return redirect()->route('courses.show', ['slug' => $slug])->with('success', 'Your review has been deleted successfully.');
        }
        return abort(404);
    }

    public function searchCoursebycat($id)
    {
        abort("404");
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            session('department_id');
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $request->session()->put('department_id', $department_id);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $courses = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
            ->where('courses.category_id', $id)
            ->where('course_department.department_id', $department_id)
            ->where('published', '=', 1)
            ->paginate(12);
        $categories = Category::where('status', '=', 1)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();
        return view($this->path . '.courses.searchCoursebycat', compact('guestUserIPaddress', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'category', 'course', 'logo', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'courses', 'coursescount', 'executivebrifing'));
    }

    public function searchCoursebylevel($id)
    {
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            session('department_id');
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $request->session()->put('department_id', $department_id);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $courses = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
            ->join('course_difficulty', 'courses.difficulty_id', '=', 'course_difficulty.id')
            ->where('courses.difficulty_id', $id)
            ->where('course_department.department_id', $department_id)
            ->where('published', '=', 1)
            ->paginate(12);
        $categories = Category::where('status', '=', 1)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();;
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();

        return view($this->path . '.courses.searchcoursebylevel', compact('guestUserIPaddress', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'category', 'course', 'logo', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'courses', 'coursescount', 'executivebrifing'));
    }

    public function searchCoursebyrate($id)
    {
        dd("");
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            session('department_id');
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $request->session()->put('department_id', $department_id);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $courses = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
            ->join('reviews', 'courses.id', '=', 'reviews.reviewable_id')
            ->where('reviews.rating', $id)
            ->where('course_department.department_id', $department_id)
            ->where('published', '=', 1)
            ->paginate(12);
        $categories = Category::where('status', '=', 1)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();

        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();

        return view($this->path . '.courses.searchcoursebyrate', compact('guestUserIPaddress', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'category', 'course', 'logo', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'courses', 'coursescount', 'executivebrifing'));
    }


    public function searchcategory($id)
    {
        $id = base64_decode($id);
        $categories = DB::table("categories")
            ->where("track_id", $id)
            ->where("status", 1)
            ->select("name", "id")
            ->get();

        $catid = array();
        $catname = array();
        $data = array();
        foreach ($categories as $value) {
            $catid[] = base64_encode($value->id);
            $catname[] = $value->name;
        }
        $data = array_combine($catid, $catname);
        return json_encode($data);
    }
    public function searchsubcategory($id)
    {
        $id = base64_decode($id);
        $subcategories = DB::table("sub_categories")
            ->where("cat_id", $id)
            ->where("status", 1)
            ->select("name", "id")
            ->get();

        $subcatid = array();
        $subcatname = array();
        $data = array();
        foreach ($subcategories as $value) {
            $subcatid[] = base64_encode($value->id);
            $subcatname[] = $value->name;
        }
        $data = array_combine($subcatid, $subcatname);

        return json_encode($data);
    }
    public function aboutus()
    {
        $category = "";
        $course = "";
        $courses = "";
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            //$request->session()->put('department_id', $department_id);
            session(['department_id' => $department_id]);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $categories = Category::where('status', '=', 1)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();

        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();

        return view($this->path . '.quicklinks.aboutus', compact('guestUserIPaddress', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'category', 'course', 'logo', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'courses', 'coursescount', 'executivebrifing', 'lastupdateddate', 'visitor'));
    }

    public function contactus()
    {
        $category = "";
        $course = "";
        $courses = "";
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            //$request->session()->put('department_id', $department_id);
            session(['department_id' => $department_id]);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $categories = Category::where('status', '=', 1)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();

        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();

        return view($this->path . '.quicklinks.contactus', compact('guestUserIPaddress', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'category', 'course', 'logo', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'courses', 'coursescount', 'executivebrifing', 'lastupdateddate', 'visitor'));
    }

    public function support()
    {
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            //$request->session()->put('department_id', $department_id);
            session(['department_id' => $department_id]);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $categories = Category::where('status', '=', 1)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();

        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();

        return view($this->path . '.quicklinks.support', compact('guestUserIPaddress', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'logo', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'courses', 'coursescount', 'executivebrifing', 'lastupdateddate', 'visitor'));
    }

    public function privacypolicy()
    {
        $category = "";
        $course = "";
        $courses = "";
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            //$request->session()->put('department_id', $department_id);
            session(['department_id' => $department_id]);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $categories = Category::where('status', '=', 1)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();

        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();

        return view($this->path . '.implinks.privacy', compact('guestUserIPaddress', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'category', 'course', 'logo', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'courses', 'coursescount', 'executivebrifing', 'lastupdateddate', 'visitor'));
    }
    public function terms()
    {
        $category = "";
        $course = "";
        $courses = "";
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            //$request->session()->put('department_id', $department_id);
            session(['department_id' => $department_id]);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $categories = Category::where('status', '=', 1)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();

        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();

        return view($this->path . '.implinks.terms', compact('guestUserIPaddress', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'category', 'course', 'logo', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'courses', 'coursescount', 'executivebrifing', 'lastupdateddate', 'visitor'));
    }

    public function sitemap()
    {
        $department_id = '0';
        $category = "";
        $course = "";
        $courses = "";

        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            //$request->session()->put('department_id', $department_id);
            session(['department_id' => $department_id]);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $categories = Category::where('status', '=', 1)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
        $coursescount = Course::count();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();

        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();
        return view($this->path . '.implinks.sitemap', compact('guestUserIPaddress', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'category', 'course', 'logo', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'courses', 'coursescount', 'executivebrifing', 'coursescount', 'lastupdateddate', 'visitor'));
    }


    public function disclaimer()
    {
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            //$request->session()->put('department_id', $department_id);
            session(['department_id' => $department_id]);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $categories = Category::where('status', '=', 1)->where('department_id', $department_id)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();

        $guestUserIPaddress = GuestUserLogin::where('status', 1)->pluck('ip_address')->toArray();

        return view($this->path . '.implinks.disclaimer', compact('guestUserIPaddress', 'categories', 'ministry', 'departments', 'allministry', 'alldepartments', 'logo', 'usercount', 'crttrainingcount', 'crtcurrentcount', 'courses', 'coursescount', 'executivebrifing', 'lastupdateddate', 'visitor'));
    }



    public function emailTest()
    {
        $category = "";
        $course = "";
        $courses = "";
        $department_id = '0';
        if (Auth::check()) {
            $id = Auth::user()->id;
            $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if ($user_details) {
                $department_id = $user_details->department_id;
            }
        }

        if ($department_id == 0) {
            $department_id = session('department_id');
        }
        if (isset($department_id)) {
            $departmentdata  = Departments::where('id', $department_id)->where('status', 1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        } else {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id', $ministry_id)->where('status', 1)->first();
            $allministry = Ministry::where('status', 1)->get();
            //$request->session()->put('department_id', $department_id);
            session(['department_id' => $department_id]);
            $departments = Departments::where('id', $department_id)->where('status', 1)->first();
            $alldepartments = Departments::where('ministry_id', $ministry_id)->where('status', 1)->get();
        }
        $categories = Category::where('status', '=', 1)->get();
        $coursescount = Course::count();
        $recent_news = Blog::orderBy('created_at', 'desc')->take(2)->get();
        $usercount = User::join('user_details', 'users.id', '=', 'user_details.user_id')->where('user_details.department_id', $department_id)->count();
        $crttrainingcount = Crttraining::count();
        $crtcurrentcount = Crttraining::whereYear('created_at', '=', now()->year)->count();
        $executivebrifing = Crttraining::where('training_type', '=', 2)->count();
        $usercreated = DB::table('user_details')->select('created_at')->latest('created_at');
        $lastupdateddate = DB::table('courses')->select('created_at')->latest('created_at')->union($usercreated)->first();
        $visitor = DB::table('visitor_count')->count();

        $data = "I am sending test email";
        Mail::send($this->path . '.quicklinks.test-email', ['data' => $data], function ($message) {
            $message->from('rdpr.tn@gov.in', 'Laravel');

            $message->to('singh.sudhir1337@gmail.com', 'Sudhir Singh')->subject('Your Reminder!');
        });

        //return view($this->path . '.quicklinks.test-email', compact('categories','ministry','departments','allministry','alldepartments','category','course','logo','usercount','crttrainingcount','crtcurrentcount','courses','coursescount','executivebrifing','lastupdateddate','visitor'));
    }
    public function sendemail()
    {
        $data = array('name' => "pramod", 'body' => "Hello World!");
        Mail::send('frontend.mail.mailtest', $data, function ($message) {
            $message->to('pramodrajpoot886@gmail.com')
                ->subject('Hello World');
            $message->from('pramodrajpoot886@gmail.com', 'Laravel');
        });

        echo "Mail Sent check inbox";
    }
}
