<?php
namespace App\Http\Controllers\Backend\Admin;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\FinancialYear;
use App\Models\Reimbursement;
use App\Models\Certificate;

use Illuminate\Support\Facades\Input;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;
use Session;
use Redirect;

/**
 * Class DashboardController.
 */
class MycourseController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
	
    public function index(Request $request)
    {   
            $totalCount = 0;
            $completedCount = 0;
            $inprogressCount = 0;
            $yettostartCount = 0;
            $user = auth()->user();

            $currentDate = date('Y-m-d');

            ////    online course 
        // Check if already exists for this FY
          $currentFY = FinancialYear::where('is_current', 1)->first();
        if (!$currentFY) {
            return back()->with('error', 'No active Financial Year found.');
        }
        $reimbursement = Reimbursement::where('user_emp_code', $user->emp_code)
            ->where('financial_year_id', $currentFY->id)
            ->first();

            //================================================Active Courses Tab===========================================
                
                //Optional Array for chechiong, Remove when multiple Entries from database is fixed
                $addedCourses = array();
                $enrolled_courses = $user->userItems()->where('orders.status',1)->whereDate('order_items.expiry_date','>=',$currentDate/*'2021-01-01'*/)->distinct()->pluck('item_id')->toArray();
                $completed_courses = DB::table('certificates')->where('user_id',$user->id)->whereIn('course_id',$enrolled_courses)->pluck('course_id')->toArray();
                $modalTarget = "#lessonModal";
            //*******************************---------------------Queries for Optimizing main Course Query ----------------------------***************************** */

                $student_count = DB::table('course_student')
                                    ->select('course_id',DB::raw('count(user_id) as students'))
                                    ->whereIn('course_id',$enrolled_courses)
                                    ->groupBy('course_id')
                                    ->get()
                                    ->keyBy('course_id')
                                    ->toArray();

                $rating_array = DB::table('reviews')
                                ->select('reviewable_id',DB::raw('avg(rating) as rating'))
                                ->whereIn('reviewable_id',$enrolled_courses)
                                ->where('reviewable_type','App\\Models\\Course')
                                ->groupBy('reviewable_id')
                                ->get()
                                ->keyBy('reviewable_id')
                                ->toArray();

                $completedLessonCount = DB::table('chapter_students')
                                            ->join('course_timeline',function($query){
                                                $query->on('course_timeline.model_id','chapter_students.model_id');
                                                $query->on('chapter_students.course_id','course_timeline.course_id');
                                                $query->On(function($query2){
                                                    $query2->on('chapter_students.model_type','=','course_timeline.model_type');
                                                    $query2->orOn('course_timeline.model_id','chapter_students.model_id');
                                                });
                                            })
                                            ->select('*',DB::raw('count(*) as total'))
                                            ->where('course_timeline.practicetype','1')
                                            ->where('chapter_students.user_id',$user->id)
                                            ->where('chapter_students.c_status',1)
                                            ->whereIn('chapter_students.course_id',$enrolled_courses)
                                            ->groupBy('chapter_students.course_id')
                                            ->get()
                                            ->keyBy('course_id')
                                            ->toArray();
                
                //***************************** OLD CODE DOES NOT WORK FOR UNPUBLISHED COURSES/LESSONS **********************************************/
                // $totalLessonCount = DB::table('course_timeline')
                //                         ->select('*',DB::raw('count(*) as total'))
                //                         ->whereIn('course_id',$enrolled_courses)
                //                         ->where('practicetype','1')
                //                         ->groupBy('course_id')
                //                         ->get()
                //                         ->keyBy('course_id')
                //                         ->toArray();
                //*****************************END OLD CODE DOES NOT WORK FOR UNPUBLISHED COURSES/LESSONS **********************************************/


                $totalLessonCount = DB::query()->select('*',DB::raw('count(*) as total'))->fromSub(function($queryF) use($enrolled_courses){
                    $queryF->from('course_timeline')
                    ->leftjoin('lessons',function($query){
                        $query->on('lessons.id','course_timeline.model_id');
                        $query->where('course_timeline.model_type','App\\Models\\Lesson');
                    })
                    ->leftjoin('tests',function($query){
                        $query->on('tests.id','course_timeline.model_id');
                        $query->where('course_timeline.model_type','App\\Models\\Test');
                    })
                    ->select('course_timeline.course_id','course_timeline.course_id as courseId','lessons.published as lessonStatus','tests.published as testStatus')
                    ->whereIn('course_timeline.course_id',$enrolled_courses)
                    ->where('practicetype',1)
                    ->having('lessonStatus',1)
                    ->orHaving('testStatus',1);
                },'table')
                ->groupBy('table.course_id')
                ->get()
                ->keyBy('courseId')
                ->toArray();

            //*******************************---------------------Queries for Optimizing main Course Query End----------------------------**********************************/



            //*******************************---------------------Queries for View Sorting ----------------------------****************************************************/


                /****************************************************************
                 * Fill manually for 2022 courses (id's), use for sorting views 
                 ****************************************************************/
                    $mandatoryCourseArray = DB::table('mandatory_courses_fresh')
                    ->join('mandatory_course_list_pivot','mandatory_course_list_pivot.mandatory_courses_fresh_id','mandatory_courses_fresh.id')
                    ->join('courses','courses.id','mandatory_course_list_pivot.course_id')
                    ->join('mandatory_designation_pivot','mandatory_designation_pivot.mandatory_courses_fresh_id','mandatory_courses_fresh.id')
                    ->where('mandatory_designation_pivot.designations_id',$user->userDetails->designation_id)
                    ->pluck('courses.id')->toArray(); 

                    $continueLearningCourses = DB::table('chapter_students')
                                                ->whereIn('course_id',$enrolled_courses)
                                                ->whereNotIn('course_id',$completed_courses)
                                                ->where('user_id',$user->id)
                                                ->orderByDesc('updated_at')
                                                ->groupBy('course_id')
                                                ->limit(4)
                                                ->get()
                                                ->keyBy('course_id')
                                                ->toArray();


            //*******************************---------------------Queries for View Sorting End ----------------------------***************************** */
                $courses = Course::with([
                        'difficultyCourse' => function($query) {
                            $query->select('name','id');
                            $query->withTrashed();
                        },
                        'categoryCourse' => function($query) {
                            $query->select('name','id');
                        },
                        'userCertificates' => function($query) {
                            $query->select('certificates.user_id','certificates.course_id',DB::raw('date(created_at) as certificate_date'));
                            $query->where('certificates.user_id',auth()->user()->id);
                        },
                        ])              
                        ->join('order_items', 'order_items.item_id', '=', 'courses.id')
                        ->Join('orders', 'order_items.order_id', '=', 'orders.id')
                        ->join('tracks','tracks.id','courses.track_id')
                        ->where('orders.user_id',$user->id)
                        ->select('courses.*','order_items.expiry_date as expiry','order_items.created_at as created','order_items.updated_at as updated','tracks.name as track')
                        ->whereIn('order_items.item_id', $enrolled_courses)
                        ->where('tracks.published',1)
                        ->where('courses.published',1)
                        ->orderBy('order_items.updated_at','desc')
                        ->get()
                        ->map(function ($course) use($rating_array,$student_count,$completedLessonCount,$totalLessonCount){
                            return 
                            [   
                                'id' => $course->id,
                                'name' => $course->title,
                                'track' => $course->track,
                                'category' => $course->categoryCourse->name,
                                'difficulty' => $course->difficultyCourse->name,
                                'rating' => isset($rating_array[$course->id]->rating) ? $rating_array[$course->id]->rating : null,
                                'created' => $course->created,
                                'updated' => $course->updated,
                                'expiry' => $course->expiry,
                                'students' => isset($student_count[$course->id]->students) ? $student_count[$course->id]->students : null,
                                'progress' => (isset($completedLessonCount[$course->id]) && $completedLessonCount[$course->id]->total>0) ? intval(($completedLessonCount[$course->id]->total / $totalLessonCount[$course->id]->total) *100)  : 0,
                                'course_type' => $course->course_type,
                                'image' => ($course->getImageAttribute() != null) ? $course->getImageAttribute() : url(asset('email/Sample-Course.png')),
                                'slug' => $course->slug,
                                'completion_date' => isset($course->userCertificates->certificate_date) ? $course->userCertificates->certificate_date : "",
                                'course_mod_type' => $course->course_mod_type,
                            ];
                        });
                
                        $view ="";
                        //Active
                        $continueLearningView = "";
                        $mandatoryView ="";
                        $otherView = $aspireView = "";
                        $mandatoryCount = 0;
                        $otherCount = $aspireCount = 0;
                        //Expired
                        $expiredView = "";
                        
                        foreach($courses as $course){
                            
                            if(!in_array($course['id'],$addedCourses)){
                                if ($course['course_mod_type'] == 1) {
                                    // Generate view for the course card
                                    $view = view('includes.partials.mycourse.course-card')->with([
                                        'course' => $course,
                                        'completed_courses' => $completed_courses,
                                        'modalTarget' => $modalTarget
                                    ]);
                        
                                    // Check if it belongs to continue learning
                                    (isset($continueLearningCourses[$course['id']])) ? $continueLearningView .= view('includes.partials.mycourse.course-card-bootstrap')->with([
                                        'course' => $course,
                                        'completed_courses' => $completed_courses,
                                        'modalTarget' => $modalTarget
                                    ]) : $continueLearningView = $continueLearningView;
                        
                                    // Categorize based on mandatory or other courses
                                    if(in_array($course['id'],$mandatoryCourseArray)){
                                        $mandatoryView .= $view;
                                        $mandatoryCount++;
                                    } else {
                                        $otherView .= $view;
                                        $otherCount++;
                                    }
                        
                                }
                        
                                if ($course['course_mod_type'] == 2) {
                                    // Generate view for the course card
                                    $view = view('includes.partials.mycourse.course-card')->with([
                                        'course' => $course,
                                        'completed_courses' => $completed_courses,
                                        'modalTarget' => $modalTarget
                                    ]);
                                    // Aspire courses
                                    $aspireView .= $view;
                                    $aspireCount++;
                                }
                        
                                // Count course progress status
                                ($course['progress'] >= 100) ? $completedCount++ : (($course['progress'] < 100 && $course['progress'] != 0) ? $inprogressCount++ : $yettostartCount++);
                                
                                // Increment total count
                                $totalCount++;
                        
                                // Track added courses
                                $addedCourses[] = $course['id'];
                                
                            }
                        
                        }
                        

                //Queries for Hydrating Specific Sort and Filters
                    $years = DB::table('years')->select('year')->orderBy('year','desc')->get();
                    $tracks = DB::table('tracks')->where('status',1)->where('published',1)->get();

            return view('backend.mycourse.index',compact('view','continueLearningView','mandatoryView','otherView','totalCount','completedCount','inprogressCount','yettostartCount','mandatoryCount','otherCount','years','tracks','aspireCount','aspireView','reimbursement')); 

	}

    public function getExpiredCourses(Request $request)
    {   
        $totalCount = 0;
        $completedCount = 0;
        $inprogressCount = 0;
        $yettostartCount = 0;
        $request->validate([
            'year' => 'required|integer',
        ]);
        $user = auth()->user();
        $currentDate = date('Y-m-d');
        $reqYear = $request->year;
        $addedCourses = array();

        //================================================Expired Courses Tab===========================================================

            $expired_courses = $user->userItems()
                                ->whereDate('order_items.expiry_date','<',$currentDate/*'2021-01-01'*/);
                                switch ($reqYear) {
                                    case '0':
                                        $expired_courses = $expired_courses;
                                        break;
                                    case '1':
                                        $date = date('Y-m-d',(strtotime ( '-31 days' , strtotime ($currentDate) ) )); 
                                        $expired_courses = $expired_courses->whereDate('order_items.expiry_date','>=',$date/*'2021'*/);
                                        break;
                                    default:
                                        $expired_courses = $expired_courses->whereYear('order_items.created_at','=',$reqYear/*'2018'*/);
                                    break;
                                }
            $expired_courses = $expired_courses->pluck('item_id')->toArray();

            $completed_courses = DB::table('certificates')->where('user_id',$user->id)->whereIn('course_id',$expired_courses)->pluck('course_id')->toArray();
            $modalTarget = "#lessonModal";

        //*******************************---------------------Queries for Optimizing main Course Query ----------------------------***************************** */

            $student_count = DB::table('course_student')
            ->select('course_id',DB::raw('count(user_id) as students'))
            ->whereIn('course_id',$expired_courses)
            ->groupBy('course_id')
            ->get()
            ->keyBy('course_id')
            ->toArray();

            $rating_array = DB::table('reviews')
                            ->select('reviewable_id',DB::raw('avg(rating) as rating'))
                            ->whereIn('reviewable_id',$expired_courses)
                            ->where('reviewable_type','App\\Models\\Course')
                            ->groupBy('reviewable_id')
                            ->get()
                            ->keyBy('reviewable_id')
                            ->toArray();

            $completedLessonCount = DB::table('chapter_students')
                                    ->join('course_timeline',function($query){
                                        $query->on('course_timeline.model_id','chapter_students.model_id');
                                        $query->on('chapter_students.course_id','course_timeline.course_id');
                                        $query->On(function($query2){
                                            $query2->on('chapter_students.model_type','=','course_timeline.model_type');
                                            $query2->orOn('course_timeline.model_id','chapter_students.model_id');
                                        });
                                    })
                                    ->select('*',DB::raw('count(*) as total'))
                                    ->where('course_timeline.practicetype','1')
                                    ->where('chapter_students.user_id',$user->id)
                                    ->where('chapter_students.c_status',1)
                                    ->whereIn('chapter_students.course_id',$expired_courses)
                                    ->groupBy('chapter_students.course_id')
                                    ->get()
                                    ->keyBy('course_id')
                                    ->toArray();

            //***************************** OLD CODE DOES NOT WORK FOR UNPUBLISHED COURSES/LESSONS **********************************************/
            // $totalLessonCount = DB::table('course_timeline')
            //                         ->select('*',DB::raw('count(*) as total'))
            //                         ->whereIn('course_id',$expired_courses)
            //                         ->where('practicetype','1')
            //                         ->groupBy('course_id')
            //                         ->get()
            //                         ->keyBy('course_id')
            //                         ->toArray();
            //*****************************END OLD CODE DOES NOT WORK FOR UNPUBLISHED COURSES/LESSONS **********************************************/

            $totalLessonCount = DB::query()->select('*',DB::raw('count(*) as total'))->fromSub(function($queryF) use($expired_courses){
                $queryF->from('course_timeline')
                ->leftjoin('lessons',function($query){
                    $query->on('lessons.id','course_timeline.model_id');
                    $query->where('course_timeline.model_type','App\\Models\\Lesson');
                })
                ->leftjoin('tests',function($query){
                    $query->on('tests.id','course_timeline.model_id');
                    $query->where('course_timeline.model_type','App\\Models\\Test');
                })
                ->select('course_timeline.course_id','course_timeline.course_id as courseId','lessons.published as lessonStatus','tests.published as testStatus')
                ->whereIn('course_timeline.course_id',$expired_courses)
                ->where('practicetype',1)
                ->having('lessonStatus',1)
                ->orHaving('testStatus',1);
            },'table')
            ->groupBy('table.course_id')
            ->get()
            ->keyBy('courseId')
            ->toArray();

        //*******************************---------------------Queries for Optimizing main Course Query End----------------------------**********************************/


            $courses = Course::with([
                'difficultyCourse' => function($query) {
                    $query->select('name','id');
                    $query->withTrashed();
                },
                'categoryCourse' => function($query) {
                    $query->select('name','id');
                },
                'userCertificates' => function($query) {
                    $query->select('certificates.user_id','certificates.course_id',DB::raw('date(created_at) as certificate_date'));
                    $query->where('certificates.user_id',auth()->user()->id);
                },
                ])              
                ->join('order_items', 'order_items.item_id', '=', 'courses.id')
                ->Join('orders', 'order_items.order_id', '=', 'orders.id')
                ->join('tracks','tracks.id','courses.track_id')
                ->where('orders.user_id',$user->id)
                ->select('courses.*','order_items.expiry_date as expiry','order_items.created_at as created','order_items.updated_at as updated','tracks.name as track')
                ->whereIn('order_items.item_id', $expired_courses)
                ->where('tracks.published',1)
                ->where('courses.published',1)
                ->orderBy('courses.difficulty_id')
                ->get()
                ->map(function ($course) use($rating_array,$student_count,$completedLessonCount,$totalLessonCount){
                    return 
                    [   
                        'id' => $course->id,
                        'name' => $course->title,
                        'track' => $course->track,
                        'category' => $course->categoryCourse->name,
                        'difficulty' => $course->difficultyCourse->name,
                        'rating' => isset($rating_array[$course->id]->rating) ? $rating_array[$course->id]->rating : null,
                        'created' => $course->created,
                        'updated' => $course->updated,
                        'expiry' => $course->expiry,
                        'students' => isset($student_count[$course->id]->students) ? $student_count[$course->id]->students : null,
                        'progress' => (isset($completedLessonCount[$course->id]) && $completedLessonCount[$course->id]->total>0) ? intval(($completedLessonCount[$course->id]->total / $totalLessonCount[$course->id]->total) *100)  : 0,
                        'course_type' => $course->course_type,
                        'image' => ($course->getImageAttribute() != null) ? $course->getImageAttribute() : url(asset('email/Sample-Course.png')),
                        'slug' => $course->slug,
                        'completion_date' => isset($course->userCertificates->certificate_date) ? $course->userCertificates->certificate_date : "",
                    ];
                });         

            $view = "";
            $allCourses = "";
            foreach($courses as $course){
                if(!in_array($course['id'],$addedCourses)){
                    $view = view('includes.partials.mycourse.course-card-bootstrap')->with(['course' => $course ,'completed_courses' => $completed_courses,'modalTarget' => $modalTarget]);

                    $allCourses .= $view;
    
                    ($course['progress'] >= 100) ? $completedCount++ : (($course['progress'] < 100 && $course['progress'] != 0) ? $inprogressCount++ : $yettostartCount++);
                    $totalCount++;
                    $addedCourses[] = $course['id']; 
                }
            }

            if($allCourses == ""){
                $allCourses = "<div class='container-fluid d-flex justify-content-center'><h5>No Courses Expired for this Year</h5></div>";
            }
            $responseData = array('totalCount' => $totalCount,'completedCount' => $completedCount,'inprogressCount' => $inprogressCount,'yettostartCount' => $yettostartCount,'courses' => $allCourses);

        return json_encode($responseData);
    }

    public function lessonProgresss(Request $request)
    {   
        $request->validate([
            'courseId' => 'required|integer',
        ]);
        // DB::enableQueryLog();
        //AppModalsScorm another Type
        //$completedLessons = DB::table('chapter_students')->where('user_id',auth()->user()->id)->where('course_id',$request->courseId)->get();

        $lessonStatus = DB::table('course_timeline')
                        ->leftjoin('lessons',function($query) use($request){
                            $query->on('lessons.id','course_timeline.model_id');
                            $query->where('course_timeline.model_type','App\\Models\\Lesson');
                            $query->where('lessons.course_id',$request->courseId);
                            $query->where('lessons.published',1);
                        })
                        ->leftjoin('tests',function($query) use($request){
                            $query->on('tests.id','course_timeline.model_id');
                            $query->where('course_timeline.model_type','App\\Models\\Test');
                            $query->where('tests.course_id',$request->courseId);
                            $query->where('tests.published','1');
                        })
                        ->leftjoin('chapter_students',function($query) use($request){
                            $query->on('course_timeline.model_id','chapter_students.model_id');
                            $query->On(function($query2){
                                $query2->on('course_timeline.model_type','chapter_students.model_type');
                                $query2->orOn('course_timeline.model_id','=','chapter_students.model_id');
                            });
                            $query->where('chapter_students.course_id',$request->courseId);
                            $query->where('chapter_students.user_id',auth()->user()->id);
                        })
                        ->select('*','tests.title as quiz','lessons.title as lesson','course_timeline.model_type as type')
                        ->where('practicetype','1')
                        ->where('lessons.published',1)
                        ->where('course_timeline.course_id',$request->courseId)
                        ->orderBy('course_timeline.sequence')
                        ->groupBy('chapter_students.model_id','course_timeline.model_id')
                        ->get()
                        ->map(function($lesson,$sno = 0){
                            $sno++;
                            $completionText = (isset($lesson->c_status) && $lesson->c_status == 1) ? "Completed" : "In-Progress";
                            $mapArr =[
                                'sno' => $sno,
                                'name' => ($lesson->type == "App\\Models\\Lesson") ? $lesson->lesson : $lesson->quiz,
                                'status' => (isset($lesson->c_status)) ? $completionText : "Not Yet Started",                        
                            ];
                            return $mapArr;
                        });
                       
                        
        return json_encode($lessonStatus);
    }

    public function courseTest(Request $request)
    {
    	$purchased_courses = NULL;
        $students_count = NULL;
        $recent_reviews = NULL;
        $threads = NULL;
        $teachers_count = NULL;
        $courses_count = NULL;
        $pending_orders = NULL;
        $recent_orders = array();
        $recent_contacts = array();
        $purchased_bundles = NULL;
        $category_count = NULL;
        $departments = NULL;
        $ministry = NULL;
        $courses_list = NULL;
        $course_student_count = NULL;
        $earning = NULL;
        $years = NULL;
        $completed_course = NULL;
		$startDateOrder = NULL;



        if (\Auth::check()) {

            $user_id = auth()->user()->id;
            $users_ids = DB::table('user_details')->select("department_id")->where('user_id', $user_id)->first();
            $depid = $users_ids->department_id;

            $purchased_courses = auth()->user()->purchasedCourses();
			$purchased_bundles = auth()->user()->purchasedBundles();
            $pending_orders = auth()->user()->pendingOrders();
			//dd($purchased_courses);
            $completed_course = \DB::table('chapter_students')->select("course_id")->where('user_id', $user_id)->groupBy('course_id')->get();
           

            
            
            

            $orderss = Order::where('status', '=', 1)
                    ->where('user_id', '=', $user_id)
                    ->pluck('id');
            $courses_ids = OrderItem::whereIn('order_id', $orderss)
                    ->where('item_type', '=', "App\Models\Course")
                    ->pluck('item_id');

            $in_house_purchased_courses1 = Course::whereIn('id', $courses_ids)->where('course_type_id', '2')->where('published','1')->orderBy('difficulty_id','ASC')->get();
                
                
            $in_house_completed_course1 = \DB::table('chapter_students')->Join('courses', 'chapter_students.course_id', '=', 'courses.id')->select("chapter_students.*")->where('user_id', $user_id)->where('courses.course_type_id', '2')->distinct('chapter_students.id')->get();
                

            if (isset($course_year) && !empty($course_year)) {
                $completed_course = \DB::table('chapter_students')->select("course_id")->where('user_id', $user_id)->whereYear('created_at', $course_year)->groupBy('course_id')->get();
                $purchased_courses = auth()->user()->purchasedCoursesFilter($course_year);
            }
            if (isset($course_type) && !empty($course_type)) {
                $orders = Order::where('status', '=', 1)
                        ->where('user_id', '=', $user_id)
                        ->pluck('id');
                $courses_id = OrderItem::whereIn('order_id', $orders)
                        ->where('item_type', '=', "App\Models\Course")
                        ->pluck('item_id');
				
                $purchased_courses = Course::whereIn('id', $courses_id)->where('course_type_id', $course_type)->where('published','1')->where('category_id',$category_id)->orderBy('difficulty_id','ASC');
                    
                $completed_course = \DB::table('chapter_students')->Join('courses', 'chapter_students.course_id', '=', 'courses.id')->select("chapter_students.course_id")->where('user_id', $user_id)->where('courses.course_type_id', $course_type)->groupBy('chapter_students.course_id')->get();
                    

                //print_r($completed_course);
                $courseid = array();
                foreach ($completed_course as $compcourse) {
                    $courseid[] = $compcourse->course_id;
                }
                $cmptdcourse = Course::whereIn('id', $courseid)->get();
            }
        }
        $completionArr = array();
        if ($purchased_courses) {
            foreach ($purchased_courses as $purchased_course) {
                if ($purchased_course->id) {
					$completionArr[$purchased_course->id]['completion_days'] = 0;
                    $completionArr[$purchased_course->id]['active'] = TRUE;
                    $allotedcourses = DB::table("course_allotment_courses")
                            ->join('course_allotment_users', 'course_allotment_courses.course_allotment_id', '=', 'course_allotment_users.course_allotment_id')
                            ->join('course_allotments', 'course_allotment_courses.course_allotment_id', '=', 'course_allotments.id')
                            ->where("course_allotment_courses.course_id", $purchased_course->id)
                            ->where("course_allotment_users.department_user_id", auth()->user()->id)
                            ->select('course_allotments.completion_date')
                            ->pluck("course_allotments.completion_date");
                    if ($allotedcourses) {
                        foreach ($allotedcourses as $allotedcoursedate) {
                            $completionArr[$purchased_course->id]['completion_date'] = $allotedcoursedate;
                            $completionArr[$purchased_course->id]['completion_days'] = trim(str_replace("+", "", $this->dateDiffInDays($allotedcoursedate, date("Y-m-d"))));
                            if ($completionArr[$purchased_course->id]['completion_days'] > 0) {
                                $completionArr[$purchased_course->id]['active'] = TRUE;
                            } else {
                                $completionArr[$purchased_course->id]['active'] = FALSE;
                            }
                        }
                    }
                }
            }
        }
        $courseid = [];
        foreach ($completed_course as $compcourse) {
            $courseid[] = $compcourse->course_id;
        }
		
        $cmptdcourse = Course::whereIn('id', $courseid)->where('published','1')->where('category_id',$category_id)->orderBy('difficulty_id','ASC')->get();
        $level = DB::table('course_difficulty')
                ->select('id', 'name')
                ->where('status',1)
                ->get();

        $category = DB::table('categories')
                ->select('id', 'name')
                ->where('status',1)
                ->get();  

        $track = DB::table('tracks')
                ->select('id', 'name')
                ->where('status',1)
                ->get();           
                
        /**********************************/
        
        if (\Auth::check()) {
            $user_id = auth()->user()->id;
            $orders = Order::where('status', '=', 1)
                        ->where('user_id', '=', $user_id)
                        ->pluck('id');
			
            $courses_id = OrderItem::whereIn('order_id', $orders)
                    ->where('item_type', '=', "App\Models\Course")
                    ->pluck('item_id')->toArray();
            
			$created_at = OrderItem::whereIn('order_id', $orders)
                    ->where('item_type', '=', "App\Models\Course")
                    ->pluck('created_at')->toArray();
			
            $ctype = "";
            $cyear = "";
	        $day = "";

            $y=DB::table('years')->where('department_id',$depid)->where('current_year','1')->select('id', 'name','year')->first();
            $currentYear1='';
            $currentYear='';
            if($y->name=="Calendar year"){
                $currentYear = $y->year;
            }else{
                $p=explode(" - ",$y->year);
                $currentYear=$p[0];
                $currentYear1=$p[1];
            }
            $nedate=$currentYear."-04-01";
            $oldate=$currentYear1."-03-31";
            
            $totAssign = 0;
            $totCompleted = 0;
            $totInProgress = 0;
            $totYetToStart = 0;
            
                if (isset($course_year) && !empty($course_year)){

                    
                    	if ($course_year == "1") {
                                
                                if($start_date != "" && $end_date != ""){
                                    $assignCourses = Course::Join('order_items', 'order_items.item_id', '=', 'courses.id')
        								        ->Join('orders', 'order_items.order_id', '=', 'orders.id')
                    							->select('courses.*','order_items.expiry_date as orderdates','order_items.created_at as createdat')
                                                ->whereIn('courses.id', $courses_id)
                                                //->whereYear('orders.created_at', '=', $currentYear)
                                                ->whereDate('orders.created_at', '>=', $start_date)
                    							->where('orders.user_id',auth()->user()->id)
                                                ->whereDate('orders.created_at', '<=', $end_date)->where('courses.published','1')->groupBy('courses.id')
                                                ->orderBy('difficulty_id','ASC')->get();
                                                
                                    
                                }else{
                                   
                                    $assignCourses = Course::Join('order_items', 'order_items.item_id', '=', 'courses.id')
                								->Join('orders', 'order_items.order_id', '=', 'orders.id')
                    							->select('courses.*','order_items.expiry_date as orderdates','order_items.created_at as createdat')
                                                ->whereIn('courses.id', $courses_id)
                                                ->where('orders.user_id',auth()->user()->id)
                                                ->orderBy('difficulty_id','ASC');
                                                if($y->name="Calender year"){
                                                    $assignCourses=$assignCourses->whereYear('orders.created_at', '=', $currentYear);
                                                }else{
                                                    $assignCourses=$assignCourses->whereDate('orders.created_at', '>=', $nedate)->whereDate('orders.created_at', '<=', $oldate);
                                                }
                                    
                                    $assignCourses1=$assignCourses->where('courses.published','1')
                                                    ->groupBy('courses.id')->get();
                                                    
                                }
                        } elseif ($course_year == "2") {
                                if($start_date != "" && $end_date != ""){
                                    $assignCourses = Course::Join('order_items', 'order_items.item_id', '=', 'courses.id')
                    								->Join('orders', 'order_items.order_id', '=', 'orders.id')
                    							    ->select('courses.*','order_items.expiry_date as orderdates','order_items.created_at as createdat')
                                                    ->whereIn('courses.id', $courses_id)
                                                    ->where('orders.user_id',auth()->user()->id)
                                                    //->whereYear('orders.created_at', '<', $currentYear)
                                                    ->whereDate('orders.created_at', '>=', $start_date)
                                                    ->whereDate('orders.created_at', '<=', $end_date)->where('courses.published','1')
                                                    ->groupBy('courses.id')->orderBy('difficulty_id','ASC')->get();
                                                    
                                        
                                }else{
                                    $assignCourses = Course::Join('order_items', 'order_items.item_id', '=', 'courses.id')
                    								->Join('orders', 'order_items.order_id', '=', 'orders.id')
                        							->select('courses.*','order_items.expiry_date as orderdates','order_items.created_at as createdat')
                                                    ->whereIn('courses.id', $courses_id)
                                                    ->where('orders.user_id',auth()->user()->id)
                                                    ->orderBy('difficulty_id','ASC');
                                                    if($y->name="Calender year"){
                                                    $assignCourses=$assignCourses->whereYear('orders.created_at', '<', $currentYear);
                                                    }else{
                                                        $assignCourses=$assignCourses->whereDate('orders.created_at', '>=', $nedate)->whereDate('orders.created_at', '<=', $oldate);
                                                    }
                                                    $assignCourses1 = $assignCourses->where('courses.published','1')
                                                                    ->groupBy('courses.id')->get();
                                                                    
                                                  
                                }
                        }else{
	                        //$assignCourses = array();
	                		return Redirect::back()->withErrors(['You try a wrong format!']);
                    	}
                }else{
    				
                    if ($start_date != "" && $end_date != "") {
                        
                        $assignCourses = Course::Join('order_items', 'order_items.item_id', '=', 'courses.id')
    								->Join('orders', 'order_items.order_id', '=', 'orders.id')
        							->select('courses.*','order_items.expiry_date as orderdates','order_items.created_at as createdat')
                                    ->whereIn('courses.id', $courses_id)
                                    ->whereIn('courses.id', $courses_id)
        							->where('orders.user_id',auth()->user()->id)
                                    ->whereDate('orders.created_at', '>=', $start_date)
                                    ->whereDate('orders.created_at', '<=', $end_date)->where('courses.published','1')
                                    ->groupBy('courses.id')->orderBy('difficulty_id','ASC')->get();
                                    
                    } else {
    					$assignCourses = Course::Join('order_items', 'order_items.item_id', '=', 'courses.id')
    								->Join('orders', 'order_items.order_id', '=', 'orders.id')
        							->select('courses.*','order_items.expiry_date as orderdates','order_items.created_at as createdat')
                                    ->whereIn('courses.id', $courses_id)
        							->where('orders.user_id',auth()->user()->id)
        							->where('courses.published','1')
        							->groupBy('courses.id')
                                    ->orderBy('difficulty_id','ASC')->get();
                                    
                    }
                }
           
            $totAssign = count($assignCourses);
            $completionArr = array();
            $completedCourseArr = array();
            $inprogressArr = array();
            if (count($assignCourses) > 0) {
                foreach ($assignCourses as $item) {
                    /*For Completion Array*/
                    if ($item->id) {

                        $completionArr[$item->id]['completion_days'] = -1;
                        $completionArr[$item->id]['active'] = TRUE;
                        $allotedcourses = DB::table("course_allotment_courses")
                                //->join('course_allotment_users', 'course_allotment_courses.course_allotment_id', '=', 'course_allotment_users.course_allotment_id')
                                ->join('course_allotments', 'course_allotment_courses.course_allotment_id', '=', 'course_allotments.id')
                                ->where("course_allotment_courses.course_id", $item->id)
                                //->where("course_allotment_users.department_user_id", auth()->user()->id)
                                ->select('course_allotments.completion_date')
                                ->pluck("course_allotments.completion_date");
                           
                        if ($allotedcourses) {
                            foreach ($allotedcourses as $allotedcoursedate) {
								
                                $completionArr[$item->id]['completion_date'] = $item->orderdates;
                                $completionArr[$item->id]['completion_days'] = trim(str_replace("+", "", $this->dateDiffInDays($item->orderdates, date("Y-m-d"))));
                                
                                if ($completionArr[$item->id]['completion_days'] > -1) {
                                    $completionArr[$item->id]['active'] = TRUE;
                                } else {
                                    $completionArr[$item->id]['active'] = $completionArr[$item->id]['completion_days'];
                                }
                            }
                        }
                    }
                    dd("");
                    $completed_lessons = DB::table('chapter_students')->where('course_id', $item->id)->where('user_id', auth()->user()->id)->where('c_status', '1')->get()->pluck('model_id')->toArray();
                   
                    if (count($completed_lessons) > 0) {
                        
                        if (count($completed_lessons) > 0 && $item->courseTimeline->count() != 0) {
                            $progress = intval(count($completed_lessons) / $item->courseTimeline->where('practicetype','1')->count() * 100);
                            $certified = DB::table('certificates')->where('course_id', '=', $item->id)->where('user_id', $user_id)->count();
                            if($certified>0){

                            }else{
                                $res = $this->generateCertificate($item->id);
                            }
                            
                        } else {
                            $progress = 100;
                            
                        }
                    } else {
                        $progress = 0;
                    }
					

                    /* isUserCertified */
                    $certifiedStatus = 0;
                    $certified = DB::table('certificates')->where('course_id', '=', $item->id)->where('user_id', $user_id)->count();
                    
                    if ($certified != null) {
                        $certifiedStatus = 1;
                    }
                    if($progress >= 100 && $certified > 0){
                        $totCompleted = $totCompleted + 1;
                        $completedCourseArr[] = $item->id;
                        
                    }
                    
                    if($progress > 0 && $progress < 100){
                        $totInProgress = $totInProgress + 1;
                        $inprogressArr[] = $item->id;
                        //$this->generateCertificate($item->id);
                    }
                    if($progress == 0){
                        $totYetToStart = $totYetToStart + 1;
                    }
                    
                }
            }
             
        }
        
        $cmptdcourse = Course::whereIn('courses.id', $completedCourseArr)->where('courses.published','1')
                        ->orderBy('difficulty_id','ASC')->get();
                        
        

        $inProgCourse = Course::Join('categories', 'categories.id', '=', 'courses.category_id')
                            ->Join('order_items', 'order_items.item_id', '=', 'courses.id')
							->Join('orders', 'order_items.order_id', '=', 'orders.id')
							->select('courses.*','order_items.expiry_date as orderdates','order_items.created_at as createdat')
                            ->whereIn('courses.id', $inprogressArr)
							->where('orders.user_id',auth()->user()->id)
							->where('courses.published','1')
                            ->groupBy('courses.id')
                            ->orderBy('difficulty_id','ASC')->get();
                            
                            
		
		$years = \DB::table('years')->where('department_id',$depid)->where('current_year', 1)->first();
		$startDateOrder = \DB::table('orders')->select('created_at')->where('user_id', auth()->user()->id)->orderBy('created_at', 'asc')->first();
}
    public function generateCertificate($course_id)
    {

        $course = Course::whereHas('students', function ($query) {
            $query->where('id', \Auth::id());
        })
            ->where('id', '=', $course_id)->first();
        if (($course != null) && ($course->progress() == 100)) {
            $certificate = Certificate::firstOrCreate([
                'name' => auth()->user()->id,
                'user_id' => auth()->user()->id,
                'course_id' => $course_id,
                'status' => '1'
            ]);
            /*$profile=auth()->user()->picture; 
            $path2=str_replace("public/","",$profile);
            $imgpath = $profile;//str_replace("storage","storage/app/public",$path2);
            $data = [
                'name' => auth()->user()->name,
                'course_name' => $course->title,
                'date' => Carbon::now()->format('d M, Y'),
                'designation' => Session::get('desi'),
                'profile_image' => $imgpath,
            ];
            $certificate_name = 'Certificate-' . $course->id . '-' . auth()->user()->id . '.pdf';
            $certificate->name = auth()->user()->id;
            $certificate->url = $certificate_name;*/
            $res = $certificate->save();

            //$pdf = \PDF::loadView('certificate.index', compact('data'))->setPaper('', 'landscape');

            //$files = $pdf->save(public_path('storage/certificates/' . $certificate_name));
            $sucess = "sucess";
            return $sucess;
        }
        $sucess = "false";
        return $sucess;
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
	
    public function ongoingcourses()
    {
		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{
			
        $purchased_courses = NULL;
        $students_count = NULL;
        $recent_reviews = NULL;
        $threads = NULL;
        $teachers_count = NULL;
        $courses_count = NULL;
        $pending_orders = NULL;
        $recent_orders = NULL;
        $recent_contacts = NULL;
        $purchased_bundles = NULL;
        $category_count = NULL;
        $departments=NULL;
        $ministry=NULL;
        $courses_list=NULL;
        $course_student_count=NULL;
        $earning=NULL;
        $years=NULL;
        $completed_course=NULL;
         if (\Auth::check()) {

            $user_id=auth()->user()->id;
            $purchased_courses = auth()->user()->purchasedCourses();
            $purchased_bundles = auth()->user()->purchasedBundles();
            $pending_orders = auth()->user()->pendingOrders();

            $completed_course = \DB::table('chapter_students')->select("course_id")->where('user_id',$user_id)->groupBy('course_id')->get();
            $course_year=Input::get('course_year');
            $course_type=Input::get('course_type');
            $orderss = Order::where('status','=',1)
                    ->where('user_id','=',$user_id)
                    ->pluck('id');
             $courses_ids = OrderItem::whereIn('order_id',$orderss)
            ->where('item_type','=',"App\Models\Course")
            ->pluck('item_id');

            $in_house_purchased_courses = Course::whereIn('id',$courses_ids)->where('course_type_id','2')
                    ->get();
            $in_house_completed_course = \DB::table('chapter_students')->Join('courses', 'chapter_students.course_id', '=', 'courses.id')->select("chapter_students.*")->where('user_id',$user_id)->where('courses.course_type_id','2')->distinct('chapter_students.id')->get();

            if(isset($course_year) && !empty($course_year))
            {
                $completed_course = \DB::table('chapter_students')->select("course_id")->where('user_id',$user_id)->whereYear('created_at',$course_year)->groupBy('course_id')->get();
                $purchased_courses = auth()->user()->purchasedCoursesFilter($course_year);
               // echo '<pre>';
               //  print_r($purchased_courses);
               //  echo '</pre>';
                print_r(count($purchased_courses));
            }
            if(isset($course_type) && !empty($course_type))
            {
                $orders = Order::where('status','=',1)
                    ->where('user_id','=',$user_id)
                    ->pluck('id');
                     $courses_id = OrderItem::whereIn('order_id',$orders)
                    ->where('item_type','=',"App\Models\Course")
                    ->pluck('item_id');
                $purchased_courses = Course::whereIn('id',$courses_id)->where('course_type_id',$course_type)
                    ->get();
                $completed_course = \DB::table('chapter_students')->Join('courses', 'chapter_students.course_id', '=', 'courses.id')->select("chapter_students.course_id")->where('user_id',$user_id)->where('courses.course_type_id',$course_type)->groupBy('chapter_students.course_id')->get();
                //dd($completed_course);
            }
        }
        $completionArr = array();
        if($purchased_courses) {
            foreach($purchased_courses as $purchased_course) {
                if( $purchased_course->id ) {
                    $completionArr[$purchased_course->id]['completion_days'] = 0;
                    $completionArr[$purchased_course->id]['active']          = TRUE;
                    $allotedcourses = DB::table("course_allotment_courses")
                        ->join('course_allotment_users', 'course_allotment_courses.course_allotment_id', '=', 'course_allotment_users.course_allotment_id')
                        ->join('course_allotments', 'course_allotment_courses.course_allotment_id', '=', 'course_allotments.id')
                        ->where("course_allotment_courses.course_id",$purchased_course->id)
                        ->where("course_allotment_users.department_user_id",auth()->user()->id)
                        ->select('course_allotments.completion_date')
                        ->pluck("course_allotments.completion_date");
                    if( $allotedcourses ) { 
                        foreach($allotedcourses as $allotedcoursedate)  {
                            $completionArr[$purchased_course->id]['completion_date'] = $allotedcoursedate;
                            $completionArr[$purchased_course->id]['completion_days'] = trim(str_replace("+","",$this->dateDiffInDays($allotedcoursedate,date("Y-m-d"))));
                            if( $completionArr[$purchased_course->id]['completion_days'] > 0 ) {
                                $completionArr[$purchased_course->id]['active'] = TRUE;
                            } else {
                                $completionArr[$purchased_course->id]['active'] = FALSE;
                            }
                        }
                    }
                }
            }
        }
	 
        return view('backend.mycourse.ongoing',compact('category_count','purchased_courses','students_count','recent_reviews','threads','purchased_bundles','teachers_count','courses_count','recent_orders','recent_contacts','pending_orders','ministry','departments','courses_list','course_student_count','years','earning','completed_course','in_house_purchased_courses','in_house_completed_course','completionArr'));
		}
	}

    public function completedcourses()
    {
		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{
        $purchased_courses = NULL;
        $students_count = NULL;
        $recent_reviews = NULL;
        $threads = NULL;
        $teachers_count = NULL;
        $courses_count = NULL;
        $pending_orders = NULL;
        $recent_orders = NULL;
        $recent_contacts = NULL;
        $purchased_bundles = NULL;
        $category_count = NULL;
        $departments=NULL;
        $ministry=NULL;
        $courses_list=NULL;
        $course_student_count=NULL;
        $earning=NULL;
        $years=NULL;
        $completed_course=NULL;
        if (\Auth::check()) {

            $user_id=auth()->user()->id;
            $purchased_courses = auth()->user()->purchasedCourses();
            $purchased_bundles = auth()->user()->purchasedBundles();
            $pending_orders = auth()->user()->pendingOrders();

            $completed_course = \DB::table('chapter_students')->select("course_id")->where('user_id',$user_id)->groupBy('course_id')->get();
            $course_year=Input::get('course_year');
            $course_type=Input::get('course_type');
            $orderss = Order::where('status','=',1)
                    ->where('user_id','=',$user_id)
                    ->pluck('id');
             $courses_ids = OrderItem::whereIn('order_id',$orderss)
            ->where('item_type','=',"App\Models\Course")
            ->pluck('item_id');

            $in_house_purchased_courses = Course::whereIn('id',$courses_ids)->where('course_type_id','2')
                    ->get();
            $in_house_completed_course = \DB::table('chapter_students')->Join('courses', 'chapter_students.course_id', '=', 'courses.id')->select("chapter_students.*")->where('user_id',$user_id)->where('courses.course_type_id','2')->distinct('chapter_students.id')->get();

            if(isset($course_year) && !empty($course_year))
            {
                $completed_course = \DB::table('chapter_students')->select("course_id")->where('user_id',$user_id)->whereYear('created_at',$course_year)->groupBy('course_id')->get();
                $purchased_courses = auth()->user()->purchasedCoursesFilter($course_year);
               // echo '<pre>';
               //  print_r($purchased_courses);
               //  echo '</pre>';
                print_r(count($purchased_courses));
            }
            if(isset($course_type) && !empty($course_type))
            {
                $orders = Order::where('status','=',1)
                    ->where('user_id','=',$user_id)
                    ->pluck('id');
                     $courses_id = OrderItem::whereIn('order_id',$orders)
                    ->where('item_type','=',"App\Models\Course")
                    ->pluck('item_id');
                $purchased_courses = Course::whereIn('id',$courses_id)->where('course_type_id',$course_type)
                    ->get();
                $completed_course = \DB::table('chapter_students')->Join('courses', 'chapter_students.course_id', '=', 'courses.id')->select("chapter_students.course_id")->where('user_id',$user_id)->where('courses.course_type_id',$course_type)->groupBy('chapter_students.course_id')->get();
                //print_r($purchased_courses);
            }
        }
        $completionArr = array();
        if($purchased_courses) {
            foreach($purchased_courses as $purchased_course) {
                if( $purchased_course->id ) {
                    $completionArr[$purchased_course->id]['completion_days'] = 0;
                    $completionArr[$purchased_course->id]['active']          = TRUE;
                    $allotedcourses = DB::table("course_allotment_courses")
                        ->join('course_allotment_users', 'course_allotment_courses.course_allotment_id', '=', 'course_allotment_users.course_allotment_id')
                        ->join('course_allotments', 'course_allotment_courses.course_allotment_id', '=', 'course_allotments.id')
                        ->where("course_allotment_courses.course_id",$purchased_course->id)
                        ->where("course_allotment_users.department_user_id",auth()->user()->id)
                        ->select('course_allotments.completion_date')
                        ->pluck("course_allotments.completion_date");
                    if( $allotedcourses ) { 
                        foreach($allotedcourses as $allotedcoursedate)  {
                            $completionArr[$purchased_course->id]['completion_date'] = $allotedcoursedate;
                            $completionArr[$purchased_course->id]['completion_days'] = trim(str_replace("+","",$this->dateDiffInDays($allotedcoursedate,date("Y-m-d"))));
                            if( $completionArr[$purchased_course->id]['completion_days'] > 0 ) {
                                $completionArr[$purchased_course->id]['active'] = TRUE;
                            } else {
                                $completionArr[$purchased_course->id]['active'] = FALSE;
                            }
                        }
                    }
                }
            }
        }

        return view('backend.mycourse.completed',compact('category_count','purchased_courses','students_count','recent_reviews','threads','purchased_bundles','teachers_count','courses_count','recent_orders','recent_contacts','pending_orders','ministry','departments','courses_list','course_student_count','years','earning','completed_course','in_house_purchased_courses','in_house_completed_course','completionArr'));
		}
   }
    public function completeMoodle(Request $request)
    {
        $course_id = $request->input('course_id');
        $user_id = $request->input('user_id');
        $current_date_time = Carbon::now()->toDateTimeString();
        DB::table('chapter_students')->insert(
            ['user_id' => $user_id, 'course_id' => $course_id,'created_at'=>$current_date_time,'updated_at'=>$current_date_time]
        );
        return redirect('/user/mycourse');

      //  print_r($course_id);die;
    }
	
	
	//-----------------in progress course------------------------------------//
	public function inprogress(){
		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{
		$purchased_courses = NULL;
        $students_count = NULL;
        $recent_reviews = NULL;
        $threads = NULL;
        $teachers_count = NULL;
        $courses_count = NULL;
        $pending_orders = NULL;
        $recent_orders = NULL;
        $recent_contacts = NULL;
        $purchased_bundles = NULL;
        $category_count = NULL;
        $departments=NULL;
        $ministry=NULL;
        $courses_list=NULL;
        $course_student_count=NULL;
        $earning=NULL;
        $years=NULL;
        $completed_course=NULL;
         if (\Auth::check()) {

            $user_id=auth()->user()->id;
            $purchased_courses = auth()->user()->purchasedCourses();
            $purchased_bundles = auth()->user()->purchasedBundles();
            $pending_orders = auth()->user()->pendingOrders();

            $completed_course = \DB::table('chapter_students')->select("course_id")->where('user_id',$user_id)->groupBy('course_id')->get();
            $course_year=Input::get('course_year');
            $course_type=Input::get('course_type');
            $orderss = Order::where('status','=',1)
                    ->where('user_id','=',$user_id)
                    ->pluck('id');
             $courses_ids = OrderItem::whereIn('order_id',$orderss)
            ->where('item_type','=',"App\Models\Course")
            ->pluck('item_id');

            $in_house_purchased_courses = Course::whereIn('id',$courses_ids)->where('course_type_id','2')
                    ->get();
            $in_house_completed_course = \DB::table('chapter_students')->Join('courses', 'chapter_students.course_id', '=', 'courses.id')->select("chapter_students.*")->where('user_id',$user_id)->where('courses.course_type_id','2')->distinct('chapter_students.id')->get();

            if(isset($course_year) && !empty($course_year))
            {
                $completed_course = \DB::table('chapter_students')->select("course_id")->where('user_id',$user_id)->whereYear('created_at',$course_year)->groupBy('course_id')->get();
                $purchased_courses = auth()->user()->purchasedCoursesFilter($course_year);
               // echo '<pre>';
               //  print_r($purchased_courses);
               //  echo '</pre>';
                print_r(count($purchased_courses));
            }
            if(isset($course_type) && !empty($course_type))
            {
                $orders = Order::where('status','=',1)
                    ->where('user_id','=',$user_id)
                    ->pluck('id');
                     $courses_id = OrderItem::whereIn('order_id',$orders)
                    ->where('item_type','=',"App\Models\Course")
                    ->pluck('item_id');
                $purchased_courses = Course::whereIn('id',$courses_id)->where('course_type_id',$course_type)
                    ->get();
                $completed_course = \DB::table('chapter_students')->Join('courses', 'chapter_students.course_id', '=', 'courses.id')->select("chapter_students.course_id")->where('user_id',$user_id)->where('courses.course_type_id',$course_type)->groupBy('chapter_students.course_id')->get();
                //print_r($purchased_courses);
            }
        }
        $completionArr = array();
        if($purchased_courses) {
            foreach($purchased_courses as $purchased_course) {
                if( $purchased_course->id ) {
                    $completionArr[$purchased_course->id]['completion_days'] = 0;
                    $completionArr[$purchased_course->id]['active']          = TRUE;
                    $allotedcourses = DB::table("course_allotment_courses")
                        ->join('course_allotment_users', 'course_allotment_courses.course_allotment_id', '=', 'course_allotment_users.course_allotment_id')
                        ->join('course_allotments', 'course_allotment_courses.course_allotment_id', '=', 'course_allotments.id')
                        ->where("course_allotment_courses.course_id",$purchased_course->id)
                        ->where("course_allotment_users.department_user_id",auth()->user()->id)
                        ->select('course_allotments.completion_date')
                        ->pluck("course_allotments.completion_date");
                    if( $allotedcourses ) { 
                        foreach($allotedcourses as $allotedcoursedate)  {
                            $completionArr[$purchased_course->id]['completion_date'] = $allotedcoursedate;
                            $completionArr[$purchased_course->id]['completion_days'] = trim(str_replace("+","",$this->dateDiffInDays($allotedcoursedate,date("Y-m-d"))));
                            if( $completionArr[$purchased_course->id]['completion_days'] > 0 ) {
                                $completionArr[$purchased_course->id]['active'] = TRUE;
                            } else {
                                $completionArr[$purchased_course->id]['active'] = FALSE;
                            }
                        }
                    }
                }
            }
        }
		return json_encode($purchased_courses); 
		}
	}
	
	//-----------------------------------completed course-----------------------------------------//
	public function completed()
	{
		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{
	 $purchased_courses = NULL;
        $students_count = NULL;
        $recent_reviews = NULL;
        $threads = NULL;
        $teachers_count = NULL;
        $courses_count = NULL;
        $pending_orders = NULL;
        $recent_orders = NULL;
        $recent_contacts = NULL;
        $purchased_bundles = NULL;
        $category_count = NULL;
        $departments=NULL;
        $ministry=NULL;
        $courses_list=NULL;
        $course_student_count=NULL;
        $earning=NULL;
        $years=NULL;
        $completed_course=NULL;
        if (\Auth::check()) {

            $user_id=auth()->user()->id;
            $purchased_courses = auth()->user()->purchasedCourses();
            $purchased_bundles = auth()->user()->purchasedBundles();
            $pending_orders = auth()->user()->pendingOrders();

            $completed_course = \DB::table('chapter_students')->select("course_id")->where('user_id',$user_id)->groupBy('course_id')->get();
            $course_year=Input::get('course_year');
            $course_type=Input::get('course_type');
            $orderss = Order::where('status','=',1)
                    ->where('user_id','=',$user_id)
                    ->pluck('id');
             $courses_ids = OrderItem::whereIn('order_id',$orderss)
            ->where('item_type','=',"App\Models\Course")
            ->pluck('item_id');

            $in_house_purchased_courses = Course::whereIn('id',$courses_ids)->where('course_type_id','2')
                    ->get();
            $in_house_completed_course = \DB::table('chapter_students')->Join('courses', 'chapter_students.course_id', '=', 'courses.id')->select("chapter_students.*")->where('user_id',$user_id)->where('courses.course_type_id','2')->distinct('chapter_students.id')->get();

            if(isset($course_year) && !empty($course_year))
            {
                $completed_course = \DB::table('chapter_students')->select("course_id")->where('user_id',$user_id)->whereYear('created_at',$course_year)->groupBy('course_id')->get();
                $purchased_courses = auth()->user()->purchasedCoursesFilter($course_year);
               // echo '<pre>';
               //  print_r($purchased_courses);
               //  echo '</pre>';
                print_r(count($purchased_courses));
            }
            if(isset($course_type) && !empty($course_type))
            {
                $orders = Order::where('status','=',1)
                    ->where('user_id','=',$user_id)
                    ->pluck('id');
                     $courses_id = OrderItem::whereIn('order_id',$orders)
                    ->where('item_type','=',"App\Models\Course")
                    ->pluck('item_id');
                $purchased_courses = Course::whereIn('id',$courses_id)->where('course_type_id',$course_type)
                    ->get();
                $completed_course = \DB::table('chapter_students')->Join('courses', 'chapter_students.course_id', '=', 'courses.id')->select("chapter_students.course_id")->where('user_id',$user_id)->where('courses.course_type_id',$course_type)->groupBy('chapter_students.course_id')->get();
                //print_r($purchased_courses);
            }
        }
		foreach($completed_course as $compcourse){
		$courseid[] = $compcourse->course_id;
		}
		$course = Course::whereIn('id', $courseid)->get();
		foreach($course as $coursedata)
		{
			
		}
	return json_encode($course);
	}
	}
	
     //-----------------------------------renew course-----------------------------------------//
     public function renew(Request $request)
     {   
         if(empty($request->course_year) || empty($request->course_code)){
             return redirect()->back();
         }else{
             //dd($request->idx2);
             $userId = auth()->user()->id;
             $order = DB::table('order_items')->join('orders','orders.id','order_items.order_id')->where('orders.user_id',$userId)->where('order_items.item_id',$request->course_code)->get();
           
             $time = date("H:i:s");
             
             $expiryTime = ($request->course_year)." 23:59:59";
             $updatedAt = Carbon::now();
             foreach($order as $order1)
             {
                 $orders = DB::table('orders')->where('id',$order1->order_id)->update(["updated_at" => $updatedAt]);
                 $order_items = DB::table('order_items')->where('order_id',$order1->order_id)->update(["updated_at" => $updatedAt,"expiry_date" => $expiryTime]);
             }
             if(isset($request->idx1)){
                 Session::flash('index1', $request->idx1);
                 Session::flash('index2', $request->idx2);
                 Session::flash('index3', $request->idx3);
                 //dd(Session::get('index3'));
             }
             return redirect()->back();
         }
     }



     public function myCourses()
    {
        try {

            $totalCount = 0;
            $completedCount = 0;
            $inprogressCount = 0;
            $yettostartCount = 0;
            $user = auth()->user();

            if(!$user){
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthenticated user',
                ], 401);
            }

            $currentDate = date('Y-m-d');

            // ======================= USER ENROLLED COURSES =======================
            $enrolled_courses = $user->userItems()
                    ->where('orders.status',1)
                    ->whereDate('order_items.expiry_date','>=',$currentDate)
                    ->distinct()
                    ->pluck('item_id')
                    ->toArray();

            // Completed Courses
            $completed_courses = DB::table('certificates')
                ->where('user_id',$user->id)
                ->whereIn('course_id',$enrolled_courses)
                ->pluck('course_id')
                ->toArray();


            // ---------------- STUDENT COUNT PER COURSE ----------------
            $student_count = DB::table('course_student')
                ->select('course_id',DB::raw('count(user_id) as students'))
                ->whereIn('course_id',$enrolled_courses)
                ->groupBy('course_id')
                ->get()
                ->keyBy('course_id')
                ->toArray();

            // ---------------- AVERAGE RATING PER COURSE ----------------
            $rating_array = DB::table('reviews')
                ->select('reviewable_id',DB::raw('avg(rating) as rating'))
                ->whereIn('reviewable_id',$enrolled_courses)
                ->where('reviewable_type','App\\Models\\Course')
                ->groupBy('reviewable_id')
                ->get()
                ->keyBy('reviewable_id')
                ->toArray();

            // ---------------- COMPLETED LESSONS ----------------
            $completedLessonCount = DB::table('chapter_students')
                ->join('course_timeline', function($query){
                    $query->on('course_timeline.model_id','chapter_students.model_id');
                    $query->on('chapter_students.course_id','course_timeline.course_id');
                    $query->On(function($query2){
                        $query2->on('chapter_students.model_type','=','course_timeline.model_type');
                        $query2->orOn('course_timeline.model_id','chapter_students.model_id');
                    });
                })
                ->select('*',DB::raw('count(*) as total'))
                ->where('course_timeline.practicetype',1)
                ->where('chapter_students.user_id',auth()->id())
                ->where('chapter_students.c_status',1)
                ->whereIn('chapter_students.course_id',$enrolled_courses)
                ->groupBy('chapter_students.course_id')
                ->get()
                ->keyBy('course_id')
                ->toArray();

            // ---------------- TOTAL LESSONS ----------------
            $totalLessonCount = DB::query()
                ->select('*',DB::raw('count(*) as total'))
                ->fromSub(function($queryF) use($enrolled_courses) {
                    $queryF->from('course_timeline')
                    ->leftjoin('lessons',function($query){
                        $query->on('lessons.id','course_timeline.model_id')
                              ->where('course_timeline.model_type','App\\Models\\Lesson');
                    })
                    ->leftjoin('tests',function($query){
                        $query->on('tests.id','course_timeline.model_id')
                              ->where('course_timeline.model_type','App\\Models\\Test');
                    })
                    ->select(
                        'course_timeline.course_id',
                        'course_timeline.course_id as courseId',
                        'lessons.published as lessonStatus',
                        'tests.published as testStatus'
                    )
                    ->whereIn('course_timeline.course_id',$enrolled_courses)
                    ->where('practicetype',1)
                    ->having('lessonStatus',1)
                    ->orHaving('testStatus',1);
                }, 'table')
                ->groupBy('table.course_id')
                ->get()
                ->keyBy('courseId')
                ->toArray();


            // ======================= COURSE LIST =======================

            $courses = Course::with([
                    'difficultyCourse' => function($query) {
                        $query->select('name','id')->withTrashed();
                    },
                    'categoryCourse' => function($query) {
                        $query->select('name','id');
                    },
                    'userCertificates' => function($query) {
                        $query->select(
                            'certificates.user_id',
                            'certificates.course_id',
                            DB::raw('date(created_at) as certificate_date')
                        )->where('certificates.user_id',auth()->id());
                    },
                ])
                ->join('order_items','order_items.item_id','=','courses.id')
                ->join('orders','order_items.order_id','=','orders.id')
                ->join('tracks','tracks.id','=','courses.track_id')
                ->where('orders.user_id',$user->id)
                ->whereIn('order_items.item_id',$enrolled_courses)
                ->where('tracks.published',1)
                ->where('courses.published',1)
                ->select(
                    'courses.*',
                    'order_items.expiry_date as expiry',
                    'order_items.created_at as created',
                    'order_items.updated_at as updated',
                    'tracks.name as track'
                )
                ->orderBy('order_items.updated_at','desc')
                ->get()
                ->map(function ($course) use ($rating_array,$student_count,$completedLessonCount,$totalLessonCount,&$totalCount,&$completedCount,&$inprogressCount,&$yettostartCount) {

                    $progress = (
                        isset($completedLessonCount[$course->id]) && 
                        $completedLessonCount[$course->id]->total > 0
                    )
                    ? intval(($completedLessonCount[$course->id]->total / $totalLessonCount[$course->id]->total) * 100)
                    : 0;

                    // Progress counts
                    ($progress >= 100)
                        ? $completedCount++
                        : (($progress > 0)
                                ? $inprogressCount++
                                : $yettostartCount++
                    );

                    $totalCount++;

                    return [
                        'id'        => $course->id,
                        'name'      => $course->title,
                        'track'     => $course->track,
                        'category'  => $course->categoryCourse->name ?? null,
                        'difficulty'=> $course->difficultyCourse->name ?? null,
                        'rating'    => isset($rating_array[$course->id]) ? $rating_array[$course->id]->rating : null,
                        'created'   => $course->created,
                        'updated'   => $course->updated,
                        'expiry'    => $course->expiry,
                        'students'  => isset($student_count[$course->id]) ? $student_count[$course->id]->students : null,
                        'progress'  => $progress,
                        'course_type'=> $course->course_type,
                        'image' => $course->getImageAttribute() ?? url(asset('email/Sample-Course.png')),
                        'slug'  => $course->slug,
                        'completion_date' => $course->userCertificates->certificate_date ?? null,
                    ];
                });

            // FILTER DATA
            $years  = DB::table('years')->select('year')->orderBy('year','desc')->get();
            $tracks = DB::table('tracks')->where('status',1)->where('published',1)->get();

            return response()->json([
                'status'  => true,
                'message' => 'Courses fetched successfully',
                'data'    => [
                    'summary' => [
                        'total_courses' => $totalCount,
                        'completed'     => $completedCount,
                        'in_progress'   => $inprogressCount,
                        'yet_to_start'  => $yettostartCount,
                    ],
                    'courses' => $courses,
                    'filters' => [
                        'years'  => $years,
                        'tracks' => $tracks,
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
 }