<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\CheckcontentController;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\Models\BillSanctionOrder;
use App\Models\Userdetail;
use App\Models\Track;
use App\Models\Crttraining;
use Carbon\Carbon;
use DateTime;
use DB;
use Storage;
use Response;
use Validator;

class SummaryParticipationController extends Controller
{
  
    // Start Report
    function summaryindex() {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
     
        $track=Track::where('status',1)->orderBy('id', 'ASC')->get();
        return view('backend.summaryofparticipation.summary_of_participation', compact('track'));
    }
   
   
    public function participationtrainingTrackList(Request $request) {
        $track_id = $request->track_id; 
        $type = $request->type; 
        $from_date = $request->from_date;
            $to_date = $request->to_date;

        // $financialYearfunct = $request->financialYearfunct;
        // $currentYear = date('Y');

        // if($financialYearfunct == 1 || $financialYearfunct == null){
        //     if (date('m-d') < '04-01') {
        //     // Financial year from previous year (e.g., 2023-04-01 to 2024-03-31)
        //         $from_date = ($currentYear - 1) . "-04-01";
        //         $to_date = $currentYear . "-03-31";
        //     } else {
        //     // Financial year from current year (e.g., 2024-04-01 to 2025-03-31)
        //         $from_date = $currentYear . "-04-01";
        //         $to_date = ($currentYear + 1) . "-03-31";
        //     }
        // }else{
        //     $from_date = $request->from_date;
        //     $to_date = $request->to_date;
        // }

       
        $training  = DB::table('crttrainings')
            ->join('states', 'states.id', '=', 'crttrainings.state_id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->select(DB::raw("CONCAT(crttrainings.title, ' (', DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y'), ')') AS title"),'venues.address','crttrainings.venue_id','crttrainings.track_id','crttrainings.id','crttrainings.start_date','crttrainings.end_date','crttrainings.training_for','states.state as hostingstate')
            ->where('crttrainings.status', '1')
            ->whereIn('crttrainings.training_type', ['6', '7'])
            ->where('crttrainings.mode_of_training','!=', '1')
            ->where(function($query) use($from_date,$to_date){
                if($from_date!= '' && $to_date!=''){
                    $query->whereBetween('crttrainings.start_date', [$from_date, $to_date]);
                    $query->orWhereBetween('crttrainings.end_date', [$from_date, $to_date]);
                   
                  
                }
            })
            ->where(function($query) use($track_id){
                if ($track_id != null) {
                    $query->whereIn('crttrainings.track_id',$track_id);
                }
            });
    
        if($type == 2){
            $training->groupBy('crttrainings.venue_id')->orderBy('venues.address','asc');
        }else{
            $training->orderBy('crttrainings.start_date','Desc');
        }

        $training = $training->get();
       
        return $training;

    }
    /* 
    ** Start Bill & Sanction Order
    */

