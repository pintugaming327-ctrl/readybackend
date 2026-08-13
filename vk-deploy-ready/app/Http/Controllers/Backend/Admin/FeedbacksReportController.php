<?php

namespace App\Http\Controllers\Backend\Admin;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\Track;
use Auth;
use Yajra\DataTables\DataTables;
use App\Models\Crttraining;
use App\Models\TrainingOfficeOrderMasterMail;
use App\User;
use Redirect;

class FeedbacksReportController extends Controller
{
    
 public function feedbacksReportList(Request $request)
    {
        $year  = DB::table('years')->where('status', '1')->select('year', 'id')->orderBy('year', 'Desc')->get();
        $trackList = Track::where('status', 1)->orderBy('id', 'ASC')->get();
        return view('backend.feedbacks_report.feedbacks_report_list_search', compact('year', 'trackList'));
    }

    public function feedbacktrainingtrack($from_date, $to_date, $track_id, Request $request)
    {
        $track_id = $request->track_id; 
              
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $trackChangeArr = array();
        $result = array();

        $qry = DB::table('crttrainings')
            ->join('mode_of_training', 'mode_of_training.id', '=', 'crttrainings.mode_of_training')
            ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
            ->join('states', 'states.id', '=', 'crttrainings.state_id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->select('venues.address', 'crttrainings.title', 'crttrainings.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.training_for', 'states.state as hostingstate', 'mode_of_training.name')
            ->where('crttrainings.event_type',0)
            ->whereIn('crttrainings.training_type',[6,7])
            ->where(function ($query) use ($track_id) {
                $query->where('crttrainings.track_id', $track_id);
            });
        if ($from_date != '' && $to_date != '') {
            $qry->where(function ($qry) use ($from_date, $to_date) {
                $qry->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                    ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
            });
        }
        $training = $qry->groupBy('attendances.training_id')
            ->orderBy('crttrainings.start_date', 'desc')->get();
        foreach ($training as $ids => $value) {
            $result[$ids] = array(
                'id'  => $value->id,
                'title' => $value->title .' at '. $value->address .' (' . date('d-m-Y', strtotime($value->start_date)) . ' to ' . date('d-m-Y', strtotime($value->end_date)) . ')',
                'crt_title' => $value->title,
                'crt_venues' => $value->address,
            );
        }

        $trackChangeArr['crtdetails'] = $result;
 
        return json_encode($trackChangeArr);
    }

     public function trainingfeedbackListAjax($crtid, $from_date, $to_date, $track_id, Request $request)
    {
       
        $crtid = $request->crtid;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $track_id = $request->track_id;
        
        //state admin
        $stateid = DB::table('user_tracks')->where('user_id', auth()->user()->id)->pluck('state_id');
        $state_user_office_id  = DB::table('locations')->whereIn('state_id',  $stateid)->pluck('id')->toArray();
        $state_user_id  = DB::table('user_details')->whereIn('office_id',  $state_user_office_id)->pluck('user_id')->toArray();
        //end state admin

        $datas = Crttraining::select(
            'users.id as user_id',            
            'digital_user_details.superannuation_date',
            'users.active',            
            'digital_user_details.emp_title',
            'digital_user_details.fullname',
            'digital_user_details.designation',
            'digital_user_details.email',
            'digital_user_details.mobile',
            'digital_user_details.empcode',
            'digital_user_details.state',
            'digital_user_details.gender',
            'digital_user_details.place_of_posting',            
            DB::raw("DATE_FORMAT(crttrainings.start_date, '%d/%m/%Y') as t_start_date"),
            DB::raw("DATE_FORMAT(crttrainings.end_date, '%d/%m/%Y') as t_end_date"),
            DB::raw("CONCAT(
                CASE 
                    WHEN MONTH(crttrainings.start_date) >= 4 THEN YEAR(crttrainings.start_date)
                    ELSE YEAR(crttrainings.start_date) - 1
                END,
                '-',
                CASE 
                    WHEN MONTH(crttrainings.start_date) >= 4 THEN YEAR(crttrainings.start_date) + 1
                    ELSE YEAR(crttrainings.start_date)
                END
            ) as training_financial_year")
        )
            ->joinSub(function ($query) {
                $query->select('attendances.training_id', 'attendances_history.user_id')
                    ->from('attendances')
                    ->join('attendances_history', 'attendances.id', '=', 'attendances_history.attendance_id')
                    ->where('attendances_history.present', 1)
                    ->groupBy('attendances.training_id', 'attendances_history.user_id');
            }, 'dt', function ($join) {
                $join->on('crttrainings.id', '=', 'dt.training_id');
            })
            ->join('users', 'users.id', '=', 'dt.user_id')
            ->join('user_details', 'user_details.user_id', '=', 'dt.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('sub_categories', 'sub_categories.id', '=', 'crttrainings.subcategory_id')
            ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
            ->join('mode_of_training', 'mode_of_training.id', '=', 'crttrainings.mode_of_training')
            ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
            ->join('states', 'states.id', '=', 'crttrainings.state_id')
            ->orderBy('crttrainings.title', 'asc')
            ->orderBy('digital_user_details.empcode', 'asc');

        if (auth()->user()->is_admin == 1 && $stateid['0'] != 44) {  //State Admin
            $datas->whereIn('dt.user_id', $state_user_id);
        }

        if ($from_date != '' && $to_date != '') {
            $datas->where(function ($datas) use ($from_date, $to_date) {
                $datas->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                    ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
            });
        }

        $datas->where('crttrainings.id', $crtid);
        $datas->where('crttrainings.track_id', $track_id);        
        $datas->get();
    
        if ($request->ajax()) {
            return DataTables::of($datas)
                ->addIndexColumn()

                ->addColumn('empcode', function ($datas) {
                    $empcode = $datas->empcode;
                    return $empcode;
                })

                ->addColumn('fullname', function ($datas) {
                    $fullname = $datas->emp_title . ' ' . $datas->fullname;

                    return $fullname;
                })
                ->addColumn('superannuation_date', function ($datas) {
                    if ($datas->active == 0) {
                        $superannuation_date = '<span style="color:red;">' . date('d-m-Y', strtotime($datas->superannuation_date)) . '<br>(Not in Service)' . '</span>';
                    } else {
                        $superannuation_date = date('d-m-Y', strtotime($datas->superannuation_date));
                    }
                    return $superannuation_date;
                })

                ->addColumn('gender', function ($datas) {
                    if ($datas->gender == 'M') {
                        $gender = 'Male';
                    } elseif ($datas->gender == 'F') {
                        $gender = 'Female';
                    } else {
                        $gender = '';
                    }
                    return $gender;
                })

                ->addColumn('place_of_posting', function ($datas) {
                    $place_of_posting = $datas->place_of_posting;
                    $place_of_posting = wordwrap($place_of_posting, 35, "<br>\n");
                    return $place_of_posting;
                })

                ->rawColumns(['place_of_posting', 'superannuation_date'])->make();
        }
        
    }


     public function getInternalExternalMailDetails(Crttraining $training)
    {
        $data = array();
        
         
       /// Master mail
        $masterMailAll = TrainingOfficeOrderMasterMail::where('status', 1)->get();
        $mastetMailEmpcode = $masterMailAll->whereNotNull('emp_code')->pluck('emp_code');
        $mastetOnlyMail = $masterMailAll->whereNull('emp_code')->pluck('email');
        $masterMails = User::whereIn('emp_code', $mastetMailEmpcode)->where('active', 1)->pluck('email');
        $msterAllmails = $masterMails->merge($mastetOnlyMail);
        $cc = array();
        $ex = array();
        // $cc[] = 'dg@nic.in';
        foreach ($msterAllmails as $allmail => $mail) {
            $cc[] = $mail;
        }
        
       
        $ccEmails = array_unique($cc);
        $data['cc'] = $ccEmails;
        $data['officeorderCandidate'] = $ex;
        $data['officeOrder'] = $training->officeOrder->id;
        $duration_hindi = Carbon::parse($training->officeOrder->training->start_date)->format('d-m-Y') . ' से ' . Carbon::parse($training->end_date)->format('d-m-Y');
        $duration = Carbon::parse($training->officeOrder->training->start_date)->format('d-m-Y') . ' to ' . Carbon::parse($training->end_date)->format('d-m-Y');
        $venue = $training->venue->address;
        $venue_hindi = $training->venue->venue_address_hindi;
        $data['subject'] = "Reminder: Submission of Feedback Form –". $training->title . '" at ' . $venue . ', during ' . $duration;
        
       
        return response()->json($data);
    }

    
}
