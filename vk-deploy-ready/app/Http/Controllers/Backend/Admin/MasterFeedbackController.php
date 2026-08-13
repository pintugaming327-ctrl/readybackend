<?php

namespace App\Http\Controllers\Backend\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Feedback\StoreGeneralFeedbackRequest;
use App\Http\Requests\Backend\Feedback\StoreMasterFeedbackRequest;
use App\Http\Requests\Backend\Feedback\StoreSpeakerFeedbackRequest;
use App\Http\Requests\Backend\Feedback\UpdateMasterFeedbackRequest;
use App\Models\Crttraining;
use App\Models\MasterFeedback;
use App\Models\MasterFeedbackType;
use App\Models\UserGeneralFeedbacks;
use App\Models\UserSpeakerFeedbackFinal;
use App\Models\MasterFeedbackSubType;
use App\Models\UserSpeakerFeedbacks;
use App\Models\FinancialYear;
use App\Models\Track;
use App\Models\Attendance;
use App\Models\Category;
use Auth;
use DataTables;
use Carbon\Carbon;
use DB;

class MasterFeedbackController extends Controller
{
    public function index()
    { 
        
    
        return view('backend.masterFeedback.index');
    }
    
    
            /**
     * Display a listing of Courses via ajax DataTable.
     *
     * @return \Illuminate\Http\Response
     */
    
