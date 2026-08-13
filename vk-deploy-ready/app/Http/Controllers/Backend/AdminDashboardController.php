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
use App\Events\Frontend\Auth\UserLoggedIn;
use App\Events\Frontend\Auth\UserLoggedOut;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Repositories\Frontend\Auth\UserSessionRepository;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Input;
use Illuminate\Http\Request;
use Session;
use Auth;
use Redirect;

class AdminDashboardController extends Controller
{


	public function adminDashboard(Request $request)
    {
		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{
		if(auth()->user()->is_admin == 1){	

	    
		$departmentid="";
		$userdesignationid="";
		$userofficeid="";
		$userid = auth()->user()->id;

		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)
					->select('office_id','designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
				$userofficeid = $user[0]->office_id;
            }
        }

		$userofficedesids=array();
		$nicuseroffice = User::join('user_details', 'users.id', '=', 'user_details.user_id')
					->where('user_details.office_id',$userofficeid)->groupBy('user_details.designation_id','user_details.office_id')->get();
		foreach($nicuseroffice as $office){
			$userdesignationids[]=$office->designation_id;
			$userofficedesids[]=$office->office_id;
		}
		
		$parentiddata = DB::table('locations')->where('id',$userofficeid)
					->select('id','parent_office_id')->first();

		
		$parentid = $parentiddata->parent_office_id;
		
		date_default_timezone_set('Asia/Kolkata');
        $currentDate=date('Y-m-d');
		$startdate=$currentDate;
		$enddate=$currentDate;
		
		$alluser=array();
        $stateid=array();
		$divisionid=array();
		$functionalid=array();
		$designationid=array();
		
		
		
		$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.office_id', $userofficeid)->get();
		
		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$stateid[]=$user->state_id;
			$divisionid[]=$user->organisationaldept_id;
			$functionalid[]=$user->organisationaldept_role;
			$designationid[]=$user->designation_id;
		}
		      
		$totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();

        
		$nicstates = States::where('status', '=', 1)->wherein('id',$stateid)->select('state', 'id')->get();
		
		$nicfunctionalrole=DB::table("department_role")->where('department_id',$departmentid)->wherein('id',$functionalid)->where('status','1')->select('role_name', 'id')->get();
		
		$nicdivision=DB::table("organization_departments")->where('department_id',$departmentid)->wherein('id',$divisionid)->where('status','1')->select('department_name', 'id')->get();
		
		$nicdesignation = DB::table("designations")->where('department_id',$departmentid)->wherein('id',$designationid)->where('status','1')->select('designation', 'id')->get();
		
		$coursescount = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->count();

		$totalnichearea = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->count();

		$totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();
		$totalnicheareacoursescount = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->select('sub_cat_id')->get();
		$totalnicheareacoursescount=count($totalnicheareacoursescount);
		
		$totalnicheareauserlist = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->pluck('id')->toArray();

		$totalnicheareausercountlist = DB::table("certificates")->whereIn('course_id',$totalnicheareauserlist)->groupBy('user_id')->get();

		$totalnicheareausercountlist = count($totalnicheareausercountlist);

		$coursesarray = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->pluck('courses.id')->toArray();

		
		$coursesaccess = DB::table("order_items")->whereIn('item_id',$coursesarray)->groupBy('item_id')->pluck('item_id');
		$coursesaccessedby = count($coursesaccess);

		$nicloginuser1 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
						//->join('locations','locations.id','=','user_details.office_id')
						->where('user_details.department_id',$departmentid)
						->where('user_details.office_id', $userofficeid)->where('users.active','1')->where('users.user_login','1')->groupBy('user_details.user_id')->get();
		$nicloginuser = count($nicloginuser1);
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
						->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')
						->where('crttrainings.training_type','6');
						if($parentid=="0"){
									$niclivetraining=$niclivetraining->whereIn('crttrainings.training_for',['Head Quarter','PAN India'])
														
														->groupBy('crttrainings.id')
														->get();
								}else{
									$niclivetraining=$niclivetraining->where('crt_nomination_office.office_id', $userofficeid)
														->groupBy('crttrainings.id')
														->get();
								}
						
		$niclivetraining = count($niclivetraining);	
		
