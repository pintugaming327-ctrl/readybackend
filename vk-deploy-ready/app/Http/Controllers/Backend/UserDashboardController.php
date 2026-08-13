<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;


use App\Models\Auth\User;
use App\Models\Userdetail;
use App\Models\Bundle;
use App\Models\Contact;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\Category;
use App\Models\States;
use App\Models\Ministry;
use Carbon\Carbon;
use App\Models\Crttraining;
use DB;
use Redirect;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Input;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
	public function userDashboard()
    {
		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{
		$dgcount = DB::table('user_details')->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')->join('locations', 'user_details.office_id', '=', 'locations.id')->where('user_details.user_id',auth()->user()->id)->where('department_role.parent_id','0')->where('locations.parent_office_id','0')->count();

		if($dgcount<0 || (!auth()->user()->isAdmin() && auth()->user()->is_admin != 1)){	
		$departmentid="";
		$userdesignationid="";
		
		$userid = auth()->user()->id;
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		$allofficeid=array();
		$alluser=array();
        $stateid=array();
		$divisionid=array();
		$functionalid=array();
		$designationid=array();
		
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		//dd($nicuser);
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
			
		}else{
			
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		
		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$stateid[]=$user->state_id;
			$divisionid[]=$user->organisationaldept_id;
			$functionalid[]=$user->organisationaldept_role;
			$designationid[]=$user->designation_id;
		}
		
		date_default_timezone_set('Asia/Kolkata');
        $currentDate=date('Y-m-d');
		$startdate=$currentDate;
		$enddate=$currentDate;
		
		$nicstates = States::where('status', '=', 1)->wherein('id',$stateid)->select('state', 'id')->get();
		
		$nicfunctionalrole=DB::table("department_role")->where('department_id',$departmentid)->wherein('id',$functionalid)->where('status','1')->select('role_name', 'id')->get();
		
		$nicdivision=DB::table("organization_departments")->where('department_id',$departmentid)->wherein('id',$divisionid)->where('status','1')->select('department_name', 'id')->get();
		
		$nicdesignation = DB::table("designations")->where('department_id',$departmentid)->wherein('id',$designationid)->where('status','1')->select('designation', 'id')->get();
		
		$coursescount = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->count();
		$nicloginuser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
						->where('user_details.department_id',$departmentid)->where('users.user_login','1')->count();
		
		$certificat = DB::table('certificates')->select('course_id')->groupBy('course_id')->where('status','1')->limit(10)->get();
            $trcourse_ids = array();
            foreach ($certificat as $val) {
                $trcourse_ids[]=$val->course_id;
            }
      	$nictopcoursecompleteds  = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
                            ->select('courses.title','courses.id')
                            ->groupBy('order_items.item_id')
                            ->whereIn('courses.id', $trcourse_ids)
                            ->where('course_department.department_id',$departmentid)
                            ->where('published', '1')
                            ->get();
		$nictopcoursecompleted = count($nictopcoursecompleteds );
		
		$niclivetraining = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->wherein('crt_nomination_office.office_id',$allofficeid)
						->wherein('user_details.user_id',$alluser)
						->where('crttrainings.status','1')
						->where('crttrainings.training_type','6')->groupBy('crttrainings.id')->get();
		$niclivetraining = count($niclivetraining);
		$nicliveexecutive = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->wherein('user_details.user_id',$alluser)
						->wherein('crt_nomination_office.office_id',$allofficeid)
						->where('crttrainings.status','1')
						->where('crttrainings.training_type','3')->groupBy('crttrainings.id')->count();
		
		$nicliveseminar = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->wherein('user_details.user_id',$alluser)
						->wherein('crt_nomination_office.office_id',$allofficeid)
						->where('crttrainings.status','1')
						->where('crttrainings.training_type','5')->groupBy('crttrainings.id')->count();
		
		$niccompletedtraining = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->whereDate('crttrainings.end_date', '<', $enddate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','6')->groupBy('crttrainings.id')->get();


		$nictotaltraining = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','6')->groupBy('crttrainings.id')->get();

		$niconlinetraining = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','6')->groupBy('crttrainings.id')->get();

		$nicclassroomtraining = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','6')->groupBy('crttrainings.id')->get();

		$nicclassroomtraining = count($nicclassroomtraining);
		$niconlinetraining = count($niconlinetraining);
		$nictotaltraining = count($nictotaltraining);
		
		$niccompletedexecutive = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->whereDate('crttrainings.end_date', '<', $enddate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3')->groupBy('crttrainings.id')->get();

		$nictotalexecutive = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3')->groupBy('crttrainings.id')->get();

		$niconlineexecutive = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3')->groupBy('crttrainings.id')->get();

		$nicclassroomexecutive = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','0')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3')->groupBy('crttrainings.id')->get();

		$nicclassroomexecutive = count($nicclassroomexecutive);
		$niconlineexecutive = count($niconlineexecutive);
		$nictotalexecutive = count($nictotalexecutive);
		
		$niccompletedseminar = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->whereDate('crttrainings.end_date', '<', $enddate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5')->groupBy('crttrainings.id')->get();

		$nictotalseminar = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5')->groupBy('crttrainings.id')->get();

		$niconlineseminar = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5')->groupBy('crttrainings.id')->get();

		$nicclassroomseminar = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluser)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','0')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5')->groupBy('crttrainings.id')->get();
		$nicclassroomseminar = count($nicclassroomseminar);
		$niconlineseminar = count($niconlineseminar);
		$nictotalseminar = count($nictotalseminar);
		
		$niccompletedtraining=count($niccompletedtraining);
		$niccompletedexecutive=count($niccompletedexecutive);
		$niccompletedseminar=count($niccompletedseminar);
		
		$nicupcomingtraining = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->whereDate('crttrainings.start_date', '>', $startdate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('crt_designations.designation_id',$designationid)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','6')->groupBy('crttrainings.id')->get();
		
		$nicupcomingseminar = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->whereDate('crttrainings.start_date', '>', $startdate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('crt_designations.designation_id',$designationid)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5')->groupBy('crttrainings.id')->get();
		
		$nicupcomingexecutive = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->whereDate('crttrainings.start_date', '<', $startdate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('crt_designations.designation_id',$designationid)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3')->groupBy('crttrainings.id')->get();
		
		$nicupcomingtraining=count($nicupcomingtraining);
		$nicupcomingseminar=count($nicupcomingseminar);
		$nicupcomingexecutive=count($nicupcomingexecutive);
		
		$crttrainingcount=$niccompletedtraining+$nicupcomingtraining;
		$executivebrifing=$niccompletedexecutive+$nicupcomingexecutive;
		$seminarcount=$niccompletedseminar+$nicupcomingseminar;
		
		$nicetotaluser=count($nicuser);
		$niceactiveuser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->where('users.active','1')
							->wherein('user_details.user_id',$alluser)->where('user_details.department_id',$departmentid)
							->groupBy('users.id')->get();
		$niceactiveuser=count($niceactiveuser);
		
		/*$array = array();
		$array1 = array();
		$array2 = array();
		
		$array = implode(', ', array_unique($designationid));
		$array1 = implode(', ', array_unique($alluser));
		$array2 = implode(', ', array_unique($allofficeid));
		
		
		$enrollment = DB::select("SELECT designation, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = 1 and crt.training_type = 6 and crt.end_date < '".$enddate."' and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.")) as totalcrtuser, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = '1' and crt.training_type = 3 and crt.end_date < '".$enddate."' and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.")) as total_ex_user, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = '1' and crt.training_type = 5 and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.") and crt.end_date < '".$enddate."') as seminar,0 as webinar,(SELECT count(*) as totalusers FROM users_mappings_view as um join `certificates` cs ON um.id = cs.user_id join courses as c on c.id = cs.course_id join course_department as cd on c.id = cd.course_id join locations as l on um.office_id = l.id where um.designation_id = designations.id and cd.department_id = ".$departmentid." and c.published = '1' and um.id IN (".$array1.") and um.office_id IN (".$array2.")) as training FROM designations WHERE id IN (".$array.")");
		
		$enrolldesignation=array();
		$enrolltotalcrtuser=array();
		$enrolltotal_ex_user=array();
		$enrollseminar=array();
		$enrollwebinar=array();
		$enrolltraining=array();
		
		foreach($enrollment as $en){
			$enrolldesignation[]='"' . $en->designation. '"';
			$enrolltotalcrtuser[]= $en->totalcrtuser;
			$enrolltotal_ex_user[]= $en->total_ex_user;
			$enrollseminar[]=$en->seminar;
			$enrollwebinar[]=$en->webinar;
			$enrolltraining[]=$en->training;
		}
		
		$course_designation = '['.implode(",", $enrolldesignation).']';
		$course_totalcrtuser = '['.implode(",", $enrolltotalcrtuser).']';
		$course_total_ex_user = '['.implode(",", $enrolltotal_ex_user).']';
		$course_seminar = '['.implode(",", $enrollseminar).']';
		$course_webinar = '['.implode(",", $enrollwebinar).']';
		$course_training = '['.implode(",", $enrolltraining).']';*/
		
		$ufunctionalroleid="";
		$udivisionid="";
		$ustateid="";
		$udesignationid="";
		$uuserid=""; 
		
		$tracks=DB::table("tracks")->where('department_id',$departmentid)->where('status','1')->get();
		
		$certificatuser = DB::table('certificates')
							->select('user_id')->groupBy('user_id')
							->wherein('user_id',$alluser)->where('status','1')->limit(10)->get();
		$truser_ids = array();
		foreach ($certificatuser as $val) {
			$truser_ids[]=$val->user_id;
		}
		$nictopperformer  = User::groupBy('id')
								->whereIn('id', $truser_ids)
								->where('active', '1')
								->get();
		$nictopperformer = count($nictopperformer);

		$coursesarray = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->pluck('courses.id')->toArray();

        
        $coursesaccess = DB::table("order_items")
        				->join('orders', 'orders.id', '=', 'order_items.order_id')
        				->whereIn('orders.user_id',[$alluser])
        				->whereIn('item_id',$coursesarray)->groupBy('item_id','user_id')->pluck('item_id');

        $coursesaccessedby = count($coursesaccess);

        $totalnichearea = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->count();

        $totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();
        $totalnicheareacoursescount = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->select('sub_cat_id')->get();
        $totalnicheareacoursescount=count($totalnicheareacoursescount);
        
        $totalnicheareauserlist = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->pluck('id')->toArray();

        $totalnicheareausercountlist = DB::table("certificates")
                                    ->whereIn('course_id',$totalnicheareauserlist)
                                    ->groupBy('user_id')->get();

        $totalnicheareausercountlist = count($totalnicheareausercountlist);
		
		//'course_designation','course_totalcrtuser','course_total_ex_user','course_seminar','course_webinar','course_training',
		return view('backend.user-dashboard',compact('nicfunctionalrole','nicstates','nicdesignation','nicuser','nicdivision','crttrainingcount','coursescount','executivebrifing','seminarcount','niclivetraining','nicliveseminar','nicliveexecutive','niccompletedtraining','nicupcomingtraining','nicetotaluser','niceactiveuser','nictopcoursecompleted','niccompletedexecutive','nicupcomingexecutive','niccompletedseminar','nicupcomingseminar','nicloginuser','startdate','enddate','tracks','ufunctionalroleid','udivisionid','ustateid','udesignationid','uuserid','nictopperformer','nicclassroomtraining','niconlinetraining','nictotaltraining','nicclassroomexecutive','niconlineexecutive','nictotalexecutive','nicclassroomseminar','niconlineseminar','nictotalseminar','coursesaccessedby','totalnichearea','totalnicheareacoursescount','totalnicheareausercountlist'));
	}else{
		abort("404");
		}
	}
	}
	
	public function userSearchDashboard(Request $request)
    {
		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{
			if(!auth()->user()->isAdmin() && auth()->user()->is_admin != 1){	
			if(is_array($request->input('daterange'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $daterange=$request->input('daterange');
            }
            
		
		$words = explode(' - ', $daterange);
		$last_word = array_pop($words);
		$first_chunk = implode(' ', $words);
		$enddate = date("Y-m-d", strtotime($last_word) );
		$startdate = date("Y-m-d", strtotime($first_chunk) );
		
		
		if(!empty($request->input('functionalrole_id'))){
			if(is_array($request->input('functionalrole_id'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $ufunctionalroleid=base64_decode($request->input('functionalrole_id'));
            }
        }else{
            $ufunctionalroleid="0";
        }
		
		if(!empty($request->input('division_id'))){
			if(is_array($request->input('division_id'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $udivisionid=base64_decode($request->input('division_id'));
            }
            
        }else{
            $udivisionid="0";
        }

		if(!empty($request->input('state_id'))){
			if(is_array($request->input('state_id'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $ustateid=base64_decode($request->input('state_id'));
            }
        }else{
            $ustateid="0";
        }

		if(!empty($request->input('designation_id'))){
			if(is_array($request->input('designation_id'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $udesignationid=base64_decode($request->input('designation_id'));
            }
        }else{
            $udesignationid="0";
        }

		if(!empty($request->input('user_id'))){
			if(is_array($request->input('user_id'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $uuserid=base64_decode($request->input('user_id'));
            }
            
        }else{
            $uuserid="0";
        }
		
		$departmentid="";
		$userdesignationid="";
		
		$luserid = auth()->user()->id;
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$allofficeid=array();
		$alluser=array();
		
		$allofficeidff=array();
		$alluserff=array();
        $stateid=array();
		$divisionid=array();
		$functionalid=array();
		$designationid=array();
		
		$hog = DB::table("user_details")->where('hog_id',$luserid)->where('hod_id',$luserid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$luserid)->where('hod_id',$luserid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}else{
			
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
			
		
		foreach($nicuser as $user){
			$alluserff[]=$user->id;
			$allofficeidff[]=$user->office_id;
			$stateid[]=$user->state_id;
			$divisionid[]=$user->organisationaldept_id;
			$functionalid[]=$user->organisationaldept_role;
			$designationid[]=$user->designation_id;
		}
		
		
		
		$nicstates = States::where('status', '=', 1)->wherein('id',$stateid)->select('state', 'id')->get();
		
		$nicfunctionalrole=DB::table("department_role")->where('department_id',$departmentid)->wherein('id',$functionalid)->where('status','1')->select('role_name', 'id')->get();
		
		$nicdivision=DB::table("organization_departments")->where('department_id',$departmentid)->wherein('id',$divisionid)->where('status','1')->select('department_name', 'id')->get();
		
		$nicdesignation = DB::table("designations")->where('department_id',$departmentid)->wherein('id',$designationid)->where('status','1')->select('designation', 'id')->get();
		
		$coursescount = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->count();
		$nicloginuser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
						->where('user_details.department_id',$departmentid)->where('users.user_login','1')->count();
		
		$certificat = DB::table('certificates')->select('course_id')->groupBy('course_id')->where('status','1')->limit(10)->get();
            $trcourse_ids = array();
            foreach ($certificat as $val) {
                $trcourse_ids[]=$val->course_id;
            }
      	$nictopcoursecompleteds  = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
                            ->select('courses.title','courses.id')
                            ->groupBy('order_items.item_id')
                            ->whereIn('courses.id', $trcourse_ids)
                            ->where('course_department.department_id',$departmentid)
                            ->where('published', '1')
                            ->get();
		$nictopcoursecompleted = count($nictopcoursecompleteds );
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
						->where('crttrainings.status','1')->where('crttrainings.training_type','6')->groupBy('crttrainings.id');
						if($ustateid!="0"){
							$niclivetraining =$livequery->where('locations.state_id',$ustateid)->get();
						}if($uuserid!="0"){
							$niclivetraining =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
						}if($ufunctionalroleid!="0"){
							$niclivetraining=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
						}if($udivisionid!="0"){
							$niclivetraining=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
						 }if($udesignationid!="0"){
							$niclivetraining=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
						 }else{
							$niclivetraining =$livequery->get();
						}
						
		$niclivetraining = count($niclivetraining);
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
						->where('crttrainings.status','1')->where('crttrainings.training_type','3');
						if($ustateid!="0"){
							$nicliveexecutive =$livequery->where('locations.state_id',$ustateid)->get();
						}if($uuserid!="0"){
							$nicliveexecutive =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
						}if($ufunctionalroleid!="0"){
							$nicliveexecutive=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
						}if($udivisionid!="0"){
							$nicliveexecutive=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
						}if($udesignationid!="0"){
							$nicliveexecutive=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
						}else{
							$nicliveexecutive =$livequery->get();
						}
						
		$nicliveexecutive = count($nicliveexecutive);
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->wherein('user_details.user_id',$alluserff)
						->wherein('crt_nomination_office.office_id',$allofficeidff)
						->where('crttrainings.status','1')->where('crttrainings.training_type','5');
						if($ustateid!="0"){
							$nicliveseminar =$livequery->where('locations.state_id',$ustateid)->get();
						}if($uuserid!="0"){
							$nicliveseminar =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
						}if($ufunctionalroleid!="0"){
							$nicliveseminar=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
						}if($udivisionid!="0"){
							$nicliveseminar=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
						}if($udesignationid!="0"){
							$nicliveseminar=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
						}else{
							$nicliveseminar =$livequery->get();
						}
						
		$nicliveseminar = count($nicliveseminar);
		$livequery = DB::table("crttrainings")
								->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->whereDate('crttrainings.end_date', '<', $enddate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','6');
								if($ustateid!="0"){
									$niccompletedtraining =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$niccompletedtraining =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$niccompletedtraining=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$niccompletedtraining=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$niccompletedtraining=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$niccompletedtraining =$livequery->get();
								}

		$livequery = DB::table("crttrainings")
								->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','6');
								if($ustateid!="0"){
									$nictotaltraining =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$nictotaltraining =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$nictotaltraining=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$nictotaltraining=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$nictotaltraining=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$nictotaltraining =$livequery->get();
								}

		$nictotaltraining = count($nictotaltraining);

		$livequery = DB::table("crttrainings")
								->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','6');
								if($ustateid!="0"){
									$niconlinetraining =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$niconlinetraining =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$niconlinetraining=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$niconlinetraining=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$niconlinetraining=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$niconlinetraining =$livequery->get();
								}
		$niconlinetraining =count($niconlinetraining);

		$livequery = DB::table("crttrainings")
								->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','0')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','6');
								if($ustateid!="0"){
									$nicclassroomtraining =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$nicclassroomtraining =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$nicclassroomtraining=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$nicclassroomtraining=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$nicclassroomtraining=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$nicclassroomtraining =$livequery->get();
								}
		$nicclassroomtraining = count($nicclassroomtraining);
								
		$livequery = DB::table("crttrainings")
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->whereDate('crttrainings.end_date', '<', $enddate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3');
								if($ustateid!="0"){
									$niccompletedexecutive =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$niccompletedexecutive =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$niccompletedexecutive=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$niccompletedexecutive=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$niccompletedexecutive=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$niccompletedexecutive =$livequery->get();
								}

		$livequery = DB::table("crttrainings")
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3');
								if($ustateid!="0"){
									$nictotalexecutive =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$nictotalexecutive =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$nictotalexecutive=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$nictotalexecutive=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$nictotalexecutive=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$nictotalexecutive =$livequery->get();
								}
		$nictotalexecutive = count($nictotalexecutive);

		$livequery = DB::table("crttrainings")
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3');
								if($ustateid!="0"){
									$niconlineexecutive =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$niconlineexecutive =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$niconlineexecutive=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$niconlineexecutive=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$niconlineexecutive=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$niconlineexecutive =$livequery->get();
								}
		$niconlineexecutive = count($niconlineexecutive);

		$livequery = DB::table("crttrainings")
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','0')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3');
								if($ustateid!="0"){
									$nicclassroomexecutive =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$nicclassroomexecutive =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$nicclassroomexecutive=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$nicclassroomexecutive=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$nicclassroomexecutive=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$nicclassroomexecutive =$livequery->get();
								}
		$nicclassroomexecutive = count($nicclassroomexecutive);						
		
		$livequery = DB::table("crttrainings")
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->whereDate('crttrainings.end_date', '<', $enddate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5');
								if($ustateid!="0"){
									$niccompletedseminar =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$niccompletedseminar =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$niccompletedseminar=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$niccompletedseminar=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$niccompletedseminar=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$niccompletedseminar =$livequery->get();
								}

		$livequery = DB::table("crttrainings")
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5');
								if($ustateid!="0"){
									$nictotalseminar =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$nictotalseminar =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$nictotalseminar=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$nictotalseminar=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$nictotalseminar=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$nictotalseminar =$livequery->get();
								}
		$nictotalseminar =count($nictotalseminar);

		$livequery = DB::table("crttrainings")
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5');
								if($ustateid!="0"){
									$niconlineseminar =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$niconlineseminar =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$niconlineseminar=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$niconlineseminar=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$niconlineseminar=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$niconlineseminar =$livequery->get();
								}
		$niconlineseminar = count($niconlineseminar);

		$livequery = DB::table("crttrainings")
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->where('crttrainings.department_id',$departmentid)
								->wherein('user_details.user_id',$alluserff)
								->wherein('crt_nomination_office.office_id',$allofficeidff)
								->where('crttrainings.status','1')
								->where('crttrainings.mode_of_training','0')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5');
								if($ustateid!="0"){
									$nicclassroomseminar =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$nicclassroomseminar =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$nicclassroomseminar=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$nicclassroomseminar=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$nicclassroomseminar=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$nicclassroomseminar =$livequery->get();
								}

		$nicclassroomseminar = count($nicclassroomseminar);

								
		$niccompletedtraining=count($niccompletedtraining);
		$niccompletedexecutive=count($niccompletedexecutive);
		$niccompletedseminar=count($niccompletedseminar);
		
		$livequery = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->whereDate('crttrainings.start_date', '>', $startdate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('crt_designations.designation_id',$designationid)
								
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','6');
								if($ustateid!="0"){
									$nicupcomingtraining =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$nicupcomingtraining =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($udesignationid!="0"){
									$nicupcomingtraining=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$nicupcomingtraining =$livequery->get();
								}
								
		
		$livequery = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->whereDate('crttrainings.start_date', '>', $startdate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('crt_designations.designation_id',$designationid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5');
								if($ustateid!="0"){
									$nicupcomingseminar =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$nicupcomingseminar =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($udesignationid!="0"){
									$nicupcomingseminar=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$nicupcomingseminar =$livequery->get();
								}

		
		$nicupcomingexecutive = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->whereDate('crttrainings.start_date', '>', $startdate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('crt_designations.designation_id',$designationid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3');
								if($ustateid!="0"){
									$nicupcomingexecutive =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$nicupcomingexecutive =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
								}if($udesignationid!="0"){
									$nicupcomingexecutive=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
								}else{
									$nicupcomingexecutive =$livequery->get();
								}

		
		$nicupcomingtraining=count($nicupcomingtraining);
		$nicupcomingseminar=count($nicupcomingseminar);
		$nicupcomingexecutive=count($nicupcomingexecutive);
		
		$crttrainingcount=$niccompletedtraining+$nicupcomingtraining;
		$executivebrifing=$niccompletedexecutive+$nicupcomingexecutive;
		$seminarcount=$niccompletedseminar+$nicupcomingseminar;
		
		
		$niceactiveuser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->where('users.active','1')
							->where('users.id',$luserid)->where('user_details.department_id',$departmentid)
							->groupBy('users.id')->get();
		$niceactiveuser=count($niceactiveuser);
		
		if($hog>0){
			$nicfilteruser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
		}elseif($hod>0){
			$nicfilteruser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
	}else{
			$nicfilteruser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->orderBy('users.first_name', 'asc');
		}
		
		if($ustateid!="0"){
			$nicfilteruserlist =$nicfilteruser->where('locations.state_id',$ustateid)->get();
		}if($uuserid!="0"){
			$nicfilteruserlist =$nicfilteruser->where('user_details.user_id',$uuserid)->get();
		}if($ufunctionalroleid!="0"){
			$nicfilteruserlist=$nicfilteruser->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
		}if($udivisionid!="0"){
			$nicfilteruserlist=$nicfilteruser->Where('user_details.organisationaldept_id',$udivisionid)->get();
		}if($udesignationid!="0"){
			$nicfilteruserlist=$nicfilteruser->Where('user_details.designation_id',$udesignationid)->get();
		}else{
			$nicfilteruserlist =$nicfilteruser->get();
		}
		$nicetotaluser=count($nicfilteruserlist);
		$filterdesignationid =array();
		$filteralluser = array();
		$filterallofficeid =array();
		
		//if(count($nicfilteruserlist)>0){
			foreach($nicfilteruserlist as $userss){
				$filterdesignationid[]=$userss->designation_id;
				$filteralluser[]=$userss->id;
				$filterallofficeid[]=$userss->office_id;
			}
		//}else{
			//$filterdesignationid[] = array();
			//$filteralluser[]= array();
			//$filteralluser[]= array();
		//}
		
		
		/*$filterarray=array();
		$array1=array();
		$array2=array();
		//dd(count($filterdesignationid));
		if(count($filterdesignationid)==0){
			$filterarray = "0";
		}else{
			$filterarray = implode(', ', array_unique($filterdesignationid));
			
		}
		if(count($filteralluser)==0){
			$array1 = "0";
		}else{
			$array1 = implode(', ', array_unique($filteralluser));
		}
		if(count($filterallofficeid)==0){
			$array2 = "0";
		}else{
			$array2 = implode(', ', array_unique($filterallofficeid));
		}
		//$filterarray = implode(', ', array_unique($filterdesignationid));
		//$array1 = implode(', ', array_unique($filteralluser));
		//$array2 = implode(', ', array_unique($filterallofficeid));
		
		$enrollment = DB::select("SELECT designation, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = 1 and crt.training_type = 6 and crt.end_date < '".$enddate."'  and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.")) as totalcrtuser, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = '1' and crt.training_type = 3 and crt.end_date < '".$enddate."'  and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.")) as total_ex_user, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = '1' and crt.training_type = 5  and crt.end_date < '".$enddate."'  and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.")) as seminar,0 as webinar,(SELECT count(*) as totalusers FROM users_mappings_view as um join `certificates` cs ON um.id = cs.user_id join courses as c on c.id = cs.course_id join course_department as cd on c.id = cd.course_id join locations as l on um.office_id = l.id where um.designation_id = designations.id and cd.department_id = ".$departmentid." and c.published = '1' and um.id IN (".$array1.") and um.office_id IN (".$array2.")) as training FROM designations  WHERE id IN (".$filterarray.")");
		
		$enrolldesignation=array();
		$enrolltotalcrtuser=array();
		$enrolltotal_ex_user=array();
		$enrollseminar=array();
		$enrollwebinar=array();
		$enrolltraining=array();
		
		foreach($enrollment as $en){
			$enrolldesignation[]='"' . $en->designation. '"';
			$enrolltotalcrtuser[]= $en->totalcrtuser;
			$enrolltotal_ex_user[]= $en->total_ex_user;
			$enrollseminar[]=$en->seminar;
			$enrollwebinar[]=$en->webinar;
			$enrolltraining[]=$en->training;
		}
		
		$course_designation = '['.implode(",", $enrolldesignation).']';
		$course_totalcrtuser = '['.implode(",", $enrolltotalcrtuser).']';
		$course_total_ex_user = '['.implode(",", $enrolltotal_ex_user).']';
		$course_seminar = '['.implode(",", $enrollseminar).']';
		$course_webinar = '['.implode(",", $enrollwebinar).']';
		$course_training = '['.implode(",", $enrolltraining).']';*/
		
		
		
		$tracks=DB::table("tracks")->where('department_id',$departmentid)->where('status','1')->get();
		
		$certificatuser = DB::table('certificates')
							->select('user_id')->groupBy('user_id')
							->wherein('user_id',$alluserff)->where('status','1')->limit(10)->get();
		$truser_ids = array();
		foreach ($certificatuser as $val) {
			$truser_ids[]=$val->user_id;
		}
		$nictop  = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->groupBy('users.id')
								->whereIn('users.id', $truser_ids)
								->where('active', '1');
								if($ustateid!="0"){
									$nictopperformer =$nictop->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$nictopperformer =$nictop->where('user_details.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$nictopperformer=$nictop->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$nictopperformer=$nictop->Where('user_details.organisationaldept_id',$udivisionid)->get();
								 }if($udesignationid!="0"){
									$nictopperformer=$nictop->Where('user_details.designation_id',$udesignationid)->get();
								 }else{
									$nictopperformer =$nictop->get();
								}
								
		$nictopperformer = count($nictopperformer);
		
		$coursesarray = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->pluck('courses.id')->toArray();

		$coursesaccess = DB::table("order_items")
        				->join('orders', 'orders.id', '=', 'order_items.order_id')
        				->join('user_details', 'orders.user_id', '=', 'user_details.user_id')
        				->join('locations', 'locations.id', '=', 'user_details.office_id')
        				->whereIn('orders.user_id',[$alluser])
        				->whereIn('order_items.item_id',[$coursesarray])->groupBy('order_items.item_id','user_details.user_id');
        				if($ustateid!="0"){
								$coursesaccesscount =$coursesaccess->where('locations.state_id',$ustateid)->get();
						}if($uuserid!="0"){
								$coursesaccesscount =$coursesaccess->where('user_details.user_id',$uuserid)->get();
						}if($ufunctionalroleid!="0"){
								$coursesaccesscount=$coursesaccess->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
						}if($udivisionid!="0"){
								$coursesaccesscount=$coursesaccess->Where('user_details.organisationaldept_id',$udivisionid)->get();
						}if($udesignationid!="0"){
								$coursesaccesscount=$coursesaccess->Where('user_details.designation_id',$udesignationid)->get();
						}else{
								$coursesaccesscount =$coursesaccess->get();
						}
        $coursesaccessedby = count($coursesaccesscount);


        $totalnichearea = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->count();

        $totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();
        $totalnicheareacoursescount = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->select('sub_cat_id')->get();
        $totalnicheareacoursescount=count($totalnicheareacoursescount);
        
        $totalnicheareauserlist = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->pluck('id')->toArray();

        $totalnicheareausercountlist = DB::table("certificates")
                                    ->whereIn('course_id',$totalnicheareauserlist)
                                    ->groupBy('user_id')->get();

        $totalnicheareausercountlist = count($totalnicheareausercountlist);
		
		return view('backend.user-dashboard',compact('nicfunctionalrole','nicstates','nicdesignation','nicuser','nicdivision','crttrainingcount','coursescount','executivebrifing','seminarcount','niclivetraining','nicliveseminar','nicliveexecutive','niccompletedtraining','nicupcomingtraining','nicetotaluser','niceactiveuser','nictopcoursecompleted','niccompletedexecutive','nicupcomingexecutive','niccompletedseminar','nicupcomingseminar','nicloginuser','startdate','enddate','tracks','ufunctionalroleid','udivisionid','ustateid','udesignationid','uuserid','nictopperformer','nicclassroomtraining','niconlinetraining','nictotaltraining','nicclassroomexecutive','niconlineexecutive','nictotalexecutive','nicclassroomseminar','niconlineseminar','nictotalseminar','coursesaccessedby','totalnichearea','totalnicheareacoursescount','totalnicheareausercountlist'));
		}else{
			abort("404"); 
		}
	}
	}
}