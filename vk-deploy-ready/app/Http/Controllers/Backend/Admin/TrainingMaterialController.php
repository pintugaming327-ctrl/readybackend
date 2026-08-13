<?php

namespace App\Http\Controllers\Backend\Admin;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\User;
use App\Models\Crttraining;
use App\Models\TrainingSession;
use App\Models\Userdetail;
use DB;
use Cache;

class TrainingMaterialController extends Controller
{
	
    public function index()
    {

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $edate=date('Y-m-d');
        $training_material  = DB::table('crttrainings')                           
                            ->join('training_sessions','training_sessions.crt_id','=','crttrainings.id')
                            ->join('training_sessions_materials','training_sessions_materials.training_session_id','=','training_sessions.id')                            
                            ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date','crttrainings.id')
                            ->where('crttrainings.status', 1)
                            ->whereDate('end_date', '<', $edate)
                            ->where('department_id', $departmentid)
                            ->where('training_sessions_materials.file_name','!=' ,"")                           
                            ->orderBy('start_date','desc')
                            ->groupBy('crttrainings.id')
                            ->get();
                            
        $trainingArr = array();
        $cnt = 0;
        foreach ($training_material as $key => $value) {
            $trArr['id'] = $value->id;
        	$trArr['title'] = $value->title;
            $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date));
           	$trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $training_material = collect($trainingArr);

        $year  = DB::table('years')->where('department_id', $departmentid)->where('status','1')->where('year','>','2019')->select('year','id')->orderBy('year','desc')->get();
        $track  = DB::table('tracks')->where('department_id', $departmentid)->where(['status' => '1', 'published' => '1'])->select('name','id')->orderBy('name','asc')->get();
        
