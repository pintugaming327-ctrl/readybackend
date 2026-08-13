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
class SearchDashboardController extends Controller
{
    /**
     * @return \Illuminate\View\View
     */
   
	public function searchFilterDashboard(Request $request)
    {

		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{
			

		$livetraining = array();
		$livetrainingrole = array();
		$niclivetrainingbystate = array();
		
		if(is_array($request->input('sdaterange'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $daterange=$request->input('sdaterange');
            }

		
		$words = explode(' - ', $daterange);
		$last_word = array_pop($words);
		$first_chunk = implode(' ', $words);
		$senddate = date("Y-m-d", strtotime($last_word) );
		$sstartdate = date("Y-m-d", strtotime($first_chunk) );
		
		if(!empty($request->input('sfunctionalrole_id'))){
			if(is_array($request->input('sfunctionalrole_id'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $sfunctionalroleid=base64_decode($request->input('sfunctionalrole_id'));
            }
        }else{
            $sfunctionalroleid="0";
        }
		
		if(!empty($request->input('sdivision_id'))){
			if(is_array($request->input('sdivision_id'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $sdivisionid=base64_decode($request->input('sdivision_id'));
            }
            
        }else{
            $sdivisionid="0";
        }

		if(!empty($request->input('sstate_id'))){
			if(is_array($request->input('sstate_id'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $sstateid=base64_decode($request->input('sstate_id'));
            }
        }else{
            $sstateid="0";
        }

		if(!empty($request->input('sdesignation_id'))){
			if(is_array($request->input('sdesignation_id'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $sdesignationid=base64_decode($request->input('sdesignation_id'));
            }
        }else{
            $sdesignationid="0";
        }

		if(!empty($request->input('suser_id'))){
			if(is_array($request->input('suser_id'))){
                session()->flash('error', "You try a wrong format!");
                return back();
            }else{
                $suserid=base64_decode($request->input('suser_id'));
            }
            
        }else{
            $suserid="0";
        }

		
		
		date_default_timezone_set('Asia/Kolkata');
        $currentDate=date('Y-m-d');

        //PAN INdia
		$functionalroleid="";
		$divisionid="";
		$stateid="";
		$designationid="";
		$userid="";
		$startdate=$currentDate;
       	$enddate=$currentDate;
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
		
		$livetrainingrole = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('status','1')->count();
		
		$coursescountrole = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->count();
		$niclivecoursesrole = Crttraining::whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('status','1')->count();
		
		
		
		$niclivetrainingrole = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','6')->where('training_for','Head Quarter')->where('status','1')->count();
		$nicliveseminarrole = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','5')->where('training_for','Head Quarter')->where('status','1')->count();
		$nicliveexecutiverole = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','3')->where('training_for','Head Quarter')->where('status','1')->count();
		
		//$crttrainingcountrole = Crttraining::where('training_type','=', 6)->where('status','=', 1)->where('department_id',$departmentid)->count();
		$niccompletedtrainingrole = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','6')->where('training_for','Head Quarter')->where('department_id',$departmentid)->where('status','1')->count();
		$nicupcomingtrainingrole = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','6')->where('training_for','Head Quarter')->where('department_id',$departmentid)->where('status','1')->count();
		
		$crttrainingcountrole = $niccompletedtrainingrole + $nicupcomingtrainingrole;
		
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
		
	 //$executivebrifingrole = Crttraining::where('training_type','=', 3)->where('status','=', 1)->where('department_id',$departmentid)->count();
		//$seminarcountrole = Crttraining::where('training_type','=', 5)->where('status','=', 1)->where('department_id',$departmentid)->count();
		
	 $niccompletedexecutiverole = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','3')->where('status','1')->where('training_for','Head Quarter')->count();
	 $nicupcomingexecutiverole = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','3')->where('training_for','Head Quarter')->where('department_id',$departmentid)->where('status','1')->count();
	 $niccompletedseminarrole = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','5')->where('training_for','Head Quarter')->where('status','1')->count();
	 $nicupcomingseminarrole = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','5')->where('training_for','Head Quarter')->where('department_id',$departmentid)->where('status','1')->count();	
		
		$executivebrifingrole = $niccompletedexecutiverole + $nicupcomingexecutiverole;
		$seminarcountrole = $nicupcomingseminarrole + $niccompletedseminarrole;
		//For PAN India Wise Data
		
		$coursescount = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->count();
		
		$niclivecourses = Crttraining::whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('status','1')->count();
		
		
		$livetraining = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())
						->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)
						->where('status','1')->count();
		
		
		$niclivetraining = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','6')->where('status','1')->count();
		$nicliveseminar = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','5')->where('status','1')->count();
		$nicliveexecutive = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','3')->where('status','1')->count();
		
		//$crttrainingcount = Crttraining::where('training_type','=', 6)->where('status','=', 1)->where('department_id',$departmentid)->count();
		//$executivebrifing = Crttraining::where('training_type','=', 3)->where('status','=', 1)->where('department_id',$departmentid)->count();
		//$seminarcount = Crttraining::where('training_type','=', 5)->where('status','=', 1)->where('department_id',$departmentid)->count();
		
		$niccompletedtraining = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','6')->where('department_id',$departmentid)->where('status','1')->count();
		$nicupcomingtraining = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','6')->where('department_id',$departmentid)->where('status','1')->count();
		$niccompletedexecutive = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','3')->where('status','1')->count();
	 $nicupcomingexecutive = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','3')->where('department_id',$departmentid)->where('status','1')->count();
	 $niccompletedseminar = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','5')->where('status','1')->count();
	 $nicupcomingseminar = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','5')->where('department_id',$departmentid)->where('status','1')->count();	
		
		$crttrainingcount = $nicupcomingtraining + $niccompletedtraining;
		$executivebrifing = $nicupcomingexecutive + $niccompletedexecutive;
		$seminarcount = $nicupcomingseminar + $niccompletedseminar;
		
		$nicloginuser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
						->where('user_details.department_id',$departmentid)->where('users.user_login','1')->count();
		
		$nicetotaluser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id')->get();
		$nicetotaluser=count($nicetotaluser);     

       $niceactiveuser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id')->get();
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
						->where('locations.parent_office_id', '!=' , 0)
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		
		if($sstateid!="0"){
			$niclivecrttrainingbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','6')->get();
		}if($suserid!="0"){
			$niclivecrttrainingbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','6')->get();
		}if($sfunctionalroleid!="0"){
            $niclivecrttrainingbystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }if($sdivisionid!="0"){
             $niclivecrttrainingbystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','6')->get();
        }if($sdesignationid!="0"){
              $niclivecrttrainingbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$niclivecrttrainingbystate =$livequery->where('crttrainings.training_type','6')->get();
		}
		//dd($niclivecrttrainingbystate);
		if($sstateid!="0"){
			$nicliveseminartrainingbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','5')->get();
		}if($suserid!="0"){
			$nicliveseminartrainingbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','5')->get();
		}if($sfunctionalroleid!="0"){
            $nicliveseminartrainingbystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }if($sdivisionid!="0"){
             $nicliveseminartrainingbystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','5')->get();
        }if($sdesignationid!="0"){
              $nicliveseminartrainingbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$nicliveseminartrainingbystate =$livequery->where('crttrainings.training_type','5')->get();
		}
		if($sstateid!="0"){
			$nicliveexcutivetrainingbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','3')->get();
		}if($suserid!="0"){
			$nicliveexcutivetrainingbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','3')->get();
		}if($sfunctionalroleid!="0"){
            $nicliveexcutivetrainingbystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }if($sdivisionid!="0"){
            $nicliveexcutivetrainingbystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','3')->get();
        }if($sdesignationid!="0"){
            $nicliveexcutivetrainingbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$nicliveexcutivetrainingbystate =$livequery->where('crttrainings.training_type','3')->get();
		}
		
		$niclivecrttrainingbystate=count($niclivecrttrainingbystate);
		$nicliveseminartrainingbystate=count($nicliveseminartrainingbystate);
		$nicliveexcutivetrainingbystate=count($nicliveexcutivetrainingbystate);
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.end_date', '<', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('locations.parent_office_id', '!=' , 0)
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		
		if($sstateid!="0"){
			$niccompletedtrainingbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','6')->get();
		}if($suserid!="0"){
			$niccompletedtrainingbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','6')->get();
		}if($sfunctionalroleid!="0"){
            $niccompletedtrainingbystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }if($sdivisionid!="0"){
            $niccompletedtrainingbystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','6')->get();
        }if($sdesignationid!="0"){
            $niccompletedtrainingbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$niccompletedtrainingbystate =$livequery->where('crttrainings.training_type','6')->get();
		}
		if($sstateid!="0"){
			$niccompletedseminarbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','5')->get();
		}if($suserid!="0"){
			$niccompletedseminarbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','5')->get();
		}if($sfunctionalroleid!="0"){
            $niccompletedseminarbystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }if($sdivisionid!="0"){
            $niccompletedseminarbystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','5')->get();
        }if($sdesignationid!="0"){
            $niccompletedseminarbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$niccompletedseminarbystate =$livequery->where('crttrainings.training_type','5')->get();
		}
		if($sstateid!="0"){
			$niccompletedexecutivebystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','3')->get();
		}if($suserid!="0"){
			$niccompletedexecutivebystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','3')->get();
		}if($sfunctionalroleid!="0"){
            $niccompletedexecutivebystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }if($sdivisionid!="0"){
            $niccompletedexecutivebystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','3')->get();
        }if($sdesignationid!="0"){
            $niccompletedexecutivebystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$niccompletedexecutivebystate =$livequery->where('crttrainings.training_type','3')->get();
		}
		
		$niccompletedtrainingbystate=count($niccompletedtrainingbystate);
		$niccompletedseminarbystate=count($niccompletedseminarbystate);
		$niccompletedexecutivebystate=count($niccompletedexecutivebystate);

		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('locations.parent_office_id', '!=' , 0)
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		
		if($sstateid!="0"){
			$nictotaltrainingbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','6')->get();
		}if($suserid!="0"){
			$nictotaltrainingbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','6')->get();
		}if($sfunctionalroleid!="0"){
            $nictotaltrainingbystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }if($sdivisionid!="0"){
            $nictotaltrainingbystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','6')->get();
        }if($sdesignationid!="0"){
            $nictotaltrainingbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$nictotaltrainingbystate =$livequery->where('crttrainings.training_type','6')->get();
		}
		if($sstateid!="0"){
			$nictotalseminarbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','5')->get();
		}if($suserid!="0"){
			$nictotalseminarbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','5')->get();
		}if($sfunctionalroleid!="0"){
            $nictotalseminarbystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }if($sdivisionid!="0"){
            $nictotalseminarbystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','5')->get();
        }if($sdesignationid!="0"){
            $nictotalseminarbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$nictotalseminarbystate =$livequery->where('crttrainings.training_type','5')->get();
		}
		if($sstateid!="0"){
			$nictotalexecutivebystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','3')->get();
		}if($suserid!="0"){
			$nictotalexecutivebystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','3')->get();
		}if($sfunctionalroleid!="0"){
            $nictotalexecutivebystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }if($sdivisionid!="0"){
            $nictotalexecutivebystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','3')->get();
        }if($sdesignationid!="0"){
            $nictotalexecutivebystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$nictotalexecutivebystate =$livequery->where('crttrainings.training_type','3')->get();
		}
		
		$nictotaltrainingbystate=count($nictotaltrainingbystate);
		$nictotalseminarbystate=count($nictotalseminarbystate);
		$nictotalexecutivebystate=count($nictotalexecutivebystate);

		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('locations.parent_office_id', '!=' , 0)
						->where('crttrainings.mode_of_training','1')
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		
		if($sstateid!="0"){
			$niconlinetrainingbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','6')->get();
		}if($suserid!="0"){
			$niconlinetrainingbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','6')->get();
		}if($sfunctionalroleid!="0"){
            $niconlinetrainingbystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }if($sdivisionid!="0"){
            $niconlinetrainingbystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','6')->get();
        }if($sdesignationid!="0"){
            $niconlinetrainingbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$niconlinetrainingbystate =$livequery->where('crttrainings.training_type','6')->get();
		}
		if($sstateid!="0"){
			$niconlineseminarbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','5')->get();
		}if($suserid!="0"){
			$niconlineseminarbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','5')->get();
		}if($sfunctionalroleid!="0"){
            $niconlineseminarbystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }if($sdivisionid!="0"){
            $niconlineseminarbystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','5')->get();
        }if($sdesignationid!="0"){
            $niconlineseminarbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$niconlineseminarbystate =$livequery->where('crttrainings.training_type','5')->get();
		}
		if($sstateid!="0"){
			$niconlineexecutivebystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','3')->get();
		}if($suserid!="0"){
			$niconlineexecutivebystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','3')->get();
		}if($sfunctionalroleid!="0"){
            $niconlineexecutivebystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }if($sdivisionid!="0"){
            $niconlineexecutivebystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','3')->get();
        }if($sdesignationid!="0"){
            $niconlineexecutivebystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$niconlineexecutivebystate =$livequery->where('crttrainings.training_type','3')->get();
		}
		
		$niconlinetrainingbystate=count($niconlinetrainingbystate);
		$niconlineseminarbystate=count($niconlineseminarbystate);
		$niconlineexecutivebystate=count($niconlineexecutivebystate);

		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('locations.parent_office_id', '!=' , 0)
						->where('crttrainings.mode_of_training','0')
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		
		if($sstateid!="0"){
			$nicclassroomtrainingbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','6')->get();
		}if($suserid!="0"){
			$nicclassroomtrainingbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','6')->get();
		}if($sfunctionalroleid!="0"){
            $nicclassroomtrainingbystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }if($sdivisionid!="0"){
            $nicclassroomtrainingbystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','6')->get();
        }if($sdesignationid!="0"){
            $nicclassroomtrainingbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$nicclassroomtrainingbystate =$livequery->where('crttrainings.training_type','6')->get();
		}
		if($sstateid!="0"){
			$nicclassroomseminarbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','5')->get();
		}if($suserid!="0"){
			$nicclassroomseminarbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','5')->get();
		}if($sfunctionalroleid!="0"){
            $nicclassroomseminarbystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }if($sdivisionid!="0"){
            $nicclassroomseminarbystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','5')->get();
        }if($sdesignationid!="0"){
            $nicclassroomseminarbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$nicclassroomseminarbystate =$livequery->where('crttrainings.training_type','5')->get();
		}
		if($sstateid!="0"){
			$nicclassroomexecutivebystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','3')->get();
		}if($suserid!="0"){
			$nicclassroomexecutivebystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','3')->get();
		}if($sfunctionalroleid!="0"){
            $nicclassroomexecutivebystate=$livequery->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }if($sdivisionid!="0"){
            $nicclassroomexecutivebystate=$livequery->Where('user_details.organisationaldept_id',$sdivisionid)
                           ->where('crttrainings.training_type','3')->get();
        }if($sdesignationid!="0"){
            $nicclassroomexecutivebystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$nicclassroomexecutivebystate =$livequery->where('crttrainings.training_type','3')->get();
		}
		
		$nicclassroomtrainingbystate=count($nicclassroomtrainingbystate);
		$nicclassroomseminarbystate=count($nicclassroomseminarbystate);
		$nicclassroomexecutivebystate=count($nicclassroomexecutivebystate);

		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('locations.parent_office_id', '!=' , 0)
						->whereDate('crttrainings.start_date', '>', $startdate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		
		if($sstateid!="0"){
			$nicupcomingtrainingbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','6')->get();
		}if($suserid!="0"){
			$nicupcomingtrainingbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','6')->get();
		}if($sdesignationid!="0"){
            $nicupcomingtrainingbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','6')->get();
        }else{
			$nicupcomingtrainingbystate =$livequery->where('crttrainings.training_type','6')->get();
		}
		if($sstateid!="0"){
			$nicupcomingseminarbystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','5')->get();
		}if($suserid!="0"){
			$nicupcomingseminarbystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','5')->get();
		}if($sdesignationid!="0"){
            $nicupcomingseminarbystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','5')->get();
        }else{
			$nicupcomingseminarbystate =$livequery->where('crttrainings.training_type','5')->get();
		}
		if($sstateid!="0"){
			$nicupcomingexecutivebystate =$livequery->where('locations.state_id',$sstateid)
							->where('crttrainings.training_type','3')->get();
		}if($suserid!="0"){
			$nicupcomingexecutivebystate =$livequery->where('final_office_order_user.user_id',$suserid)
							->where('crttrainings.training_type','3')->get();
		}if($sdesignationid!="0"){
            $nicupcomingexecutivebystate=$livequery->Where('crt_designations.designation_id',$sdesignationid)
                            ->where('crttrainings.training_type','3')->get();
        }else{
			$nicupcomingexecutivebystate =$livequery->where('crttrainings.training_type','3')->get();
		}
		
		
		$nicupcomingtrainingbystate=count($nicupcomingtrainingbystate);
		$nicupcomingseminarbystate=count($nicupcomingseminarbystate);
		$nicupcomingexecutivebystate=count($nicupcomingexecutivebystate);
		
		$nictrainingbystate = $niccompletedtrainingbystate + $nicupcomingtrainingbystate;
    	$nicseminarbystate = $niccompletedseminarbystate + $nicupcomingseminarbystate;
    	$nicexecutivebystate = $niccompletedexecutivebystate + $nicupcomingexecutivebystate;
		
		
		$query5 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
							->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
							->where('locations.parent_office_id', '!=' , 0)->groupBy('users.id');
							if($sstateid!="0"){
								$nicetotaluserstate=$query5->Where('locations.state_id',$sstateid)
														->get();
							}if($sdivisionid!="0"){
                                $nicetotaluserstate=$query5->Where('user_details.organisationaldept_id',$sdivisionid)
                                                        ->get();
                            }if($sdesignationid!="0"){
                                $nicetotaluserstate=$query5->Where('user_details.designation_id',$sdesignationid)
                                                        ->get();
                            }if($sfunctionalroleid!="0"){
                                $nicetotaluserstate=$query5->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                                                        ->get();
                            }if($suserid!="0"){
                                $nicetotaluserstate=$query5->Where('user_details.user_id',$suserid)
                                                        ->get();
                            }else{
								$nicetotaluserstate = $query5->get();
							}
							
		$nicetotaluserstate=count($nicetotaluserstate);    
		
		$query6 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
		   					->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
							->where('locations.parent_office_id', '!=' , 0)->groupBy('users.id');
		   					if($sstateid!="0"){
								$niceactiveuserstate=$query6->Where('locations.state_id',$sstateid)
														->get();
							}if($sdivisionid!="0"){
                                $niceactiveuserstate=$query6->Where('user_details.organisationaldept_id',$sdivisionid)
                                                        ->get();
                            }if($sdesignationid!="0"){
                                $niceactiveuserstate=$query6->Where('user_details.designation_id',$sdesignationid)
                                                        ->get();
                            }}if($sfunctionalroleid!="0"){
                                $niceactiveuserstate=$query6->Where('user_details.organisationaldept_role',$sfunctionalroleid)
                                                        ->get();
                            }if($suserid!="0"){
                                $niceactiveuserstate=$query6->Where('user_details.user_id',$suserid)
                                                        ->get();
                            }else{
								$niceactiveuserstate = $query6->get();
							}
       
		$niceactiveuserstate=count($niceactiveuserstate);
		
		$nicloginuserstate = DB::table("users")
						->join('user_details', 'user_details.user_id', '=', 'users.id')
						->join('locations', 'user_details.office_id', '=', 'locations.id')
						->where('user_details.department_id',$departmentid)
						->where('locations.parent_office_id', '!=' , 0)	
						->where('users.user_login','1')->count();
		
		//dd($course_designation);
		
		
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
		$nictopperformer  = User::join('user_details', 'users.id', '=', 'user_details.user_id')
								->join('locations', 'user_details.office_id', '=', 'locations.id')
								->groupBy('users.id')
								->whereIn('users.id', $truser_ids)
								->where('users.active', '1')->get();
								
		$nictopperformer = count($nictopperformer);
		
		$certificatuserstate = DB::table('certificates')
								->select('user_id')->groupBy('user_id')->where('status','1')->limit(10)->get();
		$truser_ids_state = array();
		foreach ($certificatuserstate as $val) {
			$truser_ids_state[]=$val->user_id;
		}
		$nictoperformer  = User::join('user_details', 'users.id', '=', 'user_details.user_id')
								->join('locations', 'user_details.office_id', '=', 'locations.id')->groupBy('users.id')
								->whereIn('users.id', $truser_ids_state)
								->where('locations.parent_office_id', '!=' , 0)
								->where('users.active', '1');
		
		if($sstateid!="0"){
			$nictopperformerstate =$nictoperformer->where('locations.state_id',$sstateid)->get();

		}if($suserid!="0"){
			$nictopperformerstate =$nictoperformer->where('user_details.user_id',$suserid)->get();
		}if($sfunctionalroleid!="0"){
			$nictopperformerstate=$nictoperformer->Where('user_details.organisationaldept_role',$sfunctionalroleid)->get();
        }if($sdivisionid!="0"){
        	$nictopperformerstate=$nictoperformer->Where('user_details.organisationaldept_id',$sdivisionid)->get();
        }if($sdesignationid!="0"){
            $nictopperformerstate=$nictoperformer->Where('user_details.designation_id',$sdesignationid)->get();
        }else{
			$nictopperformerstate =$nictoperformer->get();
		}
		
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

		//////////////////////////////////////////////////
		$nictotaltraining = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','6')
                            ->where('status','1')->get();
        $nictotaltraining = count($nictotaltraining);

        $nictotalseminar = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','5')
                            ->where('status','1')->count();
        $nictotalexecutive = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','3')
                            ->where('status','1')->count();

        $niconlinetraining = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','6')
                            ->where('mode_of_training',1)
                            ->where('status','1')->get();
        $niconlinetraining = count($niconlinetraining);

        $niconlineseminar = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','5')
                            ->where('mode_of_training',1)
                            ->where('status','1')->count();
        $niconlineexecutive = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','3')
                            ->where('mode_of_training',1)
                            ->where('status','1')->count();

        $nicclassroomtraining = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','6')
                            ->where('mode_of_training',0)
                            ->where('status','1')->get();
        $nicclassroomtraining = count($nicclassroomtraining);

        $nicclassroomseminar = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','5')
                            ->where('mode_of_training',0)
                            ->where('status','1')->count();
        $nicclassroomexecutive = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','3')
                            ->where('mode_of_training',0)
                            ->where('status','1')->count();

        $totalnichearea = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->count();

        $totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();
        $totalnicheareacoursescount = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->select('sub_cat_id')->get();
        $totalnicheareacoursescount=count($totalnicheareacoursescount);

        $totalnicheareauserlist = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->pluck('id')->toArray();

        $totalnicheareausercountlist = DB::table("certificates")
                                    ->whereIn('course_id',$totalnicheareauserlist)
                                    ->groupBy('user_id')->get();

        $totalnicheareausercountlist = count($totalnicheareausercountlist);

        $totalnichearearole = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->count();

        $totalnicheareacatrole = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();
        $totalnicheareacoursescountrole = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacatrole)->where('published','1')->select('sub_cat_id')->get();
        $totalnicheareacoursescountrole=count($totalnicheareacoursescountrole);
        
        $totalnicheareauserlistrole = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacatrole)->where('published','1')->pluck('id')->toArray();

        $totalnicheareausercountlistrole = DB::table("certificates")
                                    ->whereIn('course_id',$totalnicheareauserlistrole)
                                    ->groupBy('user_id')->get();

        $totalnicheareausercountlistrole = count($totalnicheareausercountlistrole);

        $coursesarray = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->pluck('courses.id')->toArray();

        
        $coursesaccess = DB::table("order_items")->whereIn('item_id',$coursesarray)->groupBy('item_id')->pluck('item_id');
        $coursesaccessedby = count($coursesaccess);
	
		return view('backend.filter-dashboard',compact('nicfunctionalrole','nicstates','nicdesignation','nicuser','nicdivision','snicfunctionalrole','snicstates','snicdesignation','snicuser','snicdivision','livetraining','crttrainingcount','coursescount','executivebrifing','seminarcount','niclivetraining','nicliveseminar','nicliveexecutive','niccompletedtraining','nicupcomingtraining','nicetotaluser','niceactiveuser','nictopcoursecompleted','niccompletedexecutive','nicupcomingexecutive','niccompletedseminar','nicupcomingseminar','niclivetrainingbystate','niccompletedtrainingbystate','nicupcomingtrainingbystate','nictrainingbystate','nicseminarbystate','niccompletedseminarbystate','nicupcomingseminarbystate','nicexecutivebystate','niccompletedexecutivebystate','nicupcomingexecutivebystate','niclivecrttrainingbystate','nicliveseminartrainingbystate','nicliveexcutivetrainingbystate','nicetotaluserstate','niceactiveuserstate','nicloginuserstate','nicloginuser','startdate','enddate','tracks','functionalroleid','divisionid','stateid','designationid','userid','sfunctionalroleid','sdivisionid','sstateid','sdesignationid','suserid','sstartdate','senddate','ffunctionalroleid','fstartdate','fenddate','nicupcomingseminarrole','niccompletedseminarrole','nicupcomingexecutiverole','niccompletedexecutiverole','nictopcoursecompletedrole','nictopcoursecompletedsrole','niceactiveuserrole','nicetotaluserrole','nicloginuserrole','nicupcomingtrainingrole','niccompletedtrainingrole','crttrainingcountrole','nicliveexecutiverole','nicliveseminarrole','niclivetrainingrole','seminarcountrole','executivebrifingrole','niclivecoursesrole','coursescountrole','livetrainingrole','nictopperformer','nictopperformerstate','nictopperformerrole','nictotaltrainingrole','niconlinetrainingrole','nicclassroomtrainingrole','nictotalexecutiverole','niconlineexecutiverole','nicclassroomexecutiverole','nictotalseminarrole','niconlineseminarrole','nicclassroomseminarrole','nictotaltraining','niconlinetraining','nicclassroomtraining','nictotalseminar','niconlineseminar','nicclassroomseminar','nictotalexecutive','niconlineexecutive','nicclassroomexecutive','totalnichearea','totalnicheareacoursescount','totalnicheareausercountlist','totalnichearearole','totalnicheareacoursescountrole','totalnicheareausercountlistrole','coursesaccessedby','nictotaltrainingbystate','niconlinetrainingbystate','nicclassroomtrainingbystate','nictotalseminarbystate','niconlineseminarbystate','nicclassroomseminarbystate','nictotalexecutivebystate','niconlineexecutivebystate','nicclassroomexecutivebystate'));
	
	
		
}

   public function searchRoleDashboard(Request $request)
    {
    	$dgcount = DB::table('user_details')->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')->join('locations', 'user_details.office_id', '=', 'locations.id')->where('user_details.user_id',auth()->user()->id)->where('department_role.parent_id','0')->where('locations.parent_office_id','0')->count();
        if($dgcount>0){
		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{
			

	   $livetraining = array();
		$livetrainingrole = array();
		$niclivetrainingbystate = array();
	   
		$departmentid="";
		if(is_array($request->input('fdaterange'))){
                session()->flash('error1', "You try a wrong format!");
                return back();
            }else{
                $daterange=$request->input('fdaterange');
            }

		$words = explode(' - ', $daterange);
		$last_word = array_pop($words);
		$first_chunk = implode(' ', $words);
		$fenddate = date("Y-m-d", strtotime($last_word) );
		$fstartdate = date("Y-m-d", strtotime($first_chunk) );
		
		

        if(!empty($request->input('ffunctionalrole_id'))){
			if(is_array($request->input('ffunctionalrole_id'))){
                session()->flash('error1', "You try a wrong format!");
                return back();
            }else{
                $ffunctionalroleid=base64_decode($request->input('ffunctionalrole_id'));
            }
        }else{
            $ffunctionalroleid="0";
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
		//PAN INDIA
		$functionalroleid="";
		$divisionid="";
		$stateid="";
		$designationid="";
		$userid="";
		$startdate=$currentDate;
       	$enddate=$currentDate;
	   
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
		
	   $livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '<=', $fstartdate)
						->whereDate('crttrainings.end_date', '>=', $fenddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		
		if($ffunctionalroleid!="0"){
            $niclivetrainingrole=$livequery->Where('user_details.organisationaldept_role',$ffunctionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }else{
			$niclivetrainingrole =$livequery->where('crttrainings.training_type','6')->get();
		}
		if($ffunctionalroleid!="0"){
            $nicliveseminarrole=$livequery->Where('user_details.organisationaldept_role',$ffunctionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }else{
			$nicliveseminarrole =$livequery->where('crttrainings.training_type','5')->get();
		}
		if($ffunctionalroleid!="0"){
            $nicliveexecutiverole=$livequery->Where('user_details.organisationaldept_role',$ffunctionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }else{
			$nicliveexecutiverole =$livequery->where('crttrainings.training_type','3')->get();
		}
	   
	   $nicliveexecutiverole=count($nicliveexecutiverole);
	   $nicliveseminarrole=count($nicliveseminarrole);
	   $niclivetrainingrole=count($niclivetrainingrole);
		
		$coursescountrole = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->count();
		$niclivecoursesrole = Crttraining::whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('status','1')->count();
	   
	   
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.end_date', '<', $fenddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->groupBy('crttrainings.id');
		
		if($ffunctionalroleid!="0"){
            $niccompletedtrainingrole=$livequery->Where('user_details.organisationaldept_role',$ffunctionalroleid)
                             ->where('crttrainings.training_type','6')->get();
        }else{
			$niccompletedtrainingrole =$livequery->where('crttrainings.training_type','6')->get();
		}
		if($ffunctionalroleid!="0"){
            $niccompletedseminarrole=$livequery->Where('user_details.organisationaldept_role',$ffunctionalroleid)
                             ->where('crttrainings.training_type','5')->get();
        }else{
			$niccompletedseminarrole =$livequery->where('crttrainings.training_type','5')->get();
		}
		if($ffunctionalroleid!="0"){
            $niccompletedexecutiverole=$livequery->Where('user_details.organisationaldept_role',$ffunctionalroleid)
                             ->where('crttrainings.training_type','3')->get();
        }else{
			$niccompletedexecutiverole =$livequery->where('crttrainings.training_type','3')->get();
		}
	    $niccompletedexecutiverole=count($niccompletedexecutiverole);
	    $niccompletedseminarrole=count($niccompletedseminarrole);
	    $niccompletedtrainingrole=count($niccompletedtrainingrole);

	    $nictotaltrainingrole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->groupBy('crttrainings.id')
						->where('crttrainings.training_type','6')->get();
		$nictotaltrainingrole=count($nictotaltrainingrole);

		$nictotalseminarrole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->groupBy('crttrainings.id')
						->where('crttrainings.training_type','5')->get();
		$nictotalseminarrole=count($nictotalseminarrole);	

		$nictotalexecutiverole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->groupBy('crttrainings.id')
						->where('crttrainings.training_type','3')->get();								
		$nictotalexecutiverole=count($nictotalexecutiverole);
		

	    $niconlinetrainingrole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.mode_of_training','1')
						->where('crttrainings.status','1')->groupBy('crttrainings.id')
						->where('crttrainings.training_type','6')->get();
		$niconlinetrainingrole=count($niconlinetrainingrole);

		$niconlineseminarrole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.mode_of_training','1')
						->where('crttrainings.status','1')->groupBy('crttrainings.id')
						->where('crttrainings.training_type','5')->get();
		$niconlineseminarrole=count($niconlineseminarrole);

		$niconlineexecutiverole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.mode_of_training','1')
						->where('crttrainings.status','1')->groupBy('crttrainings.id')
						->where('crttrainings.training_type','3')->get();
		$niconlineexecutiverole=count($niconlineexecutiverole);


	    $nicclassroomtrainingrole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.mode_of_training','0')
						->where('crttrainings.status','1')->groupBy('crttrainings.id')
						->where('crttrainings.training_type','6')->get();
		$nicclassroomtrainingrole=count($nicclassroomtrainingrole);

		$nicclassroomseminarrole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.mode_of_training','0')
						->where('crttrainings.status','1')->groupBy('crttrainings.id')
						->where('crttrainings.training_type','5')->get();
		$nicclassroomseminarrole=count($nicclassroomseminarrole);

		$nicclassroomexecutiverole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.mode_of_training','0')
						->where('crttrainings.status','1')->groupBy('crttrainings.id')
						->where('crttrainings.training_type','3')->get();
		$nicclassroomexecutiverole=count($nicclassroomexecutiverole);


		
		$nicupcomingtrainingrole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '>', $fstartdate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->groupBy('crttrainings.id')->where('crttrainings.training_type','6')->get();
	   
	   $nicupcomingseminarrole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '>', $fstartdate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->where('crttrainings.training_type','5')->groupBy('crttrainings.id')->get();
	   
	   $nicupcomingexecutiverole = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->whereDate('crttrainings.start_date', '>', $fstartdate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')->groupBy('crttrainings.id')->where('crttrainings.training_type','3')->get();
		
		
	   $nicupcomingexecutiverole=count($nicupcomingexecutiverole);
	   $nicupcomingseminarrole=count($nicupcomingseminarrole);
	   $nicupcomingtrainingrole=count($nicupcomingtrainingrole);
	   
		$executivebrifingrole = $niccompletedexecutiverole + $nicupcomingexecutiverole;
    	$seminarcountrole = $niccompletedseminarrole + $nicupcomingseminarrole;
    	$crttrainingcountrole = $niccompletedtrainingrole + $nicupcomingtrainingrole;
		
		$nicloginuserrole = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')->where('user_details.department_id',$departmentid)->where('users.user_login','1')->count();
		
		$query5 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
							->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id');
							if(!empty($request->input('ffunctionalrole_id'))){
                                $nicetotaluserrole=$query5->Where('user_details.organisationaldept_role',$ffunctionalroleid)
                                                        ->get();
                            }else{
								$nicetotaluserrole = $query5->get();
							}
							
		$nicetotaluserrole=count($nicetotaluserrole);    

       $query6 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
		   					->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id');
		   					if(!empty($request->input('ffunctionalrole_id'))){
                                $niceactiveuserrole=$query6->Where('user_details.organisationaldept_role',$ffunctionalroleid)
                                                        ->get();
                            }else{
								$niceactiveuserrole = $query6->get();
							}
		   					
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
		$livetraining = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('status','1')->count();
		
		$coursescount = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->count();
		$niclivecourses = Crttraining::whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('status','1')->count();
		
		
		
		$niclivetraining = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','6')->where('status','1')->count();
		$nicliveseminar = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','5')->where('status','1')->count();
		$nicliveexecutive = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','3')->where('status','1')->count();
		
		//$crttrainingcount = Crttraining::where('training_type','=', 6)->where('status','=', 1)->where('department_id',$departmentid)->count();
		$niccompletedtraining = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','6')->where('department_id',$departmentid)->where('status','1')->count();
		$nicupcomingtraining = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','6')->where('department_id',$departmentid)->where('status','1')->count();
		
	   $crttrainingcount = $niccompletedtraining + $nicupcomingtraining;
	   
		$nicloginuser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')->where('user_details.department_id',$departmentid)->where('users.user_login','1')->count();
		
		$nicetotaluser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id')->get();
		$nicetotaluser=count($nicetotaluser);    

       $niceactiveuser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->groupBy('users.id')->get();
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
	
	   //$executivebrifing = Crttraining::where('training_type','=', 3)->where('status','=', 1)->where('department_id',$departmentid)->count();
		//$seminarcount = Crttraining::where('training_type','=', 5)->where('status','=', 1)->where('department_id',$departmentid)->count();
	 $niccompletedexecutive = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','3')->where('status','1')->count();
	 $nicupcomingexecutive = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','3')->where('department_id',$departmentid)->where('status','1')->count();
	 $niccompletedseminar = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','5')->where('status','1')->count();
	 $nicupcomingseminar = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','5')->where('department_id',$departmentid)->where('status','1')->count();
	   
	   $executivebrifing = $niccompletedexecutive + $nicupcomingexecutive;
	   $seminarcount = $niccompletedseminar + $nicupcomingseminar;
		
		$niclivetrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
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
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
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
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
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
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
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
										->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
										->wheredate('crttrainings.end_date', '<', Carbon::now())
										->where('crttrainings.training_type','6')
										->where('locations.parent_office_id', '!=' , 0)
										->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$niccompletedtrainingbystate=count($niccompletedtrainingbystate);
		
		$nicupcomingtrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->whereDate('crttrainings.start_date', '>', Carbon::now())
								->where('crttrainings.training_type','6')
								->where('crttrainings.department_id',$departmentid)
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$nicupcomingtrainingbystate=count($nicupcomingtrainingbystate);
		
	   /*
		$nicseminarbystate = DB::table("crttrainings")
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
										->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
										->wheredate('crttrainings.end_date', '<', Carbon::now())
										->where('crttrainings.training_type','5')
										->where('locations.parent_office_id', '!=' , 0)
										->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$niccompletedseminarbystate=count($niccompletedseminarbystate);
		
		$nicupcomingseminarbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->whereDate('crttrainings.start_date', '>', Carbon::now())
								->where('crttrainings.training_type','5')
								->where('crttrainings.department_id',$departmentid)
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$nicupcomingseminarbystate=count($nicupcomingseminarbystate);
		
	   
	   
		$niccompletedexecutivebystate = DB::table("crttrainings")
										->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
										->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
										->wheredate('crttrainings.end_date', '<', Carbon::now())
										->where('crttrainings.training_type','3')
										->where('locations.parent_office_id', '!=' , 0)
										->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$niccompletedexecutivebystate=count($niccompletedexecutivebystate);
		
		$nicupcomingexecutivebystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->whereDate('crttrainings.start_date', '>', Carbon::now())
								->where('crttrainings.training_type','3')
								->where('crttrainings.department_id',$departmentid)
								->where('locations.parent_office_id', '!=' , 0)
								->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$nicupcomingexecutivebystate=count($nicupcomingexecutivebystate);
		
	   	$nictrainingbystate = $niccompletedtrainingbystate + $nicupcomingtrainingbystate;
    	$nicseminarbystate = $niccompletedseminarbystate + $nicupcomingseminarbystate;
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
	    
	   
	    
		//dd($course_designation);
		//dd($enrollment);
		
		$tracks=DB::table("tracks")->where('department_id',$departmentid)->where('status','1')->get();
		$functionalroleid="";
		$divisionid="";
		$stateid="";
		$designationid="";
		$userid="";
	   
		$certificatuserrole = DB::table('certificates')
								->select('user_id')->groupBy('user_id')->where('status','1')->limit(10)->get();
		$truser_ids_role = array();
		foreach ($certificatuserrole as $val) {
			$truser_ids_role[]=$val->user_id;
		}
		$nictoprole  = User::join('user_details', 'user_details.user_id', '=', 'users.id')
								->groupBy('users.id')
								->whereIn('users.id', $truser_ids_role)
								->where('active', '1');
								if($ffunctionalroleid!="0"){
									$nictopperformerrole=$nictoprole->Where('user_details.organisationaldept_role',$ffunctionalroleid)
															->get();
								}else{
									$nictopperformerrole = $nictoprole->get();
								}
								
		$nictopperformerrole = count($nictopperformerrole);
		
		$certificatuser = DB::table('certificates')
								->select('user_id')->groupBy('user_id')->where('status','1')->limit(10)->get();
		$truser_ids = array();
		foreach ($certificatuser as $val) {
			$truser_ids[]=$val->user_id;
		}
		$nictopperformer  = User::join('user_details', 'users.id', '=', 'user_details.user_id')
								->join('locations', 'user_details.office_id', '=', 'locations.id')
								->groupBy('users.id')
								->whereIn('users.id', $truser_ids)
								->where('users.active', '1')->get();
								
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
								->where('users.active', '1')->get();
		
		$nictopperformerstate = count($nictopperformerstate);

		$nictotaltraining = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','6')
                            ->where('status','1')->get();
        $nictotaltraining = count($nictotaltraining);

        $nictotalseminar = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','5')
                            ->where('status','1')->count();
        $nictotalexecutive = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','3')
                            ->where('status','1')->count();

        $niconlinetraining = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','6')
                            ->where('mode_of_training',1)
                            ->where('status','1')->get();
        $niconlinetraining = count($niconlinetraining);

        $niconlineseminar = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','5')
                            ->where('mode_of_training',1)
                            ->where('status','1')->count();
        $niconlineexecutive = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','3')
                            ->where('mode_of_training',1)
                            ->where('status','1')->count();

        $nicclassroomtraining = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','6')
                            ->where('mode_of_training',0)
                            ->where('status','1')->get();
        $nicclassroomtraining = count($nicclassroomtraining);

        $nicclassroomseminar = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','5')
                            ->where('mode_of_training',0)
                            ->where('status','1')->count();
        $nicclassroomexecutive = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','3')
                            ->where('mode_of_training',0)
                            ->where('status','1')->count();

        /////////////////////State///////////////////////////////////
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

        /////////////////// Niche Area ///////////////////////////////
        $totalnichearea = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->count();

        $totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();
        $totalnicheareacoursescount = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->select('sub_cat_id')->get();
        $totalnicheareacoursescount=count($totalnicheareacoursescount);
        
        $totalnicheareauserlist = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->pluck('id')->toArray();

        $totalnicheareausercountlist = DB::table("certificates")
                                    ->whereIn('course_id',$totalnicheareauserlist)
                                    ->groupBy('user_id')->get();

        $totalnicheareausercountlist = count($totalnicheareausercountlist);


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

       
		
		return view('backend.role-dashboard',compact('nicfunctionalrole','nicstates','nicdesignation','nicuser','nicdivision','snicfunctionalrole','snicstates','snicdesignation','snicuser','snicdivision','livetraining','crttrainingcount','coursescount','executivebrifing','seminarcount','niclivetraining','nicliveseminar','nicliveexecutive','niccompletedtraining','nicupcomingtraining','nicetotaluser','niceactiveuser','nictopcoursecompleted','niccompletedexecutive','nicupcomingexecutive','niccompletedseminar','nicupcomingseminar','niclivetrainingbystate','niccompletedtrainingbystate','nicupcomingtrainingbystate','nictrainingbystate','nicseminarbystate','niccompletedseminarbystate','nicupcomingseminarbystate','nicexecutivebystate','niccompletedexecutivebystate','nicupcomingexecutivebystate','niclivecrttrainingbystate','nicliveseminartrainingbystate','nicliveexcutivetrainingbystate','nicetotaluserstate','niceactiveuserstate','nicloginuserstate','nicloginuser','startdate','enddate','tracks','functionalroleid','divisionid','stateid','designationid','userid','sfunctionalroleid','sdivisionid','sstateid','sdesignationid','suserid','sstartdate','senddate','ffunctionalroleid','fstartdate','fenddate','nicupcomingseminarrole','niccompletedseminarrole','nicupcomingexecutiverole','niccompletedexecutiverole','nictopcoursecompletedrole','nictopcoursecompletedsrole','niceactiveuserrole','nicetotaluserrole','nicloginuserrole','nicupcomingtrainingrole','niccompletedtrainingrole','crttrainingcountrole','nicliveexecutiverole','nicliveseminarrole','niclivetrainingrole','seminarcountrole','executivebrifingrole','niclivecoursesrole','coursescountrole','livetrainingrole','nictopperformer','nictopperformerstate','nictopperformerrole','nictotaltraining','niconlinetraining','nicclassroomtraining','nictotalseminar','niconlineseminar','nicclassroomseminar','nictotalexecutive','niconlineexecutive','nicclassroomexecutive','nictotalcrttrainingbystate','niconlinecrttrainingbystate','nicclassroomcrttrainingbystate','nictotalseminartrainingbystate','niconlineseminartrainingbystate','nicclassroomseminartrainingbystate','nictotalexcutivetrainingbystate','niconlineexcutivetrainingbystate','nicclassroomexcutivetrainingbystate','totalnichearea','totalnicheareacoursescount','totalnicheareausercountlist','totalnicheareastate','totalnicheareausercountstate','totalnicheareacoursestate','coursesaccessedbystate','coursesaccessedby','nictotalexecutiverole','niconlineexecutiverole','nicclassroomexecutiverole','nictotalseminarrole','niconlineseminarrole','nicclassroomseminarrole','nictotaltrainingrole','niconlinetrainingrole','nicclassroomtrainingrole'));
	
	}
	}else{
		abort("404");
		}
	}
}