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
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Input;
use Illuminate\Http\Request;

/**
 * Class DashboardController.
 */
class PanindiaController extends Controller
{
	public function panIndiaSearch(Request $request)
    {
		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{
		
        	
		$livetraining = array();
		$livetrainingrole = array();
		$niclivetrainingbystate = array();
			
		if(is_array($request->input('daterange'))){
                session()->flash('error2', "You try a wrong format!");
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
                session()->flash('error2', "You try a wrong format!");
                return back();
            }else{
                $functionalroleid=base64_decode($request->input('functionalrole_id'));
            }
        }else{
            $functionalroleid="0";
        }
		
		if(!empty($request->input('division_id'))){
			if(is_array($request->input('division_id'))){
                session()->flash('error2', "You try a wrong format!");
                return back();
            }else{
                $divisionid=base64_decode($request->input('division_id'));
            }
            
        }else{
            $divisionid="0";
        }

		if(!empty($request->input('state_id'))){
			if(is_array($request->input('state_id'))){
                session()->flash('error2', "You try a wrong format!");
                return back();
            }else{
                $stateid=base64_decode($request->input('state_id'));
            }
        }else{
            $stateid="0";
        }

		if(!empty($request->input('designation_id'))){
			if(is_array($request->input('designation_id'))){
                session()->flash('error2', "You try a wrong format!");
                return back();
            }else{
                $designationid=base64_decode($request->input('designation_id'));
            }
        }else{
            $designationid="0";
        }

		if(!empty($request->input('user_id'))){
			if(is_array($request->input('suser_id'))){
                session()->flash('error2', "You try a wrong format!");
                return back();
            }else{
                $userid=base64_decode($request->input('user_id'));
            }
            
        }else{
            $userid="0";
        }

		
		date_default_timezone_set('Asia/Kolkata');
        $currentDate=date('Y-m-d');

		//State
		$sfunctionalroleid="";
		$sdivisionid="";
		$sstateid="";
		$sdesignationid="";
		$suserid="";
		$sstartdate=$currentDate;
       	$senddate=$currentDate;
		//Functional Role
		$ffunctionalroleid="";
		$fstartdate=$currentDate;
       	$fenddate=$currentDate;
		
		$departmentid="";

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
		
		$allofficeid=array();
		$alluser=array();
		$stateids=array();
		$divisionids=array();
		$functionalids=array();
		$designationids=array();
		$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->get();
		
		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$stateids[]=$user->state_id;
			$divisionids[]=$user->organisationaldept_id;
			$functionalids[]=$user->organisationaldept_role;
			$designationids[]=$user->designation_id;
		}
		
		$nicstates = States::where('status', '=', 1)->wherein('id',$stateids)->select('state', 'id')->get();
		
		$nicfunctionalrole=DB::table("department_role")->where('department_id',$departmentid)->wherein('id',$functionalids)->where('status','1')->select('role_name', 'id')->get();
		
		$nicdivision=DB::table("organization_departments")->where('department_id',$departmentid)->wherein('id',$divisionids)->where('status','1')->select('department_name', 'id')->get();
		
		$nicdesignation = DB::table("designations")->where('department_id',$departmentid)->wherein('id',$designationids)->where('status','1')->select('designation', 'id')->get();
		
		$sallofficeid=array();
		$salluser=array();
		$sstateids=array();
		$sdivisionids=array();
		$sfunctionalids=array();
		$sdesignationids=array();
		$snicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where('locations.parent_office_id', '!=' , 0)->get();
		
		foreach($snicuser as $user){
			$salluser[]=$user->id;
			$sallofficeid[]=$user->office_id;
			$sstateids[]=$user->state_id;
			$sdivisionids[]=$user->organisationaldept_id;
			$sfunctionalids[]=$user->organisationaldept_role;
			$sdesignationids[]=$user->designation_id;
		}
		
		$snicstates = States::where('status', '=', 1)->wherein('id',$sstateids)->select('state', 'id')->get();
		
		$snicfunctionalrole=DB::table("department_role")->where('department_id',$departmentid)->wherein('id',$sfunctionalids)->where('status','1')->select('role_name', 'id')->get();
		
		$snicdivision=DB::table("organization_departments")->where('department_id',$departmentid)->wherein('id',$sdivisionids)->where('status','1')->select('department_name', 'id')->get();
		
		$snicdesignation = DB::table("designations")->where('department_id',$departmentid)->wherein('id',$sdesignationids)->where('status','1')->select('designation', 'id')->get();
		
		//For Functional Role Wise Data
		$coursescountrole = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->count();
		$niclivecoursesrole = Crttraining::whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('status','1')->count();
		$niclivetrainingrole = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','6')->where('status','1')->count();
		$nicliveseminarrole = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','5')->where('status','1')->count();
		$nicliveexecutiverole = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','3')->where('status','1')->count();
		
