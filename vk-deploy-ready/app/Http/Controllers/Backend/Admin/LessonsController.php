<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Aicc\Models\AiccHacpSession;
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

use Illuminate\Support\Facades\Input;
use Validator;
use Auth;
use DB;
use phpDocumentor\Reflection\Types\Null_;
use Zip;
use Illuminate\Support\Str;
use Storage;

class LessonsController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of Lesson.
     *
     * @return \Illuminate\Http\Response
     */
    
     public function index(Request $request)
     {
         $id = base64_decode($request->course_id);
         $courses = [];
         $checkType = Course::has('category')->where(['id' => $id])->pluck('course_mod_type');
     
         // Check if $checkType is not empty
         if ($checkType->isEmpty()) {
             // Handle the case where no matching course was found
             return redirect()->back()->with('error', 'No course found with the provided ID.');
         }
     
         $type = $checkType[0];
     
         if ($type == 1) {
             $courses = Course::has('category')->where(['course_mod_type' => 1])->pluck('title', 'id')->prepend('Please select', '');
         } elseif ($type == 2) {
             $courses = Course::has('category')->where(['course_mod_type' => 2])->pluck('title', 'id')->prepend('Please select', '');
         }
     
         return view('backend.lessons.index', compact('courses', 'type'));
     }
     

    /**
     * Display a listing of Lessons via ajax DataTable.
     *
     * @return \Illuminate\Http\Response
     */
    public function getData(Request $request)
    {
       
        if(!($request->ajax())){
            abort('404');
        }

        $has_view = true;
        $has_delete = true;
        $has_edit = true;
        $lessons = "";
        $lessons = Lesson::whereIn('course_id', Course::pluck('id'));


        if ($request->course_id != "") {
            $lessons = $lessons->where('course_id', (int)base64_decode($request->course_id))->orderBy('created_at', 'desc')->get();
        }

        if ($request->show_deleted == 1) {
            if (!Gate::allows('lesson_delete')) {
                return abort(401);
            }
            $lessons = Lesson::query()->with('course')->orderBy('created_at', 'desc')->onlyTrashed()->get();
        }


        if (auth()->user()->can('lesson_view')) {
            $has_view = true;
        }
        if (auth()->user()->can('lesson_edit')) {
            $has_edit = true;
        }
        if (auth()->user()->can('lesson_delete')) {
            $has_delete = true;
        }

        return DataTables::of($lessons)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.lessons', 'label' => 'lesson', 'value' => base64_encode($q->id)]);
                }
                if ($has_view) {
                    $view = view('backend.datatable.action-view')
                        ->with(['route' => route('admin.lessons.show', ['lesson' => base64_encode($q->id)])])->render();
                }
                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.lessons.edit', ['lesson' => base64_encode($q->id)])])
                        ->render();
                    $view .= $edit;
                }

                
                if($q->scorm_lesson == 1){
                    if ($q->lesson_status == 'processing') {
                        $parser = '<a href="' . config('app.scorm_url') . 'libs/parser.php?cid=' .$q->lessoncode. '&type=lesson" class="btn btn-xs btn-warning text-white mb-1 mr-1">P</a>';
                        $view .= $parser;
                    }
                    if ($q->lesson_status == 'ready') {
                        $parser = '<a href="' . config('app.scorm_url') . 'libs/purge-course.php?cid=' .$q->lessoncode. '&course_id='.base64_encode($q->course_id).'&type=lesson" class="btn btn-xs btn-warning text-white mb-1 mr-1">P</a>';
                        $view .= $parser;
                    }
                }

                if($q->scorm_lesson == 1){
                    $edit = view('backend.datatable.action-course-mode')
                        ->with(['route' => route('admin.lessons.modechange', ['id' => base64_encode($q->id)])])
                        ->render();
                    $view .= $edit;
                }
                

                if ($has_delete) {
                    $popupHtml = '<div class=\'heading-title\'>This will delete the Following Lesson:</div><br><div class=\'subtit-container\'><div class=\'subtitle-textClass\'>Course Name:</div><div class=\'course-text\'>'.$q->course->title.'</div></div><div class=\'subtit-container\'><div class=\'subtitle-textClass\'>Lesson Name:</div><div class=\'red-text\'>'.$q->title.'</div></div>';
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.lessons.destroy', ['lesson' => base64_encode($q->id)]),'html' => $popupHtml])
                        ->render();
                    $view .= $delete;
                }

                // if (auth()->user()->can('test_view')) {
                //     if ($q->test != "") {
                //         $view .= '<a href="' . route('admin.tests.index', ['lesson_id' => $q->id]) . '" class="btn btn-success btn-block mb-1">' . trans('labels.backend.tests.title') . '</a>';
                //     }
                // }

                return $view;

            })
            // 
            ->addColumn('scormstatus', function ($q) {
                $text = $q->lesson_status;
                if($text != null && $q->scorm_lesson == 1){
                    return ucfirst($text);
                } else {
                    return '';
                }
            })
            ->addColumn('coursemode', function ($q) {
                $text = $q->lesson_mode;
                if($text != null && $q->scorm_lesson == 1){
                    return ucfirst($text);
                } else {
                    return '';
                }
            })
            ->addColumn('bulkActions',function($q){
                // ($q->published == 1) ? ($disabledStatus = 1) : ($disabledStatus = Null);
                // $checkbox = view('backend.datatable.checkbox')->with(['value' => $q->id,'disabled' => $disabledStatus])->render();
                $checkbox = view('backend.datatable.checkbox')->with(['value' => $q->id])->render();

                return $checkbox;
            })
            // 
            ->editColumn('course', function ($q) {
                return ($q->course) ? $q->course->title : 'N/A';
            })
            ->editColumn('lesson_image', function ($q) {
                return ($q->lesson_image != null) ? '<img height="50px" src="' . asset('storage/uploads/' . $q->lesson_image) . '">' : 'N/A';
            })
            ->editColumn('free_lesson', function ($q) {
                return ($q->free_lesson == 1) ? "Yes" : "No";
            })
            ->editColumn('published', function ($q) {
                return ($q->published == 1) ? "Yes" : "No";
            })
            ->rawColumns(['lesson_image', 'actions', 'scormstatus', 'coursemode','bulkActions'])
            ->make();
    }

    /**
     * Show the form for creating new Lesson.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(request $request)
    {
       $id = base64_decode($request->course_id);
       $courses = [];
       $checkType = Course::has('category')->where(['id' => $id])->pluck('course_mod_type');
       $type = $checkType[0];
       if($checkType[0] == 1){
            $courses = Course::has('category')->where(['course_mod_type' => 1])->pluck('title', 'id')->prepend('Please select', '');
       }

       if($checkType[0] == 2){
           $courses = Course::has('category')->where(['course_mod_type' => 2])->pluck('title', 'id')->prepend('Please select', '');
       }

        
        return view('backend.lessons.create', compact('courses','type'));
    }

    /**
     * Store a newly created Lesson in storage.
     *
     * @param  \App\Http\Requests\StoreLessonsRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreLessonsRequest $request)
    {

        if ($request->hasFile('lesson_scrom_file')) {
            $lessonFileName = pathinfo($request->file('lesson_scrom_file')->getClientOriginalName(), PATHINFO_FILENAME);
            $lessontime = time();
            $request->request->add([
                'lesson_license_id' => $lessontime, //1122,
                'lesson_filename'   => $lessonFileName,
                'file_size'         => $request->file('lesson_scrom_file')->getSize(),
                'uploaded_time'     => $lessontime, //time(),
                'lesson_path'       => $lessontime,
                'lessoncode'        => $lessontime,
                'lesson_id'         => $lessonFileName,
                'scorm_lesson'      => $request->lesson_type != 3 ? 1 : null,
                'created_by'         => auth()->user()->id,
                'statuss'            => $request->statuss,
                'lesson_attempt'     => $request->lesson_attempt,
                'videominutes'       => $request->videominutes,
            ]);

            if ($request->lesson_type == 2) {
                ///////////////////////////////////////////
                $storePath = '/storage/uploads/scrom';

                File::makeDirectory(public_path() . $storePath . '/' . $request->lesson_path, 0775, true);

                $xFile = $request->file('lesson_scrom_file');
                $xFileData = $xFile->getClientOriginalName();
                $xFile->move(public_path($storePath . '/' . $request->lesson_path), $xFileData);

                $Path = public_path($storePath . '/' . $request->lesson_path . '/' . $xFileData);

                $zip = Zip::open($Path);
                $zip->extract(public_path($storePath . '/' . $request->lesson_path . '/' . $request->lesson_filename));
                $zip->close();

                $XMLFile = public_path() . $storePath . '/' . $request->lesson_path . '/' . $request->lesson_filename . '/imsmanifest.xml';
                if (file_exists($XMLFile)) {
                    $xml = simplexml_load_file($XMLFile);
                    $XMLschema              = (string)$xml->metadata->schema;
                    $XMLschemaversion       = (string)$xml->metadata->schemaversion;
                    if ($XMLschemaversion == "") {
                        File::delete(public_path($storePath . '/' . $request->lesson_path . '/' . $request->lesson_filename) . '.zip');
                        File::deleteDirectory(public_path($storePath . '/' . $request->lesson_path . '/' . $request->lesson_filename));
                        $request->request->add(['lesson_status' => 'invalid']);
                    } else {
                        $request->request->add(['lesson_status' => 'processing']);
                    }
                    if ($request->lesson_status == "processing") {
                        $request->request->add([
                            'lesson_version'    => $XMLschema == 'ADL SCORM' ? $XMLschemaversion : '',
                            'lesson_schema'     => $XMLschema,
                            // 'lesson_id'         => $this->file_name_with_no_ext($name),
                            // 'uploaded_bytes'    => $uploaded_bytes,
                            // 'coursecode'        => time(),
                        ]);
                    }
                } else {

                    File::delete(public_path($storePath . '/' . $request->lesson_filename) . '.zip');
                    File::deleteDirectory(public_path($storePath . '/' . $request->lesson_filename));
                    // return response()->json([
                    //     'success'   => false,
                    //     'message'   => 'Invalid Scrom Package!',
                    // ]);
                    return redirect()->route('admin.lessons.index', ['course_id' => base64_encode($request->course_id)])->withFlashSuccess(__('alerts.backend.general.invalid_scorm_package'));
                }
            }
        }

            $lesson = Lesson::create(array_merge($request->except('downloadable_files', 'lesson_image')
                ,['position' => Lesson::where('course_id', $request->course_id)->max('position') + 1]));
			
            // Handle Aicc course Upload and parsing here
            if($request->lesson_type == 3)
            {
                $aiccDto = new \App\Aicc\Dto\AiccPackageDto($request->file('lesson_scrom_file'),$lesson);
                \App\Aicc\Services\AiccPackageInstallService::installPackage($aiccDto);
                
            }
			
            //Saving  videos
            if ($request->media_type != "") {
                $model_type = Lesson::class;
                $model_id = $lesson->id;
                $size = 0;
                $media = '';
                $url = '';
                $video_id = '';
                $name = $lesson->title . ' - video';

                if (($request->media_type == 'youtube') || ($request->media_type == 'vimeo')) {
                    $video = $request->video;
                    $url = $video;
                    $video_id = array_last(explode('/', $request->video));
                    $media = Media::where('url', $video_id)
                        ->where('type', '=', $request->media_type)
                        ->where('model_type', '=', 'App\Models\Lesson')
                        ->where('model_id', '=', $lesson->id)
                        ->first();
                    $size = 0;

                } elseif ($request->media_type == 'upload') {

                    // if (\Illuminate\Support\Facades\Request::hasFile('video_file')) {
                    //     $file = \Illuminate\Support\Facades\Request::file('video_file');
                    //     $filename = time() . '-' . $file->getClientOriginalName();
                    //     $size = $file->getSize() / 1024;
                    //     $path = public_path() . '/storage/uploads/';
                    //     $file->move($path, $filename);

                    //     $video_id = $filename;
                    //     $url = asset('storage/uploads/' . $filename);

                    //     $media = Media::where('type', '=', $request->media_type)
                    //         ->where('model_type', '=', 'App\Models\Lesson')
                    //         ->where('model_id', '=', $lesson->id)
                    //         ->first();
                    // }

                    if ($request->chunk_video_name != '') {

                        $filename = $request->chunk_video_name;
                        $size =$request->fileSize;
                        $video_id = $filename;
                        $url = asset('storage/uploads/' . $filename);
                        $media = Media::where('type', '=', $request->media_type)
                            ->where('model_type', '=', 'App\Models\Lesson')
                            ->where('model_id', '=', $lesson->id)
                            ->first();
                    }



                } else if ($request->media_type == 'embed') {
                    $url = $request->video;
                    $filename = $lesson->title . ' - video';
                }

                if ($media == null) {
                    $media = new Media();
                    $media->model_type = $model_type;
                    $media->model_id = $model_id;
                    $media->name = $name;
                    $media->url = $url;
                    $media->type = $request->media_type;
                    $media->file_name = $video_id;
                    $media->size = $size;
                    $media->save();
                }
            }
			
			

            if(isset($request->downloadable_files) || isset($request->add_pdf)){
                $request = $this->saveAllFiles($request, 'downloadable_files', Lesson::class, $lesson);
            }

            if(isset($request->lesson_image)){
                $request = $this->saveAllLessonImage($request, 'lesson_image', Lesson::class, $lesson);
            }
			

            if (($request->slug == "") || $request->slug == null) {
                $lesson->slug = Str::slug($request->title);
                $lesson->save();
            }

            $sequence = 1;
            if (!empty($lesson->course->courseTimeline)) {
                $sequence = $lesson->course->courseTimeline->max('sequence');
                $sequence = $sequence + 1;
            }

            if ($lesson->published == 1) {
                $timeline = CourseTimeline::where('model_type', '=', Lesson::class)
                    ->where('model_id', '=', $lesson->id)
                    ->where('course_id', $request->course_id)->first();
                if ($timeline == null) {
                    $timeline = new CourseTimeline();
                }
                $timeline->course_id = $request->course_id;
                $timeline->model_id = $lesson->id;
                $timeline->practicetype = $request->practice_type;
                $timeline->model_type = Lesson::class;
                $timeline->sequence = $sequence;
                $timeline->save();
            }

        return redirect()->route('admin.lessons.index', ['course_id' => base64_encode($request->course_id)])->withFlashSuccess(__('alerts.backend.general.created'));
    }


    /**
     * Show the form for editing Lesson.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        /*
        if (!Gate::allows('lesson_edit')) {
            return abort(401);
        }
        */
        $id = base64_decode($id);
        $getCourse = Lesson::where('id', '=', $id)->pluck('course_id');
        $course_id = $getCourse[0];


        $courses = [];
        $checkType = Course::has('category')->where(['id' => $course_id])->pluck('course_mod_type');
        $type = $checkType[0];
        if($checkType[0] == 1){
                $courses = Course::has('category')->where(['course_mod_type' => 1])->pluck('title', 'id')->prepend('Please select', '');
        }

        if($checkType[0] == 2){
            $courses = Course::has('category')->where(['course_mod_type' => 2])->pluck('title', 'id')->prepend('Please select', '');
        }


        $videos = '';
        // $courses = Course::has('category')->get()->pluck('title', 'id')->prepend('Please select', '');

        $lesson = Lesson::with('media')->findOrFail($id);
        if ($lesson->media) {
            $videos = $lesson->media()->where('media.type', '=', 'YT')->pluck('url')->implode(',');
        }
        

        return view('backend.lessons.edit', compact('lesson', 'courses', 'videos','type'));
    }

     // Function to convert ISO 8601 duration to a large hours format
     function iso8601ToCustomFormat($iso8601Duration) {
        // Parse the ISO 8601 duration manually
        $pattern = '/P(?:([0-9]+)D)?(?:T(?:(?:([0-9]+)H)?(?:([0-9]+)M)?(?:([0-9]+)S)?)?)?/';
        preg_match($pattern, $iso8601Duration, $matches);

        // Extract hours, minutes, and seconds
        $days = isset($matches[1]) ? (int)$matches[1] : 0;
        $hours = isset($matches[2]) ? (int)$matches[2] : 0;
        $minutes = isset($matches[3]) ? (int)$matches[3] : 0;
        $seconds = isset($matches[4]) ? (int)$matches[4] : 0;

        // Calculate total hours
        $totalHours = ($days * 24) + $hours;
        
        // Format the output as 'hours:minutes:seconds'
        $formattedTime = sprintf('%d:%02d:%02d', $totalHours, $minutes, $seconds);

        return $formattedTime;
    }

    /**
     * Update Lesson in storage.
     *
     * @param  \App\Http\Requests\UpdateLessonsRequest $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateLessonsRequest $request, $id)
    {
           
         //Check if the lesson type indicates a SCORM file and requires conversion to AICC
        // scorm_data_2004 to aicc_hacp_sessions
        if ($request->lesson_types == 3) {
            $lesson = DB::table('lessons')->where('lesson_type',2)->where('id', $id)->select('lesson_license_id','id','course_id')->first();
            if ($lesson) {
                $content_ids = DB::table('content')
                    ->where('lessons_ID', $lesson->lesson_license_id)
                    ->pluck('id');

                if ($content_ids->isNotEmpty()) {
                    $scorm_status = DB::table('scorm_data_2004')
                        ->where('move_status', 0)
                        ->whereNotNull('lesson_status')
                        ->whereIn('content_ID', $content_ids)
                        ->get(['users_LOGIN', 'lesson_status', 'content_ID','score','total_time']);


                    $insertData = [];
                    foreach ($scorm_status as $val) {
                        $cmtStatus = DB::table('chapter_students')->where(['model_id' => $lesson->id,'course_id' => $lesson->course_id, 'user_id'=> $val->users_LOGIN])->select('c_status')->first();
                        if ($cmtStatus) {
                            $lessonStatus = $cmtStatus->c_status == 1 ? 'Completed' : 'Incompleted';
                        } else {
                            $lessonStatus = 'Incompleted'; // or handle as needed
                        }

                        $time = $this->iso8601ToCustomFormat($val->total_time);
                        $score = empty($val->score) ? '0' : $val->score;
                        $insertData[] = [
                            'session_id' => Str::uuid(),
                            'lesson_id' => $id,
                            'user_id' => $val->users_LOGIN,
                            'credit' => 'c',
                            'lesson_status' => $lessonStatus,
                            'score' => $score.',100,0',
                            'time' => $time,
                        ];
                    }

                    if (!empty($insertData)) {
                        AiccHacpSession::insert($insertData);
                        $content_ids = $scorm_status->pluck('content_ID')->unique();
                        DB::table('scorm_data_2004')
                            ->where('move_status', 0)
                            ->whereIn('content_ID', $content_ids)
                            ->update(['move_status' => 1]);
                            DB::table('chapter_students')->where(['model_id' => $lesson->id,'course_id' => $lesson->course_id])->update(['model_type' => "App\Models\Lesson"]);
                    }
                }
            }
        }
        
        if($request->lesson_types==2 || $request->lesson_types == 3){

            if($request->hasFile('lesson_scrom_file')){
                $lessonFileName = pathinfo($request->file('lesson_scrom_file')->getClientOriginalName(), PATHINFO_FILENAME);
                $lessontime=time();
                $request->request->add([
                    'lesson_license_id' => $lessontime,//1122,
                    'lesson_filename'   => $lessonFileName,
                    'file_size'         => $request->file('lesson_scrom_file')->getSize(),
                    'uploaded_time'     => $lessontime,//time(),
                    'lesson_path'       => $lessontime,
                    'lessoncode'        => $lessontime,
                    'lesson_id'         => $lessonFileName,
                    'scorm_lesson'      => $request->lesson_types == 3 ? 3 : 1,
                    'created_by'        => auth()->user()->id,
                    'statuss'            => $request->statuss,                    
                    'lesson_attempt'     => $request->lesson_attempt,
                    'videominutes'       => $request->videominutes,
                    'lesson_type'        => $request->lesson_types,
                ]);
        
                ///////////////////////////////////////////
                $storePath = '/storage/uploads/scrom';
                if($request->hasFile('lesson_scrom_file') && $request->lesson_types == 2){

                File::makeDirectory(public_path() . $storePath.'/'.$request->lesson_path, 0777,true);
                        //echo 'i m here';die;
                        $xFile = $request->file('lesson_scrom_file');
                        $xFileData = $xFile->getClientOriginalName();
                        $xFile->move(public_path($storePath.'/'.$request->lesson_path), $xFileData);
        
                        $Path = public_path($storePath.'/'.$request->lesson_path.'/'.$xFileData);

                        $zip = Zip::open($Path);
                        $zip->extract(public_path($storePath.'/'.$request->lesson_path.'/'.$request->lesson_filename));
                        $zip->close();

                        $XMLFile = public_path().$storePath.'/'.$request->lesson_path.'/'.$request->lesson_filename.'/imsmanifest.xml';
                        if(file_exists($XMLFile)){

                            $xml=simplexml_load_file($XMLFile);
                            $XMLschema              = (string)$xml->metadata->schema;
                            $XMLschemaversion       = (string)$xml->metadata->schemaversion;
                            if($XMLschemaversion==""){
                                File::delete(public_path($storePath.'/'.$request->lesson_path.'/'.$request->lesson_filename).'.zip');
                                File::deleteDirectory(public_path($storePath.'/'.$request->lesson_path.'/'.$request->lesson_filename));
                                $request->request->add(['lesson_status'=>'invalid']);
                            } else {
                                $request->request->add(['lesson_status'=>'processing']);
                            }
                            if($request->lesson_status=="processing"){
                                $request->request->add([
                                    'lesson_version'    => $XMLschema == 'ADL SCORM'?$XMLschemaversion:'',
                                    'lesson_schema'     => $XMLschema,
                                    // 'lesson_id'         => $this->file_name_with_no_ext($name),
                                    // 'uploaded_bytes'    => $uploaded_bytes,
                                    // 'coursecode'        => time(),
                                ]);
                            }

                        } elseif($request->lesson_types == 2) {
                            
                            File::delete(public_path($storePath.'/'.$request->lesson_filename).'.zip');
                            File::deleteDirectory(public_path($storePath.'/'.$request->lesson_filename));

                            // return response()->json([
                            //     'success'   => false,
                            //     'message'   => 'Invalid Scrom Package!',
                            // ]);
                            return redirect()->route('admin.lessons.index', ['course_id' => base64_encode($request->course_id)])->withFlashSuccess(__('alerts.backend.general.invalid_scorm_package'));
                        }    
                    }
    
            }
            $request->request->add(['course_id' => $request->course_id]);
            $lesson = Lesson::findOrFail($id);

            if(isset($request->lesson_image)){
                $request = $this->saveAllLessonImage($request, 'lesson_image', Lesson::class, $lesson);
            }

            $lesson->update($request->except('downloadable_files', 'lesson_image'));
            // handle aicc updates here
            if($request->lesson_types == 3 && $request->hasFile('lesson_scrom_file')) {
                $aiccDto = new \App\Aicc\Dto\AiccPackageDto($request->file('lesson_scrom_file'),$lesson);
                \App\Aicc\Services\AiccPackageInstallService::installPackage($aiccDto);
            }

            DB::table('lessons')->where('id', $id)->update(['lesson_type' => $request->lesson_types]);
        }else{
            /*
            $request->validate([
                'lesson_image' => 'image|mimes:jpeg,png,jpg,gif,svg',
                'add_pdf' => 'pdf|mimes:pdf',
                'add_audio' => 'mp3|mimes:mp3'
            ]);
            */
            $request->request->add(['course_id' => $request->course_id]);
            $lesson = Lesson::findOrFail($id);
            if(isset($request->lesson_image)){
                $request = $this->saveAllLessonImage($request, 'lesson_image', Lesson::class, $lesson);
            }
            $lesson->update($request->except('downloadable_files', 'lesson_image'));
            if (($request->slug == "") || $request->slug == null) {
                $lesson->slug = Str::slug($request->title);
                $lesson->save();
            }
            DB::table('lessons')->where('id', $id)->update(['lesson_type' => $request->lesson_types]);
            //Saving  videos
            if ($request->media_type != "") {
                $model_type = Lesson::class;
                $model_id = $lesson->id;
                $size = 0;
                $media = '';
                $url = '';
                $video_id = '';
                $name = $lesson->title . ' - video';
                $media = $lesson->mediavideo;
                if ($media == "") {
                    $media = new  Media();
                }
                if ($request->media_type != 'upload') {
                    if (($request->media_type == 'youtube') || ($request->media_type == 'vimeo')) {
                        $video = $request->video;
                        $url = $video;
                        $video_id = array_last(explode('/', $request->video));
                        $size = 0;

                    } else if ($request->media_type == 'embed') {
                        $url = $request->video;
                        $filename = $lesson->title . ' - video';
                    }
                    $media->model_type = $model_type;
                    $media->model_id = $model_id;
                    $media->name = $name;
                    $media->url = $url;
                    $media->type = $request->media_type;
                    $media->file_name = $video_id;
                    $media->size = 0;
                    $media->save();
                }

                if ($request->media_type == 'upload') {
                    if ($request->chunk_video_name != '') {
                        $filename = $request->chunk_video_name;
                        $size =$request->fileSize;
                        $video_id = $filename;
                        $url = asset('storage/uploads/' . $filename);

                        $media = Media::where('type', '=', $request->media_type)
                            ->where('model_type', '=', 'App\Models\Lesson')
                            ->where('model_id', '=', $lesson->id)
                            ->first();

                        if ($media == null) {
                            $media = new Media();
                        }
                        $media->model_type = $model_type;
                        $media->model_id = $model_id;
                        $media->name = $name;
                        $media->url = $url;
                        $media->type = $request->media_type;
                        $media->file_name = $video_id;
                        $media->size = $size;
                        $media->save();

                    }


                }
            }
            if($request->hasFile('add_pdf')){
                $pdf = $lesson->mediaPDF;
                if($pdf){
                    $pdf->delete();
                }
            }

            $request = $this->saveAllFiles($request, 'downloadable_files', Lesson::class, $lesson);

            $sequence = 1;
            if (count($lesson->course->courseTimeline) > 0) {
                $sequence = $lesson->course->courseTimeline->max('sequence');
                $sequence = $sequence + 1;
            }
            
            //DB::table('course_timeline')->where('course_id', $request->course_id)->update(['practicetype' => $request->practice_type]);
            if ((int)$request->published == 1) {
                $timeline = CourseTimeline::where('model_type', '=', Lesson::class)
                    ->where('model_id', '=', $lesson->id)
                    ->where('course_id', $request->course_id)->first();
                if ($timeline == null) {
                    $timeline = new CourseTimeline();
                }
                
                $timeline->course_id = $request->course_id;
                $timeline->model_id = $lesson->id;
                $timeline->practicetype = $request->practice_type;
                $timeline->model_type = Lesson::class;
                $timeline->sequence = $sequence;
                $timeline->save();
            }else{
                DB::table('course_timeline')->where('model_id',$lesson->id)->delete(); 
            }
        }

        


        return redirect()->route('admin.lessons.index', ['course_id' => base64_encode($request->course_id)])->withFlashSuccess(__('alerts.backend.general.updated'));
    }


    /**
     * Display Lesson.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        /*
        if (!Gate::allows('lesson_view')) {
            return abort(401);
        }
        */
        $id = base64_decode($id);
        $courses = Course::get()->pluck('title', 'id')->prepend('Please select', '');

        $tests = Test::where('lesson_id', $id)->get();

        $lesson = Lesson::findOrFail($id);

        

        return view('backend.lessons.show', compact('lesson', 'tests', 'courses'));
    }


    /**
     * Remove Lesson from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        /*
        if (!Gate::allows('lesson_delete')) {
            return abort(401);
        }
        */
        $id = base64_decode($id);
        $lesson = Lesson::findOrFail($id);
        $course = $lesson->course;
        $storePath = '/storage/uploads/scrom';

        if(!empty($lesson->lesson_path) && $lesson->lesson_path != ""){
            File::deleteDirectory(public_path($storePath.'/'.$course->course_path.'/'.$lesson->lesson_path));
        }
        $lesson->delete();

        DB::table('course_timeline')->where('model_id',$id)->delete();


        return back()->withFlashSuccess(__('alerts.backend.general.deleted'));
    }

    /**
     * Delete all selected Lesson at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        /*
        if (!Gate::allows('lesson_delete')) {
            return abort(401);
        }
        */
        if ($request->input('ids')) {
            $entries = Lesson::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }


    /**
     * Restore Lesson from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        /*
        if (!Gate::allows('lesson_delete')) {
            return abort(401);
        }
        */
        $lesson = Lesson::onlyTrashed()->findOrFail($id);
        $lesson->restore();

        return back()->withFlashSuccess(trans('alerts.backend.general.restored'));
    }

    /**
     * Permanently delete Lesson from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function perma_del($id)
    {
        /*
        if (!Gate::allows('lesson_delete')) {
            return abort(401);
        }
        */
        $lesson = Lesson::onlyTrashed()->findOrFail($id);

        if(File::exists(public_path('/storage/uploads/'.$lesson->lesson_image))) {
            File::delete(public_path('/storage/uploads/'.$lesson->lesson_image));
            File::delete(public_path('/storage/uploads/thumb/'.$lesson->lesson_image));
        }

        $timelineStep = CourseTimeline::where('model_id', '=', $id)
            ->where('course_id', '=', $lesson->course->id)->first();
        if($timelineStep){
            $timelineStep->delete();
        }

        $lesson->forceDelete();



        return back()->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    

    public function modeChange(Request $request, $id){
        /*
        if (!Gate::allows('lesson_edit')) {
            return abort(401);
        }
        */
        $id = base64_decode($id);
        $lesson = Lesson::findOrFail($id);
        if($lesson->lesson_mode == 'normal'){
            $lessonMode = 'browse';
        } else {
            $lessonMode = 'normal';
        }
        $lesson->lesson_mode = $lessonMode;
        $lesson->save();
        // $teachers = \Auth::user()->isAdmin() ? array_filter((array)$request->input('teachers')) : [\Auth::user()->id];
        // $lesson->teachers()->sync($teachers);

        return redirect()->route('admin.lessons.index', ['course_id' => base64_encode($lesson->course_id)])->withFlashSuccess(__('alerts.backend.general.updated_lesson_mode'));
        // return redirect()->route('admin.lessons.index')->withFlashSuccess(trans('alerts.backend.general.updated_lesson_mode'));
        
    }
    public function bulkActions(Request $request){
        if($request->method == 1){
            $lessonArray = $request->bulkCheck;
            foreach($lessonArray as $lessonId){
                $lesson = Lesson::findOrFail($lessonId);
                $lesson->published = '0';
                $lesson->update();
            }
            return back()->withFlashSuccess(__('Lessons Successfully Unpublished'));

        }else if($request->method == 2){
            $lessonArray = $request->bulkCheck;
            $deleteCount = 0;
            $storePath = '/storage/uploads/scrom';
            foreach($lessonArray as $lessonId){
                $lesson = Lesson::findOrFail($lessonId);
                if($lesson->published != 1){
                    $course = $lesson->course;
        
                    if(!empty($lesson->lesson_path) && $lesson->lesson_path != ""){
                        File::deleteDirectory(public_path($storePath.'/'.$course->course_path.'/'.$lesson->lesson_path));
                    }
                    $lesson->delete();
            
                    DB::table('course_timeline')->where('model_id',$lessonId)->delete();
                    $deleteCount++;
                }
            }
            if($deleteCount > 0){
                return back()->withFlashSuccess(__('alerts.backend.general.deleted'));
            }else{
                return back()->withFlashWarning(__('Published lessons were not deleted'));
            }
        }
    }


}