        return view('backend.material.index',compact('training_material','year', 'track'));
    }

    public function getDomain(Request $request) {
        $track_id = $request->track_id; 
        $qry  = DB::table('categories')
                        ->where(['status' => '1']);
                        if (!in_array(0, $track_id)) {
                            $qry->whereIN('track_id', $track_id);
                        }
                return $track = $qry->select('name','id')
                        ->orderBy('name','asc')
                        ->get();
    }

    public function fullArchivedTraining(Request $request)
    {
        $year_id = $request->year_id;
        $track_id = $request->track_id;
        $domain = $request->domain;

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $edate=date('Y-m-d');
        $training_material  = DB::table('crttrainings')
                            ->join('training_sessions','training_sessions.crt_id','=','crttrainings.id')
                            ->join('training_sessions_materials','training_sessions_materials.training_session_id','=','training_sessions.id')
                            ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date','crttrainings.id')
                            ->where('crttrainings.status', 1)
                            ->where('department_id', $departmentid)
                            ->where('training_sessions_materials.file_name','!=' ,"")
                            ->whereIn('crttrainings.year_id', $year_id)
                            ->whereIn('crttrainings.track_id', $track_id)
                            ->whereIn('crttrainings.category_id', $domain)
                            ->orderBy('start_date','desc')
                            ->groupBy('crttrainings.id')
                            ->get();
                    
        $trainingArr = array();
        $cnt = 0;
        foreach ($training_material as $key => $value) {
            
            $trArr = array();
            $trArr['id'] = $value->id;
        	$trArr['title'] = $value->title;
            $trArr['duration'] = date("d-m-Y", strtotime($value->start_date)) . ' to ' . date("d-m-Y", strtotime($value->end_date));
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $training_material = collect($trainingArr);
        
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;

        return DataTables::of($training_material)
            ->addIndexColumn()
            ->addColumn('material', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                
                $view = '<a href="'.route('admin.trainings.material_list',['crt'=>$q->id]).'" class="btn btn-xs btn-success mb-1" target="_blank">View </a>';
                return $view;
            })
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = ""; 
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }          
                
                return $view;
            })
            ->rawColumns(['actions','material', 'image'])
            ->make();
    }


    public function material_lists(Crttraining $crt)
    {
    
        $states = [$crt->state->id];
        $tracks = [$crt->track->id];
       // $this->authorize('user-is-particular-state-track-admin', [$states, $tracks]);
        $training = $crt;
    
        return view('backend.material.material-list',compact('training'));
    }

    public function getMaterialList(Crttraining $crt)
    {
        
        $id=$crt->id;
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $rmid =  $studentdetail->reportingmanager_id;


        $allSessions = TrainingSession::join('training_sessions_types', 'training_sessions.session_type', 'training_sessions_types.id')
        ->where('training_sessions.crt_id', $id)
        ->where('training_sessions.session_type', '!=', 3)
        ->where('training_sessions.final_submit', 1)
        ->select('training_sessions.id', 'training_sessions.session_date', 'training_sessions.session_from', 'training_sessions.session_to', 'training_sessions_types.title as session_type', 'training_sessions.title as title', 'training_sessions.resource_type', 'training_sessions.remark', 'training_sessions.resource_person', 'training_sessions.final_submit')
        ->orderBy('training_sessions.session_date')
        ->orderBy('training_sessions.session_from')
        ->get();
    
                    
        $trainingArr = array();
        $cnt = 0;
      
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;
    
        return DataTables::of($allSessions)
            ->addIndexColumn()

            ->addColumn('session_date', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish) {
                $view = \Carbon\Carbon::parse($q->session_date)->format('d-m-Y');;
                return $view;
            })

            ->addColumn('duration', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish) {
                $view =  \Carbon\Carbon::parse($q->session_from)->format('H:i') .' to '.\Carbon\Carbon::parse($q->session_to)->format('H:i');
                return $view;
            })
           
            ->addColumn('resource_type', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish) {
                $view = '';
                if ($q->resource_type == 1) :
                    $view = 'External';
                elseif ($q->resource_type == 0) :
                    $view = 'Internal';
                elseif ($q->resource_type == 2) :
                    $view = 'Other';
                endif;
                return $view;
            })
            ->addColumn('resource_person', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish) {
                $view = "";
                if ($q->resource_type == 0) {
                    $resource_person = "";
                    $resource_person = DB::table('users')
                        ->where('id', $q->resource_person)
                        ->value(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"));
                    $view = $resource_person;
                } elseif ($q->resource_type == 1) {

                    $resource_person = "";
                    $resource_person = DB::table('faculty')
                        ->where('id', $q->resource_person)
                        ->value('faculty.name');

                    $view = $resource_person;
                } elseif ($q->resource_type == 2) {
                    $view = $q->remark;
                }

                return $view;
            })
            ->addColumn('action', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish) {

                return view('backend.agenda.partials.actionButtonDelete', ['training_session' => $q])->render();
            })
            ->rawColumns(['action', 'resource_person', 'resource_type', 'session_date', 'duration'])
            ->make();
    }

    public function material_lists_old(Request $request)
    {
        $id=$request->input('material');
        $crtid = array();
        $studentid = auth()->user()->id;

        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $material_speaker   = DB::table('agenda')
                        ->join('users','agenda.resourse_person','=','users.id')
                        ->join('digital_user_details','digital_user_details.empcode','=','users.emp_code')
                        ->where('agenda.is_deleted','=',0)
                        ->where('agenda.status','=',1)
                        ->where('agenda.crt_id',$id)
                        ->where('agenda.files','!=' ,"")
                        ->orderBy('agenda.agenda_date')
                        ->get();
                      
        $trainingArr = array();
        $cnt = 0;
        foreach ($material_speaker as $key => $value) {
            
            $trArr = array();
            $trArr['date'] = date("d-m-Y", strtotime($value->agenda_date));
            // $trArr['session'] = $value->session;
            $trArr['duration'] = $value->session_duration_from."-".$value->session_duration_to;
            $trArr['title'] = $value->title;
            $trArr['speaker_name'] = $value->emp_title." ".$value->fullname;
            $trArr['speaker_state'] = $value->state;
            $trArr['document_file'] = $value->files;
           // $trArr['multiple_file'] = true;
            $trArr['crt_id'] = $id;

            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }

        $material_speaker = collect($trainingArr);
       
        return view('backend.material.material-list',compact('material_speaker'));
    }

    public function material_list(Request $request)
    {
        
        $id=$request->input('materialId');
        
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $rmid =  $studentdetail->reportingmanager_id;

        
        $material_speaker   = DB::table('agenda')
                        ->leftjoin('users','agenda.resourse_person','=','users.id')
                         ->leftjoin('digital_user_details','digital_user_details.empcode','=','users.emp_code')
                         ->where('agenda.is_deleted','=',0)
                        ->where('agenda.status','=',1)
                        ->where('agenda.files','!=' ,"")
                        ->where('agenda.crt_id',$id)
                        ->orderByRaw("STR_TO_DATE(agenda.agenda_date,'%d-%m-%Y') asc")
                        ->orderByRaw("STR_TO_DATE(agenda.session_duration_from,'%h:%i %p') asc")
                        ->get();
        $trainingArr = array();
        $cnt = 0;
        foreach ($material_speaker as $key => $value) {
            
            $trArr = array();
            $trArr['date'] = date("d-m-Y", strtotime($value->agenda_date));
            // $trArr['session'] = $value->session;
            $trArr['duration'] = $value->session_duration_from."-".$value->session_duration_to;
            $trArr['title'] = $value->title;
            $trArr['speaker_name'] = $value->emp_title." ".$value->fullname;
            $trArr['speaker_state'] = $value->state;
		if($value->emp_title." ".$value->fullname==" "){
           $nonnic_speakerdetails=DB::table('faculty')->where('id','=' ,$value->resourse_person)->get();
           $trArr['speaker_name']    =   $nonnic_speakerdetails[0]->name;
           $trArr['speaker_state'] ="-";
          }
            $trArr['document_file'] = $value->files;
           // $trArr['multiple_file'] = true;
            $trArr['crt_id'] = $id;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $approvals = collect($trainingArr);
        
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;

        return DataTables::of($approvals)
            ->addIndexColumn()
            ->addColumn('file', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                if($q->document_file!=""){
                    $view="";
                    $arraydoc=unserialize($q->document_file);
                    if($arraydoc){
                        if(count($arraydoc)==1){
                            $path = url('/storage/uploads/');
                                $view .='<a href="'.$path.'/'.$arraydoc[0].'" class="btn btn-xs btn-success mb-1" target="_blank">View</a><br/>';
                        }else{
                            foreach($arraydoc as $k=>$doc){
                                $path = url('/storage/uploads/');
                                $view .='<a href="'.$path.'/'.$doc.'" class="btn btn-xs btn-success mb-1"  target="_blank">View '.($k+1).'</a><br/>';
                            }
                        }
                    }

                }
                else{
                   $view = '<a href="#" class="btn btn-xs btn-primary mb-1">No Presentation Available</a>';

                }
                
                return $view;
            })
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = ""; 
                $delete = "";
                 
                return $view;
            })
            ->rawColumns(['file','actions', 'image'])
            ->make();
    }

    public function studyindex()
    {

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $training_material  = DB::table('study_material')
                            //->join('study_material_details','study_material_details.study_id','=','study_material.id')
                            ->select('title','id','page')
                            ->where('status', 1)
                            ->get();
                            
        $trainingArr = array();
        $cnt = 0;
        foreach ($training_material as $key => $value) {
            $trArr['id'] = $value->id;
            $trArr['title'] = $value->title;
            $trArr['document_file'] = "";
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $training_material = collect($trainingArr);
       
        
        return view('backend.material.study-material',compact('training_material'));
    }

    public function fullStudyTraining(Request $request)
    {
        
        $id=$request->input('materialId');
        
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $rmid =  $studentdetail->reportingmanager_id;

        
        $training_material  = DB::table('study_material')
                            //->join('study_material_details','study_material_details.study_id','=','study_material.id')
                            ->select('title','id','page')
                            ->where('status', 1)
                            ->get();
        $trainingArr = array();
        $cnt = 0;
        foreach ($training_material as $key => $value) {
            
            $trArr = array();
            $trArr['title'] = $value->title;
            $trArr['id'] = $value->id;
            $trArr['page'] = $value->page;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $approvals = collect($trainingArr);
        
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;

        return DataTables::of($approvals)
            ->addIndexColumn()
            ->addColumn('file', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                if($q->page=="1"){
                    $training_doc  = DB::table('study_material_details')->where('study_id',$q->id)->where('status','1')->get();
                    $sr=1;
                    $view_button ="";

                    foreach($training_doc as $doc){
                        $view_button = '<a href="'.url("/").'/study-material/'.$doc->document_file.'" class="btn btn-xs btn-success mb-1" target="_blank">Document-'.$sr.'</a>';
                        $view = $view_button;
                        $sr++;

                    }
                }else{
                    $view_button = '<a href="'.url("/").'/user/api?material_id='.base64_encode($q->id).'" class="btn btn-xs btn-success mb-1" target="_blank">View</a>';
                        $view = $view_button;
                }
                
                return $view;
                
            })
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = ""; 
                $delete = "";
                 
                return $view;
            })
            ->rawColumns(['file','actions', 'image'])
            ->make();
    }

    public function api(Request $request)
    {
        $id = $request->input('material_id');
        $api_material  = DB::table('api_material')->where('study_material_id', base64_decode($id))->where('status', 1)->get();
        if(count($api_material)>1){
            $study_material = DB::table('study_material')->where('status', 1)->where('id', base64_decode($id))->first();

            
            $trainingArr = array();
            $cnt = 0;
            foreach ($api_material as $key => $value) {
                $trArr['title'] = $value->title;
                $trArr['file'] = $value->file;
                $trainingArr[$cnt] = (object) $trArr;
                $cnt++;
            }
            $api_material = collect($trainingArr);
           
            
            return view('backend.material.api',compact('api_material','study_material'));
        }else{
            abort('404');
        }
    }

    public function fullAPITraining(Request $request)
    {
        $id = $request->input('material_id');
        $training_material  = DB::table('api_material')->where('study_material_id', $id)->where('status', 1)->get();
        $trainingArr = array();
        $cnt = 0;
        foreach ($training_material as $key => $value) {
            $trArr = array();
            $trArr['title'] = $value->title;
            $trArr['file'] = $value->file;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $approvals = collect($trainingArr);
        
            $has_view = true;
            $has_edit = true;
            $has_delete = true;
            $has_publish = true;
            $has_unpublish = true;

        return DataTables::of($approvals)
            ->addIndexColumn()
            ->addColumn('file', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {

                $view_button = '<a href="'.url("/").'/api/'.$q->file.'" class="btn btn-xs btn-success mb-1" target="_blank">Document</a>';
                $view = $view_button;
                return $view;
                
            })
            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                $view = "";
                $edit = ""; 
                $delete = "";
                 
                return $view;
            })
            ->rawColumns(['file','actions', 'image'])
            ->make();
    }
    
}