		$niccompletedtrainingrole = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','6')->where('department_id',$departmentid)->where('status','1')->count();
		$nicupcomingtrainingrole = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','6')->where('department_id',$departmentid)->where('status','1')->count();
		$crttrainingcountrole=$niccompletedtrainingrole+$nicupcomingtrainingrole;
		
		$niccompletedexecutiverole = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','3')->where('status','1')->count();
		 $nicupcomingexecutiverole = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','3')->where('department_id',$departmentid)->where('status','1')->count();
		$executivebrifingrole=$niccompletedexecutiverole+$nicupcomingexecutiverole;
		
		$niccompletedseminarrole = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','5')->where('status','1')->count();
		 $nicupcomingseminarrole = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','5')->where('department_id',$departmentid)->where('status','1')->count();	
		$seminarcountrole=$niccompletedseminarrole+$nicupcomingseminarrole;
		
		$nicloginuserrole = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')->where('user_details.department_id',$departmentid)->where('users.user_login','1')->count();
		
		$nicetotaluserrole = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id')->get();
		$nicetotaluserrole=count($nicetotaluserrole);    

        $niceactiveuserrole = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id')->get();
		$niceactiveuserrole=count($niceactiveuserrole);
		
		$certificatrole = DB::table('certificates')->select('course_id')->groupBy('course_id')->where('status','1')->limit(10)->get();
            $trcourse_ids_role = array();
            foreach ($certificatrole as $val) {
                $trcourse_ids_role[]=$val->course_id;
            }
      $nictopcoursecompletedsrole  = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
                            ->select('courses.title','courses.id')
                            ->groupBy('order_items.item_id')
                            ->whereIn('courses.id', $trcourse_ids_role)
                            ->where('course_department.department_id',$departmentid)
                            ->where('published', '1')
                            ->get();

     $nictopcoursecompletedrole = count($nictopcoursecompletedsrole);
	
	 //For PAN India Wise Data
		$coursescount = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->count();
		$niclivecourses = Crttraining::whereDate('start_date', '<', Carbon::now())->whereDate('end_date', '>', Carbon::now())->where('department_id',$departmentid)->where('status','1')->count();
		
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
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		
		if($stateid!="0"){
			$niclivetraining =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','6')->get();
		}if($userid!="0"){
			$niclivetraining =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','6')->get();
		}if($functionalroleid!="0"){
            $niclivetraining=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }if($divisionid!="0"){
             $niclivetraining=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','6')->get();
        }if($designationid!="0"){
              $niclivetraining=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$niclivetraining =$livequery->where('crttrainings.training_type','6')->get();
		}

		if($stateid!="0"){
			$nicliveseminar =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','5')->get();
		}if($userid!="0"){
			$nicliveseminar =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','5')->get();
		}if($functionalroleid!="0"){
            $nicliveseminar=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }if($divisionid!="0"){
             $nicliveseminar=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','5')->get();
        }if($designationid!="0"){
              $nicliveseminar=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$nicliveseminar =$livequery->where('crttrainings.training_type','5')->get();
		}

		if($stateid!="0"){
			$nicliveexecutive =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','3')->get();
		}if($userid!="0"){
			$nicliveexecutive =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','3')->get();
		}if($functionalroleid!="0"){
            $nicliveexecutive=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }if($divisionid!="0"){
             $nicliveexecutive=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','3')->get();
        }if($designationid!="0"){
              $nicliveexecutive=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$nicliveexecutive =$livequery->where('crttrainings.training_type','3')->get();
		}

		$niclivetraining=count($niclivetraining);
		$nicliveexecutive=count($nicliveexecutive);
		$nicliveseminar=count($nicliveseminar);
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.end_date', '<', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		//dd($livequery);
		if($stateid!="0"){
			$niccompletedtraining =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','6')->get();
		}if($userid!="0"){
			$niccompletedtraining =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','6')->get();
		}if($functionalroleid!="0"){
            $niccompletedtraining=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }if($divisionid!="0"){
            $niccompletedtraining=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','6')->get();
        }if($designationid!="0"){
            $niccompletedtraining=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$niccompletedtraining =$livequery->where('crttrainings.training_type','6')->get();
		}

		//dd($niccompletedtraining);
		if($stateid!="0"){
			$niccompletedseminar =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','5')->get();
		}if($userid!="0"){
			$niccompletedseminar =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','5')->get();
		}if($functionalroleid!="0"){
            $niccompletedseminar=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }if($divisionid!="0"){
            $niccompletedseminar=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','5')->get();
        }if($designationid!="0"){
            $niccompletedseminar=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$niccompletedseminar =$livequery->where('crttrainings.training_type','5')->get();
		}

