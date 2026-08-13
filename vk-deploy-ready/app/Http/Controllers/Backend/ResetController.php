<?php

namespace App\Http\Controllers\Backend;

use App\Models\Course;
use App\Models\CourseTimeline;
use App\Models\Lesson;
use App\Models\Media;
use App\Models\Test;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLessonsRequest;
use App\Http\Requests\Admin\UpdateLessonsRequest;
use App\Http\Controllers\Traits\FileUploadTrait;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Session;


use Illuminate\Support\Facades\Input;
use Validator;
use Auth;
use DB;
use Illuminate\Validation\Rule;

class ResetController extends Controller
{
    public function resetAttemptsView(Request $request){

        $tracks = DB::table('tracks')->where('tracks.status',1)->where('tracks.department_id',1)->get();

        $users = DB::table('users')->get();

        return view('backend.lessons.resetAttempts',compact('tracks','users'));
        
    }
    public function getResetUsers(Request $request){
        $request->validate(['lCode' => 'required|exists:lessons,id']);

        $passingMarks = DB::table('lessons')->where('lessons.id',$request->lCode)->pluck('lesson_score');

        $usersList = DB::table('scorm_data_2004')
                        ->join('content','scorm_data_2004.content_ID','content.id')
                        ->join('lessons','lessons.lesson_license_id','content.lessons_ID')
                        ->join('users','scorm_data_2004.users_LOGIN','users.id')
                        ->where('lessons.id',$request->lCode)
                        ->where('scorm_data_2004.score','<=',$passingMarks[0])
                        ->where('scorm_data_2004.score','!=','')
                        ->whereNotNull('scorm_data_2004.score')
                        ->groupBy('users.id')
                        ->get();

        return json_encode($usersList);

          
    }
    public function getLessons(Request $request){
        $request->validate(['cCode' => 'required|exists:courses,id']);

        $lessons = DB::table('lessons')
                    ->where('lessons.course_id',$request->cCode)
                    ->where('lessons.published',1)
                    ->get();

        return json_encode($lessons);
                
    }
    public function getCourses(Request $request){

        $request->validate(['tCode' => 'required|exists:tracks,id']);

        $courses = DB::table('courses')
                    ->where('courses.published',1)
                    ->where('courses.track_id',$request->tCode)
                    ->get();

        return json_encode($courses);
                
    }
    public function getCoursesByUsers(Request $request){
        $request->validate(['userID' => 'required|exists:users,id']);
           
        $user_id = $request->userID;
        $certificates = DB::table('certificates')->where('user_id',$user_id)->pluck('course_id')->toArray();
        
        $courses = DB::table('chapter_students')
                ->join('courses','chapter_students.course_id','courses.id')
                ->where('chapter_students.user_id',$user_id)
                //->where('chapter_students.c_status',0)
                ->where('courses.published',1)
                //->where('courses.track_id',$request->tCode)
                ->whereNotIn('chapter_students.course_id',$certificates)
                ->groupBy('courses.id')
                ->orderBy('courses.title')
                ->get();

        return json_encode($courses);
     
                
    }
    public function getLessonsByUsers(Request $request){
        $request->validate(['cCode' => 'required|exists:courses,id','userID' => 'required|exists:users,id']);

        $lessons = DB::table('lessons')
                ->join('chapter_students','chapter_students.model_id','lessons.id')
                ->where('chapter_students.user_id',$request->userID)
                ->where('lessons.course_id',$request->cCode)
                ->where('lessons.published',1)
                ->get();

        return json_encode($lessons);

                
    }
    public function resetAttemptsController(Request $request){
        $request->validate(['userList' => 'required|array','userList.*' => 'required|exists:users,id','lessonCode' => 'required|exists:lessons,id']);
            //`chapter_students`  `scorm_data_2004` `scorm_sequencing_activity_progress_information`*2  `scorm_sequencing_activity_state_information`*2  Delete these
            //make copies of these tables and add data to them when deleting these
            $lesson = DB::table('lessons')
                            ->where('lessons.id',$request->lessonCode)
                            ->where('lessons.published',1)
                            ->first();

            foreach($request->userList as $users){
            
                $user = DB::table('users')->where('users.emp_code',$users)->first();

                $chapterStudents = DB::table('chapter_students')
                                        ->where('chapter_students.user_id',$user->id)
                                        ->where('chapter_students.model_id',$request->lessonCode)
                                        ->first();

                if(!empty($chapterStudents)){
                $chapterStudents_reset = DB::table('chapter_students_reset')
                                        ->insert([
                                            'id' => $chapterStudents->id,
                                            'model_type' => $chapterStudents->model_type,
                                            'model_id' => $chapterStudents->model_id,
                                            'user_id' => $chapterStudents->user_id,
                                            'course_id' => $chapterStudents->course_id,
                                            'created_at' => $chapterStudents->created_at,
                                            'updated_at' => $chapterStudents->updated_at,
                                            'c_status' => $chapterStudents->c_status,
                                            ]);

                $chapterStudents_delete = DB::table('chapter_students')
                                            ->where('chapter_students.user_id',$user->id)
                                            ->where('chapter_students.model_id',$request->lessonCode)
                                            ->delete();

                $content = DB::table('content')->where('content.lessons_ID',$lesson->lessoncode)->get();

                foreach($content as $contentRow){
                    if($contentRow->parent_content_ID != 0){

                        $scorm_data_2004 = DB::table('scorm_data_2004')
                                        ->where('scorm_data_2004.users_LOGIN',$user->id)
                                        ->where('scorm_data_2004.content_ID',$contentRow->id)
                                        ->first();
                        
                        if(!empty($scorm_data_2004)){

                        $scorm_data_2004_reset = DB::table('scorm_data_2004_reset')
                                                ->insert([
                                                    'id' => $scorm_data_2004->id,
                                                    'content_ID' => $scorm_data_2004->content_ID,
                                                    'users_LOGIN' => $scorm_data_2004->users_LOGIN,
                                                    'timestamp' => $scorm_data_2004->timestamp,
                                                    'lesson_location' => $scorm_data_2004->lesson_location,
                                                    'maxtimeallowed' => $scorm_data_2004->maxtimeallowed,
                                                    'timelimitaction' => $scorm_data_2004->timelimitaction,
                                                    'masteryscore' => $scorm_data_2004->masteryscore,
                                                    'datafromlms' => $scorm_data_2004->datafromlms,
                                                    'entry' => $scorm_data_2004->entry,
                                                    'total_time' => $scorm_data_2004->total_time,
                                                    'comments' => $scorm_data_2004->comments,
                                                    'comments_from_lms' => $scorm_data_2004->comments_from_lms,
                                                    'success_status' => $scorm_data_2004->success_status,
                                                    'score' => $scorm_data_2004->score,
                                                    'attempt' => $scorm_data_2004->attempt,
                                                    'scorm_exit' => $scorm_data_2004->scorm_exit,
                                                    'minscore' => $scorm_data_2004->minscore,
                                                    'maxscore' => $scorm_data_2004->maxscore,
                                                    'score_scaled' => $scorm_data_2004->score_scaled,
                                                    'suspend_data' => $scorm_data_2004->suspend_data,
                                                    'completion_status' => $scorm_data_2004->completion_status,
                                                    'progress_measure' => $scorm_data_2004->progress_measure,
                                                    'lesson_status' => $scorm_data_2004->lesson_status,
                                                    'cocd' => $scorm_data_2004->cocd,
                                                    ]);
                    
                        $scorm_data_2004_delete = DB::table('scorm_data_2004')
                                                ->where('scorm_data_2004.users_LOGIN',$user->id)
                                                ->where('scorm_data_2004.content_ID',$contentRow->id)
                                                ->delete();
                        }
                                  
                    }

                                        
                    $scorm_progress_information = DB::table('scorm_sequencing_activity_progress_information')
                                                    ->where('scorm_sequencing_activity_progress_information.users_LOGIN',$user->id)
                                                    ->where('scorm_sequencing_activity_progress_information.content_ID',$contentRow->id)
                                                    ->first();
                                    
                    if(!empty($scorm_progress_information)){


                    $scorm_progress_information_reset = DB::table('scorm_sequencing_activity_progress_information_reset')
                                            ->insert([
                                                'content_ID' => $scorm_progress_information->content_ID,
                                                'users_LOGIN' => $scorm_progress_information->users_LOGIN,
                                                'activity_progress_status' => $scorm_progress_information->activity_progress_status,
                                                'activity_attempt_count' => $scorm_progress_information->activity_attempt_count,
                                                ]);
                                        
                    
                    $scorm_progress_information_delete = DB::table('scorm_sequencing_activity_progress_information')
                                                    ->where('scorm_sequencing_activity_progress_information.users_LOGIN',$user->id)
                                                    ->where('scorm_sequencing_activity_progress_information.content_ID',$contentRow->id)
                                                    ->delete();
                    }

                    $scorm_state_information = DB::table('scorm_sequencing_activity_state_information')
                                                    ->where('scorm_sequencing_activity_state_information.users_LOGIN',$user->id)
                                                    ->where('scorm_sequencing_activity_state_information.content_ID',$contentRow->id)
                                                    ->first();

                    if(!empty($scorm_state_information)){

                    
                    $scorm_state_information_reset = DB::table('scorm_sequencing_activity_state_information_reset')
                                                ->insert([
                                                'lessons_ID' => $scorm_state_information->lessons_ID,
                                                'content_ID' => $scorm_state_information->content_ID,
                                                'users_LOGIN' => $scorm_state_information->users_LOGIN,
                                                'is_suspended' => $scorm_state_information->is_suspended,
                                                'is_active' => $scorm_state_information->is_active,
                                                ]);
                    
                    $scorm_state_information_delete = DB::table('scorm_sequencing_activity_state_information')
                                                    ->where('scorm_sequencing_activity_state_information.users_LOGIN',$user->id)
                                                    ->where('scorm_sequencing_activity_state_information.content_ID',$contentRow->id)
                                                    ->delete();
                    }

                }
                
                if(!empty($scorm_data_2004)){


                $lesson_reset_tracking = DB::table('lesson_reset_tracking')
                                        ->insert([
                                            'lesson_reset_by' => auth()->user()->id,
                                            'user_id' => $user->id,
                                            'course_id' => $lesson->course_id,
                                            'lesson_id' => $lesson->id,
                                            'marks_before_reset' => $scorm_data_2004->score,                                            
                                            ]);
                }else{

                    $lesson_reset_tracking = DB::table('lesson_reset_tracking')
                                        ->insert([
                                            'lesson_reset_by' => auth()->user()->id,
                                            'user_id' => $userID,
                                            'course_id' => $lesson->course_id,
                                            'lesson_id' => $lesson->id,
                                            'marks_before_reset' => null,                                            
                                            ]);

                }

                                            //dump($user,$chapterStudents,$lesson,$content,$scorm_data_2004,$scorm_progress_information,$scorm_state_information); 
                                            
                }

            }

            Session::flash('alert-class', 'alert-success'); 

            return redirect()->back()->with('message', 'Attempts Successfully resetted');
       
                
    }
    public function resetLessonAttemptsUser(Request $request){
        $data = collect($request->userList)->transform(function($element){
            return json_decode($element,true);
        });
        $request->request->add(['data' => $data]);

        $request->validate(['userList' => 'array|required','data.*.user' => 'required|exists:users,id','data.*.lesson' => 'required|exists:lessons,id']);
        
        $successUsers=0;

        foreach($request->data as $data){

            $user_id = $data['user'];
            $lesson_id = $data['lesson'];

            $lesson = DB::table('lessons')
                        ->where('lessons.id',$lesson_id)
                        ->where('lessons.published',1)
                        ->first();

            $chapterStudents = DB::table('chapter_students')
                                    ->where('chapter_students.user_id',$user_id)
                                    ->where('chapter_students.model_id',$lesson_id)
                                    ->first();
            
            

            if(!empty($chapterStudents)){

                $successUsers++;

                $chapterStudents_reset = DB::table('chapter_students_reset')
                                        ->insert([
                                            'id' => $chapterStudents->id,
                                            'model_type' => $chapterStudents->model_type,
                                            'model_id' => $chapterStudents->model_id,
                                            'user_id' => $chapterStudents->user_id,
                                            'course_id' => $chapterStudents->course_id,
                                            'created_at' => $chapterStudents->created_at,
                                            'updated_at' => $chapterStudents->updated_at,
                                            'c_status' => $chapterStudents->c_status,
                                            ]);

                $chapterStudents_delete = DB::table('chapter_students')
                                            ->where('chapter_students.user_id',$user_id)
                                            ->where('chapter_students.model_id',$lesson_id)
                                            ->delete();

                $content = DB::table('content')->where('content.lessons_ID',$lesson->lessoncode)->get();

                foreach($content as $contentRow){
                    if($contentRow->parent_content_ID != 0){

                        $scorm_data_2004 = DB::table('scorm_data_2004')
                                        ->where('scorm_data_2004.users_LOGIN',$user_id)
                                        ->where('scorm_data_2004.content_ID',$contentRow->id)
                                        ->first();
                        
                        if(!empty($scorm_data_2004)){
                            $scorm_data_2004_reset = DB::table('scorm_data_2004_reset')
                                                        ->insert([
                                                            'id' => $scorm_data_2004->id,
                                                            'content_ID' => $scorm_data_2004->content_ID,
                                                            'users_LOGIN' => $scorm_data_2004->users_LOGIN,
                                                            'timestamp' => $scorm_data_2004->timestamp,
                                                            'lesson_location' => $scorm_data_2004->lesson_location,
                                                            'maxtimeallowed' => $scorm_data_2004->maxtimeallowed,
                                                            'timelimitaction' => $scorm_data_2004->timelimitaction,
                                                            'masteryscore' => $scorm_data_2004->masteryscore,
                                                            'datafromlms' => $scorm_data_2004->datafromlms,
                                                            'entry' => $scorm_data_2004->entry,
                                                            'total_time' => $scorm_data_2004->total_time,
                                                            'comments' => $scorm_data_2004->comments,
                                                            'comments_from_lms' => $scorm_data_2004->comments_from_lms,
                                                            'success_status' => $scorm_data_2004->success_status,
                                                            'score' => $scorm_data_2004->score,
                                                            'attempt' => $scorm_data_2004->attempt,
                                                            'scorm_exit' => $scorm_data_2004->scorm_exit,
                                                            'minscore' => $scorm_data_2004->minscore,
                                                            'maxscore' => $scorm_data_2004->maxscore,
                                                            'score_scaled' => $scorm_data_2004->score_scaled,
                                                            'suspend_data' => $scorm_data_2004->suspend_data,
                                                            'completion_status' => $scorm_data_2004->completion_status,
                                                            'progress_measure' => $scorm_data_2004->progress_measure,
                                                            'lesson_status' => $scorm_data_2004->lesson_status,
                                                            'cocd' => $scorm_data_2004->cocd,
                                                            ]);

                            $scorm_data_2004_delete = DB::table('scorm_data_2004')
                                                    ->where('scorm_data_2004.users_LOGIN',$user_id)
                                                    ->where('scorm_data_2004.content_ID',$contentRow->id)
                                                    ->delete();



                        } 
                    }

                                        
                    $scorm_progress_information = DB::table('scorm_sequencing_activity_progress_information')
                                                    ->where('scorm_sequencing_activity_progress_information.users_LOGIN',$user_id)
                                                    ->where('scorm_sequencing_activity_progress_information.content_ID',$contentRow->id)
                                                    ->first();

                    if(!empty($scorm_progress_information)){

                        $scorm_progress_information_reset = DB::table('scorm_sequencing_activity_progress_information_reset')
                                            ->insert([
                                                'content_ID' => $scorm_progress_information->content_ID,
                                                'users_LOGIN' => $scorm_progress_information->users_LOGIN,
                                                'activity_progress_status' => $scorm_progress_information->activity_progress_status,
                                                'activity_attempt_count' => $scorm_progress_information->activity_attempt_count,
                                                ]);
                    
                        $scorm_progress_information_delete = DB::table('scorm_sequencing_activity_progress_information')
                                                    ->where('scorm_sequencing_activity_progress_information.users_LOGIN',$user_id)
                                                    ->where('scorm_sequencing_activity_progress_information.content_ID',$contentRow->id)
                                                    ->delete();

                    }                             
                    

                    $scorm_state_information = DB::table('scorm_sequencing_activity_state_information')
                                                    ->where('scorm_sequencing_activity_state_information.users_LOGIN',$user_id)
                                                    ->where('scorm_sequencing_activity_state_information.content_ID',$contentRow->id)
                                                    ->first();

                    if(!empty($scorm_state_information)){

                        $scorm_state_information_reset = DB::table('scorm_sequencing_activity_state_information_reset')
                                                ->insert([
                                                'lessons_ID' => $scorm_state_information->lessons_ID,
                                                'content_ID' => $scorm_state_information->content_ID,
                                                'users_LOGIN' => $scorm_state_information->users_LOGIN,
                                                'is_suspended' => $scorm_state_information->is_suspended,
                                                'is_active' => $scorm_state_information->is_active,
                                                ]);
                    
                        $scorm_state_information_delete = DB::table('scorm_sequencing_activity_state_information')
                                                    ->where('scorm_sequencing_activity_state_information.users_LOGIN',$user_id)
                                                    ->where('scorm_sequencing_activity_state_information.content_ID',$contentRow->id)
                                                    ->delete();

                    }


                }

                if(!empty($scorm_data_2004)){

                    $lesson_reset_tracking = DB::table('lesson_reset_tracking')
                                        ->insert([
                                            'lesson_reset_by' => auth()->user()->id,
                                            'user_id' => $user_id,
                                            'course_id' => $lesson->course_id,
                                            'lesson_id' => $lesson->id,
                                            'marks_before_reset' => $scorm_data_2004->score,                                            
                                            ]);
                }else{

                    $lesson_reset_tracking = DB::table('lesson_reset_tracking')
                                        ->insert([
                                            'lesson_reset_by' => auth()->user()->id,
                                            'user_id' => $user_id,
                                            'course_id' => $lesson->course_id,
                                            'lesson_id' => $lesson->id,
                                            'marks_before_reset' => null,                                            
                                            ]);

                }

                //dump($user,$chapterStudents,$lesson,$content,$scorm_data_2004,$scorm_progress_information,$scorm_state_information); 
                                            
                }

        }

        Session::flash('alert-class', 'alert-success'); 

        return redirect()->back()->with('message', 'Lesson Progress Successfully resetted for '.$successUsers.' Users');
       
                
    }
    public function resetAttemptsViewGeneralUser(Request $request){

        $tracks = DB::table('tracks')->where('tracks.status',1)->where('tracks.department_id',1)->where('published',1)->get();

        return view('backend.lessons.resetAttemptsGeneralUser',compact('tracks'));
        
    }
    public function getLessonsGeneralUser(Request $request){
        $request->validate(['cCode' => 'required|exists:courses,id']);
        $userId = auth()->user()->id;

        $lessons = DB::table('lessons')
                ->join('chapter_students','chapter_students.model_id','lessons.id')
                ->where('chapter_students.user_id',$userId)
                ->where('lessons.course_id',$request->cCode)
                ->where('lessons.published',1)
                ->get();

        return json_encode($lessons);
 
                
    }
    public function getCoursesGeneralUser(Request $request){

        $request->validate(['tCode' => 'required|exists:tracks,id']);
        $userId = auth()->user()->id;

        $certificates = DB::table('certificates')->where('user_id',$userId)->pluck('course_id')->toArray();

        $courses = DB::table('chapter_students')
                    ->join('courses','chapter_students.course_id','courses.id')
                    ->where('chapter_students.user_id',$userId)
                    //->where('chapter_students.c_status',0)
                    ->where('courses.published',1)
                    ->where('courses.track_id',$request->tCode)
                    ->whereNotIn('chapter_students.course_id',$certificates)
                    ->groupBy('courses.id')
                    ->orderBy('courses.title')
                    ->get();

        return json_encode($courses);
      
                
    }
    public function resetAttemptsControllerGeneralUser(Request $request){
        
        $request->validate(['lessons.*' => 'required|exists:lessons,id']);

        //`chapter_students`  `scorm_data_2004` `scorm_sequencing_activity_progress_information`*2  `scorm_sequencing_activity_state_information`*2  Delete these
        //make copies of these tables and add data to them when deleting these
        $userID = auth()->user()->id;

        foreach($request->lessons as $lessonsVal){
            
            $lesson = DB::table('lessons')
                            ->where('lessons.id',$lessonsVal)
                            ->where('lessons.published',1)
                            ->first();

            $chapterStudents = DB::table('chapter_students')
                                    ->where('chapter_students.user_id',$userID)
                                    ->where('chapter_students.model_id',$lessonsVal)
                                    ->first();

            if(!empty($chapterStudents)){
            $chapterStudents_reset = DB::table('chapter_students_reset')
                                    ->insert([
                                        'id' => $chapterStudents->id,
                                        'model_type' => $chapterStudents->model_type,
                                        'model_id' => $chapterStudents->model_id,
                                        'user_id' => $chapterStudents->user_id,
                                        'course_id' => $chapterStudents->course_id,
                                        'created_at' => $chapterStudents->created_at,
                                        'updated_at' => $chapterStudents->updated_at,
                                        'c_status' => $chapterStudents->c_status,
                                        ]);

            $chapterStudents_delete = DB::table('chapter_students')
                                        ->where('chapter_students.user_id',$userID)
                                        ->where('chapter_students.model_id',$lessonsVal)
                                        ->delete();

            $content = DB::table('content')->where('content.lessons_ID',$lesson->lessoncode)->get();

            foreach($content as $contentRow){
                if($contentRow->parent_content_ID != 0){

                    $scorm_data_2004 = DB::table('scorm_data_2004')
                                    ->where('scorm_data_2004.users_LOGIN',$userID)
                                    ->where('scorm_data_2004.content_ID',$contentRow->id)
                                    ->first();
                    
                    if(!empty($scorm_data_2004)){

                    $scorm_data_2004_reset = DB::table('scorm_data_2004_reset')
                                            ->insert([
                                                'id' => $scorm_data_2004->id,
                                                'content_ID' => $scorm_data_2004->content_ID,
                                                'users_LOGIN' => $scorm_data_2004->users_LOGIN,
                                                'timestamp' => $scorm_data_2004->timestamp,
                                                'lesson_location' => $scorm_data_2004->lesson_location,
                                                'maxtimeallowed' => $scorm_data_2004->maxtimeallowed,
                                                'timelimitaction' => $scorm_data_2004->timelimitaction,
                                                'masteryscore' => $scorm_data_2004->masteryscore,
                                                'datafromlms' => $scorm_data_2004->datafromlms,
                                                'entry' => $scorm_data_2004->entry,
                                                'total_time' => $scorm_data_2004->total_time,
                                                'comments' => $scorm_data_2004->comments,
                                                'comments_from_lms' => $scorm_data_2004->comments_from_lms,
                                                'success_status' => $scorm_data_2004->success_status,
                                                'score' => $scorm_data_2004->score,
                                                'attempt' => $scorm_data_2004->attempt,
                                                'scorm_exit' => $scorm_data_2004->scorm_exit,
                                                'minscore' => $scorm_data_2004->minscore,
                                                'maxscore' => $scorm_data_2004->maxscore,
                                                'score_scaled' => $scorm_data_2004->score_scaled,
                                                'suspend_data' => $scorm_data_2004->suspend_data,
                                                'completion_status' => $scorm_data_2004->completion_status,
                                                'progress_measure' => $scorm_data_2004->progress_measure,
                                                'lesson_status' => $scorm_data_2004->lesson_status,
                                                'cocd' => $scorm_data_2004->cocd,
                                                ]);
                
                    $scorm_data_2004_delete = DB::table('scorm_data_2004')
                                            ->where('scorm_data_2004.users_LOGIN',$userID)
                                            ->where('scorm_data_2004.content_ID',$contentRow->id)
                                            ->delete();
                    }
                                
                }

                                    
                $scorm_progress_information = DB::table('scorm_sequencing_activity_progress_information')
                                                ->where('scorm_sequencing_activity_progress_information.users_LOGIN',$userID)
                                                ->where('scorm_sequencing_activity_progress_information.content_ID',$contentRow->id)
                                                ->first();
                                
                if(!empty($scorm_progress_information)){


                $scorm_progress_information_reset = DB::table('scorm_sequencing_activity_progress_information_reset')
                                        ->insert([
                                            'content_ID' => $scorm_progress_information->content_ID,
                                            'users_LOGIN' => $scorm_progress_information->users_LOGIN,
                                            'activity_progress_status' => $scorm_progress_information->activity_progress_status,
                                            'activity_attempt_count' => $scorm_progress_information->activity_attempt_count,
                                            ]);
                                    
                
                $scorm_progress_information_delete = DB::table('scorm_sequencing_activity_progress_information')
                                                ->where('scorm_sequencing_activity_progress_information.users_LOGIN',$userID)
                                                ->where('scorm_sequencing_activity_progress_information.content_ID',$contentRow->id)
                                                ->delete();
                }

                $scorm_state_information = DB::table('scorm_sequencing_activity_state_information')
                                                ->where('scorm_sequencing_activity_state_information.users_LOGIN',$userID)
                                                ->where('scorm_sequencing_activity_state_information.content_ID',$contentRow->id)
                                                ->first();

                if(!empty($scorm_state_information)){

                
                $scorm_state_information_reset = DB::table('scorm_sequencing_activity_state_information_reset')
                                            ->insert([
                                            'lessons_ID' => $scorm_state_information->lessons_ID,
                                            'content_ID' => $scorm_state_information->content_ID,
                                            'users_LOGIN' => $scorm_state_information->users_LOGIN,
                                            'is_suspended' => $scorm_state_information->is_suspended,
                                            'is_active' => $scorm_state_information->is_active,
                                            ]);
                
                $scorm_state_information_delete = DB::table('scorm_sequencing_activity_state_information')
                                                ->where('scorm_sequencing_activity_state_information.users_LOGIN',$userID)
                                                ->where('scorm_sequencing_activity_state_information.content_ID',$contentRow->id)
                                                ->delete();
                }

            }
            
            if(!empty($scorm_data_2004)){


            $lesson_reset_tracking = DB::table('lesson_reset_tracking')
                                    ->insert([
                                        'lesson_reset_by' => auth()->user()->id,
                                        'user_id' => $userID,
                                        'course_id' => $lesson->course_id,
                                        'lesson_id' => $lesson->id,
                                        'marks_before_reset' => $scorm_data_2004->score,                                            
                                        ]);
            }else{

                $lesson_reset_tracking = DB::table('lesson_reset_tracking')
                                    ->insert([
                                        'lesson_reset_by' => auth()->user()->id,
                                        'user_id' => $userID,
                                        'course_id' => $lesson->course_id,
                                        'lesson_id' => $lesson->id,
                                        'marks_before_reset' => null,                                            
                                        ]);

            }
                                        
            }

        }

        Session::flash('alert-class', 'alert-success'); 

        return redirect()->back()->with('message', 'Attempts Successfully resetted');
                
    }
}
