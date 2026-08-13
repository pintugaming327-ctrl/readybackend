<?php
namespace App\Http\Controllers\Backend\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Agenda\StoreSessionRequest;
use App\Http\Requests\Backend\Agenda\UpdateSessionRequest;
use App\Http\Requests\Backend\Agenda\UploadMaterialRequest;
use App\Models\Auth\User;
use App\Models\Crttraining;
use App\Models\Faculty;
use App\Models\States;
use App\Models\Track;
use App\Models\TrainingSession;
use App\Models\TrainingSessionsMaterial;
use App\Models\TrainingSessionsType;
use Carbon\Carbon;
use DataTables;
use DB;
use File;
use Illuminate\Http\Request;
use PDF;
use Response;
use Storage;
use Validator;

class TrainingSessionController extends Controller
{

    public function getSpeaker(Crttraining $crt,$type){   // get internal and external 
        $resource_person=$crt->resoursePerson();
        $resource_person_empCode=$resource_person->where('internalexternal',$type)->pluck('emp_code')->toArray();
        $resource_person_faculty=$resource_person->where('internalexternal',1)->pluck('faculty_id')->toArray();
        if ($type == 0) {
          
            $resource_person = User::whereIn('emp_code',$resource_person_empCode)
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), "users.id")
            ->pluck('first_name','id');
             // dd(DB::getQueryLog());
            return json_encode($resource_person);
        } elseif($type == 1) {
            
            $resource_person = Faculty::WhereIn('id',$resource_person_faculty)
                ->select("faculty.name", "faculty.id")
                ->pluck('name', 'id');
            return json_encode($resource_person);
        }
        return abort('422');
}

   //  get Last time By Session date
   public function getLastTime(Crttraining $crt_id,$date)
   {
    $item=array();
       $date = \Carbon\Carbon::parse($date)->format('Y-m-d');
       $item['LastTime']=$crt_id->trainingSessions()->where('session_date', $date)->select('session_from', 'session_to')
       ->orderBy('training_sessions.session_from', 'DESC')
       ->get();

       $item['start_date']= \Carbon\Carbon::parse($crt_id->start_date)->format('d-m-Y');
       $item['end_date']=\Carbon\Carbon::parse($crt_id->end_date)->format('d-m-Y');
       return json_encode($item);
   }



    // Get all data 
    public function getAllSessions(Crttraining $crt)
    {
          
        // $states = [$crt->state->id];
        // $tracks = [$crt->track->id];
        // $this->authorize('user-is-particular-state-track-admin', [$states, $tracks]);
        $this->authorize('is-user-can-update', [$crt]);
        $training = $crt;
        $sessionTypes = TrainingSessionsType::where('status', 1)->pluck('title', 'id')->toArray();
        // $sessionTypes = DB::table('training_sessions_types')->where('status', 1)->pluck('title', 'id');
        $allSessions = TrainingSession::join('training_sessions_types', 'training_sessions.session_type', 'training_sessions_types.id')
            ->where('training_sessions.crt_id', $training->id)
            ->select('training_sessions.id', 'training_sessions.session_date', 'training_sessions.session_from', 'training_sessions.session_to', 'training_sessions_types.title as session_type', 'training_sessions.title as session_title', 'training_sessions.resource_type', 'training_sessions.remark', 'training_sessions.resource_person', 'training_sessions.final_submit')
            ->orderBy('training_sessions.session_date','DESC')
            ->orderBy('training_sessions.session_from','DESC')
            ->paginate(10);
          
       

        return view('backend.agenda.session.index', compact('training', 'sessionTypes', 'allSessions'));
    }

    public function getSessionsType()
    {
        $sessionTypes = DB::table('training_sessions_types')->where('status', 1)->pluck('title', 'id')->toArray();
        return json_encode($sessionTypes);
    }

    public function storeSessions(StoreSessionRequest $request)
    {

        $session_date = \Carbon\Carbon::parse($request->agenda_date)->format('Y-m-d');
        $SessionCount = TrainingSession::where('session_date', $session_date)
            ->where('session_from', $request->session_duration_from)
            ->where('crt_id',$request->training_id)
            ->count();
        if ($SessionCount > 0) {
            return back()->with('emperror', 'Session already booked , Please select another duration');
        }
        $session = TrainingSession::create([
            'crt_id' => $request->training_id,
            'session_date' => $session_date,
            'session_from' => $request->session_duration_from,
            'session_to' => $request->session_duration_to,
            'session_type' => $request->session_type,
            'title' => $request->session_title,
            'resource_type' => $request->resource_type,
            'remark' => $request->remark,
            'resource_person' => $request->resource_person
        ]);

        $session->save();
        $sessionTypes = DB::table('training_sessions_types')->where('status', 1)->pluck('title', 'id');
        $training = Crttraining::where('id', $request->training_id)->get()->first();

        $allSessions = TrainingSession::join('training_sessions_types', 'training_sessions.session_type', 'training_sessions_types.id')
            ->where('training_sessions.crt_id', $request->training_id)
            ->select('training_sessions.session_date', 'training_sessions.session_from', 'training_sessions.session_to', 'training_sessions_types.title as session_type', 'training_sessions.title as session_title', 'training_sessions.resource_type', 'training_sessions.remark')
            ->get();
        // dd($allSessions);
        return redirect()->route('admin.agenda.session.get_all_session', ['crt' => $training])->withFlashSuccess(trans('alerts.backend.general.created'));
    }

    
            /**Edit session */
            public function trainingSessionEdit(TrainingSession $trainingsession){
                $data=array();
                $person=array();
                $data['session']=$trainingsession;
                $resource_person=$trainingsession->training->resoursePerson();
                $persons=$resource_person->where('status',1)->get();
                $resource_person_empCode=$persons->where('internalexternal',0)->pluck('emp_code')->toArray();
                $resource_person_faculty=$persons->where('internalexternal',1)->pluck('faculty_id')->toArray();
                    $person['internal'] = User::whereIn('emp_code',$resource_person_empCode)
                    ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"), "users.id")
                    ->pluck('first_name','id');     
                    $person['external'] = Faculty::whereIn('id',$resource_person_faculty)
                        ->select("faculty.name", "faculty.id")
                        ->pluck('name', 'id');
            $data['resource_person']=$person;
                return json_encode($data);
            }

                   // update Session
            public function trainingSessionUpdate(UpdateSessionRequest $request){
                $remark=$request->remark;
                $resource_person=$request->resource_person;
                    if($request->resource_type==2){
                        $resource_person=0;
                    }elseif($request->resource_type < 2){
                        $remark="";
                    }
                $sessionUpdate=TrainingSession::where('id', $request->edit_session_id)->where('final_submit',0)
                ->update([
                    'session_type'=>$request->session_type,
                    'title'=>$request->session_title,
                    'resource_type'=>$request->resource_type,
                    'remark'=>$remark,
                    'resource_person'=>$resource_person,
                    'created_by'=>auth()->user()->id
                ]);
                if($sessionUpdate){
                    $data['success']=1;
                    $data['message']='Session Update successfuly';
                    return json_encode($data);
                }
                return abort('422');
            } 


    public function getUploadMaterials(Crttraining $crt, Request $request)
    {
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $faculty = "";

        $adminData = DB::table('user_tracks')->where('user_id', auth()->user()->id)->get();
        $authorizedTracks = $adminData->pluck('track_id');
        $authorizedStates = $adminData->pluck('state_id');
        // dd($authorizedTracks,$authorizedStates);
        // All tracks and states for superadmin
        if (auth()->user()->isAdmin() || auth()->user()->is_admin == 1) {
            $authorizedTracks = Track::pluck('id');
            $authorizedStates = States::pluck('id');
        }

        $training = $crt;
        // DB::enableQueryLog();
        $sessionTypes = DB::table('training_sessions_types')->where('status', 1)->pluck('title', 'id');
        $allSessions = TrainingSession::join('training_sessions_types', 'training_sessions.session_type', 'training_sessions_types.id')
            ->where('training_sessions.crt_id', $training->id)
            ->where('training_sessions.session_type', '!=', 3)
            ->where('training_sessions.final_submit', 1)
            ->select('training_sessions.id', 'training_sessions.session_date', 'training_sessions.session_from', 'training_sessions.session_to', 'training_sessions_types.title as session_type', 'training_sessions.title as session_title', 'training_sessions.resource_type', 'training_sessions.remark', 'training_sessions.resource_person', 'training_sessions.final_submit')
            ->orderBy('training_sessions.session_date')
            ->orderBy('training_sessions.session_from')
            ->get();
    
        return DataTables::of($allSessions)
            ->addIndexColumn()

            ->addColumn('session_date', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = \Carbon\Carbon::parse($q->session_date)->format('Y-m-d');;
                return $view;
            })

            ->addColumn('session_from', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = \Carbon\Carbon::parse($q->session_from)->format('H:i');
                return $view;
            })
            ->addColumn('session_to', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = \Carbon\Carbon::parse($q->session_to)->format('H:i');
                return $view;
            })
            ->addColumn('resource_type', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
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
            ->addColumn('resource_person', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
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
            ->addColumn('uploadmaterial', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                return view('backend.agenda.partials.uploadMaterial', ['training_session' => $q])->render();
            })
            ->addColumn('action', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {

                return view('backend.agenda.partials.actionButton', ['training_session' => $q])->render();
            })

            ->rawColumns(['uploadmaterial', 'action', 'resource_person', 'resource_type', 'session_date', 'session_from', 'session_to'])
            ->make();
    }

    /**
     * upload  Material functionality 
     */
    public function  uploadMaterial(UploadMaterialRequest $request)
    {

        $path = storage_path() . '/training_material_file';
        //$filetype = str_replace('/', '-', $request->office_order_id);
        $training_session = TrainingSession::where('id', $request->session_id)->first();
        //  $latestTrainingSession = $training_session->()->latest()->first();

        $filename = $request->session_id . '_' . auth()->user()->id . '_' . time() . ".pdf";
        if ($request->file->isValid()) {
            $request->file->move($path, $filename);
            $data['success'] = 1;
            $data['message'] = 'Uploaded Successfully!';

            TrainingSessionsMaterial::updateOrCreate(
                [

                    'file_name' => $filename,
                    'training_session_id' => $request->session_id,
                ]
            );
            return json_encode($data);
        } else {
            return abort('422');
        }
    }

    /**
     * Get  Training  Material  
     */
    public function getMaterialDocument(TrainingSessionsMaterial $materialDoc)
    {
        //  $states = [$corrigendumDoc->corrigendum->training->state->id];
        //  $tracks = [$corrigendumDoc->corrigendum->training->track->id];
        //  $this->authorize('user-is-particular-state-track-admin', [$states, $tracks]);

        $filePath = storage_path("training_material_file/" . $materialDoc->file_name);
        return Response::file($filePath);
    }

    /******   Get training sessions data in Pdf file */
    public function viewTrainingSessionPdf(Crttraining $crt)
    {
        $allSessions = TrainingSession::join('training_sessions_types', 'training_sessions.session_type', 'training_sessions_types.id')
            ->where('training_sessions.crt_id', $crt->id)
            ->where('training_sessions.final_submit', 1)
            ->select('training_sessions.id', 'training_sessions.session_date', 'training_sessions.session_from', 'training_sessions.session_to', 'training_sessions_types.title as session_type', 'training_sessions.title as session_title', 'training_sessions.resource_type', 'training_sessions.remark', 'training_sessions.resource_person', 'training_sessions.final_submit')
            ->orderBy('training_sessions.session_date')
            ->orderBy('training_sessions.session_from')
            ->get();
        //return view('backend.certificates.certificate-view', compact('data'));
        $customPaper = array(0, 0, 567.00, 283.80);
        $pdf = PDF::loadView('backend.agenda.partials.trainingSessionpdf', compact('allSessions','crt'))->setPaper([15, 0, 463, 680], 'portrait');
     return $pdf->stream('trainingSchedule-' . $crt->title . '.pdf');
      //return view('backend.agenda.partials.trainingSessionpdf',compact('allSessions','crt'));
    }

    /** Training Session Final Submit */
    public function trainingSessionFinalSubmit(Crttraining $crt)
    {

        if (!empty($crt->id)) {
            $data['success'] = 1;
            $data['message'] = 'updated Successfully!';
            TrainingSession::where('crt_id', $crt->id)
                ->update(['final_submit' => 1]);
            return json_encode($data);
        } else {
            return abort('422');
        }
    }
    /** *  Delete Training Session Material*/
    public function removeMaterial(TrainingSessionsMaterial $materialDoc)
    {
        $filePath = storage_path("training_material_file/" . $materialDoc->file_name);
        //$filePath = "/vk/storage/training_material_file/" . $materialDoc->file_name;
        //dd($filePath,public_path());
        $delete = Storage::delete($filePath);
        if ($delete) {
            $remove = TrainingSessionsMaterial::where('id', $materialDoc->id)->delete();
            return json_encode($remove);
        }
        return $delete;
    }

    /*** Delete Session*/
    public function removeSession(TrainingSession $id)
    {
        $id = $id->id;
        $remove = TrainingSession::where('id', $id)->delete();
        return json_encode($remove);
    }

    public function countLetters($match){
            return 's:'.strlen($match[2]).':"'.$match[2].'";';
    }


    public function getTrainingList(Crttraining $training)
    {

        Carbon::parse($training->end_date)->format('Y-m-d');
        $id_array = Crttraining::where('category_id', '=',  $training->category_id)
        ->where('subcategory_id', '=', $training->subcategory_id)
        ->whereDate('end_date','<',$training->end_date)
        ->pluck('id')
        ->toArray();
        $crt_id_array = TrainingSession::whereIn('crt_id', $id_array)->distinct()->pluck('crt_id')->toArray();
        $getcrtTitle = Crttraining::whereIn('crttrainings.id', $crt_id_array)
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->get(['crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date','venues.address']);
        $getcrtTitleHtml = "";
        $getcrtTitleHtml .= '<select class="form-control select2" name="get_crt_id" id="get_crt_id">';
        $getcrtTitleHtml .= '<option value=""> Please Select </option>';
        foreach ($getcrtTitle as $getcrtTitlee) {
            $startDate = date('d-m-Y', strtotime($getcrtTitlee->start_date));
            $endDate = date('d-m-Y', strtotime($getcrtTitlee->end_date));

            $getcrtTitleHtml .= '<option value="' . $getcrtTitlee->id . '">' . $getcrtTitlee->title . ' (' . $startDate . ' to ' . $endDate . ') , '. $getcrtTitlee->address . '</option>';
        }
        $getcrtTitleHtml .= '</select>';
        return response()->json(['html' => $getcrtTitleHtml]);
    }


    public function getRepeatTrainingList($crt_id)
    {
        $allSessions = TrainingSession::where('crt_id', $crt_id)
            ->leftjoin('training_sessions_materials', 'training_sessions_materials.training_session_id', '=', 'training_sessions.id')
            ->select('training_sessions.*', 'training_sessions_materials.id as material_id', 'training_sessions_materials.file_name as file_name')
            ->orderBy('training_sessions.session_date')
            ->orderBy('training_sessions.session_from')
            ->get();

        $sessionTypess = DB::table('training_sessions_types')->where('status', 1)->pluck('title', 'id');
        $fullName = DB::table('users')->where('active', 1)->get(['id', 'first_name', 'last_name']);
        $faculty_name_with_id = DB::table('faculty')->where('status', 1)->get(['id', 'name']);

        return response()->json([
            'sessions' => $allSessions,
            'sessionTypes' => $sessionTypess,
            'last_name_with_id' => $fullName,
            'faculty_name_with_id' => $faculty_name_with_id
        ]);
    }



    public function duplicateTrainingSessionFinalSubmit(Request $request)
    {

        $startDateStore = Carbon::parse($request->duplicate_start_date_store);
        $endDateStore = Carbon::parse($request->duplicate_end_date_store);

        // Custom validation rules
        $validator = Validator::make($request->all(), [
            'training_id' => 'required|integer',
            'duplicate_start_date_store' => 'required|date',
            'duplicate_end_date_store' => 'required|date',
            'duplicate_serial_number_store' => 'required|array',
            'duplicate_agenda_date_store' => 'required|array',
            'duplicate_agenda_date_store.*' => [
                'required',
                'date',
                function ($attribute, $value, $fail) use ($startDateStore, $endDateStore) {
                    $agendaDate = Carbon::parse($value);
                    if ($agendaDate < $startDateStore || $agendaDate > $endDateStore) {
                        return $fail('The Date must be between ' . $startDateStore->format('d-m-Y') . ' and ' . $endDateStore->format('d-m-Y'));
                    }
                },
            ],
            'duplicate_session_duration_from_store' => 'required|array',
            'duplicate_session_duration_to_store' => 'required|array',
            'duplicate_session_type_store' => 'required|array',
            'duplicate_session_type_store.*' => 'integer|min:0',
            'duplicate_session_title_store' => 'required|array',
            'duplicate_resource_type_store' => 'required|array',
            'duplicate_resource_type_store.*' => 'integer|min:0',
            'duplicate_resource_person_store' => 'required|array',
            'duplicate_material_upload' => 'nullable|array',
            'duplicate_material_upload.*' => 'mimes:pdf|max:3072',
        ]);

        // If validation fails
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $trainingId = $request->training_id;
        $serialNumberStore = $request->duplicate_serial_number_store;
        array_unshift($serialNumberStore, "0"); // Insert 0 at the start
        array_pop($serialNumberStore); //delete last position value in $serialNumberStore array variable
        // Loop through serial numbers and handle sessions
        foreach ($serialNumberStore as $index => $serialNumber) {
            $agendaDate = $request->duplicate_agenda_date_store[$index];
            $agendaDate = Carbon::parse($agendaDate)->format('Y-m-d');
            $sessionFrom =  $request->duplicate_session_duration_from_store[$index] . ":00";
            $sessionTo = $request->duplicate_session_duration_to_store[$index] . ":00";
            $getSessionData = TrainingSession::where('crt_id', '=', $trainingId)
                ->whereDate('session_date', $agendaDate)
                ->where('session_from', '=', $sessionFrom)
                ->where('session_to', '=', $sessionTo)
                ->orderBy('id', 'desc')->first();
            if ($getSessionData) {
                $this->oldHandleMaterialUpload($getSessionData, $request, $index);
            } else {

                $duplicateSession = new TrainingSession();
                $this->fillSessionData($duplicateSession, $request, $index, $trainingId, $agendaDate);
                $duplicateSession->save();
                $this->oldHandleMaterialUpload($duplicateSession, $request, $index);
            }
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Training sessions have been successfully created!',
        ]);
    }

    //Helper function to fill session data
    protected function fillSessionData($duplicateSession, $request, $index, $trainingId, $agendaDate)
    {
        $duplicateSession->crt_id = $trainingId;
        $duplicateSession->session_date = $agendaDate;
        $duplicateSession->session_from = $request->duplicate_session_duration_from_store[$index];
        $duplicateSession->session_to = $request->duplicate_session_duration_to_store[$index];
        $duplicateSession->session_type = $request->duplicate_session_type_store[$index];
        $duplicateSession->title = $request->duplicate_session_title_store[$index];
        $duplicateSession->resource_type = $request->duplicate_resource_type_store[$index];

        $resourcePerson = $request->duplicate_resource_person_store[$index];
        if (filter_var($resourcePerson, FILTER_VALIDATE_INT) !== false) {
            $duplicateSession->resource_person = $resourcePerson;
        } else {
            $duplicateSession->remark = $resourcePerson;
        }

        $duplicateSession->final_submit = 1;
    }

    //Helper function to old handle file name fill
    protected function oldHandleMaterialUpload($duplicateSession, $request, $index)
    {
        if (!empty($request->duplicate_material_upload_store[$index]) && $request->duplicate_material_upload_store[$index] !== 'null' && $request->duplicate_material_upload_store[$index] != null) {
            $duplicateSessionMaterial = new TrainingSessionsMaterial();
            $duplicateSessionMaterial->training_session_id = $duplicateSession->id;
            $duplicateSessionMaterial->file_name = $request->duplicate_material_upload_store[$index];
            $duplicateSessionMaterial->save();
        }
    }
    /*****  Merge date *******/
