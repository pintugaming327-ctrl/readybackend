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
class SioDashboardController extends Controller
{
	public function index()
    {
		if (auth()->user()->isAdmin()) {
			return redirect('/user/superadmin-dashboard');
		}else{

            $siocount = DB::table('user_details')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->where('user_details.user_id', auth()->user()->id)
                    ->where('user_details.hog_id', auth()->user()->id)
                    ->where('user_details.hod_id', auth()->user()->id)
                    ->where('locations.parent_office_id','!=' ,'0')
                    ->orderBy('user_details.id','desc')
                    ->count();
        if($siocount>0){
		$departmentid="";

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id','office_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                $officeid = $user[0]->office_id;
                
            }
        }

        $state = DB::table('locations')->where('id',$officeid)->select('state_id')->first();
        $stateid = $state->state_id;
        
		$allofficeid=array();
		$alluser=array();
        $stateid=array();
		$divisionid=array();
		$functionalid=array();
		$designationid=array();
		$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->get();

            
        
        $nichquser = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                    ->where('user_details.department_id',$departmentid)
                    ->where('active', '=', 1)
                    ->where('locations.parent_office_id', '=', 0)
                    ->where('designations.parent_designation_id', '!=', 0)
                    ->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id','user_details.id')
                    ->orderBy('users.first_name', 'asc')
                    ->groupby('user_details.user_id')
                    ->get();

        $nichquserarray = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                        ->where('user_details.department_id',$departmentid)
                        ->where('active', '=', 1)
                        ->where('locations.parent_office_id', '=', 0)
                        ->where('designations.parent_designation_id', '!=', 0)
                        
                        ->groupby('user_details.user_id')
                        ->pluck('user_details.user_id')
                        ->toArray();
                     
		
		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$stateid[]=$user->state_id;
			$divisionid[]=$user->organisationaldept_id;
			$functionalid[]=$user->organisationaldept_role;
			$designationid[]=$user->designation_id;
		}
		
		$nicstates = States::where('status', '=', 1)->wherein('id',$stateid)->select('state', 'id')->get();
		
		$nicfunctionalrole=DB::table("department_role")->where('department_id',$departmentid)->wherein('id',$functionalid)->where('status','1')->select('role_name', 'id')->get();
		
		$nicdivision=DB::table("organization_departments")->where('department_id',$departmentid)->wherein('id',$divisionid)->where('status','1')->select('department_name', 'id')->get();
		
		$nicdesignation = DB::table("designations")->where('department_id',$departmentid)->wherein('id',$designationid)->where('status','1')->select('designation', 'id')->get();
		
		$sallofficeid=array();
		$salluser=array();
		$sstateid=array();
		$sdivisionid=array();
		$sfunctionalid=array();
		$sdesignationid=array();

		$snicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->where('user_details.office_id', $officeid)->groupby('user_details.user_id')->orderBy('users.first_name', 'asc')->get();
		
		foreach($snicuser as $user){
			$salluser[]=$user->id;
			$sallofficeid[]=$user->office_id;
			$sstateid[]=$user->state_id;
			$sdivisionid[]=$user->organisationaldept_id;
			$sfunctionalid[]=$user->organisationaldept_role;
			$sdesignationid[]=$user->designation_id;
		}
		
		date_default_timezone_set('Asia/Kolkata');
        $currentDate=date('Y-m-d');
		$startdate=$currentDate;
		$enddate=$currentDate;
		
		$snicstates = States::where('status', '=', 1)
                    ->wherein('id',$sstateid)
                    ->select('state', 'id')->get();
		
		$snicfunctionalrole=DB::table("department_role")
                            ->where('department_id',$departmentid)
                            ->wherein('id',$sfunctionalid)
                            ->where('status','1')
                            ->select('role_name', 'id')
                            ->get();
		
		$snicdivision=DB::table("organization_departments")
                        ->where('department_id',$departmentid)
                        ->wherein('id',$sdivisionid)
                        ->where('status','1')
                        ->select('department_name', 'id')
                        ->get();
		
