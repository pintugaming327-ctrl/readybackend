<?php

namespace App\Http\Controllers\Backend\Admin;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

use App\User;
use DB;
use Carbon\Carbon;
use App\Models\Userdetail;
use App\Models\Crttraining;
use App\Models\States;
use App\Models\Year;
use App\Models\Designations;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Track;

class TrainingNotAttendeesController extends Controller
{
	
    public function trainingNotAttendedList(Request $request)
    {
        
        //$year  = DB::table('years')->where('status','1')->select('year','id')->orderBy('year','Desc')->get();
        // $designations  = DB::table('designations')->where('status', '=', 1)->where('parent_designation_id', '!=','0')->select('designation','id')->orderBy('id','ASC')->get();
        // $functionalrole  = DB::table('functional_role')->select('role_name','id')->orderBy('id','ASC')->get();
        $loginStateId = auth()->user()->officeLocation->state_id; 
        if (auth()->user()->is_admin == 1 && $loginStateId == 44) {
            $states = States::where('status', 1)->orderBy('state', 'ASC')->get();
        } else {
            $states = States::where('status', 1)->where('id', '=', $loginStateId)->get();
        }

        $trackList=Track::where('status',1)->orderBy('id', 'ASC')->get();

        return view('backend.training_not_attended.training_not_attended_list',compact('trackList','states'));
    
    }

