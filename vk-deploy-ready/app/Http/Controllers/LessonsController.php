<?php

namespace App\Http\Controllers;

use App\Aicc\Models\AiccHacpSession;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Media;
use App\Models\Question;
use App\Models\QuestionsOption;
use App\Models\Test;
use App\Models\TestsResult;
use App\Models\VideoProgress;
use Illuminate\Http\Request;
use DB;
use Session;
use Auth;
use Carbon\Carbon;
use App\Models\Departments;
use App\Models\Ministry;
use App\Models\SettingManage;
use App\Models\GuestUserLogin;

class LessonsController extends Controller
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

    public function show($course_id, $lesson_slug)
    {
       
		$course_id = base64_decode($course_id);
        
        $ministry="";
        $departments="";
        $allministry="";
        $alldepartments="";
        $logo="";
        $department_id = '0';
        if(Auth::check())
        {
            $id = Auth::user()->id;
              $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if($user_details){
                $department_id = $user_details->department_id;          
            }
        }

        if($department_id == 0){
            $department_id = $request->session()->get('department_id');
        }
        if(isset($department_id))
        {
            $departmentdata  = Departments::where('id',$department_id)->where('status',1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            $departments = Departments::where('id',$department_id)->where('status',1)->first(); 
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();  
        }
        else
        {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            $request->session()->put('department_id', $department_id);
            $departments = Departments::where('id',$department_id)->where('status',1)->first();
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();
        }
		
		$allotedcourses = Course::Join('order_items', 'order_items.item_id', '=', 'courses.id')
							->Join('orders', 'order_items.order_id', '=', 'orders.id')
							->select('order_items.expiry_date as completion_date')
                            ->where('courses.id', $course_id)
							->where('orders.user_id',auth()->user()->id)
							->groupBy('courses.id')
                            ->get();
		
		$allotedcoursecount=count($allotedcourses);
		
        if($allotedcoursecount>0){
            $completionArr[$course_id]['completion_days'] = -1;
            $completionArr[$course_id]['active'] = TRUE;
            if ($allotedcourses) {
               foreach ($allotedcourses as $allotedcoursedate) {
                    $dates=$allotedcoursedate->completion_date;
                    $completionArr[$course_id]['completion_date'] = $allotedcoursedate;
                    $completionArr[$course_id]['completion_days'] = trim(str_replace("+", "", $this->dateDiffInDays($dates, date("Y-m-d"))));
                    
                    if ($completionArr[$course_id]['completion_days'] > -1) {
						
		
        $test_result = "";
        $completed_lessons = "";
        $lesson = Lesson::where('slug', $lesson_slug)->where('course_id', $course_id)->where('practice_type', '1')->where('published', '=', 1)->first();

        if ($lesson == "") {
            $lesson = Test::where('slug', $lesson_slug)->where('course_id', $course_id)->where('published', '=', 1)->firstOrFail();
            $lesson->full_text = $lesson->description;

            $test_result = NULL;
            if ($lesson) {
                $test_result = TestsResult::join('question_test','tests_results.test_id','=','question_test.test_id')
									->join('questions','questions.id','=','question_test.question_id')
									->join('tests','tests_results.test_id','=','tests.id')
									->select('tests_results.*',DB::raw('SUM(questions.score) as totalmarks'),'tests.test_score')
									->where('tests_results.test_id', $lesson->id)
									->where('tests_results.user_id', \Auth::id())
									->groupBy('tests.id')
									->first();
            }
        }
		
        $ctype = Course::where('id', $course_id)->where('published', '=', 1)->first();
        
        if($ctype->course_type==1){
            //if ((int)config('lesson_timer') == 0) {
                if ($lesson->chapterStudents()->where('user_id', \Auth::id())->count() == 0) {
                    //if($lesson->lesson_type =='1'){
                        $lesson->chapterStudents()->create([
                            'model_type' => get_class($lesson),
                            'model_id' => $lesson->id,
                            'user_id' => auth()->user()->id,
                            'course_id' => $lesson->course->id,
                            'c_status' => '1'
                        ]);
                    //}
                }
            //}
        }
        if ((int)config('lesson_timer') == 0) {
            if ($lesson->chapterStudents()->where('user_id', \Auth::id())->count() == 0) {
				if($lesson->lesson_type =='1'){
					$lesson->chapterStudents()->create([
						'model_type' => get_class($lesson),
						'model_id' => $lesson->id,
						'user_id' => auth()->user()->id,
						'course_id' => $lesson->course->id,
						'c_status' => '1'
					]);
				}
            }
        }
		
        $previous_lesson = $lesson->course->courseTimeline()->where('sequence', '<', $lesson->courseTimeline->sequence)
            ->orderBy('sequence', 'desc')
            ->first();
        $next_lesson = $lesson->course->courseTimeline()->where('sequence', '>', $lesson->courseTimeline->sequence)
            ->orderBy('sequence', 'asc')
            ->first();
        $lessons = $lesson->course->courseTimeline()->orderby('sequence', 'asc')->get();



        $purchased_course = $lesson->course->students()->where('user_id', \Auth::id())->count() > 0;
        $test_exists = FALSE;

        if (get_class($lesson) == 'App\Models\Test') {
            $test_exists = TRUE;
        }

        $completed_lessons = \Auth::user()->chapters()
            ->where('course_id', $lesson->course->id)
			->where('c_status', '1')
            ->get()
            ->pluck('model_id')
            ->toArray();
        
        $course=DB::table('courses')->where('id',$course_id)->get();

        $guestUserIPaddress = GuestUserLogin::where('status',1)->pluck('ip_address')->toArray();
       
        return view($this->path . '.courses.lesson', compact('guestUserIPaddress','ministry','departments','allministry','alldepartments','logo','lesson', 'previous_lesson', 'next_lesson', 'test_result','purchased_course', 'test_exists', 'lessons', 'completed_lessons','ministry','departments','allministry','alldepartments','logo','course'));
					
				}else{
					return redirect('/user/mycourse');
				}
			}
		}
	}else{
		$courses = Course::where('id', $course_id)->select('slug')->limit('1')->get();
        if(count($courses)>0){
            $slug=$courses->slug;
        return redirect('/course/'.$slug);
        }else{
            abort("404");
        }
		
	}
}


    //Lesson perview for Superadmin and HQ admin
    public function lessonPreview($course_id, $lesson_slug)
    {
        $course_id = base64_decode($course_id);   
        $ministry="";
        $departments="";
        $allministry="";
        $alldepartments="";
        $logo="";
        $department_id = '0';

        if(Auth::check())
        {
            $id = Auth::user()->id;
              $user_details = DB::table('user_details')
                ->select('user_details.department_id')
                ->where('user_details.user_id', $id)
                ->latest('created_at')
                ->first();

            if($user_details){
                $department_id = $user_details->department_id;          
            }
        }

        if($department_id == 0){
            $department_id = session()->get('department_id');
        }
        
        if(isset($department_id))
        {
            $departmentdata  = Departments::where('id',$department_id)->where('status',1)->first();
            $ministry_id = $departmentdata->ministry_id;
            $department_id = $departmentdata->id;
            $logo = $departmentdata->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            $departments = Departments::where('id',$department_id)->where('status',1)->first(); 
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();  
        }
        else
        {
            $setting = SettingManage::latest()->first();
            $ministry_id = $setting->ministry_id;
            $department_id = $setting->department_id;
            $logo = $setting->logo;
            $ministry = Ministry::where('id',$ministry_id)->where('status',1)->first();
            $allministry = Ministry::where('status',1)->get();
            $request->session()->put('department_id', $department_id);
            $departments = Departments::where('id',$department_id)->where('status',1)->first();
            $alldepartments = Departments::where('ministry_id',$ministry_id)->where('status',1)->get();
        }
        
        $allotedcourses = Course::where('courses.id', $course_id)->get();

        $test_result = "";
        $completed_lessons = "";
        $lesson = Lesson::where('slug', $lesson_slug)->where('course_id', $course_id)->where('published', '=', 1)->first();

        if($lesson?->lesson_type == 3){
            $lesson->load('aiccCourseDescription.assignableUnits'); 
                      
            // dd($lesson->aiccCourseDescription->assignableUnits);
            // Generate Session 
            $aicc_session = AiccHacpSession::updateOrCreate(['user_id' => auth()->user()->id,'lesson_id' =>$lesson->id],[
                'credit' => $lesson->scrom_test ? 'c' : 'n',
                // 'core_vendor' => get this from au file
            ]);
            
        }else{
            $aicc_session = null;
        }

        if ($lesson == "") {
            $lesson = Test::where('slug', $lesson_slug)->where('course_id', $course_id)->where('published', '=', 1)->firstOrFail();
            $lesson->full_text = $lesson->description;

            $test_result = NULL;
           
            if ($lesson) {
                $test_result = TestsResult::join('question_test','tests_results.test_id','=','question_test.test_id')
                                    ->join('questions','questions.id','=','question_test.question_id')
                                    ->join('tests','tests_results.test_id','=','tests.id')
                                    ->select('tests_results.*',DB::raw('SUM(questions.score) as totalmarks'),'tests.test_score')
                                    ->where('tests_results.test_id', $lesson->id)
                                    ->groupBy('tests.id')
                                    ->first();
            }

        }
        
        $previous_lesson = $lesson->course->courseTimeline()->where('sequence', '<', $lesson->courseTimeline->sequence)
            ->orderBy('sequence', 'desc')
            ->first();
        $next_lesson = $lesson->course->courseTimeline()->where('sequence', '>', $lesson->courseTimeline->sequence)
            ->orderBy('sequence', 'asc')
            ->first();
        $lessons = $lesson->course->courseTimeline()->orderby('sequence', 'asc')->get();
        $get_Video_url =  DB::table('media')->where(['model_id'=> $lesson->id])->pluck('url');
        $video_url = '';
        if(count($get_Video_url) > 0){
            $video_url = $get_Video_url[0];
        }


        $purchased_course = array();
        $test_exists = FALSE;

        if (get_class($lesson) == 'App\Models\Test') {
            $test_exists = TRUE;
        }

        $completed_lessons = array();
        
        $course=DB::table('courses')->where('id',$course_id)->get();

        return view($this->path . '.courses.preview-lesson', compact('ministry','departments','allministry','alldepartments','logo','lesson', 'previous_lesson', 'next_lesson', 'test_result','purchased_course', 'test_exists', 'lessons', 'completed_lessons','course','aicc_session','video_url'));
        
        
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

    public function test($lesson_slug, Request $request)
    {
        $test = Test::where('slug', $lesson_slug)->firstOrFail();
		$answers = [];
        $test_score = 0;
		
        foreach ($request->get('questions') as $question_id => $answer_id) {
            $question = Question::find($question_id);
            $correct = QuestionsOption::where('question_id', $question_id)
                    ->where('id', $answer_id)
                    ->where('correct', 1)->count() > 0;
            $answers[] = [
                'question_id' => $question_id,
                'option_id' => $answer_id,
                'correct' => $correct
            ];
            if ($correct) {
                $test_score += $question->score;
            }
            /*
             * Save the answer
             * Check if it is correct and then add points
             * Save all test result and show the points
             */
        }
		
		$atem=$request->session()->get('atmp');
			
		$totalattempts=$atem+1;
		
		
		$testscore = Test::join('question_test','tests.id','=','question_test.test_id')
					->join('questions','questions.id','=','question_test.question_id')
					->where('slug', $lesson_slug)->select('test_score',DB::raw('SUM(questions.score) as totalmarks'))->first();
		
		$percentage="0";	
		$round="0";			
		$getmarks = $test_score;
		$totalmarks = $testscore->totalmarks;
		if($getmarks!="" && $totalmarks!=""){
			$percentage = $getmarks*100/$totalmarks;
			$round = round($percentage, 0);
		}				
	
		$testscore = $testscore->test_score;
		
		//dd($attempts);
        $test_result = TestsResult::create([
            'test_id' => $test->id,
            'user_id' => \Auth::id(),
            'test_result' => $test_score,
			'attempt' => $totalattempts,
        ]);
		
        $test_result->answers()->createMany($answers);
		
		if($testscore < $round){
            $up = DB::table('chapter_students')
            ->where('model_id', $test->id)
            ->where('user_id', auth()->user()->id)
            ->where('course_id', $test->course->id)->count();
            if($up>0){
                DB::table('chapter_students')
                ->where('model_id', $test->id)
                ->where('user_id', auth()->user()->id)
                ->where('course_id', $test->course->id) 
                ->update(['c_status' => '1']);
            }else{
                $test->chapterStudents()->create([
                    'model_type' => $test->model_type,
                    'model_id' => $test->id,
                    'user_id' => auth()->user()->id,
                    'course_id' => $test->course->id,
                    'c_status' => '0'
                ]);
            }
			
		}else{
            
			if ($test->chapterStudents()->where('user_id', \Auth::id())->get()->count() == 0) {

				$test->chapterStudents()->create([
					'model_type' => $test->model_type,
					'model_id' => $test->id,
					'user_id' => auth()->user()->id,
					'course_id' => $test->course->id,
					'c_status' => '0'
				]);
			}
		}
        
		Session::forget('atmp');
		
        return back()->with(['message'=>'Test scores: ' . $test_score,'result'=>$test_result]);
    }

    public function retest(Request $request)
    {
        $test = TestsResult::where('id', '=', $request->result_id)
            ->where('user_id', '=', auth()->user()->id)
            ->first();
		$at=$request->session()->put('atmp', $test->attempt);
        $test->delete();
        return back();
    }

    public function videoProgress(Request $request)
    {
        $user = auth()->user();
        $video = Media::findOrFail($request->video);
        $video_progress = VideoProgress::where('user_id', '=', $user->id)
            ->where('media_id', '=', $video->id)->first() ?: new VideoProgress();
        $video_progress->media_id = $video->id;
        $video_progress->user_id = $user->id;
        $video_progress->duration = $video_progress->duration ?: round($request->duration, 2);
        $video_progress->progress = round($request->progress, 2);
        if ($video_progress->duration - $video_progress->progress < 5) {
            $video_progress->progress = $video_progress->duration;
            $video_progress->complete = 1;
        }
		
        $video_progress->save();
        return $video_progress->progress;
    }


    public function courseProgress(Request $request)
    {
        if (\Auth::check()) {
            $lesson = Lesson::find($request->model_id);
            if ($lesson != null) {
                if ($lesson->chapterStudents()->where('user_id', \Auth::id())->get()->count() == 0) {
                    $lesson->chapterStudents()->create([
                        'model_type' => $request->model_type,
                        'model_id' => $request->model_id,
                        'user_id' => auth()->user()->id,
                        'course_id' => $lesson->course->id
                    ]);
                    return true;
                }
            }
        }
        return false;
    }

}