		if($stateid!="0"){
			$niccompletedexecutive =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','3')->get();
		}if($userid!="0"){
			$niccompletedexecutive =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','3')->get();
		}if($functionalroleid!="0"){
            $niccompletedexecutive=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }if($divisionid!="0"){
            $niccompletedexecutive=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','3')->get();
        }if($designationid!="0"){
            $niccompletedexecutive=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$niccompletedexecutive =$livequery->where('crttrainings.training_type','3')->get();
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
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		//dd($livequery);
		if($stateid!="0"){
			$nictotaltraining =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','6')->get();
		}if($userid!="0"){
			$nictotaltraining =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','6')->get();
		}if($functionalroleid!="0"){
            $nictotaltraining=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }if($divisionid!="0"){
            $nictotaltraining=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','6')->get();
        }if($designationid!="0"){
            $nictotaltraining=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$nictotaltraining =$livequery->where('crttrainings.training_type','6')->get();
		}

		//dd($niccompletedtraining);
		if($stateid!="0"){
			$nictotalseminar =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','5')->get();
		}if($userid!="0"){
			$nictotalseminar =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','5')->get();
		}if($functionalroleid!="0"){
            $nictotalseminar=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }if($divisionid!="0"){
            $nictotalseminar=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','5')->get();
        }if($designationid!="0"){
            $nictotalseminar=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$nictotalseminar =$livequery->where('crttrainings.training_type','5')->get();
		}

		if($stateid!="0"){
			$nictotalexecutive =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','3')->get();
		}if($userid!="0"){
			$nictotalexecutive =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','3')->get();
		}if($functionalroleid!="0"){
            $nictotalexecutive=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }if($divisionid!="0"){
            $nictotalexecutive=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','3')->get();
        }if($designationid!="0"){
            $nictotalexecutive=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$nictotalexecutive =$livequery->where('crttrainings.training_type','3')->get();
		}
		
		$nictotaltraining=count($nictotaltraining);
		$nictotalexecutive=count($nictotalexecutive);
		$nictotalseminar=count($nictotalseminar);


		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')
						->where('crttrainings.mode_of_training','1')->groupBy('crttrainings.id');
		//dd($livequery);
		if($stateid!="0"){
			$niconlinetraining =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','6')->get();
		}if($userid!="0"){
			$niconlinetraining =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','6')->get();
		}if($functionalroleid!="0"){
            $niconlinetraining=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }if($divisionid!="0"){
            $niconlinetraining=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','6')->get();
        }if($designationid!="0"){
            $niconlinetraining=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$niconlinetraining =$livequery->where('crttrainings.training_type','6')->get();
		}

		//dd($niccompletedtraining);
		if($stateid!="0"){
			$niconlineseminar =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','5')->get();
		}if($userid!="0"){
			$niconlineseminar =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','5')->get();
		}if($functionalroleid!="0"){
            $niconlineseminar=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }if($divisionid!="0"){
            $niconlineseminar=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','5')->get();
        }if($designationid!="0"){
            $niconlineseminar=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$niconlineseminar =$livequery->where('crttrainings.training_type','5')->get();
		}

		if($stateid!="0"){
			$niconlineexecutive =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','3')->get();
		}if($userid!="0"){
			$niconlineexecutive =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','3')->get();
		}if($functionalroleid!="0"){
            $niconlineexecutive=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }if($divisionid!="0"){
            $niconlineexecutive=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','3')->get();
        }if($designationid!="0"){
            $niconlineexecutive=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$niconlineexecutive =$livequery->where('crttrainings.training_type','3')->get();
		}
		
		$niconlinetraining=count($niconlinetraining);
		$niconlineexecutive=count($niconlineexecutive);
		$niconlineseminar=count($niconlineseminar);


		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')
						->where('crttrainings.mode_of_training','0')->groupBy('crttrainings.id');
		//dd($livequery);
		if($stateid!="0"){
			$nicclassroomtraining =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','6')->get();
		}if($userid!="0"){
			$nicclassroomtraining =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','6')->get();
		}if($functionalroleid!="0"){
            $nicclassroomtraining=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }if($divisionid!="0"){
            $nicclassroomtraining=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','6')->get();
        }if($designationid!="0"){
            $nicclassroomtraining=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$nicclassroomtraining =$livequery->where('crttrainings.training_type','6')->get();
		}

		//dd($niccompletedtraining);
		if($stateid!="0"){
			$nicclassroomseminar =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','5')->get();
		}if($userid!="0"){
			$nicclassroomseminar =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','5')->get();
		}if($functionalroleid!="0"){
            $nicclassroomseminar=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }if($divisionid!="0"){
            $nicclassroomseminar=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','5')->get();
        }if($designationid!="0"){
            $nicclassroomseminar=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$nicclassroomseminar =$livequery->where('crttrainings.training_type','5')->get();
		}

		if($stateid!="0"){
			$nicclassroomexecutive =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','3')->get();
		}if($userid!="0"){
			$nicclassroomexecutive =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','3')->get();
		}if($functionalroleid!="0"){
            $nicclassroomexecutive=$livequery->Where('user_details.organisationaldept_role',$functionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }if($divisionid!="0"){
            $nicclassroomexecutive=$livequery->Where('user_details.organisationaldept_id',$divisionid)
                           ->where('crttrainings.training_type','3')->get();
        }if($designationid!="0"){
            $nicclassroomexecutive=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$nicclassroomexecutive =$livequery->where('crttrainings.training_type','3')->get();
		}
		
		$nicclassroomtraining=count($nicclassroomtraining);
		$nicclassroomexecutive=count($nicclassroomexecutive);
		$nicclassroomseminar=count($nicclassroomseminar);

		
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '>', $startdate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		
		if($stateid!="0"){
			$nicupcomingtraining =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','6')->get();
		}if($userid!="0"){
			$nicupcomingtraining =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','6')->get();
		}if($designationid!="0"){
            $nicupcomingtraining=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$nicupcomingtraining =$livequery->where('crttrainings.training_type','6')->get();
		}
		//dd($nicupcomingtraining);
		if($stateid!="0"){
			$nicupcomingseminar =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','5')->get();
		}if($userid!="0"){
			$nicupcomingseminar =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','5')->get();
		}if($designationid!="0"){
            $nicupcomingseminar=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$nicupcomingseminar =$livequery->where('crttrainings.training_type','5')->get();
		}
		if($stateid!="0"){
			$nicupcomingexecutive =$livequery->where('locations.state_id',$stateid)
							->where('crttrainings.training_type','3')->get();
		}if($userid!="0"){
			$nicupcomingexecutive =$livequery->where('final_office_order_user.user_id',$userid)
							->where('crttrainings.training_type','3')->get();
		}if($designationid!="0"){
            $nicupcomingexecutive=$livequery->Where('crt_designations.designation_id',$designationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$nicupcomingexecutive =$livequery->where('crttrainings.training_type','3')->get();
		}
		
		$nicupcomingtraining=count($nicupcomingtraining);
		$nicupcomingexecutive=count($nicupcomingexecutive);
		$nicupcomingseminar=count($nicupcomingseminar);
		
		$crttrainingcount = $nicupcomingtraining+$niccompletedtraining;
		$seminarcount = $nicupcomingseminar+$niccompletedexecutive;
		$executivebrifing = $nicupcomingexecutive+$niccompletedseminar;
		
		$nicloginuser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
						->where('user_details.department_id',$departmentid)->where('users.user_login','1')->count();
		
		$query5 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
							->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id');
							if($stateid!="0"){
								$nicetotaluser=$query5->Where('locations.state_id',$stateid)
														->get();
							}if($divisionid!="0"){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
                            }if($designationid!="0"){
                                $nicetotaluser=$query5->Where('user_details.designation_id',$designationid)
                                                        ->get();
                            }
                            }if($functionalroleid!="0"){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        ->get();
                            }if($userid!="0"){
                                $nicetotaluser=$query5->Where('user_details.user_id',$userid)
                                                        ->get();
                            }else{
								$nicetotaluser = $query5->get();
							}
							
		$nicetotaluser=count($nicetotaluser);    

       $query6 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
		   					->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id');
		   					if($stateid!="0"){
								$niceactiveuser=$query6->Where('locations.state_id',$stateid)
														->get();
							}if($divisionid!="0"){
                                $niceactiveuser=$query6->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
                            }if($designationid!="0"){
                                $niceactiveuser=$query6->Where('user_details.designation_id',$designationid)
                                                        ->get();
                            }if($functionalroleid!="0"){
                                $niceactiveuser=$query6->Where('user_details.organisationaldept_role',$functionalroleid)
                                                        ->get();
                            }if($userid!="0"){
                                $niceactiveuser=$query6->Where('user_details.user_id',$userid)
                                                        ->get();
                            }else{
								$niceactiveuser = $query6->get();
							}
		   					
		$niceactiveuser=count($niceactiveuser);
		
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
		
	 
		$niclivetrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '<=', Carbon::now())
								->whereDate('crttrainings.end_date', '>=', Carbon::now())
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.department_id',$departmentid)
								->where('crttrainings.status','1')
								->groupby('crttrainings.id')
								->get();
		$niclivetrainingbystate=count($niclivetrainingbystate);
		
		$niclivecrttrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '<=', Carbon::now())
								->whereDate('crttrainings.end_date', '>=', Carbon::now())
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.department_id',$departmentid)
								->where('crttrainings.training_type','6')
								->where('crttrainings.status','1')
								->groupby('crttrainings.id')
								->get();
		$niclivecrttrainingbystate=count($niclivecrttrainingbystate);
		