    public function allCategory(Request $request,$training_from,$training_to) {

        $track_id = $request->track_id;
        
        $qry  = DB::table('crttrainings')
                ->join('categories','categories.id','=','crttrainings.category_id')
                ->select('categories.name','categories.id')
                ->whereIn('crttrainings.track_id', $track_id);
        if($training_from!= '' && $training_to!=''){
            $qry->where(function($datas) use($training_from,$training_to){
        $datas->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$training_from, $training_to])
        ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$training_from, $training_to]);
        });
         }

         return $category = $qry->groupBy('crttrainings.category_id')->orderBy('categories.name','asc')->get();

      }

      public function allDesignation(Request $request,$training_from,$training_to) {

        $track_id = $request->track_id;
        
        $qry  = DB::table('crttrainings')
                ->join('crt_designations','crt_designations.crt_id','=','crttrainings.id')
                ->join('designations','designations.id','=','crt_designations.designation_id')
                ->select('designations.designation','designations.id')
                ->whereIn('crttrainings.track_id', $track_id)->where('crttrainings.status',1)->whereIn('crttrainings.mode_of_training',[0,3]);
        if($training_from!= '' && $training_to!=''){
            $qry->where(function($datas) use($training_from,$training_to){
        $datas->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$training_from, $training_to])
        ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$training_from, $training_to]);
        });
         }

         return $category = $qry->groupBy('crt_designations.designation_id')->orderBy('designations.designation','asc')->get();

      }

    //   public function alltrack(Request $request) {       
        
        
    //     $qry  = DB::table('tracks')->where(['status' => '1']);
                                                
    //    return $track = $qry->select('name','id')->orderBy('name','asc')->get();
    // }

      public function trainingallCategory($catid, $training_from,$training_to, $trackid)
      {
        
         $category_id = explode(",",$catid);    

         $track_id = explode(",",$trackid);
        
         
         $trackChangeArr = array();
         $result = array();
       
         $qry  = DB::table('crttrainings')
         ->join('mode_of_training', 'mode_of_training.id', '=', 'crttrainings.mode_of_training')
         ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
         ->join('states', 'states.id', '=', 'crttrainings.state_id')
         ->select('crttrainings.title','crttrainings.id','crttrainings.start_date','crttrainings.end_date','crttrainings.training_for','states.state as hostingstate',
         'mode_of_training.name');
         //->whereIn('mode_of_training',[0,1,3]);
      
        
        $qry->whereIn('crttrainings.category_id', $category_id)->whereIn('crttrainings.track_id', $track_id);

        if($training_from!= '' && $training_to!=''){
            $qry->where(function($datas) use($training_from,$training_to){
        $datas->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$training_from, $training_to])
        ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$training_from, $training_to]);
        });
         }
         
         $training = $qry->where('crttrainings.designationid','=',1)->groupby('attendances.training_id')
             ->orderBy('crttrainings.start_date','desc')
             ->get();
     
     
      foreach ($training as $ids => $value) {
                 $result[$ids] = array(
                     'id'  => $value->id,
                     'title' => $value->title.'('.date('d-m-Y',strtotime($value->start_date)).' to '.date('d-m-Y',strtotime($value->end_date)).')',
                     'duration'  => date("d-m-Y", strtotime($value->start_date)) . ' to ' . date("d-m-Y", strtotime($value->end_date)),
                     'crt_title' => $value->title,
                     'crt_mode' => $value->name,
                     'crt_for' => $value->training_for,
                     'crt_by' => $value->hostingstate,
                 );
             }
                 
         $trackChangeArr['crtdetails'] = $result;
        
         return json_encode($trackChangeArr);
      }

      public function trainingNotAttendedListAjax(Request $request)
      {
          $crtid = $request->crtid;
          $track_id = $request->track_id;
          $category_id = $request->category_id;
          $state_id = $request->state_id;
          $designid = $request->designfunctid;

          // State admin
          $stateid = DB::table('user_tracks')->where('user_id', auth()->user()->id)->pluck('state_id');
          $state_user_office_id  = DB::table('locations')->whereIn('state_id', $state_id)->pluck('id')->toArray();
          $state_user_id  = DB::table('user_details')->whereIn('office_id', $state_user_office_id)->pluck('user_id')->toArray();
        
          $currentdate = Carbon::now()->format('Y-m-d');
          $lasttwodate = Carbon::now()->subMonths(2)->format('Y-m-d');

          $currenttrainings1 = DB::table('crttrainings')
                ->join('tab_training_status', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                ->join('users', 'users.id', '=', 'tab_training_status.user_id')
                ->select('users.emp_code')
                ->where('crttrainings.status', '1')
                ->where('tab_training_status.status', '1')
                ->where('tab_training_status.role_id', '2')
                ->whereIn('crttrainings.track_id', $track_id)
                ->whereNotIn('crttrainings.id', $crtid)
                ->where(function ($query) use ($lasttwodate, $currentdate) {
                    $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$lasttwodate, $currentdate])
                        ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$lasttwodate, $currentdate]);
                })
                ->get();
             $currenttrainings = $currenttrainings1->pluck('emp_code')->toArray();           
          
          
          // Optimizing the first query by removing redundant subqueries and eager loading where possible
          $datas1 = DB::table('crttrainings')
              ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
              ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
              ->join('users', 'users.id', '=', 'attendances_history.user_id')
              ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
              ->select('users.emp_code')
              ->where('users.active', 1)
              ->where('attendances_history.present', 1)
              ->whereIn('attendances_history.user_id', $state_user_id)
              ->whereIn('crttrainings.id', $crtid)
              ->whereIn('crttrainings.track_id', $track_id)
              ->whereIn('crttrainings.category_id', $category_id)
            //   ->whereIn('crt_designations.designation_id', $designid)
              ->groupBy('attendances.training_id', 'attendances_history.user_id')
              ->get();      
          $empArr = $datas1->pluck('emp_code')->toArray();
          
          $mergedEmpCodes = array_merge($currenttrainings, $empArr);
          
          // Optimizing the second query with eager loading and removing redundant subqueries
          $datas = DB::table('users')
              ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
              ->join('user_details', 'user_details.user_id', '=', 'users.id')
              ->join('locations', 'locations.id', '=', 'user_details.office_id')
              ->select('digital_user_details.mobile', 'users.id as user_id', 'digital_user_details.emp_title', 
                       'digital_user_details.superannuation_date', 'digital_user_details.fullname', 
                       'digital_user_details.designation', 'digital_user_details.email', 'digital_user_details.empcode', 
                       'digital_user_details.state', 'digital_user_details.place_of_posting','digital_user_details.reporting_off_code'
                       ,'digital_user_details.reporting_off_name','digital_user_details.reporting_off_email')
              ->where('users.active', 1)
              ->whereNotIn('users.emp_code', $mergedEmpCodes)
              ->whereIn('locations.state_id', $state_id)
              ->whereIn('user_details.designation_id', $designid)
              ->orderBy(DB::raw('TRIM(digital_user_details.state)'), 'ASC')
              ->orderBy('users.emp_code', 'ASC')
              ->get();
      
          if ($request->ajax()) {
              return DataTables::of($datas)
                  ->addIndexColumn()
                  ->addColumn('actions', function ($datas) {
                      return '';  // Actions can be implemented as per your requirements
                  })
                  ->addColumn('empcode', function ($datas) {
                      return $datas->empcode;
                  })
                  ->addColumn('fullname', function ($datas) {
                      return $datas->emp_title . ' ' . $datas->fullname;
                  })
                  ->addColumn('designation', function ($datas) {
                      return $datas->designation;
                  })
                  ->addColumn('email', function ($datas) {
                      return $datas->email;
                  })
                  ->addColumn('reporting_off_name', function ($datas) {
                      return $datas->reporting_off_name;
                  })
                  ->addColumn('reporting_off_code', function ($datas) {
                      return $datas->reporting_off_code;
                  })
                  ->addColumn('reporting_off_email', function ($datas) {
                      return $datas->reporting_off_email;
                  })
                  ->addColumn('mobile', function ($datas) {
                      return $datas->mobile ?? '--';
                  })
                  ->addColumn('place_of_posting', function ($datas) {
                      return wordwrap($datas->place_of_posting . ', ' . $datas->state, 35, "<br>\n");
                  })
                  ->addColumn('superannuationdate', function ($datas) {
                      return date("d-m-Y", strtotime($datas->superannuation_date));
                  })
                  ->addColumn('attendent', function ($datas) {
                      $traininguser = DB::table('attendances_history')
                          ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                          ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                          ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date','crttrainings.id')
                          ->where('attendances_history.user_id', '=', $datas->user_id)
                          ->where('attendances_history.present', '=', '1')
                          ->where('crttrainings.status', '=', '1')
                          ->groupBy('attendances.training_id')
                          ->orderBy('crttrainings.start_date', 'desc')
                          ->get();
                          $traininguser_id = $traininguser->pluck('id')->toArray();
                         
                      $trainingapproved = DB::table('tab_training_status')
                          ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                          ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                          ->where('tab_training_status.user_id', '=', $datas->user_id)
                          ->whereNotIn('tab_training_status.crt_id', $traininguser_id)
                          ->whereDate('crttrainings.start_date', '<=', Carbon::now())
                          ->where('crttrainings.status', '=', '1')
                          ->where('tab_training_status.status', '=', '1')
                          ->orderBy('crttrainings.start_date', 'desc')
                          ->get();
      
                          $user_training_name = view('backend.datatable.attendent')
                          ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
                          ->render();
      
                      $usertrainingapproved = view('backend.datatable.attendent')
                          ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
                          ->render();
      
                      return $user_training_name . $usertrainingapproved;
                  })
                  ->addColumn('upcoming', function ($datas) {
                      $traininguser = DB::table('attendances_history')
                          ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                          ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                          ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                          ->where('attendances_history.present', '=', '1')
                          ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                          ->where('attendances_history.user_id', '=', $datas->user_id)
                          ->where('crttrainings.status', '=', '1')
                          ->groupBy('attendances.training_id')
                          ->get();
                          $user_training_name = view('backend.datatable.attendent')
                                              ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
                                              ->render();
                      $trainingnomination = DB::table('tab_training_status')
                          ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                          ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                          ->where('tab_training_status.user_id', '=', $datas->user_id)
                          ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                          ->where('crttrainings.status', '=', '1')
                          ->where('tab_training_status.status', '=', '3')
                          ->get();
                          $usertrainingnomination = view('backend.datatable.attendent')
                     ->with(['traininguser' => $trainingnomination, 'type' => 'Applied for Nomination:-'])
                    ->render();
      
                      $trainingshortlisted = DB::table('tab_training_status')
                          ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                          ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                          ->where('tab_training_status.user_id', '=', $datas->user_id)
                          ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                          ->where('crttrainings.status', '=', '1')
                          ->where('tab_training_status.status', '=', '4')
                          ->where('tab_training_status.role_id', '=', '2')
                          ->get();
                          $usertrainingshortlisted = view('backend.datatable.attendent')
                                            ->with(['traininguser' => $trainingshortlisted, 'type' => 'Shortlisted:-'])
                                            ->render();
                      $trainingapproved = DB::table('tab_training_status')
                          ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                          ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                          ->where('tab_training_status.user_id', '=', $datas->user_id)
                          ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                          ->where('crttrainings.status', '=', '1')
                          ->where('tab_training_status.status', '=', '1')
                          ->get();
      
                      $usertrainingapproved = view('backend.datatable.attendent')
                          ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
                          ->render();
      
                      return $user_training_name . $usertrainingnomination . $usertrainingshortlisted . $usertrainingapproved;
                  })
                  ->addColumn('traininglastsixmonth', function ($datas) {
                      $trainingcategories = DB::table('attendances_history')
                          ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                          ->where('attendances_history.user_id', '=', $datas->user_id)
                          ->where('attendances_history.present', '=', '1')
                          ->whereDate('attendence_date', '>=', Carbon::now()->subMonths(6))
                          ->groupBy('attendances.training_id')
                          ->count();
      
                      return $trainingcategories == 0 ? 'No' : '<strong style="color: black;">Yes</strong>';
                  })
                  ->rawColumns(['actions', 'place_of_posting', 'superannuationdate', 'attendent', 'upcoming', 'traininglastsixmonth'])
                  ->make();
          }
      }
      