     public function show(Request $request)
     {
       
         
         $has_view = false;
         $has_delete = false;
         $has_edit = false;
         $has_publish = false;
         $has_unpublish = false;
                     
                 
         
         
         if (auth()->user()->isAdmin() ) {
             $has_view = true;
             $has_edit = true;
             $has_delete = true;
             $has_publish = true;
             $has_unpublish = true;
         }elseif(auth()->user()->is_admin == 1){
             $has_view = true;
             $has_edit = true;
             $has_delete = true;
             $has_publish = true;
             $has_unpublish = true;
         }
         $masterFeedback= MasterFeedback::join('master_feedback_types','master_feedbacks.feedback_type','master_feedback_types.id')
         ->select('master_feedbacks.id as id','master_feedbacks.title as title','master_feedbacks.status as status','master_feedback_types.title as feedback_type')
         ->get();

         return DataTables::of($masterFeedback)
             ->addIndexColumn()
             ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                 $view = "";
                 $edit = "";
                 $delete = "";
                 if ($has_edit) {
                     $edit = view('backend.datatable.action-edit')
                         ->with(['route' => route('admin.masterFeedback.edit', [$q->id])])
                         ->render();
                     $view .= $edit;
                 }
 
                 if ($has_delete) {
                     $delete = view('backend.datatable.action-delete')
                         ->with(['route' => route('admin.masterFeedback.destroy', [$q->id])])
                         ->render();
                     $view .= $delete;
                 }
                 
                if ($has_publish || $has_unpublish) {
                         if($q->status == 1){
                     $publish = view('backend.datatable.action-unpublish')
                         ->with(['route' => route('admin.masterFeedback.unpublish', ['id' => $q->id])])
                         ->render();
                     $view .= $publish;
                         }else{
                        $unpublish = view('backend.datatable.action-publish')
                         ->with(['route' => route('admin.masterFeedback.publish', ['id' => $q->id])])
                         ->render();
                     $view .= $unpublish;        
                         }
                 }
 
                 return $view;
 
             })
          
             ->rawColumns(['actions'])
             ->make();
     }
    
    
     public function getData(Request $request)
     {
        
         $has_view = false;
         $has_delete = false;
         $has_edit = false;
         $has_publish = false;
         $has_unpublish = false;
                     
                 
         
         
         if (auth()->user()->isAdmin() ) {
             $has_view = true;
             $has_edit = true;
             $has_delete = true;
             $has_publish = true;
             $has_unpublish = true;
         }elseif(auth()->user()->is_admin == 1){
             $has_view = true;
             $has_edit = true;
             $has_delete = true;
             $has_publish = true;
             $has_unpublish = true;
         }
         $masterFeedback = MasterFeedback::join('master_feedback_sub_types','master_feedbacks.feedback_sub_type','master_feedback_sub_types.id')
            ->join('master_feedback_types','master_feedback_sub_types.master_feedback_type_id','master_feedback_types.id')
            ->select('master_feedbacks.id as id','master_feedbacks.title as title','master_feedbacks.status as status','master_feedback_types.title as feedback_type', 'master_feedback_sub_types.title as feedback_sub_type')
            ->orderBy('master_feedbacks.id','DESC')
            ->get();
         return DataTables::of($masterFeedback)
             ->addIndexColumn()
             ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
                 $view = "";
                 $edit = "";
                 $delete = "";                           
 
                 if ($has_edit) {
                     $edit = view('backend.datatable.action-edit')
                         ->with(['route' => route('admin.masterFeedback.edit', [$q->id])])
                         ->render();
                     $view .= $edit;
                 }
 
                 if ($has_delete) {
                     $delete = view('backend.datatable.action-delete')
                         ->with(['route' => route('admin.masterFeedback.destroy', [$q->id])])
                         ->render();
                     $view .= $delete;
                 }
                 
                if ($has_publish || $has_unpublish) {
                         if($q->status == 1){
                     $publish = view('backend.datatable.action-unpublish')
                         ->with(['route' => route('admin.masterFeedback.unpublish', ['id' => $q->id])])
                         ->render();
                     $view .= $publish;
                         }else{
                        $unpublish = view('backend.datatable.action-publish')
                         ->with(['route' => route('admin.masterFeedback.publish', ['id' => $q->id])])
                         ->render();
                     $view .= $unpublish;        
                         }
                 }
 
                 return $view;
 
             })
            
             ->rawColumns(['actions'])
             ->make();
     }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
       
        $feedback_types=MasterFeedbackType::where('status',1)->pluck('title','id');
        return view('backend.masterFeedback.create',compact('feedback_types'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMasterFeedbackRequest $request)
    {
		
        $request->request->add(['created_by'=>auth()->user()->id]);
        MasterFeedback::create($request->only(['created_by','feedback_sub_type','title']));
        return redirect()->route('admin.masterFeedback.index')->withFlashSuccess(trans('alerts.backend.general.created'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
  

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $MasterFeedback = MasterFeedback::where('id',$id)->first();
        $master_feedback_type_id =  MasterFeedbackSubType::where('id',$MasterFeedback->feedback_sub_type)->pluck('master_feedback_type_id');
        $feedback_types = MasterFeedbackType::where('status',1)->pluck('title','id');
        return view('backend.masterFeedback.edit', compact('MasterFeedback','feedback_types','master_feedback_type_id'));
   
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMasterFeedbackRequest $request, $id)
    {
        
        MasterFeedback::where('id', $id)->update($request->only(['feedback_sub_type','title','status']));
        return redirect()->route('admin.masterFeedback.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
    
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designations  $designations
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        MasterFeedback::where('id', $id)->delete(); 
        return redirect()->route('admin.masterFeedback.index')->withFlashSuccess(trans('alerts.backend.general.deleted'));
     
    }

    /**unpublish***/ 
  
   public function unpublish($id)
   { 
    $status=0;
    MasterFeedback::where('id', $id)
        ->update(['status' => $status]);
    return redirect()->route('admin.masterFeedback.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
        
   }


/*****  publish   ********/ 
     public function publish($id)
   {
       $status=1;
       MasterFeedback::where('id', $id)
           ->update(['status' => $status]);
       return redirect()->route('admin.masterFeedback.index')->withFlashSuccess(trans('alerts.backend.general.updated'));
   }


   public function getSubType(MasterFeedbackType $feedBackType){
    
    $allfeedbackSubType=$feedBackType->FeedbackSubType()->where('status',1)->get();
    $feedbackSubArr = [];
    foreach ($allfeedbackSubType as $k => $val) {
        $feedbackSubArr[] = ['id' => $val->id, 'title' => $val->title];
    }
    return json_encode($feedbackSubArr);

   }

   public function createFeedback(Crttraining $crt){

        
            $training=$crt;
            $resource_person_name=array();
            $generalfeedbackmaster=MasterFeedback::where('feedback_sub_type',1)->where('status',1)->orderBy('id','DESC')->get();
            $speakerfeedbackmaster=MasterFeedback::where('feedback_sub_type',3)->orderBy('id','DESC')->get();
            $facilitiesfeedbackmaster=MasterFeedback::where('feedback_sub_type',2)->orderBy('id','DESC')->get();
            
           /***  Get All Given Feedback ***/
            $loggedInUser=Auth::user();
           
            
            $givenfeedback= UserGeneralFeedbacks::where('training_id',$crt->id)->where('user_id',$loggedInUser->id)->pluck('mark','master_feedback_id')->toArray();
           /***** Get all speaker by training session */   
           $allspeaker= $training->trainingSessions->where('session_type',2)->where('final_submit',1)->where('resource_type','!=',2)->groupBy('resource_person')->all();
           $allsessionspeaker=count($allspeaker);
           $trainingSpeker=array();
           if(!empty($allspeaker)){
           foreach($allspeaker as $speaker){
            $resource_person=$speaker->pluck('resource_person','resource_type')->first();
                    $resource_type=$speaker->pluck('resource_type')->first();
            if ($resource_type == 0) {
                $resource_person_name[] = DB::table('users')
                    ->where('id', $resource_person)
                    ->pluck(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS user_name"),'users.id as user_id')
                    ->toArray();
            
            } elseif ($resource_type == 1) {
                $resource_person_name[] = DB::table('faculty')
                    ->where('id', $resource_person)
                    ->pluck('faculty.name as user_name','faculty.id as user_id')
                    ->toArray();        
           }
        }
        $trainingSpeker=$resource_person_name;
    }
    
        $givenSpeakerfeedback= UserSpeakerFeedbacks::where('training_id',$crt->id)->where('user_id',$loggedInUser->id)->groupBy('speaker_id')->pluck('speaker_id')->toArray(); 
        $allgivenSpeakerfeedback=count($givenSpeakerfeedback);
        $finalSpekaerFeedback=UserSpeakerFeedbackFinal::where('training_id',$crt->id)->where('user_id',$loggedInUser->id)->where('final_submit',1)->count();
        
        return view('backend.feedbacks.user.createFeedback',compact('training','generalfeedbackmaster','facilitiesfeedbackmaster','givenfeedback','trainingSpeker','speakerfeedbackmaster','givenSpeakerfeedback','finalSpekaerFeedback','allgivenSpeakerfeedback','allsessionspeaker'));
   }

   public function storeFeedback(StoreGeneralFeedbackRequest $request){

    $training_id=$request->training_id;
    $user_id=Auth::user()->id;
    $tab=$request->tab;
        foreach($request->mark as $feedback_id => $mark ){
            UserGeneralFeedbacks::create(['training_id'=>$training_id,'user_id'=>$user_id,'master_feedback_id'=>$feedback_id,'mark'=>(int)$mark]);
        }

        
        return back()->withInput(['tab'=>$tab])->withFlashSuccess(trans('Your general feedback has been submitted')); 
   }


   public function storeSpeakerFeedback(StoreSpeakerFeedbackRequest $request){

    $training_id=$request->training_id;
    $tab=$request->tab;
    $user_id=Auth::user()->id;
    
        foreach($request->mark as $feedback_id => $mark ){
            UserSpeakerFeedbacks::create(['training_id'=>$training_id,'user_id'=>$user_id,'speaker_id'=>$request->speaker_id,'master_feedback_id'=>$feedback_id,'mark'=>(int)$mark]);
        }

        
        return back()->withInput(['tab'=>$tab])->withFlashSuccess(trans('Your speaker feedback has been submitted')); 
   }

   public function getSpeakerFeedback(Crttraining $crt,Request $request){

    $has_view = false;
         $has_delete = false;
         $has_edit = false;
         $has_publish = false;
         $has_unpublish = false;
                    
         
         if (auth()->user()->isAdmin() ) {
             $has_view = true;
             $has_edit = true;
             $has_delete = true;
             $has_publish = true;
             $has_unpublish = true;
         }elseif(auth()->user()->is_admin == 1){
             $has_view = true;
             $has_edit = true;
             $has_delete = true;
             $has_publish = true;
             $has_unpublish = true;
         }
         $user_id=Auth::user()->id;
       $speakerfeedback= UserSpeakerFeedbacks::where('training_id',$crt->id)->where('user_id',$user_id)->groupBy('speaker_id')->get();
         return DataTables::of($speakerfeedback)
             ->addIndexColumn()

             ->addColumn('speaker_name', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                if ($q->resource_type == 0) {
                    $resource_person = "";
                    $resource_person = DB::table('users')
                        ->where('id', $q->speaker_id)
                        ->value(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS first_name"));
                    $view = $resource_person;
                } elseif ($q->resource_type == 1) {

                    $resource_person = "";
                    $resource_person = DB::table('faculty')
                        ->where('id', $q->speaker_id)
                        ->value('faculty.name');

                    $view = $resource_person;
                } elseif ($q->resource_type == 2) {
                    $view = $q->remark;
                }

                return $view;
            })

            ->addColumn('details', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $speakerFeedback= UserSpeakerFeedbacks::
                join('master_feedbacks','master_feedbacks.id','user_speaker_feedbacks.master_feedback_id')
                ->select('user_speaker_feedbacks.mark','user_speaker_feedbacks.master_feedback_id as feedback_id','user_speaker_feedbacks.id as id','master_feedbacks.title','user_speaker_feedbacks.user_id as user_id','user_speaker_feedbacks.training_id as training_id')
                ->where('speaker_id',$q->speaker_id)
                ->where('training_id',$q->training_id)
                ->where('user_id',$q->user_id)
                ->get();
                return view('backend.feedbacks.user.partials.details', ['speakerFeedback' => $speakerFeedback])->render();
            })
             ->rawColumns(['speaker_name','details'])
             ->make();

   }

   public function userSpeakerFinalFeedback(Crttraining $crt){
            $data=array();
            $user_id=Auth::user()->id;
            $submitted=UserSpeakerFeedbackFinal::create(['training_id'=>$crt->id,'user_id'=>$user_id,'final_submit'=>1]);
            $data['sucess']=1;
            $data['message']="submitted sucessfully";
            
        if($submitted){
            return json_encode($data);
        } else {
            return abort('422');
        }
   }

    
    public function feedbackReport()
    {
        $financialYear = FinancialYear::orderByDesc('start_date')
            ->get();

        $tracks = Track::where('status', 1)->get();
        return view('backend.masterFeedback.feedbackReport', compact('financialYear', 'tracks'));
    }
    public function getCategoryByTrack(Track $track)
    {
        $qry  = Category::where('status', 1);
        $qry->where('track_id', $track->id);
        return $track = $qry->select('name', 'id')->orderBy('name', 'asc')->get();
    }



    public function getTraningByCategoryYear(FinancialYear $financialyear, Category $category)
    {
        $trainings = Crttraining::where('status', 1)
            ->where('category_id', $category->id)
            ->whereBetween('end_date', [$financialyear->start_date, $financialyear->end_date])
            ->select('title', 'start_date', 'end_date', 'id')
            ->orderBy('start_date')
            ->get();

        $data = [];

        foreach ($trainings as $training) {
            $data[] = [
                'id' => $training->id,
                'name' => $training->title . ' (' .
                    Carbon::parse($training->start_date)->format('d-m-Y') .
                    ' to ' .
                    Carbon::parse($training->end_date)->format('d-m-Y') . ')'
            ];
        }

        return response()->json($data);
    }

    public function getCandidateBytraining(Crttraining $training)
    {
        $users = Attendance::join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
            ->join('users', 'users.id', '=', 'attendances_history.user_id')
            ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')

            ->leftJoin('user_general_feedbacks', function ($join) use ($training) {
                $join->on('user_general_feedbacks.user_id', '=', 'users.id')
                    ->where('user_general_feedbacks.training_id', '=', $training->id);
            })

            ->where('attendances.training_id', $training->id)
            ->where('attendances_history.present', 1)
            ->where('attendances_history.presentpm', 1)
            ->where('attendances.status', 1)

            ->select(
                'users.id as user_id',
                'users.emp_code',
                DB::raw("CONCAT(users.first_name, ' ', users.last_name) as name"),
                'digital_user_details.designation',
                'attendances.training_id',
                'user_general_feedbacks.mark as feedback_mark'
            )

            ->groupBy('attendances_history.user_id')
            ->orderBy('digital_user_details.designation', 'DESC')
            ->orderBy('users.emp_code')
            ->get();

        return DataTables::of($users)
            ->addIndexColumn()

            ->addColumn('feedback_status', function ($q) {
                return $q->feedback_mark ? 'Yes' : 'No';
            })

            ->addColumn('action', function ($q) {
                return $q->feedback_mark
                    ? '<button type="button" class="btn btn-primary">View Details</button>'
                    : '-';
            })

            ->rawColumns(['action'])
            ->make(true);
    }
}