		$snicdesignation = DB::table("designations")
                            ->where('department_id',$departmentid)
                            ->wherein('id',$sdesignationid)
                            ->where('status','1')
                            ->select('designation', 'id')->get();
		
		//For Functional Role Wise Data
		
		$livetrainingrole = DB::table("crttrainings")
                            ->whereDate('start_date', '<=', Carbon::now())
                            ->whereDate('end_date', '>=', Carbon::now())
                            ->where('department_id',$departmentid)
                            ->where('status','1')

                            ->count();
		
		$coursescountrole = DB::table("courses")
                            ->join('course_department', 'course_department.course_id', '=', 'courses.id')
                            ->where('course_department.department_id',$departmentid)
                            ->where('courses.published','1')->count();
        
		$niclivecoursesrole = Crttraining::whereDate('start_date', '<=', Carbon::now())
                                ->whereDate('end_date', '>=', Carbon::now())
                                ->where('department_id',$departmentid)->where('status','1')->count();
		
		
		

		$niclivetrainingrole = DB::table("crttrainings")
                            ->whereDate('start_date', '<=', Carbon::now())
                            ->whereDate('end_date', '>=', Carbon::now())
                            ->where('department_id',$departmentid)
                            ->where('training_type','6')->where('training_for','Head Quarter')->where('status','1')->count();

		$nicliveseminarrole = DB::table("crttrainings")
                            ->whereDate('start_date', '<=', Carbon::now())
                            ->whereDate('end_date', '>=', Carbon::now())
                            ->where('department_id',$departmentid)
                            ->where('training_type','5')->where('training_for','Head Quarter')->where('status','1')->count();

        

		$nicliveexecutiverole = DB::table("crttrainings")
                                ->whereDate('start_date', '<=', Carbon::now())
                                ->whereDate('end_date', '>=', Carbon::now())
                                ->where('department_id',$departmentid)
                                ->where('training_type','3')->where('training_for','Head Quarter')->where('status','1')->count();
        
        $nictotalexecutiverole = DB::table("crttrainings")
                                ->where('department_id',$departmentid)
                                ->where('training_type','3')->where('training_for','Head Quarter')->where('status','1')->count();

        $nictotaltrainingrole = DB::table("crttrainings")
                                ->where('department_id',$departmentid)
                                ->where('training_type','6')
                                ->where('status','1')->where('training_for','Head Quarter')->count();

        $nictotalseminarrole = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','5')
                            ->where('status','1')->where('training_for','Head Quarter')->count();

        $niconlineexecutiverole = DB::table("crttrainings")
                                ->where('department_id',$departmentid)
                                ->where('training_type','3')
                                ->where('mode_of_training',1)
                                ->where('status','1')->where('training_for','Head Quarter')->count();

        $niconlinetrainingrole = DB::table("crttrainings")
                                ->where('department_id',$departmentid)
                                ->where('training_type','6')
                                ->where('mode_of_training',1)
                                ->where('status','1')->where('training_for','Head Quarter')->count();
                                
        $niconlineseminarrole = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','5')
                            ->where('mode_of_training',1)
                            ->where('status','1')->where('training_for','Head Quarter')->count();

        $nicclassroomexecutiverole = DB::table("crttrainings")
                                ->where('department_id',$departmentid)
                                ->where('training_type','3')
                                ->where('mode_of_training',0)
                                ->where('status','1')->where('training_for','Head Quarter')->count();

        $nicclassroomtrainingrole = DB::table("crttrainings")
                                ->where('department_id',$departmentid)
                                ->where('training_type','6')
                                ->where('mode_of_training',0)
                                ->where('status','1')->where('training_for','Head Quarter')->count();
                                
        $nicclassroomseminarrole = DB::table("crttrainings")
                            ->where('department_id',$departmentid)
                            ->where('training_type','5')
                            ->where('mode_of_training',0)
                            ->where('status','1')->where('training_for','Head Quarter')->count();
		