//     public function trainingNotAttendedListAjax(Request $request)
// {


//     $crtid = $request->crtid;  
    
//     $track_id = $request->track_id;
//     $category_id = $request->category_id;
//     $state_id = $request->state_id;    
   
//         $designid = $request->designfunctid;        
    
//     //state admin
//     $stateid = DB::table('user_tracks')->where('user_id', auth()->user()->id)->pluck('state_id');
//     $state_user_office_id  = DB::table('locations')->whereIn('state_id',  $state_id)->pluck('id')->toArray();        
//     $state_user_id  = DB::table('user_details')->whereIn('office_id',  $state_user_office_id)->pluck('user_id')->toArray();
//     //end state admin
    
    
//         $datas1  = DB::table('crttrainings')
//         ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
//         ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
//         ->join('users', 'users.id', '=', 'attendances_history.user_id')
//         ->join('crt_designations','crt_designations.crt_id','=','crttrainings.id')
//         ->select('users.emp_code')
//         ->where('users.active',1)
//         ->where('attendances_history.present',1)
//         ->groupby('attendances.training_id')
//         ->groupby('attendances_history.user_id');
//         $datas1->whereIn('attendances_history.user_id', $state_user_id);        
//        $datas1->whereIn('crttrainings.id',$crtid)->whereIn('crttrainings.track_id',$track_id)
//        ->whereIn('crttrainings.category_id',$category_id)->whereIn('crt_designations.designation_id',$designid);             
    
