<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Auth\User;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseTimeline;
use App\Models\Media;
use App\Models\Ministry;
use App\Models\Departments; 
use App\Models\SubCategories;
use App\Models\CourseMinistry;
use App\Models\CourseDepartment;
use DB;
use function foo\func;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCoursesRequest;
use App\Http\Requests\Admin\UpdateCoursesRequest;
use App\Http\Controllers\Traits\FileUploadTrait;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Designations;

class CoursesController extends Controller
{
    use FileUploadTrait;

    /**
     * Display a listing of Course.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct() {
        if(isset(auth()->user()->id)){
            if (auth()->user()->is_admin != 1 && !auth()->user()->isAdmin()) {
              return abort(401);
            }
        }
    }
    
    public function index()
    {
        /*
        if (!Gate::allows('course_access')) {
            return abort(401);
        }
        */
        if (request('show_deleted') == 1) {
            if (!Gate::allows('course_delete')) {
                return abort(401);
            }
            $courses = Course::onlyTrashed()->get();
        } else {
            $courses = Course::get();
        }

        return view('backend.courses.index', compact('courses'));
    }

    /**
     * Display a listing of Courses via ajax DataTable.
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
        
        $courses = "";
        $lessons="";
        $tests="";
        $questions="";
        $course_preview = "";
        //Remove ->ofTeacher() in all to give access for hq admin
        
        $track_id = DB::table('user_tracks')->where('user_id', '=', auth()->user()->id)->pluck('track_id')->toArray();
        if (request('show_deleted') == 1) {
            if (!Gate::allows('course_delete')) {
                return abort(401);
            }
            $courses = Course::onlyTrashed()
                ->whereHas('category')->whereHas('subcategory')
                ->with(['categoryCourse','subcategory'])
                ->orderBy('created_at', 'desc')->whereIn('track_id',$track_id)->get();

        } else if (request('teacher_id') != "") {
            $id = request('teacher_id');
            $courses = Course::whereHas('category')->whereHas('subcategory')
                ->with(['categoryCourse','subcategory'])
                ->whereHas('teachers', function ($q) use ($id) {
                    $q->where('course_user.user_id', '=', $id);
                })->orderBy('created_at', 'desc')->whereIn('track_id',$track_id)->get();
        } else if (request('cat_id') != "") {
            $id = request('cat_id');
            $courses = Course::whereHas('category')->whereHas('subcategory')
                ->with(['categoryCourse','subcategory'])

                ->where('category_id', '=', $id)->whereIn('track_id',$track_id)->orderBy('created_at', 'desc')->get();
        }
         else {
            $courses = Course::whereHas('category')->whereHas('subcategory')
                ->with(['categoryCourse','subcategory'])

                ->orderBy('created_at', 'desc')->whereIn('track_id',$track_id)->get();

        }


        if (auth()->user()->can('course_view')) {
            $has_view = true;
        }
        if (auth()->user()->can('course_edit')) {
            $has_edit = true;
        }
        if (auth()->user()->can('lesson_delete')) {
            $has_delete = true;
        }
        

        return DataTables::of($courses)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.courses', 'label' => 'lesson', 'value' => base64_encode($q->id)]);
                }
                if ($has_view) {
                    $view = view('backend.datatable.action-view')
                        ->with(['route' => route('admin.courses.show', ['course' => base64_encode($q->id)])])->render();
                }
                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.courses.edit', ['course' => base64_encode($q->id)])])
                        ->render();
                    $view .= $edit;
                }

                if ($has_delete) {
                    $delete = view('backend.datatable.action-delete')
                        ->with(['route' => route('admin.courses.destroy', ['course' => base64_encode($q->id)])])
                        ->render();
                    $view .= $delete;
                }
                
                if($q->published == 1){
                    $type = 'action-unpublish';
                }else{
                    $type = 'action-publish';
                }
                
                if($q->scorm_course == 1){
                    if ($q->course_status == 'processing') {
                        $parser = '<a href="' . config('app.scorm_url') . 'libs/parser.php?cid=' .$q->coursecode. '" class="btn btn-xs btn-warning text-white mb-1">P</a>';
                        $view .= $parser;
                    }
                    if ($q->course_status == 'ready') {
                        $parser = '<a href="' . config('app.scorm_url') . 'libs/purge-course.php?cid=' .$q->coursecode. '" class="btn btn-xs btn-warning text-white mb-1">P</a>';
                        $view .= $parser;
                    }
                }
                if($q->scorm_course == 1){
                    $edit = view('backend.datatable.action-course-mode')
                        ->with(['route' => route('admin.courses-scrom.show', ['course' => $q->id])])
                        ->render();
                    $view .= $edit;
                    // $parser = '<a href="' . url('/') . '/course-mode/update/' .$q->id. '" class="btn btn-xs btn-info text-white mb-1">M</a>';
                    // $view .= $parser;
                }

                $view .= view('backend.datatable.'.$type)
                    ->with(['route' => route('admin.courses.publish', ['id' => base64_encode($q->id)])])->render();
                return $view;

            })
            // ->editColumn('teachers', function ($q) {
            //     $teachers = "";
            //     foreach ($q->teachers as $singleTeachers) {
            //         $teachers .= '<span class="label label-info label-many">' . $singleTeachers->name . ' </span>';
            //     }
            //     return $teachers;
            // })
            ->addColumn('lessons', function ($q) {
                $lessons = '<a href="' . route('admin.lessons.create', ['course_id' => base64_encode($q->id)]) . '" class="btn btn-success mb-1"><i class="fa fa-plus-circle"></i></a>  <a href="' . route('admin.lessons.index', ['course_id' => base64_encode($q->id)]) . '" class="btn mb-1 btn-warning text-white"><i class="fa fa-arrow-circle-right"></a>';
                return $lessons;
            })
            ->addColumn('tests', function ($q) {
                $tests = '<a href="' . route('admin.tests.create', ['course_id' => base64_encode($q->id)]).'" class="btn btn-success mb-1"><i class="fa fa-plus-circle"></i></a>  <a href="' . route('admin.tests.index', ['course_id' => base64_encode($q->id)]) . '" class="btn mb-1 btn-warning text-white"><i class="fa fa-arrow-circle-right"></a>';
                return $tests;
            })
            ->addColumn('questions', function ($q) {
                $questions = '<a href="' . route('admin.questions.create'). '" class="btn btn-success mb-1"><i class="fa fa-plus-circle"></i></a>  <a href="' . route('admin.questions.index') . '" class="btn mb-1 btn-warning text-white"><i class="fa fa-arrow-circle-right"></a>';
                return $questions;
            })
            ->addColumn('course_preview', function ($q) {
                $course_preview = '<a href="' . route('courses.show', [$q->slug]). '" class="btn btn-success mb-1" target="_blank">Course Preview</a>'  ;
                return $course_preview;
            })
            ->editColumn('course_image', function ($q) {
                return ($q->course_image != null) ? '<img height="50px" src="' . asset('storage/uploads/' . $q->course_image) . '">' : 'N/A';
            })
            ->editColumn('status', function ($q) {
                $text = "";
                $text = ($q->published == 1) ? "<p class='text-white mb-1 font-weight-bold text-center bg-dark p-1 mr-1' >" . trans('labels.backend.courses.fields.published') . "</p>" : "";
                $text .= ($q->featured == 1) ? "<p class='text-white mb-1 font-weight-bold text-center bg-warning p-1 mr-1' >" . trans('labels.backend.courses.fields.featured') . "</p>" : "";
                $text .= ($q->trending == 1) ? "<p class='text-white mb-1 font-weight-bold text-center bg-success p-1 mr-1' >" . trans('labels.backend.courses.fields.trending') . "</p>" : "";
                $text .= ($q->popular == 1) ? "<p class='text-white mb-1 font-weight-bold text-center bg-primary p-1 mr-1' >" . trans('labels.backend.courses.fields.popular') . "</p>" : "";
                return $text;
            })
            ->addColumn('scormstatus', function ($q) {
                $text = $q->course_status;
                if($text != null && $q->scorm_course == 1){
                    return ucfirst($text);
                } else {
                    return '';
                }
            })
            ->addColumn('coursemode', function ($q) {
                $text = $q->course_mode;
                if($text != null && $q->scorm_course == 1){
                    return ucfirst($text);
                } else {
                    return '';
                }
            })
            ->editColumn('price', function ($q) {
                if ($q->free == 1) {
                    return trans('labels.backend.courses.fields.free');
                }
                return $q->price;
            })
            ->addColumn('category', function ($q) {
                return $q->categoryCourse->name;
            })
            ->addColumn('sub_category', function ($q) {
                return $q->subcategory->name;
            })

            ->addColumn('c_type', function ($q) {
                return DB::table('course_mod_type')->where('id', '=', $q->course_mod_type)->pluck('type')->toArray();
                
            })
            ->rawColumns(['teachers', 'lessons','tests','questions','course_preview', 'course_image', 'actions', 'status', 'scormstatus','c_type'])
            ->make();
    }


    /**
     * Show the form for creating new Course.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        /*
        if (!Gate::allows('course_create')) {
            return abort(401);
        }
        */
        $teachers = \App\Models\Auth\User::whereHas('roles', function ($q) {
            $q->where('role_id', 2);
        })->get()->pluck('name', 'id');
    if(auth()->user()->isAdmin()){
        $categories = Category::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
       // $ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id')->prepend('Please select', '');
       // $departments = Departments::where('status', '=', 1)->pluck('department_name', 'id');
        $subcategories = SubCategories::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
        $difficulty=DB::table('course_difficulty')->select('*')->where('status',1)->get();
        $course_type=DB::table('course_type')->select('*')->where('status',1)->where('id',2)->get();

        $course_enrollment_type=DB::table('course_enrollment_type')->select('*')->where('status',1)->get();
        $tracksc =  DB::table('tracks')->select('tracks.name as name', 'tracks.id as track_id')->where('status', 1)->orderBy('name','desc')->pluck('name', 'track_id')->prepend('Please select', '');
    }else{
        $userId = auth()->user()->id;
        $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
        $deptId = $userdetails[0]->department_id;
        $minId = $userdetails[0]->ministry_id;

        $categories = Category::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
       // $ministry = Ministry::where('status', '=', 1)->where('id',$minId)->pluck('ministry_name', 'id');
        
       // $departments = Departments::where('status', '=', 1)->where('id',$deptId)->pluck('department_name', 'id');
        $subcategories = SubCategories::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
        $difficulty = DB::table('course_difficulty')->select('*')->where('status',1)->get();
        $course_type = DB::table('course_type')->select('*')->where('status',1)->where('id',2)->get();

        $course_enrollment_type=DB::table('course_enrollment_type')->select('*')->where('status',1)->get();
        $tracksc =  DB::table('tracks')->select('tracks.name as name', 'tracks.id as track_id')->where('status', 1)->orderBy('name','desc')->pluck('name', 'track_id')->prepend('Please select', '');
    }

        $c_type = DB::table('course_mod_type')->where('status', '=', 1)->pluck('type','id')->toArray();
        return view('backend.courses.create', compact('tracksc','teachers', 'categories','subcategories','difficulty','course_type','course_enrollment_type','c_type'));
    
        
    }
    // public function create()
    // {
    //     /*
    //     if (!Gate::allows('course_create')) {
    //         return abort(401);
    //     }
    //     */
    //     $teachers = \App\Models\Auth\User::whereHas('roles', function ($q) {
    //         $q->where('role_id', 2);
    //     })->get()->pluck('name', 'id');
    // if(auth()->user()->isAdmin()){
    //     $categories = Category::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
    //     $ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id')->prepend('Please select', '');
    //     $departments = Departments::where('status', '=', 1)->pluck('department_name', 'id');
    //     $subcategories = SubCategories::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
    //     $difficulty=DB::table('course_difficulty')->select('*')->where('status',1)->get();
    //     $course_type=DB::table('course_type')->select('*')->where('status',1)->where('id',2)->get();

    //     $course_enrollment_type=DB::table('course_enrollment_type')->select('*')->where('status',1)->get();
    // }else{
    //     $userId = auth()->user()->id;
    //     $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
    //     $deptId = $userdetails[0]->department_id;
    //     $minId = $userdetails[0]->ministry_id;

    //     $categories = Category::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
    //     $ministry = Ministry::where('status', '=', 1)->where('id',$minId)->pluck('ministry_name', 'id');
        
    //     $departments = Departments::where('status', '=', 1)->where('id',$deptId)->pluck('department_name', 'id');
    //     $subcategories = SubCategories::where('status', '=', 1)->pluck('name', 'id')->prepend('Please select', '');
    //     $difficulty=DB::table('course_difficulty')->select('*')->where('status',1)->get();
    //     $course_type=DB::table('course_type')->select('*')->where('status',1)->where('id',2)->get();

    //     $course_enrollment_type=DB::table('course_enrollment_type')->select('*')->where('status',1)->get();
    // }
    //     return view('backend.courses.create', compact('teachers', 'categories','ministry','departments','subcategories','difficulty','course_type','course_enrollment_type'));
    
        
    // }
    /**
     * Store a newly created Course in storage.
     *
     * @param  \App\Http\Requests\StoreCoursesRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCoursesRequest $request)
    {       
        /*
        if (!Gate::allows('course_create')) {
            return abort(401);
        }
        */
        $request->validate([
            'course_image' => 'image|mimes:jpeg,png,jpg,gif,svg'
        ]);

        $validatedData = $request->validate([
            'crt_designation_id' => 'required',
        ]);
        //dd($request->all());
        //$request->input('start_date') = date('yyyy-mm-dd', strtotime($request->input('start_date')));
        $request->start_date = date('Y-m-d', strtotime(htmlspecialchars($request->start_date)));
        $ministry_id = array_filter((array)htmlspecialchars($request->input('ministry_id')));
        $department_id = array_filter((array)htmlspecialchars($request->input('department_id')));
        $designnationid =  $request->input('crt_designation_id');
        
        
        $request->request->add(['ministry_id' => htmlspecialchars(base64_decode($request->ministry_id))]);
        $request->request->add(['department_id' => htmlspecialchars(base64_decode($request->department_id))]);
        $request->request->add(['track_id' => htmlspecialchars(base64_decode($request->track_id))]);
        $request->request->add(['category_id' => htmlspecialchars(base64_decode($request->category_id))]);
        $request->request->add(['sub_cat_id' => htmlspecialchars(base64_decode($request->sub_cat_id))]);
        $request->request->add(['difficulty_id' => htmlspecialchars(base64_decode($request->difficulty_id))]);
        $request->created_by = auth()->user()->id;
        $request = $this->saveFiles($request);

        $course = Course::create($request->all());
        $courseid = $course->id;
        
            for($i=0;$i<count($designnationid);$i++)
            {
                DB::table('course_designation')->insert(
                    ['designation_id' => htmlspecialchars(base64_decode($designnationid[$i])), 'course_id' => $courseid]
                );
            }
       
        //Saving  videos
        if ($request->media_type != "") {
            $model_type = Course::class;
            $model_id = $course->id;
            $size = 0;
            $media = '';
            $url = '';
            $video_id = '';
            $name = $course->title . ' - video';

            if (($request->media_type == 'youtube') || ($request->media_type == 'vimeo')) {
                $video = $request->video;
                $url = $video;
                $video_id = array_last(explode('/', $request->video));
                $media = Media::where('url', $video_id)
                    ->where('type', '=', $request->media_type)
                    ->where('model_type', '=', 'App\Models\Course')
                    ->where('model_id', '=', $course->id)
                    ->first();
                $size = 0;

            } elseif ($request->media_type == 'upload') {
                if ($request->video_file != null) {
                    $url = url('storage/uploads/'.$request->video_file);
                    $video_id = $request->video_file;
                    $media = Media::where('type', '=', $request->media_type)
                        ->where('model_type', '=', 'App\Models\Lesson')
                        ->where('model_id', '=', $course->id)
                        ->first();

                }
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
                //         ->where('model_id', '=', $course->id)
                //         ->first();
                // }
            } else if ($request->media_type == 'embed') {
                $url = $request->video;
                $filename = $course->title . ' - video';
            }

            if ($media == null) {
                $media = new Media();
                $media->model_type = $model_type;
                $media->model_id = $model_id;
                $media->name = $name;
                $media->url = $url;
                $media->type = $request->media_type;
                $media->file_name = $video_id;
                $media->size = 0;
                $media->save();
            }
        }


        if (($request->slug == "") || $request->slug == null) {
            $course->slug = \Illuminate\Support\Str::slug($request->title);
            $course->save();
        }
        if ((int)$request->price == 0) {
            $course->price = NULL;
            $course->save();
            $insertedId = $course->id;
        }

        $ministry_id = array_filter((array)$request->input('ministry_id')); 
       foreach ($ministry_id as $key) {
        $courseministry = new CourseMinistry;
        $courseministry->ministry_id=$key;
        $courseministry->course_id=$insertedId; 
        $courseministry->save();
        }
        $department_id = array_filter((array)$request->input('department_id'));
         foreach ($department_id as $key) {
        $coursedepartment = new CourseDepartment;
        $coursedepartment->department_id=$key;
        $coursedepartment->course_id=$insertedId;
        $coursedepartment->save();
        }


        $teachers = \Auth::user()->isAdmin() ? array_filter((array)$request->input('teachers')) : [\Auth::user()->id];
        $course->teachers()->sync($teachers);


        return redirect()->route('admin.courses.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }


    /**
     * Show the form for editing Course.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)   
    {   
        /*
        if (!Gate::allows('course_edit')) { 
            return abort(401);  
        } 
        */ 
        $id = base64_decode($id); 
        $teachers = \App\Models\Auth\User::whereHas('roles', function ($q) {    
            $q->where('role_id', 2);    
        })->get()->pluck('name', 'id'); 

        

    if(auth()->user()->isAdmin()){
        $course = Course::findOrFail($id);
      //  $ministry = Ministry::where('status', '=', 1)->pluck('ministry_name', 'id')->prepend('Please select', '');  
        //$departments = Departments::where('status', '=', 1)->pluck('department_name', 'id');  
        
        $difficulty=DB::table('course_difficulty')->where('status',1)->pluck('name', 'id')->prepend('Please select', '');   
        $course_type=DB::table('course_type')->where('status',1)->pluck('name', 'id')->prepend('Please select', ''); 
        $course_enrollment_type=DB::table('course_enrollment_type')->where('status',1)->pluck('name', 'id')->prepend('Please select', '');
        $departments = Departments::where('status', '=', 1)->pluck('department_name', 'id');    
        
        
        $designation = Designations::where('status', '=', 1)->where('parent_designation_id', '!=','0')->pluck('designation', 'id');
        $track=DB::table('tracks')->where('status',1)->pluck('name', 'id')->prepend('Please select', ''); 

        $categories = Category::where('status', '=', 1)->where('track_id',$course->track_id)->pluck('name', 'id'); 
        $subcategories = SubCategories::where('status', '=', 1)->where('cat_id',$course->category_id)->pluck('name', 'id')->prepend('Please select', ''); 
    }else{
        $course = Course::findOrFail($id);
        $userId = auth()->user()->id;
        $userdetails = DB::table('user_details')->where('user_id', '=', $userId)->get();
        $deptId = $userdetails[0]->department_id;
        $minId = $userdetails[0]->ministry_id;

        $usertrack = DB::table('user_details')
        				->join('user_tracks','user_tracks.user_id','=','user_details.user_id')
        				->where('user_details.user_id', '=', $userId)->first();

        $usertracked	= $usertrack->track_id;			

        //$categories = Category::where('status', '=', 1) ->where('track_id', '=', $usertracked)->where('department_id', '=', $deptId)->pluck('name', 'id');   
        $categories = Category::where('status', '=', 1)->where('track_id',$course->track_id)->pluck('name', 'id'); 

        //$ministry = Ministry::where('status', '=', 1)->where('id', '=', $minId)->pluck('ministry_name', 'id');  
        //$departments = Departments::where('status', '=', 1)->pluck('department_name', 'id');  
        $subcategories = SubCategories::where('status', '=', 1)->where('cat_id',$course->category_id)->pluck('name', 'id')->prepend('Please select', ''); 
        $difficulty=DB::table('course_difficulty')->where('status',1)->pluck('name', 'id')->prepend('Please select', '');   
        $course_type=DB::table('course_type')->where('status',1)->pluck('name', 'id')->prepend('Please select', ''); 
        $course_enrollment_type=DB::table('course_enrollment_type')->where('status',1)->pluck('name', 'id')->prepend('Please select', '');
        $departments = Departments::where('status', '=', 1)->where('id', '=', $deptId)->pluck('department_name', 'id');    
        
        $designation = Designations::where('status', '=', 1)->where('parent_designation_id', '!=','0')->pluck('designation', 'id');

        $track=DB::table('tracks')->join('user_tracks','tracks.id','=','user_tracks.track_id')->where('status',1)->where('department_id',$deptId)->where('user_tracks.user_id',$userId)->pluck('tracks.name', 'tracks.id'); 
    }


        // $coursedesignation = DB::table('course_designation')
        //                     ->join('designations','course_designation.designation_id','=','designations.id')
        //                     ->select('designations.designation','designations.id')
        //                     ->where('course_designation.course_id','=',$id)               
        //                     ->get();

                            $coursedesignation = DB::table('course_designation')
                            ->where('course_designation.course_id','=',$id)               
                            ->pluck('designation_id');
         
        $course_ministry = DB::table("course_ministry")->where('course_id',$id)->select("ministry_id")->get();  
        $ministryArr = array(); 
        foreach ($course_ministry as $key => $value) {  
            $ministryArr[] = $value->ministry_id;   
        }   
        $course_department = DB::table("course_department")->where('course_id',$id)->select("department_id")->get();    
        $deptArr = array(); 
        foreach ($course_department as $key => $value) {    
            $deptArr[] = $value->department_id; 
        }   
        
        $c_type = DB::table('course_mod_type')->where('status', '=', 1)->pluck('type','id')->toArray();
       

        $desig = DB::table("course_designation")
                    ->select("course_id","designation_id")
                    ->pluck('course_id','designation_id');
        return view('backend.courses.edit', compact('course', 'teachers', 'categories',  'subcategories', 'difficulty', 'course_type','ministryArr','deptArr','course_enrollment_type','coursedesignation','designation','desig','track','c_type'));   
    }
    
    /**
     * Update Course in storage.
     *
     * @param  \App\Http\Requests\UpdateCoursesRequest $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCoursesRequest $request, $id)
    {
        /*
        if (!Gate::allows('course_edit')) {
            return abort(401);
        }
        */

        $request->validate([
            'course_image' => 'image|mimes:jpeg,png,jpg,gif,svg'
        ]);

        $course = Course::findOrFail($id);
        $request = $this->saveFiles($request);
        $designnationid = $request->input('crt_designation_id');
        //$designnationid =  base64_decode($designnationid1);
        $validatedData = $request->validate([
            'crt_designation_id' => 'required',
        ]);
        
        //dd($request->all());
        //$request->input('start_date') = date('yyyy-mm-dd', strtotime($request->input('start_date')));
         DB::table('course_designation')->where('course_id', $id)->delete();
        for($i=0;$i<count($designnationid);$i++)
        {

            DB::table('course_designation')
            ->Insert(['designation_id' => base64_decode($designnationid[$i]), 'course_id' => $id]);
            //->where('course_id',$id)
            //->updateOrInsert(['designation_id' => base64_decode($designnationid[$i]), 'course_id' => $id]);
        }
            
        //Saving  videos
        if ($request->media_type != "" || $request->media_type  != null) {
            if($course->mediavideo){
                if($request->video_file != null){
                    $course->mediavideo->delete();
                }
            }
            $model_type = Course::class;
            $model_id = $course->id;
            $size = 0;
            $media = '';
            $url = '';
            $video_id = '';
            $name = $course->title . ' - video';
            $media = $course->mediavideo;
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
                    $filename = $course->title . ' - video';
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

                if ($request->video_file != null) {

                    $media = Media::where('type', '=', $request->media_type)
                        ->where('model_type', '=', 'App\Models\Course')
                        ->where('model_id', '=', $course->id)
                        ->first();

                    if ($media == null) {
                        $media = new Media();
                    }
                    $media->model_type = $model_type;
                    $media->model_id = $model_id;
                    $media->name = $name;
                    $media->url = url('storage/uploads/'.$request->video_file);
                    $media->type = $request->media_type;
                    $media->file_name = $request->video_file;
                    $media->size = 0;
                    $media->save();

                }
            }
        }

        if($request->course_image == ''){
            $dataCourse = array(
                'ministry_id' => base64_decode($request->ministry_id),
                'department_id' => base64_decode($request->department_id),
                'track_id' => base64_decode($request->track_id),
                'category_id' => base64_decode($request->category_id),
                'sub_cat_id' => base64_decode($request->sub_cat_id),
                'difficulty_id' => base64_decode($request->difficulty_id),
                'course_type_id' => $request->course_type_id,
                // 'course_enrollment_type_id' => $request->course_enrollment_type_id,
                'title' => $request->title,
                'short_name' => $request->short_name,
                'description' => $request->description,
                'start_date' => date('Y-m-d', strtotime($request->start_date)),
                'published' => $request->published,
                'featured' => $request->featured,
                'trending' => $request->trending,
                'popular' => $request->popular,
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'meta_keywords' => $request->meta_keywords,
                'statuss' => $request->statuss,
                'course_mod_type' => $request->course_mod_type,
                'igot_course_url' => $request->igot_course_url,
                'created_by' => auth()->user()->id,
            );
        } else {
            $dataCourse = array(
                'ministry_id' => base64_decode($request->ministry_id),
                'department_id' => base64_decode($request->department_id),
                'track_id' => base64_decode($request->track_id),
                'category_id' => base64_decode($request->category_id),
                'sub_cat_id' => base64_decode($request->sub_cat_id),
                'difficulty_id' => base64_decode($request->difficulty_id),
                'course_type_id' => $request->course_type_id,
                // 'course_enrollment_type_id' => $request->course_enrollment_type_id,
                'title' => $request->title,
                'short_name' => $request->short_name,
                'description' => $request->description,
                'start_date' => date('Y-m-d', strtotime($request->start_date)),
                'published' => $request->published,
                'featured' => $request->featured,
                'trending' => $request->trending,
                'popular' => $request->popular,
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'meta_keywords' => $request->meta_keywords,
                'course_image' => $request->course_image,
                'statuss' => $request->statuss,
                'course_mod_type' => $request->course_mod_type,
                'igot_course_url' => $request->igot_course_url,
                'created_by' => auth()->user()->id,
            );
            
        }
      
       
        $course->update($dataCourse);
        $course_ministryUpdate =  DB::table('course_ministry')
              ->where(['course_id' => $id])
              ->update(['ministry_id' => base64_decode($request->ministry_id)]);
              
        if (($request->slug == "") || $request->slug == null) {
            $course->slug = \Illuminate\Support\Str::slug($request->title);
            $course->save();
        }
        if ((int)$request->price == 0) {
            $course->price = NULL;
            $course->save();
        }

        $teachers = \Auth::user()->isAdmin() ? array_filter((array)$request->input('teachers')) : [\Auth::user()->id];
        $course->teachers()->sync($teachers);

        return redirect()->route('admin.courses.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    }


    /**
     * Display Course.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        /*
        if (!Gate::allows('course_view')) {
            return abort(401);
        }
        */
        $id = base64_decode($id);
        $teachers = User::get()->pluck('name', 'id');
        $lessons = \App\Models\Lesson::where('course_id', $id)->get();
        $tests = \App\Models\Test::where('course_id', $id)->get();

        $course = Course::findOrFail($id);
        $courseTimeline = $course->courseTimeline()->orderBy('sequence', 'asc')->get();

        return view('backend.courses.show', compact('course', 'lessons', 'tests', 'courseTimeline'));
    }


    /**
     * Remove Course from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        /*
        if (!Gate::allows('course_delete')) {
            return abort(401);
        }
        */
        $id = base64_decode($id);
        $course = Course::findOrFail($id);
        if($course->published == 1){
            return redirect()->route('admin.courses.index')->withFlashDanger('Cannot Delete Published Course, Please Unpublish the Course First');
        }
        else if ($course->students->count() >= 1) {
            return redirect()->route('admin.courses.index')->withFlashDanger(trans('alerts.backend.general.delete_warning'));
        } 
	    else if($course->lessons->count() > 0){
            return redirect()->route('admin.courses.index')->withFlashDanger('Cannot Delete Course, course has 1 or more lessons remaining');
        } 
        else {
    
                // ///////////////////////////////////////////
                // $storePath = '/storage/uploads/scrom';
                // File::deleteDirectory(public_path($storePath.'/'.$course->course_path.'/'.$course->course_filename));
                // ///////////////////////////////////////////
                // $course->delete();

                // DB::table('courses')
                // ->where('id', $id)
                // ->update(array('published' => '0'));

                $storePath = '/storage/uploads/scrom';
                $lessonCount = $course->lessons->count();
                if($lessonCount != 0){
                    foreach($course->lessons as $lesson){
                        if(!empty($lesson->lesson_path) && $lesson->lesson_path != ""){
                            File::deleteDirectory(public_path($storePath.'/'.$course->course_path.'/'.$lesson->lesson_path));
                        }
                        $lesson->delete();
                    }
                }
                $course->delete();
            }


        return redirect()->route('admin.courses.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    /**
     * Delete all selected Course at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        /*
        if (!Gate::allows('course_delete')) {
            return abort(401);
        }
        */
        if ($request->input('ids')) {
            $entries = Course::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }


    /**
     * Restore Course from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        /*
        if (!Gate::allows('course_delete')) {
            return abort(401);
        }
        */
        $course = Course::onlyTrashed()->findOrFail($id);
        $course->restore();

        return redirect()->route('admin.courses.index')->withFlashSuccess(trans('alerts.backend.general.restored'));
    }

    /**
     * Permanently delete Course from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function perma_del($id)
    {
        /*
        if (!Gate::allows('course_delete')) {
            return abort(401);
        }
        */
        $course = Course::onlyTrashed()->findOrFail($id);

                    ///////////////////////////////////////////
        $storePath = '/storage/uploads/scrom';
        File::deleteDirectory(public_path($storePath.'/'.$course->course_path));
        ///////////////////////////////////////////
        $course->forceDelete();

        return redirect()->route('admin.courses.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
    }

    /**
     * Permanently save Sequence from storage.
     *
     * @param  Request
     */
    public function saveSequence(Request $request)
    {
        /*
        if (!Gate::allows('course_edit')) {
            return abort(401);
        }
        */
        foreach ($request->list as $item) {
            $courseTimeline = CourseTimeline::find($item['id']);
            $courseTimeline->sequence = $item['sequence'];
            $courseTimeline->save();
        }

        return 'success';
    }


    /**
     * Publish / Unpublish courses
     *
     * @param  Request
     */
    public function publish($id)
    {
        /*
        if (!Gate::allows('course_edit')) {
            return abort(401);
        }
        */
        $id = base64_decode($id);
        $course = Course::findOrFail($id);
        if ($course->published == 1) {
            $course->published = 0;
        } else {
            $course->published = 1;
        }
        $course->save();

        return back()->withFlashSuccess(trans('alerts.backend.general.updated'));
    }
    
    
    ////////////////////////////////////////////////////////////////////////////Filter-function-mqr

   
 
}