		//$crttrainingcountrole = Crttraining::where('training_type','=', 6)->where('status','=', 1)->where('department_id',$departmentid)->count();
		
		$niccompletedtrainingrole = DB::table("crttrainings")
                                    ->wheredate('end_date', '<', Carbon::now())
                                    ->where('training_type','6')
                                    ->where('department_id',$departmentid)
                                    ->where('status','1')->where('training_for','Head Quarter')->count();
        
		
		$nicupcomingtrainingrole = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())
                                    ->where('training_type','6')
                                    ->where('department_id',$departmentid)
                                    ->where('training_for','Head Quarter')
                                    ->where('status','1')->count();
		
		$crttrainingcountrole=$niccompletedtrainingrole+$nicupcomingtrainingrole;
			
		$nicloginuserrole = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')->where('user_details.department_id',$departmentid)->where('users.user_login','1')->count();
		
		$nicetotaluserrole = DB::table("users")
                            ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'locations.id', '=', 'user_details.office_id')
                            ->where('locations.parent_office_id','=','0')
                            ->select('users.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id')->get();

		$nicetotaluserrole=count($nicetotaluserrole); 
		
		
        $niceactiveuserrole = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->join('locations', 'locations.id', '=', 'user_details.office_id')
                            ->where('locations.parent_office_id','=','0')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id')->get();

		$niceactiveuserrole=count($niceactiveuserrole);
		
		$certificatrole = DB::table('certificates')->select('course_id','user_id')->groupBy('course_id')->where('status','1')->limit(10)->get();
		$certificatuserrole = DB::table('certificates')->select('user_id')->groupBy('user_id')->where('status','1')->limit(10)->get();
            $trcourse_ids_role = array();
			$truser_ids_role = array();
            foreach ($certificatrole as $val) {
                $trcourse_ids_role[]=$val->course_id;
			}
			foreach ($certificatuserrole as $val) {
                $truser_ids_role[]=$val->user_id;
            }
        $nictopcoursecompletedsrole  = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                                    ->join('order_items','order_items.item_id','=','courses.id')
                                    ->join('orders','order_items.order_id','=','orders.id')
                                    ->select('courses.title','courses.id')
                                    ->groupBy('order_items.item_id')
                                    ->whereIn('courses.id', $trcourse_ids_role)
                                    ->whereIn('orders.user_id', $nichquser)
                                    ->where('course_department.department_id',$departmentid)
                                    ->where('published', '1')
                                    ->get();

        $nictopcoursecompletedrole = count($nictopcoursecompletedsrole);
		
	    $nictopperformerrole  = User::groupBy('id')
                            ->whereIn('id', $truser_ids_role)
                            ->whereIn('id', $nichquser)
                            ->where('active', '1')
                            ->get();

     $nictopperformerrole = count($nictopperformerrole);
	
	 //$executivebrifingrole = Crttraining::where('training_type','=', 3)->where('status','=', 1)->where('department_id',$departmentid)->count();
	 $niccompletedexecutiverole = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','3')->where('status','1')->count();
	 $nicupcomingexecutiverole = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','3')->where('department_id',$departmentid)->where('status','1')->count();
	 
	$executivebrifingrole=$niccompletedexecutiverole+$nicupcomingexecutiverole;
	//$seminarcountrole = Crttraining::where('training_type','=', 5)->where('status','=', 1)->where('department_id',$departmentid)->count();
	$niccompletedseminarrole = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','5')->where('status','1')->count();
	 $nicupcomingseminarrole = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','5')->where('department_id',$departmentid)->where('status','1')->count();	
		
		$seminarcountrole=$niccompletedseminarrole+$nicupcomingseminarrole;
		//For PAN India Wise Data
	
		$livetraining = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('status','1')->count();
		
		$coursescount = DB::table("courses")->join('course_department', 'course_department.course_id', '=', 'courses.id')->where('course_department.department_id',$departmentid)->where('courses.published','1')->count();
		$niclivecourses = Crttraining::whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>', Carbon::now())->where('department_id',$departmentid)->where('status','1')->count();
		
		//$executivebrifing = Crttraining::where('training_type','=', 3)->where('status','=', 1)->where('department_id',$departmentid)->count();
		//$seminarcount = Crttraining::where('training_type','=', 5)->where('status','=', 1)->where('department_id',$departmentid)->count();
		
		$niclivetraining = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','6')->where('status','1')->get();
		$niclivetraining = count($niclivetraining);
		$nicliveseminar = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','5')->where('status','1')->count();
		$nicliveexecutive = DB::table("crttrainings")->whereDate('start_date', '<=', Carbon::now())->whereDate('end_date', '>=', Carbon::now())->where('department_id',$departmentid)->where('training_type','3')->where('status','1')->count();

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
		
		//$crttrainingcount = Crttraining::where('training_type','=', 6)->where('status','=', 1)->where('department_id',$departmentid)->count();
		$niccompletedtraining = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','6')->where('department_id',$departmentid)->where('status','1')->count();
        
		$nicupcomingtraining = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','6')->where('department_id',$departmentid)->where('status','1')->count();
		$crttrainingcount=$niccompletedtraining+$nicupcomingtraining;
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
	 $certificatuser = DB::table('certificates')->select('user_id')->groupBy('user_id')->where('status','1')->limit(10)->get();
	$truser_ids = array();
	foreach ($certificatuser as $val) {
		$truser_ids[]=$val->user_id;
	}
	$nictopperformer  = User::groupBy('id')
							->whereIn('id', $truser_ids)
							->where('active', '1')
							->get();
	$nictopperformer = count($nictopperformer);
	 $niccompletedexecutive = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','3')->where('status','1')->count();
	 $nicupcomingexecutive = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','3')->where('department_id',$departmentid)->where('status','1')->count();
		
	$executivebrifing=$niccompletedexecutive+$nicupcomingexecutive;
	 $niccompletedseminar = DB::table("crttrainings")->wheredate('end_date', '<', Carbon::now())->where('training_type','5')->where('status','1')->count();
	 $nicupcomingseminar = DB::table("crttrainings")->whereDate('start_date', '>', Carbon::now())->where('training_type','5')->where('department_id',$departmentid)->where('status','1')->count();	
		$seminarcount=$niccompletedseminar+$nicupcomingseminar;
		
		$niclivetrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '<=', Carbon::now())
								->whereDate('crttrainings.end_date', '>=', Carbon::now())
								
								->where('crttrainings.department_id',$departmentid)
								->where('crttrainings.status','1')
                                ->where('crttrainings.state_id',$stateid)
								->groupby('crttrainings.id')
								->get();
		$niclivetrainingbystate=count($niclivetrainingbystate);
		
		$niclivecrttrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '<=', Carbon::now())
								->whereDate('crttrainings.end_date', '>=', Carbon::now())
								
								->where('crttrainings.department_id',$departmentid)
								->where('crttrainings.state_id',$stateid)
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
								
								->where('crttrainings.department_id',$departmentid)
								->where('crttrainings.state_id',$stateid)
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
								
								->where('crttrainings.department_id',$departmentid)
								->where('crttrainings.state_id',$stateid)
								->where('crttrainings.training_type','3')
								->where('crttrainings.status','1')
								->groupby('crttrainings.id')
								->get();
		$nicliveexcutivetrainingbystate=count($nicliveexcutivetrainingbystate);

        $nictotalcrttrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                               
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','6')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.state_id',$stateid)
                                ->groupby('crttrainings.id')
                                ->get();
        $nictotalcrttrainingbystate=count($nictotalcrttrainingbystate);
        
        $nictotalseminartrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                               
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','5')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.state_id',$stateid)
                                ->groupby('crttrainings.id')
                                ->get();
        $nictotalseminartrainingbystate=count($nictotalseminartrainingbystate);
        
        $nictotalexcutivetrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','3')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.state_id',$stateid)
                                ->groupby('crttrainings.id')
                                ->get();
        $nictotalexcutivetrainingbystate=count($nictotalexcutivetrainingbystate);

        $niconlinecrttrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','6')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.state_id',$stateid)
                                ->where('crttrainings.mode_of_training','1')
                                ->groupby('crttrainings.id')
                                ->get();
        $niconlinecrttrainingbystate=count($niconlinecrttrainingbystate);
        
        $niconlineseminartrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','5')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.state_id',$stateid)
                                ->where('crttrainings.mode_of_training','1')
                                ->groupby('crttrainings.id')
                                ->get();
        $niconlineseminartrainingbystate=count($niconlineseminartrainingbystate);
        
        $niconlineexcutivetrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                               
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','3')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.state_id',$stateid)
                                ->where('crttrainings.mode_of_training','1')
                                ->groupby('crttrainings.id')
                                ->get();
        $niconlineexcutivetrainingbystate=count($niconlineexcutivetrainingbystate);

        $nicclassroomcrttrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','6')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.state_id',$stateid)
                                ->where('crttrainings.mode_of_training','0')
                                ->groupby('crttrainings.id')
                                ->get();
        $nicclassroomcrttrainingbystate=count($nicclassroomcrttrainingbystate);
        
        $nicclassroomseminartrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                               
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','5')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.state_id',$stateid)
                                ->where('crttrainings.mode_of_training','0')
                                ->groupby('crttrainings.id')
                                ->get();
        $nicclassroomseminartrainingbystate=count($nicclassroomseminartrainingbystate);
        
        $nicclassroomexcutivetrainingbystate = DB::table("crttrainings")
                                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                                
                                ->where('crttrainings.department_id',$departmentid)
                                ->where('crttrainings.training_type','3')
                                ->where('crttrainings.status','1')
                                ->where('crttrainings.state_id',$stateid)
                                ->where('crttrainings.mode_of_training','0')
                                ->groupby('crttrainings.id')
                                ->get();
        $nicclassroomexcutivetrainingbystate=count($nicclassroomexcutivetrainingbystate);

		/*
		$nictrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->select('crttrainings.id','crt_nomination_office.crt_id')
								->where('crttrainings.department_id',$departmentid)
								->where('crt_nomination_office.office_id', '!=' , 0)
								->where('crttrainings.training_type','6')
								->where('crttrainings.status','1')->groupby('crt_nomination_office.crt_id')->get();
								$nictrainingbystate=count($nictrainingbystate);
		*/
		$niccompletedtrainingbystate = DB::table("crttrainings")
										->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
										->join('locations','crt_nomination_office.office_id','=','locations.id')
										->wheredate('crttrainings.end_date', '<', Carbon::now())
										->where('crttrainings.training_type','6')
										->where('crttrainings.state_id',$stateid)
										->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$niccompletedtrainingbystate=count($niccompletedtrainingbystate);
		
		$nicupcomingtrainingbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '>', Carbon::now())
								->where('crttrainings.training_type','6')
								->where('crttrainings.department_id',$departmentid)
								->where('crttrainings.state_id',$stateid)
								->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$nicupcomingtrainingbystate=count($nicupcomingtrainingbystate);
		
		$nictrainingbystate=$niccompletedtrainingbystate+$nicupcomingtrainingbystate;
		/*
		$nicseminarbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->select('crttrainings.id','crt_nomination_office.crt_id')
								->where('crttrainings.department_id',$departmentid)
								->where('crt_nomination_office.office_id', '!=' , 0)
								->where('crttrainings.training_type','5')
								->where('crttrainings.status','1')->groupby('crt_nomination_office.crt_id')->get();
								$nicseminarbystate=count($nicseminarbystate);
		*/
		
		$niccompletedseminarbystate = DB::table("crttrainings")
										->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
										->join('locations','crt_nomination_office.office_id','=','locations.id')
										->wheredate('crttrainings.end_date', '<', Carbon::now())
										->where('crttrainings.training_type','5')
										->where('crttrainings.state_id',$stateid)
										->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$niccompletedseminarbystate=count($niccompletedseminarbystate);
		
		$nicupcomingseminarbystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '>', Carbon::now())
								->where('crttrainings.training_type','5')
								->where('crttrainings.department_id',$departmentid)
								->where('crttrainings.state_id',$stateid)
								->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$nicupcomingseminarbystate=count($nicupcomingseminarbystate);
		
		$nicseminarbystate=$niccompletedseminarbystate+$nicupcomingseminarbystate;
		/*
		$nicexecutivebystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->select('crttrainings.id','crt_nomination_office.crt_id')
								->where('crttrainings.department_id',$departmentid)
								->where('crt_nomination_office.office_id', '!=' , 0)
								->where('crttrainings.training_type','3')
								->where('crttrainings.status','1')->groupby('crt_nomination_office.crt_id')->get();
								$nicexecutivebystate=count($nicexecutivebystate);
		*/
		
		$niccompletedexecutivebystate = DB::table("crttrainings")
										->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
										->join('locations','crt_nomination_office.office_id','=','locations.id')
										->wheredate('crttrainings.end_date', '<', Carbon::now())
										->where('crttrainings.training_type','3')
										->where('crttrainings.state_id',$stateid)
										->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$niccompletedexecutivebystate=count($niccompletedexecutivebystate);
		
		$nicupcomingexecutivebystate = DB::table("crttrainings")
								->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
								->join('locations','crt_nomination_office.office_id','=','locations.id')
								->whereDate('crttrainings.start_date', '>', Carbon::now())
								->where('crttrainings.training_type','3')
								->where('crttrainings.department_id',$departmentid)
								->where('crttrainings.state_id',$stateid)
								->where('crttrainings.status','1')->groupby('crttrainings.id')->get();
		$nicupcomingexecutivebystate=count($nicupcomingexecutivebystate);
		
		$nicexecutivebystate=$niccompletedexecutivebystate+$nicupcomingexecutivebystate;
		$nicetotaluserstate = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
							->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
							->where('user_details.office_id',$officeid)
							->groupBy('users.id')->get();
		$nicetotaluserstate=count($nicetotaluserstate);    

       $niceactiveuserstate = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
		   					->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)
		   					->where('user_details.office_id',$officeid)
		   					->groupBy('users.id')->get();
		$niceactiveuserstate=count($niceactiveuserstate);
		
		$certificatuserstate = DB::table('certificates')->select('user_id')->groupBy('user_id')->where('status','1')->limit(10)->get();
		$truser_ids_state = array();
		foreach ($certificatuserstate as $val) {
			$truser_ids_state[]=$val->user_id;
		}
		$nictopperformerstate  = User::join('user_details', 'user_details.user_id', '=', 'users.id')
		   						->join('locations', 'user_details.office_id', '=', 'locations.id')
								->whereIn('users.id', $truser_ids_state)
								->where('locations.parent_office_id', '!=' , 0)
								->where('active', '1')
                                ->where('user_details.office_id',$officeid)
                                ->groupBy('users.id')
								->get();
		$nictopperformerstate = count($nictopperformerstate);
		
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
		//State
		$sfunctionalroleid="";
		$sdivisionid="";
		$sstateid="";
		$sdesignationid="";
		$suserid="";
		
		//Functional Role
		$ffunctionalroleid="";
		$fstartdate=$currentDate;
       	$fenddate=$currentDate;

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
                                    ->whereIn('user_id',$nichquser)
                                    ->groupBy('user_id')->get();

        $totalnicheareausercountlistrole = count($totalnicheareausercountlistrole);


        

        $totalnicheareausercountliststate = DB::table("certificates")
                                    ->join('users', 'users.id', '=', 'certificates.user_id')
                                    ->join('user_details', 'user_details.user_id', '=', 'users.id')
                                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                                    ->where('users.active','1')
                                    ->where('user_details.office_id',$officeid)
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

        
        $coursesaccess = DB::table("order_items")
                        ->join('orders', 'orders.id', '=', 'order_items.order_id')
                        ->whereIn('item_id',$coursesarray)
                        ->whereIn('user_id',$nichquser)
                        ->groupBy('item_id')->pluck('item_id');
        $coursesaccessedby = count($coursesaccess);

        $coursesaccessstate = DB::table("order_items")
                                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                                ->join('user_details', 'user_details.user_id', '=', 'orders.user_id')
                                ->join('locations', 'user_details.office_id', '=', 'locations.id')
                                ->where('locations.parent_office_id','!=','0')
                                ->whereIn('item_id',$coursesarray)->groupBy('item_id')->pluck('item_id');
        $coursesaccessedbystate = count($coursesaccessstate);
        
        $sstartdate=$currentDate;
        $senddate=$currentDate;
		return view('backend.siodashboard',compact('nicfunctionalrole','nicstates','nicdesignation','nicuser','nicdivision','snicfunctionalrole','snicstates','snicdesignation','snicuser','snicdivision','livetraining','crttrainingcount','coursescount','executivebrifing','seminarcount','niclivetraining','nicliveseminar','nicliveexecutive','niccompletedtraining','nicupcomingtraining','nicetotaluser','niceactiveuser','nictopcoursecompleted','niccompletedexecutive','nicupcomingexecutive','niccompletedseminar','nicupcomingseminar','niclivetrainingbystate','niccompletedtrainingbystate','nicupcomingtrainingbystate','nictrainingbystate','nicseminarbystate','niccompletedseminarbystate','nicupcomingseminarbystate','nicexecutivebystate','niccompletedexecutivebystate','nicupcomingexecutivebystate','niclivecrttrainingbystate','nicliveseminartrainingbystate','nicliveexcutivetrainingbystate','nicetotaluserstate','niceactiveuserstate','nicloginuserstate','nicloginuser','startdate','enddate','tracks','functionalroleid','divisionid','stateid','designationid','userid','sfunctionalroleid','sdivisionid','sstateid','sdesignationid','suserid','sstartdate','senddate','ffunctionalroleid','fstartdate','fenddate','nicupcomingseminarrole','niccompletedseminarrole','nicupcomingexecutiverole','niccompletedexecutiverole','nictopcoursecompletedrole','nictopcoursecompletedsrole','niceactiveuserrole','nicetotaluserrole','nicloginuserrole','nicupcomingtrainingrole','niccompletedtrainingrole','crttrainingcountrole','nicliveexecutiverole','nicliveseminarrole','niclivetrainingrole','seminarcountrole','executivebrifingrole','niclivecoursesrole','coursescountrole','livetrainingrole','nictopperformer','nictopperformerstate','nictopperformerrole','nictotaltrainingrole','nictotalseminarrole','nictotalexecutiverole','niconlinetrainingrole','niconlineseminarrole','niconlineexecutiverole','nicclassroomtrainingrole','nicclassroomseminarrole','nicclassroomexecutiverole','niconlinetraining','niconlineseminar','niconlineexecutive','nicclassroomtraining','nicclassroomtraining','nicclassroomtraining','nictotalcrttrainingbystate','nictotalseminartrainingbystate','nictotalexcutivetrainingbystate','niconlinecrttrainingbystate','niconlineseminartrainingbystate','niconlineexcutivetrainingbystate','nicclassroomcrttrainingbystate','nicclassroomseminartrainingbystate','nicclassroomexcutivetrainingbystate','nictotalexecutive','niconlineexecutive','nicclassroomexecutive','nictotalseminar','niconlineseminar','nicclassroomseminar','nictotaltraining','niconlinetraining','nicclassroomtraining','totalnichearea','totalnicheareacoursescount','totalnicheareausercountlist','totalnichearearole','totalnicheareacoursescountrole','totalnicheareausercountlistrole','totalnicheareastate','totalnicheareacoursestate','totalnicheareausercountstate','coursesaccessedby','coursesaccessedbystate','nichquser'));
        }else{
            abort("404");
        }
		}
	}
}