//     $datas1 = $datas1->get();      
//         $empArr = [];
//         foreach ($datas1 as  $value) {
//             $empArr[] = $value->emp_code;
//         }
        
        
//                 $datas = DB::table('users')
//                 ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
//                 ->join('user_details','user_details.user_id','=','users.id')
//                 ->join('locations','locations.id','=','user_details.office_id')
//                 ->select('digital_user_details.mobile','users.id as user_id','digital_user_details.emp_title', 'digital_user_details.superannuation_date','digital_user_details.fullname', 'digital_user_details.designation', 'digital_user_details.email','digital_user_details.empcode', 'digital_user_details.state','digital_user_details.place_of_posting')
//                 ->where('users.active',1)
//                 ->whereNotIn('users.emp_code',$empArr)
//                 ->whereIn('locations.state_id',$state_id)->whereIn('user_details.designation_id',$designid)
//                 ->orderBy(DB::raw('TRIM(digital_user_details.state)'), 'ASC')->orderBy('users.emp_code', 'ASC')->get();  
       
//    if ($request->ajax()) {
//     return DataTables::of($datas)
//     ->addIndexColumn()
//     ->addColumn('actions', function ($datas){
//         $view = "";
//         $edit = "";
//         $delete = "";
//     })
//     ->addColumn('empcode', function($datas){
//         $empcode = $datas->empcode;
//          return $empcode;
//         })
           
//         ->addColumn('fullname', function($datas){
//             $fullname = $datas->emp_title.' '.$datas->fullname;
//              return $fullname;
//             })

//             ->addColumn('designation', function($datas){
//                 $designation = $datas->designation;
//                  return $designation;
//                 })

//         ->addColumn('email', function($datas){
//                 $email = $datas->email;
//                  return $email;
//                 })

//                 ->addColumn('mobile', function ($datas) {
//                     $mobile = $datas->mobile ?? '--';
//                     return $mobile;
//                 })