    public function getparticipationData(Request $request)
    {
        $from_date = $request->from_date;
        $track_id = $request->track_id;
        $to_date = $request->to_date;
        $training = $request->training;
        $type = $request->type;
        // $financialYearfunct = $request->financialYearfunct;
        // $currentYear = date('Y');
        
        // if($financialYearfunct == 1 || $financialYearfunct == null){
        //     if (date('m-d') < '04-01') {
        //     // Financial year from previous year (e.g., 2023-04-01 to 2024-03-31)
        //         $from_date = ($currentYear - 1) . "-04-01";
        //         $to_date = $currentYear . "-03-31";
        //     } else {
        //     // Financial year from current year (e.g., 2024-04-01 to 2025-03-31)
        //         $from_date = $currentYear . "-04-01";
        //         $to_date = ($currentYear + 1) . "-03-31";
        //     }
        // }else{
        //     $from_date = $request->from_date;
        //     $to_date = $request->to_date;
        // }

        $qry = DB::table('crttrainings')
            ->select(
                'crttrainings.title','crttrainings.id AS training_id','venues.address','crttrainings.start_date','crttrainings.end_date',
                DB::raw("CONCAT(DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y')) AS duration")               
            )
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->whereIn('crttrainings.training_type', ['6', '7'])
            ->where('crttrainings.status', '1');
            if($type ==2){
                if ($request->training != null) {
                    $qry->whereIn('crttrainings.track_id', $track_id);
                    $qry->whereIn('crttrainings.venue_id', $training);
                    $qry->where(function($query) use($from_date,$to_date){
                            $query->whereBetween('crttrainings.start_date', [$from_date, $to_date]);
                            $query->orWhereBetween('crttrainings.end_date', [$from_date, $to_date]);
                    });
                    
                }               
            }else{
                if ($request->training != null) {
                    $qry->whereIn('crttrainings.id', $training);
                }
            }
       
            
            $training = $qry->orderBy('crttrainings.start_date','desc')
            ->get();
            
        return DataTables::of($training)
            ->addIndexColumn()
            ->addColumn('nominatedOfficers', function ($q)  {
                $data = DB::table('attendances')
                    ->select(DB::raw('COUNT(DISTINCT attendances_history.user_id) as totaldata'))
                    ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->where('attendances.training_id', $q->training_id)
                    ->groupBy('attendances.training_id')
                    ->first();
                return isset($data->totaldata) ? '<a href="#" data-toggle="modal" style="color: #0400f1" data-target="#detailsModal" data-title="Nominated Officers List"  data-venue="'.$q->address.'" data-training="'.$q->title.'"  data-duration="'.$q->duration.'" data-btn_id="1" data-id="'.$q->training_id.'">'.$data->totaldata.'</a>' : '0';

            })
            ->addColumn('numberparticipants', function ($q)  {                
                
                $data = DB::table('attendances')
                ->select(DB::raw('COUNT(DISTINCT attendances_history.user_id) as totaldata'))
                ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->where('attendances.training_id', $q->training_id)
                ->where('attendances_history.present', '1')
                ->groupBy('attendances.training_id')
                ->first();
                return isset($data->totaldata) ? '<a href="#" data-toggle="modal" style="color: #0400f1" data-target="#detailsModal" data-title="Participants List" data-btn_id="2" data-venue="'.$q->address.'" data-training="'.$q->title.'"  data-duration="'.$q->duration.'" data-id="'.$q->training_id.'">'.$data->totaldata.'</a>' : '0';

            })

            ->addColumn('notparticipants', function ($q)  {                
                
                $attend = DB::table('attendances')
                ->where('training_id', $q->training_id)
                ->pluck('id');  // Get all attendance IDs for the given training

                $terainingDatsCount = count($attend);  // Count the total number of training days
                // Get users who have all their attendance days as absences (present = 0)
                $data = DB::table('attendances_history')
                ->whereIn('attendance_id', $attend)  // Filter by the attendance IDs for the given training
                ->where('present', 0)  // Only consider absences (present = 0)
                ->groupBy('user_id')  // Group by user_id to get absences per user
                ->havingRaw('count(distinct attendance_id) = ?', [$terainingDatsCount])  // Only include users whose absent days match the total training days
                ->select('user_id', DB::raw('count(distinct attendance_id) as absent_days'))  // Count the distinct attendance IDs for absences
                ->get();                   
                $totaldata =  count($data);
                return $totaldata > 0 ? '<a href="#" data-toggle="modal" style="color: #0400f1" data-target="#detailsModal" data-title="List of Nominated Officers Not Attended Training" data-venue="'.$q->address.'" data-training="'.$q->title.'"  data-duration="'.$q->duration.'"  data-btn_id="3"  data-id="'.$q->training_id.'">'.$totaldata.'</a>' : '0';

            })
            ->addColumn('partialdayabsent', function ($q)  {                
                $attend = DB::table('attendances')
                ->where('training_id', $q->training_id)
                ->pluck('id');  // Get all attendance IDs for the given training

                $terainingDatsCount = count($attend);  // Count the total number of training days
                $data1 = DB::table('attendances_history')
                    ->whereIn('attendance_id', $attend)
                    ->where('present', 0)
                    ->groupBy('user_id')
                    ->select('user_id', DB::raw('count(distinct attendance_id) as absent_days'))
                    ->havingRaw('count(distinct attendance_id) < ?', [$terainingDatsCount])  // Only users with fewer absent days than total training days
                    ->get();
                    $totaldata =  count($data1);
                
                return $totaldata > 0 ? '<a href="#" data-toggle="modal" style="color: #0400f1" data-target="#detailsModal" data-title="Partial day Absent" data-venue="'.$q->address.'" data-training="'.$q->title.'"  data-duration="'.$q->duration.'"  data-btn_id="4"  data-id="'.$q->training_id.'">'.$totaldata.'</a>' : '0';

            })
            ->addColumn('bill_no', function ($q)  { 
                $data = DB::table('bill_sanction_orders')->select('bill_no')
                ->where('training_id', $q->training_id)->first();
                return isset($data->bill_no) ? $data->bill_no : '---';
            })
            ->addColumn('requested_amount', function ($q)  { 
                $data = DB::table('bill_sanction_orders')->select('bill_amount')
                ->where('training_id', $q->training_id)->first();
                return isset($data->bill_amount) ? number_format($data->bill_amount, 2) : '---';
            })
            ->addColumn('sanction_order_no', function ($q)  { 
                $data = DB::table('bill_sanction_orders')->select('sanction_order_no')
                ->where('training_id', $q->training_id)->first();
                return isset($data->sanction_order_no) ? $data->sanction_order_no : '---';
            })
            ->addColumn('sanctioned_amount', function ($q)  { 
                $data = DB::table('bill_sanction_orders')->select('sanction_order_amount')
                ->where('training_id', $q->training_id)->first();
                return isset($data->sanction_order_amount) ? number_format($data->sanction_order_amount, 2) : '---';
            })
            ->addColumn('UTR_no', function ($q)  { 
                $data = DB::table('bill_sanction_orders')->select('utr_no')
                ->where('training_id', $q->training_id)->first();
                return isset($data->utr_no) ? $data->utr_no : '---';
            })
            ->addColumn('released_amount', function ($q)  { 
                $data = DB::table('bill_sanction_orders')->select('amount')
                ->where('training_id', $q->training_id)->first();
                return isset($data->amount) ? number_format($data->amount, 2) : '---';
            })

            ->addColumn('attendance_sheet', function ($q)  { 
                $data = DB::table('attendance_uploads')->select('id','file_name')
                ->where('training_id', $q->training_id)->first();                
                if ($data && isset($data->file_name)) {
                    $url = route('admin.trainings.attendance.document', ['attendanceDoc' => $data->id]);                    
                    return '<a href="'.$url.'" class="btn btn-warning" target="_blank">View</a>';
                } else {
                    return '---';
                }
                
            })

            ->rawColumns(['attendance_sheet','partialdayabsent','nominatedOfficers','numberparticipants','notparticipants','bill_no','requested_amount','sanction_order_no','sanctioned_amount','UTR_no','released_amount'])
            ->make();
    }
    // End Bill & Sanction Order Report

   
    public function getParticipants(Request $request)
    {
        $training_id = $request->training_id;
        $type = $request->btn_id;
        
        $attend = DB::table('attendances')
                ->where('training_id', $training_id)
                ->pluck('id');
        $terainingDatsCount = count($attend);
        if($type == 2){
            $data = DB::table('attendances')
                ->select(
                    'users.email','designations.designation','digital_user_details.mobile', 
                    DB::raw("CONCAT(users.first_name, ' ', users.last_name) AS full_name"),
                    'users.emp_code', 
                    DB::raw("DATE_FORMAT(users.superannuation_date, '%d-%m-%Y') AS superannuation_date")
                )
                ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('users', 'attendances_history.user_id', '=', 'users.id')
		        ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                ->where('attendances.training_id', $training_id)->where('attendances_history.present', 1)
                ->groupBy('attendances_history.user_id')
                ->get();
        }else if($type == 3){
                $data = DB::table('attendances_history')
                ->select(
                    'users.email','designations.designation','digital_user_details.mobile', 
                    DB::raw("CONCAT(users.first_name, ' ', users.last_name) AS full_name"),
                    'users.emp_code', 
                    DB::raw("DATE_FORMAT(users.superannuation_date, '%d-%m-%Y') AS superannuation_date")
                )
                ->join('users', 'attendances_history.user_id', '=', 'users.id')
                ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                ->whereIn('attendance_id', $attend)  // Filter by the attendance IDs for the given training
                ->where('attendances_history.present', 0)  // Only consider absences (present = 0)
                ->groupBy('attendances_history.user_id')  // Group by user_id to get absences per user
                ->havingRaw('count(distinct attendance_id) = ?', [$terainingDatsCount])  // Only include users whose absent days match the total training days
                // ->select('attendances_history.user_id', DB::raw('count(distinct attendances_history.attendance_id) as absent_days'))  // Count the distinct attendance IDs for absences
                ->get();  

        }else if($type == 4){
            $data = DB::table('attendances_history')
                    ->select(
                        'users.email','designations.designation','digital_user_details.mobile', 
                        DB::raw("CONCAT(users.first_name, ' ', users.last_name) AS full_name"),
                        'users.emp_code', 
                        DB::raw("DATE_FORMAT(users.superannuation_date, '%d-%m-%Y') AS superannuation_date"),
                        DB::raw("count(distinct attendances_history.attendance_id) AS absent_days")
                    )
                    ->join('users', 'attendances_history.user_id', '=', 'users.id')
                    ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
                    ->join('user_details', 'user_details.user_id', '=', 'users.id')
                    ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                    ->whereIn('attendances_history.attendance_id', $attend)
                    ->where('attendances_history.present', 0)
                    ->groupBy('attendances_history.user_id')
                    // ->select('user_id', DB::raw('count(distinct attendance_id) as absent_days'))
                    ->havingRaw('count(distinct attendances_history.attendance_id) < ?', [$terainingDatsCount])  // Only users with fewer absent days than total training days
                    ->get();                        

        }else{

            $data = DB::table('attendances')
                ->select(
                    'users.email','designations.designation','digital_user_details.mobile', 
                    DB::raw("CONCAT(users.first_name, ' ', users.last_name) AS full_name"),
                    'users.emp_code', 
                    DB::raw("DATE_FORMAT(users.superannuation_date, '%d-%m-%Y') AS superannuation_date")
                )
                ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('users', 'attendances_history.user_id', '=', 'users.id')
                ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                ->where('attendances.training_id', $training_id)
                ->groupBy('attendances_history.user_id')
                ->get();

        }
        // $data = DB::table('attendances')
        //         ->select(
        //             'users.email','designations.designation', 
        //             DB::raw("CONCAT(users.first_name, ' ', users.last_name) AS full_name"),
        //             'users.emp_code', 
        //             DB::raw("DATE_FORMAT(users.superannuation_date, '%d-%m-%Y') AS superannuation_date")
        //         )
        //         ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
        //         ->join('users', 'attendances_history.user_id', '=', 'users.id')
        //         ->join('user_details', 'user_details.user_id', '=', 'users.id')
        //         ->join('designations', 'user_details.designation_id', '=', 'designations.id')

        //         ->where('attendances.training_id', $training_id)
        //         ->when($type == 2, function ($query) {
        //             return $query->where('attendances_history.present', 1);
        //         })
        //         ->when($type == 3, function ($query) {
        //             return $query->where('attendances_history.present', 0);
        //         })
        //         ->groupBy('attendances_history.user_id')
        //         ->get();


        return $data;
    }

}
