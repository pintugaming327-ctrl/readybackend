<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreAgendaRequest;
use App\Http\Requests\Admin\UpdateAgendaRequest;
use App\Models\Designations;
use App\Models\Ministry;
use App\Models\Agenda;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use App\Models\Departments;

class AgendaController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        if (isset(auth()->user()->id)) {
            if (auth()->user()->is_admin != 1 && !auth()->user()->isAdmin()) {
                return abort(403);
            }
        }
    }

    public function index(Request $request)
    {
        $crt = base64_decode($request->crt);

        $years = DB::table('years')->get();
        /* For Office Location */
        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }
        $trainingfor = DB::table('crttrainings')->where('id', $crt)->value('training_for');

        $crtTitle = DB::table('crttrainings')->where('id', $crt)->value('title');
        $date = $request->date;

        return view('backend.agenda.index', compact('crt', 'officeLocation', 'date', 'crtTitle', 'trainingfor'));
    }

    /**
     * Display a listing of Courses via ajax DataTable.
     *
     * @return \Illuminate\Http\Response
     */
    public function getData(Request $request)
    {
        $crtId = base64_decode($request->crt);
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $agenda = "";
        $agenda = DB::table('agenda')
            ->where('crt_id', $crtId)
            ->select('agenda_date')
            ->orderByRaw("STR_TO_DATE(agenda_date,'%d-%m-%Y') asc")
            ->groupBy('agenda_date')
            ->get();

        $agendaArr = array();
        $cnt = 0;
        foreach ($agenda as $key => $value) {
            $trArr = array();
            $trArr['crt_id'] = $crtId;
            $trArr['agenda_date'] = date("d-m-Y", strtotime($value->agenda_date));
            $agendaArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $agenda = collect($agendaArr);


        if (auth()->user()->isAdmin()) {
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
        } elseif (auth()->user()->is_admin == 1) {
            $has_view = true;
            $has_edit = true;
            $has_delete = false;
            $has_publish = true;
            $has_unpublish = true;
        }

        return DataTables::of($agenda)
            ->addIndexColumn()
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";

                if ($has_edit) {
                    $edit = view('backend.datatable.action-edit')
                        ->with(['route' => route('admin.agenda.edit', ['date' => $q->agenda_date, 'crt' => base64_encode($q->crt_id)])])
                        ->render();
                    $edit = '<a href="' . url('user/agenda/' . $q->agenda_date . '/edit?crt=' . base64_encode($q->crt_id)) . '" class="btn btn-xs btn-success mb-1">Training Material</a>&nbsp;&nbsp;';
                    $view .= $edit;
                }

                //  $document = '<a href="'.url('/user/documents?date='.$q->agenda_date.'&crt='.base64_encode($q->crt_id)).'" class="btn btn-xs btn-warning mb-1">Training Schedule</a>';
                //  $view .= $document;

                return $view;
            })
            ->rawColumns(['actions', 'image'])
            ->make();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {

        $crts = DB::table('crttrainings')->where('id', base64_decode($request->crt))->select('start_date', 'end_date')->first();
        return view('backend.agenda.create', compact('crts'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAgendaRequest $request)
    {
        $cnt = count($request->input('session_duration_from'));
        $crtId = base64_decode($request->input('crt_id'));
        $agenda_date = $request->input('agenda_date');
        $session_duration_from = $request->input('session_duration_from');
        $session_duration_to = $request->input('session_duration_to');
        $type = $request->input('type');
        $title = $request->input('title');
        $speaker = $request->input('speaker');
        $resourse_person = $request->input('resource_person');


        for ($i = 0; $i < $cnt; $i++) {

            $agenda = new Agenda;
            $agenda->crt_id = $crtId;
            $agenda->agenda_date = $agenda_date;
            $agenda->session_duration_from = $session_duration_from[$i];
            $agenda->session_duration_to = $session_duration_to[$i];
            $agenda->type = $type[$i];
            $agenda->title = $title[$i];
            $agenda->speaker = $speaker[$i];
            $agenda->resourse_person = $resourse_person[$i];
            $agenda->save();
        }

        return redirect()->route('admin.agenda.index', ["crt" => base64_encode($crtId)])->withFlashSuccess(trans('alerts.backend.general.created'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function show(Year $designations)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $crtId = base64_decode($request->crt);
        $crtTitle = DB::table('crttrainings')
            ->where('id', $crtId)
            ->value('title');

        $agendaDate = $id;


        $agenda = DB::table('agenda')
            ->where('is_deleted', 0)
            ->where('agenda_date', $id)
            ->where('crt_id', $crtId)
            ->select('agenda.*')
            ->orderByRaw("STR_TO_DATE(session_duration_from,'%h:%i %p') asc")
            ->orderByRaw("STR_TO_DATE(agenda_date,'%d-%m-%Y') asc")
            ->get();
            $crts = DB::table('crttrainings')->where('id', $crtId)->select('start_date', 'end_date', 'training_for','track_id','category_id')->first();
        /* For Office Location */
        $officeLocation = 1;
        if (isset(auth()->user()->id)) {
            $user = DB::table('user_details')->where('user_id', auth()->user()->id)->select('office_id')->get();
            if (count($user) > 0) {
                $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id')->get();
                $officeLocation = $location[0]->parent_office_id;
            }
        }


        $exTraining = DB::table('multiple_training')
            ->join('agenda', 'agenda.crt_id', 'multiple_training.crt_id')
            ->where('multiple_training.dublicate_id', $crtId)
            ->select('agenda.id', 'agenda.files', 'agenda.title')
            ->orderByRaw("STR_TO_DATE(agenda_date,'%d-%m-%Y') asc")
            ->orderByRaw("STR_TO_DATE(session_duration_from,'%h:%i %p') asc")
            ->get();
        $arrTraining = $exTraining->toArray();



        $courseModal = DB::table('courses')
            ->where('track_id', $crts->track_id)
            ->where('category_id',$crts->category_id)
            ->where('published', 1)
            ->get();

        $cnt = 0;
        $cModal = array();
        foreach ($courseModal as $kcr => $cr) {
            $trArr = array();
            $trArr['subcategory'] = DB::table('sub_categories')->where('id', $cr->sub_cat_id)->value('name');
            $trArr['title'] = $cr->title;
            $trArr['slug'] = $cr->slug;
            $trArr['id'] = $cr->id;
            $lesson = DB::table('lessons')->where('published', 1)->where('course_id', $cr->id)->get()->toArray();
            $trArr['lessons'] = $lesson;
            $trArr['course_id'] = $cr->id;
            $cModal[$cnt] = (object) $trArr;
            $cnt++;
        }
        $courseModal = collect($cModal);


        return view('backend.agenda.edit', compact('agenda', 'crtId', 'crts', 'agendaDate', 'crtTitle', 'officeLocation', 'exTraining', 'arrTraining', 'courseModal'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAgendaRequest $request)
    {
        //$cnt = count($request->input('session_duration_from'));
        //dd('gg');
        $agendaId = $request->input('agendaId');
        $crtId = base64_decode(strip_tags($request->input('crt_id')));
        $agenda_date = strip_tags($request->input('agenda_date'));
        $session_duration_from = $request->input('session_duration_from');
        $session_duration_to = $request->input('session_duration_to');
        $addcourse = $request->input('addcourse');
        $title = $request->input('title');
        $speaker = $request->input('speaker');
        $resourse_person = $request->input('resource_person');
        $oldpdf = $request->input('oldpdf');


        $alltitle = DB::table('agenda')
            ->where('is_deleted', 0)
            ->where('title', ($request->title))
            ->where('crt_id', ($request->crt_id))
            ->where('agenda_date', ($request->agenda_date))
            ->get()->count();
        if ($alltitle > 0) {
            if ($agendaId) {
                $thetitle = DB::table('agenda')
                    ->where('is_deleted', 0)
                    ->where('id', $agendaId)
                    ->value('title');
                if ($thetitle != $request->title) {
                    return back()->with('emperror', 'Training Name already exists!');
                }
            } else {
                return back()->with('emperror', 'Training Name already exists!');
            }
        }


        $allfiles = $request->file('files');

        $arrfile = array();
        $allcourses=array();

        if (is_array($allfiles)) {
            foreach ($allfiles as $file) {
                $filename = "";
                if ($file->getClientOriginalExtension() != "pdf") {
                    return back()->with('emperror', "Please attach training materials in pdf format only.");
                }
            }
        }
        if (is_array($allfiles)) {
            foreach ($allfiles as $file) {
                $filename = "";
                if ($file->getClientOriginalName()) {
                    $filename = time() . '-' . $file->getClientOriginalName();
                    // $size = $file->getSize() / 1024;
                    $path = public_path() . '/storage/uploads/';
                    $file->move($path, $filename);
                    array_push($arrfile, $filename);
                }
            }
        }

        if (isset($oldpdf)) {
            foreach ($oldpdf as $vl) {
                array_push($arrfile, $vl);
            }
        }


        if(isset($addcourse)){
            foreach($addcourse as $vl){
                array_push($allcourses,$vl);
            }
        }
        if ($agendaId) {
            $al = DB::table('agenda')
                ->where('is_deleted', 0)
                ->where('id', $agendaId)
                ->select('files','courses')->first();
            $afile = array();
            $alfile=$al->files;
            if (unserialize($alfile)) {
                $afile = unserialize($alfile);
                $arrfile = array_merge($arrfile, $afile);
            }

            $courses=$al->courses;
            if (unserialize($courses)) {
                $courses = unserialize($courses);
                $allcourses = array_merge($courses,$allcourses);
            }
         DB::table('agenda')
                ->where('is_deleted', 0)
                ->where('id', $agendaId)
                ->update(
                    array(
                        'agenda_date' => $agenda_date,
                        'session_duration_from' => $session_duration_from,
                        'session_duration_to' => $session_duration_to,
                        'title' => $title,
                        'speaker' => $speaker,
                        'courses'=>serialize($allcourses),
                        'resourse_person' => $resourse_person,
                        'files' => serialize($arrfile)
                    )
                );

            return redirect()->route('admin.agenda.edit', ['date' => $agenda_date, 'crt' => base64_encode($crtId)])->withFlashSuccess(trans('alerts.backend.general.updated'));
        } else {
            $agenda = new Agenda;
            $agenda->crt_id = $crtId;
            $agenda->agenda_date = $agenda_date;
            $agenda->session_duration_from = $session_duration_from;
            $agenda->session_duration_to = $session_duration_to;
            $agenda->title = $title;
            $agenda->speaker = $speaker;
            $agenda->resourse_person = $resourse_person;
            $agenda->courses=serialize($allcourses);
            $agenda->files = serialize($arrfile);
            $return = $agenda->save();

            return redirect()->route('admin.agenda.edit', ['date' => $agenda_date, 'crt' => base64_encode($crtId)])->withFlashSuccess(trans('alerts.backend.general.created'));
        }
    }

    public function speakerFilter($id)
    {
        $ids = explode(",", $id);
        $intExt = $ids[0];
        $crtId = $ids[1];

        if ($intExt == 0) {
            $resource_person = DB::table("resource_person")
                ->join('users', 'resource_person.emp_code', 'users.emp_code')
                ->where("resource_person.crt_training_id", base64_decode($crtId))
                ->where("resource_person.internalexternal", 0)
                ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), "users.id")
                ->pluck('first_name', 'id');
            return json_encode($resource_person);
        } else {
            $resource_person = DB::table("resource_person")
                ->join('faculty', 'resource_person.faculty_id', 'faculty.id')
                ->where("resource_person.crt_training_id", base64_decode($crtId))
                ->where("resource_person.internalexternal", 1)
                ->select("faculty.name", "faculty.id")
                ->pluck('name', 'id');
            return json_encode($resource_person);
        }
    }

    public function removefile($filedata)
    {

        $filedata = explode(",", $filedata);
        $file = $filedata[1];
        $id = $filedata[0];
        $alfile = DB::table('agenda')
            ->where('is_deleted', 0)
            ->where('id', $id)
            ->value('files');
        //  $ret['request']=$id."/".$file;
        $afile = array();
        $afile = unserialize($alfile);
        $arrfile = array();
        if (is_array($afile)) {
            $of = array_search($file, $afile);
            unset($afile[$of]);
            $arrfile = $afile;
            //  $ret['splice']=$arrfile;
            if (is_array($arrfile)) {
                $ret = DB::table('agenda')
                    ->where('is_deleted', 0)
                    ->where('id', $id)
                    ->update(array('files' => serialize($arrfile)));
            }
        }
        return json_encode($ret);
    }
    public function removeCourse($coursedata)
    {

        $coursedata = explode(",", $coursedata);
        $course = $coursedata[1];
        $id = $coursedata[0];
        $alcourse = DB::table('agenda')
            ->where('is_deleted', 0)
            ->where('id', $id)
            ->value('courses');
        //  $ret['request']=$id."/".$course;
        $acourse = array();
        $acourse = unserialize($alcourse);
        $arrcourse = array();
        if (is_array($acourse)) {
            $of = array_search($course, $acourse);
            unset($acourse[$of]);
            $arrcourse = $acourse;
            //  $ret['splice']=$arrcourse;
            if (is_array($arrcourse)) {
                $ret = DB::table('agenda')
                    ->where('is_deleted', 0)
                    ->where('id', $id)
                    ->update(array('courses' => serialize($arrcourse)));
            }
        }
        return json_encode($ret);
    }

    public function removeagenda($id)
    {

        $remove = DB::table('agenda')
            ->where('is_deleted', 0)
            ->where('id', $id)
            ->update(array('is_deleted' => 1));
        //if($remove){
        return json_encode($remove);
        //}

    }
    /* public function unpublish($id){
        
        $remove= DB::table('agenda')
         ->where('is_deleted',0)
         ->where('id', $id)
         ->update(array('is_published'=>1));
         //if($remove){
             return json_encode($remove);
         //}
 
     }
     public function publish($id){
        
        $remove= DB::table('agenda')
         ->where('is_deleted',0)
         ->where('id', $id)
         ->update(array('is_published'=>0));
         //if($remove){
             return json_encode($remove);
         //}
 
     }*/
}
