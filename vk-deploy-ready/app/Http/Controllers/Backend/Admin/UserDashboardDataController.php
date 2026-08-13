<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Exceptions\GeneralException;
use App\Http\Controllers\Traits\FileUploadTrait;
use App\Http\Requests\Admin\StoreLocationsRequest;
use App\Http\Requests\Admin\UpdateLocationsRequest;
use App\Models\Locations;
use App\Models\Ministry;
use App\Models\Departments;
use App\Models\States;
use App\Models\Cities;
use App\Models\Course;
use App\Models\Auth\User;

use DB;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class UserDashboardDataController extends Controller
{
	public function getLiveTrainingData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }

         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
			 				7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 				10=> 'level',
                        );
		
		$livequery = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->leftjoin('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
						->leftjoin('states', 'locations.state_id', '=', 'states.id')
						->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
						->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
						->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('categories', 'categories.id', '=', 'crttrainings.category_id')
						->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year',  'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.track_id',$track_id)
						->wherein('user_details.user_id',$alluser)
						->wherein('crt_nomination_office.office_id',$allofficeid)
						->where('crttrainings.status','1')
						->where('crttrainings.training_type','6')->groupBy('crttrainings.id');
						if(!empty($request->input('state_id'))){
							$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
											->get();
						}if(!empty($request->input('user_id'))){
							$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
											->get();
						}if(!empty($request->input('functionalrole_id'))){
							$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
											 ->get();
						}if(!empty($request->input('division_id'))){
							$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
										   	->get();
						 }if(!empty($request->input('designation_id'))){
							$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
											->get();
						 }else{
							$training =$livequery->get();
						}
		 
        $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
				 $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
				
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
				
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;
            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getTotalTrainingData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
			 				7=>'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 				10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  		$livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->leftjoin('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
							->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
							->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year',  'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}
		
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
				$nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
				$nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getOnlineTrainingData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
			 				7=>'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 				10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  		$livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->leftjoin('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
							->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
							->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year',  'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            ->where('crttrainings.mode_of_training','1')
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}
		
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
				$nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
				$nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getClassroomTrainingData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
			 				7=>'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 				10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  		$livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->leftjoin('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
							->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
							->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year',  'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            ->where('crttrainings.mode_of_training','0')
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}
		
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
				$nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
				$nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

	
	public function getCompletedTrainingData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
			 				7=>'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  		$livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->leftjoin('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
			->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
			->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year',  'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            ->wheredate('crttrainings.end_date', '<', $enddate)
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}
		
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
				$nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
				$nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
	
	public function getUpcomingTrainingData(Request $request)
    {
		$departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}

		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }
        
		
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
			 				7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery = DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
								->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
								->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
								->join('states', 'crttrainings.state_id', '=', 'states.id')
								->join('years', 'crttrainings.year_id', '=', 'years.id')
								->join('categories', 'categories.id', '=', 'crttrainings.category_id')
								->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
								->whereDate('crttrainings.start_date', '>', $startdate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('crt_designations.designation_id',$designationid)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','6');
								if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
													->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
													->get();
								}if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}
		
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $datas = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedDatas['sno'] = $i;
				$nestedDatas['id'] = base64_encode($val->id);
                $nestedDatas['title'] = $val->title;
				$nestedDatas['training_for'] = $val->training_for;
				
				
                $nestedDatas['fyear'] = $val->year;
                $nestedDatas['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedDatas['address'] = $val->address;
                $nestedDatas['state'] = $val->state;
				$nestedDatas['categories'] = $val->name;
				$nestedDatas['level'] = $val->designation;
				if($val->nominated==""){
				$nestedDatas['Total_Nominated'] = "0";
				}else{
				$nestedDatas['Total_Nominated'] = $val->nominated;
				}
                $datas[] = $nestedDatas;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $datas   
                    );
            
        echo json_encode($json_data);

    }
	
	public function getLiveSeminarData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }
        
		$track_id=base64_decode($request->input('track_id'));
		
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
                         10=> 'level',
                        );


  
        $livequery=DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
						->join('states', 'locations.state_id', '=', 'states.id')
						->join('years', 'crttrainings.year_id', '=', 'years.id')
						->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
			->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
						->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('categories', 'categories.id', '=', 'crttrainings.category_id')
						->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.track_id',$track_id)
						->wherein('user_details.user_id',$alluser)
						->wherein('crt_nomination_office.office_id',$allofficeid)
						->where('crttrainings.status','1')
						->where('crttrainings.training_type','5')->groupBy('crttrainings.id');
						if(!empty($request->input('state_id'))){
							$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
											->get();
						}if(!empty($request->input('user_id'))){
							$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
											->get();
						}if(!empty($request->input('functionalrole_id'))){
							$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
											 ->get();
						}if(!empty($request->input('division_id'))){
							$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
										   	->get();
						 }if(!empty($request->input('designation_id'))){
							$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
											->get();
						 }else{
							$training =$livequery->get();
						}
		
        $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;
            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getTotalSeminarData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }
        
		$track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $training=$livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('states', 'crttrainings.state_id', '=', 'states.id')
                            ->join('years', 'crttrainings.year_id', '=', 'years.id')
							->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
							->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            ->where('crttrainings.training_type','5')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}
            

       $totalData = count($training);
        $totalFiltered = $totalData;
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getOnlineSeminarData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }
        
		$track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $training=$livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('states', 'crttrainings.state_id', '=', 'states.id')
                            ->join('years', 'crttrainings.year_id', '=', 'years.id')
							->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
							->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            ->where('crttrainings.training_type','5')
                            ->where('crttrainings.mode_of_training','1')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}
            

       $totalData = count($training);
        $totalFiltered = $totalData;
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getClassroomSeminarData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }
        
		$track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $training=$livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('states', 'crttrainings.state_id', '=', 'states.id')
                            ->join('years', 'crttrainings.year_id', '=', 'years.id')
							->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
							->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            ->where('crttrainings.training_type','5')
                            ->where('crttrainings.mode_of_training','0')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}
            

       $totalData = count($training);
        $totalFiltered = $totalData;
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
	
	public function getCompletedSeminarData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }
        
		$track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $training=$livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('states', 'crttrainings.state_id', '=', 'states.id')
                            ->join('years', 'crttrainings.year_id', '=', 'years.id')
			->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
							->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            ->wheredate('crttrainings.end_date', '<', $enddate)
                            ->where('crttrainings.training_type','5')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}
            

       $totalData = count($training);
        $totalFiltered = $totalData;
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
	
	 public function getUpcomingSeminarData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		 
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
            }
        }
        
		$track_id=base64_decode($request->input('track_id'));
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 				10=> 'level',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery = DB::table("crttrainings")
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
								->join('states', 'crttrainings.state_id', '=', 'states.id')
								->join('years', 'crttrainings.year_id', '=', 'years.id')
								->join('categories', 'categories.id', '=', 'crttrainings.category_id')
								->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
								->whereDate('crttrainings.start_date', '>', $startdate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('crt_designations.designation_id',$designationid)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','5');
								if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
													->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
													->get();
								}if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}

        $totalData = count($training);
        $totalFiltered = $totalData;
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);
	}
   
	public function getLiveBriefingData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		 
		 $startdate=$request->input('startdate');
         $enddate=$request->input('enddate');
        
		 $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 				10=> 'level',
                        );

        
  
        $livequery =DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
						->join('states', 'locations.state_id', '=', 'states.id')
						->join('years', 'crttrainings.year_id', '=', 'years.id')
			->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
						->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->join('categories', 'categories.id', '=', 'crttrainings.category_id')
						->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
						->whereDate('crttrainings.start_date', '<=', $startdate)
						->whereDate('crttrainings.end_date', '>=', $enddate)
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.track_id',$track_id)
						->wherein('user_details.user_id',$alluser)
						->wherein('crt_nomination_office.office_id',$allofficeid)
						->where('crttrainings.status','1')
						->where('crttrainings.training_type','3')->groupBy('crttrainings.id');
						if(!empty($request->input('state_id'))){
							$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
											->get();
						}if(!empty($request->input('user_id'))){
							$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
											->get();
						}if(!empty($request->input('functionalrole_id'))){
							$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
											 ->get();
						}if(!empty($request->input('division_id'))){
							$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
										   	->get();
						 }if(!empty($request->input('designation_id'))){
							$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
											->get();
						 }else{
							$training =$livequery->get();
						}

            

            $totalData = count($training);
        $totalFiltered = $totalData;

        $i="1";
        $data = array();
        if(!empty($training))
        {
            foreach ($training as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;
            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getTotalBriefingData(Request $request)
    {
         $departmentid="";
		$userdesignationid="";
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		 
		 $startdate=$request->input('startdate');
         $enddate=$request->input('enddate');
        
		 $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 				10=> 'level',
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('states', 'crttrainings.state_id', '=', 'states.id')
                            ->join('years', 'crttrainings.year_id', '=', 'years.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
							->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            
                            ->where('crttrainings.training_type','3')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}

        $totalData = count($training);
        $totalFiltered = $totalData;
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getOnlineBriefingData(Request $request)
    {
         $departmentid="";
		$userdesignationid="";
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		 
		 $startdate=$request->input('startdate');
         $enddate=$request->input('enddate');
        
		 $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 				10=> 'level',
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('states', 'crttrainings.state_id', '=', 'states.id')
                            ->join('years', 'crttrainings.year_id', '=', 'years.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
							->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            ->where('crttrainings.mode_of_training','1')
                            ->where('crttrainings.training_type','3')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}

        $totalData = count($training);
        $totalFiltered = $totalData;
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getClassroomBriefingData(Request $request)
    {
         $departmentid="";
		$userdesignationid="";
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		 
		 $startdate=$request->input('startdate');
         $enddate=$request->input('enddate');
        
		 $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 				10=> 'level',
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('states', 'crttrainings.state_id', '=', 'states.id')
                            ->join('years', 'crttrainings.year_id', '=', 'years.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
							->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            ->where('crttrainings.mode_of_training','0')
                            ->where('crttrainings.training_type','3')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}

        $totalData = count($training);
        $totalFiltered = $totalData;
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }

    public function getCompletedBriefingData(Request $request)
    {
         $departmentid="";
		$userdesignationid="";
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		 
		 $startdate=$request->input('startdate');
         $enddate=$request->input('enddate');
        
		 $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 				10=> 'level',
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery = DB::table("crttrainings")
							->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
							->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
							->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
                            ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->join('states', 'crttrainings.state_id', '=', 'states.id')
                            ->join('years', 'crttrainings.year_id', '=', 'years.id')
							->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
							->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
							->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
							->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
							->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
                            ->wheredate('crttrainings.end_date', '<', $enddate)
                            ->where('crttrainings.training_type','3')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
							->wherein('user_details.user_id',$alluser)
							->wherein('crt_nomination_office.office_id',$allofficeid)
                            ->groupBy('crttrainings.id');
							if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
														->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
														->get();
								}if(!empty($request->input('functionalrole_id'))){
									$training=$livequery->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
													->get();
								}if(!empty($request->input('division_id'))){
									$training=$livequery->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
												  ->get();
								 }if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}

        $totalData = count($training);
        $totalFiltered = $totalData;
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name;
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }


    public function getUpcomingBriefingData(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		 
		 $startdate=$request->input('startdate');
         $enddate=$request->input('enddate');
        
		 $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'training_for',
                            3=> 'fyear',
                            4=> 'duration',
                            5=> 'address',
                            6=> 'state',
                            7=> 'id',
			 				8=> 'categories',
			 				9=> 'Total_Nominated',
			 				10=> 'level',
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 
  
        $livequery=DB::table("crttrainings")
								->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
								->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
								->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
								->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
								->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
								->join('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
								->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
								->join('states', 'crttrainings.state_id', '=', 'states.id')
								->join('years', 'crttrainings.year_id', '=', 'years.id')
								->join('categories', 'categories.id', '=', 'crttrainings.category_id')
								->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',  DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
								->whereDate('crttrainings.start_date', '>', $startdate)
								->where('crttrainings.department_id',$departmentid)
								->wherein('crt_designations.designation_id',$designationid)
								->wherein('crt_nomination_office.office_id',$allofficeid)
								->where('crttrainings.status','1')
								->groupBy('crttrainings.id')
								->where('crttrainings.training_type','3');
								if(!empty($request->input('state_id'))){
									$training =$livequery->where('locations.state_id',base64_decode($request->input('state_id')))
													->get();
								}if(!empty($request->input('user_id'))){
									$training =$livequery->where('final_office_order_user.user_id',base64_decode($request->input('user_id')))
													->get();
								}if(!empty($request->input('designation_id'))){
									$training=$livequery->Where('crt_designations.designation_id',base64_decode($request->input('designation_id')))
													->get();
								 }else{
									$training =$livequery->get();
								}
           

       $totalData = count($training);
        $totalFiltered = $totalData;

        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
				$nestedData['categories'] = $val->name; 
				$nestedData['level'] = $val->designation;
				if($val->nominated==""){
				$nestedData['Total_Nominated'] = "0";
				}else{
				$nestedData['Total_Nominated'] = $val->nominated;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
	
	public function getCoursesData(Request $request)
    {
         $departmentid="";
		$userdesignationid="";
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		 
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'category_name',
                            2=> 'total_courses',
                            3=> 'participands',
			 				4=> 'id',
                        );
		$limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $courses=DB::table("categories")->join('courses', 'categories.id', '=', 'courses.category_id')->select('categories.id as id', 'categories.name as category_name', DB::raw('count(courses.id) as total_courses'))->where('categories.department_id',$departmentid)->where('categories.status','1')->where('categories.track_id',$track_id)->groupBy('categories.id')->where('courses.published','1')->get();

       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $chapters = DB::table('courses')->join('order_items', 'order_items.item_id', '=', 'courses.id')->where('courses.published',"1")->where('courses.category_id',$val->id)->groupBy('courses.category_id')->count();

                $nestedData['sno'] = $i;
                $nestedData['category_name'] = $val->category_name;
                $nestedData['total_courses'] = $val->total_courses;
				 $nestedData['id'] = base64_encode($val->id);
                $nestedData['participands'] = $chapters;
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
	
	public function getTopCoursesData(Request $request)
    {
         $departmentid="";
		$userdesignationid="";
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		$allofficeid=array();
		$alluser=array();
        $designationid=array();

		foreach($nicuser as $user){
			$alluser[]=$user->id;
			$allofficeid[]=$user->office_id;
			$designationid[]=$user->designation_id;
		}
		
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		 
		 $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
		 $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'Title',
                            2=> 'Difficulty',
			 				3=> 'Completed',
                            4=> 'id',
                            
                        );

         
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

            $certificat = DB::table('certificates')->select('course_id')->groupBy('course_id')->where('status','1')->limit(10)->get();
            $trcourse_ids = array();
            foreach ($certificat as $val) {
                $trcourse_ids[]=$val->course_id;
            }
            
            $courses  = Course::join('course_department', 'courses.id', '=', 'course_department.course_id')
                            ->join('order_items','order_items.item_id','=','courses.id')
							->join('categories','categories.id','=','courses.category_id')
                            ->select('courses.title','courses.id','courses.difficulty_id')
                            ->groupBy('order_items.item_id')
                            ->whereIn('courses.id', $trcourse_ids)
                            ->where('course_department.department_id',$departmentid)
                            ->where('courses.published', '1')
							->where('categories.track_id',$track_id)
                            ->get();



       $totalData = count($courses);
        $totalFiltered = $totalData;

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $usercomplete=DB::table('certificates')->where('course_id',$val->id)->count();
                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
				if($val->difficulty_id=="1"){
				$nestedData['difficulty'] = "Beginner";
				}elseif($val->difficulty_id==""){
				$nestedData['difficulty'] = "Intermediate";
				}else{
				$nestedData['difficulty'] ="Expert";
				}
                $nestedData['completed'] = $usercomplete;
                $nestedData['id'] = base64_encode($val->id);
                
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
	
	public function getTotaluserData(Request $request)
    {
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
		 
		 $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
		 $track_id=base64_decode($request->input('track_id'));
		
		$columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                           7=>'id',
						   8=>'attendend',
                        );

		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
        $query5 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
							->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
							->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->where(function ($query) { $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id); })->groupBy('users.id')->orderBy('users.first_name',  'asc');
                            if(!empty($request->input('state_id'))){
                                    $nicetotaluser=$query5->Where('locations.state_id',base64_decode($request->input('state_id')))->get();
                            }if(!empty($request->input('division_id'))){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
                                                        ->get();
                            }if(!empty($request->input('designation_id'))){
                                $nicetotaluser=$query5->Where('user_details.designation_id',base64_decode($request->input('designation_id')))
                                                        ->get();
                            }
                            if(!empty($request->input('functionalrole_id'))){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                $nicetotaluser=$query5->Where('user_details.user_id',base64_decode($request->input('user_id')))
                                                        ->get();
                            }else{
                                                                $nicetotaluser = $query5->get();
                                                        }
		}elseif($hod>0){
			$query5 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
							->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
							->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('users.id')->orderBy('users.first_name',  'asc');
                            if(!empty($request->input('state_id'))){
                                $nicetotaluser=$query5->Where('locations.state_id',base64_decode($request->input('state_id')))->get();
                            }if(!empty($request->input('division_id'))){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
                                                        ->get();
                            }if(!empty($request->input('designation_id'))){
                                $nicetotaluser=$query5->Where('user_details.designation_id',base64_decode($request->input('designation_id')))
                                                        ->get();
                            }
                            if(!empty($request->input('functionalrole_id'))){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                $nicetotaluser=$query5->Where('user_details.user_id',base64_decode($request->input('user_id')))
                                                        ->get();
                            }else{
                                                                $nicetotaluser = $query5->get();
                                                        }
		}else{
			$query5 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
							->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
							->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('user_details.department_id',$departmentid)->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('users.id')->orderBy('users.first_name',  'asc');
                            if(!empty($request->input('state_id'))){
                                $nicetotaluser=$query5->Where('locations.state_id',base64_decode($request->input('state_id')))->get();
                            }if(!empty($request->input('division_id'))){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))->get();
                            }if(!empty($request->input('designation_id'))){
                                $nicetotaluser=$query5->Where('user_details.designation_id',base64_decode($request->input('designation_id')))
                                                        ->get();
                            }
                            if(!empty($request->input('functionalrole_id'))){
                                $nicetotaluser=$query5->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                $nicetotaluser=$query5->Where('user_details.user_id',base64_decode($request->input('user_id')))
                                                        ->get();
                            }else{
                                                                $nicetotaluser = $query5->get();
                                                        }
		}

        $totalData=count($nicetotaluser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       $activeuser=$nicetotaluser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
				if($val->ttraining==""){
				$nestedData['attendend'] = "0";
				}else{
				$nestedData['attendend'] = $val->ttraining;
				}
                $nestedData['id'] = base64_encode($val->id);
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
	
	public function getActiveuserData(Request $request)
    {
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
		 
		 $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
		 $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
			 				8=>'attendend',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $totalDatauser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
							
                            ->select('users.id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1') ->where('users.id',$userid)
							->where('user_details.department_id',$departmentid)
							->groupBy('users.id')->get();
                            


        $totalData = count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['id'] = base64_encode($val->id);
				$nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                if($val->ttraining==""){
				$nestedData['attendend'] = "0";
				}else{
				$nestedData['attendend'] = $val->ttraining;
				}
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
	
	public function getLiveUserData(Request $request)
    {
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
		 
		 $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
		 $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
			 				8=>'attendend',
                        );

        $totalDatauser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
							->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('users.user_login','1')
							->where('user_details.department_id',$departmentid)
							->groupBy('users.id')->get();
                            


        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
				$nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
				if($val->ttraining==""){
				$nestedData['attendend'] = "0";
				}else{
				$nestedData['attendend'] = $val->ttraining;
				}
                $data[] = $nestedData;
                $i++;
			}
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);
	}
	
	public function getCrtUser(Request $request)
    {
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
		 
		 $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $crtid=base64_decode($request->input('id'));
		 $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'name',
                            2=> 'empcode',
                            3=> 'division',
                            4=> 'functionalrole',
                            5=> 'designation',
                            6=> 'state',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       
        $courses = DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->join('states', 'locations.state_id', '=', 'states.id')
						->join('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->join('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->join('users', 'final_office_order_user.user_id', '=', 'users.id')
						->join('user_details', 'users.id', '=', 'user_details.user_id')
						->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
						->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
						->join('designations', 'user_details.designation_id', '=', 'designations.id')
						 ->select('users.first_name', 'users.last_name', 'users.emp_code', 'states.state', 'department_role.role_name', 'organization_departments.department_name', DB::raw('get_designation_by_training(crt_designations.crt_id) as designation'))
						->where('crttrainings.department_id',$departmentid)->where('office_order.training_id',$crtid)
						->where('crttrainings.status','1')->where('crttrainings.track_id',$track_id)
						->groupBy('users.id','crttrainings.id')->get();
		

       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->first_name." ".$val->last_name;
                $nestedData['empcode'] = $val->emp_code;
                $nestedData['division'] = $val->department_name;
                $nestedData['functionalrole'] = $val->role_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['state'] = $val->state;
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
	
	 public function getUserCourses(Request $request)
    {
        $departmentid="";
		$userdesignationid="";
		$usercourseid = base64_decode($request->input('id'));
		$userid = auth()->user()->id;
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		 
		 $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
		 $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
                            
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       
        $courses= DB::table("orders")
                ->join('order_items', 'orders.id', '=', 'order_items.order_id')
                ->join('courses', 'order_items.item_id', '=', 'courses.id')
			    ->join('categories', 'categories.id', '=', 'courses.category_id')
				->join('tracks', 'tracks.id', '=', 'categories.track_id')
                ->select('courses.id as id','courses.title as title','tracks.name as name','difficulty_id as difficulty_id')->where('orders.user_id',$usercourseid)->where('courses.published','1')->get();

        $training= DB::table("crttrainings")
						->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
						->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
						->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
						->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
						->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
						->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
						->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
						->join('categories', 'categories.id', '=', 'crttrainings.category_id')
						->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('states', 'locations.state_id', '=', 'states.id')
                        ->join('years', 'crttrainings.year_id', '=', 'years.id')
						->select('crttrainings.id','crttrainings.training_type', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
						->whereDate('crttrainings.end_date', '<', Carbon::now())
						->where('crttrainings.department_id',$departmentid)
						->where('crttrainings.status','1')
						->where('final_office_order_user.user_id',$usercourseid)->groupBy('crttrainings.id')->get();

       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $certificat = DB::table('certificates')->where('user_id',$usercourseid)->where('course_id',$val->id)->where('status','1')->groupBy('course_id')->count();

                $chapters = DB::table('chapter_students')->where('user_id',$usercourseid)->where('course_id',$val->id)->groupBy('course_id','user_id')->where('c_status','1')->count();
                //dd($chapters);
                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
				$nestedData['name'] = $val->name;
				if($val->difficulty_id=="1"){
				$nestedData['difficulty'] = "Beginner";
				}elseif($val->difficulty_id==""){
				$nestedData['difficulty'] = "Intermediate";
				}else{
				$nestedData['difficulty'] ="Expert";
				}
                if($chapters>0){
                    
                    if($certificat=="1"){
                        $nestedData['process'] = "-";
                    }else{
                        $nestedData['process'] = "Yes";
                    }   
                    //$nestedData['process'] = "Yes";
                }else{
                    $nestedData['process'] = "-";
                } 

                if($certificat=="1"){
                    $nestedData['completed'] = "Yes";
                }else{
                    $nestedData['completed'] = "-";
                }

                if($chapters>0){
                    $nestedData['notstart'] = "-";
                }else{
                    if($certificat=="1"){
                        $nestedData['notstart'] = "-";
                    }else{
                        $nestedData['notstart'] = "Yes";
                    }
                }
                $data[] = $nestedData;
                $i++;

            }
        }
         $data2 = array();
		$j="1";
		if(!empty($training))
        {

            foreach ($training as $vals)
            {
                $nestedDatas['tsno'] = $j;
                $nestedDatas['ttitle'] = $vals->title;
				$nestedDatas['training_for'] = $vals->training_for;
				if($vals->training_type=="6"){
				$nestedDatas['training_type'] = "CRT Training";
				}elseif($vals->training_type=="3"){
				$nestedDatas['training_type'] = "Executive Briefings";
				}else{
				$nestedDatas['training_type'] = "Seminar";
				}
				
				
				$nestedDatas['tfyear'] = $vals->year;
                $nestedDatas['tduration'] = date("d-m-Y", strtotime($vals->start_date))." - ".date("d-m-Y", strtotime($vals->end_date));
                $nestedDatas['taddress'] = $vals->address;
                $nestedDatas['tstate'] = $vals->state;
				$nestedDatas['tcategories'] = $vals->name;
				$nestedDatas['tlevel'] = $vals->designation;
				if($vals->nominated==""){
				$nestedDatas['Total_Nominated'] = "0";
				}else{
				$nestedDatas['Total_Nominated'] = $vals->nominated;
				}
                $data2[] = $nestedDatas;
                $j++;

            }
        } 
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data,
					"data2"            => $data2
                    );
            
        echo json_encode($json_data);

    }
	
 public function getUserCoursesList(Request $request)
    {
         $departmentid="";
		$userdesignationid="";
		$courseid = base64_decode($request->input('id'));
		$userid = auth()->user()->id;
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('designation_id','department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
				$userdesignationid = $user[0]->designation_id;
             }
        }
		 
		$startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'name',
                            2=> 'empcode',
                            3=> 'division',
                            4=> 'functionalrole',
                            5=> 'designation',
                            6=> 'state',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       
        $courses= DB::table("certificates")
                ->join('users', 'certificates.user_id', '=', 'users.id')
                ->join('user_details', 'user_details.user_id', '=', 'users.id')
                ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                ->join('locations', 'user_details.office_id', '=', 'locations.id')

                ->where('certificates.course_id',$courseid)
                ->where('certificates.status','1')
                ->groupBy('users.id')
                ->get();

       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->first_name." ".$val->last_name;
                $nestedData['empcode'] = $val->emp_code;
                $nestedData['division'] = $val->department_name;
                $nestedData['functionalrole'] = $val->role_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['state'] = $val->office_name;
                $data[] = $nestedData;
                $i++;

            }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }
	///////////////////Total Top Performer User////////////////////////////////
    public function dashboardTopperformers(Request $request)
    {
        $departmentid="";
		if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'fullname',
                            2=> 'designation',
                            3=> 'functional_role',
                            4=>'division',
                            5=>'total_course',
                            6=>'office_name',
                            7=>'id',
			 				8=>'attendend',
                        );
		
		$userid=auth()->user()->id;
		$hog = DB::table("user_details")->where('hog_id',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		$hod = DB::table("user_details")->where('hog_id','!=',$userid)->where('hod_id',$userid)->where('default_profile','1')->count();
		
		if($hog>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hog_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->groupBy('user_details.user_id')->get();
		}elseif($hod>0){
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.hod_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		
		}else{
			$nicuser = User::join('user_details', 'users.id', '=', 'user_details.user_id')->join('locations', 'locations.id', '=', 'user_details.office_id')->where('user_details.department_id',$departmentid)->where('default_profile','1')->where('users.active', '=', 1)->select('users.first_name', 'users.last_name','users.emp_code','users.id','locations.state_id','user_details.designation_id','user_details.organisationaldept_role','user_details.organisationaldept_id','user_details.office_id')->orderBy('users.first_name', 'asc')->where(function ($query) {
    $query->where('user_details.reportingmanager_id', auth()->user()->id)->orwhere('user_details.user_id', auth()->user()->id);
})->get();
		}
		 
		$allofficeid=array();
		
		foreach($nicuser as $user){
			$alluser[]=$user->id;
			
		}
		
		$certificatuser = DB::table('certificates')
							->join('courses', 'courses.id', '=', 'certificates.course_id')->select('user_id')
							->groupBy('certificates.user_id')->where('certificates.status','1')
							->whereIn('certificates.user_id',$alluser)->where('courses.track_id',base64_decode($request->input('track_id')))
							->limit(10)->get();
		$truser_ids = array();
		foreach ($certificatuser as $val) {
			$truser_ids[]=$val->user_id;
		}
		
        $activeusers = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
							->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','department_role.role_name as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_user(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->whereIn('users.id',$truser_ids)
                            ->where('user_details.department_id',$departmentid)
                            ->groupBy('users.id');
							if(!empty($request->input('state_id'))){
                                    $totalDatauser=$activeusers->Where('state_id',base64_decode($request->input('state_id')))
                                                    ->get();
                            }if(!empty($request->input('division_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_id',base64_decode($request->input('division_id')))
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.user_id',base64_decode($request->input('user_id')))
                                                                ->get();
                                
                            }if(!empty($request->input('designation_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.designation_id',base64_decode($request->input('designation_id')))
                                                                ->get();
                                
                            }if(!empty($request->input('functionalrole_id'))){
                                    $totalDatauser=$activeusers->Where('user_details.organisationaldept_role',base64_decode($request->input('functionalrole_id')))
                                                            ->get();
                            }else{
                                $totalDatauser=$activeusers->get();
                            }
                            
		
        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        $dir = $request->input('order.0.dir'); 

       $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['id'] = base64_encode($val->id);
				if($val->ttraining==""){
				$nestedData['attendend'] = "0";
				}else{
				$nestedData['attendend'] = $val->ttraining;
				}
                $data[] = $nestedData;
                $i++;
                        }
        }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data   
                    );
            
        echo json_encode($json_data);

    }	
}