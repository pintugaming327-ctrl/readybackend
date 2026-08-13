<?php

namespace App\Http\Controllers\Backend\Admin;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\User;
use DB;
use Carbon\Carbon;
use App\Models\Attendance;
use App\Models\Userdetail;
use App\Models\Crttraining;
use App\Models\States;
use App\Models\Year;
use App\Models\Track;
use App\Models\Designations;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\TrainingEstimate;
use App\Models\MandatoryCoursesFresh;
use Illuminate\Support\Facades\Validator;

class TrainingReportController extends Controller
{
    public function index()
    {

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $year  = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->select('year', 'id')->get();

        $training_material  = DB::table('training_material')
            ->select('title', 'start_date', 'end_date', 'id')
            ->where('status', 1)
            ->where('department_id', $departmentid)
            ->get();

        $trainingArr = array();
        $cnt = 0;
        foreach ($training_material as $key => $value) {
            $trArr['state'] = "";
            $trArr['total_participants'] = "";
            $trArr['scientific_a'] = "";
            $trArr['scientific_b'] = "";
            $trArr['scientific_sb'] = "";
            $trArr['scientist_B'] = "";
            $trArr['scientist_C'] = "";
            $trArr['scientist_D'] = "";
            $trArr['scientist_E'] = "";
            $trArr['scientist_F'] = "";
            $trArr['scientist_G'] = "";
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $training_material = collect($trainingArr);


        return view('backend.training_report.index', compact('year', 'training_material'));
    }

    public function trainingFilter($id)
    {
        $yearid = base64_decode($id);
        $trackChangeArr = array();
        $result = array();

        $training = Crttraining::where("year_id", $yearid)
            ->whereDate('start_date', '>', Carbon::now())
            ->where("status", 1)
            ->select('title', 'id')
            ->get();
        foreach ($training as $ids => $value) {
            $result[$ids] = array(
                'id'  => base64_encode($value->id),
                'title' => $value->title,
            );
        }

        $trackChangeArr['crtdetails'] = $result;
        return json_encode($trackChangeArr);
    }

    public function trainingFilterDetails($trainingId)
    {
        $trainingId = base64_decode($trainingId);
        $trackChangeArr = array();
        $result = array();

        $crt_designation = DB::table('crt_designations')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->where("status", 1)
            ->where("crt_designations.crt_id", $trainingId)
            ->select('designation')
            ->pluck('designation');

        $training = Crttraining::where("id", $trainingId)
            ->whereDate('start_date', '>', Carbon::now())
            ->where("status", 1)
            ->select('start_date', 'end_date')
            ->get();
        foreach ($training as $ids => $value) {
            $result[$ids] = array(
                'duration'  => date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date)),
                'crt_designation' => $crt_designation,
            );
        }