		$nicliveexecutive = DB::table("crttrainings")
						->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid);
						if($parentid=="0"){
									$nicliveexecutive=$nicliveexecutive->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','3')->get();
								}else{
									$nicliveexecutive=$nicliveexecutive->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','3')->get();
								}
		$nicliveexecutive = count($nicliveexecutive);

		$nicliveseminar = DB::table("crttrainings")
						->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid);
						if($parentid=="0"){

									$nicliveseminar=$nicliveseminar->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','5')->get();
								}else{
									$nicliveseminar=$nicliveseminar->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','5')->get();
								}
		$nicliveseminar = count($nicliveseminar);						
		
		$nictotaltraining = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$nictotaltraining=$nictotaltraining->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','6')->get();
								}else{
									$nictotaltraining=$nictotaltraining->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','6')->get();
								}

		$niconlinetraining = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->where('crttrainings.mode_of_training',1)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$niconlinetraining=$niconlinetraining->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','6')->get();
								}else{
									$niconlinetraining=$niconlinetraining->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','6')->get();
								}

		$nicclassroomtraining = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->where('crttrainings.mode_of_training',0)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$nicclassroomtraining=$nicclassroomtraining->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','6')->get();
								}else{
									$nicclassroomtraining=$nicclassroomtraining->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','6')->get();
								}

		$niccompletedtraining = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->whereDate('crttrainings.end_date', '<', $enddate)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$niccompletedtraining=$niccompletedtraining->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','6')->get();
								}else{
									$niccompletedtraining=$niccompletedtraining->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','6')->get();
								}

								
		$nictotalexecutive = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$nictotalexecutive=$nictotalexecutive->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','3')->get();
								}else{
									$nictotalexecutive=$nictotalexecutive->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','3')->get();
								}

		$niconlineexecutive = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->where('crttrainings.mode_of_training',1)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$niconlineexecutive=$niconlineexecutive->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','3')->get();
								}else{
									$niconlineexecutive=$niconlineexecutive->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','3')->get();
								}

		$nicclassroomexecutive = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->where('crttrainings.mode_of_training',0)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$nicclassroomexecutive=$nicclassroomexecutive->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','3')->get();
								}else{
									$nicclassroomexecutive=$nicclassroomexecutive->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','3')->get();
								}

		$niccompletedexecutive = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->whereDate('crttrainings.end_date', '<', $enddate)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$niccompletedexecutive=$niccompletedexecutive->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','3')->get();
								}else{
									$niccompletedexecutive=$niccompletedexecutive->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','3')->get();
								}
		
		$niccompletedseminar = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->whereDate('crttrainings.end_date', '<', $enddate)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$niccompletedseminar=$niccompletedseminar->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','5')->get();
								}else{
									$niccompletedseminar=$niccompletedseminar->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','5')->get();
								}

		$nictotalseminar = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$nictotalseminar=$nictotalseminar->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','5')->get();
								}else{
									$nictotalseminar=$nictotalseminar->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','5')->get();
								}

		$niconlineseminar = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->where('crttrainings.mode_of_training',1)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$niconlineseminar=$niconlineseminar->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','5')->get();
								}else{
									$niconlineseminar=$niconlineseminar->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','5')->get();
								}

		$nicclassroomseminar = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->where('crttrainings.mode_of_training',0)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$nicclassroomseminar=$nicclassroomseminar->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','5')->get();
								}else{
									$nicclassroomseminar=$nicclassroomseminar->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','5')->get();
								}
														
		$niconlinetraining = count($niconlinetraining);	
		$nicclassroomtraining = count($nicclassroomtraining);					
		$nictotaltraining = count($nictotaltraining);
		$niccompletedtraining=count($niccompletedtraining);
		$niccompletedexecutive=count($niccompletedexecutive);
		$nictotalexecutive = count($nictotalexecutive);
		$niconlineexecutive=count($niconlineexecutive);
		$nicclassroomexecutive=count($nicclassroomexecutive);
		$niccompletedseminar=count($niccompletedseminar);
		$niconlineseminar=count($niconlineseminar);
		$nictotalseminar=count($nictotalseminar);
		$nicclassroomseminar=count($nicclassroomseminar);
		
		$nicupcomingtraining = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->whereDate('crttrainings.start_date', '>', $startdate)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$nicupcomingtraining=$nicupcomingtraining->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','6')->get();
								}else{
									$nicupcomingtraining=$nicupcomingtraining->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','6')->get();
								}
		
		$nicupcomingseminar = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->whereDate('crttrainings.start_date', '>', $startdate)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$nicupcomingseminar=$nicupcomingseminar->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','5')->get();
								}else{
									$nicupcomingseminar=$nicupcomingseminar->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5')->get();
								}
								
								
		
		$nicupcomingexecutive = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->whereDate('crttrainings.start_date', '>', $startdate)
								->where('crttrainings.department_id',$departmentid);
								if($parentid=="0"){
									$nicupcomingexecutive=$nicupcomingexecutive->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->where('crttrainings.status','1')
														->groupBy('crttrainings.id')
														->where('crttrainings.training_type','3')->get();
								}else{
									$nicupcomingexecutive=$nicupcomingexecutive->where('crt_nomination_office.office_id', $userofficeid)
														->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3')->get();
								}
								
		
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
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
							->where('user_details.office_id', $userofficeid)->groupBy('users.id')->get();
		$niceactiveuser=count($niceactiveuser);
		
		$array = array();
		$array1 = array();
		$array2 = array();
		
		$array = implode(', ', array_unique($userdesignationids));
		$array1 = implode(', ', array_unique($alluser));
		$array2 = implode(', ', array_unique($userofficedesids));
		//dd($userofficeid);
		$enrollment = DB::select("SELECT designation, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = 1 and crt.training_type = 6 and crt.end_date < '".$enddate."' and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.")) as totalcrtuser, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = '1' and crt.training_type = 3 and crt.end_date < '".$enddate."' and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.")) as total_ex_user, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = '1' and crt.training_type = 5 and crt.end_date < '".$enddate."' and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.")) as seminar,0 as webinar,(SELECT count(*) as totalusers FROM users_mappings_view as um join `certificates` cs ON um.id = cs.user_id join courses as c on c.id = cs.course_id join course_department as cd on c.id = cd.course_id join locations as l on um.office_id = l.id where um.designation_id = designations.id and cd.department_id = ".$departmentid." and c.published = '1' and um.id IN (".$array1.") and um.office_id IN (".$array2.")) as training FROM designations WHERE id IN (".$array.")");
		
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
		$course_training = '['.implode(",", $enrolltraining).']';
		
		$ufunctionalroleid="";
		$udivisionid="";
		$ustateid="";
		$udesignationid="";
		$uuserid=""; 
		
		$tracks=DB::table("tracks")
				->join('user_tracks', 'user_tracks.track_id', '=', 'tracks.id')
				->where('tracks.department_id',$departmentid)
				->where('user_tracks.user_id',auth()->user()->id)
				->where('status','1')->get();
		
		$livetraining = array();
		
		$certificatuser = DB::table('certificates')->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
							->select('certificates.user_id')->groupBy('certificates.user_id')
							->where('user_details.office_id', $userofficeid)->where('status','1')->limit(10)->get();
		$truser_ids = array();
		foreach ($certificatuser as $val) {
			$truser_ids[]=$val->user_id;
		}
		$nictopperformer  = User::groupBy('id')
								->whereIn('id', $truser_ids)
								->where('active', '1')
								->get();
		$nictopperformer = count($nictopperformer);
		
		return view('backend.admin-dashboard',compact('nicfunctionalrole','nicstates','nicdesignation','nicuser','nicdivision','livetraining','crttrainingcount','coursescount','executivebrifing','seminarcount','niclivetraining','nicliveseminar','nicliveexecutive','niccompletedtraining','nicupcomingtraining','nicetotaluser','niceactiveuser','nictopcoursecompleted','niccompletedexecutive','nicupcomingexecutive','niccompletedseminar','nicupcomingseminar','course_designation','course_totalcrtuser','course_total_ex_user','course_seminar','course_webinar','course_training','nicloginuser','startdate','enddate','tracks','ufunctionalroleid','udivisionid','ustateid','udesignationid','uuserid','nictopperformer','coursesaccessedby','niconlinetraining','nicclassroomtraining','nictotaltraining','nictotalexecutive','niconlineexecutive','nicclassroomexecutive','niconlineseminar','nictotalseminar','nicclassroomseminar','totalnichearea','totalnicheareacoursescount','totalnicheareausercountlist'));
		}else{
			abort("404");
		}
	}
	}
	
	public function adminSearchDashboard(Request $request)
    {
		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{
			if(auth()->user()->is_admin == 1){
		$departmentid="";
		$userdesignationid="";
		$userofficeid="";
		
		$daterange=$request->input('daterange');
		$words = explode(' - ', $daterange);
		$last_word = array_pop($words);
		$first_chunk = implode(' ', $words);
		$enddate = date("Y-m-d", strtotime($last_word) );
		$startdate = date("Y-m-d", strtotime($first_chunk) );
		
		$userid = auth()->user()->id;
		
		
		if(is_array($request->input('functionalrole_id'))){
        if(!empty($request->input('functionalrole_id'))){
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
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)
					->select('office_id','designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
				$userofficeid = $user[0]->office_id;
             }
        }
		$userofficedesids=array();
		$nicuseroffice = User::join('user_details', 'users.id', '=', 'user_details.user_id')
					->where('user_details.office_id',$userofficeid)->groupBy('user_details.designation_id')->get();
		foreach($nicuseroffice as $office){
			$userofficedesids[]=$office->designation_id;
		}
		
		$parentiddata = DB::table('locations')->where('id',$userofficeid)
					->select('id','parent_office_id')->first();
		
		$parentid = $parentiddata->parent_office_id;
		
		
        $stateid=array();
		$divisionid=array();
		$functionalid=array();
		$designationid=array();
		$alluser=array();
		
		
		$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id')->orderBy('users.first_name', 'asc')->where('user_details.office_id', $userofficeid)->get();
		
		foreach($nicuser as $user){
			$alluser[]=$user->id;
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
						//->join('locations','locations.id','=','user_details.office_id')
						->where('user_details.department_id',$departmentid)
						->where('user_details.office_id', $userofficeid)->where('users.user_login','1')->count();
		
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
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->where('crttrainings.training_type','6')
						->select('crttrainings.id')->groupBy('crttrainings.id');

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
						 	if($parentid=="0"){
								$niclivetraining=$livequery->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])->get();
							}else{
								$niclivetraining=$livequery->where('crt_nomination_office.office_id', $userofficeid)->get();
							}
						}
		$niclivetraining = count($niclivetraining);
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->where('crttrainings.training_type','3')
						->select('crttrainings.id')->groupBy('crttrainings.id');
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
						 	if($parentid=="0"){
								$nicliveexecutive=$livequery->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])->get();
							}else{
								$nicliveexecutive=$livequery->where('crt_nomination_office.office_id', $userofficeid)->get();
							}
						}
		$nicliveexecutive = count($nicliveexecutive);
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->where('crttrainings.training_type','5')
						->select('crttrainings.id')->groupBy('crttrainings.id');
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
						 	if($parentid=="0"){
								$nicliveseminar=$livequery->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])->get();
							}else{
								$nicliveseminar=$livequery->where('crt_nomination_office.office_id', $userofficeid)->get();
							}
						}
		$nicliveseminar = count($nicliveseminar);
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.end_date', '<', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->where('crttrainings.training_type','6')
						->select('crttrainings.id')->groupBy('crttrainings.id');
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
						 	if($parentid=="0"){
									$niccompletedtraining=$livequery->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->get();
							}else{
									$niccompletedtraining=$livequery->where('crt_nomination_office.office_id', $userofficeid)
														->get();
							}
						}
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.end_date', '<', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->where('crttrainings.training_type','3')
						->select('crttrainings.id')->groupBy('crttrainings.id');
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
						 	if($parentid=="0"){
									$niccompletedexecutive=$livequery->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->get();
							}else{
									$niccompletedexecutive=$livequery->where('crt_nomination_office.office_id', $userofficeid)
														->get();
							}
						}
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.end_date', '<', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->where('crttrainings.training_type','5')
						->select('crttrainings.id')->groupBy('crttrainings.id');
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
						 	if($parentid=="0"){
									$niccompletedseminar=$livequery->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->get();
							}else{
									$niccompletedseminar=$livequery->where('crt_nomination_office.office_id', $userofficeid)
														->get();
							}
						}
		
		$niccompletedtraining=count($niccompletedtraining);
		$niccompletedexecutive=count($niccompletedexecutive);
		$niccompletedseminar=count($niccompletedseminar);
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '>', $startdate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->where('crttrainings.training_type','6')
						->select('crttrainings.id')->groupBy('crttrainings.id')->groupBy('crttrainings.id');
						if($ustateid!="0"){
							$nicupcomingtraining =$livequery->where('locations.state_id',$ustateid)->get();
						}if($uuserid!="0"){
							$nicupcomingtraining =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
						}if($udesignationid!="0"){
							$nicupcomingtraining=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
						}else{
							if($parentid=="0"){
									$nicupcomingtraining=$livequery->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->get();
							}else{
									$nicupcomingtraining=$livequery->where('crt_nomination_office.office_id', $userofficeid)
														->get();
							}
						}
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '>', $startdate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->where('crttrainings.training_type','5')
						->select('crttrainings.id')->groupBy('crttrainings.id');
						if($ustateid!="0"){
							$nicupcomingseminar =$livequery->where('locations.state_id',$ustateid)->get();
						}if($uuserid!="0"){
							$nicupcomingseminar =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
						}if($udesignationid!="0"){
							$nicupcomingseminar=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
						}else{
							if($parentid=="0"){
									$nicupcomingseminar=$livequery->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->get();
							}else{
									$nicupcomingseminar=$livequery->where('crt_nomination_office.office_id', $userofficeid)
														->get();
							}
						}
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '>', $startdate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->where('crttrainings.training_type','3')
						->select('crttrainings.id')->groupBy('crttrainings.id');
						if($ustateid!="0"){
							$nicupcomingexecutive =$livequery->where('locations.state_id',$ustateid)->get();
						}if($uuserid!="0"){
							$nicupcomingexecutive =$livequery->where('final_office_order_user.user_id',$uuserid)->get();
						}if($udesignationid!="0"){
							$nicupcomingexecutive=$livequery->Where('crt_designations.designation_id',$udesignationid)->get();
						}else{
							if($parentid=="0"){
									$nicupcomingexecutive=$livequery->whereIn('crttrainings.training_for',["Head Quarter","PAN India"])
														->get();
							}else{
									$nicupcomingexecutive=$livequery->where('crt_nomination_office.office_id', $userofficeid)
														->get();
							}
						}
		
		
		$nicupcomingtraining=count($nicupcomingtraining);
		$nicupcomingseminar=count($nicupcomingseminar);
		$nicupcomingexecutive=count($nicupcomingexecutive);
		
		$crttrainingcount=$niccompletedtraining+$nicupcomingtraining;
		$executivebrifing=$niccompletedexecutive+$nicupcomingexecutive;
		$seminarcount=$niccompletedseminar+$nicupcomingseminar;
		
		$query5=DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
							->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
							->where('user_details.office_id', $userofficeid)->groupBy('users.id');
							if($ustateid!="0"){
								$nicetotaluser =$query5->Where('locations.state_id',$ustateid)->get();
							}if($uuserid!="0"){
								$nicetotaluser =$query5->Where('user_details.user_id',$uuserid)->get();
							}if($ufunctionalroleid!="0"){
								$nicetotaluser=$query5->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
							}if($udivisionid!="0"){
								$nicetotaluser=$query5->Where('user_details.organisationaldept_id',$udivisionid)->get();
							}if($udesignationid!="0"){
								$nicetotaluser=$query5->Where('user_details.designation_id',$udesignationid)->get();
							}else{
								$nicetotaluser = $query5->get();
							}
		
		$nicetotaluser = count($nicetotaluser);
		
		$niceactiveuser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
							->where('user_details.office_id', $userofficeid)->groupBy('users.id')->get();
		$niceactiveuser=count($niceactiveuser);
		
		
		$filteruser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc');
		if($ustateid!="0"){
			$filteruserlist =$filteruser->Where('locations.state_id',$ustateid)->get();
		}if($uuserid!="0"){
			$filteruserlist =$filteruser->Where('user_details.user_id',$uuserid)->get();
		}if($ufunctionalroleid!="0"){
			$filteruserlist=$filteruser->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
		}if($udivisionid!="0"){
			$filteruserlist=$filteruser->Where('user_details.organisationaldept_id',$udivisionid)->get();
		}if($udesignationid!="0"){
			$filteruserlist=$filteruser->Where('user_details.designation_id',$udesignationid)->get();
		}else{
			$filteruserlist = $filteruser->get();
		}

		
		
		$listdesignationid = array();
		$allusers=array();
		$allofficeid=array();
		
		foreach($filteruserlist as $userlist){
			$listdesignationid[]=$userlist->designation_id;
			$allusers[]=$userlist->id;
			$allofficeid[]=$userlist->office_id;
		}

		$array=array();
		$array1=array();
		$array2=array();
		
		if(count($listdesignationid)>0){
			$array = implode(', ', array_unique($listdesignationid));
		}else{
			$array = "0";
		}

		if(count($allusers)>0){
			$array1 = implode(', ', array_unique($allusers));
		}else{
			$array1 = "0";
		}

		if(count($allofficeid)>0){
			$array2 = implode(', ', array_unique($allofficeid));
		}else{
			$array2 = "0";
		}

		
		
		$enrollment = DB::select("SELECT designation, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = 1 and crt.training_type = 6 and crt.end_date < '".$enddate."' and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.")) as totalcrtuser, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = '1' and crt.training_type = 3  and crt.end_date < '".$enddate."' and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.")) as total_ex_user, (SELECT count(*) as totalusers FROM users_mappings_view as um join `final_office_order_user` foo on um.id = foo.user_id join office_order as oo on oo.id = foo.office_order_id join crttrainings as crt on oo.training_id = crt.id JOIN `crt_nomination_office` AS cno ON crt.id = cno.crt_id where um.designation_id = designations.id and crt.department_id = ".$departmentid." and crt.status = '1' and crt.training_type = 5 and crt.end_date < '".$enddate."' and um.id IN (".$array1.") and um.office_id IN (".$array2.") and cno.office_id IN (".$array2.")) as seminar,0 as webinar,(SELECT count(*) as totalusers FROM users_mappings_view as um join `certificates` cs ON um.id = cs.user_id join courses as c on c.id = cs.course_id join course_department as cd on c.id = cd.course_id join locations as l on um.office_id = l.id where um.designation_id = designations.id and cd.department_id = ".$departmentid." and c.published = '1' and um.id IN (".$array1.") and um.office_id IN (".$array2.")) as training FROM designations WHERE id IN (".$array.")");

		
		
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
		$course_training = '['.implode(",", $enrolltraining).']';
		
		
		
		$tracks=DB::table("tracks")->where('department_id',$departmentid)->where('status','1')->get();
		
		$certificatuser = DB::table('certificates')
								->select('user_id')->groupBy('user_id')->where('status','1')->limit(10)->get();
		$truser_ids = array();
		foreach ($certificatuser as $val) {
			$truser_ids[]=$val->user_id;
		}
		$livequery  = User::join('user_details', 'users.id', '=', 'user_details.user_id')
								->join('locations', 'user_details.office_id', '=', 'locations.id')
								->groupBy('users.id')
								->whereIn('users.id', $truser_ids)
								->where('users.active', '1');
								if($ustateid!="0"){
									$nictopperformer =$livequery->where('locations.state_id',$ustateid)->get();
								}if($uuserid!="0"){
									$nictopperformer =$livequery->where('user_details.user_id',$uuserid)->get();
								}if($ufunctionalroleid!="0"){
									$nictopperformer=$livequery->Where('user_details.organisationaldept_role',$ufunctionalroleid)->get();
								}if($udivisionid!="0"){
									$nictopperformer=$livequery->Where('user_details.organisationaldept_id',$udivisionid)->get();
								}if($udesignationid!="0"){
									$nictopperformer=$livequery->Where('user_details.designation_id',$udesignationid)->get();
								}else{
									$nictopperformer = $livequery->get();
								}

								
		
								
		$nictopperformer = count($nictopperformer);
		$coursesaccessedby = "0";
		return view('backend.admin-dashboard',compact('nicfunctionalrole','nicstates','nicdesignation','nicuser','nicdivision','crttrainingcount','coursescount','executivebrifing','seminarcount','niclivetraining','nicliveseminar','nicliveexecutive','niccompletedtraining','nicupcomingtraining','nicetotaluser','niceactiveuser','nictopcoursecompleted','niccompletedexecutive','nicupcomingexecutive','niccompletedseminar','nicupcomingseminar','course_designation','course_totalcrtuser','course_total_ex_user','course_seminar','course_webinar','course_training','nicloginuser','startdate','enddate','tracks','ufunctionalroleid','udivisionid','ustateid','udesignationid','uuserid','nictopperformer','coursesaccessedby'));
	}else{
		abort("404");
	}
	}
	}


	public function liveUserReport()
    {
    	$logs = DB::table("user_logs")
    			->whereDate('created_at',Carbon::now())
    			->latest('id')->groupBy('ip')->get();
    	

    	dd("");
    }
}