//         ->addColumn('place_of_posting', function($datas){
//                 $place_of_posting = $datas->place_of_posting.', '.$datas->state;
//                 $place_of_posting = wordwrap($place_of_posting,35,"<br>\n");
//                     return $place_of_posting;
//                         })
//         ->addColumn('superannuationdate', function($datas){
//              $superannuationdate = date("d-m-Y", strtotime($datas->superannuation_date));
//               return $superannuationdate;
//              })

            //  ->addColumn('attendent', function ($datas) {
            //     $traininguser = DB::table('attendances_history')
            //         ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
            //         ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
            //         ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
            //         ->where('attendances_history.user_id', '=', $datas->user_id)
            //         ->where('attendances_history.present', '=', '1')
            //         ->where('crttrainings.status', '=', '1')
            //         ->groupBy('attendances.training_id')
            //         ->orderBy('crttrainings.start_date','desc')
            //         ->get();
            //     $traininguser_id = DB::table('attendances_history')
            //         ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
            //         ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
            //         ->where('attendances_history.user_id', '=', $datas->user_id)
            //         ->where('attendances_history.present', '=', '1')
            //         ->where('crttrainings.status', '=', '1')
            //         ->groupBy('attendances.training_id')
            //         ->pluck('crttrainings.id')
            //         ->toArray();
               
    
            //     $user_training_name = view('backend.datatable.attendent')
            //         ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
            //         ->render();   
    
            //     $trainingapproved = DB::table('tab_training_status')
            //         ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
            //         ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
            //         ->where('tab_training_status.user_id', '=', $datas->user_id)
            //        ->whereNotIn('tab_training_status.crt_id', $traininguser_id)
            //        ->whereDate('crttrainings.start_date','<=', Carbon::now())
            //        ->where('crttrainings.status', '=', '1')
            //         ->where('tab_training_status.status', '=', '1')
            //         ->orderBy('crttrainings.start_date','desc')
            //         ->get();
    
            //     $usertrainingapproved = view('backend.datatable.attendent')
            //         ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
            //         ->render();  
    
            //     $view = $user_training_name.''.$usertrainingapproved;
               
            //     return $view;
            // })
    
            
//             ->addColumn('upcoming', function ($datas) {
//                 $traininguser = DB::table('attendances_history')
//                     ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
//                     ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
//                     ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
//                     ->where('attendances_history.present', '=', '1')
//                     ->whereDate('crttrainings.start_date','>=', Carbon::now())
//                     ->where('attendances_history.user_id', '=', $datas->user_id)
//                     ->where('crttrainings.status', '=', '1')
//                     ->groupBy('attendances.training_id')
//                     ->get();
    
//                 $user_training_name = view('backend.datatable.attendent')
//                     ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
//                     ->render();
    
//                 $trainingnomination = DB::table('tab_training_status')
//                     ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
//                     ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
//                     ->where('tab_training_status.user_id', '=', $datas->user_id)
//                     ->whereDate('crttrainings.start_date','>=', Carbon::now())
//                     ->where('crttrainings.status', '=', '1')
//                     ->where('tab_training_status.status', '=', '3')->get();
//                 $usertrainingnomination = view('backend.datatable.attendent')
//                     ->with(['traininguser' => $trainingnomination, 'type' => 'Applied for Nomination:-'])
//                     ->render();
    
//                 $trainingshortlisted = DB::table('tab_training_status')
//                     ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
//                     ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
//                     ->where('tab_training_status.user_id', '=', $datas->user_id)
//                     ->whereDate('crttrainings.start_date','>=', Carbon::now())
//                     ->where('crttrainings.status', '=', '1')
//                     ->where('tab_training_status.status', '=', '4')->where('tab_training_status.role_id', '=', '2')->get();
//                 $usertrainingshortlisted = view('backend.datatable.attendent')
//                     ->with(['traininguser' => $trainingshortlisted, 'type' => 'Shortlisted:-'])
//                     ->render();
//                 $trainingapproved = DB::table('tab_training_status')
//                     ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
//                     ->select('crttrainings.title','crttrainings.start_date','crttrainings.end_date')
//                     ->where('tab_training_status.user_id', '=', $datas->user_id)
//                     ->whereDate('crttrainings.start_date','>=', Carbon::now())
//                     ->where('crttrainings.status', '=', '1')
//                     ->where('tab_training_status.status', '=', '1')->get();
//                 $usertrainingapproved = view('backend.datatable.attendent')
//                     ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
//                     ->render();
                
//                 $view = $user_training_name . '' . $usertrainingnomination . '' . $usertrainingshortlisted . '' . $usertrainingapproved ;
    
//                 return $view;
    
//             })
    
//             ->addColumn('traininglastsixmonth', function ($datas) {
//                 $trainingcategories = DB::table('attendances_history')
//                     ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
//                     ->where('attendances_history.user_id', '=', $datas->user_id)
//                     ->where('attendances_history.present', '=', '1')
//                     ->whereDate('attendence_date', '>=', Carbon::now()->subMonths(6))
//                     ->groupBy('attendances.training_id')
//                     ->count();                      
//                    if($trainingcategories == '0'){
//                     $view = 'No';
//                    }else{
//                     $view = '<strong style="color: black;">Yes</strong>';
//                    }
//                 return $view;
//             })
            
                 
//          ->rawColumns(['actions','place_of_posting','superannuationdate','attendent','upcoming','traininglastsixmonth'])->make();
//             }



// }
    

    



}