//     public function mergeMaterial(){
//         $oldmaterial= DB::table('agenda_4oct2023')
//         ->join('training_sessions_04oct2023','agenda_4oct2023.id','training_sessions_04oct2023.id')
//          ->select('agenda_4oct2023.files','training_sessions_04oct2023.id as training_session_id')
//         //  ->where('agenda_26sept2023.files','!=' ,"")
//          //->where('agenda_4oct2023.id',476)
//          //->offset(10)
//          //->limit(100)
//         ->pluck('files','training_session_id');
     
//         foreach($oldmaterial as $training_session_id => $oldfilename){
//             if(!empty($oldfilename)){
            
//              $newdata=unserialize($oldfilename);
               
//         $newdataCount=count($newdata);
    
//         if(!empty($newdata)){
        
//         $x = 0; 
//         foreach($newdata as $key => $value)
// {              
//                 $oldpath= storage_path('proupload/'.$value);
//                 $filename =  $training_session_id. '_' . auth()->user()->id . '_' . time() . ".pdf";
//                 $newpath = storage_path('training_material_file/'.$filename);   
//                 if(File::exists($oldpath)){
//             $move=File::move($oldpath, $newpath);
//                     if($move){

//                         TrainingSessionsMaterial::Create(
//                             [
            
//                                 'file_name' => $filename,
//                                 'training_session_id' => $training_session_id,
//                             ]
//                         );
//                     }  
//                 }
            
//             }
//             }
//         }
       
//     }
// }

}