		$nicliveseminartrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '<=', Carbon::now())
								->whereDate('crttrainings.end_date', '>=', Carbon::now())
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.department_id',$departmentid)
								->where('crttrainings.training_type','5')
								->where('crttrainings.status','1')
								->groupby('crttrainings.id')
								->get();
		$nicliveseminartrainingbystate=count($nicliveseminartrainingbystate);
		
		$nicliveexcutivetrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '<=', Carbon::now())
								->whereDate('crttrainings.end_date', '>=', Carbon::now())
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.department_id',$departmentid)
								->where('crttrainings.training_type','3')
								->where('crttrainings.status','1')
								->groupby('crttrainings.id')
								->get();
		$nicliveexcutivetrainingbystate=count($nicliveexcutivetrainingbystate);
		/*
		$nictrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->select('crttrainings.id','crt_nomination_office.crt_id')
								->where('crttrainings.department_id',$departmentid)
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.training_type','6')
								->where('crttrainings.status','1')->groupby('crt_nomination_office.crt_id')->get();
								$nictrainingbystate=count($nictrainingbystate);
		*/
		$niccompletedtrainingbystate = DB::table("crttrainings")
										->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
										->join('locations','crt_nomination_office.office_id','=','locations.id')
										->wheredate('crttrainings.end_date', '<', Carbon::now())
										->where('crttrainings.training_type','6')
										->where('locations.parent_office_id', '!=' , 0)
										->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$niccompletedtrainingbystate=count($niccompletedtrainingbystate);
		
		$nicupcomingtrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '>', Carbon::now())
								->where('crttrainings.training_type','6')
								->where('crttrainings.department_id',$departmentid)
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$nicupcomingtrainingbystate=count($nicupcomingtrainingbystate);
		
		$nictrainingbystate=$niccompletedtrainingbystate + $nicupcomingtrainingbystate;
		
		/*$nicseminarbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->select('crttrainings.id','crt_nomination_office.crt_id')
								->where('crttrainings.department_id',$departmentid)
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.training_type','5')
								->where('crttrainings.status','1')->groupby('crt_nomination_office.crt_id')->get();
								$nicseminarbystate=count($nicseminarbystate);
		*/
		$niccompletedseminarbystate = DB::table("crttrainings")
										->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
										->join('locations','crt_nomination_office.office_id','=','locations.id')
										->wheredate('crttrainings.end_date', '<', Carbon::now())
										->where('crttrainings.training_type','5')
										->where('locations.parent_office_id', '!=' , 0)
										->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$niccompletedseminarbystate=count($niccompletedseminarbystate);
		
		$nicupcomingseminarbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '>', Carbon::now())
								->where('crttrainings.training_type','5')
								->where('crttrainings.department_id',$departmentid)
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$nicupcomingseminarbystate=count($nicupcomingseminarbystate);
		
		$nicseminarbystate=$niccompletedseminarbystate + $nicupcomingseminarbystate;
		
		
		
		$niccompletedexecutivebystate = DB::table("crttrainings")
										->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
										->join('locations','crt_nomination_office.office_id','=','locations.id')
										->wheredate('crttrainings.end_date', '<', Carbon::now())
										->where('crttrainings.training_type','3')
										->where('locations.parent_office_id', '!=' , 0)
										->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$niccompletedexecutivebystate=count($niccompletedexecutivebystate);
		
		$nicupcomingexecutivebystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '>', Carbon::now())
								->where('crttrainings.training_type','3')
								->where('crttrainings.department_id',$departmentid)
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$nicupcomingexecutivebystate=count($nicupcomingexecutivebystate);
		
		$nicexecutivebystate = $niccompletedexecutivebystate + $nicupcomingexecutivebystate;
		
		$nicetotaluserstate = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
							->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
							->where('locations.parent_office_id', '!=' , 0)
							->groupBy('users.id')->get();
		$nicetotaluserstate=count($nicetotaluserstate);    

       $niceactiveuserstate = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
		   					->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
		   					->where('locations.parent_office_id', '!=' , 0)	
		   					->groupBy('users.id')->get();
		$niceactiveuserstate=count($niceactiveuserstate);
		
		$nicloginuserstate = DB::table("users")
						->join('user_details', 'user_details.user_id', '=', 'users.id')
						->join('locations', 'user_details.office_id', '=', 'locations.id')
						->where('user_details.department_id',$departmentid)
						->where('locations.parent_office_id', '!=' , 0)	
						->where('users.user_login','1')->count();
		
		$filternicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc');
		if($stateid!="0"){
			$filternicuserlist=$filternicuser->Where('locations.state_id',$stateid)->get();
		}if($divisionid!="0"){
            $filternicuserlist=$filternicuser->Where('user_details.organisationaldept_id',$divisionid)->get();
        }if($designationid!="0"){
            $filternicuserlist=$filternicuser->Where('user_details.designation_id',$designationid)->get();
        }if($functionalroleid!="0"){
             $filternicuserlist=$filternicuser->Where('user_details.organisationaldept_role',$functionalroleid)->get();
        }if($userid!="0"){
             $filternicuserlist=$filternicuser->Where('user_details.user_id',$userid)->get();
        }else{
			 $filternicuserlist = $filternicuser->get();
		}
		$alluser=array();
		$allofficeid=array();
		$alldesignationids=array();
		foreach($filternicuserlist as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$alldesignationids[]=$user->designation_id;
		}
		
		
		
		$tracks=DB::table("tracks")->where('department_id',$departmentid)->where('status','1')->get();
		
		$certificatuserrole = DB::table('certificates')
								->select('user_id')->groupBy('user_id')->where('status','1')->limit(10)->get();
		$truser_ids_role = array();
		foreach ($certificatuserrole as $val) {
			$truser_ids_role[]=$val->user_id;
		}
		$nictopperformerrole  = User::groupBy('id')
								->whereIn('id', $truser_ids_role)
								->where('active', '1')
								->get();
		$nictopperformerrole = count($nictopperformerrole);
		
		$certificatuser = DB::table('certificates')
								->select('user_id')->groupBy('user_id')->where('status','1')->limit(10)->get();
		$truser_ids = array();
		foreach ($certificatuser as $val) {
			$truser_ids[]=$val->user_id;
		}
		$performer  = User::join('user_details', 'users.id', '=', 'user_details.user_id')
								->join('locations', 'user_details.office_id', '=', 'locations.id')
								->groupBy('users.id')
								->whereIn('users.id', $truser_ids)
								->where('users.active', '1');
								if($stateid!="0"){
									$nictopperformer=$performer->Where('locations.state_id',$stateid)
														->get();
								}if($divisionid!="0"){
									$nictopperformer=$performer->Where('user_details.organisationaldept_id',$divisionid)
															->get();
								}if($designationid!="0"){
									$nictopperformer=$performer->Where('user_details.designation_id',$designationid)
															->get();
								}if($functionalroleid!="0"){
									$nictopperformer=$performer->Where('user_details.organisationaldept_role',$functionalroleid)
															->get();
								}if($userid!="0"){
									$nictopperformer=$performer->Where('user_details.user_id',$userid)
															->get();
								}else{
									$nictopperformer = $performer->get();
								}
								
		$nictopperformer = count($nictopperformer);
		
		$certificatuserstate = DB::table('certificates')
								->select('user_id')->groupBy('user_id')->where('status','1')->limit(10)->get();
		$truser_ids_state = array();
		foreach ($certificatuserstate as $val) {
			$truser_ids_state[]=$val->user_id;
		}
		$nictopperformerstate  = User::join('user_details', 'users.id', '=', 'user_details.user_id')
								->join('locations', 'user_details.office_id', '=', 'locations.id')->groupBy('users.id')
								->whereIn('users.id', $truser_ids_state)
								->where('locations.parent_office_id', '!=' , 0)
								->where('users.active', '1')
								->get();
		$nictopperformerstate = count($nictopperformerstate);


		$nictotalexecutiverole = DB::table("crttrainings")
                        ->where('department_id',$departmentid)
                        ->where('training_type','3')->where('status','1')->count();

		$niconlineexecutiverole = DB::table("crttrainings")
		                        ->where('department_id',$departmentid)
		                        ->where('training_type','3')
		                        ->where('mode_of_training',1)
		                        ->where('status','1')->count();

		$nicclassroomexecutiverole = DB::table("crttrainings")
		                            ->where('department_id',$departmentid)
		                            ->where('training_type','3')
		                            ->where('mode_of_training',0)
		                            ->where('status','1')->count();

		$nictotaltrainingrole = DB::table("crttrainings")
		                        ->where('department_id',$departmentid)
		                        ->where('training_type','6')
		                        ->where('status','1')->count();

		$niconlinetrainingrole = DB::table("crttrainings")
		                        ->where('department_id',$departmentid)
		                        ->where('training_type','6')
		                        ->where('mode_of_training',1)
		                        ->where('status','1')->count();

		$nicclassroomtrainingrole = DB::table("crttrainings")
		                            ->where('department_id',$departmentid)
		                            ->where('training_type','6')
		                            ->where('mode_of_training',0)
		                            ->where('status','1')->count();

		$nictotalseminarrole = DB::table("crttrainings")
		                        ->where('department_id',$departmentid)
		                        ->where('training_type','5')
		                        ->where('status','1')->count();

		$niconlineseminarrole = DB::table("crttrainings")
		                        ->where('department_id',$departmentid)
		                        ->where('training_type','5')
		                        ->where('mode_of_training',1)
		                        ->where('status','1')->count();

		$nicclassroomseminarrole = DB::table("crttrainings")
		                        ->where('department_id',$departmentid)
		                        ->where('training_type','5')
		                        ->where('mode_of_training',0)
		                        ->where('status','1')->count();


		$nictotalcrttrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                ->where('locations.parent_office_id', '!=' , 0)
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','6')
                                ->where('crttrainings.status','1')
                                ->groupby('crttrainings.id')
                                ->get();
        $nictotalcrttrainingbystate=count($nictotalcrttrainingbystate);

        $niconlinecrttrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                ->where('locations.parent_office_id', '!=' , 0)
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','6')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.mode_of_training','1')
                                ->groupby('crttrainings.id')
                                ->get();
        $niconlinecrttrainingbystate=count($niconlinecrttrainingbystate);

        $nicclassroomcrttrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                ->where('locations.parent_office_id', '!=' , 0)
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','6')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.mode_of_training','0')
                                ->groupby('crttrainings.id')
                                ->get();
        $nicclassroomcrttrainingbystate=count($nicclassroomcrttrainingbystate);

        
        $nictotalseminartrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                ->where('locations.parent_office_id', '!=' , 0)
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','5')
                                ->where('crttrainings.status','1')
                                ->groupby('crttrainings.id')
                                ->get();
        $nictotalseminartrainingbystate=count($nictotalseminartrainingbystate);

        $niconlineseminartrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                ->where('locations.parent_office_id', '!=' , 0)
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','5')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.mode_of_training','1')
                                ->groupby('crttrainings.id')
                                ->get();
        $niconlineseminartrainingbystate=count($niconlineseminartrainingbystate);

        $nicclassroomseminartrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                ->where('locations.parent_office_id', '!=' , 0)
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','5')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.mode_of_training','0')
                                ->groupby('crttrainings.id')
                                ->get();
        $nicclassroomseminartrainingbystate=count($nicclassroomseminartrainingbystate);


        
        $nictotalexcutivetrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                ->where('locations.parent_office_id', '!=' , 0)
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','3')
                                ->where('crttrainings.status','1')
                                ->groupby('crttrainings.id')
                                ->get();
        $nictotalexcutivetrainingbystate=count($nictotalexcutivetrainingbystate);

        $niconlineexcutivetrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                ->where('locations.parent_office_id', '!=' , 0)
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','3')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.mode_of_training','1')
                                ->groupby('crttrainings.id')
                                ->get();
        $niconlineexcutivetrainingbystate=count($niconlineexcutivetrainingbystate);

        $nicclassroomexcutivetrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                ->where('locations.parent_office_id', '!=' , 0)
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','3')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.mode_of_training','0')
                                ->groupby('crttrainings.id')
                                ->get();
        $nicclassroomexcutivetrainingbystate=count($nicclassroomexcutivetrainingbystate);

        $totalnichearearole = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->count();

        $totalnicheareacatrole = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();
        $totalnicheareacoursescountrole = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacatrole)->where('published','1')->select('sub_cat_id')->get();
        $totalnicheareacoursescountrole=count($totalnicheareacoursescountrole);
        
        $totalnicheareauserlistrole = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacatrole)->where('published','1')->pluck('id')->toArray();

        $totalnicheareausercountlistrole = DB::table("certificates")
                                    ->whereIn('course_id',$totalnicheareauserlistrole)
                                    ->groupBy('user_id')->get();

        $totalnicheareausercountlistrole = count($totalnicheareausercountlistrole);

        $totalnicheareausercountliststate = DB::table("certificates")
                                    ->join('users', 'users.id', '=', 'certificates.user_id')
                                    ->join('user_details', 'user_details.user_id', '=', 'users.id')
                                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                                    ->where('locations.parent_office_id','!=','0')
                                    ->where('users.active','1')
                                    ->groupBy('user_details.user_id')
                                    ->select('certificates.course_id')
                                    ->get();
        $course_array=array();
        foreach ($totalnicheareausercountliststate as $value) {
            $course_array[] = $value->course_id;
        }
        $totalnicheareacoursescountstate = DB::table("courses")
                                        ->whereIn('id',$course_array)
                                        ->where('published','1')->pluck('sub_cat_id')->toArray();

        $totalnicheareastate = DB::table("sub_categories")
                                ->whereIn('id',$totalnicheareacoursescountstate)
                                ->where('niche_area',1)->where('status',1)->count();

        $totalnicheareacatarray = DB::table("sub_categories")
                                ->whereIn('id',$totalnicheareacoursescountstate)
                                ->where('niche_area',1)->where('status',1)->pluck('id')->toArray();

        $totalnicheareacoursestate = DB::table("courses")
                                    ->whereIn('sub_cat_id',$totalnicheareacatarray)
                                    ->where('published',1)->count();

        $totalnicheareacoursearray = DB::table("courses")
                                ->whereIn('sub_cat_id',$totalnicheareacatarray)
                                ->where('published','1')->pluck('id')->toArray();

        $totalnicheareausercountstate = DB::table("certificates")
                                    ->whereIn('course_id',$totalnicheareacoursearray)
                                    ->groupBy('user_id')->get();

        $totalnicheareausercountstate = count($totalnicheareausercountstate);

        $coursesarray = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->pluck('courses.id')->toArray();

        
        $coursesaccess = DB::table("order_items")->whereIn('item_id',$coursesarray)->groupBy('item_id')->pluck('item_id');
        $coursesaccessedby = count($coursesaccess);

        $coursesaccessstate = DB::table("order_items")
                                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                                ->join('user_details', 'user_details.user_id', '=', 'orders.user_id')
                                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                                ->where('locations.parent_office_id','!=','0')
                                ->whereIn('item_id',$coursesarray)->groupBy('item_id')->pluck('item_id');
        $coursesaccessedbystate = count($coursesaccessstate);
		
		return view('backend.search-dashboard',compact('nicfunctionalrole','nicstates','nicdesignation','nicuser','nicdivision','snicfunctionalrole','snicstates','snicdesignation','snicuser','snicdivision','livetraining','crttrainingcount','coursescount','executivebrifing','seminarcount','niclivetraining','nicliveseminar','nicliveexecutive','niccompletedtraining','nicupcomingtraining','nicetotaluser','niceactiveuser','nictopcoursecompleted','niccompletedexecutive','nicupcomingexecutive','niccompletedseminar','nicupcomingseminar','niclivetrainingbystate','niccompletedtrainingbystate','nicupcomingtrainingbystate','nictrainingbystate','nicseminarbystate','niccompletedseminarbystate','nicupcomingseminarbystate','nicexecutivebystate','niccompletedexecutivebystate','nicupcomingexecutivebystate','niclivecrttrainingbystate','nicliveseminartrainingbystate','nicliveexcutivetrainingbystate','nicetotaluserstate','niceactiveuserstate','nicloginuserstate','nicloginuser','startdate','enddate','tracks','functionalroleid','divisionid','stateid','designationid','userid','sfunctionalroleid','sdivisionid','sstateid','sdesignationid','suserid','sstartdate','senddate','ffunctionalroleid','fstartdate','fenddate','nicupcomingseminarrole','niccompletedseminarrole','nicupcomingexecutiverole','niccompletedexecutiverole','nictopcoursecompletedrole','nictopcoursecompletedsrole','niceactiveuserrole','nicetotaluserrole','nicloginuserrole','nicupcomingtrainingrole','niccompletedtrainingrole','crttrainingcountrole','nicliveexecutiverole','nicliveseminarrole','niclivetrainingrole','seminarcountrole','executivebrifingrole','niclivecoursesrole','coursescountrole','livetrainingrole','nictopperformer','nictopperformerstate','nictopperformerrole','nictotalexecutiverole','niconlineexecutiverole','nicclassroomexecutiverole','nictotaltrainingrole','niconlinetrainingrole','nicclassroomtrainingrole','nictotalseminarrole','niconlineseminarrole','nicclassroomseminarrole','nictotalcrttrainingbystate','niconlinecrttrainingbystate','nicclassroomcrttrainingbystate','nictotalseminartrainingbystate','niconlineseminartrainingbystate','nicclassroomseminartrainingbystate','nictotalexcutivetrainingbystate','niconlineexcutivetrainingbystate','nicclassroomexcutivetrainingbystate','totalnichearearole','totalnicheareacoursescountrole','totalnicheareausercountlistrole','totalnicheareastate','totalnicheareacoursestate','totalnicheareausercountstate','coursesaccessedbystate','coursesaccessedby','nictotaltraining','niconlinetraining','nicclassroomtraining','nictotalexecutive','niconlineexecutive','nicclassroomexecutive','nictotalseminar','niconlineseminar','nicclassroomseminar'));
	
	}
	
}