        $trackChangeArr['crtdetails'] = $result;
        return json_encode($trackChangeArr);
    }

    public function fullCurrentTraining(Request $request)
    {
        $trainingId = base64_decode($request->input('trainingId'));

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;


        $training_material = DB::select("SELECT u.city,count(tts.user_id) as total_participants,
                count(case when dus.designation= 'Scientific/Technical Assistant A' then 1 else null end) ST_A_count,

                count(case when dus.designation= 'Scientific/Technical Assistant-B' then 1 else null end) ST_B_count,

                count(case when dus.designation= 'Scientific Officer/Engineer-SB' then 1 else null end) sci_SB_count,

                count(case when dus.designation= 'Scientist-B' then 1 else null end) sci_B_count,

                count(case when dus.designation= 'Scientist-C' then 1 else null end) sci_C_count,

                count(case when dus.designation= 'Scientist-D' then 1 else null end) sci_D_count,

                count(case when dus.designation= 'Scientist-E' then 1 else null end) sci_E_count,

                count(case when dus.designation= 'Scientist-F' then 1 else null end) sci_F_count,

                count(case when dus.designation= 'Scientist-G' then 1 else null end) sci_G_count

                FROM `tab_training_status` as tts JOIN users as u ON u.id=tts.user_id 
                JOIN digital_user_details as dus ON dus.empcode=u.emp_code
                WHERE `reportingmanager_id` = '" . $studentid . "' and tts.crt_id='" . $trainingId . "' and tts.status=3
                group by city");


        $trainingArr = array();
        $cnt = 0;
        foreach ($training_material as $key => $value) {

            $trArr = array();

            $trArr['state'] = $value->city;
            $trArr['total_participants'] = $value->total_participants;
            $trArr['scientific_a'] = $value->ST_A_count;
            $trArr['scientific_b'] = $value->ST_B_count;
            $trArr['scientific_sb'] = $value->sci_SB_count;
            $trArr['scientist_B'] = $value->sci_B_count;
            $trArr['scientist_C'] = $value->sci_C_count;
            $trArr['scientist_D'] = $value->sci_D_count;
            $trArr['scientist_E'] = $value->sci_E_count;
            $trArr['scientist_F'] = $value->sci_F_count;
            $trArr['scientist_G'] = $value->sci_G_count;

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

            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }

                return $view;
            })
            ->rawColumns(['actions', 'image'])
            ->make();
    }


    public function perviousIndex()
    {

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;

        $year  = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->select('year', 'id')->get();

        $training_material  = DB::table('training_material')
            ->select('title', 'start_date', 'end_date', 'id')
            ->where('status', 1)
            ->where('department_id', $departmentid)
            ->get();

        $trainingArr = array();
        $cnt = 0;
        foreach ($training_material as $key => $value) {
            $trArr['state'] = "";
            $trArr['total_participants'] = "";
            $trArr['scientific_a'] = "";
            $trArr['scientific_b'] = "";
            $trArr['scientific_sb'] = "";
            $trArr['scientist_B'] = "";
            $trArr['scientist_C'] = "";
            $trArr['scientist_D'] = "";
            $trArr['scientist_E'] = "";
            $trArr['scientist_F'] = "";
            $trArr['scientist_G'] = "";
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $training_material = collect($trainingArr);


        return view('backend.training_report.pervious-training', compact('year', 'training_material'));
    }

    public function trainingPervoiusFilter($id)
    {
        $yearid = base64_decode($id);
        $trackChangeArr = array();
        $result = array();

        $training = Crttraining::where("year_id", $yearid)
            ->whereDate('end_date', '<', Carbon::now())
            ->where("status", 1)
            ->select('title', 'id')
            ->get();

        foreach ($training as $ids => $value) {
            $result[$ids] = array(
                'id'  => base64_encode($value->id),
                'title' => $value->title,
            );
        }

        $trackChangeArr['crtdetails'] = $result;
        return json_encode($trackChangeArr);
    }

    public function trainingPervoiusFilterDetails($trainingId)
    {
        $trainingId = base64_decode($trainingId);
        $trackChangeArr = array();
        $result = array();

        $crt_designation = DB::table('crt_designations')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->where("status", 1)
            ->where("crt_designations.crt_id", $trainingId)
            ->select('designation')
            ->pluck('designation');

        $training = Crttraining::where("id", $trainingId)
            ->whereDate('end_date', '<=', Carbon::now())
            ->where("status", 1)
            ->select('start_date', 'end_date')
            ->get();
        foreach ($training as $ids => $value) {
            $result[$ids] = array(
                'duration'  => date("d-m-Y", strtotime($value->start_date)) . ' - ' . date("d-m-Y", strtotime($value->end_date)),
                'crt_designation' => $crt_designation,
            );
        }

        $trackChangeArr['crtdetails'] = $result;
        return json_encode($trackChangeArr);
    }


    public function fullPerviousTraining(Request $request)
    {
        $trainingId = base64_decode($request->input('trainingId'));

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;


        $training_material = DB::select("SELECT u.city,count(tts.user_id) as total_participants,
                count(case when dus.designation= 'Scientific/Technical Assistant A' then 1 else null end) ST_A_count,

                count(case when dus.designation= 'Scientific/Technical Assistant-B' then 1 else null end) ST_B_count,

                count(case when dus.designation= 'Scientific Officer/Engineer-SB' then 1 else null end) sci_SB_count,

                count(case when dus.designation= 'Scientist-B' then 1 else null end) sci_B_count,

                count(case when dus.designation= 'Scientist-C' then 1 else null end) sci_C_count,

                count(case when dus.designation= 'Scientist-D' then 1 else null end) sci_D_count,

                count(case when dus.designation= 'Scientist-E' then 1 else null end) sci_E_count,

                count(case when dus.designation= 'Scientist-F' then 1 else null end) sci_F_count,

                count(case when dus.designation= 'Scientist-G' then 1 else null end) sci_G_count

                FROM `tab_training_status` as tts JOIN users as u ON u.id=tts.user_id 
                JOIN digital_user_details as dus ON dus.empcode=u.emp_code
                WHERE `reportingmanager_id` = '" . $studentid . "' and tts.crt_id='" . $trainingId . "' and tts.status=1
                group by city");


        $trainingArr = array();
        $cnt = 0;
        foreach ($training_material as $key => $value) {

            $trArr = array();

            $trArr['state'] = $value->city;
            $trArr['total_participants'] = $value->total_participants;
            $trArr['scientific_a'] = $value->ST_A_count;
            $trArr['scientific_b'] = $value->ST_B_count;
            $trArr['scientific_sb'] = $value->sci_SB_count;
            $trArr['scientist_B'] = $value->sci_B_count;
            $trArr['scientist_C'] = $value->sci_C_count;
            $trArr['scientist_D'] = $value->sci_D_count;
            $trArr['scientist_E'] = $value->sci_E_count;
            $trArr['scientist_F'] = $value->sci_F_count;
            $trArr['scientist_G'] = $value->sci_G_count;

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

            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }

                return $view;
            })
            ->rawColumns(['actions', 'image'])
            ->make();
    }

    public function stateIndex()
    {

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;



        return view('backend.training_report.state-wise');
    }

    public function stateWiseTraining(Request $request)
    {
        $trainingId = base64_decode($request->input('trainingId'));

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;


        $training_material = DB::table('users as u')
            ->join('digital_user_details as dus', 'dus.empcode', '=', 'u.emp_code')
            ->select(
                'dus.state',
                DB::raw('COUNT(dus.id) as total_user'),
                DB::raw('COUNT(CASE WHEN dus.designation = "Scientific/Technical Assistant A" THEN 1 END) AS ST_A_count'),
                DB::raw('COUNT(CASE WHEN dus.designation = "Scientific/Technical Assistant-B" THEN 1 END) AS ST_B_count'),
                DB::raw('COUNT(CASE WHEN dus.designation = "Scientific Officer/Engineer-SB" THEN 1 END) AS sci_SB_count'),
                DB::raw('COUNT(CASE WHEN dus.designation = "Scientist-B" THEN 1 END) AS sci_B_count'),
                DB::raw('COUNT(CASE WHEN dus.designation = "Scientist-C" THEN 1 END) AS sci_C_count'),
                DB::raw('COUNT(CASE WHEN dus.designation = "Scientist-D" THEN 1 END) AS sci_D_count'),
                DB::raw('COUNT(CASE WHEN dus.designation = "Scientist-E" THEN 1 END) AS sci_E_count'),
                DB::raw('COUNT(CASE WHEN dus.designation = "Scientist-F" THEN 1 END) AS sci_F_count'),
                DB::raw('COUNT(CASE WHEN dus.designation = "Scientist-G" THEN 1 END) AS sci_G_count')
            )
            ->whereIn('dus.designation', [
                'Scientific/Technical Assistant A',
                'Scientific/Technical Assistant-B',
                'Scientific Officer/Engineer-SB',
                'Scientist-B',
                'Scientist-C',
                'Scientist-D',
                'Scientist-E',
                'Scientist-F',
                'Scientist-G'
            ])
            ->where('dus.active', '=', '1')
            ->groupBy('dus.state')
            ->get();


        $trainingArr = array();
        $cnt = 0;
        foreach ($training_material as $key => $value) {

            $trArr = array();

            $trArr['state'] = $value->state;
            $trArr['total_participants'] = $value->total_user;
            $trArr['scientific_a'] = $value->ST_A_count;
            $trArr['scientific_b'] = $value->ST_B_count;
            $trArr['scientific_sb'] = $value->sci_SB_count;
            $trArr['scientist_B'] = $value->sci_B_count;
            $trArr['scientist_C'] = $value->sci_C_count;
            $trArr['scientist_D'] = $value->sci_D_count;
            $trArr['scientist_E'] = $value->sci_E_count;
            $trArr['scientist_F'] = $value->sci_F_count;
            $trArr['scientist_G'] = $value->sci_G_count;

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

            ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete, $has_publish, $has_unpublish, $request) {
                $view = "";
                $edit = "";
                $delete = "";
                if ($request->show_deleted == 1) {
                    return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
                }

                return $view;
            })
            ->rawColumns(['actions', 'image'])
            ->make();
    }

    public function panTraining()
    {

        $stateid = auth()->user()->userDetails->state->id;

        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $statename = States::where('id', $stateid)->value('state');
        if ($stateid == 44) {
            $stateid = 'PAN';
            $state = States::orderBy('code', 'asc')->pluck('code', 'state');
        } else {
            $state = States::where('id', $stateid)->pluck('code', 'state');
        }
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');
        return view('backend.training_report.pantraining', compact('year', 'yearData', 'state', 'stateid', 'statename'));
    }

    public function getPanTraining($state, $year_id)
    {
        if ($state != 'PAN') {
            $tr = array('State');
            $attendance = DB::table('crttrainings')
                ->leftjoin('attendances', 'crttrainings.id', 'attendances.training_id')
                ->leftjoin('attendances_history', 'attendances.id', 'attendances_history.attendance_id')
                ->leftjoin('user_details', 'attendances_history.user_id', 'user_details.user_id')
                ->leftjoin('locations', 'locations.id', 'user_details.office_id')
                ->leftjoin('states', 'states.id', 'locations.state_id')
                ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'attendances.training_id', 'attendances_history.user_id', 'states.code')
                ->where('crttrainings.year_id', $year_id)
                ->where('attendances_history.present', '1')
                ->whereIn('crttrainings.training_for', $tr)
                ->where('states.id', $state)
                ->where('crttrainings.state_id', $state)
                ->groupBy('attendances_history.user_id')
                ->groupBy('states.code')
                ->groupBy('attendances.training_id')
                ->groupBy('crttrainings.id')
                ->get();
        } else {

            $tr = array('PAN India');
            $attendance = DB::table('crttrainings')
                ->leftjoin('attendances', 'crttrainings.id', 'attendances.training_id')
                ->leftjoin('attendances_history', 'attendances.id', 'attendances_history.attendance_id')
                ->leftjoin('user_details', 'attendances_history.user_id', 'user_details.user_id')
                ->leftjoin('locations', 'locations.id', 'user_details.office_id')
                ->leftjoin('states', 'states.id', 'locations.state_id')
                ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'attendances.training_id', 'attendances_history.user_id', 'states.code')
                ->where('crttrainings.year_id', $year_id)
                ->whereIn('crttrainings.training_for', $tr)
                ->groupBy('attendances_history.user_id')
                ->groupBy('states.code')
                ->groupBy('attendances.training_id')
                ->groupBy('crttrainings.id')
                ->get();
        }


        $attend = array();
        foreach ($attendance as $att) {
            $attend[$att->training_id]['training_id'] = $att->training_id;
            $attend[$att->training_id]['training_title'] = $att->title;
            $attend[$att->training_id]['training_date'] = date('d-m-Y', strtotime($att->start_date)) . " - " . date('d-m-Y', strtotime($att->end_date));

            if (isset($attend[$att->training_id]['code'][$att->code])) {
                $attend[$att->training_id]['code'][$att->code] = $attend[$att->training_id]['code'][$att->code] + 1;
                if (isset($attend[$att->training_id]['total'])) {
                    $attend[$att->training_id]['total'] = $attend[$att->training_id]['total'] + 1;
                } else {
                    $attend[$att->training_id]['total'] = 1;
                }
            } else {
                $attend[$att->training_id]['code'][$att->code] = 1;
                if (isset($attend[$att->training_id]['total'])) {
                    $attend[$att->training_id]['total'] = $attend[$att->training_id]['total'] + 1;
                } else {
                    $attend[$att->training_id]['total'] = 1;
                }
            }
        }
        return json_encode($attend);
    }



    public function StatewiseDesignation()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $state = States::orderBy('state', 'asc')->pluck('state', 'id');
        $design = Designations::where('id', '<', 10)->pluck('designation', 'id');
        $statedisg = array();
        foreach ($state as $stk => $st) {
            $statedisg[$stk]['state'] = $st;
            foreach ($design as $desk => $des) {
                $crt = 0;
                if ($stk != 44) {
                    $totalcrt = DB::table('crt_designations')->join('crttrainings', 'crttrainings.id', 'crt_designations.crt_id')->where('crttrainings.state_id', $stk)->where('crt_designations.designation_id', $desk)->where('crttrainings.year_id', 20);
                    $arrcrt1 = $totalcrt->pluck('crt_designations.crt_id')->groupBy('crt_designations.designation_id');
                    $crt += $totalcrt->groupBy('crt_designations.designation_id')->count('crt_designations.crt_id');
                }
                $totalcrt2 = DB::table('crt_designations')->join('crttrainings', 'crttrainings.id', 'crt_designations.crt_id')->where('crt_designations.designation_id', $desk)->where('crttrainings.training_for', 'PAN India')->where('crttrainings.year_id', 20);
                $arrcrt2 = $totalcrt->pluck('crt_designations.crt_id')->groupBy('crt_designations.designation_id');
                $crt += $totalcrt2->groupBy('crt_designations.designation_id')->count('crt_designations.crt_id');

                $stateparticipant = DB::table('user_details')
                    ->join('users', 'users.id', 'user_details.user_id')
                    ->join('locations', 'locations.id', 'user_details.office_id')
                    ->where('locations.state_id', $stk)
                    ->where('designation_id', $desk)
                    ->where('users.active', 1)
                    ->count('user_details.user_id');
                // $arrcrt=array_merge($arrcrt1,$arrcrt2);

                $attended = 0;

                $attended = DB::table('attendances_history')
                    ->join('user_details', 'attendances_history.user_id', 'user_details.user_id')
                    ->join('locations', 'locations.id', 'user_details.office_id')
                    ->where('locations.state_id', $stk)
                    ->where('user_details.designation_id', $desk)
                    ->count(DB::raw('distinct attendances_history.user_id'));



                $statedisg[$stk]['designations'][$desk]['rank'] = $crt;
                $statedisg[$stk]['designations'][$desk]['totalno'] = $stateparticipant;
                $statedisg[$stk]['designations'][$desk]['attended'] = $attended;
            }
        }
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id');
        return view('backend.training_report.statetraining', compact('year', 'yearData', 'design', 'state', 'statedisg'));
    }
    public function trainingYear($id)
    {
        $yearid = $id;
        $yearid = explode(",", $yearid);
        $chk = $yearid[0];


        $trackChangeArr = array();
        $result = array();

        if ($chk != 0) {
            $training  = DB::table('crttrainings')
                ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
                ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.start_date', 'crttrainings.end_date')
                ->whereIn('crttrainings.year_id', $yearid)
                ->groupby('attendances.training_id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
        } else {
            $training  = DB::table('crttrainings')
                ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
                ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.start_date', 'crttrainings.end_date')
                ->groupby('attendances.training_id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
        }

        foreach ($training as $ids => $value) {
            $result[$ids] = array(
                'id'  => $value->id,
                'title' => $value->title . '(' . date('d-m-Y', strtotime($value->start_date)) . ' to ' . date('d-m-Y', strtotime($value->end_date)) . ')',
            );
        }

        $trackChangeArr['crtdetails'] = $result;
        return json_encode($trackChangeArr);
    }
    /*Dated 1 December 2023
    ** Training dropdown on behalf of category and year
    */
    public function trainingCategory($category_id, $from_date, $to_date, $track_id, Request $request)
    {
        $track_id = $track_id;
        $track_id = explode(",", $track_id);
        $category_id = $category_id;
        $category_id = explode(",", $category_id);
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

            ->where(function ($query) use ($track_id) {
                $query->whereIn('crttrainings.track_id', $track_id);
            })
            ->where(function ($query) use ($category_id) {
                $query->whereIn('crttrainings.category_id', $category_id);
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
                'title' => $value->title . '(' . date('d-m-Y', strtotime($value->start_date)) . ' to ' . date('d-m-Y', strtotime($value->end_date)) . ')',
                'duration'  => date("d-m-Y", strtotime($value->start_date)) . ' to ' . date("d-m-Y", strtotime($value->end_date)),
                'crt_title' => $value->title,
                'crt_mode' => $value->name,
                'crt_for' => $value->training_for,
                'crt_by' => $value->hostingstate,
                'crt_venues' => $value->address,
            );
        }

        $trackChangeArr['crtdetails'] = $result;

        return json_encode($trackChangeArr);
    }

    /* Dated 1 December
    **Get Domain on behalf of Track ID
    */

    public function getCategory(Request $request)
    {
        $track_id = $request->track_id;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $qry = DB::table('categories')
            ->join('crttrainings', 'crttrainings.category_id', '=', 'categories.id')
            ->where("categories.status", 1)
            ->groupby('crttrainings.category_id')
            ->select('categories.name', 'categories.id')
            ->where(function ($query) use ($from_date, $to_date) {
                if ($from_date != '' && $to_date != '') {
                    $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                        ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
                }
            })
            ->whereIN('categories.track_id', $track_id)
            ->orderBy('categories.name', 'asc');
        $track = $qry->get();
        return $track;
    }

    public function alltrack(Request $request)
    {
        $qry  = DB::table('tracks')->where(['status' => '1']);
        return $track = $qry->select('name', 'id')->orderBy('name', 'asc')->get();
    }


    /* Dated 2 April 2024
** State wise users training list
**
*/
    public function trainingAttendedStateUserList(Request $request)
    {
        //   $states=States::orderBy('state', 'ASC')->get();
        $loginStateId = auth()->user()->officeLocation->state_id;
        // Initialize $states variable
        $states = collect(); // Use a collection to handle cases where no records are returned

        if (auth()->user()->is_admin == 1 && $loginStateId == 44) {
            $states = States::where('status', 1)->orderBy('state', 'ASC')->get();
        } else {
            $states = States::where('status', 1)->where('id', '=', $loginStateId)->get();
        }

        $trackList = Track::where('status', 1)->orderBy('id', 'ASC')->get();
        return view('backend.training_report.training_attended_state_users_list', compact('states', 'trackList'));
    }
    /* 
**Dated 2 April 2024
** State wise users training list Ajax
*/
    public function trainingAttendedStateUserListAjax(Request $request)
    {
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $track = $request->track;
        $state = $request->state;
        // HQ Admin
        $state_wise_office_id_Arr = [];
        $state_user_id_Arr = [];
        if ($state != null) {
            $state_wise_office_id_Arr = DB::table('locations')->whereIn('state_id', $request->state)->pluck('id');
            $state_user_id_Arr = DB::table('user_details')->whereIn('user_details.office_id', $state_wise_office_id_Arr)->pluck('user_id');
        }
        // Training ID collection
        $results = DB::table('attendances')
            ->select('attendances.training_id')
            ->join('crttrainings', 'crttrainings.id', '=', 'attendances.training_id')
            ->where('crttrainings.status', '1')

            ->where(function ($query) use ($from_date, $to_date) {
                if ($from_date != '' && $to_date != '') {
                    $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                        ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
                }
            })
            ->where(function ($query) use ($track) {
                if ($track != null) {
                    $query->whereIn('crttrainings.track_id', $track);
                }
            })

            ->groupBy('attendances.training_id')
            ->get();
        $trainingIds = $results->pluck('training_id')->toArray();

        $datas = DB::table('digital_user_details')
            ->select(
                'digital_user_details.state',
                'digital_user_details.empcode',
                DB::raw("CONCAT(digital_user_details.emp_title, ' ', digital_user_details.fullname) AS user_name"),
                'digital_user_details.email',
                'digital_user_details.mobile',
                'digital_user_details.designation',
                'digital_user_details.place_of_posting',
                'tracks.name AS track_name',
                DB::raw("GROUP_CONCAT(DISTINCT CONCAT(crttrainings.title, ' (', DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y'), ')') SEPARATOR ' <br> ') AS training_titles"),
                DB::raw("GROUP_CONCAT(DISTINCT CONCAT(DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y')) SEPARATOR ' <br> ') AS duration")
            )
            ->join('users', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->join('attendances_history', 'attendances_history.user_id', '=', 'users.id')
            ->join('attendances', 'attendances.id', '=', 'attendances_history.attendance_id')
            ->join('crttrainings', 'crttrainings.id', '=', 'attendances.training_id')
            ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
            ->where('attendances_history.present', '1')
            ->whereIn('crttrainings.id', $trainingIds)
            ->where(function ($query) use ($state_user_id_Arr) {
                if (count($state_user_id_Arr) > 0) {
                    $query->whereIn('attendances_history.user_id', $state_user_id_Arr);
                }
            })

            ->orderBy('digital_user_details.state')
            ->orderBy('digital_user_details.empcode')
            ->groupBy('digital_user_details.empcode')
            ->get();



        if ($request->ajax()) {
            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('title', function ($datas) {
                    $titles = explode("<br>", $datas->training_titles); // Split concatenated titles
                    $serialNumber = 1; // Initialize serial number
                    $formattedTitles = ""; // Initialize formatted titles string
                    foreach ($titles as $title) {
                        $formattedTitles .= $serialNumber . '. ' . $title . "<br>"; // Concatenate serial number with title
                        $serialNumber++; // Increment serial number
                    }
                    return rtrim($formattedTitles, "<br>"); // Remove trailing <br>
                })

                ->addColumn('empcode', function ($datas) {
                    return $datas->empcode;
                })
                ->addColumn('state', function ($datas) {
                    return $datas->state;
                })
                ->addColumn('fullname', function ($datas) {
                    return $datas->user_name;
                })
                ->addColumn('place_of_posting', function ($datas) {
                    $place_of_posting = wordwrap($datas->place_of_posting, 35, "<br>\n");
                    return $place_of_posting;
                })
                ->addColumn('track_name', function ($datas) {
                    return $datas->track_name;
                })
                ->addColumn('training_duration', function ($datas) {
                    $training_duration = wordwrap($datas->duration, 25, "<br>\n");
                    return $training_duration;
                })
                ->rawColumns(['title', 'place_of_posting', 'training_duration'])
                ->make();
        }


        return view('backend.training_report.training_attended_state_users_list', compact('datas'));
    }

    /* Dated 3 April 2024
** State wise users training list
**
*/
    public function trainingAttendedHogUserList(Request $request)
    {
        $trackList = Track::where('status', 1)->orderBy('id', 'ASC')->get();

        $hogList = DB::table('digital_user_details')
            ->select(
                'digital_user_details.hogempcode',
                DB::raw("CONCAT(digital_user_details.hogempcode,' | ', digital_user_details.hog_title, ' ', digital_user_details.hogname, ' | ', digital_user_details.hog_email) AS hog_name"),
            )
            ->where('digital_user_details.state', 'Delhi')
            ->where('digital_user_details.place_of_posting', '!=', 'NCT Of Delhi')
            ->where('digital_user_details.hogname', '!=', '')
            ->where('digital_user_details.active', 1)
            ->groupby('digital_user_details.hogempcode')
            ->orderBy('digital_user_details.hog_title', 'asc')
            ->orderBy('digital_user_details.hogempcode', 'asc')
            ->get();

        return view('backend.training_report.training_attended_hog_users_list', compact('hogList', 'trackList'));
    }
    /* 
**Dated 3 April 2024
** State wise users training list Ajax
*/
    public function trainingAttendedHogUserListAjax(Request $request)
    {
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $track = $request->track;
        $hogname = $request->hogname;

        // HQ Admin
        $hog_user_id_Arr = [];
        if ($hogname != null) {
            $hog_user_id_Arr = DB::table('user_details')->whereIn('user_details.hog_id', $hogname)->pluck('user_id');
        }

        $results = DB::table('attendances')
            ->select('attendances.training_id')
            ->join('crttrainings', 'crttrainings.id', '=', 'attendances.training_id')
            ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->where('crttrainings.status', '1')
            ->where(function ($query) use ($from_date, $to_date) {
                if ($from_date != '' && $to_date != '') {
                    $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                        ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
                }
            })
            ->where(function ($query) use ($track) {
                if ($track != null) {
                    $query->whereIn('crttrainings.track_id', $track);
                }
            })
            ->where('attendances_history.present', '1')
            ->groupBy('attendances.training_id')
            ->orderBy('crttrainings.title')
            ->get();

        $trainingIds = $results->pluck('training_id')->toArray();

        $datas = DB::table('digital_user_details')
            ->select(
                'digital_user_details.state',
                'digital_user_details.empcode',
                DB::raw("CONCAT(digital_user_details.emp_title, ' ', digital_user_details.fullname) AS user_name"),
                'digital_user_details.email',
                'digital_user_details.mobile',
                'digital_user_details.designation',
                'digital_user_details.place_of_posting',
                'tracks.name AS track_name',
                DB::raw("CASE 
            WHEN digital_user_details.hog_title != '' THEN CONCAT(digital_user_details.hog_title, ' ', digital_user_details.hogname)
            WHEN digital_user_details.hod_title != '' THEN CONCAT(digital_user_details.hod_title, ' ', digital_user_details.hodname)
            ELSE CONCAT(digital_user_details.reporting_off_title, ' ', digital_user_details.reporting_off_name)
        END AS hog_name"),

                DB::raw("GROUP_CONCAT(DISTINCT CONCAT(crttrainings.title, ' (', DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y'), ')') SEPARATOR ' <br> ') AS training_titles"),
                DB::raw("GROUP_CONCAT(DISTINCT CONCAT(DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y')) SEPARATOR ' <br> ') AS duration")
            )
            ->join('users', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->join('attendances_history', 'attendances_history.user_id', '=', 'users.id')
            ->join('attendances', 'attendances.id', '=', 'attendances_history.attendance_id')
            ->join('crttrainings', 'crttrainings.id', '=', 'attendances.training_id')
            ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')

            ->where('attendances_history.present', '1')
            ->whereIn('crttrainings.id', $trainingIds)
            ->where(function ($query) use ($hog_user_id_Arr, $hogname) {
                // if (count($hog_user_id_Arr)>0) {
                $query->whereIn('attendances_history.user_id', $hog_user_id_Arr);
                // }
            })
            ->orderBy('hog_name', 'asc')
            ->orderBy('digital_user_details.empcode')
            ->groupBy('digital_user_details.empcode')
            ->get();

        if ($request->ajax()) {
            return DataTables::of($datas)
                ->addIndexColumn()

                ->addColumn('title', function ($datas) {
                    $titles = explode("<br>", $datas->training_titles); // Split concatenated titles
                    $serialNumber = 1; // Initialize serial number
                    $formattedTitles = ""; // Initialize formatted titles string
                    foreach ($titles as $title) {
                        $formattedTitles .= $serialNumber . '. ' . $title . "<br>"; // Concatenate serial number with title
                        $serialNumber++; // Increment serial number
                    }
                    return rtrim($formattedTitles, "<br>"); // Remove trailing <br>
                })

                ->addColumn('empcode', function ($datas) {
                    $empcode = $datas->empcode;
                    return $empcode;
                })

                ->addColumn('hog_name', function ($datas) {
                    $hog_name = $datas->hog_name;
                    return $hog_name;
                })

                ->addColumn('fullname', function ($datas) {
                    $fullname = $datas->user_name;
                    return $fullname;
                })

                ->addColumn('place_of_posting', function ($datas) {
                    $place_of_posting = $datas->place_of_posting;
                    $place_of_posting = wordwrap($place_of_posting, 35, "<br>\n");
                    return $place_of_posting;
                })

                ->addColumn('track_name', function ($datas) {
                    $track_name = $datas->track_name;
                    return $track_name;
                })


                ->addColumn('training_duration', function ($datas) {
                    $training_duration = $datas->duration;
                    return $training_duration;
                })

                ->rawColumns(['place_of_posting', 'title', 'training_duration'])->make();
        }

        return view('backend.training_report.training_attended_hog_users_list', compact('datas'));
    }

    public function trainingAttendedListSearch(Request $request)
    {
        $year  = DB::table('years')->where('status', '1')->select('year', 'id')->orderBy('year', 'Desc')->get();
        $trackList = Track::where('status', 1)->orderBy('id', 'ASC')->get();
        return view('backend.training_report.training_attended_list_search', compact('year', 'trackList'));
    }
    /* 
**Dated 2 November 23
** Search Training data Ajax page
*/
    public function trainingAttendedListAjax($crtid, $from_id, $to_date, $track_id, $category_id, Request $request)
    {
        $crtid = explode(",", $crtid);
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $track_id = explode(",", $track_id);
        $category_id = explode(",", $category_id);

        //state admin
        $stateid = DB::table('user_tracks')->where('user_id', auth()->user()->id)->pluck('state_id');
        $state_user_office_id  = DB::table('locations')->whereIn('state_id',  $stateid)->pluck('id')->toArray();
        $state_user_id  = DB::table('user_details')->whereIn('office_id',  $state_user_office_id)->pluck('user_id')->toArray();
        //end state admin

        $datas = Crttraining::select(
            'users.id as user_id',
            'states.state as hostingstate',
            'digital_user_details.superannuation_date',
            'users.active',
            'mode_of_training.name',
            'digital_user_details.emp_title',
            'digital_user_details.fullname',
            'digital_user_details.designation',
            'digital_user_details.email',
            'digital_user_details.mobile',
            'digital_user_details.empcode',
            'digital_user_details.state',
            'digital_user_details.gender',
            'digital_user_details.place_of_posting',
            'crttrainings.start_date',
            'crttrainings.end_date',
            'crttrainings.title',
            'crttrainings.training_for',
            'crttrainings.id as training_ids',
            'venues.address',
            'tracks.name as track_name',
            'sub_categories.name as subcategorie_name',
            'categories.name as categories_name',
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

        $datas->whereIn('crttrainings.id', $crtid);
        $datas->whereIn('crttrainings.track_id', $track_id);
        $datas->whereIn('crttrainings.category_id', $category_id);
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

                ->addColumn('title', function ($datas) {
                    $title = wordwrap($datas->title, 35, "<br>\n");
                    return $title;
                })

                ->addColumn('training_duration', function ($datas) {
                    $training_duration =  date('d-m-Y', strtotime($datas->start_date)) . ' to <br>' . date('d-m-Y', strtotime($datas->end_date));
                    return $training_duration;
                })

                ->addColumn('mode_of_training', function ($datas) {
                    $mode_of_training = $datas->name;
                    return $mode_of_training;
                })
                ->addColumn('domain', function ($datas) {
                    $domain = $datas->categories_name;
                    return $domain;
                })
                ->addColumn('sub_domain', function ($datas) {
                    $sub_domain = $datas->subcategorie_name;
                    return $sub_domain;
                })
                ->addColumn('completion_date', function ($datas) {
                    $completion_date = date('d-m-Y', strtotime($datas->end_date));
                    return $completion_date;
                })

                ->rawColumns(['place_of_posting', 'superannuation_date', 'title', 'training_duration', 'domain', 'sub_domain', 'completion_date'])->make();
        }
        return view('backend.training_report.training_attended_list_search', compact('states', 'datas'));
    }

    /* 
** Search MDP and TDP attaindees data
**
*/
    public function trainingAttendedListSearchTdpMdp(Request $request)
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $office_id = $studentdetail->office_id;

        $track  = DB::table('locations')->where('id', $office_id)->first();
        $state_id = $track->state_id;
        $state_name = States::where('id', $state_id)->pluck('state')->first();
        $StateName = strcmp($state_name, "Delhi HQ");
        $state_name = ($StateName == 0) ? 'PAN INDIA' : $state_name;

        $year  = MandatoryCoursesFresh::where('mandatory_year', '>=', '2022')->select('mandatory_year')->groupBy('mandatory_year')->orderBy('mandatory_year', 'Desc')->get();
        $states = States::orderBy('state', 'ASC')->get();

        return view('backend.training_report.training_attended_tdp_mdp', compact('states', 'state_id', 'state_name', 'year'));
    }
    /* 
** Search MDP and TDP attaindees data
**
*/

    public function trainingAttendedListSearchTdpMdpGetData(Request $request)
    {
        $studentid = auth()->user()->id;
        $studentdetail = Userdetail::where('user_id', $studentid)->first();
        $office_id = $studentdetail->office_id;
        $states = States::orderBy('state', 'ASC')->get();

        //state admin
        $stateid = DB::table('user_tracks')->where('user_id', auth()->user()->id)->pluck('state_id');
        $state_user_office_id  = DB::table('locations')->whereIn('state_id',  $stateid)->pluck('id')->toArray();
        $state_user_id  = DB::table('user_details')->whereIn('office_id',  $state_user_office_id)->pluck('user_id')->toArray();

        // HQ Admin
        // $state_wise_office_id_Arr = [];
        // if (isset($request->state)) {
        //     $state_wise_office_id_Arr = DB::table('locations')->whereIn('state_id', $request->state)->pluck('id');
        //     $state_user_id_Arr = DB::table('user_details')->whereIn('user_details.office_id', $state_wise_office_id_Arr)->pluck('user_id');
        // }
        $state_wise_office_id_Arr = collect(); // default to empty Collection

        if (isset($request->state)) {           
            // Make sure $request->state is an array
            $stateIds = is_array($request->state) ? $request->state : explode(',', $request->state);
            $state_wise_office_id_Arr = DB::table('locations')
                ->whereIn('state_id', $stateIds)
                ->pluck('id'); // returns a Collection                
            $state_user_id_Arr = DB::table('user_details')->whereIn('user_details.office_id', $state_wise_office_id_Arr)->pluck('user_id');
        }
        // Year selection
        $years = $request->training_year ?? MandatoryCoursesFresh::where('mandatory_year', '>=', '2022')->select('mandatory_year')->groupBy('mandatory_year')->orderBy('mandatory_year', 'Desc')->first()->mandatory_year;
        //Financial Year wise
        $yearsT = $years + 1;
        $mdF = '-04-01 00:00:00';
        $yearF = $years . $mdF;
        $mdT = '-03-31 23:59:59';
        $yearT = $yearsT . $mdT;
        // Data Query
        if($years == 2025){
            // Data Query
            $dataQuery = DB::table('digital_user_details as dud')
                ->select(
                    'users.emp_code as empcode',
                    'courses.track_id',
                    'certificates.user_id as crt_user_id',
                    'mandatory_course_list_pivot.course_id',
                    'mandatory_course_list_pivot.mandatory_courses_fresh_id',
                    'mandatory_courses_fresh.work_area',
                    'users.first_name',
                    'users.last_name',
                    'users.email',
                    'users.id as user_id',
                    'dud.designation as designationname',
                    'dud.place_of_posting',
                    'dud.state',
                    DB::raw('SUM(CASE WHEN courses.track_id = 1 AND mandatory_courses_fresh.work_area = 1 THEN round(lessons.videominutes/60) ELSE 0 END) AS tdp_mandatory_courses_compl'),
                    DB::raw('SUM(CASE WHEN courses.track_id = 1 AND mandatory_courses_fresh.work_area = 2 THEN round(lessons.videominutes/60) ELSE 0 END) AS tdp_courses_selection_compl'),
                    DB::raw('SUM(CASE WHEN courses.track_id = 2 AND mandatory_courses_fresh.work_area = 1 THEN round(lessons.videominutes/60) ELSE 0 END) AS mdp_mandatory_courses_compl'),
                    DB::raw('SUM(CASE WHEN courses.track_id = 2 AND mandatory_courses_fresh.work_area = 2 THEN round(lessons.videominutes/60) ELSE 0 END) AS mdp_mandatory_sel_courses_compl'),
                    DB::raw('SUM(CASE WHEN courses.track_id NOT IN (1, 2) OR mandatory_courses_fresh.work_area NOT IN (1, 2, 3) THEN round(lessons.videominutes/60) ELSE 0 END) AS other_courses_completed'),
                )
                ->leftJoin('users', 'users.emp_code', '=', 'dud.empcode')
                ->join('certificates', 'certificates.user_id', '=', 'users.id')
                ->join('courses', 'courses.id', '=', 'certificates.course_id')
                ->join('lessons', 'lessons.course_id', '=', 'certificates.course_id')
                ->join('mandatory_course_list_pivot', 'mandatory_course_list_pivot.course_id', '=', 'courses.id')
                ->join('mandatory_courses_fresh', 'mandatory_courses_fresh.id', '=', 'mandatory_course_list_pivot.mandatory_courses_fresh_id')
                ->groupBy('certificates.user_id')
                ->where('mandatory_courses_fresh.mandatory_year', $years)
                ->whereYear('certificates.created_at', '>=', $years)
                // ->whereBetween('certificates.created_at', [$yearF, $yearT])
                ->where('users.active', 1);
            //State admin
            if (auth()->user()->is_admin == 1 && $stateid['0'] != 44) {
                //State Admin
                $dataQuery->whereIn('certificates.user_id', $state_user_id);
            }
            //HQ admin
            if (count($state_wise_office_id_Arr) > 0) {
                $dataQuery->whereIn('certificates.user_id', $state_user_id_Arr);
            }

            $datas = $dataQuery->orderBy('users.emp_code', 'ASC')->get();

            if ($request->ajax()) {
                return DataTables::of($datas)
                    ->addIndexColumn()
                    ->addColumn('empcode', function ($datas) {
                        return $datas->empcode;
                    })
                    ->addColumn('name', function ($datas) {
                        return $datas->first_name . ' ' . $datas->last_name;
                    })
                    ->addColumn('place_of_posting', function ($datas) {
                        $place_of_posting = $datas->place_of_posting . ', ' . $datas->state;
                        return wordwrap($place_of_posting, 35, "<br>\n");
                    })
                    ->addColumn('igot', function ($datas) {
                        return $datas = "-";
                    })
                    ->addColumn('tdp_mandatory_courses_compl', function ($datas) {
                        return $datas->tdp_mandatory_courses_compl;
                    })
                    ->addColumn('tdp_courses_selection_compl', function ($datas) {
                        return $datas->tdp_courses_selection_compl;
                    })
                    ->addColumn('mdp_mandatory_courses_compl', function ($datas) {
                        return $datas->mdp_mandatory_courses_compl;
                    })
                    ->addColumn('mdp_mandatory_sel_courses_compl', function ($datas) {
                        return $datas->mdp_mandatory_sel_courses_compl;
                    })
                    ->addColumn('webinar', function ($datas) {
                        return $datas = "-";
                    })
                    ->addColumn('mandatoury_courses_completed', function ($datas) {
                        $mandatoury_courses_completed = $datas->tdp_mandatory_courses_compl + $datas->tdp_courses_selection_compl + $datas->mdp_mandatory_courses_compl +  $datas->mdp_mandatory_sel_courses_compl;
                        return $datas = $mandatoury_courses_completed;
                    })
                    ->addColumn('other_courses_completed', function ($datas) {
                        $other_course_completed = $datas->other_courses_completed;
                        return $datas = $other_course_completed;
                    })
                    ->addColumn('totalcourses', function ($datas) {
                        $mandatoury_courses_completed = $datas->tdp_mandatory_courses_compl + $datas->tdp_courses_selection_compl + $datas->mdp_mandatory_courses_compl +  $datas->mdp_mandatory_sel_courses_compl;
                        $other_course_completed = $datas->other_courses_completed;
                        return $datas = $mandatoury_courses_completed + $other_course_completed;
                    })
                    ->rawColumns(['place_of_posting'])
                    ->make();
            }
        }else{

        $dataQuery = DB::table('digital_user_details as dud')
            ->select(
                'users.emp_code as empcode',
                'courses.track_id',
                'certificates.user_id as crt_user_id',
                'mandatory_course_list_pivot.course_id',
                'mandatory_course_list_pivot.mandatory_courses_fresh_id',
                'mandatory_courses_fresh.work_area',
                'users.first_name',
                'users.last_name',
                'users.email',
                'users.id as user_id',
                'dud.designation as designationname',
                'dud.place_of_posting',
                'dud.state',
                DB::raw('SUM(CASE WHEN courses.track_id = 1 AND mandatory_courses_fresh.work_area = 1 THEN 1 ELSE 0 END) AS tdp_mandatory_courses_compl'),
                DB::raw('SUM(CASE WHEN courses.track_id = 1 AND mandatory_courses_fresh.work_area = 2 THEN 1 ELSE 0 END) AS tdp_mandatory_courses_asperworkarea_compl'),
                DB::raw('SUM(CASE WHEN courses.track_id = 2 AND mandatory_courses_fresh.work_area = 1 THEN 1 ELSE 0 END) AS mdp_mandatory_courses_compl'),
                DB::raw('SUM(CASE WHEN courses.track_id = 2 AND mandatory_courses_fresh.work_area = 3 THEN 1 ELSE 0 END) AS mdp_mandatory_sel_courses_compl'),
                DB::raw('SUM(CASE WHEN courses.track_id NOT IN (1, 2) OR mandatory_courses_fresh.work_area NOT IN (1, 2, 3) THEN 1 ELSE 0 END) AS other_courses_completed'),
                DB::raw('COUNT(*) AS totalcourses')
            )
            ->leftJoin('users', 'users.emp_code', '=', 'dud.empcode')
            ->join('certificates', 'certificates.user_id', '=', 'users.id')
            ->join('courses', 'courses.id', '=', 'certificates.course_id')
            ->join('mandatory_course_list_pivot', 'mandatory_course_list_pivot.course_id', '=', 'courses.id')
            ->join('mandatory_courses_fresh', 'mandatory_courses_fresh.id', '=', 'mandatory_course_list_pivot.mandatory_courses_fresh_id')
            ->groupBy('certificates.user_id')
            ->where('mandatory_courses_fresh.mandatory_year', $years)
            ->whereYear('certificates.created_at', '>=', $years)
            // ->whereBetween('certificates.created_at', [$yearF, $yearT])
            ->where('users.active', 1);
        //State admin
        if (auth()->user()->is_admin == 1 && $stateid['0'] != 44) {  //State Admin
            $dataQuery->whereIn('certificates.user_id', $state_user_id);
        }
        //HQ admin
        if (count($state_wise_office_id_Arr) > 0) {
            $dataQuery->whereIn('certificates.user_id', $state_user_id_Arr);
        }

        $datas = $dataQuery->orderBy('users.emp_code', 'ASC')->get();

        if ($request->ajax()) {
            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('empcode', function ($datas) {
                    return $datas->empcode;
                })
                ->addColumn('name', function ($datas) {
                    return $datas->first_name . ' ' . $datas->last_name;
                })
                ->addColumn('place_of_posting', function ($datas) {
                    $place_of_posting = $datas->place_of_posting . ', ' . $datas->state;
                    return wordwrap($place_of_posting, 35, "<br>\n");
                })
                ->addColumn('tdp_mandatory_courses_compl', function ($datas) {
                    return $datas->tdp_mandatory_courses_compl;
                })
                ->addColumn('tdp_mandatory_courses_asperworkarea_compl', function ($datas) {
                    return $datas->tdp_mandatory_courses_asperworkarea_compl;
                })
                ->addColumn('mdp_mandatory_courses_compl', function ($datas) {
                    return $datas->mdp_mandatory_courses_compl;
                })
                ->addColumn('mdp_mandatory_sel_courses_compl', function ($datas) {
                    return $datas->mdp_mandatory_sel_courses_compl;
                })
                ->addColumn('other_courses_completed', function ($datas) {
                    return $datas->other_courses_completed;
                })
                ->addColumn('totalcourses', function ($datas) {
                    return $datas->totalcourses;
                })
                ->rawColumns(['place_of_posting'])
                ->make();
        }
    }
}

    public function trainingDateListSearch(Request $request)
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $datas = '';
        $trackList = Track::where('status', 1)->orderBy('id', 'ASC')->get();

        return view('backend.training_report.training_date_list_search', compact('datas', 'trackList'));
    }

    public function trainingDateListAjax($track, $from_date, $to_date, Request $request)
    {
        $trackString = $request->track;
        $track = is_array($trackString) ? $trackString : explode(',', $trackString);
        $from_date = $request->from_date;
        $to_date = $request->to_date;

        $datas = DB::table('crttrainings')
            ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
            ->join('categories', 'crttrainings.category_id', '=', 'categories.id')
            ->join('mode_of_training', 'mode_of_training.id', '=', 'crttrainings.mode_of_training')
            ->join('states', 'crttrainings.venue_state_id', '=', 'states.id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->where(function ($query) use ($from_date, $to_date) {
                if ($from_date != '' && $to_date != '') {
                    $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                        ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
                }
            })
            ->select('crttrainings.id', 'crttrainings.track_id', 'mode_of_training.name', 'tracks.name as trackname', 'venues.address as venu', 'crttrainings.start_date', 'crttrainings.end_date', 'categories.name as categoryname', 'states.state as statename', 'crttrainings.title as title')
            ->whereIn('crttrainings.track_id', $track)
            ->where('crttrainings.status', 1)
            ->orderBy('crttrainings.start_date', 'desc')->get();

        if ($request->ajax()) {
            return DataTables::of($datas)
                ->addIndexColumn()

                ->addColumn('actions', function ($datas) {
                    $view = "";
                })

                ->addColumn('title', function ($datas) {
                    $title = wordwrap($datas->title, 35, "<br>\n");
                    return $title;
                })
                ->addColumn('start_date', function ($datas) {
                    $start_date = date('d-m-Y', strtotime($datas->start_date));
                    return $start_date;
                })

                ->addColumn('end_date', function ($datas) {
                    $end_date = date('d-m-Y', strtotime($datas->end_date));
                    return $end_date;
                })

                ->addColumn('venu', function ($datas) {
                    $venu = wordwrap($datas->venu, 35, "<br>\n");
                    return $venu;
                })

                ->addColumn('trackname', function ($datas) {
                    $trackname = $datas->trackname;
                    return $trackname;
                })

                ->addColumn('mode_of_training', function ($datas) {
                    $mode_of_training = $datas->name;
                    return $mode_of_training;
                })

                ->addColumn('training_duration', function ($datas) {
                    $training_days = DB::select("SELECT ((DATEDIFF(end_date, start_date)+1) - ((WEEK(end_date) - WEEK(start_date)) * 1) - (case when weekday(end_date) = 7 then 1 else 0 end) - (case when weekday(start_date) = 6 then 1 else 0 end)) as days_excluding_sundays from crttrainings where id=$datas->id");

                    foreach ($training_days as $val1) {
                        $training_duration = $val1->days_excluding_sundays;
                    }
                    return $training_duration;
                })

                ->addColumn('no_of_attaindies', function ($datas) {
                    $no_of_attaindies = DB::table('attendances_history')
                        ->join('attendances', 'attendances.id', 'attendances_history.attendance_id')
                        ->groupby('attendances_history.user_id')
                        ->where('attendances.training_id', '=', $datas->id)->where('attendances_history.present', '=', '1')->get();

                    // $no_of_attaindies_nomination = DB::table('tab_training_status')->where('crt_id', '=', $datas->id)->get();
                    $no_of_attaindies_nomination = DB::table('tab_training_status')->where('status', '1')->where('crt_id', '=', $datas->id)->get();
                    $no_of_attaindies_nomination = count($no_of_attaindies_nomination);
                    $no_of_attaindies = count($no_of_attaindies);
                    $no_of_attaindies = ($no_of_attaindies != 0) ? $no_of_attaindies : $no_of_attaindies_nomination;
                    return $no_of_attaindies;
                })

                ->addColumn('training_status', function ($datas) {
                    $training_status = DB::table('attendances_history')
                        ->join('attendances', 'attendances.id', 'attendances_history.attendance_id')
                        ->groupby('attendances_history.user_id')
                        ->where('attendances.training_id', '=', $datas->id)->get();
                    $training_status = count($training_status);
                    $training_status = ($training_status != 0) ? 'Organised' : 'Proposed';
                    return $training_status;
                })

                ->rawColumns(['actions', 'title', 'training_duration', 'venu'])->make();
        }
        return view('backend.training_report.training_date_list_search', compact('datas'));
    }



    public function checkTrainingsView()
    {
        $loginUser = auth()->user()->id;
        $userLocation = DB::table('user_details')->where('user_id', $loginUser)->select('office_id')->first();
        if ($userLocation) {
            $location = DB::table('locations')->where('id', $userLocation->office_id)->select('state_id')->first();
            if ($location) {
                $stateId = $location->state_id;
            }
        }

        $qry = DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('states', 'states.id', '=', 'locations.state_id')
            ->select('users.id', 'users.first_name', 'users.last_name', 'users.emp_code', 'users.email', 'states.state')
            ->where('users.active', 1);

        if ($stateId != 44) {
            $qry->where('locations.state_id', $stateId);
        }
        $users = $qry->orderBy('last_name', 'asc')->get();


        return view('backend.training_report.check-trainings', compact('users'));
    }

    public function checkTrainings(Request $request)
    {
        $csvFile = $request->file('file');
        $loginUser = auth()->user()->id;

        if (!$csvFile) {
            return ['type' => 'warning', 'msg' => 'Please choose file.'];
        }

        $records = CsvController::csv_to_array($csvFile);

        if (empty($records)) {
            return ['type' => 'warning', 'msg' => 'CSV file is empty.'];
        }

        // Read CSV header
        $headarr = [];
        $delimiter = ',';

        if (($handle = fopen($csvFile, 'r')) !== FALSE) {
            $headarr = fgetcsv($handle, 1000, $delimiter);
            fclose($handle);
        }

        // Validate header contains 'Emp Code'
        $requiredHeaders = ['Emp Code'];
        $missingHeaders = array_diff($requiredHeaders, $headarr);

        if (!empty($missingHeaders)) {
            return ['type' => 'warning', 'msg' => 'Values do not exist in the header: ' . implode(', ', $missingHeaders) . '. Please download the sample CSV file.'];
        }

        $row = 1;
        $allUserDetails = [];
        $finalUserId = [];
        $finalEmpCode = [];

        $stateId = null;
        $userLocation = DB::table('user_details')->where('user_id', $loginUser)->select('office_id')->first();
        if ($userLocation) {
            $location = DB::table('locations')->where('id', $userLocation->office_id)->select('state_id')->first();
            if ($location) {
                $stateId = $location->state_id;
            }
        }

        if ($stateId == 44) {
            $userArr = [];
        } else {
            $officeIdArr = DB::table('locations')->where('state_id', $stateId)->pluck('id')->toArray();
            $userArr = DB::table('user_details')->whereIn('office_id', $officeIdArr)->pluck('user_id')->toArray();
        }

        // Loop through each CSV row for validation
        foreach ($records as $cnt => $rowData) {
            $row++;
            $emp_code = '';

            // Find Emp Code column index and get the value
            foreach ($headarr as $index => $header) {
                if ($header == 'Emp Code') {
                    $emp_code = isset($rowData[$index]) ? trim($rowData[$index]) : '';
                    break;
                }
            }

            $allUserDetails[] = $emp_code;

            // Validate emp_code
            if ($emp_code == '') {
                return ['type' => 'warning', 'msg' => 'Please Enter Emp Code on row ' . $row];
            }
            if (!is_numeric($emp_code)) {
                return ['type' => 'warning', 'msg' => 'Please enter only Numeric value for Emp Code on row : ' . $row];
            }

            // Get user details by emp_code (single user)
            $getUserDetails = DB::table('users')->where('emp_code', $emp_code)->select('id', 'emp_code')->first();

            if ($getUserDetails == null) {
                return ['type' => 'warning', 'msg' => 'The employee code is not valid on row : ' . $row];
            }

            // Check if user is within allowed user list (if userArr not empty)
            if (!empty($userArr) && !in_array($getUserDetails->id, $userArr)) {
                return ['type' => 'warning', 'msg' => 'The employee code is not valid on row : ' . $row];
            }
        }

        // Second loop to collect final user IDs and emp_codes for data display
        $row = 1;
        foreach ($records as $cnt => $rowData) {
            $row++;
            $emp_code = '';
            $userid = null;

            foreach ($headarr as $index => $header) {
                if ($header == 'Emp Code') {
                    $emp_code = isset($rowData[$index]) ? trim($rowData[$index]) : '';
                    break;
                }
            }

            // Get active user details
            $getUserDetails = DB::table('users')
                ->where(['emp_code' => $emp_code, 'active' => 1])
                ->select('id', 'emp_code')
                ->first();

            if ($getUserDetails) {
                $userid = $getUserDetails->id;
                $finalUserId[] = $userid;
                $finalEmpCode[] = $emp_code;
            }
        }

        // Find retired users (in allUserDetails but not in finalEmpCode)
        $user_retired = implode(', ', array_diff($allUserDetails, $finalEmpCode));

        // Fetch user data for display in datatables
        $user_data = DB::table('users')
            ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->where('users.active', 1)
            ->whereIn('users.id', $finalUserId)
            ->select(
                'users.emp_code',
                'users.id as user_id',
                'users.first_name',
                'users.last_name',
                'digital_user_details.hog_title',
                'digital_user_details.hogname',
                'digital_user_details.hog_email',
                'digital_user_details.place_of_posting',
                'digital_user_details.state',
                'digital_user_details.mobile',
                'digital_user_details.email',
                'digital_user_details.designation',
                'digital_user_details.superannuation_date'
            )
            ->groupBy('emp_code')
            ->orderBy('state', 'asc')
            ->orderBy('emp_code', 'asc')
            ->get();

        // Check user permissions
        auth()->user()->isAdmin() || auth()->user()->is_admin == 1;
        return DataTables::of($user_data)
            ->addIndexColumn()
            ->addColumn('user_retired', function ($q) use ($user_retired) {
                return $user_retired;
            })

            ->addColumn('hog_name', function ($q) {
                $view = $q->hog_title . ' ' . $q->hogname;
                return $view;
            })

            ->addColumn('full_name', function ($q) {
                $view = $q->first_name . ' ' . $q->last_name;
                return $view;
            })

            ->addColumn('superannuation_date', function ($q) {
                $view = date('d-m-Y', strtotime($q->superannuation_date));
                return $view;
            })

            ->addColumn('attendent', function ($q) {
                $traininguser = DB::table('attendances_history')
                    ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                    ->where('attendances_history.user_id', '=', $q->user_id)
                    ->where('attendances_history.present', '=', '1')
                    ->groupBy('attendances.training_id')
                    ->orderBy('crttrainings.start_date', 'desc')
                    ->get();
                $traininguser_id = DB::table('attendances_history')
                    ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                    ->where('attendances_history.user_id', '=', $q->user_id)
                    ->where('attendances_history.present', '=', '1')
                    ->groupBy('attendances.training_id')
                    ->pluck('crttrainings.id')
                    ->toArray();


                $user_training_name = view('backend.datatable.attendent')
                    ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
                    ->render();

                $trainingapproved = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->user_id)
                    ->whereNotIn('tab_training_status.crt_id', $traininguser_id)
                    ->whereDate('crttrainings.start_date', '<=', Carbon::now())
                    ->where('tab_training_status.status', '=', '1')
                    ->where('crttrainings.status', '=', 1)
                    ->orderBy('crttrainings.start_date', 'desc')
                    ->get();

                $usertrainingapproved = view('backend.datatable.attendent')
                    ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
                    ->render();

                $view = $user_training_name . '' . $usertrainingapproved;

                return $view;
            })


            ->addColumn('upcoming', function ($q) {
                $traininguser = DB::table('attendances_history')
                    ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                    ->where('attendances_history.present', '=', '1')
                    ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                    ->where('attendances_history.user_id', '=', $q->user_id)
                    ->where('crttrainings.status', '=', 1)
                    ->groupBy('attendances.training_id')
                    ->get();

                $user_training_name = view('backend.datatable.attendent')
                    ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
                    ->render();

                $trainingnomination = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->user_id)
                    ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '3')->where('crttrainings.status', '=', 1)->get();
                $usertrainingnomination = view('backend.datatable.attendent')
                    ->with(['traininguser' => $trainingnomination, 'type' => 'Applied for Nomination:-'])
                    ->render();

                $trainingshortlisted = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->user_id)
                    ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '4')->where('crttrainings.status', '=', 1)->where('tab_training_status.role_id', '=', '2')->get();
                $usertrainingshortlisted = view('backend.datatable.attendent')
                    ->with(['traininguser' => $trainingshortlisted, 'type' => 'Shortlisted:-'])
                    ->render();
                $trainingapproved = DB::table('tab_training_status')
                    ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                    ->where('tab_training_status.user_id', '=', $q->user_id)
                    ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                    ->where('tab_training_status.status', '=', '1')->where('crttrainings.status', '=', 1)->get();
                $usertrainingapproved = view('backend.datatable.attendent')
                    ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
                    ->render();

                $view = $user_training_name . '' . $usertrainingnomination . '' . $usertrainingshortlisted . '' . $usertrainingapproved;

                return $view;
            })

            ->addColumn('traininglastsixmonth', function ($q) {
                $trainingcategories = DB::table('attendances_history')
                    ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                    ->where('attendances_history.user_id', '=', $q->user_id)
                    ->where('attendances_history.present', '=', '1')
                    ->whereDate('attendence_date', '>=', Carbon::now()->subMonths(6))
                    ->groupBy('attendances.training_id')
                    ->count();
                if ($trainingcategories == '0') {
                    $view = 'No';
                } else {
                    $view = '<strong style="color: black;">Yes</strong>';
                }
                return $view;
            })

            ->addColumn('actions', function ($q) {
                $view = "";
                $edit = "";
                $delete = "";
                return $view;
            })
            ->rawColumns(['actions', 'image', 'full_name', 'attendent', 'upcoming', 'superannuation_date', 'user_retired', 'traininglastsixmonth', 'hog_name'])
            ->make();
    }


    /**
     * getTraining  Details
     */
    public function getReports()
    {
        $years = Year::where('status', '1')->orderBy('year', 'desc')->pluck('year', 'id')->prepend('Please select', '');
        return view('backend.reports.training.training-reports', compact('years'));
    }
    /**
     * getParentTraining
     */
    public function getParentTraining(Year $year)
    {
        $existing_trainings = DB::table('crttrainings')
            ->select('crttrainings.*')
            ->where('status', 1)
            ->where('year_id', $year->id)
            ->whereNotIn('crttrainings.id', function ($query) {
                $query->select('dublicate_id')
                    ->from('multiple_training');
            })
            ->orderBy('id', 'desc')->groupby('title')->pluck('title', 'id');
        return json_encode($existing_trainings);
    }

    /**
     * Get the Training report
     */
    public function getTrainingReport(TrainingReportRequest $request)
    {
        $parent_crt_id = (int)$request->parent_crt_id;
        $wise = $request->report_template_id;
        $year_id = $request->year_id;
        $alltrainings = DB::table('multiple_training')->where('crt_id', $parent_crt_id)->pluck('dublicate_id')->toArray();
        $inneralltrainings = DB::table('multiple_training')->whereIn('crt_id', $alltrainings)->pluck('dublicate_id')->toArray();
        $alltrainings = collect($alltrainings);
        $merged = $alltrainings->merge($inneralltrainings);
        $merged = $merged->merge($parent_crt_id);
        $alltrainings = $merged->all();
        // dd($alltrainings);
        if ($wise == 1 || $wise == 2) {
            $wiseTem = ($wise == 1) ? 'divisionWise' : 'trainingWise';
            return $this->reportByDivision($alltrainings, $year_id, $wiseTem);
        } else {
            return $this->reportByHog($alltrainings, $year_id, 'hogWise');
        }
    }
    /**
     *  Report  By Division 
     */
    public function reportByDivision($alltrainings, $year_id, $wise)
    {


        $report = DB::table('attendances')
            ->join('crttrainings', 'attendances.training_id', 'crttrainings.id')
            ->join('attendances_history', 'attendances.id', 'attendances_history.attendance_id')
            ->join('users', 'users.id', 'attendances_history.user_id')
            ->join('digital_user_details', 'digital_user_details.empcode', 'users.emp_code')
            // ->join('emp_user_function', 'emp_user_function.empcode', 'users.emp_code')
            ->join('organization_departments_user', 'organization_departments_user.user_id', 'users.id')
            ->join('organization_departments', 'organization_departments.id', 'organization_departments_user.organization_departments_id')
            // ->join('user_details', 'attendances_history.user_id', 'user_details.user_id')
            // ->join('locations', 'locations.id', 'user_details.office_id')
            // ->join('states', 'states.id', 'locations.state_id')
            // ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'attendances.training_id', 'attendances_history.user_id', 'states.code')
            ->where('crttrainings.year_id', $year_id)
            ->where('organization_departments.status', 1)
            ->where('attendances_history.present', 1)
            ->whereIn('attendances.training_id', $alltrainings)
            ->whereColumn('digital_user_details.empcode', '<>', 'digital_user_details.hogempcode')
            // ->whereIn('attendances.training_id', [$training_id])
            ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'users.id', 'digital_user_details.state', 'digital_user_details.designation', 'organization_departments.department_name as div_name', 'digital_user_details.fullname', 'digital_user_details.email', 'digital_user_details.empcode', 'crttrainings.batch')
            ->distinct()
            ->orderBy('title')
            ->orderBy('div_name')
            ->orderBy('batch')
            //->groupBy('attendances_history.user_id')
            //->groupBy('states.code')
            //->groupBy('attendances.training_id')
            ->get();
        $traingingName = $report->pluck('title')->first();
        $divisionWise = $report->groupBy('div_name')->transform(function ($value, $key) {
            return $value->groupBy('title')->transform(function ($batch, $index) {
                return $batch->groupBy('batch');
            });
        });

        $trainingWise = $report->groupBy('title')->transform(function ($value, $key) {
            return $value->groupBy('div_name')->transform(function ($batch, $index) {
                return $batch->groupBy('batch');
            });
        });


        // dd($report,$divisionWise,$trainingWise,DB::getQueryLog());
        // $pdf = PDF::setPaper('A4')->setOption([
        //     'isJavascriptEnabled' => false,
        //     'isPhpEnabled' => false,
        //     'isRemoteEnabled' => true,
        // ])->loadView('test',['divisionWise' => $divisionWise,'trainingWise' => $trainingWise]);
        // return $pdf->stream('report.pdf');
        // dd($divisionWise,DB::getQueryLog());
        return view('backend.reports.templates.' . $wise, ['divisionWise' => $divisionWise, 'trainingWise' => $trainingWise, 'trainingName' => $traingingName])->render();
        // foreach($report as $user){
        //     $csv .= "\"$user->div_name\",\"$user->title\",$user->empcode,$user->fullname,$user->designation,$user->state,\r\n";
        // }
        // $file = Storage::disk('local')->put("rrudiv.csv",$csv);
        // return $file;
        // return $csv;
        // var_dump($csv);
    }


    public function reportByHog($alltrainings, $year_id)
    {

        /***************  Get all Hog   ***********/
        $hogReport = DB::table('digital_user_details')
            ->join('users', 'users.emp_code', 'digital_user_details.empcode')
            ->join('organization_departments_user', 'organization_departments_user.user_id', 'users.id')
            ->join('organization_departments', 'organization_departments.id', 'organization_departments_user.organization_departments_id')
            ->where('digital_user_details.active', 1)
            ->where('organization_departments.status', 1)
            ->whereColumn('digital_user_details.empcode', 'digital_user_details.hogempcode')
            ->select('digital_user_details.hogempcode', 'digital_user_details.fullname', 'organization_departments.department_name as div_name', 'digital_user_details.designation as hog_designation', 'organization_departments.id as div_id')
            ->orderBy('fullname')
            // ->groupBy('fullname')
            ->get();
        // dd($hogReport);
        $hogWise = $hogReport->groupBy('hogempcode')->transform(function ($value, $key) {
            return $value->groupBy('div_name');
        });

        $hogempcodearr = $hogReport->pluck('fullname', 'hogempcode');


        /*************** Get all  training attended Candidates  ***********/
        $report = DB::table('attendances')
            ->join('crttrainings', 'attendances.training_id', 'crttrainings.id')
            ->join('attendances_history', 'attendances.id', 'attendances_history.attendance_id')
            ->join('users', 'users.id', 'attendances_history.user_id')
            ->join('digital_user_details', 'digital_user_details.empcode', 'users.emp_code')
            ->join('organization_departments_user', 'organization_departments_user.user_id', 'users.id')
            ->join('organization_departments', 'organization_departments.id', 'organization_departments_user.organization_departments_id')
            ->where('crttrainings.year_id', $year_id)
            ->where('attendances_history.present', 1)
            ->where('organization_departments.status', '=', 1)
            //    ->whereColumn('digital_user_details.empcode','!=','digital_user_details.hogempcode')
            //->where('emp_user_function.function_as', 'HOG')
            ->whereIn('attendances.training_id', $alltrainings)
            //->whereIn('digital_user_details.hogempcode', $hogempcodearr)
            // ->whereNot('users.id',function($hog){
            //     $hog->pluck('id');
            // })
            ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'users.id', 'digital_user_details.state', 'digital_user_details.designation', 'organization_departments.department_name as div_name', 'digital_user_details.fullname', 'digital_user_details.email', 'digital_user_details.empcode', 'crttrainings.batch', 'crttrainings.tier', 'digital_user_details.hogempcode')
            ->distinct()
            ->orderBy('fullname')
            ->orderBy('div_name')
            ->orderBy('tier')
            ->orderBy('batch')
            ->get();

        $traingingName = $report->pluck('title')->first();

        $candidateWise = $report->groupBy('hogempcode')->transform(function ($value, $key) {
            return $value->groupBy('div_name')->transform(function ($tier, $index) {
                return $tier->groupBy('tier')->transform(function ($batch, $index) {
                    return $batch->groupBy('batch');
                });
            });
        });
        /***************   Users Count  by division  ***********/
        DB::enableQueryLog();
        $usersWithCounts = DB::table(function ($query) use ($year_id, $alltrainings) {
            $query->selectRaw("DISTINCT crttrainings.title, users.id, organization_departments.department_name as div_name,organization_departments.id as div_id, digital_user_details.fullname, digital_user_details.hogempcode")
                ->from('attendances')
                ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                ->join('attendances_history', 'attendances.id', '=', 'attendances_history.attendance_id')
                ->join('users', 'users.id', '=', 'attendances_history.user_id')
                ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
                ->join('organization_departments_user', 'organization_departments_user.user_id', '=', 'users.id')
                ->join('organization_departments', 'organization_departments.id', '=', 'organization_departments_user.organization_departments_id')
                ->where('crttrainings.year_id', '=', $year_id)
                ->where('attendances_history.present', '=', 1)
                ->where('organization_departments.status', '=', 1)
                ->whereIn('attendances.training_id', $alltrainings)
                ->groupBy('div_name', 'crttrainings.tier', 'digital_user_details.fullname');
        }, 'a')
            ->selectRaw("a.hogempcode, a.div_id,a.div_name, a.title, COUNT(*) as count")
            ->groupBy('a.hogempcode', 'a.div_name', 'a.title')
            ->orderBy('a.div_name')
            ->get();

        $usersWithCount = $usersWithCounts->pluck('count', 'div_id');
        //dd(DB::getQueryLog());
        // dd($hogReport, $hogWise,$hogempcodearr);
        //dd($usersWithCount,$hogWise);

        return view('backend.reports.templates.hogWise', ['usersWithCounts' => $usersWithCount, 'mainhog' => $hogReport, 'hogWise' => $hogWise, 'hogarr' => $hogempcodearr, 'candidates' => $candidateWise, 'trainingName' => $traingingName]);
    }


    public function getTrainingDetailsIndividual($empcode)
    {


        // check users 
        $user = User::where('emp_code', $empcode)
            ->join('digital_user_details', 'digital_user_details.empcode', 'users.emp_code')
            ->select('digital_user_details.designation', 'digital_user_details.email', 'digital_user_details.mobile', 'digital_user_details.place_of_posting', 'digital_user_details.state', 'users.emp_code', 'users.first_name', 'users.id', 'users.last_name', 'users.superannuation_date');
        $user_data = $user->get();

        // $designation=$user_data->designation();
        //  dd($user_data,$user);    
        if ($user->count() == 1) {

            return DataTables::of($user_data)
                ->addIndexColumn()
                // ->addColumn('user_retired', function ($q) {
                //     return $q->active;
                // })

                ->addColumn('full_name', function ($q) {
                    $view = $q->first_name . ' ' . $q->last_name;
                    return $view;
                })
                ->addColumn('designation', function ($q) {
                    return $q->designation;
                })
                ->addColumn('superannuation_date', function ($q) {
                    $view = date('d-m-Y', strtotime($q->superannuation_date));
                    return $view;
                })

                ->addColumn('attendent', function ($q) {

                    $traininguser = DB::table('attendances_history')
                        ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                        ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                        ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                        ->where('attendances_history.user_id', '=', $q->id)
                        ->where('attendances_history.present', '=', '1')
                        ->groupBy('attendances.training_id')
                        ->orderBy('crttrainings.start_date', 'desc')
                        ->get();
                    $traininguser_id = DB::table('attendances_history')
                        ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                        ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                        ->where('attendances_history.user_id', '=', $q->id)
                        ->where('attendances_history.present', '=', '1')
                        ->groupBy('attendances.training_id')
                        ->pluck('crttrainings.id')->toArray();


                    $user_training_name = view('backend.datatable.attendent')
                        ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
                        ->render();

                    $trainingapproved = DB::table('tab_training_status')
                        ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                        ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                        ->where('tab_training_status.user_id', '=', $q->id)
                        ->whereNotIn('tab_training_status.crt_id', $traininguser_id)
                        ->whereDate('crttrainings.start_date', '<=', Carbon::now())
                        ->where('tab_training_status.status', '=', '1')
                        ->where('crttrainings.status', '=', 1)
                        ->orderBy('crttrainings.start_date', 'desc')
                        ->get();

                    $usertrainingapproved = view('backend.datatable.attendent')
                        ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
                        ->render();

                    $view = $user_training_name . '' . $usertrainingapproved;

                    return $view;
                })


                ->addColumn('upcoming', function ($q) {
                    $traininguser = DB::table('attendances_history')
                        ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                        ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                        ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                        ->where('attendances_history.present', '=', '1')
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->where('attendances_history.user_id', '=', $q->id)
                        ->where('crttrainings.status', '=', 1)
                        ->groupBy('attendances.training_id')
                        ->get();

                    $user_training_name = view('backend.datatable.attendent')
                        ->with(['traininguser' => $traininguser, 'type' => 'Attended:-'])
                        ->render();

                    $trainingnomination = DB::table('tab_training_status')
                        ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                        ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                        ->where('tab_training_status.user_id', '=', $q->id)
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->where('tab_training_status.status', '=', '3')->where('crttrainings.status', '=', 1)->get();
                    $usertrainingnomination = view('backend.datatable.attendent')
                        ->with(['traininguser' => $trainingnomination, 'type' => 'Applied for Nomination:-'])
                        ->render();

                    $trainingshortlisted = DB::table('tab_training_status')
                        ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                        ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                        ->where('tab_training_status.user_id', '=', $q->id)
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->where('tab_training_status.status', '=', '4')->where('crttrainings.status', '=', 1)->where('tab_training_status.role_id', '=', '2')->get();

                    $usertrainingshortlisted = view('backend.datatable.attendent')
                        ->with(['traininguser' => $trainingshortlisted, 'type' => 'Shortlisted:-'])
                        ->render();

                    $trainingapproved = DB::table('tab_training_status')
                        ->join('crttrainings', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                        ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                        ->where('tab_training_status.user_id', '=', $q->id)
                        ->whereDate('crttrainings.start_date', '>=', Carbon::now())
                        ->where('tab_training_status.status', '=', '1')->where('crttrainings.status', '=', 1)->get();
                    $usertrainingapproved = view('backend.datatable.attendent')
                        ->with(['traininguser' => $trainingapproved, 'type' => 'Approved:-'])
                        ->render();

                    $view = $user_training_name . '' . $usertrainingnomination . '' . $usertrainingshortlisted . '' . $usertrainingapproved;

                    return $view;
                })

                ->addColumn('traininglastsixmonth', function ($q) {
                    $trainingcategories = DB::table('attendances_history')
                        ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                        ->where('attendances_history.user_id', '=', $q->id)
                        ->whereDate('attendence_date', '>=', Carbon::now()->subMonths(6))
                        ->groupBy('attendances.training_id')
                        ->count();
                    if ($trainingcategories == '0') {
                        $view = 'No';
                    } else {
                        $view = '<strong style="color: black;">Yes</strong>';
                    }
                    return $view;
                })

                ->addColumn('actions', function ($q) {
                    $view = "";
                    $edit = "";
                    $delete = "";
                    return $view;
                })

                ->rawColumns(['actions', 'image', 'full_name', 'attendent', 'upcoming', 'superannuation_date', 'user_retired', 'traininglastsixmonth'])
                ->make();
        }
    }


    public function estimatedExpenditureTraining()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $year  = Year::where('status', '1')->select('year', 'id')->orderBy('year', 'Desc')->get();
        $states = States::orderBy('state', 'ASC')->get();
        $track  = Track::where('department_id', $departmentid)->where(['status' => '1', 'published' => '1'])->select('name', 'id')->orderBy('name', 'asc')->get();
        $datas = '';
        $StartingYear = Year::where('status', 1)->orderBy('year')->pluck('year')->first();
        return view('backend.training_report.estimated_expenditure_of_training', compact('StartingYear', 'year', 'states', 'datas', 'track'));
    }

    public function getTrainingByTrackId($track, $year)
    {
        if ($track === '0' || $year === '0') {
            $track = [];
            $year = [];
        } else {
            $track = explode(',', $track);
            $year = explode(',', $year);
        }

        $training = Crttraining::where(function ($query) use ($track, $year) {
            if (!empty($year) && !empty($track)) {
                $query->whereIn('track_id', $track)
                    ->whereIn('year_id', $year);
            } elseif (!empty($year)) {
                $query->whereIn('year_id', $year);
            } elseif (!empty($track)) {
                $query->whereIn('track_id', $track);
            }
        })
            ->select('id', DB::raw("CONCAT(title, ' (', DATE_FORMAT(start_date, '%d-%m-%Y'), ' - ', DATE_FORMAT(end_date, '%d-%m-%Y'), ')') AS title"))
            ->get();

        return response()->json($training);
    }

    public function getEstimatedExpenditureAjax($training, $type)
    {
        if ($training === '0') {
            $training = [];
        } else {
            $training = explode(',', $training);
        }
        if ($type == 2) {
            $training = Crttraining::whereIn('venue_id', $training)->pluck('id')->toArray();
        }
        // $estimate = TrainingEstimate::where(function ($query) use ($training) {
        //     if (!empty($training)) {
        //         $query->whereIn('training_id', $training);
        //     }
        // })
        //     ->get();
        $estimate = TrainingEstimate::join('crttrainings', 'training_estimates.training_id', '=', 'crttrainings.id')
            ->where(function ($query) use ($training) {
                if (!empty($training)) {
                    $query->whereIn('training_estimates.training_id', $training);
                }
            })
            ->orderBy('crttrainings.start_date', 'asc') // Order by the start_date of the related Crttraining model
            ->get(['training_estimates.*']);

        return DataTables::of($estimate)
            ->addIndexColumn()
            ->addColumn('title', function ($q) {
                $view = $q->training->title;
                return $view;
            })
            ->addColumn('duration', function ($q) {
                $view = Carbon::parse($q->training->start_date)->format('d-m-Y') . ' to ' . Carbon::parse($q->training->end_date)->format('d-m-Y');
                return $view;
            })
            ->addColumn('venue', function ($q) {
                $view = $q->training->venue->address;
                return $view;
            })
            ->addColumn('total', function ($q) {
                $view = $q->total_amount;
                return $view;
            })
            ->rawColumns(['title', 'duration', 'venue', 'total'])
            ->make();
    }

    public function getCategoryBytrackId($track)
    {

        if ($track === '0') {
            $track = [];
        } else {
            $track = explode(',', $track);
        }
        $categories = Category::where(function ($query) use ($track) {
            $query->whereIn('track_id', $track);
        })
            ->orderBy('name', 'ASC')
            ->select('name', 'id')
            ->get();
        return response()->json($categories);
    }

    public function getTrainingByCategory($category, $from_date, $to_date, $type)
    {

        $data = [];
        if ($category === '0') {
            $category = [];
        } else {
            $category = explode(',', $category);
        }
        $trainingsQuery = Crttraining::with('venue')
            ->where(function ($query) use ($category) {
                $query->whereIn('category_id', $category);
            })
            ->where('crttrainings.status', 1)
            ->whereDate('crttrainings.start_date', '>=', Carbon::parse($from_date)->startOfDay())
            ->whereDate('crttrainings.end_date', '<=', Carbon::parse($to_date)->endOfDay());
        if ($type == 2) {
            $trainingsQuery->select('venues.id', 'venues.address as title');
        } else {
            $trainingsQuery->select('crttrainings.title', 'crttrainings.id');
        }

        if ($type == 2) {
            $trainingsQuery->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
                ->orderBy('venues.address', 'asc')
                ->groupBy('crttrainings.venue_id');
        } else {
            $trainingsQuery->orderBy('title', 'asc');
        }
        $trainings = $trainingsQuery->get();
        if ($trainings->isEmpty()) {
            return response()->json(['message' => 'No training found for the specified criteria.'], 404);
        }
        $data['training'] = $trainings;
        return response()->json($data);
    }

    //  get track
    public function getTrack()
    {
        $tracks = Track::where('status', 1)->select('name', 'id')->get();
        return response()->json($tracks);
    }


    public function trainingFilterName($trainingId)
    {
        $crtid = explode(",", $trainingId);
        $trainingId = $crtid[0];
        $trackChangeArr = array();
        $result = array();
        // $training = Crttraining::where("id",$trainingId)->select('start_date','end_date','title')->get();
        /*  $training  = DB::table('crttrainings')
       ->join('mode_of_training', 'mode_of_training.id', '=', 'crttrainings.mode_of_training')
       ->select('crttrainings.title','crttrainings.id','crttrainings.mode_of_training','crttrainings.start_date','crttrainings.end_date','mode_of_training.id','mode_of_training.name')
       ->where('crttrainings.id', $trainingId)
       ->get();*/
        $training  = Crttraining::join('mode_of_training', 'mode_of_training.id', '=', 'crttrainings.mode_of_training')
            ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.mode_of_training', 'crttrainings.start_date', 'crttrainings.end_date', 'mode_of_training.id', 'mode_of_training.name')
            ->where('crttrainings.id', $trainingId)
            ->get();




        foreach ($training as $ids => $value) {
            $result[$ids] = array(
                'duration'  => date("d-m-Y", strtotime($value->start_date)) . ' to ' . date("d-m-Y", strtotime($value->end_date)),
                'crt_title' => $value->title,
                'crt_mode' => $value->name,
            );
        }
        $trackChangeArr['crtdetails'] = $result;
        return json_encode($trackChangeArr);
    }


    public function trainingDetailsYearWise(Request $request)
    {
        // $year  = DB::table('years')->where('status', '1')->select('year', 'id')->orderBy('year', 'Desc')->get();
        $trackList = Track::where('status', 1)->orderBy('id', 'ASC')->get();
        $datas = '';
        return view('backend.training_report.training-details-yearwise', compact('trackList'));
    }

    public function getTrainingData(Request $request)
    {
        $track_id = $request->track_id;
        $type = $request->type;
        $from_date = $request->from_date;
        $to_date = $request->to_date;

        $training  = DB::table('crttrainings')
            ->join('states', 'states.id', '=', 'crttrainings.state_id')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->select(DB::raw("CONCAT(crttrainings.title, ' (', DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), ' To ', DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y'), ')') AS title"), 'venues.address', 'crttrainings.venue_id', 'crttrainings.track_id', 'crttrainings.id', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.training_for', 'states.state as hostingstate')
            ->where('crttrainings.status', '1')
            ->whereIn('crttrainings.training_type', ['6', '7'])
            ->where('crttrainings.mode_of_training', '!=', '1')
            ->where(function ($query) use ($from_date, $to_date) {
                if ($from_date != '' && $to_date != '') {
                    $query->whereBetween('crttrainings.start_date', [$from_date, $to_date]);
                    $query->orWhereBetween('crttrainings.end_date', [$from_date, $to_date]);
                }
            })
            ->where(function ($query) use ($track_id) {
                if ($track_id != null) {
                    $query->whereIn('crttrainings.track_id', $track_id);
                }
            });

        if ($type == 2) {
            $training->groupBy('crttrainings.venue_id')->orderBy('venues.address', 'asc');
        } else {
            $training->orderBy('crttrainings.start_date', 'Desc');
        }

        $training = $training->get();

        return $training;
    }
    public function getTrainingDataAjax(Request $request)
    {
        $from_date = $request->from_date;
        $track_id = $request->track_id;
        $to_date = $request->to_date;
        $training = $request->training;
        $type = $request->type;

        $qry = DB::table('crttrainings')
            ->select('crttrainings.title', 'crttrainings.id', 'crttrainings.start_date', 'crttrainings.end_date', 'tracks.name as track', 'venues.address as venuesaddress')
            ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
            ->join('tracks', 'crttrainings.track_id', '=', 'tracks.id')
            ->where('crttrainings.status', '1');
        if ($type == 2) {
            if ($request->training != null) {
                $qry->whereIn('crttrainings.track_id', $track_id);
                $qry->whereIn('crttrainings.venue_id', $training);
                $qry->where(function ($query) use ($from_date, $to_date) {
                    $query->whereBetween('crttrainings.start_date', [$from_date, $to_date]);
                    $query->orWhereBetween('crttrainings.end_date', [$from_date, $to_date]);
                });
            }
        } else {
            if ($request->training != null) {
                $qry->whereIn('crttrainings.id', $training);
            }
        }


        $trainings = $qry->orderBy('crttrainings.start_date', 'desc')
            ->get();

        // Format data for the DataTable
        $trainings = $trainings->map(function ($training, $index) {

            $attendance = DB::table('attendances')
                ->where('training_id', $training->id)
                ->where('status', 1)
                ->first();

            $marks_upload = DB::table('marks_upload')
                ->where('crtid', $training->id)
                ->where('status', 2)
                ->first();

            $training_sessions = DB::table('training_sessions')
                ->where('crt_id', $training->id)
                ->where('final_submit', 1)
                ->first();



            return [
                'DT_RowIndex' => $index + 1,
                // 'year' => $training->year ?? 'N/A',
                'trackname' => $training->track ?? 'N/A',
                'title' => $training->title,
                'start_date' => \Carbon\Carbon::parse($training->start_date)->format('d-m-Y') . ' to ' . \Carbon\Carbon::parse($training->end_date)->format('d-m-Y'),
                'venues' => $training->venuesaddress,
                'attendance' => $attendance ? 'Yes' : 'No',
                'training_material' => $training_sessions ? 'Yes' : 'No',
                'test_marks' => $marks_upload ? 'Yes' : 'No',
            ];
        });

        return response()->json(['data' => $trainings]);
    }


    //SummaryOfDesignationWiseParticipationInClassroomTrainingSearch function start
    public function GropStateELearningListReport()
    {
        $loginStateId = auth()->user()->officeLocation->state_id;

        // Initialize $states variable
        $states = collect(); // Use a collection to handle cases where no records are returned

        if (auth()->user()->is_admin == 1 && $loginStateId == 44) {
            $states = States::where('status', 1)->orderBy('state', 'ASC')->get();
        } else {
            $states = States::where('status', 1)->where('id', '=', $loginStateId)->get();
        }

        $trackList = Track::where('status', 1)->orderBy('name', 'ASC')->get();

        return view('backend.training_report.summary-of-designation-wise-participation', compact('trackList', 'states', 'loginStateId'));
    }
    //SummaryOfDesignationWiseParticipationInClassroomTrainingSearch function end

    //getCategoryTrainingStatusOne function start
    public function getCategoryTrainingStatusOne(Request $request)
    {
        try {
            // DB::connection()->enableQueryLog();

            $track_id = $request->track_id;
            $from_date = $request->from_date;
            $to_date = $request->to_date;
            $categories = DB::table('categories')
                ->join('crttrainings', 'crttrainings.category_id', '=', 'categories.id')
                ->where('categories.status', 1)
                ->groupby('crttrainings.category_id')
                ->select('categories.name', 'categories.id')
                ->where(function ($query) use ($from_date, $to_date) {
                    if ($from_date != '' && $to_date != '') {
                        $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
                    }
                })
                ->whereIN('categories.track_id', $track_id)
                ->orderBy('categories.name', 'asc');
            $categories = $categories->get();

            // $queries = DB::getQueryLog();
            // dd($queries);

            return $categories;
        } catch (\Exception $e) {
            return response()->json(
                [
                    'error' => 'Error fetching category training status: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }
    //getCategoryTrainingStatusOne function end

    //trainingTitle function start
    public function trainingTitle(Request $request)
    {
        try {
            $track_id = $request->track_id;
            $from_date = $request->from_date;
            $to_date = $request->to_date;
            $category_id = $request->category_id;

            $qry = DB::table('crttrainings')
                ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
                ->whereIn('crttrainings.track_id', $track_id)
                ->whereIn('crttrainings.category_id', $category_id)
                ->select('crttrainings.title', 'crttrainings.id', DB::raw('DATE_FORMAT(crttrainings.start_date, "%d-%m-%Y") AS start_date'), DB::raw('DATE_FORMAT(crttrainings.end_date, "%d-%m-%Y") AS end_date'),)
                ->where(function ($query) use ($from_date, $to_date) {
                    if ($from_date != '' && $to_date != '') {
                        $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
                    }
                })

                ->groupBy('attendances.training_id')
                ->orderBy('crttrainings.start_date', 'desc');
            $trackChangeArr = $qry->get();

            return $trackChangeArr;
        } catch (\Exception $e) {
            return response()->json(
                [
                    'error' => 'Error fetching Training Title: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }
    //trainingTitle function end




    //completedDesignationByTraiingListAjax function start

    public function completedDesignationByTraiingListAjax(Request $request)
    {



        $trainingTitleId = $request->trainingTitle;
        $state_id = $request->stateId;

        try {
            $loginStateId = auth()->user()->officeLocation->state_id;
            if (auth()->user()->is_admin == 1 && $loginStateId == 44) {
                $state_id = $state_id;
            } else {
                $state_id = $loginStateId;
            }

            $rankedTrainings = DB::table('crttrainings')
                ->select('crttrainings.id AS crt_id', DB::raw('COUNT(crttrainings.id) OVER (PARTITION BY crttrainings.id) AS count_same_crt_id'), 'crttrainings.title AS crt_title', 'designations.designation', DB::raw('COUNT(DISTINCT attendances_history.user_id) AS total_officer'), DB::raw('GROUP_CONCAT(DISTINCT attendances_history.user_id) AS officer_user_id'), DB::raw('DATE_FORMAT(crttrainings.start_date, "%d-%m-%Y") AS start_date'), DB::raw('DATE_FORMAT(crttrainings.end_date, "%d-%m-%Y") AS end_date'), DB::raw('ROW_NUMBER() OVER (PARTITION BY crttrainings.title, DATE_FORMAT(crttrainings.start_date, "%d-%m-%Y") ORDER BY crttrainings.id) AS rn'))
                ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
                ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('users', 'users.id', '=', 'attendances_history.user_id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                ->where('crttrainings.status', 1)
                ->where('attendances_history.present', 1)
                ->whereIn('crttrainings.id', $trainingTitleId)
                ->whereIn('locations.state_id', $state_id)
                ->groupBy('designations.designation', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.id');

            $officerCounts = DB::table('crttrainings')
                ->select('crttrainings.id AS crt_id', DB::raw('COUNT(DISTINCT attendances_history.user_id) AS total_officer'), DB::raw('GROUP_CONCAT(DISTINCT attendances_history.user_id) AS officer_user_id'))
                ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
                ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
                ->join('users', 'users.id', '=', 'attendances_history.user_id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                ->where('crttrainings.status', 1)
                ->where('attendances_history.present', 1)
                ->whereIn('crttrainings.id', $trainingTitleId)
                ->whereIn('locations.state_id', $state_id)
                ->groupBy('crttrainings.id');

            // Perform the final selection and join
            $results = DB::table(DB::raw("({$rankedTrainings->toSql()}) as rt"))
                ->select(DB::raw('CASE WHEN rt.rn = 1 THEN rt.crt_id ELSE NULL END AS crt_id'), DB::raw('CASE WHEN rt.rn = 1 THEN rt.count_same_crt_id ELSE NULL END AS count_same_crt_id'), DB::raw('CASE WHEN rt.rn = 1 THEN rt.crt_title ELSE NULL END AS crt_title'), 'rt.crt_title AS crt_titlee', 'rt.start_date AS start_date', 'rt.end_date AS end_date', DB::raw('CASE WHEN rt.rn = 1 THEN CONCAT(rt.start_date, " to ", rt.end_date) ELSE NULL END AS duration'), DB::raw('CASE WHEN rt.rn = 1 THEN oc.total_officer ELSE NULL END AS sum_of_total_officer'), DB::raw('CASE WHEN rt.rn = 1 THEN oc.officer_user_id ELSE NULL END AS merge_officer_user_id'), 'rt.designation', 'rt.total_officer AS total_officer', 'rt.officer_user_id AS officer_user_id')
                ->join(DB::raw("({$officerCounts->toSql()}) as oc"), 'rt.crt_id', '=', 'oc.crt_id')
                ->orderBy('rt.start_date', 'asc')
                ->mergeBindings($rankedTrainings) // Merge bindings from the subquery
                ->mergeBindings($officerCounts) // Merge bindings from the subquery
                ->get();

            if ($request->ajax()) {
                return DataTables::of($results)
                    ->addIndexColumn()
                    ->addColumn('training_id', function ($results) {
                        $training_id = $results->crt_id;
                        return $training_id;
                    })
                    ->addColumn('count_same_crt_id', function ($results) {
                        $count_same_crt_id = $results->count_same_crt_id;
                        return $count_same_crt_id;
                    })
                    ->addColumn('training_title', function ($results) {
                        $training_title = $results->crt_title;
                        return $training_title;
                    })
                    ->addColumn('duration', function ($results) {
                        $duration = $results->duration;
                        return $duration;
                    })
                    ->addColumn('total_participant', function ($results) {
                        $sum_of_total_officer = $results->sum_of_total_officer;
                        return '<a href="javascript:void(0)" class="text-primary mb-1 view_modal_dialog text-decoration-none" data-duration="' . $results->start_date . ' to ' . $results->end_date . '" data-title ="' . $results->crt_titlee . '" data-id="' . $results->merge_officer_user_id . '">' . $sum_of_total_officer . ' </a>';
                    })
                    ->addColumn('designation', function ($results) {
                        $designation = $results->designation;
                        return $designation;
                    })
                    ->addColumn('total_officer', function ($results) {
                        $total_officer = $results->total_officer;
                        return '<a href="javascript:void(0)" class="text-primary mb-1 view_modal_dialog text-decoration-none" data-duration="' . $results->start_date . ' to ' . $results->end_date . '" data-title ="' . $results->crt_titlee . '" data-id="' . $results->officer_user_id . '">' . $total_officer . ' </a>';
                    })

                    ->rawColumns(['training_id', 'count_same_crt_id', 'training_title', 'duration', 'total_participant', 'designation', 'total_officer'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            // Handle exceptions
            return response()->json(
                [
                    'error' => 'An error occurred while processing your request.',
                    'message' => $e->getMessage(),
                ],
                500,
            );
        }
    }
    //completedDesignationByTraiingListAjax function end



    //getTotalListShowModalListAjax function start
    public function getTotalListShowModalListAjax(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
        ]);

        $user_id = $request->user_id;
        $user_id = explode(',', $user_id);
        // dd($request->user_id);

        $results = DB::table('user_details')->join('users', 'users.id', '=', 'user_details.user_id')->join('designations', 'designations.id', '=', 'user_details.designation_id')->whereIn('users.id', $user_id)->select('users.emp_code', 'users.first_name', 'users.last_name', 'users.email', 'designations.designation', DB::raw('DATE_FORMAT(users.superannuation_date, "%d-%m-%Y") AS superannuation_date'))->orderBy('designations.designation')->get();

        // dd($results);

        $data = $results->map(function ($result) {
            return [
                'emp_code' => $result->emp_code,
                'full_name' => $result->first_name . ' ' . $result->last_name,
                'email' => $result->email,
                'designation' => $result->designation,
                'superannuation_date' => $result->superannuation_date === null || $result->superannuation_date === '' ? '' : $result->superannuation_date,
            ];
        });

        return response()->json($data);
    }
    //getTotalListShowModalListAjax function end


    public function nominationtrainingAttendedStateUserList(Request $request)
    {
        //   $states=States::orderBy('state', 'ASC')->get();

        $loginStateId = auth()->user()->officeLocation->state_id;
        // Initialize $states variable
        $states = collect(); // Use a collection to handle cases where no records are returned

        if (auth()->user()->is_admin == 1 && $loginStateId == 44) {
            $states = States::where('status', 1)->orderBy('state', 'ASC')->get();
        } else {
            $states = States::where('status', 1)->where('id', '=', $loginStateId)->get();
        }

        $trackList = Track::where('status', 1)->orderBy('id', 'ASC')->get();
        return view('backend.training_report.training_nomination_attended_state_users_list', compact('states', 'trackList'));
    }

    public function nominationtrainingAttendedStateUserListAjax(Request $request)
    {
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $track = $request->track;
        $state = $request->state;
        // HQ Admin
        $state_wise_office_id_Arr = [];
        $state_user_id_Arr = [];
        if ($state != null) {
            $state_wise_office_id_Arr = DB::table('locations')->whereIn('state_id', $request->state)->pluck('id');
            $state_user_id_Arr = DB::table('user_details')->whereIn('user_details.office_id', $state_wise_office_id_Arr)->pluck('user_id');
        }

        $datas = DB::table('digital_user_details')
            ->select(
                'digital_user_details.state',
                'digital_user_details.empcode',
                DB::raw("CONCAT(digital_user_details.emp_title, ' ', digital_user_details.fullname) AS user_name"),
                'digital_user_details.email',
                'digital_user_details.designation',
                'digital_user_details.place_of_posting',
                'users.id as users_id'
            )
            ->join('users', 'users.emp_code', '=', 'digital_user_details.empcode')
            ->where(function ($query) use ($state_user_id_Arr) {
                if (count($state_user_id_Arr) > 0) {
                    $query->whereIn('users.id', $state_user_id_Arr);
                }
            })
            ->where('digital_user_details.active', 1)
            ->orderBy('digital_user_details.state')
            ->orderBy('digital_user_details.empcode')
            ->groupBy('digital_user_details.empcode')
            ->get();



        if ($request->ajax()) {
            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('title', function ($datas) use ($from_date, $to_date, $track) {
                    $attendances = DB::table('attendances')
                        ->join('crttrainings', 'crttrainings.id', '=', 'attendances.training_id')
                        ->join('attendances_history', 'attendances_history.attendance_id', '=', 'attendances.id')
                        ->select('attendances.training_id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                        ->where('crttrainings.status', '1')
                        ->where(function ($query) use ($from_date, $to_date) {
                            if ($from_date != '' && $to_date != '') {
                                $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                                    ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
                            }
                        })
                        ->where(function ($query) use ($track) {
                            if ($track != null) {
                                $query->whereIn('crttrainings.track_id', $track);
                            }
                        })
                        ->where('attendances_history.present', '=', '1')
                        ->where('attendances_history.user_id', '=', $datas->users_id)
                        ->groupBy('attendances.training_id')
                        ->get();

                    $attendancesdata = view('backend.training_report.datatable.attendent')
                        ->with(['traininguser' => $attendances])
                        ->render();
                    return $attendancesdata; // Remove trailing <br>

                })
                ->addColumn('titleNomination', function ($datas) use ($from_date, $to_date, $track) {
                    $traininguser_id = DB::table('attendances_history')
                        ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
                        ->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
                        ->where('attendances_history.user_id', '=', $datas->users_id)
                        ->where('attendances_history.present', '=', '1')
                        ->groupBy('attendances.training_id')
                        ->pluck('crttrainings.id')->toArray();

                    $nomination = DB::table('tab_training_status')
                        ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
                        ->select('crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date')
                        ->where('tab_training_status.role_id', 2)->where('tab_training_status.status', 1)->where('tab_training_status.user_id', $datas->users_id)
                        ->where('crttrainings.status', '1')
                        ->where(function ($query) use ($from_date, $to_date) {
                            if ($from_date != '' && $to_date != '') {
                                $query->whereBetween(DB::raw("DATE_FORMAT(crttrainings.start_date, '%Y-%m-%d')"), [$from_date, $to_date])
                                    ->orWhereBetween(DB::raw("DATE_FORMAT(crttrainings.end_date, '%Y-%m-%d')"), [$from_date, $to_date]);
                            }
                        })
                        ->where(function ($query) use ($track) {
                            if ($track != null) {
                                $query->whereIn('crttrainings.track_id', $track);
                            }
                        })
                        ->whereNotIn('tab_training_status.crt_id', $traininguser_id)
                        ->get();

                    $nominationdata = view('backend.training_report.datatable.nomination')
                        ->with(['traininguser' => $nomination])
                        ->render();

                    return $nominationdata; // Remove trailing <br>
                })

                ->addColumn('empcode', function ($datas) {
                    return $datas->empcode;
                })
                ->addColumn('state', function ($datas) {
                    return $datas->state;
                })
                ->addColumn('fullname', function ($datas) {
                    return $datas->user_name;
                })
                ->addColumn('place_of_posting', function ($datas) {
                    $place_of_posting = wordwrap($datas->place_of_posting, 35, "<br>\n");
                    return $place_of_posting;
                })

                ->rawColumns(['title', 'place_of_posting', 'titleNomination'])
                ->make();
        }
    }

    public function nomination_status_visibility()
    {

        return view('backend.nomination_status.nomination_status_visibility');
    }

    public function approved_training_visibility_ajax(Request $request)
    {
        $emp_code = auth()->user()->emp_code;
        $sioemp_codeId = DB::table('emp_user_function')
            ->where('empcode', $emp_code)
            ->where('function_as_id', '6')
            ->value('empcode');

        $loginStateId = DB::table('users')->select('locations.state_id')->join('user_details', 'user_details.user_id', '=', 'users.id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('emp_code', $sioemp_codeId)->first();

        $samereportinuserid = DB::table('user_details')->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('locations.state_id', $loginStateId->state_id)->pluck('user_id');
        $currentdate  = date('Y-m-d');

        $approvals = DB::table('tab_training_status')
            ->join('crttrainings', 'crttrainings.id', '=', 'tab_training_status.crt_id')
            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
            ->join('users', 'users.id', '=', 'tab_training_status.user_id')
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS emp_name"), 'users.emp_code', 'categories.name as trainingcategory', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.title as title', 'crttrainings.description as description', 'venues.address', 'crttrainings.training_for', 'crttrainings.id AS crtId', 'designations.designation as dname', 'crttrainings.mode_of_training', 'crttrainings.lastnominne', 'tab_training_status.role_id', 'tab_training_status.status')
            ->where('crttrainings.status', 1)
            ->where('crttrainings.nomination_required', '1')
            ->whereDate('crttrainings.start_date', '>=', $currentdate)
            ->whereIn('tab_training_status.user_id', $samereportinuserid)
            ->orderBy('crttrainings.lastnominne', 'desc')->groupBy('crttrainings.id', 'tab_training_status.user_id')->get();

        if ($request->ajax()) {
            return DataTables::of($approvals)
                ->addIndexColumn()
                ->addColumn('date_of_nomination', function ($q) {
                    return date('d-m-Y', strtotime($q->lastnominne));
                })
                ->addColumn('duration', function ($q) {
                    return date('d-m-Y', strtotime($q->start_date)) . ' to ' . date('d-m-Y', strtotime($q->end_date));
                })
                ->addColumn('nomination', function ($q) use ($request) {
                    if ($q->status == 1) {
                        $status = "Approved";
                    } elseif ($q->status == 2) {
                        $status = "Waitlisted";
                    } elseif ($q->status == 4) {
                        $status = "Pending";
                    } elseif ($q->status == 5) {
                        $status = "Withdrawn";
                    } elseif ($q->status == 6) {
                        $status = "Move to Related Training";
                    } else {
                        $status = "Pending";
                    }

                    if ($q->role_id == 4) {
                        $role_name = "Reporting Officer";
                    } elseif ($q->role_id == 3) {
                        $role_name = "State Training Coordinator";
                    } else {
                        $role_name = "NIC HQ Training Coordinator";
                    }
                    $view = '<button class="btn btn-xs btn-info mb-1">' . $status . ' (' . $role_name . ')</button> ';

                    return $view;
                })
                ->rawColumns(['nomination'])
                ->make();
        }
    }


    public function othertrainings_list()
    {
        $currentdate  = date('Y-m-d');
        $totaltrainings = DB::table('crttrainings')->select('crttrainings.id', 'crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'venues.address')
            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
            ->whereDate('crttrainings.start_date', '>', $currentdate)->where('crttrainings.status', 1)->where('crttrainings.event_type', 1)
            ->orderBy('crttrainings.start_date', 'ASC')->get();

        return view('backend.training_report.othertrainings', compact('totaltrainings'));
    }

    public function othertrainingDateListAjaxOld(Request $request)
    {

        $results = DB::table('tab_other_training')
            ->join('tab_other_training_project', 'tab_other_training_project.othertraining_id', '=', 'tab_other_training.id')
            ->join('users', 'users.id', '=', 'tab_other_training.user_id')
            ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
            ->select(
                'users.emp_code',
                DB::raw("CONCAT(users.first_name, ' ', users.last_name) as full_name"),
                'users.email',
                DB::raw("DATE_FORMAT(digital_user_details.superannuation_date, '%d-%m-%Y') as superannuation_date"),
                'digital_user_details.designation',
                'digital_user_details.state',
                'tab_other_training_project.project_title',
                'tab_other_training_project.responsibilitytype',
                'tab_other_training_project.briefly_describe'
            )
            ->where('tab_other_training.training_id', $request->trainingId)
            ->orderBy('tab_other_training.user_id')
            ->get();
        if ($request->ajax()) {
            return DataTables::of($results)
                ->addIndexColumn()
                ->rawColumns(['nomination'])
                ->make();
        }
    }
    /////  get data 15 year or 15 year less then not consider within 2year
    public function othertrainingDateListAjax(Request $request)
    {
        $today = Carbon::today();
        $twoYearCutoff = $today->copy()->addYears(2);
        $fifteenYearCutoff = $today->copy()->addYears(15);

$today = Carbon::today()->format('Y-m-d');

$results = DB::table('tab_other_training')
    ->join('tab_other_training_project', 'tab_other_training_project.othertraining_id', '=', 'tab_other_training.id')
    ->join('users', 'users.id', '=', 'tab_other_training.user_id')
    ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
    ->join('tab_training_status', 'tab_training_status.crt_id', '=', 'tab_other_training.training_id')
    ->select(
        'users.emp_code',
        DB::raw("CONCAT(users.first_name, ' ', users.last_name) as full_name"),
        'users.email',
        'digital_user_details.superannuation_date',
        DB::raw("DATE_FORMAT(digital_user_details.superannuation_date, '%d-%m-%Y') as superannuation_date_formatted"),
        'digital_user_details.designation',
        'digital_user_details.state',
        DB::raw("DATE_FORMAT(digital_user_details.designation_from, '%d-%m-%Y') as designation_from"),
        'tab_other_training_project.project_title',
        'tab_other_training_project.responsibilitytype',
        'tab_other_training_project.briefly_describe',
        // ✅ Calculate years left
        DB::raw("TIMESTAMPDIFF(YEAR, '{$today}', digital_user_details.superannuation_date) as years_left"),
        // ✅ Group label
        DB::raw("CASE 
            WHEN digital_user_details.superannuation_date >= '{$fifteenYearCutoff->format('Y-m-d')}' 
            THEN 'Above 15 Years' 
            ELSE 'Below 15 Years' 
         END as superannuation_group")
    )
    ->where('tab_other_training.training_id', $request->trainingId)
    ->where('tab_training_status.crt_id', $request->trainingId)
    ->where('tab_training_status.status','=',3)
    ->where('tab_training_status.role_id','=',2)
    ->whereDate('digital_user_details.superannuation_date', '>=', $twoYearCutoff)
    ->groupBy(
        'users.emp_code',
        // 'users.first_name',
        // 'users.last_name',
        // 'users.email',
        // 'digital_user_details.superannuation_date',
        // 'digital_user_details.designation',
        // 'digital_user_details.state',
        // 'digital_user_details.designation_from',
        // 'tab_other_training_project.project_title',
        // 'tab_other_training_project.responsibilitytype',
        // 'tab_other_training_project.briefly_describe'
    )
    ->distinct()
    ->orderBy('superannuation_group', 'desc') // "Above 15 Years" first
    ->orderBy('digital_user_details.superannuation_date', 'asc') // then sort by date
    ->get();


        // $results = DB::table('tab_other_training')
        //     ->join('tab_other_training_project', 'tab_other_training_project.othertraining_id', '=', 'tab_other_training.id')
        //     ->join('users', 'users.id', '=', 'tab_other_training.user_id')
        //     ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
        //     ->join('tab_training_status','tab_training_status.crt_id','=','tab_other_training.training_id')
        //     ->select(
        //         'users.emp_code',
        //         DB::raw("CONCAT(users.first_name, ' ', users.last_name) as full_name"),
        //         'users.email',
        //         'digital_user_details.superannuation_date',
        //         DB::raw("DATE_FORMAT(digital_user_details.superannuation_date, '%d-%m-%Y') as superannuation_date_formatted"),
        //         'digital_user_details.designation',
        //         'digital_user_details.state',
        //         DB::raw("DATE_FORMAT(digital_user_details.designation_from, '%d-%m-%Y') as designation_from"),
        //         'tab_other_training_project.project_title',
        //         'tab_other_training_project.responsibilitytype',
        //         'tab_other_training_project.briefly_describe',
        //         DB::raw("CASE 
        //             WHEN digital_user_details.superannuation_date >= '{$fifteenYearCutoff->format('Y-m-d')}' 
        //             THEN 'Above 15 Years' 
        //             ELSE 'Below 15 Years' 
        //          END as superannuation_group")
        //     )
        //     ->where('tab_other_training.training_id', $request->trainingId)
        //     ->where('tab_training_status.status',3)
        //     ->where('tab_training_status.role_id',2)
        //     ->whereDate('digital_user_details.superannuation_date', '>=', $twoYearCutoff) // exclude < 2 years left
        //     ->orderBy('superannuation_group', 'desc') // show "Above 15 Years" first
        //     ->orderBy('digital_user_details.superannuation_date', 'asc') // sort by date
        //     ->groupBy('users.emp_code')
        //     ->get();

        if ($request->ajax()) {
            return DataTables::of($results)
                ->addIndexColumn()
                ->editColumn('superannuation_date', function ($row) {
                    return $row->superannuation_date_formatted;
                })
                ->rawColumns(['nomination'])
                ->make();
        }
    }
}
