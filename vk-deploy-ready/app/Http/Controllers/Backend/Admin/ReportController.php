<?php
namespace App\Http\Controllers\Backend\Admin;
use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Models\Userdetail;
use App\Models\Bundle;
use App\Models\States;
use Carbon\Carbon;
use App\Models\Location;
use DB;
use Mail;
use Redirect;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Input;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Route;
use App\Models\Course;
use App\Models\IGOTuser;
/**
 * Class DashboardController.
 */
class ReportController extends Controller
{
    public function courseFilter($userid, $years, $trackid)
    {
        $courses_list = DB::table('certificates')
            ->join('courses', 'courses.id', '=', 'certificates.course_id')
            ->select('courses.title')
            ->where('courses.track_id', $trackid)
            ->where('certificates.user_id', '=', $userid)
            ->whereYear('certificates.created_at', $years)
            ->get();
        return json_encode($courses_list);
    }
    public function topFivePerformerStateWise()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $currentyear = Carbon::now()->format('Y');
        $state = DB::table('states')->where('status', '1')->orderBy('state', 'asc')->get();
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($state as $key => $value) {
            $data = $admin_model->topFive($value->id, $currentyear);
            $trArr['state'] = $value->state;
            foreach ($data as  $values) {
                $trArr['empcode'] = $values->emp_code;
                $trArr['empname'] = $values->employee_name;
                $trArr['email'] = $values->email;
                $trArr['designation'] = $values->designation;
                $trArr['hod_name'] = $admin_model->hod($values->hog_id);
                $trArr['course_count'] = $values->course_count;
                $trainingArr[$cnt] = (object) $trArr;
                $cnt++;
            }
        }
        $toptenperformer = collect($trainingArr);
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        // $yearData = DB::table('years')->where('department_id', $departmentid)->where('status','1')->pluck('year', 'id');
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'DESC')->pluck('year', 'id');
        return view('backend.reports.top-five-performer-state-wise', compact('toptenperformer', 'year', 'yearData'));
    }
    public function topFivePerformerStateWises(Request $request)
    {
        $year = $request->input('year_id');
        $state = DB::table('states')->where('status', '1')->orderBy('state', 'asc')->get();
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($state as $key => $value) {
            $data = $admin_model->topFiveStatewise($value->id, $year);
            $trArr['state'] = $value->state;
            foreach ($data as  $values) {
                $trArr['userid'] = $values->userid;
                $trArr['years'] = $year;
                $trArr['empcode'] = $values->emp_code;
                $trArr['empname'] = $values->employee_name;
                $trArr['email'] = $values->email;
                $trArr['designation'] = $values->designation;
                $trArr['hod_name'] = $admin_model->hod($values->hog_id);
                $trArr['course_count'] = $values->course_count;
                $trainingArr[$cnt] = (object) $trArr;
                $cnt++;
            }
        }
        $toptenperformer = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($toptenperformer)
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
            ->addColumn('tdp', function ($q) use ($has_publish, $has_unpublish, $request) {
                $admin_models = new Userdetail();
                return '<a href="#" data-toggle="modal" data-element="' . $q->userid . '" data-element2="' . $q->years . '" data-element3="1" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" style="color:blue">' . $admin_models->topfiveTDPstatewise($q->years, $q->userid) . '</a>';
            })
            ->addColumn('mdp', function ($q) use ($has_publish, $has_unpublish, $request) {
                $admin_models = new Userdetail();
                return '<a href="#" data-toggle="modal" data-element="' . $q->userid . '" data-element2="' . $q->years . '" data-element3="2" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" style="color:blue">' . $admin_models->topfiveMDPstatewise($q->years, $q->userid) . '</a>';
            })
            ->rawColumns(['actions', 'image', 'tdp', 'mdp'])
            ->make();
    }
    public function statewiseSummery()
    {
        $currentyear = Carbon::now()->format('Y');
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $state = DB::table('states')->where('status', '1')->orderBy('state', 'asc')->get();
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($state as $key => $value) {
            $trArr['state'] = $value->state;
            $trArr['totaluser'] = $admin_model->totalUserStateWise($value->id);
            $trArr['totalenrolluser'] = $admin_model->totalUserEnrollStateWise($value->id, $currentyear);
            $trArr['totalcompuser'] = $admin_model->totalUserCompStateWise($value->id, $currentyear);
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $toptenperformer = collect($trainingArr);
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'DESC')->pluck('year', 'id');
        return view('backend.reports.state-summery', compact('toptenperformer', 'year', 'yearData'));
    }
    public function statewiseSummerys(Request $request)
    {
        $year = $request->input('year_id');
        $state = DB::table('states')->where('status', '1')->orderBy('state', 'asc')->get();
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($state as $key => $value) {
            $trArr['state'] = $value->state;
            $trArr['totaluser'] = $admin_model->totalUserStateWise($value->id);
            $trArr['totalenrolluser'] = $admin_model->totalUserEnrollStateWise($value->id, $year);
            $trArr['totalcompuser'] = $admin_model->totalUserCompStateWise($value->id, $year);
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $statesummery = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($statesummery)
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
    public function courseCompletion(Request $request)
    {
        $yearval = $request->input('year');
        if ($yearval != "") {
            $year = $yearval;
        } else {
            $year = Carbon::now()->format('Y');
        }
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        $rangewise = DB::select('select b.state,count(case when b.designation= "Scientific/Technical Assistant A" then 1 else null end) ST_A_count,
            count(case when b.designation= "Scientific/Technical Assistant A"and b.no_of_ots_courses_completed=1 then 1 else null end) ST_A_one_course,
            count(case when b.designation= "Scientific/Technical Assistant A" and b.no_of_ots_courses_completed>=2 and b.no_of_ots_courses_completed<=5 then 1 else null end) ST_A_2_5,
            count(case when b.designation= "Scientific/Technical Assistant A"and b.no_of_ots_courses_completed>=6 and b.no_of_ots_courses_completed<=8 then 1 else null end) ST_A_6_8,
            count(case when b.designation= "Scientific/Technical Assistant A" and b.no_of_ots_courses_completed>8 then 1 else null end) ST_A_more_8,
            count(case when b.designation= "Scientific/Technical Assistant-B" then 1 else null end) ST_B_count,
            count(case when b.designation= "Scientific/Technical Assistant-B" and b.no_of_ots_courses_completed=1 then 1 else null end) ST_B_one_course,
            count(case when b.designation= "Scientific/Technical Assistant-B" and b.no_of_ots_courses_completed>=2 and b.no_of_ots_courses_completed<=5 then 1 else null end) ST_B_2_5,
            count(case when b.designation= "Scientific/Technical Assistant-B" and b.no_of_ots_courses_completed>=6 and b.no_of_ots_courses_completed<=8 then 1 else null end) ST_B_6_8,
            count(case when b.designation= "Scientific/Technical Assistant-B" and b.no_of_ots_courses_completed>8 then 1 else null end) ST_B_more_8,
            count(case when b.designation= "Scientific Officer/Engineer-SB" then 1 else null end) sci_SB_count,
            count(case when b.designation= "Scientific Officer/Engineer-SB" and b.no_of_ots_courses_completed=1 then 1 else null end) sci_SB_one_course,
            count(case when b.designation= "Scientific Officer/Engineer-SB" and b.no_of_ots_courses_completed>=2 and b.no_of_ots_courses_completed<=5 then 1 else null end) sci_SB_2_5,
            count(case when b.designation= "Scientific Officer/Engineer-SB" and b.no_of_ots_courses_completed>=6 and b.no_of_ots_courses_completed<=8 then 1 else null end) sci_SB_6_8,
            count(case when b.designation= "Scientific Officer/Engineer-SB" and b.no_of_ots_courses_completed>8 then 1 else null end) sci_SB_more_8,
            count(case when b.designation= "Scientist-B" then 1 else null end) sci_B_count,
            count(case when b.designation= "Scientist-B" and b.no_of_ots_courses_completed=1 then 1 else null end) sci_B_one_course,
            count(case when b.designation= "Scientist-B" and b.no_of_ots_courses_completed>=2 and b.no_of_ots_courses_completed<=5 then 1 else null end) sci_B_2_5,
            count(case when b.designation= "Scientist-B" and b.no_of_ots_courses_completed>=6 and b.no_of_ots_courses_completed<=8 then 1 else null end) sci_B_6_8,
            count(case when b.designation= "Scientist-B" and b.no_of_ots_courses_completed>8 then 1 else null end) sci_B_more_8,
            count(case when b.designation= "Scientist-C" then 1 else null end) sci_C_count,
            count(case when b.designation= "Scientist-C" and b.no_of_ots_courses_completed=1 then 1 else null end) sci_C_one_course,
            count(case when b.designation= "Scientist-C" and b.no_of_ots_courses_completed>=2 and b.no_of_ots_courses_completed<=5 then 1 else null end) sci_C_2_5,
            count(case when b.designation= "Scientist-C" and b.no_of_ots_courses_completed>=6 and b.no_of_ots_courses_completed<=8 then 1 else null end) sci_C_6_8,
            count(case when b.designation= "Scientist-C" and b.no_of_ots_courses_completed>8 then 1 else null end) sci_C_more_8,
            count(case when b.designation= "Scientist-D" then 1 else null end) sci_D_count,
            count(case when b.designation= "Scientist-D" and b.no_of_ots_courses_completed=1 then 1 else null end) sci_D_one_course,
            count(case when b.designation= "Scientist-D" and b.no_of_ots_courses_completed>=2 and b.no_of_ots_courses_completed<=5 then 1 else null end) sci_D_2_5,
            count(case when b.designation= "Scientist-D" and b.no_of_ots_courses_completed>=6 and b.no_of_ots_courses_completed<=8 then 1 else null end) sci_D_6_8,
            count(case when b.designation= "Scientist-D" and b.no_of_ots_courses_completed>8 then 1 else null end) sci_D_more_8,
            count(case when b.designation= "Scientist-E" then 1 else null end) sci_E_count,
            count(case when b.designation= "Scientist-E" and b.no_of_ots_courses_completed=1 then 1 else null end) sci_E_one_course,
            count(case when b.designation= "Scientist-E" and b.no_of_ots_courses_completed>=2 and b.no_of_ots_courses_completed<=5 then 1 else null end) sci_E_2_5,
            count(case when b.designation= "Scientist-E" and b.no_of_ots_courses_completed>=6 and b.no_of_ots_courses_completed<=8 then 1 else null end) sci_E_6_8,
            count(case when b.designation= "Scientist-E" and b.no_of_ots_courses_completed>8 then 1 else null end) sci_E_more_8,
            count(case when b.designation= "Scientist-F" then 1 else null end) sci_F_count,
            count(case when b.designation= "Scientist-F" and b.no_of_ots_courses_completed=1 then 1 else null end) sci_F_one_course,
            count(case when b.designation= "Scientist-F" and b.no_of_ots_courses_completed>=2 and b.no_of_ots_courses_completed<=5 then 1 else null end) sci_F_2_5,
            count(case when b.designation= "Scientist-F" and b.no_of_ots_courses_completed>=6 and b.no_of_ots_courses_completed<=8 then 1 else null end) sci_F_6_8,
            count(case when b.designation= "Scientist-F" and b.no_of_ots_courses_completed>8 then 1 else null end) sci_F_more_8
            from
            (SELECT u.id as userid,u.empcode as empid,u.fullname
            as name,u.designation as designation,u.email,u.state as state,a.cc_count as no_of_ots_courses_completed
            FROM digital_user_details u
            left join
             (select cc.user_id userid, COUNT(cc.`course_id`) as cc_count from `certificates` cc
            inner join courses c on c.id=cc.`course_id`
            INNER JOIN categories cm ON cm.id = c.category_id
            WHERE cc.`status`=1 and c.track_id=' . $track_id . ' and year(cc.`created_at`)=' . $year . ' group by cc.user_id) a
             on a.userid=u.id
             where  u.designation IN ("Scientific/Technical Assistant A","Scientific/Technical Assistant-B","Scientific Officer/Engineer-Sb","Scientist-B","Scientist-C","Scientist-D","Scientist-E","Scientist-F")) b
            group by b.state');
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->pluck('year', 'id');
        return view('backend.reports.range-wise', compact('rangewise', 'year', 'yearData'));
    }
    public function hogWise()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $currentyear = Carbon::now()->format('Y');
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        // $all_empcode = DB::select('SELECT CONCAT(u.first_name," ",u.last_name) AS employee_name,u.emp_code,ud.user_id FROM `user_details` ud inner join users u on u.id= ud.user_id where ud.hog_id=u.emp_code and ud.hod_id=u.emp_code and u.active=1  order by first_name asc');
        // manish ranjan 22062021
        //DB::enableQueryLog();
        $all_empcode = DB::select('SELECT CONCAT(u.first_name," ",u.last_name) AS employee_name,u.emp_code,ud.user_id,s.state FROM `user_details` ud inner join users u on u.id= ud.user_id inner join locations l on l.id=ud.office_id inner join states s on s.id=l.state_id  where ud.hog_id=u.emp_code and ud.hod_id=u.emp_code and u.active=1  order by first_name asc');
        // dd(DB::getQueryLog());
        $trainingArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($all_empcode as $key => $value) {
            $trArr['empcode'] = $value->emp_code;
            $trArr['hogname'] = $value->employee_name;
            $trArr['noofuser'] = $admin_model->hogreporting($value->emp_code);
            $trArr['course'] = $admin_model->hogempcourse($value->emp_code, $currentyear);
            $trArr['state'] = $value->state;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $hogdata = collect($trainingArr);
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        // $yearData = DB::table('years')->where('department_id', $departmentid)->where('status','1')->pluck('year', 'id');
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'DESC')->pluck('year', 'id');
        return view('backend.reports.hog-report', compact('hogdata', 'year', 'yearData'));
    }
    public function hogWises(Request $request)
    {
        $year = $request->input('year_id');
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $currentyear = Carbon::now()->format('Y');
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        $all_empcode = DB::select('SELECT CONCAT(u.first_name," ",u.last_name) AS employee_name,u.emp_code,ud.user_id,s.state FROM `user_details` ud inner join users u on u.id= ud.user_id inner join locations l on l.id=ud.office_id inner join states s on s.id=l.state_id  where ud.hog_id=u.emp_code and ud.hod_id=u.emp_code and u.active=1 order by first_name asc');
        $trainingArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($all_empcode as $key => $value) {
            $trArr['empcode'] = $value->emp_code;
            $trArr['hogname'] = $value->employee_name;
            $trArr['noofuser'] = $admin_model->hogreporting($value->emp_code);
            $trArr['course'] = $admin_model->hogempcourse($value->emp_code, $year);
            $trArr['state'] = $value->state;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $hogdata = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($hogdata)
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
    public function hogWiseReport()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $statecount = User::join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('active', '=', 1)
            ->where('locations.parent_office_id', '!=', 0)
            ->where('users.id', auth()->user()->id)
            ->get();
        $currentyear = Carbon::now()->format('Y');
        if (count($statecount) > 0) {
            $stateid = $statecount[0]->state_id;
            $hog_list = DB::select('SELECT CONCAT(u.first_name," ",u.last_name) AS employee_name,u.emp_code,ud.user_id FROM `user_details` ud
                        inner join users u on u.id= ud.user_id
                        inner join locations l on l.id= ud.office_id
                        where ud.hog_id=u.emp_code and ud.hod_id=u.emp_code and l.state_id=' . $stateid . ' and u.active=1  order by first_name asc');
        } else {
            $hog_list = DB::select('SELECT CONCAT(u.first_name," ",u.last_name) AS employee_name,u.emp_code,ud.user_id FROM `user_details` ud inner join users u on u.id= ud.user_id where ud.hog_id=u.emp_code and ud.hod_id=u.emp_code and u.active=1 order by first_name asc');
        }
        $trainingArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($hog_list as $key => $value) {
            $data = $admin_model->hodlist($value->emp_code);
            $trArr['hogempcode'] = $value->employee_name . "(" . $value->emp_code . ")";
            foreach ($data as $key => $values) {
                $trArr['hodname'] = $values->hod_name . "(" . $values->hodempcode . ")";
                $repdata = $admin_model->hodreplist($values->hodempcode);
                foreach ($repdata as $key => $rep) {
                    $trArr['empname'] = $rep->emp_name;
                    $trArr['empcode'] = $rep->empcode;
                    $trArr['empdesi'] = $rep->designation;
                    $trArr['placeofposting'] = $rep->placeofposting;
                    $allocated = $admin_model->mandatorycourse($rep->empcode);
                    $trArr['mandatorycourse'] = $allocated[0];
                    $trArr['mandatoryenroll'] = $admin_model->desigwiseenroll($rep->empid, $rep->designation);
                    $trArr['mandatorycomp'] = $admin_model->desigwisecompleted($rep->empid, $rep->designation);
                    /*$trArr['asperworkcourse'] = $allocated[1];
	            	$trArr['asperworkenroll'] = "";
	            	$trArr['asperworkcomp'] = "";
	            	$trArr['othercourseenroll'] = "";
	            	$trArr['othercoursecomp'] = "";*/
                    $trainingArr[$cnt] = (object) $trArr;
                    $cnt++;
                }
            }
            $hogdata = collect($trainingArr);
        }
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->pluck('year', 'id');
        return view('backend.reports.hog-wise-report', compact('hog_list', 'year', 'yearData'));
    }
    public function hogWiseReports(Request $request)
    {
        $year = $request->input('year_id');
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $statecount = User::join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('active', '=', 1)
            ->where('locations.parent_office_id', '!=', 0)
            ->where('users.id', auth()->user()->id)
            ->get();
        $currentyear = Carbon::now()->format('Y');
        if (count($statecount) > 0) {
            $stateid = $statecount[0]->state_id;
            $hog_list = DB::select('SELECT CONCAT(u.first_name," ",u.last_name) AS employee_name,u.emp_code,ud.user_id FROM `user_details` ud
                        inner join users u on u.id= ud.user_id
                        inner join locations l on l.id= ud.office_id
                        where ud.hog_id=u.emp_code and ud.hod_id=u.emp_code and l.state_id=' . $stateid . ' and u.active=1  order by first_name asc');
        } else {
            $hog_list = DB::select('SELECT CONCAT(u.first_name," ",u.last_name) AS employee_name,u.emp_code,ud.user_id FROM `user_details` ud inner join users u on u.id= ud.user_id where ud.hog_id=u.emp_code and ud.hod_id=u.emp_code and u.active=1  order by first_name asc');
        }
        $trainingArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($hog_list as $key => $value) {
            $data = $admin_model->hodlist($value->emp_code);
            $trArr['hogempcode'] = $value->employee_name . "(" . $value->emp_code . ")";
            foreach ($data as $key => $values) {
                $trArr['hodname'] = $values->hod_name . "(" . $values->hodempcode . ")";
                $repdata = $admin_model->hodreplist($values->hodempcode);
                foreach ($repdata as $key => $rep) {
                    $trArr['empname'] = $rep->emp_name;
                    $trArr['empcode'] = $rep->empcode;
                    $trArr['empdesi'] = $rep->designation;
                    $trArr['placeofposting'] = $rep->placeofposting;
                    $allocated = $admin_model->mandatorycourse($rep->empcode);
                    $trArr['mandatorycourse'] = $allocated[0];
                    $trArr['mandatoryenroll'] = $admin_model->desigwiseenroll($rep->empid, $rep->designation);
                    $trArr['mandatorycomp'] = $admin_model->desigwisecompleted($rep->empid, $rep->designation);
                    /*$trArr['asperworkcourse'] = $allocated[1];
                    $trArr['asperworkenroll'] = "";
                    $trArr['asperworkcomp'] = "";
                    $trArr['othercourseenroll'] = "";
                    $trArr['othercoursecomp'] = "";*/
                    $trainingArr[$cnt] = (object) $trArr;
                    $cnt++;
                }
            }
            $hogdata = collect($trainingArr);
        }
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($hogdata)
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
    public function mdpReport()
    {
        $statecount = User::join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->where('active', '=', 1)
            ->where('locations.parent_office_id', '!=', 0)
            ->where('users.id', auth()->user()->id)
            ->get();
        $userModel =  new Userdetail;
        if (count($statecount) > 0) {
            $stateid = $statecount[0]->state_id;
            $getUserCourseStatus = $userModel->getUserCourseCompletionState($stateid);
        } else {
            $getUserCourseStatus = $userModel->getUserCourseCompletion();
        }
        return view('backend.reports.report', ['getUserCourseStatus' => $getUserCourseStatus]);
    }
    public function mdpSendReport()
    {
        $statesio = DB::select('select s.state,s.id as sid,CONCAT(u.first_name," ",u.last_name) as employee_name,u.emp_code emp_code,u.email,ud.user_id,l.state_id  from users u inner join user_details ud on u.id= ud.user_id
                    INNER join locations l on l.id= ud.office_id
                    inner join states s on s.id= l.state_id where emp_code in (SELECT distinct hogempcode FROM `digital_user_details`) and ud.designation_id in (1,2,3,4,5,6,7,8,9) and  s.state!="Delhi HQ" order by s.state');
        return view('backend.reports.mdp-send-report', compact('statesio'));
    }
    public function mdpSendReport2023Data()
    {
        $statesio = DB::select('select s.state,s.id as sid,CONCAT(u.first_name," ",u.last_name) as employee_name,u.emp_code emp_code,u.email,ud.user_id,l.state_id  from users u inner join user_details ud on u.id= ud.user_id
                    INNER join locations l on l.id= ud.office_id
                    inner join states s on s.id= l.state_id where emp_code in (SELECT distinct hogempcode FROM `digital_user_details`) and ud.designation_id in (1,2,3,4,5,6,7,8,9) and u.active = "1" and  s.state!="Delhi HQ" order by s.state');
        return view('backend.reports.mdp-send-report-2023', compact('statesio'));
    }
    public function mdpSendReport2024Data()
    {
        $statesio = DB::select('select s.state,s.id as sid,CONCAT(u.first_name," ",u.last_name) as employee_name,u.emp_code emp_code,u.email,ud.user_id,l.state_id  from users u inner join user_details ud on u.id= ud.user_id
                    INNER join locations l on l.id= ud.office_id
                    inner join states s on s.id= l.state_id where emp_code in (SELECT distinct hogempcode FROM `digital_user_details`) and ud.designation_id in (1,2,3,4,5,6,7,8,9) and u.active = "1" and  s.state!="Delhi HQ" order by s.state');
        return view('backend.reports.mdp-send-report-2024', compact('statesio'));
    }
    public function mdpSendReport2025Data()
    {
        $statesio = DB::select('select s.state,s.id as sid,CONCAT(u.first_name," ",u.last_name) as employee_name,u.emp_code emp_code,u.email,ud.user_id,l.state_id  from users u inner join user_details ud on u.id= ud.user_id
                    INNER join locations l on l.id= ud.office_id
                    inner join states s on s.id= l.state_id where emp_code in (SELECT distinct hogempcode FROM `digital_user_details`) and ud.designation_id in (1,2,3,4,5,6,7,8,9) and u.active = "1" and  s.state!="Delhi HQ" order by s.state');
        return view('backend.reports.mdp-send-report-2025', compact('statesio'));
    }
    public function stateData($userid, $stateid, $empcode)
    {
        $userChangeArr = array();
        //$scientistg =DB::select('SELECT GROUP_CONCAT(users.email) as email,users.emp_code as emp_code FROM users join `user_details` on users.id=user_details.user_id join locations on locations.id=user_details.office_id join designations on designations.id=user_details.designation_id WHERE locations.state_id='.$stateid.' and (designations.id=9 or users.id='.$userid.') and users.active=1');
        //  DB::enableQueryLog();
        $statesioemail = DB::select('SELECT dud.email
        FROM `digital_user_details` dud
        inner join users u on u.emp_code= dud.empcode
        inner join user_details ud on u.id= ud.user_id
        inner join locations l on l.id= ud.office_id
        inner join states s on s.id= l.state_id
        where dud.empcode=dud.hogempcode and dud.empcode=dud.hodempcode and s.state!="Delhi HQ" and u.active=1 and dud.designation in ("Scientific Officer/Engineer-SB","Scientific
Officer/Engineer-Sb","Scientific/Technical Assistant A","Scientific/Technical
Assistant-B","Scientist-B","Scientist-C","Scientist-D","Scientist-E","Scientist-F","Scientist-G") and l.state_id=' . $stateid . ' group by s.state  order by s.state asc');
        //dd(DB::getQuerylog());
        $stateuser = User::where('id', $userid)->select('email', 'emp_code')->get();
        $statename = DB::table('states')->where('id', $stateid)->first();
        $st = $statename->state;
        $admin_model = new Userdetail();
        $stateAdmindata = $admin_model->statevidyakoshAdmin($stateid);
        $statecordinator = $stateAdmindata->email;
        $statedata = array();
        foreach ($stateuser as $ids => $value) {
            $statedata[] = array(
                'sioemail' => $value->email,
                //'sioemail' => $scientistg[0]->email,
                'siosubject' => "Details of Vidyakosh TDP/MDP Courses pursuing/completed by NIC S&T Officers-Reg.",
                'siostate' => $st,
                'statecordinator' => $statecordinator,
                'stateid' => base64_encode($stateid),
                'stateuserid' => base64_encode($userid),
                'sioempcode' => $value->emp_code,
            );
        }
        $admin_model = new Userdetail();
        $data = $admin_model->stateuserlist($stateid, $userid, $empcode);
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            $usercoursedetails = $admin_model->usercoursedetails($value->user_id, $value->designation);
            //	if(count($usercoursedetails)>0){
            //	dump($value->user_id);
            //	}
            ////	else{
            //dump($value->emp_code,"fjhfhf");
            //	}
            //$tdptotalcompcurrentyrar= $admin_model->tdptotalcompcurrentyrar($value->user_id,$value->designation);
            //  $tdptotalcompcurrentyrar= $admin_model->tdptotalcompcurrentyrar($value->user_id,$value->designation);
            //  $mdptotalcompcurrentyrar= $admin_model->mdptotalcompcurrentyrar($value->user_id,$value->designation);
            $allocated = $admin_model->mdpallocated($value->designation);
            $tdpallocated = $admin_model->tdp_allocated($value->designation);
            $totalallocated = $allocated + $tdpallocated;
            //  $desigwisetdpcompleted = $admin_model->desigwisetdpcompleted($value->user_id,$value->designation);
            // $desigwisecompleted = $admin_model->desigwisecompleted($value->user_id,$value->designation);
            //   if($desigwisetdpcompleted==" " || $desigwisetdpcompleted==null){
            //                                    $desigwisetdpcompleted=0;
            //                                }
            // $totalcompleted=$desigwisetdpcompleted +$desigwisecompleted;
            //$desigwiseinprogress = $admin_model->mdpinprogress($value->user_id,$value->designation);
            //$desigwiseinchapterstudenttdp = $admin_model->tdp_inprogress($value->user_id,$value->designation);
            //  $desigwiseinprogresstdp = $desigwiseinchapterstudenttdp-$desigwisetdpcompleted;
            //   if($desigwiseinprogresstdp<0){
            //                                     $desigwiseinprogresstdp=0;
            //                                  }
            //  $totalprogress=$desigwiseinprogress +$desigwiseinprogresstdp;
            //  $othertdpcourses=$tdptotalcompcurrentyrar-$desigwisetdpcompleted;
            // $othermdpcourses=$mdptotalcompcurrentyrar-$desigwisecompleted;
            //  $totaltdpandmdp=$tdptotalcompcurrentyrar+$mdptotalcompcurrentyrar;
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->emp_code,
                'name' => $value->first_name . " " . $value->last_name,
                'emails'  => $value->email,
                'designation' => $value->designation,
                'allocated' => $allocated,
                'desigwisecompleted' => $usercoursedetails[0]->mdp_courses_compl,
                'desigwiseinprogress' => $usercoursedetails[0]->mdp_courses_progres,
                'tdpallocated' => $tdpallocated,
                'desigwisetdpcompleted' => $usercoursedetails[0]->tdp_mandatory_courses_compl + $usercoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl,
                'desigwiseinprogresstdp' => $usercoursedetails[0]->tdp_courses_progres,
                'totalallocated' => $totalallocated,
                'totalcompleted' => $usercoursedetails[0]->mdp_courses_compl + $usercoursedetails[0]->tdp_courses_compl,
                'totalprogress' => $usercoursedetails[0]->mdp_courses_progres + $usercoursedetails[0]->tdp_courses_progres,
                'othertdpcourses' => $usercoursedetails[0]->tdp_courses_compl - ($usercoursedetails[0]->tdp_mandatory_courses_compl + $usercoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl),
                'tdptotalcompcurrentyrar' =>  $usercoursedetails[0]->tdp_courses_compl,
                'othermdpcourses' => $usercoursedetails[0]->mdp_courses_compl - $usercoursedetails[0]->mdp_mandatory_courses_compl,
                'mdptotalcompcurrentyrar' => $usercoursedetails[0]->mdp_courses_compl,
                'totaltdpandmdp' => $usercoursedetails[0]->tdp_courses_compl + $usercoursedetails[0]->mdp_courses_compl,
            );
            $i++;
        }
        // $mdpallocatdesi= DB::table('yearwise_mandatory_course_count')
        //             ->join('designations', 'designations.id', '=', 'yearwise_mandatory_course_count.designation')
        //             ->where('track_id','2')->orderBy('yearwise_mandatory_course_count.designation','asc')->get();
        // $j="1";
        // $mdpstatedesidata = array();
        // foreach ($mdpallocatdesi as $ids => $value) {
        //     $mdpstatedesidata[$ids] = array(
        //         'srno' => $j,
        //         'designation' => $value->designation,
        //         'allocated' => $value->mandatory_course,
        //     );
        //     $j++;
        // }
        $userChangeArr['statedata'] = $statedata;
        $userChangeArr['state_user'] = $state_user;
        // $userChangeArr['mdp_state_desi'] = $mdpstatedesidata;
        return json_encode($userChangeArr);
    }
    public function mdpMailSend(Request $request)
    {
        $toemail = $request->input('email');
        $toemail = $toemail[0];
        $ccemail = $request->input('cc');
        $ccemail = $ccemail[0];
        $subject = $request->input('subject');
        $sioempcode = $request->input('sioempcode');
        $stateid = base64_decode($request->input('stateid'));
        $stateuserid = base64_decode($request->input('stateuserid'));
        $statenames = DB::table('states')->where('id', $stateid)->first();
        $statename = $statenames->state;
        $mdpallocatdesi = DB::table('yearwise_mandatory_course_count')
            ->join('designations', 'designations.id', '=', 'yearwise_mandatory_course_count.designation')
            ->where('track_id', '2')->orderBy('yearwise_mandatory_course_count.designation', 'asc')->get();
        $admin_model = new Userdetail();
        $data = $admin_model->stateuserlist($stateid, $stateuserid, $sioempcode);
        $data = array(
            'toemail' => explode(',', $toemail),
            'ccemail' => "hod-tdptrg@nic.in", //$headquarter_email,
            'ccemail2' => explode(',', $ccemail),
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $statename,
            'stateuser' => $data,
            'mdpallocated' => $mdpallocatdesi,
        );
        Mail::send('backend.email.sioreportemail', $data, function ($message) use ($data) {
            foreach ($data['toemail'] as $tomsg) {
                $message->to($tomsg);
            }
            foreach ($data['ccemail2'] as $ccmsg) {
                $message->cc($ccmsg);
            }
            $message->subject($data['subject']);
            $message->cc($data['ccemail']);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('sio_mail_history')->insert(['state_id' => $stateid]);
        return redirect()->back()->with('success', 'Mail Send to ' . $statename);
    }
    public function mdpSendHODEmpReport()
    {
        $hqhod = DB::select('SELECT u.empcode,CONCAT(u.emp_title," ",u.fullname) as fullname, u.email,u.`hogempcode` ,u.`hogname` , u.hog_email,designations.designation,designations.id as designationid,users.id as userid FROM `digital_user_details` as u
                    inner join `users` on `users`.`emp_code` = `u`.`empcode`
                    inner join `user_details` on `users`.`id` = `user_details`.`user_id`
                    inner join `locations` on `locations`.`id` = `user_details`.`office_id`
                    inner join `designations` on `designations`.`id` = `user_details`.`designation_id`
                    WHERE u.empcode=u.hodempcode AND u.empcode!=u.hogempcode and locations.parent_office_id=0 and users.active=1 and `designations`.`id` in (1,2,3,4,5,6,7,8,9) order by u.fullname ASC');
        return view('backend.reports.mdp-send-hod-report', compact('hqhod'));
    }
    public function mdpSendHODEmpReports2023()
    {
        $hqhod = DB::select('SELECT u.empcode,CONCAT(u.emp_title," ",u.fullname) as fullname, u.email,u.`hogempcode` ,u.`hogname` , u.hog_email,designations.designation,designations.id as designationid,users.id as userid FROM `digital_user_details` as u
                    inner join `users` on `users`.`emp_code` = `u`.`empcode`
                    inner join `user_details` on `users`.`id` = `user_details`.`user_id`
                    inner join `locations` on `locations`.`id` = `user_details`.`office_id`
                    inner join `designations` on `designations`.`id` = `user_details`.`designation_id`
                    WHERE u.empcode=u.hodempcode AND u.empcode!=u.hogempcode and locations.parent_office_id=0 and users.active=1 and `designations`.`id` in (1,2,3,4,5,6,7,8,9) order by u.fullname ASC');
        //$allyear = DB::table('mandatory_course_requirement')->select('year')->groupBy('year')->orderBy('year','desc')->get();
        return view('backend.reports.mdp-send-hod-report-2023', compact('hqhod'));
    }
    public function mdpSendHODEmpReports2024()
    {
        $hqhod = DB::select('SELECT u.empcode,CONCAT(u.emp_title," ",u.fullname) as fullname, u.email,u.`hogempcode` ,u.`hogname` , u.hog_email,designations.designation,designations.id as designationid,users.id as userid FROM `digital_user_details` as u
                    inner join `users` on `users`.`emp_code` = `u`.`empcode`
                    inner join `user_details` on `users`.`id` = `user_details`.`user_id`
                    inner join `locations` on `locations`.`id` = `user_details`.`office_id`
                    inner join `designations` on `designations`.`id` = `user_details`.`designation_id`
                    WHERE u.empcode=u.hodempcode AND u.empcode!=u.hogempcode and locations.parent_office_id=0 and users.active=1 and `designations`.`id` in (1,2,3,4,5,6,7,8,9) order by u.fullname ASC');
        //$allyear = DB::table('mandatory_course_requirement')->select('year')->groupBy('year')->orderBy('year','desc')->get();
        return view('backend.reports.mdp-send-hod-report-2024', compact('hqhod'));
    }
    public function mdpSendHODEmpReports2025()
    {
        $hqhod = DB::select('SELECT u.empcode,CONCAT(u.emp_title," ",u.fullname) as fullname, u.email,u.`hogempcode` ,u.`hogname` , u.hog_email,designations.designation,designations.id as designationid,users.id as userid FROM `digital_user_details` as u
                    inner join `users` on `users`.`emp_code` = `u`.`empcode`
                    inner join `user_details` on `users`.`id` = `user_details`.`user_id`
                    inner join `locations` on `locations`.`id` = `user_details`.`office_id`
                    inner join `designations` on `designations`.`id` = `user_details`.`designation_id`
                    WHERE u.empcode=u.hodempcode AND u.empcode!=u.hogempcode and locations.parent_office_id=0 and users.active=1 and `designations`.`id` in (1,2,3,4,5,6,7,8,9) order by u.fullname ASC');
        //$allyear = DB::table('mandatory_course_requirement')->select('year')->groupBy('year')->orderBy('year','desc')->get();
        return view('backend.reports.mdp-send-hod-report-2025', compact('hqhod'));
    }
    public function mdpHodMailSend(Request $request)
    {
        $toemail = $request->input('email');
        $ccemail = $request->input('cc');
        $subject = $request->input('subject');
        $hodempcode = base64_decode($request->input('hodempcode'));
        $studentdetail  = User::where('emp_code', $hodempcode)->first();
        $hodid =  $studentdetail->id;
        $hodname =  $studentdetail->first_name . " " . $studentdetail->last_name;
        $mdpallocatdesi = DB::table('yearwise_mandatory_course_count')
            ->join('designations', 'designations.id', '=', 'yearwise_mandatory_course_count.designation')
            ->where('track_id', '2')->orderBy('yearwise_mandatory_course_count.designation', 'asc')->get();
        $admin_model = new Userdetail();
        $data = $admin_model->reportinguser($hodempcode);
        if (count($data) > 0) {
            $data = array(
                'toemail' => $toemail,
                'ccemail' => $ccemail, //"hod-tdptrg@nic.in",//$headquarter_email,
                'ccemail3' => "vidya.kosh@nic.in",
                'ccemail4' => "hod-tdptrg@nic.in",
                'subject' => $subject,
                'statename' => "",
                'stateuser' => $data,
                'mdpallocated' => $mdpallocatdesi,
            );
            Mail::send('backend.email.hodreportemail', $data, function ($message) use ($data) {
                $message->to($data['toemail'])->subject($data['subject']);
                $message->cc($data['ccemail']);
                $message->cc($data['ccemail3']);
                $message->cc($data['ccemail4']);
                $message->from("vidya.kosh@nic.in");
            });
            DB::table('hod_mail_history')->insert(['hod_id' => $hodid]);
            return redirect()->back()->with('success', 'Mail Send to ' . $hodname);
        } else {
            return redirect()->back()->with('error', 'Hod reporting employees not available.');
        }
    }
    public function mdpSendHOGEmpReport()
    {
        $hqhog = DB::select('SELECT u.empcode,CONCAT(u.emp_title," ",u.fullname) as fullname, u.email,u.`hogempcode` ,u.`hogname` , u.hog_email,designations.designation,designations.id as designationid,users.id as userid FROM `digital_user_details` as u
                    inner join `users` on `users`.`emp_code` = `u`.`empcode`
                    inner join `user_details` on `users`.`id` = `user_details`.`user_id`
                    inner join `locations` on `locations`.`id` = `user_details`.`office_id`
                    inner join `designations` on `designations`.`id` = `user_details`.`designation_id`
                    WHERE (u.empcode=u.hodempcode or u.empcode!=u.hodempcode) AND u.empcode=u.hogempcode AND u.empcode!=176 and locations.parent_office_id=0 and users.active=1 and `designations`.`id` in (1,2,3,4,5,6,7,8,9) order by u.fullname ASC');
        return view('backend.reports.mdp-send-hog-report', compact('hqhog'));
    }
    public function hogReportingData($hogempcode, $designationid)
    {
        $userChangeArr = array();
        $stateuser = DB::table('digital_user_details')->where('empcode', $hogempcode)->get();
        $hogreporting = DB::select("SELECT GROUP_CONCAT(email) as email from digital_user_details where reporting_off_code=$hogempcode and  designation in
        ('Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F','Scientist-G')");
        $statedata = array();
        foreach ($stateuser as $ids => $value) {
            $statedata[] = array(
                'hodemail' => $value->email,
                'hodsubject' => "Details of Vidyakosh TDP/MDP Courses pursuing/completed by NIC S&T Officers-Reg.",
                'hogemail' => $value->hog_email,
                'hogempcode' => base64_encode($hogempcode),
                'designationid' => base64_encode($designationid),
                'hogrepemail' =>  $hogreporting[0]->email,
            );
        }
        $admin_model = new Userdetail();
        $data = $admin_model->hogreportinguser($hogempcode);
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            $usercoursedetails = $admin_model->usercoursedetails($value->userid, $value->designation);
            $allocated = $admin_model->mdpallocated($value->designation);
            $tdpallocated = $admin_model->tdp_allocated($value->designation);
            $totalallocated = $allocated + $tdpallocated;
            // $tdptotalcompcurrentyrar= $admin_model->tdptotalcompcurrentyrar($value->userid,$value->designation);
            // $mdptotalcompcurrentyrar= $admin_model->mdptotalcompcurrentyrar($value->userid,$value->designation);
            // $allocated = $admin_model->mdpallocated($value->designation);
            // $tdpallocated = $admin_model->tdp_allocated($value->designation);
            // $totalallocated=$allocated +$tdpallocated;
            // $desigwisetdpcompleted = $admin_model->desigwisetdpcompleted($value->userid,$value->designation);
            // $desigwisecompleted = $admin_model->desigwisecompleted($value->userid,$value->designation);
            // if($desigwisetdpcompleted==" " || $desigwisetdpcompleted==null){
            //                                     $desigwisetdpcompleted=0;
            //                                 }
            //  $totalcompleted=$desigwisetdpcompleted +$desigwisecompleted;
            // $desigwiseinprogress = $admin_model->mdpinprogress($value->userid,$value->designation);
            //  $desigwiseinchapterstudenttdp = $admin_model->tdp_inprogress($value->userid,$value->designation);
            // $desigwiseinprogresstdp = $desigwiseinchapterstudenttdp-$desigwisetdpcompleted;
            // if($desigwiseinprogresstdp<0){
            //                                     $desigwiseinprogresstdp=0;
            //                                  }
            // $totalprogress=$desigwiseinprogress +$desigwiseinprogresstdp;
            // $othertdpcourses=$tdptotalcompcurrentyrar-$desigwisetdpcompleted;
            // $othermdpcourses=$mdptotalcompcurrentyrar-$desigwisecompleted;
            // $totaltdpandmdp=$tdptotalcompcurrentyrar+$mdptotalcompcurrentyrar;
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->empcode,
                'name' => $value->fullname,
                'emails'  => $value->email,
                'designation' => $value->designation,
                'allocated' => $allocated,
                'desigwisecompleted' => $usercoursedetails[0]->mdp_courses_compl,
                'desigwiseinprogress' => $usercoursedetails[0]->mdp_courses_progres,
                'tdpallocated' => $tdpallocated,
                'desigwisetdpcompleted' => $usercoursedetails[0]->tdp_mandatory_courses_compl + $usercoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl,
                'desigwiseinprogresstdp' => $usercoursedetails[0]->tdp_courses_progres,
                'totalallocated' => $totalallocated,
                'totalcompleted' => $usercoursedetails[0]->mdp_courses_compl + $usercoursedetails[0]->tdp_courses_compl,
                'totalprogress' => $usercoursedetails[0]->mdp_courses_progres + $usercoursedetails[0]->tdp_courses_progres,
                'othertdpcourses' => $usercoursedetails[0]->tdp_courses_compl - ($usercoursedetails[0]->tdp_mandatory_courses_compl + $usercoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl),
                'tdptotalcompcurrentyrar' =>  $usercoursedetails[0]->tdp_courses_compl,
                'othermdpcourses' => $usercoursedetails[0]->mdp_courses_compl - $usercoursedetails[0]->mdp_mandatory_courses_compl,
                'mdptotalcompcurrentyrar' => $usercoursedetails[0]->mdp_courses_compl,
                'totaltdpandmdp' =>  $usercoursedetails[0]->tdp_courses_compl + $usercoursedetails[0]->mdp_courses_compl,
            );
            $i++;
        }
        $mdpallocatdesi = DB::table('yearwise_mandatory_course_count')
            ->join('designations', 'designations.id', '=', 'yearwise_mandatory_course_count.designation')
            ->where('track_id', '2')->orderBy('yearwise_mandatory_course_count.designation', 'asc')->get();
        $j = "1";
        $mdpstatedesidata = array();
        foreach ($mdpallocatdesi as $ids => $value) {
            $mdpstatedesidata[$ids] = array(
                'srno' => $j,
                'designation' => $value->designation,
                'allocated' => $value->mandatory_course,
            );
            $j++;
        }
        $userChangeArr['statedata'] = $statedata;
        $userChangeArr['state_user'] = $state_user;
        $userChangeArr['mdp_state_desi'] = $mdpstatedesidata;
        return json_encode($userChangeArr);
    }
    public function mdpHogMailSend(Request $request)
    {
        $toemail = $request->input('email');
        $ccemail = $request->input('cc');
        $subject = $request->input('subject');
        $hogempcode = base64_decode($request->input('hogempcode'));
        $studentdetail  = User::where('emp_code', $hogempcode)->first();
        $hogid =  $studentdetail->id;
        $hogname =  $studentdetail->first_name . " " . $studentdetail->last_name;
        $mdpallocatdesi = DB::table('yearwise_mandatory_course_count')
            ->join('designations', 'designations.id', '=', 'yearwise_mandatory_course_count.designation')
            ->where('track_id', '2')->orderBy('yearwise_mandatory_course_count.designation', 'asc')->get();
        $admin_model = new Userdetail();
        $data = $admin_model->hogreportinguser($hogempcode);
        if (count($data) > 0) {
            $data = array(
                'ccemail1' => explode(',', $ccemail),
                'toemail' => $toemail,
                'ccemail' => "hod-tdptrg@nic.in", //$headquarter_email,
                'ccemail3' => "vidya.kosh@nic.in",
                'subject' => $subject,
                'statename' => "",
                'stateuser' => $data,
                'mdpallocated' => $mdpallocatdesi,
            );
            Mail::send('backend.email.hogreportemail', $data, function ($message) use ($data) {
                foreach ($data['ccemail1'] as $ccmsg) {
                    $message->cc($ccmsg);
                }
                $message->to($data['toemail'])->subject($data['subject']);
                $message->cc($data['ccemail']);
                $message->cc($data['ccemail3']);
                $message->from("vidya.kosh@nic.in");
            });
            DB::table('hog_mail_history')->insert(['hog_id' => $hogid]);
            return redirect()->back()->with('success', 'Mail Send to ' . $hogname);
        } else {
            return redirect()->back()->with('error', 'Hog reporting employee not available.');
        }
    }
    public function mdpStatewiseSummery()
    {
        $currentyear = Carbon::now()->format('Y');
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $state = DB::table('states')->where('status', '1')->orderBy('state', 'asc')->get();
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($state as $key => $value) {
            $trArr['state'] = $value->state;
            $trArr['totaluser'] = $admin_model->totalUserStateWise($value->id);
            $trArr['totalenrolluser'] = $admin_model->mdptotalUserEnrollStateWise($value->id);
            $trArr['totalcompuser'] = $admin_model->mdptotalUserCompStateWise($value->id);
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $toptenperformer = collect($trainingArr);
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->pluck('year', 'id');
        return view('backend.reports.mdp-state-summery', compact('toptenperformer', 'year', 'yearData'));
    }
    public function mdpStatewiseSummerys(Request $request)
    {
        $year = $request->input('year_id');
        $state = DB::table('states')->where('status', '1')->orderBy('state', 'asc')->get();
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($state as $key => $value) {
            $trArr['state'] = $value->state;
            $trArr['totaluser'] = $admin_model->totalUserStateWise($value->id);
            $trArr['totalenrolluser'] = $admin_model->mdptotalUserEnrollStateWise($value->id);
            $trArr['totalcompuser'] = $admin_model->mdptotalUserCompStateWise($value->id);
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $statesummery = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($statesummery)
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
    public function mdpStatewiseCourseSummery(Request $request)
    {
        $route_name = Route::currentRouteName();
        $pathname = str_replace("admin.trainings.", "", $route_name);
        $currentyear = Carbon::now()->format('Y');
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $state = DB::table('states')->where('status', '1')->orderBy('state', 'asc')->get();
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($state as $key => $value) {
            $trArr['state'] = $value->state;
            $trArr['totaluser'] = $admin_model->totalUserStateWise($value->id);
            $mdpEcourse = $admin_model->mdpscieuptoECourse($pathname);
            foreach ($mdpEcourse as $values) {
                $trArr['mdpcourses'] = $values->title;
                $trArr['totalinprouser'] = $admin_model->mdpscieuptoECourseInprogress($values->id, $value->id, $pathname);
                $trArr['totalcompuser'] = $admin_model->mdpscieuptoECourseCompleted($values->id, $value->id, $pathname);
                $trainingArr[$cnt] = (object) $trArr;
                $cnt++;
            }
        }
        $mdpcoursesummery = collect($trainingArr);
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->pluck('year', 'id');
        return view('backend.reports.mdp-state-course-summery', compact('mdpcoursesummery', 'year', 'yearData'));
    }
    public function mdpStatewiseCourseSummerys(Request $request)
    {
        $year = $request->input('year_id');
        $route_name = Route::currentRouteName();
        $pathname = str_replace("admin.trainings.", "", $route_name);
        $state = DB::table('states')->where('status', '1')->orderBy('state', 'asc')->get();
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($state as $key => $value) {
            $trArr['state'] = $value->state;
            $trArr['totaluser'] = $admin_model->totalUserStateWiseDesig($value->id, $pathname);
            $mdpEcourse = $admin_model->mdpscieuptoECourse($pathname);
            foreach ($mdpEcourse as $values) {
                $trArr['mdpcourses'] = $values->title;
                if ($pathname == "mdp-statewise-courseE-summery") {
                    $trArr['totalinprouser'] = $admin_model->mdpscieuptoECourseInprogress($values->id, $value->id, $pathname);
                } elseif ($pathname == "mdp-statewise-courseF-summery") {
                    $trArr['totalinprouser'] = $admin_model->mdpscieuptoFCourseInprogress($values->id, $value->id, $pathname);
                } else {
                    $trArr['totalinprouser'] = $admin_model->mdpscieuptoGCourseInprogress($values->id, $value->id, $pathname);
                }
                $trArr['totalcompuser'] = $admin_model->mdpscieuptoECourseCompleted($values->id, $value->id, $pathname);
                $trainingArr[$cnt] = (object) $trArr;
                $cnt++;
            }
        }
        $statesummery = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($statesummery)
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
    public function tdpstatewise_summary()
    {
        $year = DB::table('years')->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearID = $year->id;
        $userModel =  new Userdetail();
        $getUserCourseStatus = $userModel->tdpgetUserCourseCompletion($yearID);
        return view('backend.reports.tdp-report', ['getUserCourseStatus' => $getUserCourseStatus]);
    }
    public function mdpStateCourseSummery()
    {
        $currentyear = Carbon::now()->format('Y');
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $state = DB::table('states')->where('status', '1')->orderBy('state', 'asc')->get();
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 1;
        foreach ($state as $key => $value) {
            $trArr['srno'] = $cnt;
            $trArr['state'] = $value->state;
            $trArr['stateid'] = $value->id;
            $trArr['totaluser'] = $admin_model->totalUserStateWise($value->id);
            $trArr['totalenrolluser'] = $admin_model->mdptotalUserEnrollStateWise($value->id);
            $trArr['totalcompuser'] = $admin_model->mdptotalUserCompStateWise($value->id);
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $toptenperformer = collect($trainingArr);
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->pluck('year', 'id');
        return view('backend.reports.mdp-statewise-course-summery', compact('toptenperformer', 'year', 'yearData'));
    }
    public function tdpSendReport()
    {
        $statesio = DB::select('SELECT s.state,s.id as sid,CONCAT(dud.emp_title," ",dud.emp_name) as employee_name,u.emp_code,u.email,ud.user_id,l.state_id
                    FROM `digital_user_data` dud
                    inner join users u on u.emp_code= dud.emp_code
                    inner join user_details ud on u.id= ud.user_id
                    inner join locations l on l.id= ud.office_id
                    inner join states s on s.id= l.state_id
                    where `dud`.`function_as/function_as1/function_as_id`=6 and u.active=1 group by s.state  order by s.state asc ');
        return view('backend.reports.tdp-send-report', compact('statesio'));
    }
    public function tdpstateData($userid, $stateid, $empcode)
    {
        $userChangeArr = array();
        $stateuser = User::where('id', $userid)->select('email', 'emp_code')->get();
        $statename = DB::table('states')->where('id', $stateid)->first();
        $st = $statename->state;
        $statedata = array();
        foreach ($stateuser as $ids => $value) {
            $statedata[] = array(
                'sioemail' => $value->email,
                'siosubject' => "Details of Vidyakosh MDP Courses pursuing/completed by NIC S&T Officers-Reg.",
                'siostate' => $st,
                'stateid' => base64_encode($stateid),
                'stateuserid' => base64_encode($userid),
            );
        }
        $admin_model = new Userdetail();
        $data = $admin_model->stateuserlist($stateid, $userid, $empcode);
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            $allocated = $admin_model->tdpallocated($value->designation);
            $desigwisecompleted = $admin_model->tdpdesigwisecompleted($value->user_id, $value->designation);
            $desigwiseinprogress = $admin_model->tdpinprogress($value->user_id, $value->designation);
            $desigwiseaspercompleted = $admin_model->tdpdesigwiseaspercompleted($value->user_id, $value->designation);
            $desigwiseasperinprogress = $admin_model->tdpasperinprogress($value->user_id, $value->designation);
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->emp_code,
                'name' => $value->first_name . " " . $value->last_name,
                'emails'  => $value->email,
                'designation' => $value->designation,
                'allocated' => $allocated[0],
                'allocatedworkarea' => $allocated[1],
                'desigwisecompleted' => $desigwisecompleted,
                'desigwiseinprogress' => $desigwiseinprogress,
                'desigwiseaspercompleted' => $desigwiseaspercompleted,
                'desigwiseasperinprogress' => $desigwiseasperinprogress,
            );
            $i++;
        }
        $mdpallocatdesi = DB::table('yearwise_mandatory_course_count')
            ->join('designations', 'designations.id', '=', 'yearwise_mandatory_course_count.designation')
            ->where('track_id', '2')->orderBy('yearwise_mandatory_course_count.designation', 'asc')->get();
        $j = "1";
        $mdpstatedesidata = array();
        foreach ($mdpallocatdesi as $ids => $value) {
            $mdpstatedesidata[$ids] = array(
                'srno' => $j,
                'designation' => $value->designation,
                'allocated' => $value->mandatory_course,
            );
            $j++;
        }
        $userChangeArr['statedata'] = $statedata;
        $userChangeArr['state_user'] = $state_user;
        $userChangeArr['mdp_state_desi'] = $mdpstatedesidata;
        return json_encode($userChangeArr);
    }
    public function tdpMailSend(Request $request)
    {
        $toemail = $request->input('email');
        $ccemail = $request->input('cc');
        $subject = $request->input('subject');
        $stateid = base64_decode($request->input('stateid'));
        $stateuserid = base64_decode($request->input('stateuserid'));
        $statenames = DB::table('states')->where('id', $stateid)->first();
        $statename = $statenames->state;
        $mdpallocatdesi = DB::table('yearwise_mandatory_course_count')
            ->join('designations', 'designations.id', '=', 'yearwise_mandatory_course_count.designation')
            ->where('track_id', '2')->orderBy('yearwise_mandatory_course_count.designation', 'asc')->get();
        $admin_model = new Userdetail();
        $data = $admin_model->stateuserlist($stateid, $stateuserid);
        $data = array(
            'toemail' => $toemail,
            'ccemail' => "hod-tdptrg@nic.in", //$headquarter_email,
            'ccemail2' => $ccemail,
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $statename,
            'stateuser' => $data,
            'mdpallocated' => $mdpallocatdesi,
        );
        Mail::send('backend.email.sioreportemail', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->cc($data['ccemail']);
            $message->cc($data['ccemail2']);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('sio_mail_history')->insert(['state_id' => $stateid]);
        return redirect()->back()->with('success', 'Mail Send to ' . $statename);
    }
    public function mostpopularTenCourses()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $currentyear = Carbon::now()->format('Y');
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = 1;
        $certificat = DB::table('certificates')
            ->join('courses', 'courses.id', '=', 'certificates.course_id')
            ->select('certificates.course_id as course_id', DB::raw('COUNT(certificates.course_id) as course_count'))
            ->groupBy('certificates.course_id')
            ->orderBy('course_count', 'DESC')
            ->where('certificates.status', '1')
            ->where('courses.track_id', $track_id)
            ->limit(10)->get();
        $trcourse_ids = array();
        foreach ($certificat as $val) {
            $trcourse_ids[] = $val->course_id;
        }
        $courses  = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
            ->join('order_items', 'order_items.item_id', '=', 'courses.id')
            ->join('categories', 'categories.id', '=', 'courses.category_id')
            ->select('courses.title', 'courses.id', 'courses.difficulty_id')
            ->groupBy('order_items.item_id')
            ->whereIn('courses.id', $trcourse_ids)
            ->where('course_department.department_id', $departmentid)
            ->where('courses.published', '1')
            //->where('categories.track_id',$track_id)
            ->get();
        // $toptenperformer = DB::table('certificates')
        //                     ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
        //                     ->join('users', 'users.id', '=', 'user_details.user_id')
        //                     ->join('locations', 'locations.id', '=', 'user_details.office_id')
        //                     ->join('states','states.id','=','locations.state_id')
        //                     ->join('designations', 'user_details.designation_id','=','designations.id')
        //                     ->join('courses', 'courses.id','=','certificates.course_id')
        //                     ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS employee_name"),'users.emp_code as emp_code','users.email as email','certificates.user_id as userid','designations.designation as designation','user_details.hog_id as hog_id','states.state as state',DB::raw('COUNT(certificates.user_id) as course_count'))->groupBy('certificates.user_id')
        //                     ->orderBy('course_count','DESC')
        //                     ->where('certificates.status','1')
        //                     ->where('users.active','1')
        //                     //->where('courses.track_id',$track_id)
        //                     ->whereYear('certificates.created_at',$currentyear)
        //                     ->limit(10)->get();
        $trainingArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($courses as $key => $value) {
            $trArr['title'] = $value->title;
            $trArr['id'] = $value->id;
            $trArr['difficulty_id'] = $value->difficulty_id;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $courses = collect($trainingArr);
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'DESC')->pluck('year', 'id');
        return view('backend.reports.mostpopular-courses', compact('courses', 'year', 'yearData'));
        // return view('backend.reports.mostpopular-courses',compact('mostpopularcourses','year', 'yearData'));
    }
    public function mostpopularTenCoursess(Request $request)
    {
        $year = $request->input('year_id');
        $track_id = $request->input('tdpmdp');
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        // $track_id = 1;
        $certificat = DB::table('certificates')
            ->join('courses', 'courses.id', '=', 'certificates.course_id')
            ->select('certificates.course_id as course_id', DB::raw('COUNT(certificates.course_id) as course_count'))
            ->groupBy('certificates.course_id')
            ->orderBy('course_count', 'DESC')
            ->where('certificates.status', '1')
            ->where('courses.track_id', $track_id)
            ->whereYear('certificates.created_at', $year)
            ->limit(10)->get();
        $trcourse_ids = array();
        foreach ($certificat as $val) {
            $trcourse_ids[] = $val->course_id;
        }
        $courses  = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
            ->join('order_items', 'order_items.item_id', '=', 'courses.id')
            ->join('categories', 'categories.id', '=', 'courses.category_id')
            ->select('courses.title', 'courses.id', 'courses.difficulty_id')
            ->groupBy('order_items.item_id')
            ->whereIn('courses.id', $trcourse_ids)
            ->where('course_department.department_id', $departmentid)
            ->where('courses.published', '1')
            ->orderby('courses.id')
            //->where('categories.track_id',$track_id)
            ->get();
        $trainingArr = array();
        $cnt = 0;
        foreach ($courses as $key => $value) {
            $usercomplete = DB::table('certificates')->where('course_id', $value->id)->whereYear('certificates.created_at', $year)->count();
            $trArr['title'] = $value->title;
            $trArr['id'] = $value->id;
            if ($value->difficulty_id == "1") {
                $trArr['difficulty'] = "Beginner";
            } elseif ($value->difficulty_id == "") {
                $trArr['difficulty'] = "Intermediate";
            } else {
                $trArr['difficulty'] = "Expert";
            }
            $trArr['difficulty_id'] = $value->difficulty_id;
            $trArr['users'] = $usercomplete;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $courses = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($courses)
            ->addIndexColumn()
            // ->addColumn('actions', function ($q) use ($has_view, $has_edit, $has_delete,$has_publish,$has_unpublish, $request) {
            //     $view = "";
            //     $edit = "";
            //     $delete = "";
            //     if ($request->show_deleted == 1) {
            //         return view('backend.datatable.action-trashed')->with(['route_label' => 'admin.trainings', 'label' => 'training', 'value' => $q->id]);
            //     }
            //     return $view;
            // })
            // ->addColumn('tdp', function ($q) use ($has_publish,$has_unpublish, $request) {
            //     $admin_models = new Userdetail();
            //     return '<a href="#" data-toggle="modal" data-element="'.$q->userid.'" data-element2="'.$q->years.'" data-element3="1" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" style="color:blue">' . $admin_models->topTenTDP($q->years,$q->userid) . '</a>';
            // })
            // ->addColumn('mdp', function ($q) use ($has_publish,$has_unpublish, $request) {
            //     $admin_models = new Userdetail();
            //     return '<a href="#" data-toggle="modal" data-element="'.$q->userid.'" data-element2="'.$q->years.'" data-element3="2" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" style="color:blue">' . $admin_models->topTenMDP($q->years,$q->userid) . '</a>';
            // })
            // ->rawColumns(['actions', 'image','tdp','mdp'])
            ->make();
    }
    //Manish 29062021
    public function courseDetailsFilter($userid, $years, $trackid)
    {
        if ($years == 2021) {
            $year1 = array(2020, 2021);
            $year2 = implode(',', $year1);
        } else {
            $year1 = array($years);
            $year2 = implode(',', $year1);
        }
        $courses_list = DB::table('certificates')
            ->join('courses', 'courses.id', '=', 'certificates.course_id')
            ->Join(DB::raw("(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at) in($year2))oot"), function ($join) {
                $join->on('oot.user_id', '=', 'certificates.user_id')
                    ->on("oot.item_id", "=", "courses.id");
            })
            ->select('courses.title')
            ->where('courses.track_id', $trackid)
            ->where('certificates.user_id', '=', $userid)
            // ->whereYear('certificates.created_at',$years)
            ->whereIn(DB::raw('year(certificates.created_at)'), $year1)
            ->get();
        return json_encode($courses_list);
    }
    public function courseDetailsmdpFilter($userid, $years, $trackid)
    {
        if ($years == 2021) {
            $year1 = array(2020, 2021);
            $year2 = implode(',', $year1);
        } else {
            $year1 = array($years);
            $year2 = implode(',', $year1);
        }
        $courses_list = DB::table('certificates')
            ->join('courses', 'courses.id', '=', 'certificates.course_id')
            ->Join(DB::raw("(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at) in($year2))oot"), function ($join) {
                $join->on('oot.user_id', '=', 'certificates.user_id')
                    ->on("oot.item_id", "=", "courses.id");
            })
            ->select('courses.title')
            ->where('courses.track_id', $trackid)
            ->where('certificates.user_id', '=', $userid)
            // ->whereYear('certificates.created_at',$years)
            ->whereIn(DB::raw('year(certificates.created_at)'), $year1)
            ->get();
        return json_encode($courses_list);
    }
    public function tdpmandatorycoursesuserdetails()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        $tdpmandatorycoursesusercount = DB::select('
            SELECT cr.course_id,c.title , count(*) as totusers FROM `certificates` cr
inner join courses c on c.id=cr.course_id and cr.course_id in (264, 242, 267, 354, 254, 249, 337, 338, 352, 339)  and year(cr.`created_at`)=2021
group by cr.course_id
order by count(*) desc');
        $trainingArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($tdpmandatorycoursesusercount as $key => $value) {
            $trArr['title'] = $value->title;
            $trArr['totusers'] = $value->totusers;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $tdpmandatorycoursesusercount = collect($trainingArr);
        return view('backend.reports.tdpmandatorycoursesdetails', compact('tdpmandatorycoursesusercount'));
    }
    public function desigwisetdpmdp()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        $desigwisetdpmdpcount = DB::select('
         select a.desig, a.designation,count(a.id) totusers, count(case when b.user_id is not null then 1 else null end) course_completed from (SELECT ud.designation_id desig,u.id id, d.designation designation FROM `users` u join user_details ud on u.id=ud.user_id inner join designations d on d.id=ud.designation_id where u.active=1)a left join (select user_id,count(course_id) from certificates where course_id in(264,242,267,354,254,249,337,338,352,339) group by user_id )b on b.user_id=a.id where a.desig not in(9,10) group by a.desig');
        $trainingArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($desigwisetdpmdpcount as $key => $value) {
            $trArr['desig'] = $value->desig;
            $trArr['designation'] = $value->designation;
            $trArr['totusers'] = $value->totusers;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $desigwisetdpmdpcount = collect($trainingArr);
        return view('backend.reports.desig-wise-tdp-mdp', compact('desigwisetdpmdpcount'));
    }
    public function nichearea()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        $desigwisetdpmdpcount = DB::select('
      SELECT c.title,a.`item_id`, count(b.user_id) as  totusers FROM order_items a inner join orders b on a.`order_id`=b.id  inner join courses c on c.id=a.item_id where `item_id` in (267,254,249,339) group by a.`item_id`');
        $trainingArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($desigwisetdpmdpcount as $key => $value) {
            $trArr['title'] = $value->title;
            $trArr['item_id'] = $value->item_id;
            $trArr['totusers'] = $value->totusers;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $desigwisetdpmdpcount = collect($trainingArr);
        return view('backend.reports.nichearea', compact('desigwisetdpmdpcount'));
    }
    public function monthwisedetails()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $currentyear = Carbon::now()->format('Y');
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        $monthwisetdp = DB::select('
         select count( distinct user_id) count, month(created_at) month from certificates  where  course_id in (264,242,267,354,254,249,337,338,352,339)  and year(created_at)=' . $currentyear . ' group by month');
        $monthwisetdparr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($monthwisetdp as $key => $value) {
            if ($value->month == 1) {
                $monthname = 'January';
            }
            if ($value->month == 2) {
                $monthname = 'February';
            }
            if ($value->month == 3) {
                $monthname = 'March';
            }
            if ($value->month == 4) {
                $monthname = 'April';
            }
            if ($value->month == 5) {
                $monthname = 'May';
            }
            if ($value->month == 6) {
                $monthname = 'June';
            }
            if ($value->month == 7) {
                $monthname = 'July';
            }
            if ($value->month == 8) {
                $monthname = 'August';
            }
            if ($value->month == 9) {
                $monthname = 'September';
            }
            if ($value->month == 10) {
                $monthname = 'October';
            }
            if ($value->month == 11) {
                $monthname = 'November';
            }
            if ($value->month == 12) {
                $monthname = 'December';
            }
            $trArr['month'] = $value->month;
            $trArr['count'] = $value->count;
            $trArr['monthname'] = $monthname;
            $monthwisetdparr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $monthwisetdp = collect($monthwisetdparr);
        return view('backend.reports.month-wisedetails', compact('monthwisetdp'));
    }
    function formatVideoDuration($totalMinutes)
    {
        // Calculate hours and minutes
        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;
        // Handle cases based on hours and minutes
        if ($hours == 0 && $minutes == 0) {
            return '--';  // If both hours and minutes are 0
        } elseif ($minutes == 0) {
            // If there are no minutes, show only hours
            return $hours == 1 ? "$hours hour" : "$hours hours";
        } elseif ($hours == 0) {
            // If there are no hours, show only minutes
            return $minutes == 1 ? "$minutes minute" : "$minutes minutes";
        } else {
            // If both hours and minutes are non-zero, show both
            $hourText = $hours == 1 ? "$hours hour" : "$hours hours";
            $minuteText = $minutes == 1 ? "$minutes minute" : "$minutes minutes";
            return "$hourText $minuteText";
        }
    }
    public function stateuser2023Data($stateid, $hogcode)
    {
        $userChangeArr = array();
        $admin_model = new Userdetail();
        $stateAdmindata = $admin_model->statevidyakoshAdmin($stateid);
        $statecordinator = $stateAdmindata->email;
        $data = DB::table('digital_user_details as dud')
            ->leftjoin('users', 'users.emp_code', '=', 'dud.empcode')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'designations.id', '=', 'user_details.designation_id')
            ->select('users.emp_code as empcode', 'users.first_name', 'users.last_name', 'users.email', 'users.id as user_id', 'designations.designation as designationname', 'dud.hog_email', 'dud.hogempcode as hogcode')
            ->where('users.active', '=', 1)
            ->where('dud.hogempcode', '=', $hogcode)
            ->whereIn('designations.id', [1, 2, 3, 4, 5, 6, 7, 8])
            ->orderBy('users.emp_code', 'ASC')
            ->get();
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            $completedcourses = DB::table('courses')
                ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                ->join('mandatory_course_list_pivot', 'mandatory_course_list_pivot.course_id', '=', 'courses.id')
                ->join('mandatory_courses_fresh', 'mandatory_courses_fresh.id', '=', 'mandatory_course_list_pivot.mandatory_courses_fresh_id')
                ->select('courses.id', 'courses.track_id', 'mandatory_courses_fresh.work_area', 'courses.title')
                ->where('certificates.user_id', '=', $value->user_id)
                ->where('mandatory_courses_fresh.mandatory_year', '2023')
                ->whereYear('certificates.created_at', '>=', '2023')
                ->get();
            $tdpwacoursescomp = $completedcourses->filter(function ($item) {
                return $item->work_area == 2 && $item->track_id == 1;
            })->keyBy('id');
            $tdpgencoursescomp = $completedcourses->filter(function ($item) {
                return $item->work_area == 1 && $item->track_id == 1;
            })->keyBy('id');
            $var3 = $tdpwacoursescomp;
            foreach ($var3 as $key => $value1) {
                if ($tdpgencoursescomp->count() > '4') {
                    $tdpgencoursescomp->forget($value1->id);
                } else {
                    foreach ($tdpgencoursescomp as $val1) {
                        $tdpwacoursescomp->forget($val1->id);
                    }
                }
            }
            $generalcoursestotal = $tdpgencoursescomp->count();
            $tdpasperdcoursestotal = $tdpwacoursescomp->count();
            $mdpmandcoursestotal = $completedcourses->filter(function ($item) {
                return $item->track_id == 2 && $item->work_area == 1;
            })->count();
            $mdpselcoursestotal = $completedcourses->filter(function ($item) {
                return $item->track_id == 2 && $item->work_area == 3;
            })->count();
            $othercourse = DB::table('certificates')
                ->where('certificates.user_id', '=', $value->user_id)
                ->whereYear('certificates.created_at', '>=', '2023')
                ->count();
            $othercoursestotal = $othercourse - ($generalcoursestotal + $tdpasperdcoursestotal + $mdpmandcoursestotal + $mdpselcoursestotal);
            $mandatorycompletedtotal = ($generalcoursestotal + $tdpasperdcoursestotal + $mdpmandcoursestotal + $mdpselcoursestotal + $othercoursestotal);
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->empcode,
                'subject' => "Details of Vidyakosh TDP/MDP Courses completed by NIC S&T Officers-Reg.",
                'name' => $value->first_name . ' ' . $value->last_name,
                'emails'  => $value->email,
                'designation' => $value->designationname,
                'totalcourses' => $mandatorycompletedtotal,
                'tdp_mandatory_courses_compl' => $generalcoursestotal,
                'tdp_mandatory_courses_asperworkarea_compl' => $tdpasperdcoursestotal,
                'mdp_mandatory_courses_compl' => $mdpmandcoursestotal,
                'mdp_mandatory_sel_courses_compl' => $mdpselcoursestotal,
                'other_courses_completed' => $othercoursestotal,
                'stateid' => $stateid,
                'statecordinator' => $statecordinator,
                'hog_email' => $value->hog_email,
                'hogcode' => $value->hogcode,
            );
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function stateuser2024Data($stateid, $hogcode)
    {
        $userChangeArr = [];
        // Get the state coordinator email
        $admin_model = new Userdetail();
        $stateAdmindata = $admin_model->statevidyakoshAdmin($stateid);
        $statecordinator = $stateAdmindata->email;
        // Get user data based on `hogcode`
        $data = DB::table('digital_user_details as dud')
            ->leftjoin('users', 'users.emp_code', '=', 'dud.empcode')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'designations.id', '=', 'user_details.designation_id')
            ->select(
                'users.emp_code as empcode',
                'users.first_name',
                'users.last_name',
                'users.email',
                'users.id as user_id',
                'designations.designation as designationname',
                'designations.id as designation_id',
                'dud.hog_email',
                'dud.hogempcode as hogcode'
            )
            ->where('users.active', '=', 1)
            ->where('dud.hogempcode', '=', $hogcode)
            ->whereIn('designations.id', [1, 2, 3, 4, 5, 6, 7, 8])
            ->orderBy('users.emp_code', 'ASC')
            ->get();
        $i = 1;
        $state_user = [];
        foreach ($data as $ids => $value) {
            // Get completed courses for the user
            $completedcourses = Course::with('lessons')
                ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                ->join('lessons', 'lessons.course_id', '=', 'courses.id')
                ->join('mandatory_course_list_pivot', 'mandatory_course_list_pivot.course_id', '=', 'courses.id')
                ->join('mandatory_courses_fresh', 'mandatory_courses_fresh.id', '=', 'mandatory_course_list_pivot.mandatory_courses_fresh_id')
                ->join('mandatory_designation_pivot', 'mandatory_designation_pivot.mandatory_courses_fresh_id', '=', 'mandatory_courses_fresh.id')
                ->select('courses.id', 'courses.track_id', 'mandatory_courses_fresh.work_area', 'courses.title', 'lessons.videominutes')
                ->where('certificates.user_id', '=', $value->user_id)
                ->where('mandatory_designation_pivot.designations_id', $value->designation_id)
                ->where('mandatory_courses_fresh.mandatory_year', 2024)
                // ->whereYear('certificates.created_at','<=','2025')
                ->whereBetween('certificates.created_at', ['2024-04-01', '2025-06-30'])
                ->groupBy('courses.id')
                ->get();
            // Filter and calculate totals
            $tdpwacoursescomp = $completedcourses->filter(fn($item) => $item->work_area == 2 && $item->track_id == 1);
            $tdpgencoursescomp = $completedcourses->filter(fn($item) => $item->work_area == 1 && $item->track_id == 1);
            // Count total courses
            $generalcoursestotal = $tdpgencoursescomp->count();
            $tdpasperdcoursestotal = $tdpwacoursescomp->count();
            // Calculate the mandatory courses
            $mdpmandcoursestotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 1)->count();
            $mdpselcoursestotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 3)->count();
            // Calculate total mandatory courses
            $totalMandatoryCoursesCompleted = $generalcoursestotal + $mdpmandcoursestotal + $tdpasperdcoursestotal + $mdpselcoursestotal;
            $mandatoryCourses = $completedcourses->filter(
                fn($item) =>
                // TDP mandatory courses (work_area == 1, track_id == 1)
                (($item->work_area == 1 && $item->track_id == 1) || ($item->work_area == 2 && $item->track_id == 1)) ||
                    // MDP mandatory courses (work_area == 1, track_id == 2)
                    (($item->work_area == 1 && $item->track_id == 2) || ($item->work_area == 3 && $item->track_id == 2))
            );
            // Sum videominutes for all lessons in the filtered mandatory courses
            $videominutesTotal = $mandatoryCourses->sum(function ($course) {
                // For each course, sum the videominutes of all associated lessons
                return $course->lessons->sum('videominutes');
            });
            $videominutesFormatted = $this->formatVideoDuration($videominutesTotal);
            // Calculate other courses
            $othercourse = DB::table('certificates')
                ->where('certificates.user_id', '=', $value->user_id)
                // ->whereYear('certificates.created_at','<=','2025')
                ->whereBetween('certificates.created_at', ['2024-04-01', '2025-06-30'])
                ->count();
            // Calculate the total of other courses
            $othercoursestotal = max(0, $othercourse - (
                $generalcoursestotal +
                $tdpasperdcoursestotal +
                $mdpmandcoursestotal +
                $mdpselcoursestotal
            ));
            // Total mandatory courses completed
            $mandatorycompletedtotal = $generalcoursestotal + $tdpasperdcoursestotal + $mdpmandcoursestotal + $mdpselcoursestotal + $othercoursestotal;
            // Prepare the state user data array
            $state_user[$ids] = [
                'srno' => $i,
                'emp_code' => $value->empcode,
                'subject' => "Details of Vidyakosh TDP/MDP Courses completed by NIC S&T Officers-Reg.",
                'name' => $value->first_name . ' ' . $value->last_name,
                'emails' => $value->email,
                'designation' => $value->designationname,
                'totalcourses' => $mandatorycompletedtotal,
                'tdp_mandatory_courses_compl' => $generalcoursestotal,
                'tdp_mandatory_courses_asperworkarea_compl' => $tdpasperdcoursestotal,
                'mdp_mandatory_courses_compl' => $mdpmandcoursestotal,
                'videominutes' => $videominutesFormatted,
                'total_mandatory_courses' => $totalMandatoryCoursesCompleted,
                'mdp_mandatory_sel_courses_compl' => $mdpselcoursestotal,
                'other_courses_completed' => $othercoursestotal,
                'stateid' => $stateid,
                'statecordinator' => $statecordinator,
                'hog_email' => $value->hog_email,
                'hogcode' => $value->hogcode,
            ];
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function stateuser2025Data($stateid, $hogcode)
    {
        $userChangeArr = [];
        // Get the state coordinator email
        $admin_model = new Userdetail();
        $stateAdmindata = $admin_model->statevidyakoshAdmin($stateid);
        $statecordinator = $stateAdmindata->email;
        // Get user data based on `hogcode`
        $data = DB::table('digital_user_details as dud')
            ->leftjoin('users', 'users.emp_code', '=', 'dud.empcode')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'designations.id', '=', 'user_details.designation_id')
            ->select(
                'users.emp_code as empcode',
                'users.first_name',
                'users.last_name',
                'users.email',
                'users.id as user_id',
                'designations.designation as designationname',
                'designations.priority',
                'designations.id as designation_id',
                'dud.hog_email',
                'dud.hogempcode as hogcode'
            )
            ->where('users.active', '=', 1)
            ->where('dud.hogempcode', '=', $hogcode)
            // ->whereIn('designations.id', [1, 2, 3, 4, 5, 6, 7, 8])
            ->whereIn('designations.id', [1, 2, 3, 4, 5, 6, 7, 8, 12, 15, 16, 17, 18, 19, 20, 22, 23, 25, 26, 31, 33, 36, 37, 39, 40, 41])
            // ->orderBy('users.emp_code', 'ASC')
            ->orderBy('designations.priority', 'DESC')
            ->get();
        $i = 1;
        $state_user = [];
        foreach ($data as $ids => $value) {
            // Get completed courses for the user
            $completedcourses = Course::with('lessons')
                ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                ->join('lessons', 'lessons.course_id', '=', 'courses.id')
                ->join('mandatory_course_list_pivot', 'mandatory_course_list_pivot.course_id', '=', 'courses.id')
                ->join('mandatory_courses_fresh', 'mandatory_courses_fresh.id', '=', 'mandatory_course_list_pivot.mandatory_courses_fresh_id')
                ->join('mandatory_designation_pivot', 'mandatory_designation_pivot.mandatory_courses_fresh_id', '=', 'mandatory_courses_fresh.id')
                ->select('courses.id', 'courses.track_id', 'mandatory_courses_fresh.work_area', 'courses.title', 'lessons.videominutes', 'mandatory_courses_fresh.duration')
                ->where('certificates.user_id', '=', $value->user_id)
                ->where('mandatory_designation_pivot.designations_id', $value->designation_id)
                ->where('mandatory_courses_fresh.mandatory_year', 2025)
                // ->whereYear('certificates.created_at','<=','2025')
                ->whereBetween('certificates.created_at', ['2025-07-01', '2026-03-31'])
                ->groupBy('courses.id')
                ->get();
            // Filter and calculate totals   Selection Courses
            $tdpwacoursescomp = $completedcourses->filter(fn($item) => $item->work_area == 2 && $item->track_id == 1);
            $tdpvideominutesTotal = $tdpwacoursescomp->sum('duration');
            $tdpMandatorySelectionDuration = $this->formatVideoDuration($tdpvideominutesTotal);
            ///  tdp mandatory courses 
            $tdpgencoursescomp = $completedcourses->filter(fn($item) => $item->work_area == 1 && $item->track_id == 1);
            $tdpvideominutesTotal = $tdpgencoursescomp->sum('duration');
            $tdpMandatoryDuration = $this->formatVideoDuration($tdpvideominutesTotal);
            // Count total courses
            $generalcoursestotal = $tdpgencoursescomp->count();
            $tdpasperdcoursestotal = $tdpwacoursescomp->count();
            // Calculate the mandatory courses 
            $mdpmandcoursestotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 1)->count();
            $mdpmandcoursesDuration = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 1);
            $mdtvideominutesTotal = $mdpmandcoursesDuration->sum('duration');
            $mdpMandatoryDuration = $this->formatVideoDuration($mdtvideominutesTotal);
            ///////   mdp selective  course  
            $mdpselcoursestotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 3)->count();
            $mdpselcoursesSelectiontotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 3);
            $mdpselectionvideominutesTotal = $mdpselcoursesSelectiontotal->sum('duration');
            $mdpMandatorySelectionDuration = $this->formatVideoDuration($mdpselectionvideominutesTotal);
            // Calculate total mandatory courses
            $totalMandatoryCoursesCompleted = $generalcoursestotal + $mdpmandcoursestotal + $tdpasperdcoursestotal + $mdpselcoursestotal;
            $mandatoryCourses = $completedcourses->filter(
                fn($item) =>
                // TDP mandatory courses (work_area == 1, track_id == 1)
                (($item->work_area == 1 && $item->track_id == 1) || ($item->work_area == 2 && $item->track_id == 1)) ||
                    // MDP mandatory courses (work_area == 1, track_id == 2)
                    (($item->work_area == 1 && $item->track_id == 2) || ($item->work_area == 3 && $item->track_id == 2))
            );
            // Sum videominutes for all lessons in the filtered mandatory courses
            // $videominutesTotal = $mandatoryCourses->sum(function ($course) {
            //     // For each course, sum the videominutes of all associated lessons
            //     return $course->lessons->sum('videominutes');
            // });
            // $videominutesFormatted = $this->formatVideoDuration($videominutesTotal);
            $videominutesTotal = $mandatoryCourses->sum('duration');
            $videominutesFormatted = $this->formatVideoDuration($videominutesTotal);
            // Calculate other courses
            $othercourse = DB::table('certificates')
                ->where('certificates.user_id', '=', $value->user_id)
                // ->whereYear('certificates.created_at','<=','2025')
                ->whereBetween('certificates.created_at', ['2025-07-01', '2026-03-31'])
                ->count();
            // Calculate the total of other courses
            $othercoursestotal = max(0, $othercourse - (
                $generalcoursestotal +
                $tdpasperdcoursestotal +
                $mdpmandcoursestotal +
                $mdpselcoursestotal
            ));
            // Total mandatory courses completed
            $mandatorycompletedtotal = $generalcoursestotal + $tdpasperdcoursestotal + $mdpmandcoursestotal + $mdpselcoursestotal + $othercoursestotal;
            // Prepare the state user data array
            $state_user[$ids] = [
                'srno' => $i,
                'emp_code' => $value->empcode,
                'subject' => "Status of elearning courses on Vidyakosh and igOT platforms.",
                'name' => $value->first_name . ' ' . $value->last_name,
                'emails' => $value->email,
                'designation' => $value->designationname,
                'totalcourses' => $mandatorycompletedtotal,
                'tdp_mandatory_courses_compl' => $generalcoursestotal,
                'tdp_mandatory_courses_asperworkarea_compl' => $tdpasperdcoursestotal,
                'mdp_mandatory_courses_compl' => $mdpmandcoursestotal,
                'videominutes' => $videominutesFormatted,
                'total_mandatory_courses' => $totalMandatoryCoursesCompleted,
                'mdp_mandatory_sel_courses_compl' => $mdpselcoursestotal,
                'other_courses_completed' => $othercoursestotal,
                'tdp_mandatory_duration' => $tdpMandatoryDuration,
                'tdp_mandatory_selection_duration' => $tdpMandatorySelectionDuration,
                'mdp_mandatory_duration' => $mdpMandatoryDuration,
                'mdp_mandatory_selection_duration' => $mdpMandatorySelectionDuration,
                'stateid' => $stateid,
                'statecordinator' => $statecordinator . ';sajjad.a@nic.in;mnautiyal@gov.in',
                'hog_email' => $value->hog_email,
                'hogcode' => $value->hogcode,
            ];
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function stateuserData($stateid, $hogcode)
    {
        $userChangeArr = array();
        $statesioemail = DB::select('SELECT `name`,`empcode`,`email`,`designation`,`functional_role`,`division`,`state_name`,`hodcode`,`hod_name`,`hod_email`,`hogcode`,`hog_name`,`hog_email` from user_details_currentyear WHERE state_id=' . $stateid . '');
        $statequery = DB::select("SELECT
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_currentyear`  where state_id=$stateid and (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");
        if ($statequery[0]->totcoursecountsosb > 0 && $statequery[0]->totsosb > 0) {
            $statepeerindex_sosb = number_format($statequery[0]->totcoursecountsosb / $statequery[0]->totsosb, 2);
        } else {
            $statepeerindex_sosb = 0;
        }
        if ($statequery[0]->totcoursecountsta > 0 && $statequery[0]->totsta > 0) {
            $statepeerindex_sta = number_format($statequery[0]->totcoursecountsta / $statequery[0]->totsta, 2);
        } else {
            $statepeerindex_sta = 0;
        }
        if ($statequery[0]->totcoursecountstb > 0 && $statequery[0]->totstb > 0) {
            $statepeerindex_stb = number_format($statequery[0]->totcoursecountstb / $statequery[0]->totstb, 2);
        } else {
            $statepeerindex_stb = 0;
        }
        if ($statequery[0]->totcoursecountscb > 0 && $statequery[0]->totscb > 0) {
            $statepeerindex_scb = number_format($statequery[0]->totcoursecountscb / $statequery[0]->totscb, 2);
        } else {
            $statepeerindex_scb = 0;
        }
        if ($statequery[0]->totcoursecountscc > 0 && $statequery[0]->totscc > 0) {
            $statepeerindex_scc = number_format($statequery[0]->totcoursecountscc / $statequery[0]->totscc, 2);
        } else {
            $statepeerindex_scc = 0;
        }
        if ($statequery[0]->totcoursecountscd > 0 && $statequery[0]->totscd > 0) {
            $statepeerindex_scd = number_format($statequery[0]->totcoursecountscd / $statequery[0]->totscd, 2);
        } else {
            $statepeerindex_scd = 0;
        }
        if ($statequery[0]->totcoursecountsce > 0 && $statequery[0]->totsce > 0) {
            $statepeerindex_sce = number_format($statequery[0]->totcoursecountsce / $statequery[0]->totsce, 2);
        } else {
            $statepeerindex_sce = 0;
        }
        if ($statequery[0]->totcoursecountscf > 0 && $statequery[0]->totscf > 0) {
            $statepeerindex_scf = number_format($statequery[0]->totcoursecountscf / $statequery[0]->totscf, 2);
        } else {
            $statepeerindex_scf = 0;
        }
        $nationalquery = DB::select("SELECT
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_currentyear`  where (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and  designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");
        //dd($statesioemail[0]->totuser);
        if ($nationalquery[0]->totcoursecountsosb > 0 && $nationalquery[0]->totsosb > 0) {
            $nationalpeerindex_sosb = number_format($nationalquery[0]->totcoursecountsosb / $nationalquery[0]->totsosb, 2);
        } else {
            $nationalpeerindex_sosb = 0;
        }
        if ($nationalquery[0]->totcoursecountsta > 0 && $nationalquery[0]->totsta > 0) {
            $nationalpeerindex_sta = number_format($nationalquery[0]->totcoursecountsta / $nationalquery[0]->totsta, 2);
        } else {
            $nationalpeerindex_sta = 0;
        }
        if ($nationalquery[0]->totcoursecountstb > 0 && $nationalquery[0]->totstb > 0) {
            $nationalpeerindex_stb = number_format($nationalquery[0]->totcoursecountstb / $nationalquery[0]->totstb, 2);
        } else {
            $nationalpeerindex_stb = 0;
        }
        if ($nationalquery[0]->totcoursecountscb > 0 && $nationalquery[0]->totscb > 0) {
            $nationalpeerindex_scb = number_format($nationalquery[0]->totcoursecountscb / $nationalquery[0]->totscb, 2);
        } else {
            $nationalpeerindex_scb = 0;
        }
        if ($nationalquery[0]->totcoursecountscc > 0 && $nationalquery[0]->totscc > 0) {
            $nationalpeerindex_scc = number_format($nationalquery[0]->totcoursecountscc / $nationalquery[0]->totscc, 2);
        } else {
            $nationalpeerindex_scc = 0;
        }
        if ($nationalquery[0]->totcoursecountscd > 0 && $nationalquery[0]->totscd > 0) {
            $nationalpeerindex_scd = number_format($nationalquery[0]->totcoursecountscd / $nationalquery[0]->totscd, 2);
        } else {
            $nationalpeerindex_scd = 0;
        }
        if ($nationalquery[0]->totcoursecountsce > 0 && $nationalquery[0]->totsce > 0) {
            $nationalpeerindex_sce = number_format($nationalquery[0]->totcoursecountsce / $nationalquery[0]->totsce, 2);
        } else {
            $nationalpeerindex_sce = 0;
        }
        if ($nationalquery[0]->totcoursecountscf > 0 && $nationalquery[0]->totscf > 0) {
            $nationalpeerindex_scf = number_format($nationalquery[0]->totcoursecountscf / $nationalquery[0]->totscf, 2);
        } else {
            $nationalpeerindex_scf = 0;
        }
        $overallpeerindex = number_format($nationalquery[0]->totcoursecount / $nationalquery[0]->totuser, 2);
        $admin_model = new Userdetail();
        $stateAdmindata = $admin_model->statevidyakoshAdmin($stateid);
        $statecordinator = $stateAdmindata->email;
        $data = $admin_model->stateemployee($stateid, $hogcode);
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            if ($value->designation == "Scientific Officer/Engineer-sb" || $value->designation == "Scientific Officer/Engineer-Sb") {
                $statepeerindexvalue = $statepeerindex_sosb;
                $nationalpeerindexvalue = $nationalpeerindex_sosb;
            } else if ($value->designation == "Scientific/Technical Assistant A") {
                $statepeerindexvalue = $statepeerindex_sta;
                $nationalpeerindexvalue = $nationalpeerindex_sta;
            } else if ($value->designation == "Scientific/Technical Assistant-B") {
                $statepeerindexvalue = $statepeerindex_stb;
                $nationalpeerindexvalue = $nationalpeerindex_stb;
            } else  if ($value->designation == "Scientist-B") {
                $statepeerindexvalue = $statepeerindex_scb;
                $nationalpeerindexvalue = $nationalpeerindex_scb;
            } else if ($value->designation == "Scientist-C") {
                $statepeerindexvalue = $statepeerindex_scc;
                $nationalpeerindexvalue = $nationalpeerindex_scc;
            } else if ($value->designation == "Scientist-D") {
                $statepeerindexvalue = $statepeerindex_scd;
                $nationalpeerindexvalue = $nationalpeerindex_scd;
            } else if ($value->designation == "Scientist-E") {
                $statepeerindexvalue = $statepeerindex_sce;
                $nationalpeerindexvalue = $nationalpeerindex_sce;
            } else if ($value->designation == "Scientist-F") {
                $statepeerindexvalue = $statepeerindex_scf;
                $nationalpeerindexvalue = $nationalpeerindex_scf;
            } else {
                $statepeerindexvalue = 0;
                $nationalpeerindexvalue = 0;
            }
            $overallpeerindex = $overallpeerindex;
            $empcoursedetails = $admin_model->employeeecoursedetails($value->user_id, $value->designation);
            $totalcourses = $empcoursedetails[0]->totalcourses;
            $tdp_mandatory_courses_compl = $empcoursedetails[0]->tdp_mandatory_courses_compl;
            $tdp_mandatory_courses_asperworkarea_compl = $empcoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl;
            $mdp_mandatory_courses_compl = $empcoursedetails[0]->mdp_mandatory_courses_compl;
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->empcode,
                'subject' => "Details of Vidyakosh TDP/MDP Courses completed by NIC S&T Officers-Reg.",
                'name' => $value->name,
                'emails'  => $value->email,
                'designation' => $value->designation,
                'statepeerindexvalue' => $statepeerindexvalue,
                'nationalpeerindexvalue' => $nationalpeerindexvalue,
                'totalcourses' => $totalcourses,
                'tdp_mandatory_courses_compl' => $tdp_mandatory_courses_compl,
                'tdp_mandatory_courses_asperworkarea_compl' => $tdp_mandatory_courses_asperworkarea_compl,
                'mdp_mandatory_courses_compl' => $mdp_mandatory_courses_compl,
                'overallpeerindex' => $overallpeerindex,
                'stateid' => $stateid,
                'statecordinator' => $statecordinator,
                'hog_email' => $value->hog_email,
                'hogcode' => $value->hogcode,
            );
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function stateMailSend2023(Request $request)
    {
        $hogcode = $request->input('hogcode');
        $toemail = $request->input('email');
        $stateid = $request->input('stateid');
        $subject = $request->input('subject');
        $cc = $request->input('cc');
        $datastate = $this->stateuser2023Data($stateid, $hogcode);
        $datastate = json_decode($datastate);
        $admin_model = new Userdetail();
        $data = array(
            'toemail' => $toemail,
            //  'ccemail'=>$value[$cnt]->emails,
            'ccemail' => $cc[0],
            // 'toemail'=>"rkpathak@nic.in",
            //  'ccemail'=>"rajani@nic.in",
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $stateid,
            'stateuser' => $datastate,
        );
        Mail::send('backend.email.stateempemail2023', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->cc($data['ccemail']);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('sio_mail_history')->insert(['state_id' => $stateid, 'empcode' => $hogcode,]);
        // return redirect()->back()->with('success', 'Mail Send to '.$hogcode);
        return redirect()->back()->with('success', 'Mail Send Successfully');
    }
    public function stateMailSend2024(Request $request)
    {
        $hogcode = $request->input('hogcode');
        $toemail = $request->input('email');
        $stateid = $request->input('stateid');
        $subject = $request->input('subject');
        $cc = $request->input('cc');
        $datastate = $this->stateuser2024Data($stateid, $hogcode);
        $datastate = json_decode($datastate);
        $admin_model = new Userdetail();
        $data = array(
            'toemail' => $toemail,
            //  'ccemail'=>$value[$cnt]->emails,
            'ccemail' => $cc[0],
            // 'toemail'=>"rkpathak@nic.in",
            //  'ccemail'=>"rajani@nic.in",
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $stateid,
            'stateuser' => $datastate,
        );
        Mail::send('backend.email.stateempemail2024', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->cc($data['ccemail']);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('sio_mail_history')->insert(['state_id' => $stateid, 'empcode' => $hogcode,]);
        // return redirect()->back()->with('success', 'Mail Send to '.$hogcode);
        return redirect()->back()->with('success', 'Mail Send Successfully');
    }
    public function stateMailSend2025(Request $request)
    {
        $hogcode = $request->input('hogcode');
        $toemail = $request->input('email');
        $stateid = $request->input('stateid');
        $subject = $request->input('subject');
        $cc = $request->input('cc');
        $datastate = $this->stateuser2025Data($stateid, $hogcode);
        $datastate = json_decode($datastate);
        $admin_model = new Userdetail();
        $cc = explode(';', $cc[0]);
        $data = array(
            'toemail' => $toemail,
            'ccemail' =>  $cc[0],
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $stateid,
            'stateuser' => $datastate,
        );
        Mail::send('backend.email.stateempemail2025', $data, function ($message) use ($data, $cc) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->cc($cc);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('sio_mail_history')->insert(['state_id' => $stateid, 'empcode' => $hogcode,]);
        // return redirect()->back()->with('success', 'Mail Send to '.$hogcode);
        return redirect()->back()->with('success', 'Mail Send Successfully');
    }
    public function stateMailSend(Request $request)
    {
        $hogcode = $request->input('hogcode');
        $toemail = $request->input('email');
        $stateid = $request->input('stateid');
        $subject = $request->input('subject');
        $cc = $request->input('cc');
        $datastate = $this->stateuserData($stateid, $hogcode);
        $datastate = json_decode($datastate);
        $admin_model = new Userdetail();
        $data = array(
            'toemail' => $toemail,
            //  'ccemail'=>$value[$cnt]->emails,
            'ccemail' => $cc[0],
            // 'toemail'=>"rkpathak@nic.in",
            //  'ccemail'=>"rajani@nic.in",
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $stateid,
            'stateuser' => $datastate,
            'overallpeerindex' => $datastate->state_user[0]->overallpeerindex,
        );
        Mail::send('backend.email.stateempemail', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->cc($data['ccemail']);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('sio_mail_history')->insert(['state_id' => $stateid, 'empcode' => $hogcode,]);
        // return redirect()->back()->with('success', 'Mail Send to '.$hogcode);
        return redirect()->back()->with('success', 'Mail Send Successfully');
    }
    public function hodReporting2023Data($hodempcode)
    {
        $userChangeArr = array();
        $data = DB::table('digital_user_details as dud')
            ->leftjoin('users', 'users.emp_code', '=', 'dud.empcode')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'designations.id', '=', 'user_details.designation_id')
            ->select('users.emp_code as empcode', 'users.first_name', 'users.last_name', 'users.email', 'users.id as user_id', 'designations.designation as designationname', 'dud.hod_email', 'dud.hodempcode as hodcode', 'dud.hog_email', 'dud.hogempcode as hogcode')
            ->where('users.active', '=', 1)
            ->where('dud.hodempcode', '=', $hodempcode)
            ->whereIn('designations.id', [1, 2, 3, 4, 5, 6, 7, 8])
            // ->orderBy('designations.designation', 'ASC')
            ->orderBy('users.emp_code', 'ASC')
            ->get();
        // $admin_model = new Userdetail();
        // $data = $admin_model->hodemployee($hodempcode);
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            $completedcourses = DB::table('courses')
                ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                ->join('mandatory_course_list_pivot', 'mandatory_course_list_pivot.course_id', '=', 'courses.id')
                ->join('mandatory_courses_fresh', 'mandatory_courses_fresh.id', '=', 'mandatory_course_list_pivot.mandatory_courses_fresh_id')
                ->select('courses.id', 'courses.track_id', 'mandatory_courses_fresh.work_area', 'courses.title')
                ->where('certificates.user_id', '=', $value->user_id)
                ->where('mandatory_courses_fresh.mandatory_year', '2023')
                ->whereYear('certificates.created_at', '>=', '2023')
                ->get();
            $tdpwacoursescomp = $completedcourses->filter(function ($item) {
                return $item->work_area == 2 && $item->track_id == 1;
            })->keyBy('id');
            $tdpgencoursescomp = $completedcourses->filter(function ($item) {
                return $item->work_area == 1 && $item->track_id == 1;
            })->keyBy('id');
            $var3 = $tdpwacoursescomp;
            foreach ($var3 as $key => $value1) {
                if ($tdpgencoursescomp->count() > '4') {
                    $tdpgencoursescomp->forget($value1->id);
                } else {
                    foreach ($tdpgencoursescomp as $val1) {
                        $tdpwacoursescomp->forget($val1->id);
                    }
                }
            }
            $generalcoursestotal = $tdpgencoursescomp->count();
            $tdpasperdcoursestotal = $tdpwacoursescomp->count();
            $mdpmandcoursestotal = $completedcourses->filter(function ($item) {
                return $item->track_id == 2 && $item->work_area == 1;
            })->count();
            $mdpselcoursestotal = $completedcourses->filter(function ($item) {
                return $item->track_id == 2 && $item->work_area == 3;
            })->count();
            $othercourse = DB::table('certificates')
                ->where('certificates.user_id', '=', $value->user_id)
                ->whereYear('certificates.created_at', '>=', '2023')
                ->count();
            // $othercoursestotal = DB::table('courses')
            // ->join('certificates','certificates.course_id','=','courses.id')
            // ->whereNotIn('courses.id',function($query) {
            // return $query->select('course_id')->from('mandatory_course_list_pivot');
            // })
            // ->where('certificates.user_id','=',$value->user_id)
            // ->whereYear('certificates.created_at','2023')
            // ->count();
            $othercoursestotal = $othercourse - ($generalcoursestotal + $tdpasperdcoursestotal + $mdpmandcoursestotal + $mdpselcoursestotal);
            $mandatorycompletedtotal = ($generalcoursestotal + $tdpasperdcoursestotal + $mdpmandcoursestotal + $mdpselcoursestotal + $othercoursestotal);
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->empcode,
                'subject' => "Details of Vidyakosh TDP/MDP Courses completed by NIC S&T Officers-Reg.",
                'name' => $value->first_name . ' ' . $value->last_name,
                'emails'  => $value->email,
                'designation' => $value->designationname,
                'totalcourses' => $mandatorycompletedtotal,
                'tdp_mandatory_courses_compl' => $generalcoursestotal,
                'tdp_mandatory_courses_asperworkarea_compl' => $tdpasperdcoursestotal,
                'mdp_mandatory_courses_compl' => $mdpmandcoursestotal,
                'mdp_mandatory_sel_courses_compl' => $mdpselcoursestotal,
                'other_courses_completed' => $othercoursestotal,
                'stateid' => 44,
                'hod_email' => $value->hod_email,
                'hodcode' => $value->hodcode,
                'hog_email' => $value->hog_email,
                'hogcode' => $value->hogcode,
            );
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function hodReporting2024Data($hodempcode)
    {
        $userChangeArr = array();
        $data = DB::table('digital_user_details as dud')
            ->leftjoin('users', 'users.emp_code', '=', 'dud.empcode')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'designations.id', '=', 'user_details.designation_id')
            ->select('users.emp_code as empcode', 'users.first_name', 'users.last_name', 'users.email', 'users.id as user_id', 'designations.designation as designationname', 'dud.hod_email', 'dud.hodempcode as hodcode', 'dud.hog_email', 'dud.hogempcode as hogcode')
            ->where('users.active', '=', 1)
            ->where('dud.hodempcode', '=', $hodempcode)
            ->whereIn('designations.id', [1, 2, 3, 4, 5, 6, 7, 8])
            ->orderBy('users.emp_code', 'ASC')
            ->get();
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            // Get completed courses for the user
            $completedcourses = Course::with('lessons')
                ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                ->join('lessons', 'lessons.course_id', '=', 'courses.id')
                ->join('mandatory_course_list_pivot', 'mandatory_course_list_pivot.course_id', '=', 'courses.id')
                ->join('mandatory_courses_fresh', 'mandatory_courses_fresh.id', '=', 'mandatory_course_list_pivot.mandatory_courses_fresh_id')
                ->join('mandatory_designation_pivot', 'mandatory_designation_pivot.mandatory_courses_fresh_id', '=', 'mandatory_courses_fresh.id')
                ->select('courses.id', 'courses.track_id', 'mandatory_courses_fresh.work_area', 'courses.title', 'lessons.videominutes')
                ->where('certificates.user_id', '=', $value->user_id)
                ->where('mandatory_courses_fresh.mandatory_year', 2024)
                // ->whereYear('certificates.created_at','>=','2025')
                ->whereBetween('certificates.created_at', ['2024-04-01', '2025-06-30'])
                ->groupBy('courses.id')
                ->get();
            // Filter and calculate totals
            $tdpwacoursescomp = $completedcourses->filter(fn($item) => $item->work_area == 2 && $item->track_id == 1);
            $tdpgencoursescomp = $completedcourses->filter(fn($item) => $item->work_area == 1 && $item->track_id == 1);
            // Count total courses
            $generalcoursestotal = $tdpgencoursescomp->count();
            $tdpasperdcoursestotal = $tdpwacoursescomp->count();
            // Calculate the mandatory courses
            $mdpmandcoursestotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 1)->count();
            $mdpselcoursestotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 3)->count();
            // Calculate total mandatory courses
            $totalMandatoryCoursesCompleted = $generalcoursestotal + $mdpmandcoursestotal + $tdpasperdcoursestotal + $mdpselcoursestotal;
            $mandatoryCourses = $completedcourses->filter(
                fn($item) =>
                // TDP mandatory courses (work_area == 1, track_id == 1)
                (($item->work_area == 1 && $item->track_id == 1) || ($item->work_area == 2 && $item->track_id == 1)) ||
                    // MDP mandatory courses (work_area == 1, track_id == 2)
                    (($item->work_area == 1 && $item->track_id == 2) || ($item->work_area == 3 && $item->track_id == 2))
            );
            // Sum videominutes for all lessons in the filtered mandatory courses
            $videominutesTotal = $mandatoryCourses->sum(function ($course) {
                // For each course, sum the videominutes of all associated lessons
                return $course->lessons->sum('videominutes');
            });
            $videominutesFormatted = $this->formatVideoDuration($videominutesTotal);
            // Calculate other courses
            $othercourse = DB::table('certificates')
                ->where('certificates.user_id', '=', $value->user_id)
                // ->whereYear('certificates.created_at','>=','2025')
                ->whereBetween('certificates.created_at', ['2024-04-01', '2025-06-30'])
                ->count();
            // Calculate the total of other courses
            $othercoursestotal = max(0, $othercourse - (
                $generalcoursestotal +
                $tdpasperdcoursestotal +
                $mdpmandcoursestotal +
                $mdpselcoursestotal
            ));
            // Total mandatory courses completed
            $mandatorycompletedtotal = $generalcoursestotal + $tdpasperdcoursestotal + $mdpmandcoursestotal + $mdpselcoursestotal + $othercoursestotal;
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->empcode,
                'subject' => "Details of Vidyakosh TDP/MDP Courses completed by NIC S&T Officers-Reg.",
                'name' => $value->first_name . ' ' . $value->last_name,
                'emails'  => $value->email,
                'designation' => $value->designationname,
                'totalcourses' => $mandatorycompletedtotal,
                'tdp_mandatory_courses_compl' => $generalcoursestotal,
                'tdp_mandatory_courses_asperworkarea_compl' => $tdpasperdcoursestotal,
                'mdp_mandatory_courses_compl' => $mdpmandcoursestotal,
                'videominutes' => $videominutesFormatted,
                'total_mandatory_courses' => $totalMandatoryCoursesCompleted,
                'mdp_mandatory_sel_courses_compl' => $mdpselcoursestotal,
                'other_courses_completed' => $othercoursestotal,
                'stateid' => 44,
                'hod_email' => $value->hod_email,
                'hodcode' => $value->hodcode,
                'hog_email' => $value->hog_email,
                'hogcode' => $value->hogcode,
            );
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function hodReporting2025Data($hodempcode)
    {
        $userChangeArr = array();
        $data = DB::table('digital_user_details as dud')
            ->leftJoin('users', 'users.emp_code', '=', 'dud.empcode')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('designations', 'designations.id', '=', 'user_details.designation_id')
            ->select(
                'users.emp_code as empcode',
                'users.first_name',
                'users.last_name',
                'users.email',
                'users.id as user_id',
                'designations.designation as designationname',
                'designations.priority',
                'dud.hod_email',
                'dud.hodempcode as hodcode',
                'dud.hog_email',
                'dud.hogempcode as hogcode'
            )
            ->where('users.active', 1)
            ->where('dud.hodempcode', $hodempcode)
            // ->orderBy('users.emp_code', 'ASC')
            ->orderBy('designations.priority', 'DESC')
            ->whereIn('designations.id', [1, 2, 3, 4, 5, 6, 7, 8, 12, 15, 16, 17, 18, 19, 20, 22, 23, 25, 26, 31, 33, 36, 37, 39, 40, 41]);
        $i = 1;
        $state_user = array();
        foreach ($data->get() as $ids => $value) {
            // Get completed courses for the user
            $completedcourses = Course::with('lessons')
                ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                ->join('lessons', 'lessons.course_id', '=', 'courses.id')
                ->join('mandatory_course_list_pivot', 'mandatory_course_list_pivot.course_id', '=', 'courses.id')
                ->join('mandatory_courses_fresh', 'mandatory_courses_fresh.id', '=', 'mandatory_course_list_pivot.mandatory_courses_fresh_id')
                ->join('mandatory_designation_pivot', 'mandatory_designation_pivot.mandatory_courses_fresh_id', '=', 'mandatory_courses_fresh.id')
                ->select('courses.id', 'courses.track_id', 'mandatory_courses_fresh.work_area', 'courses.title', 'lessons.videominutes', 'mandatory_courses_fresh.duration')
                ->where('certificates.user_id', '=', $value->user_id)
                ->where('mandatory_courses_fresh.mandatory_year', 2025)
                // ->whereYear('certificates.created_at','>=','2025')
                ->whereBetween('certificates.created_at', ['2025-07-01', '2026-03-30'])
                ->groupBy('courses.id')
                ->get();
            // Filter and calculate totals
            $tdpwacoursescomp = $completedcourses->filter(fn($item) => $item->work_area == 2 && $item->track_id == 1);
            $tdpvideominutesTotal = $tdpwacoursescomp->sum('duration');
            $tdpMandatorySelectionDuration = $this->formatVideoDuration($tdpvideominutesTotal);
            $tdpgencoursescomp = $completedcourses->filter(fn($item) => $item->work_area == 1 && $item->track_id == 1);
            $tdpvideominutesTotal = $tdpgencoursescomp->sum('duration');
            $tdpMandatoryDuration = $this->formatVideoDuration($tdpvideominutesTotal);
            // Count total courses
            $generalcoursestotal = $tdpgencoursescomp->count();
            $tdpasperdcoursestotal = $tdpwacoursescomp->count();
            // Calculate the mandatory courses
            $mdpmandcoursestotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 1)->count();
            $mdpmandcoursesDuration = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 1);
            $mdtvideominutesTotal = $mdpmandcoursesDuration->sum('duration');
            $mdpMandatoryDuration = $this->formatVideoDuration($mdtvideominutesTotal);
            $mdpselcoursestotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 3)->count();
            $mdpselcoursesSelectiontotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 3);
            $mdpselectionvideominutesTotal = $mdpselcoursesSelectiontotal->sum('duration');
            $mdpMandatorySelectionDuration = $this->formatVideoDuration($mdpselectionvideominutesTotal);
            // Calculate total mandatory courses
            $totalMandatoryCoursesCompleted = $generalcoursestotal + $mdpmandcoursestotal + $tdpasperdcoursestotal + $mdpselcoursestotal;
            $mandatoryCourses = $completedcourses->filter(
                fn($item) =>
                // TDP mandatory courses (work_area == 1, track_id == 1)
                (($item->work_area == 1 && $item->track_id == 1) || ($item->work_area == 2 && $item->track_id == 1)) ||
                    // MDP mandatory courses (work_area == 1, track_id == 2)
                    (($item->work_area == 1 && $item->track_id == 2) || ($item->work_area == 3 && $item->track_id == 2))
            );
            // Sum videominutes for all lessons in the filtered mandatory courses
            // $videominutesTotal = $mandatoryCourses->sum(function ($course) {
            //     // For each course, sum the videominutes of all associated lessons
            //     return $course->lessons->sum('videominutes');
            // });
            $videominutesTotal = $mandatoryCourses->sum('duration');
            $videominutesFormatted = $this->formatVideoDuration($videominutesTotal);
            // Calculate other courses
            $othercourse = DB::table('certificates')
                ->where('certificates.user_id', '=', $value->user_id)
                // ->whereYear('certificates.created_at','>=','2025')
                ->whereBetween('certificates.created_at', ['2025-07-01', '2026-03-30'])
                ->count();
            // Calculate the total of other courses
            $othercoursestotal = max(0, $othercourse - (
                $generalcoursestotal +
                $tdpasperdcoursestotal +
                $mdpmandcoursestotal +
                $mdpselcoursestotal
            ));
            // Total mandatory courses completed
            $mandatorycompletedtotal = $generalcoursestotal + $tdpasperdcoursestotal + $mdpmandcoursestotal + $mdpselcoursestotal + $othercoursestotal;
            $totalcorsesduration = "";
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->empcode,
                'subject' => "Status of elearning courses on Vidyakosh and iGOT platforms.",
                'name' => $value->first_name . ' ' . $value->last_name,
                'emails'  => $value->email,
                'designation' => $value->designationname,
                'totalcourses' => $mandatorycompletedtotal,
                'totalcorsesduration' => $totalcorsesduration,
                'tdp_mandatory_courses_compl' => $generalcoursestotal,
                'tdp_mandatory_courses_asperworkarea_compl' => $tdpasperdcoursestotal,
                'mdp_mandatory_courses_compl' => $mdpmandcoursestotal,
                'videominutes' => $videominutesFormatted,
                'total_mandatory_courses' => $totalMandatoryCoursesCompleted,
                'mdp_mandatory_sel_courses_compl' => $mdpselcoursestotal,
                'other_courses_completed' => $othercoursestotal,
                'tdp_mandatory_duration' => $tdpMandatoryDuration,
                'tdp_mandatory_selection_duration' => $tdpMandatorySelectionDuration,
                'mdp_mandatory_duration' => $mdpMandatoryDuration,
                'mdp_mandatory_selection_duration' => $mdpMandatorySelectionDuration,
                'stateid' => 44,
                'hod_email' => $value->hod_email,
                'hodcode' => $value->hodcode,
                'hog_email' => $value->hog_email . ';sajjad.a@nic.in;mnautiyal@gov.in',
                'hogcode' => $value->hogcode,
            );
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function hodReportingData($hodempcode)
    {
        $userChangeArr = array();
        // $stateuser= DB::table('digital_user_details')->where('empcode',$hodempcode)->get();
        $hoduser = DB::select('SELECT `name`,`empcode`,`email`,`designation`,`functional_role`,`division`,`state_name`,`hodcode`,`hod_name`,`hod_email`,`hogcode`,`hog_name`,`hog_email` from user_details_currentyear WHERE empcode=' . $hodempcode . '');
        $statequery = DB::select("SELECT
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_currentyear`  where state_id=44 and (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");
        if ($statequery[0]->totcoursecountsosb > 0 && $statequery[0]->totsosb > 0) {
            $statepeerindex_sosb = number_format($statequery[0]->totcoursecountsosb / $statequery[0]->totsosb, 2);
        } else {
            $statepeerindex_sosb = 0;
        }
        if ($statequery[0]->totcoursecountsta > 0 && $statequery[0]->totsta > 0) {
            $statepeerindex_sta = number_format($statequery[0]->totcoursecountsta / $statequery[0]->totsta, 2);
        } else {
            $statepeerindex_sta = 0;
        }
        if ($statequery[0]->totcoursecountstb > 0 && $statequery[0]->totstb > 0) {
            $statepeerindex_stb = number_format($statequery[0]->totcoursecountstb / $statequery[0]->totstb, 2);
        } else {
            $statepeerindex_stb = 0;
        }
        if ($statequery[0]->totcoursecountscb > 0 && $statequery[0]->totscb > 0) {
            $statepeerindex_scb = number_format($statequery[0]->totcoursecountscb / $statequery[0]->totscb, 2);
        } else {
            $statepeerindex_scb = 0;
        }
        if ($statequery[0]->totcoursecountscc > 0 && $statequery[0]->totscc > 0) {
            $statepeerindex_scc = number_format($statequery[0]->totcoursecountscc / $statequery[0]->totscc, 2);
        } else {
            $statepeerindex_scc = 0;
        }
        if ($statequery[0]->totcoursecountscd > 0 && $statequery[0]->totscd > 0) {
            $statepeerindex_scd = number_format($statequery[0]->totcoursecountscd / $statequery[0]->totscd, 2);
        } else {
            $statepeerindex_scd = 0;
        }
        if ($statequery[0]->totcoursecountsce > 0 && $statequery[0]->totsce > 0) {
            $statepeerindex_sce = number_format($statequery[0]->totcoursecountsce / $statequery[0]->totsce, 2);
        } else {
            $statepeerindex_sce = 0;
        }
        if ($statequery[0]->totcoursecountscf > 0 && $statequery[0]->totscf > 0) {
            $statepeerindex_scf = number_format($statequery[0]->totcoursecountscf / $statequery[0]->totscf, 2);
        } else {
            $statepeerindex_scf = 0;
        }
        $nationalquery = DB::select("SELECT
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_currentyear`  where (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and  designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");
        //dd($statesioemail[0]->totuser);
        if ($nationalquery[0]->totcoursecountsosb > 0 && $nationalquery[0]->totsosb > 0) {
            $nationalpeerindex_sosb = number_format($nationalquery[0]->totcoursecountsosb / $nationalquery[0]->totsosb, 2);
        } else {
            $nationalpeerindex_sosb = 0;
        }
        if ($nationalquery[0]->totcoursecountsta > 0 && $nationalquery[0]->totsta > 0) {
            $nationalpeerindex_sta = number_format($nationalquery[0]->totcoursecountsta / $nationalquery[0]->totsta, 2);
        } else {
            $nationalpeerindex_sta = 0;
        }
        if ($nationalquery[0]->totcoursecountstb > 0 && $nationalquery[0]->totstb > 0) {
            $nationalpeerindex_stb = number_format($nationalquery[0]->totcoursecountstb / $nationalquery[0]->totstb, 2);
        } else {
            $nationalpeerindex_stb = 0;
        }
        if ($nationalquery[0]->totcoursecountscb > 0 && $nationalquery[0]->totscb > 0) {
            $nationalpeerindex_scb = number_format($nationalquery[0]->totcoursecountscb / $nationalquery[0]->totscb, 2);
        } else {
            $nationalpeerindex_scb = 0;
        }
        if ($nationalquery[0]->totcoursecountscc > 0 && $nationalquery[0]->totscc > 0) {
            $nationalpeerindex_scc = number_format($nationalquery[0]->totcoursecountscc / $nationalquery[0]->totscc, 2);
        } else {
            $nationalpeerindex_scc = 0;
        }
        if ($nationalquery[0]->totcoursecountscd > 0 && $nationalquery[0]->totscd > 0) {
            $nationalpeerindex_scd = number_format($nationalquery[0]->totcoursecountscd / $nationalquery[0]->totscd, 2);
        } else {
            $nationalpeerindex_scd = 0;
        }
        if ($nationalquery[0]->totcoursecountsce > 0 && $nationalquery[0]->totsce > 0) {
            $nationalpeerindex_sce = number_format($nationalquery[0]->totcoursecountsce / $nationalquery[0]->totsce, 2);
        } else {
            $nationalpeerindex_sce = 0;
        }
        if ($nationalquery[0]->totcoursecountscf > 0 && $nationalquery[0]->totscf > 0) {
            $nationalpeerindex_scf = number_format($nationalquery[0]->totcoursecountscf / $nationalquery[0]->totscf, 2);
        } else {
            $nationalpeerindex_scf = 0;
        }
        $overallpeerindex = number_format($nationalquery[0]->totcoursecount / $nationalquery[0]->totuser, 2);
        $admin_model = new Userdetail();
        // $stateAdmindata = $admin_model->statevidyakoshAdmin($stateid);
        //  $statecordinator= $stateAdmindata->email;
        $data = $admin_model->hodemployee($hodempcode);
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            if ($value->designation == "Scientific Officer/Engineer-sb" || $value->designation == "Scientific Officer/Engineer-Sb") {
                $statepeerindexvalue = $statepeerindex_sosb;
                $nationalpeerindexvalue = $nationalpeerindex_sosb;
            } else if ($value->designation == "Scientific/Technical Assistant A") {
                $statepeerindexvalue = $statepeerindex_sta;
                $nationalpeerindexvalue = $nationalpeerindex_sta;
            } else if ($value->designation == "Scientific/Technical Assistant-B") {
                $statepeerindexvalue = $statepeerindex_stb;
                $nationalpeerindexvalue = $nationalpeerindex_stb;
            } else  if ($value->designation == "Scientist-B") {
                $statepeerindexvalue = $statepeerindex_scb;
                $nationalpeerindexvalue = $nationalpeerindex_scb;
            } else if ($value->designation == "Scientist-C") {
                $statepeerindexvalue = $statepeerindex_scc;
                $nationalpeerindexvalue = $nationalpeerindex_scc;
            } else if ($value->designation == "Scientist-D") {
                $statepeerindexvalue = $statepeerindex_scd;
                $nationalpeerindexvalue = $nationalpeerindex_scd;
            } else if ($value->designation == "Scientist-E") {
                $statepeerindexvalue = $statepeerindex_sce;
                $nationalpeerindexvalue = $nationalpeerindex_sce;
            } else if ($value->designation == "Scientist-F") {
                $statepeerindexvalue = $statepeerindex_scf;
                $nationalpeerindexvalue = $nationalpeerindex_scf;
            } else {
                $statepeerindexvalue = 0;
                $nationalpeerindexvalue = 0;
            }
            $overallpeerindex = $overallpeerindex;
            $empcoursedetails = $admin_model->employeeecoursedetails($value->user_id, $value->designation);
            $totalcourses = $empcoursedetails[0]->totalcourses;
            $tdp_mandatory_courses_compl = $empcoursedetails[0]->tdp_mandatory_courses_compl;
            $tdp_mandatory_courses_asperworkarea_compl = $empcoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl;
            $mdp_mandatory_courses_compl = $empcoursedetails[0]->mdp_mandatory_courses_compl;
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->empcode,
                'subject' => "Details of Vidyakosh TDP/MDP Courses completed by NIC S&T Officers-Reg.",
                'name' => $value->name,
                'emails'  => $value->email,
                'designation' => $value->designation,
                'statepeerindexvalue' => $statepeerindexvalue,
                'nationalpeerindexvalue' => $nationalpeerindexvalue,
                'totalcourses' => $totalcourses,
                'tdp_mandatory_courses_compl' => $tdp_mandatory_courses_compl,
                'tdp_mandatory_courses_asperworkarea_compl' => $tdp_mandatory_courses_asperworkarea_compl,
                'mdp_mandatory_courses_compl' => $mdp_mandatory_courses_compl,
                'overallpeerindex' => $overallpeerindex,
                'stateid' => 44,
                'hod_email' => $value->hod_email,
                'hodcode' => $value->hodcode,
                'hog_email' => $value->hog_email,
                'hogcode' => $value->hogcode,
            );
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function hqhodMailSend2023(Request $request)
    {
        $hodcode = $request->input('hodcode');
        $hogcode = $request->input('hogcode');
        $toemail = $request->input('email');
        $cc = $request->input('cc');
        $stateid = $request->input('stateid');
        $subject = $request->input('subject');
        $datastate = $this->hodReporting2023Data($hodcode);
        $datastate = json_decode($datastate);
        $admin_model = new Userdetail();
        $data = array(
            'toemail' => $toemail,
            'ccemail' => $cc[0],
            //'toemail'=>"manish.ranjan7466@supportgov.in",
            //    'ccemail'=>"vidya.kosh@nic.in",
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $stateid,
            'stateuser' => $datastate,
        );
        Mail::send('backend.email.hodreportemail2023', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->cc($data['ccemail']);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('hod_mail_history')->insert(['hod_id' => $hodcode]);
        //  DB::table('sio_mail_history')->insert(['state_id' => $stateid]);
        return redirect()->back()->with('success', 'Mail Send Successfully');
    }
    public function hqhodMailSend2024(Request $request)
    {
        $hodcode = $request->input('hodcode');
        $hogcode = $request->input('hogcode');
        $toemail = $request->input('email');
        $cc = $request->input('cc');
        $stateid = $request->input('stateid');
        $subject = $request->input('subject');
        $datastate = $this->hodReporting2024Data($hodcode);
        $datastate = json_decode($datastate);
        $admin_model = new Userdetail();
        $data = array(
            'toemail' => $toemail,
            'ccemail' => $cc[0],
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $stateid,
            'stateuser' => $datastate,
        );
        Mail::send('backend.email.hodreportemail2024', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->cc($data['ccemail']);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('hod_mail_history')->insert(['hod_id' => $hodcode]);
        return redirect()->back()->with('success', 'Mail Send Successfully');
    }
    public function hqhodMailSend2025(Request $request)
    {
        $hodcode = $request->input('hodcode');
        $hogcode = $request->input('hogcode');
        $toemail = $request->input('email');
        $cc = $request->input('cc');
        $stateid = $request->input('stateid');
        $subject = $request->input('subject');
        $datastate = $this->hodReporting2025Data($hodcode);
        $datastate = json_decode($datastate);
        $admin_model = new Userdetail();
        $cc = explode(';', $cc[0]);
        $data = array(
            'toemail' => $toemail,
            // 'ccemail' => $cc[0],
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $stateid,
            'stateuser' => $datastate,
        );
        Mail::send('backend.email.hodreportemail2025', $data, function ($message) use ($data, $cc) {
            $message->to($data['toemail'])->subject($data['subject']);
            // $message->cc($data['ccemail']);
            $message->cc($cc);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('hod_mail_history')->insert(['hod_id' => $hodcode]);
        return redirect()->back()->with('success', 'Mail Send Successfully');
    }
    public function hqhodMailSend(Request $request)
    {
        $hodcode = $request->input('hodcode');
        $hogcode = $request->input('hogcode');
        $toemail = $request->input('email');
        $cc = $request->input('cc');
        $stateid = $request->input('stateid');
        $subject = $request->input('subject');
        $datastate = $this->hodReportingData($hodcode);
        $datastate = json_decode($datastate);
        $admin_model = new Userdetail();
        $data = array(
            'toemail' => $toemail,
            'ccemail' => $cc[0],
            //'toemail'=>"manish.ranjan7466@supportgov.in",
            //    'ccemail'=>"vidya.kosh@nic.in",
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $stateid,
            'stateuser' => $datastate,
            'overallpeerindex' => $datastate->state_user[0]->overallpeerindex,
        );
        Mail::send('backend.email.hodreportemail', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->cc($data['ccemail']);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('hod_mail_history')->insert(['hod_id' => $hodcode]);
        //  DB::table('sio_mail_history')->insert(['state_id' => $stateid]);
        return redirect()->back()->with('success', 'Mail Send Successfully');
    }
    public function stateempreport()
    {
        $stateadminid = auth()->user()->id;
        $statid = DB::table('user_tracks')->where('user_id', $stateadminid)->first();
        $stateid = $statid->state_id;
        $statename = DB::table('states')->where('id', $stateid)->first();
        $admin_model = new Userdetail();
        $data = $admin_model->stateempdetailslist($stateid);
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            $usercoursedetails = $admin_model->usercoursedetails($value->user_id, $value->designation);
            $allocated = $admin_model->mdpallocated($value->designation);
            $tdpallocated = $admin_model->tdp_allocated($value->designation);
            $totalallocated = $allocated + $tdpallocated;
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->emp_code,
                'name' => $value->first_name . " " . $value->last_name,
                'emails'  => $value->email,
                'designation' => $value->designation,
                'allocated' => $allocated,
                'desigwisecompleted' => $usercoursedetails[0]->mdp_courses_compl,
                'desigwiseinprogress' => $usercoursedetails[0]->mdp_courses_progres,
                'tdpallocated' => $tdpallocated,
                'desigwisetdpcompleted' => $usercoursedetails[0]->tdp_mandatory_courses_compl + $usercoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl,
                'desigwiseinprogresstdp' => $usercoursedetails[0]->tdp_courses_progres,
                'totalallocated' => $totalallocated,
                'totalcompleted' => $usercoursedetails[0]->mdp_courses_compl + $usercoursedetails[0]->tdp_courses_compl,
                'totalprogress' => $usercoursedetails[0]->mdp_courses_progres + $usercoursedetails[0]->tdp_courses_progres,
                'othertdpcourses' => $usercoursedetails[0]->tdp_courses_compl - ($usercoursedetails[0]->tdp_mandatory_courses_compl + $usercoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl),
                'tdptotalcompcurrentyrar' =>  $usercoursedetails[0]->tdp_courses_compl,
                'othermdpcourses' => $usercoursedetails[0]->mdp_courses_compl - $usercoursedetails[0]->mdp_mandatory_courses_compl,
                'mdptotalcompcurrentyrar' => $usercoursedetails[0]->mdp_courses_compl,
                'totaltdpandmdp' => $usercoursedetails[0]->tdp_courses_compl + $usercoursedetails[0]->mdp_courses_compl,
            );
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        dd($state_user);
        return view('backend.reports.state-emp-report', compact('state_user', 'statename'));
    }
    public function staewisetotalandactiveuser()
    {
        $stateadminid = auth()->user()->id;
        $statid = DB::table('user_tracks')->where('user_id', $stateadminid)->first();
        $stateid = $statid->state_id;
        $statename = DB::table('states')->where('id', $stateid)->first();
        $admin_model = new Userdetail();
        $data = $admin_model->stateempdetailslist($stateid);
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            $usercoursedetails = $admin_model->usercoursedetails($value->user_id, $value->designation);
            $allocated = $admin_model->mdpallocated($value->designation);
            $tdpallocated = $admin_model->tdp_allocated($value->designation);
            $totalallocated = $allocated + $tdpallocated;
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->emp_code,
                'name' => $value->first_name . " " . $value->last_name,
                'emails'  => $value->email,
                'designation' => $value->designation,
                'allocated' => $allocated,
                'desigwisecompleted' => $usercoursedetails[0]->mdp_courses_compl,
                'desigwiseinprogress' => $usercoursedetails[0]->mdp_courses_progres,
                'tdpallocated' => $tdpallocated,
                'desigwisetdpcompleted' => $usercoursedetails[0]->tdp_mandatory_courses_compl + $usercoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl,
                'desigwiseinprogresstdp' => $usercoursedetails[0]->tdp_courses_progres,
                'totalallocated' => $totalallocated,
                'totalcompleted' => $usercoursedetails[0]->mdp_courses_compl + $usercoursedetails[0]->tdp_courses_compl,
                'totalprogress' => $usercoursedetails[0]->mdp_courses_progres + $usercoursedetails[0]->tdp_courses_progres,
                'othertdpcourses' => $usercoursedetails[0]->tdp_courses_compl - ($usercoursedetails[0]->tdp_mandatory_courses_compl + $usercoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl),
                'tdptotalcompcurrentyrar' =>  $usercoursedetails[0]->tdp_courses_compl,
                'othermdpcourses' => $usercoursedetails[0]->mdp_courses_compl - $usercoursedetails[0]->mdp_mandatory_courses_compl,
                'mdptotalcompcurrentyrar' => $usercoursedetails[0]->mdp_courses_compl,
                'totaltdpandmdp' => $usercoursedetails[0]->tdp_courses_compl + $usercoursedetails[0]->mdp_courses_compl,
            );
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        // dd($state_user);
        return view('backend.reports.state-emp-report', compact('state_user', 'statename'));
    }
    public function stateSummerycompandprogress()
    {
        $currentyear = Carbon::now()->format('Y');
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $state_emp_details = DB::select("SELECT `state_name`,count(empcode) totaluser,count(case when (mdp_courses_progres+tdp_courses_progres)>=1 and (mdp_courses_compl+tdp_courses_compl) <1 then  empcode else null end ) totalprogress,count(case when (mdp_courses_compl+tdp_courses_compl)>=1 then  empcode else null end ) totalcompuser FROM `user_details_2021` where designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') group by `state_name` order by state_name");
        $trainingArr = array();
        $cnt = 0;
        foreach ($state_emp_details as $key => $value) {
            $trArr['state'] = $value->state_name;
            $trArr['totaluser'] = $value->totaluser;
            $trArr['totalprogress'] = $value->totalprogress;
            $trArr['totalcompuser'] = $value->totalcompuser;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $toptenperformer = collect($trainingArr);
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'DESC')->pluck('year', 'id');
        return view('backend.reports.state-summery', compact('toptenperformer', 'year', 'yearData'));
    }
    public function stateSummerycompandprogressajaxcall(Request $request)
    {
        $year = $request->input('year_id');
        $state_emp_details = DB::select("SELECT `state_name`,count(empcode) totaluser,count(case when (mdp_courses_progres+tdp_courses_progres)>=1 and (mdp_courses_compl+tdp_courses_compl)<1  then  empcode else null end ) totalprogress,count(case when (mdp_courses_compl+tdp_courses_compl)>=1 then  empcode else null end ) totalcompuser FROM `user_details_2021` where designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') group by `state_name` order by state_name");
        $trainingArr = array();
        $cnt = 0;
        foreach ($state_emp_details as $key => $value) {
            $trArr['state'] = $value->state_name;
            $trArr['totaluser'] = $value->totaluser;
            $trArr['totalprogress'] = $value->totalprogress;
            $trArr['totalcompuser'] = $value->totalcompuser;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $statesummery = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($statesummery)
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
    public function statewiseSummerysonyearchange(Request $request)
    {
        $year = $request->input('year_id');
        $state = DB::table('states')->where('status', '1')->orderBy('state', 'asc')->get();
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($state as $key => $value) {
            $trArr['state'] = $value->state;
            $trArr['totaluser'] = $admin_model->totalUserStateWise($value->id);
            $trArr['totalprogress'] = $admin_model->totalUserEnrollStateWise($value->id, $year);
            $trArr['totalcompuser'] = $admin_model->totalUserCompStateWise($value->id, $year);
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $statesummery = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($statesummery)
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
    public function des_sosb_scb()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        //  $track = DB::table('user_tracks')->where('user_id',$studentid)->first();
        //  $track_id = $track->track_id;
        $desigwisetdpmdpcount = DB::select("SELECT  `state_name`,count(user_id) tot,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientific Officer/Engineer-SB'  then user_id else null end) destotsb,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and (`mdp_courses_compl`+`tdp_courses_compl`)<2 and designation ='Scientific Officer/Engineer-SB'  then user_id else null end) eqonesb,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=2 and (`mdp_courses_compl`+`tdp_courses_compl`)<=5 and designation ='Scientific Officer/Engineer-SB'  then user_id else null end)twoandfivesb,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=6 and (`mdp_courses_compl`+`tdp_courses_compl`)<=9 and designation ='Scientific Officer/Engineer-SB' then user_id else null end) sixandninesb,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>9 and designation ='Scientific Officer/Engineer-SB' then user_id else null end) grtninesb,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientist-B'  then user_id else null end) destotscb,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and (`mdp_courses_compl`+`tdp_courses_compl`)<2 and designation ='Scientist-B'  then user_id else null end) eqonescb,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=2 and (`mdp_courses_compl`+`tdp_courses_compl`)<=5 and designation ='Scientist-B'  then user_id else null end)twoandfivescb,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=6 and (`mdp_courses_compl`+`tdp_courses_compl`)<=9 and designation ='Scientist-B' then user_id else null end) sixandninescb,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>9 and designation ='Scientist-B' then user_id else null end) grtninescb  FROM `user_details_2021` where designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') GROUP by `state_name` order by state_name");
        $desisosbscaArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($desigwisetdpmdpcount as $key => $value) {
            $trArr['state_name'] = $value->state_name;
            $trArr['destotsb'] = $value->destotsb;
            $trArr['eqonesb'] = $value->eqonesb;
            $trArr['twoandfivesb'] = $value->twoandfivesb;
            $trArr['sixandninesb'] = $value->sixandninesb;
            $trArr['grtninesb'] = $value->grtninesb;
            $trArr['totalsb'] = $value->eqonesb + $value->twoandfivesb + $value->sixandninesb + $value->grtninesb;
            $trArr['destotscb'] = $value->destotscb;
            $trArr['eqonescb'] = $value->eqonescb;
            $trArr['twoandfivescb'] = $value->twoandfivescb;
            $trArr['sixandninescb'] = $value->sixandninescb;
            $trArr['grtninescb'] = $value->grtninescb;
            $trArr['totalscb'] = $value->eqonescb + $value->twoandfivescb + $value->sixandninescb + $value->grtninescb;
            $desisosbscaArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $desigwisetdpmdpcount = collect($desisosbscaArr);
        return view('backend.reports.sosb-scb', compact('desigwisetdpmdpcount'));
    }
    public function des_stA_stB()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        //  $track = DB::table('user_tracks')->where('user_id',$studentid)->first();
        //  $track_id = $track->track_id;
        $desigwisetdpmdpcount = DB::select("SELECT  `state_name`,count(user_id) tot,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientific/Technical Assistant A'  then user_id else null end) destotsta,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and (`mdp_courses_compl`+`tdp_courses_compl`)<2 and designation ='Scientific/Technical Assistant A'  then user_id else null end) eqonesta,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=2 and (`mdp_courses_compl`+`tdp_courses_compl`)<=5 and designation ='Scientific/Technical Assistant A'  then user_id else null end)twoandfivesta,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=6 and (`mdp_courses_compl`+`tdp_courses_compl`)<=9 and designation ='Scientific/Technical Assistant A' then user_id else null end) sixandninesta,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>9 and designation ='Scientific/Technical Assistant A' then user_id else null end) grtninesta,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientific/Technical Assistant-B'  then user_id else null end) destotstb,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and (`mdp_courses_compl`+`tdp_courses_compl`)<2 and designation ='Scientific/Technical Assistant-B'  then user_id else null end) eqonestb,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=2 and (`mdp_courses_compl`+`tdp_courses_compl`)<=5 and designation ='Scientific/Technical Assistant-B'  then user_id else null end)twoandfivestb,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=6 and (`mdp_courses_compl`+`tdp_courses_compl`)<=9 and designation ='Scientific/Technical Assistant-B' then user_id else null end) sixandninestb,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>9 and designation ='Scientific/Technical Assistant-B' then user_id else null end) grtninestb  FROM `user_details_2021` where designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') GROUP by `state_name` order by state_name");
        $desisosbscaArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($desigwisetdpmdpcount as $key => $value) {
            $trArr['state_name'] = $value->state_name;
            $trArr['destotsta'] = $value->destotsta;
            $trArr['eqonesta'] = $value->eqonesta;
            $trArr['twoandfivesta'] = $value->twoandfivesta;
            $trArr['sixandninesta'] = $value->sixandninesta;
            $trArr['grtninesta'] = $value->grtninesta;
            $trArr['totalsta'] = $value->eqonesta + $value->twoandfivesta + $value->sixandninesta + $value->grtninesta;
            $trArr['destotstb'] = $value->destotstb;
            $trArr['eqonestb'] = $value->eqonestb;
            $trArr['twoandfivestb'] = $value->twoandfivestb;
            $trArr['sixandninestb'] = $value->sixandninestb;
            $trArr['grtninestb'] = $value->grtninestb;
            $trArr['totalstb'] = $value->eqonestb + $value->twoandfivestb + $value->sixandninestb + $value->grtninestb;
            $desisosbscaArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $desigwisetdpmdpcount = collect($desisosbscaArr);
        return view('backend.reports.sta-stb', compact('desigwisetdpmdpcount'));
    }
    public function des_scC_scD()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        //  $track = DB::table('user_tracks')->where('user_id',$studentid)->first();
        //  $track_id = $track->track_id;
        $desigwisetdpmdpcount = DB::select("SELECT  `state_name`,count(user_id) tot,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientist-C'  then user_id else null end) destotscc,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and (`mdp_courses_compl`+`tdp_courses_compl`)<2 and designation ='Scientist-C'  then user_id else null end) eqonescc,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=2 and (`mdp_courses_compl`+`tdp_courses_compl`)<=5 and designation ='Scientist-C'  then user_id else null end)twoandfivescc,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=6 and (`mdp_courses_compl`+`tdp_courses_compl`)<=9 and designation ='Scientist-C' then user_id else null end) sixandninescc,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>9 and designation ='Scientist-C' then user_id else null end) grtninescc,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientist-D'  then user_id else null end) destotscd,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and (`mdp_courses_compl`+`tdp_courses_compl`)<2 and designation ='Scientist-D'  then user_id else null end) eqonescd,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=2 and (`mdp_courses_compl`+`tdp_courses_compl`)<=5 and designation ='Scientist-D'  then user_id else null end)twoandfivescd,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=6 and (`mdp_courses_compl`+`tdp_courses_compl`)<=9 and designation ='Scientist-D' then user_id else null end) sixandninescd,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>9 and designation ='Scientist-D' then user_id else null end) grtninescd  FROM `user_details_2021` where designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') GROUP by `state_name` order by state_name");
        $desisosbscaArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($desigwisetdpmdpcount as $key => $value) {
            $trArr['state_name'] = $value->state_name;
            $trArr['destotscc'] = $value->destotscc;
            $trArr['eqonescc'] = $value->eqonescc;
            $trArr['twoandfivescc'] = $value->twoandfivescc;
            $trArr['sixandninescc'] = $value->sixandninescc;
            $trArr['grtninescc'] = $value->grtninescc;
            $trArr['totalscc'] = $value->eqonescc + $value->twoandfivescc + $value->sixandninescc + $value->grtninescc;
            $trArr['destotscd'] = $value->destotscd;
            $trArr['eqonescd'] = $value->eqonescd;
            $trArr['twoandfivescd'] = $value->twoandfivescd;
            $trArr['sixandninescd'] = $value->sixandninescd;
            $trArr['grtninescd'] = $value->grtninescd;
            $trArr['totalscd'] = $value->eqonescd + $value->twoandfivescd + $value->sixandninescd + $value->grtninescd;
            $desisosbscaArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $desigwisetdpmdpcount = collect($desisosbscaArr);
        return view('backend.reports.scc-scd', compact('desigwisetdpmdpcount'));
    }
    public function des_scE_scF()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        //  $track = DB::table('user_tracks')->where('user_id',$studentid)->first();
        //  $track_id = $track->track_id;
        $desigwisetdpmdpcount = DB::select("SELECT  `state_name`,count(user_id) tot,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientist-E'  then user_id else null end) destotsce,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and (`mdp_courses_compl`+`tdp_courses_compl`)<2 and designation ='Scientist-E'  then user_id else null end) eqonesce,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=2 and (`mdp_courses_compl`+`tdp_courses_compl`)<=5 and designation ='Scientist-E'  then user_id else null end)twoandfivesce,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=6 and (`mdp_courses_compl`+`tdp_courses_compl`)<=9 and designation ='Scientist-E' then user_id else null end) sixandninesce,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>9 and designation ='Scientist-E' then user_id else null end) grtninesce,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientist-F'  then user_id else null end) destotscf,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and (`mdp_courses_compl`+`tdp_courses_compl`)<2 and designation ='Scientist-F'  then user_id else null end) eqonescf,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=2 and (`mdp_courses_compl`+`tdp_courses_compl`)<=5 and designation ='Scientist-F'  then user_id else null end)twoandfivescf,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=6 and (`mdp_courses_compl`+`tdp_courses_compl`)<=9 and designation ='Scientist-F' then user_id else null end) sixandninescf,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>9 and designation ='Scientist-F' then user_id else null end) grtninescf  FROM `user_details_2021` where designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') GROUP by `state_name` order by state_name");
        $desisosbscaArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($desigwisetdpmdpcount as $key => $value) {
            $trArr['state_name'] = $value->state_name;
            $trArr['destotsce'] = $value->destotsce;
            $trArr['eqonesce'] = $value->eqonesce;
            $trArr['twoandfivesce'] = $value->twoandfivesce;
            $trArr['sixandninesce'] = $value->sixandninesce;
            $trArr['grtninesce'] = $value->grtninesce;
            $trArr['totalsce'] = $value->eqonesce + $value->twoandfivesce + $value->sixandninesce + $value->grtninesce;
            $trArr['destotscf'] = $value->destotscf;
            $trArr['eqonescf'] = $value->eqonescf;
            $trArr['twoandfivescf'] = $value->twoandfivescf;
            $trArr['sixandninescf'] = $value->sixandninescf;
            $trArr['grtninescf'] = $value->grtninescf;
            $trArr['totalscf'] = $value->eqonescf + $value->twoandfivescf + $value->sixandninescf + $value->grtninescf;
            $desisosbscaArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $desigwisetdpmdpcount = collect($desisosbscaArr);
        return view('backend.reports.sce-scf', compact('desigwisetdpmdpcount'));
    }
    public function employeeperformance2023Data()
    {
        $designation = auth()->user()->designation->first();
        $all = DB::table('mandatory_course_requirement')
            ->where('designations_id', $designation->id)
            ->where('year', '2023')
            ->get();
        $tdpmandtotal = $all->filter(function ($item) {
            return $item->track_id == 1 && $item->type == 1;
        })->first();
        $tdpasperdtotal = $all->filter(function ($item) {
            return $item->track_id == 1 && $item->type == 2;
        })->first();
        $mdpmandtotal = $all->filter(function ($item) {
            return $item->track_id == 2 && $item->type == 1;
        })->first();
        $mdpselcoutotal = $all->filter(function ($item) {
            return $item->track_id == 2 && $item->type == 3;
        })->first();
        $mandatorycoursestotal = ($tdpmandtotal->requirement_count + $tdpasperdtotal->requirement_count + $mdpmandtotal->requirement_count + $mdpselcoutotal->requirement_count);
        $completedcourses = DB::table('courses')
            ->join('certificates', 'certificates.course_id', '=', 'courses.id')
            ->join('mandatory_course_list_pivot', 'mandatory_course_list_pivot.course_id', '=', 'courses.id')
            ->join('mandatory_courses_fresh', 'mandatory_courses_fresh.id', '=', 'mandatory_course_list_pivot.mandatory_courses_fresh_id')
            ->select('courses.id', 'courses.track_id', 'mandatory_courses_fresh.work_area', 'courses.title')
            ->where('certificates.user_id', '=', auth()->user()->id)
            ->where('mandatory_courses_fresh.mandatory_year', '2023')
            ->whereYear('certificates.created_at', '>=', '2023')
            ->get();
        $tdpwacoursescomp = $completedcourses->filter(function ($item) {
            return $item->work_area == 2 && $item->track_id == 1;
        })->keyBy('id');
        $tdpgencoursescomp = $completedcourses->filter(function ($item) {
            return $item->work_area == 1 && $item->track_id == 1;
        })->keyBy('id');
        $var3 = $tdpwacoursescomp;
        foreach ($var3 as $key => $value) {
            if ($tdpgencoursescomp->count() > $tdpmandtotal->requirement_count) {
                $tdpgencoursescomp->forget($value->id);
            } else {
                foreach ($tdpgencoursescomp as $val1) {
                    $tdpwacoursescomp->forget($val1->id);
                }
            }
        }
        $generalcoursestotal = $tdpgencoursescomp->count();
        $tdpasperdcoursestotal = $tdpwacoursescomp->count();
        $mdpmandcoursestotal = $completedcourses->filter(function ($item) {
            return $item->track_id == 2 && $item->work_area == 1;
        })->count();
        $mdpselcoursestotal = $completedcourses->filter(function ($item) {
            return $item->track_id == 2 && $item->work_area == 3;
        })->count();
        // $othercoursestotal = DB::table('courses')
        //                 ->join('certificates','certificates.course_id','=','courses.id')
        //                 ->whereNotIn('courses.id',function($query) {
        //                 return $query->select('course_id')->from('mandatory_course_list_pivot');
        //                 })
        //                 ->where('certificates.user_id','=',auth()->user()->id)
        //                 ->whereYear('certificates.created_at','2023')
        //                 ->count();
        $othercourse = DB::table('certificates')
            ->where('certificates.user_id', '=', auth()->user()->id)
            ->whereYear('certificates.created_at', '>=', '2023')
            ->count();
        $othercoursestotal = $othercourse - ($generalcoursestotal + $tdpasperdcoursestotal + $mdpmandcoursestotal + $mdpselcoursestotal);
        $mandatorycompletedtotal = ($generalcoursestotal + $tdpasperdcoursestotal + $mdpmandcoursestotal + $mdpselcoursestotal + $othercoursestotal);
        return view('backend.viewperformance.userperformanceindex', compact('tdpmandtotal', 'tdpasperdtotal', 'mdpmandtotal', 'mdpselcoutotal', 'generalcoursestotal', 'tdpasperdcoursestotal', 'mdpmandcoursestotal', 'mdpselcoursestotal', 'mandatorycoursestotal', 'mandatorycompletedtotal', 'othercoursestotal'));
    }
    public function employeeperformance2024Data()
    {
        $user_id = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $user_id)->first();
        $designation_id =  $studentdetail->designation_id;
        $completedcourses = Course::with('lessons')
            ->join('certificates', 'certificates.course_id', '=', 'courses.id')
            ->join('lessons', 'lessons.course_id', '=', 'courses.id')
            ->join('mandatory_course_list_pivot', 'mandatory_course_list_pivot.course_id', '=', 'courses.id')
            ->join('mandatory_courses_fresh', 'mandatory_courses_fresh.id', '=', 'mandatory_course_list_pivot.mandatory_courses_fresh_id')
            ->join('mandatory_designation_pivot', 'mandatory_designation_pivot.mandatory_courses_fresh_id', '=', 'mandatory_courses_fresh.id')
            ->select('courses.id', 'courses.track_id', 'mandatory_courses_fresh.work_area', 'courses.title', 'lessons.videominutes')
            ->where('certificates.user_id', '=', $user_id)
            ->where('mandatory_designation_pivot.designations_id', $designation_id)
            ->where('mandatory_courses_fresh.mandatory_year', 2024)
            ->whereBetween('certificates.created_at', ['2024-04-01', '2025-07-31'])
            ->groupBy('courses.id')
            ->get();
        // Filter and calculate totals
        $tdpwacoursescomp = $completedcourses->filter(fn($item) => $item->work_area == 2 && $item->track_id == 1);
        $tdpgencoursescomp = $completedcourses->filter(fn($item) => $item->work_area == 1 && $item->track_id == 1);
        // Count total courses
        $generalcoursestotal = $tdpgencoursescomp->count();
        $tdpasperdcoursestotal = $tdpwacoursescomp->count();
        // Calculate the mandatory courses
        $mdpmandcoursestotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 1)->count();
        $mdpselcoursestotal = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 3)->count();
        // Calculate total mandatory courses
        $totalMandatoryCoursesCompleted = $generalcoursestotal + $mdpmandcoursestotal + $tdpasperdcoursestotal + $mdpselcoursestotal;
        $mandatoryCourses = $completedcourses->filter(
            fn($item) =>
            // TDP mandatory courses (work_area == 1, track_id == 1)
            (($item->work_area == 1 && $item->track_id == 1) || ($item->work_area == 2 && $item->track_id == 1)) ||
                // MDP mandatory courses (work_area == 1, track_id == 2)
                (($item->work_area == 1 && $item->track_id == 2) || ($item->work_area == 3 && $item->track_id == 2))
        );
        // Sum videominutes for all lessons in the filtered mandatory courses
        $videominutesTotal = $mandatoryCourses->sum(function ($course) {
            // For each course, sum the videominutes of all associated lessons
            return $course->lessons->sum('videominutes');
        });
        $videominutesFormatted = $this->formatVideoDuration($videominutesTotal);
        // Calculate other courses
        $othercourse = DB::table('certificates')
            ->where('certificates.user_id', '=', $user_id)
            ->whereBetween('certificates.created_at', ['2024-04-01', '2025-07-31'])
            ->count();
        // Calculate the total of other courses
        $othercoursestotal = max(0, $othercourse - (
            $generalcoursestotal +
            $tdpasperdcoursestotal +
            $mdpmandcoursestotal +
            $mdpselcoursestotal
        ));
        // Total mandatory courses completed
        $mandatorycompletedtotal = $generalcoursestotal + $tdpasperdcoursestotal + $mdpmandcoursestotal + $mdpselcoursestotal + $othercoursestotal;
        return view('backend.viewperformance.userperformanceindex_2024', compact('mandatorycompletedtotal', 'generalcoursestotal', 'tdpasperdcoursestotal', 'mdpmandcoursestotal', 'videominutesFormatted', 'mdpselcoursestotal', 'othercoursestotal', 'designation_id', 'totalMandatoryCoursesCompleted'));
    }
    public function employeeperformanceData()
    {
        $userChangeArr = array();
        // $stateuser= DB::table('digital_user_details')->where('empcode',$hodempcode)->get();
        $userid = auth()->user()->id;
        $state_id = DB::select("SELECT state_id from user_details_currentyear where user_id=$userid");
        if (!empty($state_id)) {
            $state_id = $state_id[0]->state_id;
            $statequery = DB::select("SELECT
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_currentyear`  where state_id=$state_id and (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");
            if ($statequery[0]->totcoursecountsosb > 0 && $statequery[0]->totsosb > 0) {
                $statepeerindex_sosb = number_format($statequery[0]->totcoursecountsosb / $statequery[0]->totsosb, 2);
            } else {
                $statepeerindex_sosb = 0;
            }
            if ($statequery[0]->totcoursecountsta > 0 && $statequery[0]->totsta > 0) {
                $statepeerindex_sta = number_format($statequery[0]->totcoursecountsta / $statequery[0]->totsta, 2);
            } else {
                $statepeerindex_sta = 0;
            }
            if ($statequery[0]->totcoursecountstb > 0 && $statequery[0]->totstb > 0) {
                $statepeerindex_stb = number_format($statequery[0]->totcoursecountstb / $statequery[0]->totstb, 2);
            } else {
                $statepeerindex_stb = 0;
            }
            if ($statequery[0]->totcoursecountscb > 0 && $statequery[0]->totscb > 0) {
                $statepeerindex_scb = number_format($statequery[0]->totcoursecountscb / $statequery[0]->totscb, 2);
            } else {
                $statepeerindex_scb = 0;
            }
            if ($statequery[0]->totcoursecountscc > 0 && $statequery[0]->totscc > 0) {
                $statepeerindex_scc = number_format($statequery[0]->totcoursecountscc / $statequery[0]->totscc, 2);
            } else {
                $statepeerindex_scc = 0;
            }
            if ($statequery[0]->totcoursecountscd > 0 && $statequery[0]->totscd > 0) {
                $statepeerindex_scd = number_format($statequery[0]->totcoursecountscd / $statequery[0]->totscd, 2);
            } else {
                $statepeerindex_scd = 0;
            }
            if ($statequery[0]->totcoursecountsce > 0 && $statequery[0]->totsce > 0) {
                $statepeerindex_sce = number_format($statequery[0]->totcoursecountsce / $statequery[0]->totsce, 2);
            } else {
                $statepeerindex_sce = 0;
            }
            if ($statequery[0]->totcoursecountscf > 0 && $statequery[0]->totscf > 0) {
                $statepeerindex_scf = number_format($statequery[0]->totcoursecountscf / $statequery[0]->totscf, 2);
            } else {
                $statepeerindex_scf = 0;
            }
            $nationalquery = DB::select("SELECT
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_currentyear`  where (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and  designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");
            //dd($statesioemail[0]->totuser);
            if ($nationalquery[0]->totcoursecountsosb > 0 && $nationalquery[0]->totsosb > 0) {
                $nationalpeerindex_sosb = number_format($nationalquery[0]->totcoursecountsosb / $nationalquery[0]->totsosb, 2);
            } else {
                $nationalpeerindex_sosb = 0;
            }
            if ($nationalquery[0]->totcoursecountsta > 0 && $nationalquery[0]->totsta > 0) {
                $nationalpeerindex_sta = number_format($nationalquery[0]->totcoursecountsta / $nationalquery[0]->totsta, 2);
            } else {
                $nationalpeerindex_sta = 0;
            }
            if ($nationalquery[0]->totcoursecountstb > 0 && $nationalquery[0]->totstb > 0) {
                $nationalpeerindex_stb = number_format($nationalquery[0]->totcoursecountstb / $nationalquery[0]->totstb, 2);
            } else {
                $nationalpeerindex_stb = 0;
            }
            if ($nationalquery[0]->totcoursecountscb > 0 && $nationalquery[0]->totscb > 0) {
                $nationalpeerindex_scb = number_format($nationalquery[0]->totcoursecountscb / $nationalquery[0]->totscb, 2);
            } else {
                $nationalpeerindex_scb = 0;
            }
            if ($nationalquery[0]->totcoursecountscc > 0 && $nationalquery[0]->totscc > 0) {
                $nationalpeerindex_scc = number_format($nationalquery[0]->totcoursecountscc / $nationalquery[0]->totscc, 2);
            } else {
                $nationalpeerindex_scc = 0;
            }
            if ($nationalquery[0]->totcoursecountscd > 0 && $nationalquery[0]->totscd > 0) {
                $nationalpeerindex_scd = number_format($nationalquery[0]->totcoursecountscd / $nationalquery[0]->totscd, 2);
            } else {
                $nationalpeerindex_scd = 0;
            }
            if ($nationalquery[0]->totcoursecountsce > 0 && $nationalquery[0]->totsce > 0) {
                $nationalpeerindex_sce = number_format($nationalquery[0]->totcoursecountsce / $nationalquery[0]->totsce, 2);
            } else {
                $nationalpeerindex_sce = 0;
            }
            if ($nationalquery[0]->totcoursecountscf > 0 && $nationalquery[0]->totscf > 0) {
                $nationalpeerindex_scf = number_format($nationalquery[0]->totcoursecountscf / $nationalquery[0]->totscf, 2);
            } else {
                $nationalpeerindex_scf = 0;
            }
            $overallpeerindex = number_format($nationalquery[0]->totcoursecount / $nationalquery[0]->totuser, 2);
            $admin_model = new Userdetail();
            // $stateAdmindata = $admin_model->statevidyakoshAdmin($stateid);
            //  $statecordinator= $stateAdmindata->email;
            $data = $admin_model->employeedetails(auth()->user()->id);
            $i = "1";
            $state_user = array();
            foreach ($data as $ids => $value) {
                if ($value->designation == "Scientific Officer/Engineer-sb" || $value->designation == "Scientific Officer/Engineer-Sb") {
                    $statepeerindexvalue = $statepeerindex_sosb;
                    $nationalpeerindexvalue = $nationalpeerindex_sosb;
                } else if ($value->designation == "Scientific/Technical Assistant A") {
                    $statepeerindexvalue = $statepeerindex_sta;
                    $nationalpeerindexvalue = $nationalpeerindex_sta;
                } else if ($value->designation == "Scientific/Technical Assistant-B") {
                    $statepeerindexvalue = $statepeerindex_stb;
                    $nationalpeerindexvalue = $nationalpeerindex_stb;
                } else  if ($value->designation == "Scientist-B") {
                    $statepeerindexvalue = $statepeerindex_scb;
                    $nationalpeerindexvalue = $nationalpeerindex_scb;
                } else if ($value->designation == "Scientist-C") {
                    $statepeerindexvalue = $statepeerindex_scc;
                    $nationalpeerindexvalue = $nationalpeerindex_scc;
                } else if ($value->designation == "Scientist-D") {
                    $statepeerindexvalue = $statepeerindex_scd;
                    $nationalpeerindexvalue = $nationalpeerindex_scd;
                } else if ($value->designation == "Scientist-E") {
                    $statepeerindexvalue = $statepeerindex_sce;
                    $nationalpeerindexvalue = $nationalpeerindex_sce;
                } else if ($value->designation == "Scientist-F") {
                    $statepeerindexvalue = $statepeerindex_scf;
                    $nationalpeerindexvalue = $nationalpeerindex_scf;
                } else {
                    $statepeerindexvalue = 0;
                    $nationalpeerindexvalue = 0;
                }
                $overallpeerindex = $overallpeerindex;
                $empcoursedetails = $admin_model->employeeecoursedetails($value->user_id, $value->designation);
                $allocated = $admin_model->mdpallocated($value->designation);
                $tdpallocated = $admin_model->tdp_allocated($value->designation);
                $totalallocated = $allocated + $tdpallocated;
                $totalcourses = $empcoursedetails[0]->totalcourses;
                $tdp_mandatory_courses_compl = $empcoursedetails[0]->tdp_mandatory_courses_compl;
                $tdp_mandatory_courses_asperworkarea_compl = $empcoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl;
                $mdp_mandatory_courses_compl = $empcoursedetails[0]->mdp_mandatory_courses_compl;
                $tdp_tot_courses_compl = $empcoursedetails[0]->tdp_courses_compl;
                $mdp_tot_courses_compl = $empcoursedetails[0]->mdp_courses_compl;
                $othertdpcourses = $empcoursedetails[0]->tdp_courses_compl - $tdp_mandatory_courses_compl - $tdp_mandatory_courses_asperworkarea_compl;
                $othermddpcourses = $mdp_tot_courses_compl - $mdp_mandatory_courses_compl;
                $mdp_total_mandatory = $empcoursedetails[0]->mdp_total_mandatory;
                $tdp_total_mandatory = $empcoursedetails[0]->tdp_total_mandatory;
                $tdp_asperworkarea_mandatory = $empcoursedetails[0]->tdp_asperworkarea_mandatory;
                $totmandatorytobecompleted = $mdp_total_mandatory + $tdp_total_mandatory + $tdp_asperworkarea_mandatory;
                $state_user[$ids] = array(
                    'srno'  => $i,
                    'emp_code'  => $value->empcode,
                    'subject' => "Details of Vidyakosh TDP/MDP Courses pursuing/completed by NIC S&T Officers-Reg.",
                    'name' => $value->name,
                    'emails'  => $value->email,
                    'designation' => $value->designation,
                    'statepeerindexvalue' => $statepeerindexvalue,
                    'nationalpeerindexvalue' => $nationalpeerindexvalue,
                    'totalcourses' => $totalcourses,
                    'tdp_mandatory_courses_compl' => $tdp_mandatory_courses_compl,
                    'tdp_mandatory_courses_asperworkarea_compl' => $tdp_mandatory_courses_asperworkarea_compl,
                    'mdp_mandatory_courses_compl' => $mdp_mandatory_courses_compl,
                    'overallpeerindex' => $overallpeerindex,
                    'stateid' => $value->state_id,
                    'hod_email' => $value->hod_email,
                    'hodcode' => $value->hodcode,
                    'hog_email' => $value->hog_email,
                    'hogcode' => $value->hogcode,
                    'mdptobecompl' => $allocated,
                    'tdptobecomp' => $tdpallocated,
                    'othertdpcourses' => $othertdpcourses,
                    'othermddpcourses' => $othermddpcourses,
                    'mdp_total_mandatory' => $mdp_total_mandatory,
                    'tdp_total_mandatory' => $tdp_total_mandatory,
                    'tdp_asperworkarea_mandatory' => $tdp_asperworkarea_mandatory,
                    'totmandatorytobecompleted' => $totmandatorytobecompleted,
                    'userid' => auth()->user()->id,
                );
                $i++;
            }
            $userChangeArr['state_user'] = $state_user;
            // return json_encode($userChangeArr);
            return view('backend.userpeerindex', compact('userChangeArr'));
        } else {
            $userChangeArr['state_user'] = 0;
            return view('backend.userpeerindex', compact('userChangeArr'));
        }
    }
    public function mandatorycourseDetailsFilter($userid, $year, $trackid)
    {
        if ($trackid == 3) {
            $trackid = 0;
        } else {
            $trackid = $trackid;
        }
        $courses_list = DB::select("select a.mandatory_courses,a.id,a.course_id,a.track_id,a.title,a.compdate from (SELECT users.id,certificates.course_id,courses.track_id,courses.title,DATE_FORMAT(certificates.created_at, '%D-%M-%Y') as compdate,user_details.designation_id, case when certificates.course_id in(264,242,267,354,254,249,337,338,352,339,348,340,302,341,160,210,342,191,304,307,345,173,176,347,179,182,180,195,211,199,213,187,217,291,292,295,343,246,296,297,300,318,321,323,328,332,331,344,248,160,342) and user_details.designation_id < 8 then 1  when certificates.course_id in(288,287,285,286) and user_details.designation_id < 8 then 2  when certificates.course_id in(264,242,267,354,254,249,337,338,352,339) and user_details.designation_id =8  then 1   when certificates.course_id in(283,282,280,281,279,288,287,285,286) and user_details.designation_id =8 then 2  when certificates.course_id in(283,279) and user_details.designation_id =9 then 2 else 0  end as mandatory_courses FROM `users`join certificates on users.id=certificates.user_id join courses on courses.id=certificates.course_id join user_details on users.id=user_details.user_id  where  year(certificates.created_at)=$year and users.id= $userid  order by track_id,mandatory_courses desc) a where mandatory_courses=$trackid");
        return json_encode($courses_list);
    }
    public function subordinatereport()
    {
        $year = date('Y');
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $individualreport = DB::select("SELECT users.id,certificates.course_id,courses.track_id,courses.title,DATE_FORMAT(certificates.created_at, '%D-%M-%Y') as compdate,user_details.designation_id, case when certificates.course_id in(264,242,267,254,249,337,338,352,339,348,340,302,341,160,210,342,191,304,307,345,173,176,347,179,182,180,195,211,199,213,187,217,291,292,295,343,246,296,297,300,318,321,323,328,332,331,344,248,160,342) and user_details.designation_id < 8 then 1  when certificates.course_id in(288,287,285,286) and user_details.designation_id < 8 then 2  when certificates.course_id in(264,242,267,354,254,249,337,338,352,339) and user_details.designation_id =8  then 1   when certificates.course_id in(283,282,280,281,279,288,287,285,286) and user_details.designation_id =8 then 2  when certificates.course_id in(283,279) and user_details.designation_id =9 then 2 else 0  end as mandatory_courses FROM `users`join certificates on users.id=certificates.user_id join courses on courses.id=certificates.course_id join user_details on users.id=user_details.user_id  where  year(certificates.created_at)=$year and users.id= $studentid order by track_id,mandatory_courses desc ");
        $desisosbscaArr = array();
        $cnt = 0;
        foreach ($individualreport as $key => $value) {
            $trArr['id'] = $value->id;
            $trArr['course_id'] = $value->course_id;
            $trArr['track_id'] = $value->track_id;
            $trArr['title'] = $value->title;
            $trArr['created_at'] = $value->compdate;
            $trArr['mandatory_courses'] = $value->mandatory_courses;
            $desisosbscaArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $individualreport = collect($desisosbscaArr);
        return view('backend.reports.subordinatereport', compact('individualreport'));
    }
    public function getDataUpcoming(Request $request)
    {
        $studentid = auth()->user()->id;
        $empcode = auth()->user()->emp_code;
        $has_view = false;
        $has_delete = false;
        $has_edit = false;
        $has_publish = false;
        $has_unpublish = false;
        $tracks = "";
        $filter = 1;
        $tab = 1;
        if ($request->filter == "1") {
            $trainingFilter = 1;
        } else {
            $trainingFilter = 2;
        }
        if ($trainingFilter == 1) {
            $individualreport = DB::select("SELECT concat(first_name,' ' ,last_name) as name,YEAR(CURDATE()) as year,users.email,users.id,users.emp_code,user_details_2021.mdp_courses_compl,user_details_2021.mdp_mandatory_courses_compl,user_details_2021.tdp_courses_compl,user_details_2021.tdp_mandatory_courses_compl + user_details_2021.tdp_mandatory_courses_asperworkarea_compl as tdpmandatory FROM `users` join user_details on users.id=user_details.user_id join user_details_2021 on users.id=user_details_2021.user_id where user_details.reportingmanager_id=$empcode and user_details.designation_id <9");
        }
        if ($trainingFilter == 2) {
            $individualreport = DB::select("SELECT concat(first_name,' ' ,last_name) as name,YEAR(CURDATE())-1 as year,users.email,users.id,users.emp_code,user_details_2021.mdp_courses_compl,user_details_2021.mdp_mandatory_courses_compl,user_details_2021.tdp_courses_compl,user_details_2021.tdp_mandatory_courses_compl + user_details_2021.tdp_mandatory_courses_asperworkarea_compl as tdpmandatory FROM `users` join user_details on users.id=user_details.user_id join user_details_2021 on users.id=user_details_2021.user_id where user_details.reportingmanager_id=$empcode and user_details.designation_id <9");
        }
        //////////////////////////////////////////////
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        $trainingArr = array();
        $cnt = 0;
        foreach ($individualreport as $key => $value) {
            $trArr['year'] = $value->year;
            $trArr['id'] = $value->id;
            $trArr['name'] = $value->name;
            $trArr['emp_code'] = $value->emp_code;
            $trArr['email'] = $value->email;
            $trArr['mdp_courses_compl'] = $value->mdp_courses_compl;
            $trArr['mdp_mandatory_courses_compl'] = $value->mdp_mandatory_courses_compl;
            $trArr['tdp_courses_compl'] = $value->tdp_courses_compl;
            $trArr['tdpmandatory'] = $value->tdpmandatory;
            $trArr['other'] = $value->mdp_courses_compl +  $value->tdp_courses_compl - $value->mdp_mandatory_courses_compl - $value->tdpmandatory;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $trainings = collect($trainingArr);
        return DataTables::of($trainings)
            ->addIndexColumn()
            //  ->addColumn('tdp', function ($q) use ($has_publish,$has_unpublish, $request) {
            // 	$admin_models = new Userdetail();
            //     return '<a href="#" data-toggle="modal" data-element="" data-element2="" data-element3="1" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" style="color:blue">2</a>';
            // })
            ->addColumn('mdpmandatory', function ($q) use ($has_publish, $has_unpublish, $request) {
                $admin_models = new Userdetail();
                return '<a href="#" data-toggle="modal" year="' . $q->year . '" data-element="' . $q->id . '" data-element2="' . $q->emp_code . '" data-element3="2" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" style="color:blue">' . $q->mdp_mandatory_courses_compl . '</a>';
            })
            ->addColumn('tdpmandatory', function ($q) use ($has_publish, $has_unpublish, $request) {
                $admin_models = new Userdetail();
                return '<a href="#" data-toggle="modal" year="' . $q->year . '" data-element="' . $q->id . '" data-element2="' . $q->emp_code . '" data-element3="1" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" style="color:blue">' . $q->tdpmandatory . '</a>';
            })
            ->addColumn('other', function ($q) use ($has_publish, $has_unpublish, $request) {
                $admin_models = new Userdetail();
                return '<a href="#" data-toggle="modal" year="' . $q->year . '" data-element="' . $q->id . '" data-element2="' . $q->emp_code . '" data-element3="3" onclick="javascript: oncourse_count_click(this)" data-target="#myModal" style="color:blue">' . $q->other . '</a>';
            })
            ->rawColumns(['actions', 'image', 'tdp', 'tdpmandatory', 'mdpmandatory', 'other'])
            ->make();
    }
    public function InactiveStateEmpSendReport()
    {
        $statesio = DB::select('select s.state,s.id as sid,CONCAT(u.first_name," ",u.last_name) as employee_name,u.emp_code emp_code,u.email,ud.user_id,l.state_id  from users u inner join user_details ud on u.id= ud.user_id
                    INNER join locations l on l.id= ud.office_id
                    inner join states s on s.id= l.state_id where emp_code in (SELECT distinct hogempcode FROM `digital_user_details`) and ud.designation_id in (1,2,3,4,5,6,7,8,9) and  s.state!="Delhi HQ" order by s.state');
        return view('backend.reports.Inactivempstate-send-report', compact('statesio'));
    }
    public function stateinactiveuserData($stateid, $hogcode)
    {
        $userChangeArr = array();
        $statesioemail = DB::select('SELECT `name`,`empcode`,`email`,`designation`,`functional_role`,`division`,`state_name`,`hodcode`,`hod_name`,`hod_email`,`hogcode`,`hog_name`,`hog_email` from user_details_2021 WHERE state_id=' . $stateid . '');
        $statequery = DB::select("SELECT
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_2021`  where state_id=$stateid and (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");
        if ($statequery[0]->totcoursecountsosb > 0 && $statequery[0]->totsosb > 0) {
            $statepeerindex_sosb = number_format($statequery[0]->totcoursecountsosb / $statequery[0]->totsosb, 2);
        } else {
            $statepeerindex_sosb = 0;
        }
        if ($statequery[0]->totcoursecountsta > 0 && $statequery[0]->totsta > 0) {
            $statepeerindex_sta = number_format($statequery[0]->totcoursecountsta / $statequery[0]->totsta, 2);
        } else {
            $statepeerindex_sta = 0;
        }
        if ($statequery[0]->totcoursecountstb > 0 && $statequery[0]->totstb > 0) {
            $statepeerindex_stb = number_format($statequery[0]->totcoursecountstb / $statequery[0]->totstb, 2);
        } else {
            $statepeerindex_stb = 0;
        }
        if ($statequery[0]->totcoursecountscb > 0 && $statequery[0]->totscb > 0) {
            $statepeerindex_scb = number_format($statequery[0]->totcoursecountscb / $statequery[0]->totscb, 2);
        } else {
            $statepeerindex_scb = 0;
        }
        if ($statequery[0]->totcoursecountscc > 0 && $statequery[0]->totscc > 0) {
            $statepeerindex_scc = number_format($statequery[0]->totcoursecountscc / $statequery[0]->totscc, 2);
        } else {
            $statepeerindex_scc = 0;
        }
        if ($statequery[0]->totcoursecountscd > 0 && $statequery[0]->totscd > 0) {
            $statepeerindex_scd = number_format($statequery[0]->totcoursecountscd / $statequery[0]->totscd, 2);
        } else {
            $statepeerindex_scd = 0;
        }
        if ($statequery[0]->totcoursecountsce > 0 && $statequery[0]->totsce > 0) {
            $statepeerindex_sce = number_format($statequery[0]->totcoursecountsce / $statequery[0]->totsce, 2);
        } else {
            $statepeerindex_sce = 0;
        }
        if ($statequery[0]->totcoursecountscf > 0 && $statequery[0]->totscf > 0) {
            $statepeerindex_scf = number_format($statequery[0]->totcoursecountscf / $statequery[0]->totscf, 2);
        } else {
            $statepeerindex_scf = 0;
        }
        $nationalquery = DB::select("SELECT
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_2021`  where (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and  designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");
        //dd($statesioemail[0]->totuser);
        if ($nationalquery[0]->totcoursecountsosb > 0 && $nationalquery[0]->totsosb > 0) {
            $nationalpeerindex_sosb = number_format($nationalquery[0]->totcoursecountsosb / $nationalquery[0]->totsosb, 2);
        } else {
            $nationalpeerindex_sosb = 0;
        }
        if ($nationalquery[0]->totcoursecountsta > 0 && $nationalquery[0]->totsta > 0) {
            $nationalpeerindex_sta = number_format($nationalquery[0]->totcoursecountsta / $nationalquery[0]->totsta, 2);
        } else {
            $nationalpeerindex_sta = 0;
        }
        if ($nationalquery[0]->totcoursecountstb > 0 && $nationalquery[0]->totstb > 0) {
            $nationalpeerindex_stb = number_format($nationalquery[0]->totcoursecountstb / $nationalquery[0]->totstb, 2);
        } else {
            $nationalpeerindex_stb = 0;
        }
        if ($nationalquery[0]->totcoursecountscb > 0 && $nationalquery[0]->totscb > 0) {
            $nationalpeerindex_scb = number_format($nationalquery[0]->totcoursecountscb / $nationalquery[0]->totscb, 2);
        } else {
            $nationalpeerindex_scb = 0;
        }
        if ($nationalquery[0]->totcoursecountscc > 0 && $nationalquery[0]->totscc > 0) {
            $nationalpeerindex_scc = number_format($nationalquery[0]->totcoursecountscc / $nationalquery[0]->totscc, 2);
        } else {
            $nationalpeerindex_scc = 0;
        }
        if ($nationalquery[0]->totcoursecountscd > 0 && $nationalquery[0]->totscd > 0) {
            $nationalpeerindex_scd = number_format($nationalquery[0]->totcoursecountscd / $nationalquery[0]->totscd, 2);
        } else {
            $nationalpeerindex_scd = 0;
        }
        if ($nationalquery[0]->totcoursecountsce > 0 && $nationalquery[0]->totsce > 0) {
            $nationalpeerindex_sce = number_format($nationalquery[0]->totcoursecountsce / $nationalquery[0]->totsce, 2);
        } else {
            $nationalpeerindex_sce = 0;
        }
        if ($nationalquery[0]->totcoursecountscf > 0 && $nationalquery[0]->totscf > 0) {
            $nationalpeerindex_scf = number_format($nationalquery[0]->totcoursecountscf / $nationalquery[0]->totscf, 2);
        } else {
            $nationalpeerindex_scf = 0;
        }
        $overallpeerindex = number_format($nationalquery[0]->totcoursecount / $nationalquery[0]->totuser, 2);
        $admin_model = new Userdetail();
        $stateAdmindata = $admin_model->statevidyakoshAdmin($stateid);
        $statecordinator = $stateAdmindata->email;
        $data = $admin_model->stateinactiveemployee($stateid, $hogcode);
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            if ($value->designation == "Scientific Officer/Engineer-sb" || $value->designation == "Scientific Officer/Engineer-Sb") {
                $statepeerindexvalue = $statepeerindex_sosb;
                $nationalpeerindexvalue = $nationalpeerindex_sosb;
            } else if ($value->designation == "Scientific/Technical Assistant A") {
                $statepeerindexvalue = $statepeerindex_sta;
                $nationalpeerindexvalue = $nationalpeerindex_sta;
            } else if ($value->designation == "Scientific/Technical Assistant-B") {
                $statepeerindexvalue = $statepeerindex_stb;
                $nationalpeerindexvalue = $nationalpeerindex_stb;
            } else  if ($value->designation == "Scientist-B") {
                $statepeerindexvalue = $statepeerindex_scb;
                $nationalpeerindexvalue = $nationalpeerindex_scb;
            } else if ($value->designation == "Scientist-C") {
                $statepeerindexvalue = $statepeerindex_scc;
                $nationalpeerindexvalue = $nationalpeerindex_scc;
            } else if ($value->designation == "Scientist-D") {
                $statepeerindexvalue = $statepeerindex_scd;
                $nationalpeerindexvalue = $nationalpeerindex_scd;
            } else if ($value->designation == "Scientist-E") {
                $statepeerindexvalue = $statepeerindex_sce;
                $nationalpeerindexvalue = $nationalpeerindex_sce;
            } else if ($value->designation == "Scientist-F") {
                $statepeerindexvalue = $statepeerindex_scf;
                $nationalpeerindexvalue = $nationalpeerindex_scf;
            } else {
                $statepeerindexvalue = 0;
                $nationalpeerindexvalue = 0;
            }
            $overallpeerindex = $overallpeerindex;
            $empcoursedetails = $admin_model->employeeecoursedetails($value->user_id, $value->designation);
            $totalcourses = $empcoursedetails[0]->totalcourses;
            $tdp_mandatory_courses_compl = $empcoursedetails[0]->tdp_mandatory_courses_compl;
            $tdp_mandatory_courses_asperworkarea_compl = $empcoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl;
            $mdp_mandatory_courses_compl = $empcoursedetails[0]->mdp_mandatory_courses_compl;
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->empcode,
                'subject' => "Details of NIC officers who have not completed any course in the year 2021-Reg.",
                'name' => $value->name,
                'emails'  => $value->email,
                'designation' => $value->designation,
                'statepeerindexvalue' => $statepeerindexvalue,
                'nationalpeerindexvalue' => $nationalpeerindexvalue,
                'totalcourses' => $totalcourses,
                'tdp_mandatory_courses_compl' => $tdp_mandatory_courses_compl,
                'tdp_mandatory_courses_asperworkarea_compl' => $tdp_mandatory_courses_asperworkarea_compl,
                'mdp_mandatory_courses_compl' => $mdp_mandatory_courses_compl,
                'overallpeerindex' => $overallpeerindex,
                'stateid' => $stateid,
                'statecordinator' => $statecordinator,
                'hog_email' => $value->hog_email,
                'hogcode' => $value->hogcode,
            );
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function stateinactiveempMailSend(Request $request)
    {
        $hogcode = $request->input('hogcode');
        $toemail = $request->input('email');
        $stateid = $request->input('stateid');
        $subject = $request->input('subject');
        $cc = $request->input('cc');
        $datastate = $this->stateinactiveuserData($stateid, $hogcode);
        $datastate = json_decode($datastate);
        $admin_model = new Userdetail();
        $data = array(
            'toemail' => $toemail,
            //  'ccemail'=>$value[$cnt]->emails,
            'ccemail' => $cc[0],
            //	 'toemail'=>"rkpathak@nic.in",
            //    'ccemail'=>"rajani@nic.in",
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $stateid,
            'stateuser' => $datastate,
            'overallpeerindex' => $datastate->state_user[0]->overallpeerindex,
        );
        Mail::send('backend.email.state-inactive-emp-email', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->cc($data['ccemail']);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('sio_inactive_mail_history')->insert(['state_id' => $stateid, 'empcode' => $hogcode,]);
        return redirect()->back()->with('success', 'Mail Send to ' . $hogcode);
    }
    public function inactivehqHODEmpReport()
    {
        $hqhod = DB::select('SELECT u.empcode,CONCAT(u.emp_title," ",u.fullname) as fullname, u.email,u.`hogempcode` ,u.`hogname` , u.hog_email,designations.designation,designations.id as designationid,users.id as userid FROM `digital_user_details` as u
                    inner join `users` on `users`.`emp_code` = `u`.`empcode`
                    inner join `user_details` on `users`.`id` = `user_details`.`user_id`
                    inner join `locations` on `locations`.`id` = `user_details`.`office_id`
                    inner join `designations` on `designations`.`id` = `user_details`.`designation_id`
                    WHERE u.empcode=u.hodempcode AND u.empcode!=u.hogempcode and locations.parent_office_id=0 and users.active=1 and `designations`.`id` in (1,2,3,4,5,6,7,8,9) order by u.fullname ASC');
        return view('backend.reports.inactive-emp-hq-hod-report', compact('hqhod'));
    }
    public function hodInactiveEmpData($hodempcode)
    {
        $userChangeArr = array();
        // $stateuser= DB::table('digital_user_details')->where('empcode',$hodempcode)->get();
        $hoduser = DB::select('SELECT `name`,`empcode`,`email`,`designation`,`functional_role`,`division`,`state_name`,`hodcode`,`hod_name`,`hod_email`,`hogcode`,`hog_name`,`hog_email` from user_details_2021 WHERE empcode=' . $hodempcode . '');
        $statequery = DB::select("SELECT
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_2021`  where state_id=44 and (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");
        if ($statequery[0]->totcoursecountsosb > 0 && $statequery[0]->totsosb > 0) {
            $statepeerindex_sosb = number_format($statequery[0]->totcoursecountsosb / $statequery[0]->totsosb, 2);
        } else {
            $statepeerindex_sosb = 0;
        }
        if ($statequery[0]->totcoursecountsta > 0 && $statequery[0]->totsta > 0) {
            $statepeerindex_sta = number_format($statequery[0]->totcoursecountsta / $statequery[0]->totsta, 2);
        } else {
            $statepeerindex_sta = 0;
        }
        if ($statequery[0]->totcoursecountstb > 0 && $statequery[0]->totstb > 0) {
            $statepeerindex_stb = number_format($statequery[0]->totcoursecountstb / $statequery[0]->totstb, 2);
        } else {
            $statepeerindex_stb = 0;
        }
        if ($statequery[0]->totcoursecountscb > 0 && $statequery[0]->totscb > 0) {
            $statepeerindex_scb = number_format($statequery[0]->totcoursecountscb / $statequery[0]->totscb, 2);
        } else {
            $statepeerindex_scb = 0;
        }
        if ($statequery[0]->totcoursecountscc > 0 && $statequery[0]->totscc > 0) {
            $statepeerindex_scc = number_format($statequery[0]->totcoursecountscc / $statequery[0]->totscc, 2);
        } else {
            $statepeerindex_scc = 0;
        }
        if ($statequery[0]->totcoursecountscd > 0 && $statequery[0]->totscd > 0) {
            $statepeerindex_scd = number_format($statequery[0]->totcoursecountscd / $statequery[0]->totscd, 2);
        } else {
            $statepeerindex_scd = 0;
        }
        if ($statequery[0]->totcoursecountsce > 0 && $statequery[0]->totsce > 0) {
            $statepeerindex_sce = number_format($statequery[0]->totcoursecountsce / $statequery[0]->totsce, 2);
        } else {
            $statepeerindex_sce = 0;
        }
        if ($statequery[0]->totcoursecountscf > 0 && $statequery[0]->totscf > 0) {
            $statepeerindex_scf = number_format($statequery[0]->totcoursecountscf / $statequery[0]->totscf, 2);
        } else {
            $statepeerindex_scf = 0;
        }
        $nationalquery = DB::select("SELECT
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_2021`  where (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and  designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");
        //dd($statesioemail[0]->totuser);
        if ($nationalquery[0]->totcoursecountsosb > 0 && $nationalquery[0]->totsosb > 0) {
            $nationalpeerindex_sosb = number_format($nationalquery[0]->totcoursecountsosb / $nationalquery[0]->totsosb, 2);
        } else {
            $nationalpeerindex_sosb = 0;
        }
        if ($nationalquery[0]->totcoursecountsta > 0 && $nationalquery[0]->totsta > 0) {
            $nationalpeerindex_sta = number_format($nationalquery[0]->totcoursecountsta / $nationalquery[0]->totsta, 2);
        } else {
            $nationalpeerindex_sta = 0;
        }
        if ($nationalquery[0]->totcoursecountstb > 0 && $nationalquery[0]->totstb > 0) {
            $nationalpeerindex_stb = number_format($nationalquery[0]->totcoursecountstb / $nationalquery[0]->totstb, 2);
        } else {
            $nationalpeerindex_stb = 0;
        }
        if ($nationalquery[0]->totcoursecountscb > 0 && $nationalquery[0]->totscb > 0) {
            $nationalpeerindex_scb = number_format($nationalquery[0]->totcoursecountscb / $nationalquery[0]->totscb, 2);
        } else {
            $nationalpeerindex_scb = 0;
        }
        if ($nationalquery[0]->totcoursecountscc > 0 && $nationalquery[0]->totscc > 0) {
            $nationalpeerindex_scc = number_format($nationalquery[0]->totcoursecountscc / $nationalquery[0]->totscc, 2);
        } else {
            $nationalpeerindex_scc = 0;
        }
        if ($nationalquery[0]->totcoursecountscd > 0 && $nationalquery[0]->totscd > 0) {
            $nationalpeerindex_scd = number_format($nationalquery[0]->totcoursecountscd / $nationalquery[0]->totscd, 2);
        } else {
            $nationalpeerindex_scd = 0;
        }
        if ($nationalquery[0]->totcoursecountsce > 0 && $nationalquery[0]->totsce > 0) {
            $nationalpeerindex_sce = number_format($nationalquery[0]->totcoursecountsce / $nationalquery[0]->totsce, 2);
        } else {
            $nationalpeerindex_sce = 0;
        }
        if ($nationalquery[0]->totcoursecountscf > 0 && $nationalquery[0]->totscf > 0) {
            $nationalpeerindex_scf = number_format($nationalquery[0]->totcoursecountscf / $nationalquery[0]->totscf, 2);
        } else {
            $nationalpeerindex_scf = 0;
        }
        $overallpeerindex = number_format($nationalquery[0]->totcoursecount / $nationalquery[0]->totuser, 2);
        $admin_model = new Userdetail();
        // $stateAdmindata = $admin_model->statevidyakoshAdmin($stateid);
        //  $statecordinator= $stateAdmindata->email;
        $data = $admin_model->hodinactiveemployee($hodempcode);
        $i = "1";
        $state_user = array();
        if (count($data) > 0) {
            foreach ($data as $ids => $value) {
                if ($value->designation == "Scientific Officer/Engineer-sb" || $value->designation == "Scientific Officer/Engineer-Sb") {
                    $statepeerindexvalue = $statepeerindex_sosb;
                    $nationalpeerindexvalue = $nationalpeerindex_sosb;
                } else if ($value->designation == "Scientific/Technical Assistant A") {
                    $statepeerindexvalue = $statepeerindex_sta;
                    $nationalpeerindexvalue = $nationalpeerindex_sta;
                } else if ($value->designation == "Scientific/Technical Assistant-B") {
                    $statepeerindexvalue = $statepeerindex_stb;
                    $nationalpeerindexvalue = $nationalpeerindex_stb;
                } else  if ($value->designation == "Scientist-B") {
                    $statepeerindexvalue = $statepeerindex_scb;
                    $nationalpeerindexvalue = $nationalpeerindex_scb;
                } else if ($value->designation == "Scientist-C") {
                    $statepeerindexvalue = $statepeerindex_scc;
                    $nationalpeerindexvalue = $nationalpeerindex_scc;
                } else if ($value->designation == "Scientist-D") {
                    $statepeerindexvalue = $statepeerindex_scd;
                    $nationalpeerindexvalue = $nationalpeerindex_scd;
                } else if ($value->designation == "Scientist-E") {
                    $statepeerindexvalue = $statepeerindex_sce;
                    $nationalpeerindexvalue = $nationalpeerindex_sce;
                } else if ($value->designation == "Scientist-F") {
                    $statepeerindexvalue = $statepeerindex_scf;
                    $nationalpeerindexvalue = $nationalpeerindex_scf;
                } else {
                    $statepeerindexvalue = 0;
                    $nationalpeerindexvalue = 0;
                }
                $overallpeerindex = $overallpeerindex;
                $empcoursedetails = $admin_model->employeeecoursedetails($value->user_id, $value->designation);
                $totalcourses = $empcoursedetails[0]->totalcourses;
                $tdp_mandatory_courses_compl = $empcoursedetails[0]->tdp_mandatory_courses_compl;
                $tdp_mandatory_courses_asperworkarea_compl = $empcoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl;
                $mdp_mandatory_courses_compl = $empcoursedetails[0]->mdp_mandatory_courses_compl;
                $state_user[$ids] = array(
                    'srno'  => $i,
                    'emp_code'  => $value->empcode,
                    'subject' => "Details of NIC officers who have not completed any course in the year 2021-Reg.",
                    'name' => $value->name,
                    'emails'  => $value->email,
                    'designation' => $value->designation,
                    'statepeerindexvalue' => $statepeerindexvalue,
                    'nationalpeerindexvalue' => $nationalpeerindexvalue,
                    'totalcourses' => $totalcourses,
                    'tdp_mandatory_courses_compl' => $tdp_mandatory_courses_compl,
                    'tdp_mandatory_courses_asperworkarea_compl' => $tdp_mandatory_courses_asperworkarea_compl,
                    'mdp_mandatory_courses_compl' => $mdp_mandatory_courses_compl,
                    'overallpeerindex' => $overallpeerindex,
                    'stateid' => 44,
                    'hod_email' => $value->hod_email,
                    'hodcode' => $value->hodcode,
                    'hog_email' => $value->hog_email,
                    'hogcode' => $value->hogcode,
                );
                $i++;
            }
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function hqhodinactiveempmail(Request $request)
    {
        $hodcode = $request->input('hodcode');
        $hogcode = $request->input('hogcode');
        $toemail = $request->input('email');
        $cc = $request->input('cc');
        $stateid = $request->input('stateid');
        $subject = $request->input('subject');
        $datastate = $this->hodInactiveEmpData($hodcode);
        $datastate = json_decode($datastate);
        $admin_model = new Userdetail();
        $data = array(
            'toemail' => $toemail,
            'ccemail' => $cc[0],
            //'toemail'=>"vidya.kosh@nic.in",
            // 'ccemail'=>"vidya.kosh@nic.in",
            'ccemail3' => "vidya.kosh@nic.in",
            'subject' => $subject,
            'statename' => $stateid,
            'stateuser' => $datastate,
            'overallpeerindex' => $datastate->state_user[0]->overallpeerindex,
        );
        Mail::send('backend.email.hodinactiveempemail', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            $message->cc($data['ccemail']);
            $message->cc($data['ccemail3']);
            $message->from("vidya.kosh@nic.in");
        });
        DB::table('inactive_hod_mail_history')->insert(['hod_id' => $hodcode]);
        return redirect()->back()->with('success', 'Mail Send to ' . $hogcode);
    }
    public function topTenPerformer()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $currentyear = Carbon::now()->format('Y');
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'DESC')->pluck('year', 'id');
        //$yearData = DB::table('years')->where('department_id', $departmentid)->where('status','1')->pluck('year', 'id');
        return view('backend.reports.top-ten-performer', compact('year', 'yearData'));
    }
    public function topTenPerformers(Request $request)
    {
        $year = $request->input('year_id');
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        if ($startdate == "") {
            $startdate =  date('Y-m-01');
        } else {
            $startdate = date("Y-m-d", strtotime($startdate));
        }
        if ($enddate == "") {
            $enddate =  date('Y-m-t');
        } else {
            $enddate = date("Y-m-d", strtotime($enddate));
        }
        // dd($startdate,$enddate);
        if ($year == 2021) {
            $year1 = array(2020, 2021);
            $year2 = implode(',', $year1);
        } else {
            $year1 = array($year);
            $year2 = implode(',', $year1);
        }
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        // DB::enableQueryLog();
        $toptenperformer =      DB::select("select CONCAT(users.first_name,' ',users.last_name) AS name, users.emp_code as empcode,users.avatar_location,
case when user_details_2021.state_id=44 then `hod_name` else hog_name end as hodsio,users.email as email,certificates.user_id as user_id, designations.designation as designation, user_details.hog_id as hog_id, states.state as state_name, COUNT(certificates.user_id) as course_count from certificates inner join user_details on certificates.user_id = user_details.user_id inner join users on users.id = user_details.user_id inner join locations on locations.id = user_details.office_id inner join states on states.id = locations.state_id inner join designations on user_details.designation_id = designations.id inner join courses on courses.id = certificates.course_id join user_details_2021 on users.emp_code=user_details_2021.empcode where certificates.status = 1 and users.active = 1 and date(certificates.created_at) between '" . $startdate . "' and '" . $enddate . "'  group by certificates.user_id order by course_count desc limit 20
     ");
        // $toptenperformer =      DB::select("select CONCAT(users.first_name,' ',users.last_name) AS name, users.emp_code as empcode,users.avatar_location,
        // case when user_details_2021.state_id=44 then `hod_name` else hog_name end as hodsio,users.email as email,certificates.user_id as user_id, designations.designation as designation, user_details.hog_id as hog_id, states.state as state_name, COUNT(certificates.user_id) as course_count from certificates
        // inner join user_details on certificates.user_id = user_details.user_id
        // inner join users on users.id = user_details.user_id
        // inner join locations on locations.id = user_details.office_id
        // inner join states on states.id = locations.state_id
        // inner join designations on user_details.designation_id = designations.id
        // inner join courses on courses.id = certificates.course_id
        // join user_details_2021 on users.emp_code=user_details_2021.empcode where certificates.status = 1 and users.active = 1 and date(certificates.created_at) between '2021-01-01' and '2022-01-15' and courses.category_id=20  group by certificates.user_id order by course_count desc limit 20
        //      ");
        //dd(DB::getQueryLog());
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($toptenperformer as $key => $value) {
            $trArr = array();
            $trArr['userid'] = $value->user_id;
            $trArr['years'] = $year;
            $trArr['avatar_location'] = $value->avatar_location;
            $trArr['empcode'] = $value->empcode;
            $trArr['empname'] = $value->name;
            $trArr['email'] = $value->email;
            $trArr['designation'] = $value->designation;
            $trArr['state'] = $value->state_name;
            $trArr['hod_name'] = $value->hodsio;
            $trArr['course_count'] = $value->course_count;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $toptenperformer = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($toptenperformer)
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
    public function statedesigwiseperformance(Request $request)
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        if ($startdate == "") {
            $startdate =  date('Y-m-01');
        } else {
            $startdate = date("Y-m-d", strtotime($startdate));
        }
        if ($enddate == "") {
            $enddate =  date('Y-m-t');
        } else {
            $enddate = date("Y-m-d", strtotime($enddate));
        }
        //  $desigwisetdpmdpcount =DB::select("SELECT  `state_name`,count(user_id) tot,count(case when  designation ='Scientific/Technical Assistant A'  then user_id else null end) staAtotal,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientific/Technical Assistant A'  then user_id else null end) totactivestA,count(case when  designation ='Scientific/Technical Assistant-B'  then user_id else null end) staBtotal, count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientific/Technical Assistant-B'  then user_id else null end) totactivestB,
        //  count(case when  designation ='Scientific Officer/Engineer-SB'  then user_id else null end) sosbtotal,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientific Officer/Engineer-SB'  then user_id else null end) totactivesosb,count(case when  designation ='Scientist-B'  then user_id else null end) scBtotal, count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientist-B'  then user_id else null end) totactivescB,
        //  count(case when  designation ='Scientist-C'  then user_id else null end) scCtotal,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientist-C'  then user_id else null end) totactivescC,count(case when  designation ='Scientist-D'  then user_id else null end) scDtotal, count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientist-D'  then user_id else null end) totactivescD,
        //  count(case when  designation ='Scientist-E'  then user_id else null end) scEtotal,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientist-E'  then user_id else null end) totactivescE,count(case when  designation ='Scientist-F'  then user_id else null end) scFtotal, count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation ='Scientist-F'  then user_id else null end) totactivescF
        // FROM `user_details_2021` where designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') GROUP by `state_name` order by state_name");
        $desigwisetdpmdpcount = DB::select("SELECT s.state as state_name,count(ud.user_id),(select count(user_id) from user_details_currentyear where state_id=s.id and designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F')) tot,
    count(case when  ud.designation_id ='2'  then ud.user_id else null end )staAtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='2'  then c.user_id else null end) totactivestA,
    count(case when  ud.designation_id ='3'  then ud.user_id else null end )staBtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='3'  then c.user_id else null end) totactivestB,
    count(case when  ud.designation_id ='1'  then ud.user_id else null end )sosbtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='1'  then c.user_id else null end) totactivesosb,
    count(case when  ud.designation_id ='4'  then ud.user_id else null end )scBtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='4'  then c.user_id else null end) totactivescB,
    count(case when  ud.designation_id ='5'  then ud.user_id else null end )scCtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='5'  then c.user_id else null end) totactivescC,
    count(case when  ud.designation_id ='6'  then ud.user_id else null end )scDtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='6'  then c.user_id else null end) totactivescD,
    count(case when  ud.designation_id ='7'  then ud.user_id else null end )scEtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='7'  then c.user_id else null end) totactivescE,
    count(case when  ud.designation_id ='8'  then ud.user_id else null end )scFtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='8'  then c.user_id else null end) totactivescF
    from users u join user_details ud on u.id=ud.user_id join (select user_id,course_id,created_at from certificates group by user_id) c on c.user_id=u.id join locations l on l.id=ud.office_id join states s on s.id=l.state_id group by s.id order by s.state;");
        $desisosbscaArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($desigwisetdpmdpcount as $key => $value) {
            $trArr['state_name'] = $value->state_name;
            $trArr['total'] = $value->tot;
            $trArr['staAtotal'] = $value->staAtotal;
            $trArr['totactivestA'] = $value->totactivestA;
            $trArr['staBtotal'] = $value->staBtotal;
            $trArr['totactivestB'] = $value->totactivestB;
            $trArr['sosbtotal'] = $value->sosbtotal;
            $trArr['totactivesosb'] = $value->totactivesosb;
            $trArr['scBtotal'] = $value->scBtotal;
            $trArr['totactivescB'] = $value->totactivescB;
            $trArr['scCtotal'] = $value->scCtotal;
            $trArr['totactivescC'] = $value->totactivescC;
            $trArr['scDtotal'] = $value->scDtotal;
            $trArr['totactivescD'] = $value->totactivescD;
            $trArr['scEtotal'] = $value->scEtotal;
            $trArr['totactivescE'] = $value->totactivescE;
            $trArr['scFtotal'] = $value->scFtotal;
            $trArr['totactivescF'] = $value->totactivescF;
            $statewisedesigArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $desigwisetdpmdpcount = collect($statewisedesigArr);
        return view('backend.reports.state-desigwise-performance', compact('desigwisetdpmdpcount'));
    }
    public function statedesigwiseperformanceajax(Request $request)
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        if ($startdate == "") {
            $startdate =  date('Y-m-01');
        } else {
            $startdate = date("Y-m-d", strtotime($startdate));
        }
        if ($enddate == "") {
            $enddate =  date('Y-m-t');
        } else {
            $enddate = date("Y-m-d", strtotime($enddate));
        }
        $desigwisetdpmdpcount = DB::select("SELECT s.state as state_name,count(ud.user_id),(select count(user_id) from user_details_currentyear where state_id=s.id and designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F')) tot,
    count(case when  ud.designation_id ='2'  then ud.user_id else null end )staAtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='2'  then c.user_id else null end) totactivestA,
    count(case when  ud.designation_id ='3'  then ud.user_id else null end )staBtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='3'  then c.user_id else null end) totactivestB,
    count(case when  ud.designation_id ='1'  then ud.user_id else null end )sosbtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='1'  then c.user_id else null end) totactivesosb,
    count(case when  ud.designation_id ='4'  then ud.user_id else null end )scBtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='4'  then c.user_id else null end) totactivescB,
    count(case when  ud.designation_id ='5'  then ud.user_id else null end )scCtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='5'  then c.user_id else null end) totactivescC,
    count(case when  ud.designation_id ='6'  then ud.user_id else null end )scDtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='6'  then c.user_id else null end) totactivescD,
    count(case when  ud.designation_id ='7'  then ud.user_id else null end )scEtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='7'  then c.user_id else null end) totactivescE,
    count(case when  ud.designation_id ='8'  then ud.user_id else null end )scFtotal,count(case when (c.user_id and date(c.created_at) between '" . $startdate . "' and '" . $enddate . "') and ud.designation_id ='8'  then c.user_id else null end) totactivescF
    from users u join user_details ud on u.id=ud.user_id join (select user_id,course_id,created_at from certificates group by user_id) c on c.user_id=u.id join locations l on l.id=ud.office_id join states s on s.id=l.state_id group by s.id order by s.state;");
        $desisosbscaArr = array();
        $cnt = 0;
        $admin_model = new Userdetail();
        foreach ($desigwisetdpmdpcount as $key => $value) {
            $trArr['state_name'] = $value->state_name;
            $trArr['total'] = $value->tot;
            $trArr['staAtotal'] = $value->staAtotal;
            $trArr['totactivestA'] = $value->totactivestA;
            $trArr['staBtotal'] = $value->staBtotal;
            $trArr['totactivestB'] = $value->totactivestB;
            $trArr['sosbtotal'] = $value->sosbtotal;
            $trArr['totactivesosb'] = $value->totactivesosb;
            $trArr['scBtotal'] = $value->scBtotal;
            $trArr['totactivescB'] = $value->totactivescB;
            $trArr['scCtotal'] = $value->scCtotal;
            $trArr['totactivescC'] = $value->totactivescC;
            $trArr['scDtotal'] = $value->scDtotal;
            $trArr['totactivescD'] = $value->totactivescD;
            $trArr['scEtotal'] = $value->scEtotal;
            $trArr['totactivescE'] = $value->totactivescE;
            $trArr['scFtotal'] = $value->scFtotal;
            $trArr['totactivescF'] = $value->totactivescF;
            $statewisedesigArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $desigwisetdpmdpcount = collect($statewisedesigArr);
        $userArr['desigwisetdpmdpcount'] = $desigwisetdpmdpcount;
        return json_encode($userArr);
        // return view('backend.reports.state-desigwise-performance',compact('desigwisetdpmdpcount'));
    }
    public function stateWiseCourseBreakup()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $currentyear = Carbon::now()->format('Y');
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'DESC')->pluck('year', 'id');
        return view('backend.reports.staterangewise', compact('year', 'yearData'));
    }
    public function stateWiseCourseBreakupDetails(Request $request)
    {
        $year = $request->input('year_id');
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        if ($startdate == "") {
            $startdate =  date('Y-m-01');
        } else {
            $startdate = date("Y-m-d", strtotime($startdate));
        }
        if ($enddate == "") {
            $enddate =  date('Y-m-t');
        } else {
            $enddate = date("Y-m-d", strtotime($enddate));
        }
        // dd($startdate,$enddate);
        if ($year == 2021) {
            $year1 = array(2020, 2021);
            $year2 = implode(',', $year1);
        } else {
            $year1 = array($year);
            $year2 = implode(',', $year1);
        }
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        // DB::enableQueryLog();
        $toptenperformer =      DB::select("SELECT  `state_name`,count(user_id) tot,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1   then user_id else null end) activeusers,count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and (`mdp_courses_compl`+`tdp_courses_compl`)<2   then user_id else null end) compone,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=2 and (`mdp_courses_compl`+`tdp_courses_compl`)<=5   then user_id else null end)bettwofive,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=6 and (`mdp_courses_compl`+`tdp_courses_compl`)<=9  then user_id else null end) betsixandnine,
     count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>9  then user_id else null end) grtnine  FROM `user_details_2021` where designation in('Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') GROUP by `state_name` order by state_name
     ");
        //dd(DB::getQueryLog());
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($toptenperformer as $key => $value) {
            $trArr = array();
            $trArr['state_name'] = $value->state_name;
            $trArr['compone'] = $value->compone;
            $trArr['activeusers'] = $value->activeusers;
            $trArr['bettwofive'] = $value->bettwofive;
            $trArr['betsixandnine'] = $value->betsixandnine;
            $trArr['grtnine'] = $value->grtnine;
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $toptenperformer = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($toptenperformer)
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
    public function stateindex()
    {
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $currentyear = Carbon::now()->format('Y');
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        $year = DB::table('years')->where('department_id', $departmentid)->where('current_year', '1')->select('id', 'year', 'name')->first();
        $yearData = DB::table('years')->where('department_id', $departmentid)->where('status', '1')->orderBy('year', 'DESC')->pluck('year', 'id');
        //$yearData = DB::table('years')->where('department_id', $departmentid)->where('status','1')->pluck('year', 'id');
        return view('backend.reports.stateindex', compact('year', 'yearData'));
    }
    public function stateindexdata(Request $request)
    {
        $year = $request->input('year_id');
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        if ($startdate == "") {
            $startdate =  date('Y-m-01');
        } else {
            $startdate = date("Y-m-d", strtotime($startdate));
        }
        if ($enddate == "") {
            $enddate =  date('Y-m-t');
        } else {
            $enddate = date("Y-m-d", strtotime($enddate));
        }
        // dd($startdate,$enddate);
        if ($year == 2021) {
            $year1 = array(2020, 2021);
            $year2 = implode(',', $year1);
        } else {
            $year1 = array($year);
            $year2 = implode(',', $year1);
        }
        $studentid = auth()->user()->id;
        $studentdetail  = Userdetail::where('user_id', $studentid)->first();
        $departmentid =  $studentdetail->department_id;
        $track = DB::table('user_tracks')->where('user_id', $studentid)->first();
        $track_id = $track->track_id;
        // DB::enableQueryLog();
        $toptenperformer =      DB::select("
select states.id,states.state,count(distinct certificates.user_id) as totaluser,count(certificates.user_id) as totalcourse from `users` inner join `user_details`
on `users`.`id` = `user_details`.`user_id` inner join `locations` on `locations`.`id` = `user_details`.`office_id`
join states on states.id=locations.state_id join certificates on certificates.user_id=users.id where `users`.`active` = 1
and year(certificates.created_at)=2021 and month(certificates.created_at)=10 group by states.state
     ");
        //dd(DB::getQueryLog());
        $admin_model = new Userdetail();
        $trainingArr = array();
        $cnt = 0;
        foreach ($toptenperformer as $key => $value) {
            $trArr = array();
            $statetotalusers =  DB::select("SELECT state_name,count(empcode) as totalusers FROM `user_details_2021` WHERE designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') and state_id=" . $value->id . "
     ");
            $trArr['state'] = $value->state;
            $trArr['years'] = $year;
            $trArr['statetotalusers'] = $statetotalusers[0]->totalusers;
            $trArr['totaluser'] = $value->totaluser;
            $trArr['totalcourse'] = $value->totalcourse;
            $trArr['stateindex'] = round($value->totalcourse / $value->totaluser, 2);
            $trainingArr[$cnt] = (object) $trArr;
            $cnt++;
        }
        $toptenperformer = collect($trainingArr);
        $has_view = true;
        $has_edit = true;
        $has_delete = true;
        $has_publish = true;
        $has_unpublish = true;
        return DataTables::of($toptenperformer)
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
    public function webinarHOGEmail()
    {
        $hqhog = DB::table('digital_user_details')
            ->join('users', 'digital_user_details.empcode', '=', 'users.emp_code')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->select('digital_user_details.empcode', DB::raw('CONCAT(digital_user_details.emp_title," ",digital_user_details.fullname) as fullname'), 'digital_user_details.email', 'designations.designation', 'designations.id as designationid')
            ->whereRaw('digital_user_details.empcode = digital_user_details.hogempcode')
            ->where('locations.parent_office_id', 0)
            ->whereIn('designations.id', [1, 2, 3, 4, 5, 6, 7, 8, 9])
            ->where('users.active', 1)
            ->get();
        return view('backend.reports.webinar-send-hog-email', compact('hqhog'));
    }
    public function webinarhqhogMailSend(Request $request)
    {
        $hogcode = $request->input('hogempcode');
        $toemail = $request->input('email');
        $cc = $request->input('cc');
        $subject = $request->input('subject');
        $admin_model = new Userdetail();
        $datawebinar = $admin_model->notconductanywebinar($hogcode);
        $datawebinar = json_decode($datawebinar);
        $admin_model = new Userdetail();
        $data = array(
            'toemail' => $toemail,
            'cc' => explode(',', $cc[0]),
            'subject' => $subject,
            'webinarnotattended' => $datawebinar,
        );
        Mail::send('backend.email.webinarhogemail', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            foreach ($data['cc'] as $tomsg) {
                $message->cc($tomsg);
            }
            $message->from("hod-tdptrg@nic.in");
        });
        DB::table('webinar_mail_history')->insert(['hog_code' => $hogcode]);
        return redirect()->back()->with('success', 'Mail Send to ' . $hogcode);
    }
    public function hogwebinarData($hogempcode)
    {
        $userChangeArr = array();
        $hogemail = DB::table('users')->select('email')->where('emp_code', $hogempcode)->first();
        $admin_model = new Userdetail();
        $data = $admin_model->notconductanywebinar($hogempcode);
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->emp_code,
                'subject' => "Hog-wise list of officers not presented Webinar.",
                'name' => $value->name,
                'email'  => $value->email,
                'designation' => $value->designation,
                'stateid' => 44,
                'hogemail' => $hogemail->email,
                'hogcode' => $hogempcode,
                'placeofposting' => $value->place_of_posting,
            );
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function webinarStateHOGEmail()
    {
        $hqhog = DB::table('digital_user_details')
            ->join('emp_user_function', 'digital_user_details.empcode', '=', 'emp_user_function.empcode')
            ->join('users', 'digital_user_details.empcode', '=', 'users.emp_code')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'user_details.office_id', '=', 'locations.id')
            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
            ->select('digital_user_details.empcode', DB::raw('CONCAT(digital_user_details.emp_title," ",digital_user_details.fullname) as fullname'), 'digital_user_details.email', 'designations.designation', 'designations.id as designationid', 'digital_user_details.state', 'locations.state_id')
            ->whereRaw('digital_user_details.empcode = digital_user_details.hogempcode')
            ->whereRaw('digital_user_details.hogempcode = digital_user_details.hodempcode')
            ->where('emp_user_function.function_as', 'sio')
            ->where('locations.parent_office_id', '!=', 0)
            ->whereIn('designations.id', [1, 2, 3, 4, 5, 6, 7, 8, 9])
            ->where('users.active', 1)
            ->orderBy('state', 'asc')
            ->get();
        return view('backend.reports.webinar-send-state-hog-email', compact('hqhog'));
    }
    public function statehogwebinarData($empcode)
    {
        $userChangeArr = array();
        $state_id = DB::table('user_details')->join('locations', 'locations.id', 'user_details.office_id')->join('users', 'users.id', 'user_details.user_id')->select('state_id')->where('emp_code', $empcode)->first();
        $hogemail = DB::table('users')->select('email')->where('emp_code', $empcode)->first();
        $admin_model = new Userdetail();
        $data = $admin_model->notconductanywebinarstate($state_id->state_id);
        $i = "1";
        $state_user = array();
        foreach ($data as $ids => $value) {
            $state_user[$ids] = array(
                'srno'  => $i,
                'emp_code'  => $value->emp_code,
                'subject' => "State-wise list of officers not presented Webinar.",
                'name' => $value->name,
                'email'  => $value->email,
                'designation' => $value->designation,
                'stateid' => $state_id->state_id,
                'hogemail' => $hogemail->email,
                'hogcode' => $empcode,
                'placeofposting' => $value->place_of_posting,
            );
            $i++;
        }
        $userChangeArr['state_user'] = $state_user;
        return json_encode($userChangeArr);
    }
    public function webinarstatehogMailSend(Request $request)
    {
        $stateid = $request->input('stateid');
        $hogcode = $request->input('hogempcode');
        $toemail = $request->input('email');
        $cc = $request->input('cc');
        $subject = $request->input('subject');
        $admin_model = new Userdetail();
        $datawebinar = $admin_model->notconductanywebinarstate($stateid);
        $datawebinar = json_decode($datawebinar);
        $admin_model = new Userdetail();
        $data = array(
            'toemail' => $toemail,
            'cc' => explode(',', $cc[0]),
            'subject' => $subject,
            'webinarnotattended' => $datawebinar,
        );
        Mail::send('backend.email.webinarstatehogemail', $data, function ($message) use ($data) {
            $message->to($data['toemail'])->subject($data['subject']);
            //  $message->cc($data['cc']);
            foreach ($data['cc'] as $tomsg) {
                $message->cc($tomsg);
            }
            // $message->cc($data['ccemail3']);
            $message->from("hod-tdptrg@nic.in");
        });
        DB::table('webinar_mail_history')->insert(['hog_code' => $hogcode]);
        return redirect()->back()->with('success', 'Mail Send to ' . $toemail);
    }
    public function employeeperformance2025Data()
    {
        $user_id = auth()->user()->id;
        $emp_code = auth()->user()->emp_code;
        $studentdetail = Userdetail::where('user_id', $user_id)->first();
        $designation_id = $studentdetail->designation_id;
        // Get all completed courses matching user, designation, year and time range
        $completedcourses = Course::with('lessons')
            ->join('certificates', 'certificates.course_id', '=', 'courses.id')
            ->join('mandatory_course_list_pivot', 'mandatory_course_list_pivot.course_id', '=', 'courses.id')
            ->join('mandatory_courses_fresh', 'mandatory_courses_fresh.id', '=', 'mandatory_course_list_pivot.mandatory_courses_fresh_id')
            ->join('mandatory_designation_pivot', 'mandatory_designation_pivot.mandatory_courses_fresh_id', '=', 'mandatory_courses_fresh.id')
            ->select('courses.id', 'courses.track_id', 'mandatory_courses_fresh.work_area', 'courses.title')
            ->where('certificates.user_id', '=', $user_id)
            ->where('mandatory_designation_pivot.designations_id', $designation_id)
            ->where('mandatory_courses_fresh.mandatory_year', 2025)
            ->whereBetween('certificates.created_at', ['2025-04-01', '2026-03-31'])
            ->groupBy('courses.id', 'courses.track_id', 'mandatory_courses_fresh.work_area', 'courses.title')
            ->get();
        // For TDP only
        $tdpMandatryCourse = $completedcourses->filter(fn($item) => $item->work_area == 1 && $item->track_id == 1);
        $tdpSelCourse = $completedcourses->filter(fn($item) => $item->work_area == 2 && $item->track_id == 1);
        // TDP Mandatory
        $tdpMandatryMinutes = $tdpMandatryCourse->sum(function ($course) {
            return $course->lessons->sum('videominutes');
        });
        $tdpMandatryHrs = $this->formatVideoDuration($tdpMandatryMinutes);
        // TDP asperworkarea
        $tdpSelMinutes = $tdpSelCourse->sum(function ($course) {
            return $course->lessons->sum('videominutes');
        });
        $tdpSelHrs = $this->formatVideoDuration($tdpSelMinutes);
        // For MDP Only
        $mdpMandatryCourse = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 1);
        $mdpSelCourse = $completedcourses->filter(fn($item) => $item->track_id == 2 && $item->work_area == 3);
        // MDP Mandatory
        $mdpMandatryMinutes = $mdpMandatryCourse->sum(function ($course) {
            return $course->lessons->sum('videominutes');
        });
        $mdpMandatryHrs = $this->formatVideoDuration($mdpMandatryMinutes);
        // MDP asperworkarea
        $mdpSelMinutes = $mdpSelCourse->sum(function ($course) {
            return $course->lessons->sum('videominutes');
        });
        $mdpSelHrs = $this->formatVideoDuration($mdpSelMinutes);
        // Webinar time calculation (each webinar = 30 minutes)
        $totalwebinar = \DB::table('webinar_sync')
            ->whereNotNull('participantlist')
            ->whereRaw("
            FIND_IN_SET(?, REPLACE(REPLACE(REPLACE(participantlist, CHAR(13), ''), CHAR(10), ''), ' ', '')) > 0
        ", [$emp_code])
            ->whereBetween('present_date', ['2025-04-01', '2026-03-31'])
            ->count();
        $webinarInMinutes = $totalwebinar * 30;
        $webinarInHrs = $this->formatVideoDuration($webinarInMinutes);
        // Other Course complated
        $othercourse = Course::with('lessons')
            ->join('certificates', 'certificates.course_id', '=', 'courses.id')
            ->select('courses.id', 'courses.track_id', 'courses.title')
            ->where('certificates.user_id', '=', $user_id)
            ->whereBetween('certificates.created_at', ['2025-04-01', '2026-03-31'])
            ->groupBy('courses.id', 'courses.track_id', 'courses.title')
            ->get();
        
        $otherSelMinutes = $othercourse->sum(function ($course) {
            return $course->lessons->sum('videominutes');
        });
      
          // Calculate the total of other courses
        // $othercoursestotal = max(0, $othercourse - (
        //     $generalcoursestotal +
        //     $tdpasperdcoursestotal +
        //     $mdpmandcoursestotal +
        //     $mdpselcoursestotal
        // ));
        // Total Course complete in 2025
      
        $otherTotalCoursesCompletedMinutes =  $mdpMandatryMinutes + $mdpSelMinutes + $tdpSelMinutes + $tdpMandatryMinutes;

        // $totalCoursesCompletedMinutes = $mdpMandatryMinutes + $mdpSelMinutes + $tdpSelMinutes + $tdpMandatryMinutes;
     
        // $otherSelHrs =$totalCoursesCompleted-$otherSelHrs;
      
        //   $otherSelMinutes=  $otherSelMinutes-$totalCoursesCompletedMinutes;
          $otherSelMinutes=  $otherSelMinutes-$otherTotalCoursesCompletedMinutes;
             $otherSelHrs = $this->formatVideoDuration($otherSelMinutes);


               /////   IGOT Courses
        $igotUser = IGOTuser::where('emp_code', auth()->user()->emp_code)
            ->first();
        $IgotCoursecomplition = $igotUser?->courseComplilation()
            ->whereNotNull('certificate_id')
            ->where('certificate_id', '!=', '')
            ->whereBetween('first_completed_on', ['2025-04-01', '2026-03-31'])
            ->selectRaw('SUM(TIME_TO_SEC(content_duration)) / 60')
            ->value(DB::raw('SUM(TIME_TO_SEC(content_duration)) / 60'));

        $IgotInHrs = $this->formatVideoDuration($IgotCoursecomplition);

  $totalCoursesCompletedMinutes =  $mdpMandatryMinutes + $mdpSelMinutes + $tdpSelMinutes + $tdpMandatryMinutes + $webinarInMinutes +$IgotCoursecomplition;

     $totalCoursesCompleted = $this->formatVideoDuration($totalCoursesCompletedMinutes);

        // Return the view with all calculated hours
        return view('backend.viewperformance.userperformanceindex_2025', compact(
            'webinarInHrs',
            'mdpMandatryHrs',
            'mdpSelHrs',
            'tdpSelHrs',
            'tdpMandatryHrs',
            'designation_id',
            'totalCoursesCompleted',
            'otherSelHrs',
            'IgotInHrs'
        ));
    }
}
