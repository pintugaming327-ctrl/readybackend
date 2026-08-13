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

class DashboardDataController extends Controller
{
    public function getLiveTrainingData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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

       
        $training = DB::table("crttrainings")
                        ->leftjoin('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
                        ->leftjoin('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
                        ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->leftjoin('states', 'locations.state_id', '=', 'states.id')
                        ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                        ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                        ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                        ->whereDate('crttrainings.start_date', '<=', $startdate)
                        ->whereDate('crttrainings.end_date', '>=', $enddate)
                        ->where('crttrainings.department_id',$departmentid)
                        ->where('crttrainings.track_id',$track_id)
                        ->where('crttrainings.status','1')->where('crttrainings.training_type','6')->groupBy('crttrainings.id')
                        ->get();
         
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
		
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        
        $currentDate = date('Y-m-d');
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $stateid=base64_decode($request->state_id);

        $track_id=base64_decode($request->input('track_id'));
        if($track_id=='2'){
        $track_id=[2,3];
        } else{
            $track_id=explode(" ",$track_id); 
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
 // DB::enableQueryLog();
        $training = DB::table("crttrainings")
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('states', 'crttrainings.state_id', '=', 'states.id')
        ->join('years', 'crttrainings.year_id', '=', 'years.id')
        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        ->join('locations','user_details.office_id','=','locations.id')
        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',1) as startdesignation"),DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',-1) as enddesignation") )
        ->whereIn('crttrainings.training_type',[6,7])
        ->where('crttrainings.training_for','PAN India')
        ->where('crttrainings.department_id',$departmentids)
        ->where('crttrainings.status','1')
        ->whereIN('crttrainings.track_id',$track_id);
        

        if(base64_decode($request->year)!="all"){
            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                        
        }
        if($request->vertical!="all"){
            $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                        
         }
        if(!empty($stateid)){
            $training=$training->where('locations.state_id',base64_decode($request->state_id));
                                                                        
        }
        else{
            $training = $training;
        }
        $training = $training->orderBy('crttrainings.start_date','DESC')->groupBy('crttrainings.id')->get();
        
     //dd(DB::getQueryLog());
        
        
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
					//  DB::enableQueryLog();
                if($val->end_date < $currentDate){          //GET PARTICIPATED ATTENDANCE
                $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join('attendances','attendances_history.attendance_id','attendances.id')
                ->join('user_details','attendances_history.user_id','user_details.user_id')
                ->join('locations','locations.id','user_details.office_id')
                ->where('attendances_history.present',1)
                ->where('attendances.training_id',$val->id);
                if(!empty($stateid)){
                    $attendance=$attendance->where('locations.state_id',$stateid); 
                }
                $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                $attendance=$attendance->count();
                
            }else{                                          //GET NOMINATED ATTENDANCE
                $attendance='NA';
            }


			$resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");
			// $startdesignation=DB::select("select designation  from designations where id in ($val->startdesignation,$val->enddesignation) order by id");
			// $designation=$startdesignation[0]->designation . ' to ' . $startdesignation[1]->designation;
		


                
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
               
                if($attendance==0 && $stateid==""){
                    $nestedData['Total_Nominated'] = "NA";
                    }else{
                    $nestedData['Total_Nominated'] = $attendance;
                    }
                $nestedData['resstate'] = $resourcecity[0]->resstate;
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
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        
        $currentDate = date('Y-m-d');
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $stateid=base64_decode($request->state_id);

        $track_id=base64_decode($request->input('track_id'));
        if($track_id=='2'){
        $track_id=[2,3];
        } else{
            $track_id=explode(" ",$track_id); 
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
 // DB::enableQueryLog();
        $training = DB::table("crttrainings")
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('states', 'crttrainings.state_id', '=', 'states.id')
        ->join('years', 'crttrainings.year_id', '=', 'years.id')
        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        ->join('locations','user_details.office_id','=','locations.id')
        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',1) as startdesignation"),DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',-1) as enddesignation") )
        ->whereIn('crttrainings.training_type',[6,7])
        ->wheredate('crttrainings.end_date', '<', $currentDate)
        ->where('crttrainings.training_for','PAN India')
        ->where('crttrainings.department_id',$departmentids)
        ->where('crttrainings.status','1')
        ->whereIN('crttrainings.track_id',$track_id);
        

        if(base64_decode($request->year)!="all"){
            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                        
        }
        if($request->vertical!="all"){
            $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                        
         }
        if(!empty($stateid)){
            $training=$training->where('locations.state_id',base64_decode($request->state_id));
                                                                        
        }
        else{
            $training = $training;
        }
        $training = $training->orderBy('crttrainings.start_date','DESC')->groupBy('crttrainings.id')->get();
        
     //dd(DB::getQueryLog());
        
        
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
					//  DB::enableQueryLog();
                if($val->end_date < $currentDate){          //GET PARTICIPATED ATTENDANCE
                $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join('attendances','attendances_history.attendance_id','attendances.id')
                ->join('user_details','attendances_history.user_id','user_details.user_id')
                ->join('locations','locations.id','user_details.office_id')
                ->where('attendances_history.present',1)
                ->where('attendances.training_id',$val->id);
                if(!empty($stateid)){
                    $attendance=$attendance->where('locations.state_id',$stateid); 
                }
                $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                $attendance=$attendance->count();
                
            }else{                                          //GET NOMINATED ATTENDANCE
                $attendance='NA';
            }


			$resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");
			// $startdesignation=DB::select("select designation  from designations where id in ($val->startdesignation,$val->enddesignation) order by id");
			// $designation=$startdesignation[0]->designation . ' to ' . $startdesignation[1]->designation;
		


                
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
               
                if($attendance==0 ){
                    $nestedData['Total_Nominated'] = "NA";
                    }else{
                    $nestedData['Total_Nominated'] = $attendance;
                    }
                $nestedData['resstate'] = $resourcecity[0]->resstate;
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
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        
        $currentDate = date('Y-m-d');
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $stateid=base64_decode($request->state_id);

        $track_id=base64_decode($request->input('track_id'));
        if($track_id=='2'){
        $track_id=[2,3];
        } else{
            $track_id=explode(" ",$track_id); 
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
 // DB::enableQueryLog();
        $training = DB::table("crttrainings")
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('states', 'crttrainings.state_id', '=', 'states.id')
        ->join('years', 'crttrainings.year_id', '=', 'years.id')
        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        ->join('locations','user_details.office_id','=','locations.id')
        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',1) as startdesignation"),DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',-1) as enddesignation") )
        ->whereIn('crttrainings.training_type',[6,7])
        ->whereDate('crttrainings.start_date', '>', $currentDate)
        ->where('crttrainings.training_for','PAN India')
        ->where('crttrainings.department_id',$departmentids)
        ->where('crttrainings.status','1')
        ->whereIN('crttrainings.track_id',$track_id);
        

        if(base64_decode($request->year)!="all"){
            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                        
        }
        if($request->vertical!="all"){
            $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                        
         }
        if(!empty($stateid)){
            $training=$training->where('locations.state_id',base64_decode($request->state_id));
                                                                        
        }
        else{
            $training = $training;
        }
        $training = $training->orderBy('crttrainings.start_date','DESC')->groupBy('crttrainings.id')->get();
        
     //dd(DB::getQueryLog());
        
        
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
					//  DB::enableQueryLog();
                if($val->end_date < $currentDate){          //GET PARTICIPATED ATTENDANCE
                $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join('attendances','attendances_history.attendance_id','attendances.id')
                ->join('user_details','attendances_history.user_id','user_details.user_id')
                ->join('locations','locations.id','user_details.office_id')
                ->where('attendances_history.present',1)
                ->where('attendances.training_id',$val->id);
                if(!empty($stateid)){
                    $attendance=$attendance->where('locations.state_id',$stateid); 
                }
                $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                $attendance=$attendance->count();
                
            }else{                                          
                $attendance='NA';
            }


			$resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");
		


                
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
               
                if($attendance==0){
                    $nestedData['Total_Nominated'] = "NA";
                    }else{
                    $nestedData['Total_Nominated'] = $attendance;
                    }
                $nestedData['resstate'] = $resourcecity[0]->resstate;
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
		
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        
        $currentDate = date('Y-m-d');
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $stateid=base64_decode($request->state_id);

        $track_id=base64_decode($request->input('track_id'));
        if($track_id=='2'){
        $track_id=[2,3];
        } else{
            $track_id=explode(" ",$track_id); 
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
 // DB::enableQueryLog();
        $training = DB::table("crttrainings")
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('states', 'crttrainings.state_id', '=', 'states.id')
        ->join('years', 'crttrainings.year_id', '=', 'years.id')
        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        ->join('locations','user_details.office_id','=','locations.id')
        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',1) as startdesignation"),DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',-1) as enddesignation") )
        ->whereIn('crttrainings.training_type',[6,7])
        ->where('crttrainings.mode_of_training','1')
        ->where('crttrainings.training_for','PAN India')
        ->where('crttrainings.department_id',$departmentids)
        ->where('crttrainings.status','1')
        ->whereIN('crttrainings.track_id',$track_id);
        

        if(base64_decode($request->year)!="all"){
            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                        
        }
        if($request->vertical!="all"){
            $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                        
         }
        if(!empty($stateid)){
            $training=$training->where('locations.state_id',base64_decode($request->state_id));
                                                                        
        }
        else{
            $training = $training;
        }
        $training = $training->orderBy('crttrainings.start_date','DESC')->groupBy('crttrainings.id')->get();
        
     //dd(DB::getQueryLog());
        
        
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
					//  DB::enableQueryLog();
                if($val->end_date < $currentDate){          //GET PARTICIPATED ATTENDANCE
                $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join('attendances','attendances_history.attendance_id','attendances.id')
                ->join('user_details','attendances_history.user_id','user_details.user_id')
                ->join('locations','locations.id','user_details.office_id')
                ->where('attendances_history.present',1)
                ->where('attendances.training_id',$val->id);
                if(!empty($stateid)){
                    $attendance=$attendance->where('locations.state_id',$stateid); 
                }
                $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                $attendance=$attendance->count();
                
            }else{                                          //GET NOMINATED ATTENDANCE
                $attendance='NA';
            }


			$resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
               
                if($attendance==0 ){
                    $nestedData['Total_Nominated'] = "NA";
                    }else{
                    $nestedData['Total_Nominated'] = $attendance;
                    }
                $nestedData['resstate'] = $resourcecity[0]->resstate;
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
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        
        $currentDate = date('Y-m-d');
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $stateid=base64_decode($request->state_id);

        $track_id=base64_decode($request->input('track_id'));
        if($track_id=='2'){
        $track_id=[2,3];
        } else{
            $track_id=explode(" ",$track_id); 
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
 // DB::enableQueryLog();
        $training = DB::table("crttrainings")
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('states', 'crttrainings.state_id', '=', 'states.id')
        ->join('years', 'crttrainings.year_id', '=', 'years.id')
        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        ->join('locations','user_details.office_id','=','locations.id')
        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',1) as startdesignation"),DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',-1) as enddesignation") )
        ->whereIn('crttrainings.training_type',[6,7])
        ->where('crttrainings.mode_of_training','0')
        ->where('crttrainings.training_for','PAN India')
        ->where('crttrainings.department_id',$departmentids)
        ->where('crttrainings.status','1')
        ->whereIN('crttrainings.track_id',$track_id);
        

        if(base64_decode($request->year)!="all"){
            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                        
        }
        if($request->vertical!="all"){
            $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                        
         }
        if(!empty($stateid)){
            $training=$training->where('locations.state_id',base64_decode($request->state_id));
                                                                        
        }
        else{
            $training = $training;
        }
        $training = $training->orderBy('crttrainings.start_date','DESC')->groupBy('crttrainings.id')->get();
        
     //dd(DB::getQueryLog());
        
        
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
					//  DB::enableQueryLog();
                if($val->end_date < $currentDate){          //GET PARTICIPATED ATTENDANCE
                $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join('attendances','attendances_history.attendance_id','attendances.id')
                ->join('user_details','attendances_history.user_id','user_details.user_id')
                ->join('locations','locations.id','user_details.office_id')
                ->where('attendances_history.present',1)
                ->where('attendances.training_id',$val->id);
                if(!empty($stateid)){
                    $attendance=$attendance->where('locations.state_id',$stateid); 
                }
                $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                $attendance=$attendance->count();
                
            }else{                                         
                $attendance='NA';
            }


			$resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
               
                if($attendance==0 && $stateid==""){
                    $nestedData['Total_Nominated'] = "NA";
                    }else{
                    $nestedData['Total_Nominated'] = $attendance;
                    }
                $nestedData['resstate'] = $resourcecity[0]->resstate;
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


    public function getLiveTrainingDataHQ(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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

       
        $training = DB::table("crttrainings")
                        ->leftjoin('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
                        ->leftjoin('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
                        ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->leftjoin('states', 'locations.state_id', '=', 'states.id')
                        ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                        ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                        ->select('crttrainings.id', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                        ->whereDate('crttrainings.start_date', '<=', $startdate)
                        ->whereDate('crttrainings.end_date', '>=', $enddate)
                        ->where('crttrainings.department_id',$departmentid)
                        ->where('crttrainings.track_id',$track_id)
                        ->where('crttrainings.status','1')->where('crttrainings.training_type','6')->groupBy('crttrainings.id')
                        ->get();
         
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
    
    public function getTotalTrainingDataHQ(Request $request)
    {

    

        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        $currentDate = date('Y-m-d');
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
 
        $training = DB::table("crttrainings")
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('states', 'crttrainings.state_id', '=', 'states.id')
        ->join('years', 'crttrainings.year_id', '=', 'years.id')
        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
        ->where('crttrainings.training_type','6')
        ->where('crttrainings.training_for','Head Quarter')
        ->where('crttrainings.department_id',$departmentids)
        ->where('crttrainings.status','1')
        ->where('crttrainings.track_id',$track_id)
        ->orderBy('crttrainings.start_date','DESC')
        ->groupBy('crttrainings.id');

        if(base64_decode($request->year)!="all"){
            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                        
        }
        if($request->vertical!="all"){
            $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                        
        }
        else{
            $training = $training;
        }
        $training = $training->get();


        
        
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   

                if($val->end_date < $currentDate){          //GET PARTICIPATED ATTENDANCE
                    $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                    ->join('attendances','attendances_history.attendance_id','attendances.id')
                    ->join('user_details','attendances_history.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('attendances_history.present',1)
                    ->where('attendances.training_id',$val->id)
                    ->where('locations.state_id',44); 
                    
                    $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                    $attendance=$attendance->count();
                    
                }else{                                          //GET NOMINATED ATTENDANCE
                    $attendance = DB::table('tab_training_status')
                    ->select(DB::raw('DISTINCT tab_training_status.user_id as total' ))
                    ->join('user_details','tab_training_status.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('tab_training_status.status',1)
                    ->where('tab_training_status.crt_id',$val->id)
                    ->where('locations.state_id',44); 
                    
                    $attendance=$attendance ->groupBy('tab_training_status.user_id')->get();
                    $attendance=$attendance->count();
                }
         
                $resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");

                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
           
                if($attendance==0 && $stateid==""){
                $nestedData['Total_Nominated'] = "NA";
                }else{
                $nestedData['Total_Nominated'] = $attendance;
                }
                $nestedData['resstate'] = $resourcecity[0]->resstate;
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

    public function getCompletedTrainingDataHQ(Request $request)
    {
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $currentDate = date('Y-m-d');
 

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }
        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }
        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }
        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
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
        //DB::enableQueryLog();
        $training = DB::table("crttrainings")
                        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('states', 'crttrainings.state_id', '=', 'states.id')
                        ->join('years', 'crttrainings.year_id', '=', 'years.id')
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
                       // ->wheredate('crttrainings.end_date', '<', $enddate)
                        ->wheredate('crttrainings.end_date', '<', $currentDate)
                        ->where('crttrainings.training_type','6')
                        ->where('crttrainings.training_for','Head Quarter')
                        ->where('crttrainings.department_id',$departmentids)
                        ->where('crttrainings.status','1')
                        ->where('crttrainings.track_id',$track_id)
                        ->orderBy('crttrainings.start_date','DESC')
                        ->groupBy('crttrainings.id');

                        if(base64_decode($request->year)!="all"){
                            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                                        
                        }
                        if($request->vertical!="all"){
                            $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                                        
                        }
                        // if(base64_decode($request->state_id)!="" || base64_decode($request->state_id)!='all' ){
                        //     $training=$training->Where('states.id',base64_decode($request->state_id));
                                                                                        
                        // }
                        
                        
                        
                        else{
                            $training = $training;
                        }
                        $training = $training->get();



        //dd(DB::getQueryLog());
        
        
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
                $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join('attendances','attendances_history.attendance_id','attendances.id')
                ->join('user_details','attendances_history.user_id','user_details.user_id')
                ->join('locations','locations.id','user_details.office_id')
                ->where('attendances_history.present',1)
                ->where('attendances.training_id',$val->id);
                // if(!empty($stateid)){
                //     $attendance=$attendance->where('locations.state_id',$stateid); 
                // }
                $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                $attendance=$attendance->count();
         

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
                if($attendance==0){
                $nestedData['Total_Nominated'] = "NA";
                }else{
                $nestedData['Total_Nominated'] = $attendance;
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


    public function getUpcomingTrainingDataHQ(Request $request)
    {
         $departmentid="";
         $currentDate = date('Y-m-d');
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                            ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
                            ->whereDate('crttrainings.start_date', '>', $currentDate)
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.training_for','Head Quarter')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
                            ->groupBy('crt_designations.crt_id')->get();

        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $datas = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
                $attendance = DB::table('tab_training_status')
                ->select(DB::raw('DISTINCT tab_training_status.user_id as total' ))
                ->join('user_details','tab_training_status.user_id','user_details.user_id')
                ->join('locations','locations.id','user_details.office_id')
                ->where('tab_training_status.status',1)
                ->where('locations.state_id',44) 
                ->where('tab_training_status.crt_id',$val->id);
                // if(!empty($stateid)){
                //     $attendance=$attendance->where('locations.state_id',$stateid); 
                // }
                $attendance=$attendance ->groupBy('tab_training_status.user_id')->get();
                $attendance=$attendance->count();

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
                if($attendance==0){
                    $nestedDatas['Total_Nominated'] = "NA";
                }else{
                    $nestedDatas['Total_Nominated'] = $attendance;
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

    public function getOnlineTrainingDataHQ(Request $request)
    {
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }
        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }
        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }
        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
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
        $training = DB::table("crttrainings")
                        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('states', 'crttrainings.state_id', '=', 'states.id')
                        ->join('years', 'crttrainings.year_id', '=', 'years.id')
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
                        ->where('crttrainings.training_type','6')
                        ->where('crttrainings.training_for','Head Quarter')                       
                        ->where('crttrainings.mode_of_training','1')
                        ->where('crttrainings.department_id',$departmentids)
                        ->where('crttrainings.status','1')
                        ->where('crttrainings.track_id',$track_id)
                        ->orderBy('crttrainings.start_date','DESC')
                        ->groupBy('crttrainings.id');
                        //DB::raw("get_attendance_training(crttrainings.id) as nominated"),
                        if(base64_decode($request->year)!="all"){
                            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                                        
                        }
                        if($request->vertical!="all"){
                            $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                                        
                        }
                        // if(base64_decode($request->state_id)!="" || base64_decode($request->state_id)!='all' ){
                        //     $training=$training->Where('states.id',base64_decode($request->state_id));
                                                                                        
                        // }
                        
                        
                        
                        else{
                            $training = $training;
                        }
                        $training = $training->get();  
        
        
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {

                if($val->end_date < $currentDate){          //GET PARTICIPATED ATTENDANCE
                    $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                    ->join('attendances','attendances_history.attendance_id','attendances.id')
                    ->join('user_details','attendances_history.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('attendances_history.present',1)
                    ->where('attendances.training_id',$val->id)
                    ->where('locations.state_id',44); 
                    
                    $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                    $attendance=$attendance->count();
                    
                }else{                                          //GET NOMINATED ATTENDANCE
                    $attendance = DB::table('tab_training_status')
                    ->select(DB::raw('DISTINCT tab_training_status.user_id as total' ))
                    ->join('user_details','tab_training_status.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('tab_training_status.status',1)
                    ->where('tab_training_status.crt_id',$val->id)
                    ->where('locations.state_id',44); 
                    
                    $attendance=$attendance ->groupBy('tab_training_status.user_id')->get();
                    $attendance=$attendance->count();
                }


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
                if($attendance ==0){
                $nestedData['Total_Nominated'] = "NA";
                }else{
                $nestedData['Total_Nominated'] = $attendance;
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

    public function getClassroomTrainingDataHQ(Request $request)
    {
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        $currentDate = date('Y-m-d');

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=base64_decode($request->input('functionalrole_id'));
        }else{
            $functionalroleid="0";
        }
        if(!empty($request->input('division_id'))){
            $divisionid=base64_decode($request->input('division_id'));
        }else{
            $divisionid="0";
        }
        if(!empty($request->input('state_id'))){
            $stateid=base64_decode($request->input('state_id'));
        }else{
            $stateid="0";
        }
        if(!empty($request->input('designation_id'))){
            $designationid=base64_decode($request->input('designation_id'));
        }else{
            $designationid="0";
        }
        if(!empty($request->input('user_id'))){
            $userid=base64_decode($request->input('user_id'));
        }else{
            $userid="0";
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
        $training = DB::table("crttrainings")
                        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                        ->join('states', 'crttrainings.state_id', '=', 'states.id')
                        ->join('years', 'crttrainings.year_id', '=', 'years.id')
                        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
                        ->where('crttrainings.training_type','6')
                        ->where('crttrainings.mode_of_training','0')
                        ->where('crttrainings.training_for','Head Quarter')                        
                        ->where('crttrainings.department_id',$departmentids)
                        ->where('crttrainings.status','1')
                        ->where('crttrainings.track_id',$track_id)
                        ->orderBy('crttrainings.start_date','DESC')
                        ->groupBy('crttrainings.id');
                        if(base64_decode($request->year)!="all"){
                            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                                        
                        }
                        if($request->vertical!="all"){
                            $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                                        
                        }
                        // if(base64_decode($request->state_id)!="" || base64_decode($request->state_id)!='all' ){
                        //     $training=$training->Where('states.id',base64_decode($request->state_id));
                                                                                        
                        // }
                        
                        
                        
                        else{
                            $training = $training;
                        }
                        $training = $training->get();
        
        
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   

                
                if($val->end_date < $currentDate){          //GET PARTICIPATED ATTENDANCE
                    $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                    ->join('attendances','attendances_history.attendance_id','attendances.id')
                    ->join('user_details','attendances_history.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('attendances_history.present',1)
                    ->where('attendances.training_id',$val->id)
                    ->where('locations.state_id',44); 
                    
                    $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                    $attendance=$attendance->count();
                    
                }else{                                          //GET NOMINATED ATTENDANCE
                    $attendance = DB::table('tab_training_status')
                    ->select(DB::raw('DISTINCT tab_training_status.user_id as total' ))
                    ->join('user_details','tab_training_status.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('tab_training_status.status',1)
                    ->where('tab_training_status.crt_id',$val->id)
                    ->where('locations.state_id',44); 
                    
                    $attendance=$attendance ->groupBy('tab_training_status.user_id')->get();
                    $attendance=$attendance->count();
                }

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

    



//////////////////////////////////////////// STATE TRAININGS /////////////////////////////////////////








    public function getLiveTrainingStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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

        $totalData = "5";
        $totalFiltered = $totalData;
        
  
        $training = DB::table("crttrainings")
                ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->whereDate('crttrainings.start_date', '<=', $startdate)
                ->whereDate('crttrainings.end_date', '>=', $enddate)
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','6')
                ->where('crttrainings.status','1')
                ->where('crttrainings.track_id',$track_id)
                ->where('locations.parent_office_id', '!=' , 0)
                ->groupBy('crt_designations.crt_id')->get();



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

    public function getTotalTrainingStateData(Request $request)
    {
        $departmentids="";

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentids = $user[0]->department_id;
                
            }
        }
        $currentDate = date('Y-m-d');
        $stateid=base64_decode($request->state_id);
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

       
        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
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
  
        $training=DB::table("crttrainings")
                            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                            ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                            ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                            ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id',  'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
                            
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.department_id',$departmentids)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
                            ->where('locations.parent_office_id', '!=' , 0)
                            ->groupBy('crt_designations.crt_id');
                            if(base64_decode($request->year)!="all"){
                                $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                                            
                            }
                            if($request->vertical!="all"){
                                $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                                            
                            }
                           else{
               $training=$training;
               }
               $training=$training->get();
            
                
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
                
                if($val->end_date < $currentDate){          //GET PARTICIPATED ATTENDANCE
                    $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                    ->join('attendances','attendances_history.attendance_id','attendances.id')
                    ->join('user_details','attendances_history.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('attendances_history.present',1)
                    ->where('attendances.training_id',$val->id);
                    if(!empty($stateid)){
                        $attendance=$attendance->where('locations.state_id',$stateid); 
                    }
                    $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                    $attendance=$attendance->count();
                    
                }else{                                          //GET NOMINATED ATTENDANCE
                    $attendance = DB::table('tab_training_status')
                    ->select(DB::raw('DISTINCT tab_training_status.user_id as total' ))
                    ->join('user_details','tab_training_status.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('tab_training_status.status',1)
                    ->where('tab_training_status.crt_id',$val->id);
                    if(!empty($stateid)){
                        $attendance=$attendance->where('locations.state_id',$stateid); 
                    }
                    $attendance=$attendance ->groupBy('tab_training_status.user_id')->get();
                    $attendance=$attendance->count();
                }
                $resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");


                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] =$val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($attendance==0 && $stateid==""){
                    $nestedData['Total_Nominated'] = "NA";
                    }else{
                    $nestedData['Total_Nominated'] = $attendance;
                    }
                    $nestedData['resstate'] = $resourcecity[0]->resstate;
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

    public function getCompletedTrainingStateData(Request $request)
    {
        $departmentids="";

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentids = $user[0]->department_id;
                
            }
        }


        $startdate=$request->input('startdate');
        $enddate=date('Y-m-d');
        
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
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
  
        $training=DB::table("crttrainings")
                            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                            ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                            ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                            ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
                            ->wheredate('crttrainings.end_date', '<', $enddate)
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.department_id',$departmentids)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
                            ->where('locations.parent_office_id', '!=' , 0)
                            ->groupBy('crt_designations.crt_id');
                            if(base64_decode($request->year)!="all"){
                                $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                                            
                            }
                            if($request->vertical!="all"){
                                $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                                            
                            }
                    else{
               $training=$training;
               }
               $training=$training->get();
                           
            
                
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {

                $resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");
                
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] =$val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($val->nominated==""){
                $nestedData['Total_Nominated'] = "NA";
                }else{
                $nestedData['Total_Nominated'] = $val->nominated;
                }
                $nestedData['resstate'] = $resourcecity[0]->resstate;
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


    public function getUpcomingTrainingStateData(Request $request)
    {
         $departmentid="";

        $startdate=date('Y-m-d');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
        $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                            ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                            ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                            ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
                            ->whereDate('crttrainings.start_date', '>', $startdate)
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.department_id',$departmentid)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
                            ->where('locations.parent_office_id', '!=' , 0)
                            ->groupBy('crt_designations.crt_id');
                            if(base64_decode($request->year)!="all"){
                                $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                                            
                            }
                            if($request->vertical!="all"){
                                $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                                            
                            }
                    else{
               $training=$training;
               }
               $training=$training->get();
                            
                           // dd($training);

        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $datas = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   


                $attendance = DB::table('tab_training_status')
                ->select(DB::raw('DISTINCT tab_training_status.user_id as total' ))
                ->join('user_details','tab_training_status.user_id','user_details.user_id')
                ->join('locations','locations.id','user_details.office_id')
                ->where('tab_training_status.status',1)
                ->where('tab_training_status.crt_id',$val->id);
                if(!empty($stateid)){
                    $attendance=$attendance->where('locations.state_id',$stateid); 
                }
                $attendance=$attendance ->groupBy('tab_training_status.user_id')->get();
                $attendance=$attendance->count();

                $resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");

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
                if($attendance==0 && $stateid==""){
                    $nestedDatas['Total_Nominated'] = "NA";
                }else{
                    $nestedDatas['Total_Nominated'] = $attendance;
                }
                $nestedDatas['resstate'] = $resourcecity[0]->resstate;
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

    public function getOnlineTrainingStateData(Request $request)
    {
        $departmentids="";

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentids = $user[0]->department_id;
                
            }
        }
        $currentDate = date('Y-m-d');

        $stateid=base64_decode($request->state_id);
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

      

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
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
  
        $training=DB::table("crttrainings")
                            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                            ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                            ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                            ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
                            ->where('crttrainings.mode_of_training','1')
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.department_id',$departmentids)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
                            ->where('locations.parent_office_id', '!=' , 0)
                            ->groupBy('crt_designations.crt_id');
                            if(base64_decode($request->year)!="all"){
                                $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                                            
                            }
                            if($request->vertical!="all"){
                                $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                                            
                            }
                    else{
               $training=$training;
               }
               $training=$training->get();
                           
            
                
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
                if($val->end_date < $currentDate){          //GET PARTICIPATED ATTENDANCE
                    $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                    ->join('attendances','attendances_history.attendance_id','attendances.id')
                    ->join('user_details','attendances_history.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('attendances_history.present',1)
                    ->where('attendances.training_id',$val->id);
                    if(!empty($stateid)){
                        $attendance=$attendance->where('locations.state_id',$stateid); 
                    }
                    $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                    $attendance=$attendance->count();
                    
                }else{                                          //GET NOMINATED ATTENDANCE
                    $attendance = DB::table('tab_training_status')
                    ->select(DB::raw('DISTINCT tab_training_status.user_id as total' ))
                    ->join('user_details','tab_training_status.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('tab_training_status.status',1)
                    ->where('tab_training_status.crt_id',$val->id);
                    if(!empty($stateid)){
                        $attendance=$attendance->where('locations.state_id',$stateid); 
                    }
                    $attendance=$attendance ->groupBy('tab_training_status.user_id')->get();
                    $attendance=$attendance->count();
                }


                $resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");


                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] =$val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($attendance==0 && $stateid==""){
                    $nestedData['Total_Nominated'] = "NA";
                    }else{
                    $nestedData['Total_Nominated'] = $attendance;
                    }
                    $nestedData['resstate'] = $resourcecity[0]->resstate;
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

    public function getClassroomTrainingStateData(Request $request)
    {
        $departmentids="";

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentids = $user[0]->department_id;
                
            }
        }

        $currentDate = date('Y-m-d');
        $stateid = $request->state_id;
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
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
  
        $training=DB::table("crttrainings")
                            ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                            ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                            ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                            ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                            ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                            ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                            ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                            ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                            ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                            ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
                            ->where('crttrainings.mode_of_training','0')
                            ->where('crttrainings.training_type','6')
                            ->where('crttrainings.department_id',$departmentids)
                            ->where('crttrainings.status','1')
                            ->where('crttrainings.track_id',$track_id)
                            ->where('locations.parent_office_id', '!=' , 0)
                            ->groupBy('crt_designations.crt_id');
                            if(base64_decode($request->year)!="all"){
                                $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                                            
                            }
                            if($request->vertical!="all"){
                                $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                                            
                            }
                    else{
               $training=$training;
               }
               $training=$training->get();
                           
            
                
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {       
                if($val->end_date < $currentDate){          //GET PARTICIPATED ATTENDANCE
                    $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                    ->join('attendances','attendances_history.attendance_id','attendances.id')
                    ->join('user_details','attendances_history.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('attendances_history.present',1)
                    ->where('attendances.training_id',$val->id);
                    if(!empty($stateid)){
                        $attendance=$attendance->where('locations.state_id',$stateid); 
                    }
                    $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                    $attendance=$attendance->count();
                    
                }else{                                          //GET NOMINATED ATTENDANCE
                    $attendance = DB::table('tab_training_status')
                    ->select(DB::raw('DISTINCT tab_training_status.user_id as total' ))
                    ->join('user_details','tab_training_status.user_id','user_details.user_id')
                    ->join('locations','locations.id','user_details.office_id')
                    ->where('tab_training_status.status',1)
                    ->where('tab_training_status.crt_id',$val->id);
                    if(!empty($stateid)){
                        $attendance=$attendance->where('locations.state_id',$stateid); 
                    }
                    $attendance=$attendance ->groupBy('tab_training_status.user_id')->get();
                    $attendance=$attendance->count();
                }

                $resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");

                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] =$val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['level'] = $val->designation;
                if($attendance==0 && $stateid==""){
                    $nestedData['Total_Nominated'] = "NA";
                    }else{
                    $nestedData['Total_Nominated'] = $attendance;
                    }
                $nestedData['resstate'] = $resourcecity[0]->resstate;    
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
    
    ////////////////////////////////Seminars/////////////////////////////////////////////

    public function getLiveSeminarData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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


  
        $training=DB::table("crttrainings")
                ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year'  , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                ->whereDate('crttrainings.start_date', '<=', $startdate)
                ->whereDate('crttrainings.end_date', '>=', $enddate)
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','5')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                ->groupBy('crt_designations.crt_id')->get();

            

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

        ////////////////////////////////Seminars By State/////////////////////////////////////////////

    public function getLiveSeminarStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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


  
        $training=DB::table("crttrainings")
                ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->whereDate('crttrainings.start_date', '<=', $startdate)
                ->whereDate('crttrainings.end_date', '>=', $enddate)
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','5')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                                ->where('locations.parent_office_id', '!=' , 0)
                ->groupBy('crt_designations.crt_id')->get();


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


     public function getCompletedSeminarData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                 
                 $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                    ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                    ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                    ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                    ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                    ->whereDate('crttrainings.end_date', '<', $enddate)
                    ->where('crttrainings.department_id',$departmentid)
                    ->where('crttrainings.training_type','5')
                    ->where('crttrainings.status','1')
                                        ->where('crttrainings.track_id',$track_id)
                    ->groupBy('crt_designations.crt_id')->get();

            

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
    //Completed seminar list By state
    public function getTotalSeminarStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                 
                 $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                    ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                    ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                    ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                    ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                    ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                    ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year'  , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                    ->where('crttrainings.department_id',$departmentid)
                    ->where('crttrainings.training_type','5')
                    ->where('crttrainings.status','1')
                    ->where('crttrainings.track_id',$track_id)
                    ->where('locations.parent_office_id', '!=' , 0)
                    ->groupBy('crt_designations.crt_id')->get();

            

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

    public function getOnlineSeminarStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                 
                 $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                    ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                    ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                    ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                    ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                    ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                    ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year'  , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                    ->where('crttrainings.department_id',$departmentid)
                    ->where('crttrainings.training_type','5')
                    ->where('crttrainings.mode_of_training','1')
                    ->where('crttrainings.status','1')
                    ->where('crttrainings.track_id',$track_id)
                    ->where('locations.parent_office_id', '!=' , 0)
                    ->groupBy('crt_designations.crt_id')->get();

            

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

    public function getClassroomSeminarStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                 
                 $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                    ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                    ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                    ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                    ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                    ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                    ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year'  , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                    ->where('crttrainings.department_id',$departmentid)
                    ->where('crttrainings.training_type','5')
                    ->where('crttrainings.mode_of_training','0')
                    ->where('crttrainings.status','1')
                    ->where('crttrainings.track_id',$track_id)
                    ->where('locations.parent_office_id', '!=' , 0)
                    ->groupBy('crt_designations.crt_id')->get();

            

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

    public function getCompletedSeminarStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                 
                 $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                    ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                    ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                    ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                    ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                    ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                    ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                    ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                    ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year'  , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                    ->whereDate('crttrainings.end_date', '<', $enddate)
                    ->where('crttrainings.department_id',$departmentid)
                    ->where('crttrainings.training_type','5')
                    ->where('crttrainings.status','1')
                    ->where('crttrainings.track_id',$track_id)
                    ->where('locations.parent_office_id', '!=' , 0)
                    ->groupBy('crt_designations.crt_id')->get();

            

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

    public function getTotalSeminarData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year'  , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','5')
                ->where('crttrainings.status','1')
                ->where('crttrainings.track_id',$track_id)
                ->groupBy('crt_designations.crt_id')->get();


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

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year'  , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                ->whereDate('crttrainings.start_date', '>', $startdate)
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','5')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                ->groupBy('crt_designations.crt_id')->get();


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
    
    //Upcoming Seminar list By State
    public function getUpcomingSeminarStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->leftjoin('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                ->leftjoin('locations','crt_nomination_office.office_id','=','locations.id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year'  , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                ->whereDate('crttrainings.start_date', '>', $startdate)
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','5')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                                ->where('locations.parent_office_id', '!=' , 0)
                ->groupBy('crt_designations.crt_id')->get();

           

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

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year'  , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','5')
                ->where('crttrainings.mode_of_training','1')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                ->groupBy('crt_designations.crt_id')->get();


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

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->leftjoin('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->leftjoin('states', 'crttrainings.state_id', '=', 'states.id')
                ->leftjoin('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->leftjoin('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year'  , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation'))
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','5')
                ->where('crttrainings.mode_of_training','0')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                ->groupBy('crt_designations.crt_id')->get();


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


    /////////////////////////////////Breifing///////////////////////////////////////////////

    public function getLiveBriefingData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                
                $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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

        
  
        $training =DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->whereDate('crttrainings.start_date', '<=', $startdate)
                ->whereDate('crttrainings.end_date', '>=', $enddate)
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                ->groupBy('crt_designations.crt_id')->get();

            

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

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','years.year','crttrainings.start_date','crttrainings.end_date' , 'categories.name', DB::raw("get_training_user_count_by_training(crttrainings.id) as nominated"),DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                ->groupBy('crt_designations.crt_id')->get();

            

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

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','years.year','crttrainings.start_date','crttrainings.end_date' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->whereDate('crttrainings.end_date', '<', $enddate)
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                ->groupBy('crt_designations.crt_id')->get();

            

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

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->whereDate('crttrainings.start_date', '>', $startdate)
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                ->groupBy('crt_designations.crt_id')->get();

           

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

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','years.year','crttrainings.start_date','crttrainings.end_date' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.mode_of_training','1')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                ->groupBy('crt_designations.crt_id')->get();

            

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

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
         
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','years.year','crttrainings.start_date','crttrainings.end_date' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.mode_of_training','0')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                ->groupBy('crt_designations.crt_id')->get();

            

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
        
        
        /////////////////////////////////Breifing List By Sate///////////////////////////////////////////////

    public function getLiveBriefingStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                
                $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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

        
  
        $training =DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->whereDate('crttrainings.start_date', '<=', $startdate)
                ->whereDate('crttrainings.end_date', '>=', $enddate)
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.status','1')
                                ->where('crttrainings.track_id',$track_id)
                                ->where('locations.parent_office_id', '!=' , 0)
                ->groupBy('crt_designations.crt_id')->get();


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

    public function getTotalBriefingStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','years.year','crttrainings.start_date','crttrainings.end_date' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.status','1')
                ->where('crttrainings.track_id',$track_id)
                ->where('locations.parent_office_id', '!=' , 0)
                ->groupBy('crt_designations.crt_id')->get();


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

    public function getCompletedBriefingStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','years.year','crttrainings.start_date','crttrainings.end_date' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->whereDate('crttrainings.end_date', '<', $enddate)
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.status','1')
                ->where('crttrainings.track_id',$track_id)
                ->where('locations.parent_office_id', '!=' , 0)
                ->groupBy('crt_designations.crt_id')->get();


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


    public function getUpcomingBriefingStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->whereDate('crttrainings.start_date', '>', $startdate)
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.status','1')
                ->where('crttrainings.track_id',$track_id)
                ->where('locations.parent_office_id', '!=' , 0)
                ->groupBy('crt_designations.crt_id')->get();

           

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

    public function getOnlineBriefingStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','years.year','crttrainings.start_date','crttrainings.end_date' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.mode_of_training','1')
                ->where('crttrainings.status','1')
                ->where('crttrainings.track_id',$track_id)
                ->where('locations.parent_office_id', '!=' , 0)
                ->groupBy('crt_designations.crt_id')->get();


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

    public function getClassroomBriefingStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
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
  
        $training=DB::table("crttrainings")
                ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                ->join('states', 'crttrainings.state_id', '=', 'states.id')
                ->join('years', 'crttrainings.year_id', '=', 'years.id')
                ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
                ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
                ->join('crt_nomination_office','crt_nomination_office.crt_id','=','crttrainings.id')
                ->join('locations','crt_nomination_office.office_id','=','locations.id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','years.year','crttrainings.start_date','crttrainings.end_date' , 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
                ->where('crttrainings.department_id',$departmentid)
                ->where('crttrainings.training_type','3')
                ->where('crttrainings.mode_of_training','0')
                ->where('crttrainings.status','1')
                ->where('crttrainings.track_id',$track_id)
                ->where('locations.parent_office_id', '!=' , 0)
                ->groupBy('crt_designations.crt_id')->get();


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
        //------------------ The Request will bring 3 values years, track ID and type , if type is 3 run function for state, if type is 1 run function fo pan India 
        if($request->type==1){  //---------------------- CHange This function for Pan India
            $departmentid="";
            $startdate=$request->input('startdate');
            $enddate=$request->input('enddate');

            $state_id=base64_decode($request->input('stateid'));
        
            $track_id=base64_decode($request->input('track_id'));
            if(isset(auth()->user()->id)){
                $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
                if(count($user) > 0){
                    
                    $departmentid = $user[0]->department_id;
                    
                }
            }
            $columns = array( 
                                0 =>'sno', 
                                1 =>'category_name',
                                2=> 'total_courses',
                                3=> 'participands',
                                4=> 'id',
                                
                            );

            
            $limit = $request->input('length');
            $start = $request->input('start');
            $dir = $request->input('order.0.dir'); 
             $courses=DB::table("sub_categories")->join('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
             ->join('categories','categories.id','=','sub_categories.cat_id')
             ->select('categories.id as id', 'categories.name as category_name', DB::raw('count(courses.id) as total_courses'))->where('categories.department_id',$departmentid)
             ->where('sub_categories.status','1')
             ->where('categories.status','1')->where('categories.track_id',$track_id)->groupBy('categories.id')->where('courses.published','1')->get();
        
            $totalData = count($courses);
            $totalFiltered = $totalData; 

            $data = array();
            $i="1";
            if(!empty($courses))
            {

                foreach ($courses as $val)
                {
                    $chapters = DB::table('courses')
				     ->join('certificates','courses.id','=','certificates.course_id')
                    ->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('states','states.id','locations.state_id')
                    ->join('sub_categories','sub_categories.id','=','courses.sub_cat_id')
                    ->where('sub_categories.status','1')
                    ->where('courses.published',"1")->where('sub_categories.cat_id',$val->id) ->groupBy('sub_categories.cat_id');
                    if(!empty($state_id)){
                    $chapters=$chapters->Where('states.id',$state_id);
                    }
                    if($request->years!="All Year"){
                        $chapters=$chapters->whereYear('certificates.created_at',$request->years);
                    }
                    else{
                        $chapters=$chapters;
                    }                                              
                    $chapters=$chapters->count();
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

        if($request->type==3){  //------------------------------------------Change This Function for State

            $departmentid="";
            $startdate=$request->input('startdate');
            $enddate=$request->input('enddate');

            $state_id=base64_decode($request->input('stateid'));
        
            $track_id=base64_decode($request->input('track_id'));
            if(isset(auth()->user()->id)){
                $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
                if(count($user) > 0){
                    
                    $departmentid = $user[0]->department_id;
                    
                }
            }
            $columns = array( 
                                0 =>'sno', 
                                1 =>'category_name',
                                2=> 'total_courses',
                                3=> 'participands',
                                4=> 'id',
                                
                            );

            
            $limit = $request->input('length');
            $start = $request->input('start');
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
                    $chapters = DB::table('courses')
				    ->join('certificates','courses.id','=','certificates.course_id')
                    ->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('states','states.id','locations.state_id')
                    ->where('locations.state_id','!=',44)
                    ->where('courses.published',"1")
                    ->where('courses.category_id',$val->id)
                    ->groupBy('courses.category_id');

                    if(!empty($state_id)){
                    $chapters=$chapters->Where('states.id',$state_id);
                    }
                    if($request->years!="All Year"){
                        $chapters=$chapters->whereYear('certificates.created_at',$request->years);
                    }
                    else{
                        $chapters=$chapters;
                    }                                                       
                    $chapters=$chapters->count();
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

    }
    public function getStateCoursesData(Request $request)
    {
       
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

     $state_id=base64_decode($request->input('stateid'));
      
     $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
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
//DB::enableQueryLog();
                // $chapters = DB::table('courses')->join('order_items', 'order_items.item_id', '=', 'courses.id')->where('courses.published',"1")->where('courses.category_id',$val->id) ->whereYear('order_items.created_at',$startdate)->groupBy('courses.category_id')->count();

//DB::enableQueryLog();
// $chapters = DB::table('courses')->join('order_items', 'order_items.item_id', '=', 'courses.id')->where('courses.published',"1")->where('courses.category_id',$val->id) ->whereYear('order_items.created_at',$startdate)->groupBy('courses.category_id')->count();

                $chapters = DB::table('courses')->join('order_items', 'order_items.item_id', '=', 'courses.id')
                ->join('orders','orders.id','=','order_items.order_id')
                ->join('user_details', 'user_details.user_id', '=', 'orders.user_id')
                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                ->join('states','states.id','locations.state_id')
                ->where('courses.published',"1")->where('courses.category_id',$val->id) ->groupBy('courses.category_id');
               
                if(!empty($state_id)){
                 $chapters=$chapters->Where('states.id',$state_id);
                }
                if($request->years!="All Year"){
                    $chapters=$chapters->whereYear('order_items.created_at',$request->years);
                   }
                else{
                    $chapters=$chapters;
                }
                                                                
                $chapters=$chapters->count();

//dd(DB::getQueryLog());


//dd(DB::getQueryLog());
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

    public function getHQCoursesData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }


        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
        
        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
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

        // $courses=DB::table("categories")->join('courses', 'categories.id', '=', 'courses.category_id')->select('categories.id as id', 'categories.name as category_name','courses.id as coursesid', DB::raw('count(courses.id) as total_courses'))->where('categories.department_id',$departmentid)->where('categories.status','1')->where('categories.track_id',$track_id)->groupBy('categories.id')->where('courses.published','1')->get();

        $courses=DB::table("categories")->join('courses', 'categories.id', '=', 'courses.category_id')->select('categories.id as id', 'categories.name as category_name', DB::raw('count(courses.id) as total_courses'))->where('categories.department_id',$departmentid)->where('categories.status','1')->where('categories.track_id',$track_id)->groupBy('categories.id')->where('courses.published','1')->get();
      

        $nichquserarray = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
						->join('states','states.id', '=', 'locations.state_id')
                        ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                        ->where('user_details.department_id',$departmentid)
                        ->where('active', '=', 1)
                        ->where('locations.parent_office_id', '=', 0)
						->where('states.id', '=', 44)
                        ->where('designations.parent_designation_id', '!=', 0)
                        ->groupby('user_details.user_id')
                        ->pluck('user_details.user_id')
                        ->toArray();

        $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                
                // $trainees=DB::table('course_student')->join('user_details', 'user_details.user_id', '=', 'course_student.user_id')
                //     ->whereIn('course_student.user_id',$nichquserarray)
                //     ->where('course_student.course_id',$val->coursesid)
                //     ->count();
//DB::enableQueryLog();

                   

                       $trainees = DB::table('courses')
					   //->join('order_items', 'order_items.item_id', '=', 'courses.id')
                      // ->join('orders','orders.id','=','order_items.order_id')
					  ->join('certificates','courses.id','=','certificates.course_id')
                       ->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
                       ->join('locations', 'locations.id', '=', 'user_details.office_id')
                       ->join('states','states.id','locations.state_id')
						->whereIn('certificates.user_id',$nichquserarray)
                       ->where('courses.published',"1")->where('courses.category_id',$val->id) ->groupBy('courses.category_id');
                      
                       if(!empty($state_id)){
                        $trainees=$trainees->Where('states.id',$state_id);
                       }
                       if($request->years!="All Year"){
                           $trainees=$trainees->whereYear('certificates.created_at',$request->years);
                          }
                       else{
                           $trainees=$trainees;
                       }
                                                                       
                       $trainees=$trainees->count();





//dd(DB::getQueryLog());


                $nestedData['sno'] = $i;
                $nestedData['category_name'] = $val->category_name;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['participands'] = $trainees;
                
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


    public function getCategoryCourses(Request $request)
    {
        $departmentid="";
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
                
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }

        $categoryid = base64_decode($request->input('id'));
        

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'title',
                            2=> 'participants',
                            
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       // $t=DB::select('EXEC dashboard_total_participands_by_category');
        //$fun=DB::table("courses")->join('order_items', 'order_items.item_id', '=', 'courses.id')->select(DB::raw('count(total_user) as total'),$t('') as )->where('courses.published','1')->where('courses.category_id','1')->groupBy('courses.category_id')->get();
        //DB::select('CALL dashboard_total_participands_by_category("categories.id")  as participands'
        //dd($fun);
        $courses= DB::table("courses")
                    ->select('id as id','title as title')
                    ->where('category_id',$categoryid)
                    ->where('published','1')
                    ->get();

        //dd($courses);

       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $user=DB::table("orders")->join('order_items', 'orders.id', '=', 'order_items.order_id')->where('order_items.item_id',$val->id)->count();

                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                //$nestedData['participants'] = "&emsp;<a style='color:blue;cursor:pointer;' onclick='javascript: dg_dashboard_second_users_course_list(this);' data_id='".$val->id."' >".$user."</a>";
                $nestedData['participants'] = $user;
                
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


    /////////////////////Top courses///////////////////////////////////

    public function getTopCoursesData(Request $request)
    {
        $year=base64_decode($request->year);
        $departmentid="";
        $startdate=$request->input('startdate');
        if(!empty($year)){
            $startdate=$year;
        } 
       
        $enddate=$request->input('enddate');
        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1 =>'Title',
                            2=> 'Difficulty',
                            3=> 'Completed',
                            4=> 'id',
                            
                        );
                     
   //// DB::enableQueryLog();
            $certificat = DB::table('certificates')
                        ->join('courses', 'courses.id', '=', 'certificates.course_id')
                        ->select('certificates.course_id as course_id',DB::raw('COUNT(certificates.course_id) as course_count'))
                        ->groupBy('certificates.course_id')
                        ->orderBy('course_count','DESC')
                        ->where('certificates.status','1')
                        ->where('courses.track_id',$track_id)
                        ->whereYear('certificates.created_at',$startdate)
                        ->limit(10);
            if(!empty($request->month)){
                $month = $request->month;
                $certificat = $certificat->whereIn(DB::raw('month(certificates.created_at)') , array($month));
            } 
            if(!empty($year)){
                $certificat = $certificat->whereIn(DB::raw('year(certificates.created_at)') , array($year));
            } 
            $certificat = $certificat->get();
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
                         
                            ->get();

    //dd(DB::getQueryLog());

       $totalData = count($courses);
        $totalFiltered = $totalData;

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {

                $usercomplete=DB::table('certificates')->where('course_id',$val->id) ->whereYear('certificates.created_at',$startdate);
                if(!empty($request->month)){
                    $month = $request->month;
                    $usercomplete = $usercomplete->whereIn(DB::raw('month(certificates.created_at)') , array($month));
    
                }
                
                $usercomplete = $usercomplete->count();

                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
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

    public function getHQTopCoursesData(Request $request)
    {
      
        $departmentid="";
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
                
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }


        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
        
        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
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

            $nichquserarray = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
						->join('states','states.id', '=', 'locations.state_id')
                        ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                        ->where('user_details.department_id',$departmentid)
                        ->where('active', '=', 1)
                        ->where('locations.parent_office_id', '=', 0)
						->where('states.id', '=', 44)
                        ->where('designations.parent_designation_id', '!=', 0)
                        
                        ->groupby('user_details.user_id')
                        ->pluck('user_details.user_id')
                        ->toArray();

            // $certificat = DB::table('certificates')->select('course_id')
            //             ->groupBy('course_id')
            //             ->whereIn('user_id',$nichquserarray)
            //             ->where('status','1')->limit(10)->get();

                        $certificat = DB::table('certificates')
                        ->join('courses', 'courses.id', '=', 'certificates.course_id')
                        ->select('certificates.course_id as course_id',DB::raw('COUNT(certificates.course_id) as course_count'))
                        ->groupBy('certificates.course_id')
                        ->orderBy('course_count','DESC')
                        ->where('certificates.status','1')
                        ->whereIn('certificates.user_id',$nichquserarray)
                        ->where('courses.track_id',$track_id)
                        ->whereYear('certificates.created_at',$startdate)
                        ->limit(10);

                        if(!empty($request->month)){
                            $month = $request->month;
                            $certificat = $certificat->whereIn(DB::raw('month(certificates.created_at)') , array($month));
            
                        }
                        
                        $certificat = $certificat->get();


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
                            
                            // ->where('categories.track_id',$track_id)
                            ->get();



       $totalData = count($courses);
        $totalFiltered = $totalData;

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $usercomplete=DB::table('certificates')->where('course_id',$val->id)->whereIn('user_id',$nichquserarray) ->whereYear('certificates.created_at',$startdate)
                ->where('certificates.status','1');

                if(!empty($request->month)){
                    $month = $request->month;
                    $usercomplete = $usercomplete->whereIn(DB::raw('month(certificates.created_at)') , array($month));
    
                }

                $usercomplete = $usercomplete->count();


                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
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
    
    ///////////////////Total Live User////////////////////////////////
        public function getLiveUserData(Request $request)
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

        $totalDatauser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_users(users.id,'".Carbon::now()."') as ttraining"))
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

        ///////////////////Total Live User By State////////////////////////////////
        public function getLiveUserStateData(Request $request)
    {
        $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('state_id'))){
            $stateid=$request->input('state_id');
        }else{
            $stateid="0";
        }

        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
                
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

        $totalDatas = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                                                        ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_users(users.id,'".Carbon::now()."') as ttraining"))
                            ->where('users.active','1')->where('users.user_login','1')
                                                        ->where('user_details.department_id',$departmentid)
                                                        ->where('locations.parent_office_id', '!=' , 0)->groupBy('users.id');
                            if(!empty($request->input('state_id'))){
                                    $totalDatauser=$totalDatas->Where('state_id',$stateid)
                                                    ->get();
                            }if(!empty($request->input('division_id'))){
                                    $totalDatauser=$totalDatas->Where('user_details.organisationaldept_id',$divisionid)
                                                        ->get();
                            }if(!empty($request->input('user_id'))){
                                    $totalDatauser=$totalDatas->Where('user_details.user_id',$userid)
                                                                ->get();
                                
                            }if(!empty($request->input('designation_id'))){
                                    $totalDatauser=$totalDatas->Where('user_details.designation_id',$designationid)
                                                                ->get();
                                
                            }if(!empty($request->input('functionalrole_id'))){
                                    $totalDatauser=$totalDatas->Where('user_details.organisationaldept_role',$functionalroleid)
                                                            ->get();
                            }else{
                                $totalDatauser=$totalDatas->get();
                            }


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


    public function getTotaluserData(Request $request)
    {
        $departmentid="";
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');   
        if(isset(auth()->user()->id)){
             $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){      
                $departmentid = $user[0]->department_id;
            }
        }
         $columns = array( 
                            0 =>'sno', 
                            1=>'state',
                            2 =>'fullname',
                            3 =>'email',
                            4=> 'designation',
                            5=> 'functional_role',
                            6=>'division',
                            7=>'total_course',
                            8=>'office_name',
                            9=>'id',
                            10=>'attendend',
                        );

//DB::enableQueryLog();
$nicetotaluser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
->join('designations', 'user_details.designation_id', '=', 'designations.id')
//->join(DB::raw("(select function_as,div_name,div_code,empcode,function_as_id  from `emp_user_function` ) emp_user_function"), 'users.emp_code', '=', 'emp_user_function.empcode')
->join( 'emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
->join('locations', 'user_details.office_id', '=', 'locations.id')
->join('states','states.id', '=', 'locations.state_id')
->select( DB::raw("(SELECT count(certificates.user_id) as total FROM certificates 
 where year(certificates.created_at)=$startdate and certificates.user_id=users.id) as total_courses"),'states.state','users.email','users.id as id','users.first_name as first_name','users.last_name as last_name','users.emp_code as emp_code', 'designations.designation as designation',DB::raw("GROUP_CONCAT(DISTINCT emp_user_function.function_as ORDER BY case function_as when 'HOG' then 3 when 'SIO' then 2 when 'HOD' then 1 else 0 end desc) as functional_role"),'emp_user_function.div_name as division','locations.office_name',
)
->where('users.active','1')->where('user_details.department_id',$departmentid)
->groupBy('users.id')
->orderBy('states.state',  'asc')
->orderByRaw(" case 
when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOG%' then 3
when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%SIO%' then 2
when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOD%' then 1
ELSE 0
       END desc"
   )
   ->orderBy('users.emp_code',  'asc')
   ;
                        if(!empty($request->input('state_id'))){
                            $nicetotaluser=$nicetotaluser->Where('locations.state_id',base64_decode($request->input('state_id')));
                                                                                        
                        }if(!empty($request->input('division_id'))){
                            $nicetotaluser=$nicetotaluser->Where('emp_user_function.div_code',base64_decode($request->input('division_id')));
                                                   
                        }if(!empty($request->input('designation_id'))){
                            $nicetotaluser=$nicetotaluser->Where('user_details.designation_id',base64_decode($request->input('designation_id')));
                                                   
                        }
                      
                        if(!empty($request->input('functionalrole_id'))){
                            $nicetotaluser=$nicetotaluser->Where('emp_user_function.function_as_id',base64_decode($request->input('functionalrole_id')));
                                                    
                        }
                        if(!empty($request->input('user_id'))){
                            $nicetotaluser=$nicetotaluser->Where('user_details.user_id',base64_decode($request->input('user_id')));
                        }
                        
                        else{
                            $nicetotaluser = $nicetotaluser;
                        }
                        $nicetotaluser = $nicetotaluser->get();


//dd(DB::getQueryLog());

        $totalData=count($nicetotaluser);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
      //  $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       $activeuser=$nicetotaluser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                
                $nestedData['sno'] = $i;
                $nestedData['state'] = $val->state;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['email'] = $val->email;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
               
                 $nestedData['total_courses']=$val->total_courses;
                              
                $nestedData['office_name'] = $val->office_name;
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





    public function getHQTotaluserData(Request $request)
    {
       
       
        $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        
               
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

      




                        //     $nicetotaluser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                        //     ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                        //  //   ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                        //    ->join(DB::raw("(select function_as,div_name,div_code,empcode,function_as_id  from `emp_user_function` group by empcode) emp_user_function"), 'users.emp_code', '=', 'emp_user_function.empcode')
                        //     ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        //     ->join('states','states.id', '=', 'locations.state_id')
                        //     ->leftjoin(DB::raw("(SELECT user_id,course_id FROM certificates where year(certificates.created_at)='".$startdate."') as certificates"), 'users.id', '=', 'certificates.user_id')
                        //     ->select(DB::raw('count(certificates.course_id) total_courses'),'states.state','users.email','users.id as id','users.first_name as first_name','users.last_name as last_name','users.emp_code as emp_code', 'designations.designation as designation','emp_user_function.function_as as functional_role','emp_user_function.div_name as division','locations.office_name',
                        //     DB::raw("get_training_count_uid_year(users.id,$startdate) as ttraining"))
                        //     ->where('users.active','1')->where('user_details.department_id',$departmentid)
                        //     ->where('locations.parent_office_id', '=', 0)
                        //     ->where('designations.parent_designation_id', '!=', 0)
                        //     ->groupBy('users.id')
                        //     ->orderByRaw(
                        //         "CASE functional_role
                        //         WHEN 'HOG' THEN 2
                        //         WHEN 'HOD' THEN 1
                               
                        //         ELSE 0
                        //     END DESC"
                        //    )
                        //     ;



                        // $nicetotaluser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                        // ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                        // ->join(DB::raw("(select function_as,div_name,div_code,empcode,function_as_id  from `emp_user_function` group by empcode) emp_user_function"), 'users.emp_code', '=', 'emp_user_function.empcode')
                        // ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        // ->join('states','states.id', '=', 'locations.state_id')
                        // ->leftjoin(DB::raw("(SELECT certificates.user_id,certificates.course_id FROM certificates join (select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at) =$startdate)oot on `oot`.`user_id` = `certificates`.`user_id` and `oot`.`item_id` = `certificates`.course_id where year(certificates.created_at)='".$startdate."') as certificates"), 'users.id', '=', 'certificates.user_id')
                        // ->select(DB::raw('count(certificates.course_id) total_courses'),'states.state','users.email','users.id as id','users.first_name as first_name','users.last_name as last_name','users.emp_code as emp_code', 'designations.designation as designation',DB::raw('GROUP_CONCAT(DISTINCT emp_user_function.function_as) as functional_role'),'emp_user_function.div_name as division','locations.office_name',
                        // DB::raw("get_training_count_uid_year(users.id,$startdate) as ttraining"))
                        // ->where('users.active','1')->where('user_details.department_id',$departmentid)
                        // ->where('locations.parent_office_id', '=', 0)
                        // ->where('designations.parent_designation_id', '!=', 0)
                            
                        // ->groupBy('users.id')
                        // ->orderBy('states.state',  'asc');


                        $nicetotaluser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                        ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                        ->join(DB::raw("(select function_as,div_name,div_code,empcode,function_as_id  from `emp_user_function` ) emp_user_function"), 'users.emp_code', '=', 'emp_user_function.empcode')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        ->join('states','states.id', '=', 'locations.state_id')
                        ->select( DB::raw("(SELECT count(certificates.user_id) as total FROM certificates 
where year(certificates.created_at)=$startdate and certificates.user_id=users.id) as total_courses"),'states.state','users.email','users.id as id','users.first_name as first_name','users.last_name as last_name','users.emp_code as emp_code', 'designations.designation as designation',DB::raw("GROUP_CONCAT(DISTINCT emp_user_function.function_as ORDER BY case function_as when 'HOG' then 3 when 'SIO' then 2 when 'HOD' then 1 else 0 end desc) as functional_role"),'emp_user_function.div_name as division','locations.office_name',
                     
						)
                        ->where('users.active','1')->where('user_details.department_id',$departmentid)
                        ->where('locations.parent_office_id', '=', 0)
						->where('states.id', '=', 44)
                        ->where('designations.parent_designation_id', '!=', 0)
                        ->groupBy('users.id')
                        ->orderBy('states.state',  'asc')
                        ->orderBy('designations.id',  'desc')
                        ->orderByRaw(" case 
            when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOG%' then 3
            when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%SIO%' then 2
              when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOD%' then 1
           ELSE 0
                               END desc"
                           );


                           if(!empty($request->division_id)){
                                    $nicetotaluser=$nicetotaluser->Where('emp_user_function.div_code',base64_decode($request->division_id));
                                                           
                                }if(!empty($request->designation_id)){
                                    $nicetotaluser=$nicetotaluser->Where('user_details.designation_id',base64_decode($request->designation_id));
                                                           
                                }
                              
                                if(!empty($request->functionalrole_id)){
                                    $nicetotaluser=$nicetotaluser->Where('emp_user_function.function_as_id',base64_decode($request->functionalrole_id));
                                                            
                                }
                                if(!empty($request->user_id)){
                                    $nicetotaluser=$nicetotaluser->Where('user_details.user_id',base64_decode($request->user_id));
                                }
                                
                                else{
                                    $nicetotaluser = $nicetotaluser;
                                }
                                $nicetotaluser = $nicetotaluser->get();


                         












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
                $nestedData['state'] = $val->state;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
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

        /////////////////////Total User By State///////////////////////////////////

    public function getTotaluserStateData(Request $request)
    {
        $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
             
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
                            // 0 =>'sno', 
                            // 1 =>'fullname',
                            // 2=> 'designation',
                            // 3=> 'functional_role',
                            // 4=>'division',
                            // 5=>'total_course',
                            // 6=>'office_name',
                            // 7=>'id',
                            // 8=>'attendend',

                             0 =>'sno', 
                             1=>'state',
                             2 =>'fullname',
                             3 =>'email',
                             4=> 'designation',
                             5=> 'functional_role',
                             6=>'division',
                             7=>'total_course',
                             8=>'office_name',
                             9=>'id',
                             10=>'attendend',
                        );


                      
    //    $query5 = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
    //                      ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    //                         ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
    //                         ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
    //                         ->join('locations', 'user_details.office_id', '=', 'locations.id')
    //                         ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
    //                         ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_users(users.id,'".Carbon::now()."') as ttraining"))
    //                         ->where('users.active','1')->where('user_details.department_id',$departmentid)
    //                         ->where('locations.parent_office_id', '!=' , 0)
    //                      ->groupBy('users.id')->orderBy('users.first_name',  'asc');


    //                         if(!empty($request->input('state_id'))){
    //                             $nicetotaluserstate=$query5->Where('locations.state_id',$stateid)->get();
    //                         }if(!empty($request->input('division_id'))){
    //                             $nicetotaluserstate=$query5->Where('user_details.organisationaldept_id',$divisionid)
    //                                                     ->get();
    //                         }if(!empty($request->input('designation_id'))){
    //                             $nicetotaluserstate=$query5->Where('user_details.designation_id',$designationid)
    //                                                     ->get();
    //                         }
    //                         if(!empty($request->input('functionalrole_id'))){
    //                             $nicetotaluserstate=$query5->Where('user_details.organisationaldept_role',$functionalroleid)
    //                                                     ->get();
    //                         }if(!empty($request->input('user_id'))){
    //                             $nicetotaluserstate=$query5->Where('user_details.user_id',$userid)
    //                                                     ->get();
    //                         }else{
    //                                                             $nicetotaluserstate = $query5->get();
    //                                                     }


//DB::enableQueryLog();
    $nicetotaluserstate = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
    ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    ->join(DB::raw("(select function_as,div_name,div_code,empcode,function_as_id  from `emp_user_function` ) emp_user_function"), 'users.emp_code', '=', 'emp_user_function.empcode')
    ->join('locations', 'user_details.office_id', '=', 'locations.id')
    ->join('states','states.id', '=', 'locations.state_id')
    ->select( DB::raw("(SELECT count(certificates.user_id) as total FROM certificates 
 where year(certificates.created_at)=$startdate and certificates.user_id=users.id) as total_courses"),'states.state','users.email','users.id as id','users.first_name as first_name','users.last_name as last_name','users.emp_code as emp_code', 'designations.designation as designation',DB::raw("GROUP_CONCAT(DISTINCT emp_user_function.function_as ORDER BY case function_as when 'HOG' then 3 when 'SIO' then 2 when 'HOD' then 1 else 0 end desc) as functional_role"),'emp_user_function.div_name as division','locations.office_name')
    ->where('users.active','1')->where('user_details.department_id',$departmentid)
    ->where('locations.parent_office_id', '!=', 0)
    
    ->groupBy('users.id')
    ->orderBy('states.state',  'asc')
    ->orderBy('designations.id',  'desc')
    ->orderByRaw(" case 
when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOG%' then 3
when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%SIO%' then 2
when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOD%' then 1
ELSE 0
           END desc"
       );


       if(!empty($request->division_id)){
                $nicetotaluserstate=$nicetotaluserstate->Where('emp_user_function.div_code',base64_decode($request->division_id));
             }if(!empty($request->state_id)){
                    $nicetotaluserstate=$nicetotaluserstate->Where('locations.state_id',base64_decode($request->state_id));
                                          
            }if(!empty($request->designation_id)){
                $nicetotaluserstate=$nicetotaluserstate->Where('user_details.designation_id',base64_decode($request->designation_id));
                                       
            }
          
            if(!empty($request->functionalrole_id)){
                $nicetotaluserstate=$nicetotaluserstate->Where('emp_user_function.function_as_id',base64_decode($request->functionalrole_id));
                                        
            }
            if(!empty($request->user_id)){
                $nicetotaluserstate=$nicetotaluserstate->Where('user_details.user_id',base64_decode($request->user_id));
            }
            
            else{
                $nicetotaluserstate = $nicetotaluserstate;
            }
            $nicetotaluserstate = $nicetotaluserstate->get();

	//	dd(DB::getQueryLog());


        $totalData=count($nicetotaluserstate);
                            
        $totalFiltered = $totalData; 
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

       $activeuser=$nicetotaluserstate;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['state'] = $val->state;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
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
    
    /////////////////////Active User///////////////////////////////////

    public function getActiveuserData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')
            ->join('users', 'user_details.user_id', '=', 'users.id')
            ->where('user_details.user_id',auth()->user()->id)->select('user_details.department_id','users.emp_code','users.city')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                $empcode = $user[0]->emp_code;
                  $state = $user[0]->city;
            }
        }
       
        
         $columns = array( 
            0 =>'sno', 
            1=>'state',
            2 =>'fullname',
            3 =>'email',
            4=> 'designation',
            5=> 'functional_role',
            6=>'division',
            7=>'total_course',
            8=>'office_name',
            9=>'id',
            10=>'attendend',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
      
        $dir = $request->input('order.0.dir'); 

  
    $activeusers = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
    ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    ->join(DB::raw("(select function_as,div_name,div_code,empcode,function_as_id  from `emp_user_function` ) emp_user_function"), 'users.emp_code', '=', 'emp_user_function.empcode')
    ->join('locations', 'user_details.office_id', '=', 'locations.id')
    ->join('states','states.id', '=', 'locations.state_id')
    ->join(DB::raw("(SELECT certificates.user_id,certificates.course_id FROM certificates where year(certificates.created_at)='".$startdate."') as certificates"), 'users.id', '=', 'certificates.user_id')

    ->select( DB::raw("(SELECT count(certificates.user_id) as total FROM certificates 
 where year(certificates.created_at)=$startdate and certificates.user_id=users.id) as total_courses"),'states.state','users.email','users.id as id','users.first_name as first_name','users.last_name as last_name','users.emp_code as emp_code', 'designations.designation as designation',DB::raw("GROUP_CONCAT(DISTINCT emp_user_function.function_as ORDER BY case function_as when 'HOG' then 3 when 'SIO' then 2 when 'HOD' then 1 else 0 end desc) as functional_role"),'emp_user_function.div_name as division','locations.office_name',
    'users.emp_code as ttraining'
	)
    ->where('users.active','1')->where('user_details.department_id',$departmentid)
    
    ->groupBy('users.id')
    ->orderBy('states.state',  'asc')
    ->orderBy('designations.id',  'desc')
    ->orderByRaw(" case 
when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOG%' then 3
when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%SIO%' then 2
when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOD%' then 1
ELSE 0
           END desc"
       )
    ;




        if(!empty($request->input('state_id'))){
            $activeusers=$activeusers->Where('locations.state_id',base64_decode($request->input('state_id')));
                                                                        
        }if(!empty($request->input('division_id'))){
            $activeusers=$activeusers->Where('emp_user_function.div_code',base64_decode($request->input('division_id')));


          
                                   
        }if(!empty($request->input('designation_id'))){
            $activeusers=$activeusers->Where('user_details.designation_id',base64_decode($request->input('designation_id')));
                                   
        }
        
        if(!empty($request->input('functionalrole_id'))){
            $activeusers=$activeusers->Where('emp_user_function.function_as_id',base64_decode($request->input('functionalrole_id')));
                                    
        }
        if(!empty($request->input('user_id'))){
            $activeusers=$activeusers->Where('user_details.user_id',base64_decode($request->input('user_id')));
        }
        
        else{
            $activeusers = $activeusers;
        }
        $activeusers = $activeusers->get();










        $totalData = count($activeusers);
        $totalFiltered = $totalData; 
        $activeuser=$activeusers;
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                 $nestedData['email'] = $val->email;
                 $nestedData['state'] = $val->state;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
             $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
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

    public function getHQActiveuserData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        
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

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $nichquserarray = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
						->join('states','states.id', '=', 'locations.state_id')
                        ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                        ->where('user_details.department_id',$departmentid)
                        ->where('active', '=', 1)
                        ->where('locations.parent_office_id', '=', 0)
						->where('states.id', '=', 44)
                        ->where('designations.parent_designation_id', '!=', 0)
                        
                        ->groupby('user_details.user_id')
                        ->pluck('user_details.user_id')
                        ->toArray();

       
                        $activeusers = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                        ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                        ->join(DB::raw("(select function_as,div_name,div_code,empcode,function_as_id  from `emp_user_function` ) emp_user_function"), 'users.emp_code', '=', 'emp_user_function.empcode')
                        ->join('locations', 'user_details.office_id', '=', 'locations.id')
                        ->join('states','states.id', '=', 'locations.state_id')
                    
                        ->join(DB::raw("(SELECT certificates.user_id,certificates.course_id FROM certificates where year(certificates.created_at)='".$startdate."') as certificates"), 'users.id', '=', 'certificates.user_id')
                    
                        ->select( DB::raw("(SELECT count(certificates.user_id) as total FROM certificates 
join (select orders.user_id,order_items.item_id from orders 
join order_items on order_items.order_id=orders.id where year(order_items.created_at)=$startdate)oot on `oot`.`user_id` = `certificates`.`user_id` and `oot`.`item_id` = `certificates`.course_id where year(certificates.created_at)=$startdate and certificates.user_id=users.id) as total_courses"),'states.state','users.email','users.id as id','users.first_name as first_name','users.last_name as last_name','users.emp_code as emp_code', 'designations.designation as designation',DB::raw("GROUP_CONCAT(DISTINCT emp_user_function.function_as ORDER BY case function_as when 'HOG' then 3 when 'SIO' then 2 when 'HOD' then 1 else 0 end desc) as functional_role"),'emp_user_function.div_name as division','locations.office_name',
                       
						)
                        ->where('users.active','1')->where('user_details.department_id',$departmentid)
                        ->where('locations.parent_office_id', '=', 0)
						->where('states.id', '=', 44)
                        ->where('designations.parent_designation_id', '!=', 0)
                        ->groupBy('users.id')
                        ->orderBy('states.state',  'asc')
                        ->orderBy('designations.id',  'desc')
                        ->orderByRaw(" case 
                    when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOG%' then 3
                    when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%SIO%' then 2
                    when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOD%' then 1
                    ELSE 0
                               END desc"
                           )
                        ;


                    
                            if(!empty($request->input('state_id'))){
                                $activeusers=$activeusers->Where('locations.state_id',base64_decode($request->input('state_id')));
                                                                                            
                            }if(!empty($request->input('division_id'))){
                                $activeusers=$activeusers->Where('emp_user_function.div_code',base64_decode($request->input('division_id')));
                    
                    
                              
                                                       
                            }if(!empty($request->input('designation_id'))){
                                $activeusers=$activeusers->Where('user_details.designation_id',base64_decode($request->input('designation_id')));
                                                       
                            }
                            
                            if(!empty($request->input('functionalrole_id'))){
                                $activeusers=$activeusers->Where('emp_user_function.function_as_id',base64_decode($request->input('functionalrole_id')));
                                                        
                            }
                            if(!empty($request->input('user_id'))){
                                $activeusers=$activeusers->Where('user_details.user_id',base64_decode($request->input('user_id')));
                            }
                            
                            else{
                                $activeusers = $activeusers;
                            }
                            $activeusers = $activeusers->get();

  //dd(DB::getQueryLog());





        $totalData = count($activeusers);
        $totalFiltered = $totalData; 
        $activeuser=$activeusers;
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['state'] = $val->state;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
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
        
 /////////////////////Active User///////////////////////////////////

    public function getActiveuserStateData(Request $request)
    {
         $departmentid="";

        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');

        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
         $columns = array( 
            0 =>'sno', 
            1=>'state',
            2 =>'fullname',
            3 =>'email',
            4=> 'designation',
            5=> 'functional_role',
            6=>'division',
            7=>'total_course',
            8=>'office_name',
            9=>'id',
            10=>'attendend',
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        // $activeusers = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
        //                     ->join('designations', 'user_details.designation_id', '=', 'designations.id')
        //                     ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
        //                     ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
        //                     ->join('certificates', 'users.id', '=', 'certificates.user_id')
        //                     ->join('locations', 'user_details.office_id', '=', 'locations.id')
                                                        
        //                     ->select('users.id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_user_count_by_users(users.id,'".Carbon::now()."') as ttraining"))
        //                     ->where('users.active','1')->where('user_details.department_id',$departmentid)
        //                                                 ->where('locations.parent_office_id', '!=' , 0)->groupBy('users.id');



        //                     if(!empty($request->input('state_id'))){
        //                             $totalDatauser=$activeusers->Where('state_id',$stateid)
        //                                             ->get();
        //                     }if(!empty($request->input('division_id'))){
        //                             $totalDatauser=$activeusers->Where('user_details.organisationaldept_id',$divisionid)
        //                                                 ->get();
        //                     }if(!empty($request->input('user_id'))){
        //                             $totalDatauser=$activeusers->Where('user_details.user_id',$userid)
        //                                                         ->get();
                                
        //                     }if(!empty($request->input('designation_id'))){
        //                             $totalDatauser=$activeusers->Where('user_details.designation_id',$designationid)
        //                                                         ->get();
                                
        //                     }if(!empty($request->input('functionalrole_id'))){
        //                             $totalDatauser=$activeusers->Where('user_details.organisationaldept_role',$functionalroleid)
        //                                                     ->get();
        //                     }else{
        //                         $totalDatauser=$activeusers->get();
        //                     }




        
        $activeusers = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
        ->join('designations', 'user_details.designation_id', '=', 'designations.id')
        ->join(DB::raw("(select function_as,div_name,div_code,empcode,function_as_id  from `emp_user_function` ) emp_user_function"), 'users.emp_code', '=', 'emp_user_function.empcode')
        ->join('locations', 'user_details.office_id', '=', 'locations.id')
        ->join('states','states.id', '=', 'locations.state_id')
    
        ->join(DB::raw("(SELECT certificates.user_id,certificates.course_id FROM certificates where year(certificates.created_at)='".$startdate."') as certificates"), 'users.id', '=', 'certificates.user_id')
    
        ->select( DB::raw("(SELECT count(certificates.user_id) as total FROM certificates 
join (select orders.user_id,order_items.item_id from orders 
join order_items on order_items.order_id=orders.id where year(order_items.created_at)=$startdate)oot on `oot`.`user_id` = `certificates`.`user_id` and `oot`.`item_id` = `certificates`.course_id where year(certificates.created_at)=$startdate and certificates.user_id=users.id) as total_courses"),'states.state','users.email','users.id as id','users.first_name as first_name','users.last_name as last_name','users.emp_code as emp_code', 'designations.designation as designation',DB::raw("GROUP_CONCAT(DISTINCT emp_user_function.function_as ORDER BY case function_as when 'HOG' then 3 when 'SIO' then 2 when 'HOD' then 1 else 0 end desc) as functional_role"),'emp_user_function.div_name as division','locations.office_name'
        
		
		)
        ->where('users.active','1')->where('user_details.department_id',$departmentid)
        ->where('locations.parent_office_id', '!=', 0)
      
        ->groupBy('users.id')
        ->orderBy('states.state',  'asc')
        ->orderBy('designations.id',  'desc')
        ->orderByRaw(" case 
    when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOG%' then 3
    when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%SIO%' then 2
    when GROUP_CONCAT(DISTINCT emp_user_function.function_as) like '%HOD%' then 1
    ELSE 0
               END desc"
           )
        ;


    
            if(!empty($request->input('state_id'))){
                $activeusers=$activeusers->Where('locations.state_id',base64_decode($request->input('state_id')));
                                                                            
            }if(!empty($request->input('division_id'))){
                $activeusers=$activeusers->Where('emp_user_function.div_code',base64_decode($request->input('division_id')));
    
    
              
                                       
            }if(!empty($request->input('designation_id'))){
                $activeusers=$activeusers->Where('user_details.designation_id',base64_decode($request->input('designation_id')));
                                       
            }
            
            if(!empty($request->input('functionalrole_id'))){
                $activeusers=$activeusers->Where('emp_user_function.function_as_id',base64_decode($request->input('functionalrole_id')));
                                        
            }
            if(!empty($request->input('user_id'))){
                $activeusers=$activeusers->Where('user_details.user_id',base64_decode($request->input('user_id')));
            }
            
            else{
                $activeusers = $activeusers;
            }
            $activeusers = $activeusers->get();




            


        $totalData = count($activeusers);
        $totalFiltered = $totalData; 
        $activeuser=$activeusers;
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $nestedData['sno'] = $i;
                $nestedData['state'] = $val->state;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                 
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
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
    
    ///////////////////Total Top Performer User////////////////////////////////
    public function dashboardTopperformers(Request $request)
    {
        $year=$request->input('startdate');

       
$year1=array($year); 
             
        $departmentid="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }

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



        

        
        // $certificatuser = DB::table('certificates')
        //                 ->join('courses', 'courses.id', '=', 'certificates.course_id')
        //                 ->select('certificates.user_id as user_id',DB::raw('COUNT(certificates.user_id) as course_count'))
        //                 ->groupBy('certificates.user_id')
        //                 ->orderBy('course_count','DESC')
        //                 ->where('certificates.status','1')
        //                 ->where('courses.track_id',$track_id)
        //                 ->limit(10)->get();


        // //DB::select("SELECT name,user_id, COUNT(user_id) FROM certificates GROUP BY user_id ORDER BY COUNT(user_id) DESC LIMIT 10");//
        // //dd($certificatuser);        
        // $truser_ids = array();
        // foreach ($certificatuser as $val) {
        //     $truser_ids[]=$val->user_id;
        // }

        
        
        // $totalDatauser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
        //                     ->join('designations', 'user_details.designation_id', '=', 'designations.id')
        //                     ->join(DB::raw("(SELECT empcode,function_as FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')

        //                     // ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
        //                     ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
        //                     ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //                  ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
        //                     ->join('courses', 'courses.id', '=', 'certificates.course_id')
        //                     ->select('users.id as id','users.first_name as first_name','users.emp_code as empcode','users.last_name as last_name', 'designations.designation as designation','euft.function_as as functional_role','organization_departments.department_name as division','locations.office_name',
        //                     //  DB::raw("count(certificates.course_id) as total_courses"),DB::raw("get_training_count_by_users_year(users.id,$startdate) as ttraining"))
        //                      DB::raw("get_completedcourse_count_year(users.id,$startdate) as total_courses"),
        //                     DB::raw("get_training_count_by_users_year(users.id,$startdate) as ttraining"))
        //                     ->where('users.active','1')->whereIn('users.id',$truser_ids)
        //                     ->where('user_details.department_id',$departmentid)
        //                     ->where('courses.track_id',$track_id)
        //                     ->groupBy('users.id')->get();
                            





                            $totalDatauser = DB::table('certificates')
                            ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                            ->join('users', 'users.id', '=', 'user_details.user_id')
                            ->join('locations', 'locations.id', '=', 'user_details.office_id')
                            ->join('states','states.id','=','locations.state_id')
                            ->join('designations', 'user_details.designation_id','=','designations.id')
                            ->join('courses', 'courses.id','=','certificates.course_id')
                            ->join(DB::raw("(SELECT empcode,function_as FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                            ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                           
                           ->select('users.first_name as first_name','users.emp_code as empcode','users.last_name as last_name','users.email as email','certificates.user_id as id','designations.designation as designation','euft.function_as as functional_role','organization_departments.department_name as division','locations.office_name',
                           'user_details.hog_id as hog_id','states.state as state',DB::raw('COUNT(certificates.user_id) as total_courses'))->groupBy('certificates.user_id')
                            ->orderBy('total_courses','DESC')
                            ->where('certificates.status','1')
                            ->where('users.active','1')
                            ->where('courses.track_id',$track_id)
                           //->whereYear('certificates.created_at',$request->startdate)
                             ->whereIn(DB::raw('year(certificates.created_at)') , $year1)
                            ->limit(10);

                            
                            if(!empty($request->month)){
                                $month = $request->month;
                                $totalDatauser = $totalDatauser->whereIn(DB::raw('month(certificates.created_at)') , array($month));

                            }
                            
                            $totalDatauser = $totalDatauser->get();


        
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
                $nestedData['empcode'] = $val->empcode;
                $nestedData['state'] = $val->state;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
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






    // public function dashboardTopperformers(Request $request)
    // {
    //      $startdate=$request->input('startdate');
    //     $departmentid="";
    //  if(isset(auth()->user()->id)){
    //        // $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
    //          $user = DB::table('users')->where('emp_code',auth()->user()->emp_code)->select('emp_code','id','city')->get();
    //         if(count($user) > 0){
    //             $empcode = $user[0]->emp_code;
    //              $state = $user[0]->city;
    //             //$departmentid = $user[0]->department_id;
    //         }
    //     }
    //      $columns = array( 
    //                         0 =>'sno', 
    //                         1 =>'fullname',
    //                         2=> 'designation',
    //                         3=> 'functional_role',
    //                         4=>'division',
    //                         5=>'total_course',
    //                         6=>'office_name',
    //                         7=>'id',
    //                      8=>'attendend',
    //                     );
    //  $track_id = base64_decode($request->input('track_id'));
         
    //            /*$certificatuser = DB::table('certificates')
    //                         ->join('courses', 'courses.id', '=', 'certificates.course_id')
    //                         ->select('certificates.user_id','certificates.course_id',DB::raw('COUNT(certificates.course_id) as course_count'))
    //                         ->groupBy('certificates.course_id')
    //                         ->where('courses.track_id',$track_id)
    //                         ->orderBy('course_count','DESC')->limit(10)->get();*/

    //                         $certificatuser = DB::table('certificates')
    //                         ->join('courses', 'courses.id', '=', 'certificates.course_id')
    //                         ->leftjoin('users', 'certificates.user_id', '=', 'users.id')
    //                         ->select('certificates.user_id','certificates.course_id',DB::raw('COUNT(certificates.course_id) as course_count'))
    //                         ->where('courses.track_id',$track_id)
    //                         ->where('users.city',$state)
    //                         ->groupBy('certificates.user_id')
    //                         ->orderBy('course_count','DESC')->limit(10)->get();


    //                 $truser_ids = array();
    //                         foreach ($certificatuser as $val) {
    //                             $truser_ids[]=$val->user_id;
    //                         }
   
        
    //     $totalDatauser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
    //                         ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    //                          ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
    //                         ->join('certificates', 'users.id', '=', 'certificates.user_id')
    //                         ->join('courses', 'certificates.course_id', '=', 'courses.id')
    //                          ->leftjoin('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
    //                         ->join('locations', 'user_details.office_id', '=', 'locations.id')
    //                         ->select('users.id as id','users.first_name as first_name','users.last_name as last_name','designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("get_total_sio_courses(users.id,$startdate) as total_courses"),DB::raw("get_totaltraining_count_userandyearwise(users.id,$startdate) as ttraining"))
    //                         ->whereIn('certificates.user_id',$truser_ids)
    //                         ->where('courses.track_id',$track_id)
    //                         ->groupBy('users.id')->get();

                          
          
    //     $totalData=count($totalDatauser);
                            
    //     $totalFiltered = $totalData; 
    //     $limit = $request->input('length');
    //     $start = $request->input('start');
    //     $dir = $request->input('order.0.dir'); 

    //    $activeuser=$totalDatauser;

       
    //     $data = array();
    //     $i="1";
    //     if(!empty($activeuser))
    //     {

    //         foreach ($activeuser as $val)
    //         {
    //             $nestedData['sno'] = $i;
    //             $nestedData['fullname'] = $val->first_name." ".$val->last_name;
    //             $nestedData['designation'] = $val->designation;
    //             $nestedData['functional_role'] = $val->functional_role;
    //             $nestedData['division'] = $val->division;
    //             $nestedData['total_courses'] = $val->total_courses;
    //             $nestedData['office_name'] = $val->office_name;
    //             $nestedData['id'] = base64_encode($val->id);
    //          if($val->ttraining==""){
    //          $nestedData['attendend'] = "0";
    //          }else{
    //          $nestedData['attendend'] = $val->ttraining;
    //          }
    //             $data[] = $nestedData;

    //             $i++;
    //                     }
    //     }
          
    //     $json_data = array(
    //                 "draw"            => intval($request->input('draw')),  
    //                 "recordsTotal"    => intval($totalData),  
    //                 "recordsFiltered" => intval($totalFiltered), 
    //                 "data"            => $data   
    //                 );
            
    //     echo json_encode($json_data);

    // }

    public function dashboardHQTopperformers(Request $request)
    {

        $year=$request->input('startdate');

        if($year==2021){
            $year1=array(2020,2021); 
            $year2 = implode(',', $year1);
         }
         else{
             $year1=array($year); 
             $year2 = implode(',', $year1);
             }
		$year1=array(2021); 
             $track_id=base64_decode($request->input('track_id'));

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
        //DB::enableQueryLog();
        $nichquserarray = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
						->join('states','states.id', '=', 'locations.state_id')
                        ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                        ->where('user_details.department_id',$departmentid)
                        ->where('active', '=', 1)
                        ->where('locations.parent_office_id', '=', 0)
						->where('states.id', '=', 44)
                        ->where('designations.parent_designation_id', '!=', 0)
                        
                        ->groupby('user_details.user_id')
                        ->pluck('user_details.user_id')
                        ->toArray();





                    
                    
                    $totalDatauser = DB::table('certificates')
                    ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                    ->join('users', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('states','states.id','=','locations.state_id')
                    ->join('designations', 'user_details.designation_id','=','designations.id')
                    ->join('courses', 'courses.id','=','certificates.course_id')
                    ->join(DB::raw("(SELECT empcode,function_as,div_name FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                    
                    
                   ->select('users.first_name as first_name','users.emp_code as empcode','users.last_name as last_name','users.email as email','certificates.user_id as id','designations.designation as designation','euft.function_as as functional_role','euft.div_name as division','locations.office_name',
                   'user_details.hog_id as hog_id','states.state as state',DB::raw('COUNT(certificates.user_id) as total_courses'))->groupBy('certificates.user_id')
                    ->orderBy('total_courses','DESC')
                    ->where('certificates.status','1')
                    ->where('users.active','1')
                    ->whereIn('certificates.user_id',$nichquserarray)
                    ->where('courses.track_id',$track_id)
                  //  ->whereYear('certificates.created_at',$year1)
                     ->whereIn(DB::raw('year(certificates.created_at)') , $year1)
                    ->limit(10);



                    if(!empty($request->month)){
                        $month = $request->month;
                        $totalDatauser = $totalDatauser->whereIn(DB::raw('month(certificates.created_at)') , array($month));

                    }
                    
                    $totalDatauser = $totalDatauser->get();



        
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
                $nestedData['office_name'] = $val->state;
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

    public function getHQNicheCoursesData(Request $request)
    {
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
                    ->where('user_details.office_id',$userofficeid)->groupBy('user_details.designation_id')->get();
        foreach($nicuseroffice as $office){
            $userofficedesids[]=$office->designation_id;
        }
        
        $parentiddata = DB::table('locations')->where('id',$userofficeid)
                    ->select('id','parent_office_id')->first();
        
        $parentid = $parentiddata->parent_office_id;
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

        $nicheareaid=DB::table("sub_categories")
        ->where('sub_categories.status','1')
        ->where('sub_categories.niche_area','1')
        ->groupby('cat_id')->pluck('cat_id')->toArray();
    //DB::enableQueryLog();
                $courses=DB::table("categories")->join('courses', 'categories.id', '=', 'courses.category_id')
                ->select('categories.id as id', 'categories.name as category_name', DB::raw('count(courses.id) as total_courses'))
                ->where('categories.status','1')
                ->whereIN('categories.id',$nicheareaid)->where('courses.published','1')->groupBy('categories.id')->get();
    //dd(DB::getQueryLog());

        // $courses=DB::table("sub_categories")->join('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
        //         ->select('sub_categories.id as id', 'sub_categories.name as category_name', DB::raw('count(courses.id) as total_courses'))
        //         ->where('sub_categories.status','1')
        //         ->where('sub_categories.niche_area','1')->where('courses.published','1')->groupBy('sub_categories.id')->get();

       $totalData = count($courses);
        $totalFiltered = $totalData; 

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                // $chapters = DB::table('courses')
                //             ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                //             ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                //             ->join('locations', 'locations.id', '=', 'user_details.office_id')
                //             ->where('courses.published',"1")
                //             ->where('locations.parent_office_id',"0")
                //             ->where('courses.sub_cat_id',$val->id)->groupBy('courses.sub_cat_id')
                //             ->count();

//DB::enableQueryLog();

                            $chapters = DB::table('courses')
                            ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                            ->join('users', 'certificates.user_id', '=', 'users.id')
                            ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('states','states.id', '=', 'locations.state_id')
                            ->where('locations.parent_office_id',"0")
                            ->where('courses.published',"1")->where('courses.category_id',$val->id)->groupBy('courses.category_id');
                            


                            // $chapters = DB::table('courses')
                            // ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                            // ->join('users', 'certificates.user_id', '=', 'users.id')
                            // ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            // ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                            // ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            // ->join('states','states.id', '=', 'locations.state_id')
                            // ->where('courses.published',"1")->where('courses.category_id',$val->id)->groupBy('courses.category_id');
                            

                            if(!empty($request->division_id)){
                                $chapters=$chapters->Where('euft.div_code',base64_decode($request->division_id));
                                                       
                            }if(!empty($request->designation_id)){
                                $chapters=$chapters->Where('user_details.designation_id',base64_decode($request->designation_id));
                                                       
                            }
                          
                            if(!empty($request->functionalrole_id)){
                                $chapters=$chapters->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                                        
                            }
                            if(!empty($request->state_id)){
                                $chapters=$chapters->Where('locations.state_id',base64_decode($request->state_id));
                                                        
                            }
                            if(!empty($request->startdate)){
                                $chapters=$chapters->WhereYear('certificates.created_at',$request->startdate);
                                                        
                            }
                            
                            else{
                                $chapters = $chapters;
                            }
                            $chapters = $chapters ->count();

//dd(DB::getQuerylog());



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
    
    ///////////////////Total Top Performer User By State////////////////////////////////
    public function dashboardTopperformersState(Request $request)
    {
          $year=$request->input('startdate');
          $track_id=base64_decode($request->input('track_id'));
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
        
     
        // $certificatuser = DB::table('certificates')
        //                     ->join('courses', 'courses.id', '=', 'certificates.course_id')
        //                     ->join('user_details', 'user_details.user_id', '=', 'certificates.user_id')
        //                     ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //                     ->select('certificates.user_id')
        //                     ->where('locations.parent_office_id', '!=' , 0)
        //                     ->groupBy('certificates.user_id')
        //                     ->where('user_details.department_id',$departmentid)
        //                     ->where('courses.track_id',base64_decode($request->input('track_id')))
        //                     ->where('certificates.status','1')->limit(10)->get();
                           

        // $truser_ids = array();
        // foreach ($certificatuser as $val) {
        //     $truser_ids[]=$val->user_id;
        // }
        // DB::enableQueryLog();
        // $totalDatauser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
        //                     ->join('designations', 'user_details.designation_id', '=', 'designations.id')
        //                     ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
        //                     ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
        //                     ->join('locations', 'user_details.office_id', '=', 'locations.id')
        //                     ->join('states', 'locations.state_id', '=', 'states.id')
        //                     ->leftjoin('certificates', 'users.id', '=', 'certificates.user_id')
        //                     ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name',DB::raw("count(course_id) as total_courses"),DB::raw("get_training_count_uid_year(users.id,'".$year."') as ttraining"))
        //                     ->where('users.active','1')
                            
        //                     ->whereIn('users.id',$truser_ids)
        //                     ->groupBy('users.id')->get();
        //                     dd(DB::getQueryLog());



        $nichquserarray = User::join('user_details', 'users.id', '=', 'user_details.user_id')
        ->join('locations', 'locations.id', '=', 'user_details.office_id')
        ->join('designations', 'designations.id', '=', 'user_details.designation_id')
        ->where('user_details.department_id',$departmentid)
        ->where('active', '=', 1)
        ->where('locations.parent_office_id', '!=', 0)
       
        
        ->groupby('user_details.user_id')
        ->pluck('user_details.user_id')
        ->toArray();





    
    
    $totalDatauser = DB::table('certificates')
    ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
    ->join('users', 'users.id', '=', 'user_details.user_id')
    ->join('locations', 'locations.id', '=', 'user_details.office_id')
    ->join('states','states.id','=','locations.state_id')
    ->join('designations', 'user_details.designation_id','=','designations.id')
    ->join('courses', 'courses.id','=','certificates.course_id')
    ->join(DB::raw("(SELECT empcode,function_as,div_name FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
   ->select('users.first_name as first_name','users.emp_code as empcode','users.last_name as last_name','users.email as email','certificates.user_id as id','designations.designation as designation','euft.function_as as functional_role','euft.div_name as division','locations.office_name',
   'user_details.hog_id as hog_id','states.state as state',DB::raw('COUNT(certificates.user_id) as total_courses'))->groupBy('certificates.user_id')
    ->orderBy('total_courses','DESC')
    ->where('certificates.status','1')
    ->where('users.active','1')
    ->whereIn('certificates.user_id',$nichquserarray)
    ->where('courses.track_id',$track_id)
   ->whereYear('certificates.created_at',$year)
    // ->whereIn(DB::raw('year(certificates.created_at)') , $year1)
    ->limit(10);

    if(!empty($request->month)){
        $month = $request->month;
        $totalDatauser = $totalDatauser->whereIn(DB::raw('month(certificates.created_at)') , array($month));

    }
    
    $totalDatauser = $totalDatauser->get();







        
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
                $nestedData['state'] = $val->state;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['total_courses'] = $val->total_courses;
                $nestedData['office_name'] = $val->office_name;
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

    
    ///////////////////Course list of top 10 performer////////////////////////////////
    public function dashboardTopperformersCourse(Request $request)
    {
        $track_id=base64_decode($request->track_id);
        //dd($track_id);
       $year=$request->year;
        $departmentid="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentid = $user[0]->department_id;
            }
        }
        
         $columns = array( 
                            0 =>'sno', 
                            1 =>'categories',
                            2=> 'title',
                            3=> 'difficulty',
                            
                        );
        
        
        $totalDatauser = DB::table('certificates')
                            ->join('courses', 'courses.id', '=', 'certificates.course_id')
                            ->join('categories', 'categories.id', '=', 'courses.category_id')
                            
                            ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at) =$year)oot" ), function( $join )
                            {
                             $join->on( 'oot.user_id', '=', 'certificates.user_id' )
                                  ->on("oot.item_id","=","courses.id");
                            })
                            ->select('courses.title','courses.difficulty_id','categories.name')
                            ->where('certificates.status','1')
                            ->where('courses.track_id',$track_id)
                            ->where('certificates.user_id',base64_decode($request->input('id')))
                            ->whereyear('certificates.created_at',$year);


                            if(!empty($request->month)){
                                $month = $request->month;
                                $totalDatauser = $totalDatauser->whereIn(DB::raw('month(certificates.created_at)') , array($month));

                            }
                            
                            $totalDatauser = $totalDatauser->get();
                            
                            
        //dd(DB::getQueryLog());
        // $training= DB::table("crttrainings")
        //              ->join('crt_nomination_office', 'crt_nomination_office.crt_id', '=', 'crttrainings.id')
        //              ->join('locations', 'locations.id', '=', 'crt_nomination_office.office_id')
        //              ->leftjoin('office_order', 'office_order.training_id', '=', 'crttrainings.id')
        //              ->leftjoin('final_office_order_user', 'final_office_order_user.office_order_id', '=', 'office_order.id')
        //              ->leftjoin('user_details', 'final_office_order_user.user_id', '=', 'user_details.user_id')
        //              ->leftjoin('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        //              ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        //              ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        //              ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        //                 ->join('states', 'locations.state_id', '=', 'states.id')
        //                 ->join('years', 'crttrainings.year_id', '=', 'years.id')
        //              ->select('crttrainings.id','crttrainings.training_type', 'crttrainings.title', 'locations.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year', 'categories.name', DB::raw("get_training_user_count_by_trainings(crttrainings.id) as nominated"),DB::raw('get_designation_by_trainings(crt_designations.crt_id) as designation') )
        //              ->whereDate('crttrainings.end_date', '<', Carbon::now())
        //              ->where('crttrainings.department_id',$departmentid)
        //              ->where('crttrainings.status','1')
        //              ->where('final_office_order_user.user_id',base64_decode($request->input('id')))->groupBy('crttrainings.id')->get();
        
        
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
                $nestedData['title'] = $val->title;
                $nestedData['categories'] = $val->name;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
                $nestedData['difficulty'] = "Intermediate";
                }else{
                $nestedData['difficulty'] ="Expert";
                }
                
                $data[] = $nestedData;
                $i++;
                        }
        }
        
        // $data2 = array();
        // $j="1";
        // if(!empty($training))
        // {

        //     foreach ($training as $vals)
        //     {
        //         $nestedDatas['tsno'] = $j;
        //         $nestedDatas['ttitle'] = $vals->title;
        //         $nestedDatas['training_for'] = $vals->training_for;
        //         if($vals->training_type=="6"){
        //         $nestedDatas['training_type'] = "CRT Training";
        //         }elseif($vals->training_type=="3"){
        //         $nestedDatas['training_type'] = "Executive Briefings";
        //         }else{
        //         $nestedDatas['training_type'] = "Seminar";
        //         }
                
                
        //         $nestedDatas['tfyear'] = $vals->year;
        //         $nestedDatas['tduration'] = date("d-m-Y", strtotime($vals->start_date))." - ".date("d-m-Y", strtotime($vals->end_date));
        //         $nestedDatas['taddress'] = $vals->address;
        //         $nestedDatas['tstate'] = $vals->state;
        //         $nestedDatas['tcategories'] = $vals->name;
        //         $nestedDatas['tlevel'] = $vals->designation;
        //         if($vals->nominated==""){
        //         $nestedDatas['Total_Nominated'] = "0";
        //         }else{
        //         $nestedDatas['Total_Nominated'] = $vals->nominated;
        //         }
        //         $data2[] = $nestedDatas;
        //         $j++;

        //     }
        // }
          
        $json_data = array(
                    "draw"            => intval($request->input('draw')),  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data,
                    // "data2"            => $data2   
                    );
            
        echo json_encode($json_data);

    }





    public function getNicheCoursesDataState(Request $request)
    {
     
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

        // $courses=DB::table("sub_categories")->join('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
        // ->select('sub_categories.id as id', 'sub_categories.name as category_name', DB::raw('count(courses.id) as total_courses'))
        // ->where('sub_categories.status','1')
        // ->where('sub_categories.niche_area','1')->where('courses.published','1')->groupBy('sub_categories.id')->get();


        $nicheareaid=DB::table("sub_categories")
    ->where('sub_categories.status','1')
    ->where('sub_categories.niche_area','1')
    ->groupby('cat_id')->pluck('cat_id')->toArray();
//DB::enableQueryLog();
            $courses=DB::table("categories")->join('courses', 'categories.id', '=', 'courses.category_id')
            ->select('categories.id as id', 'categories.name as category_name', DB::raw('count(courses.id) as total_courses'))
            ->where('categories.status','1')
            ->whereIN('categories.id',$nicheareaid)->where('courses.published','1')->groupBy('categories.id')->get();

$totalData = count($courses);
$totalFiltered = $totalData; 

$data = array();
$i="1";
if(!empty($courses))
{

    foreach ($courses as $val)
    {
                    $chapters = DB::table('courses')
                    ->join('certificates', 'certificates.course_id', '=', 'courses.id')
                    ->join('users', 'certificates.user_id', '=', 'users.id')
                    ->join('user_details', 'user_details.user_id', '=', 'users.id')
                    ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                    ->join('locations', 'user_details.office_id', '=', 'locations.id')
                    ->join('states','states.id', '=', 'locations.state_id')
                    ->where('locations.parent_office_id','!=',0)
                    ->where('courses.published',"1")->where('courses.category_id',$val->id)->groupBy('courses.category_id');
                    
                    if(!empty($request->division_id)){
                        $chapters=$chapters->Where('euft.div_code',base64_decode($request->division_id));
                                               
                    }if(!empty($request->designation_id)){
                        $chapters=$chapters->Where('user_details.designation_id',base64_decode($request->designation_id));
                                               
                    }
                  
                    if(!empty($request->functionalrole_id)){
                        $chapters=$chapters->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                                
                    }
                    if(!empty($request->state_id)){
                        $chapters=$chapters->Where('locations.state_id',base64_decode($request->state_id));
                                                
                    }
                    if(!empty($request->startdate)){
                        $chapters=$chapters->WhereYear('certificates.created_at',$request->startdate);
                                                
                    }
                    
                    else{
                        $chapters = $chapters;
                    }
                    $chapters = $chapters ->count();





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






//     public function getNicheCoursesDataState(Request $request)
//     {
//         $departmentid="";
//         $userdesignationid="";
//         $userofficeid="";
        
//         $userid = auth()->user()->id;
        
//         if(isset(auth()->user()->id)){
//             $user = DB::table('user_details')->where('user_id',auth()->user()->id)
//                     ->select('office_id','designation_id','department_id')->get();
//             if(count($user) > 0){
//                 $departmentid = $user[0]->department_id;
//                 $userdesignationid = $user[0]->designation_id;
//                 $userofficeid = $user[0]->office_id;
//              }
//         }
//         $userofficedesids=array();
        
//         $track_id=base64_decode($request->input('track_id'));
        
//          $columns = array( 
//                             0 =>'sno', 
//                             1 =>'category_name',
//                             2=> 'total_courses',
//                             3=> 'participands',
//                             4=> 'id',
//                         );
//         $limit = $request->input('length');
//         $start = $request->input('start');
//         //$order = $columns[$request->input('order.0.column')];
//         $dir = $request->input('order.0.dir'); 

//         // DB::enableQueryLog();
//         $totalnicheareausercountliststate = DB::table("certificates")
//                                     ->join('users', 'users.id', '=', 'certificates.user_id')
//                                     ->join('user_details', 'user_details.user_id', '=', 'users.id')
//                                     ->join('locations', 'locations.id', '=', 'user_details.office_id')
//                                     ->where('locations.parent_office_id','!=','0')
//                                     ->where('users.active','1')
//                                     ->groupBy('user_details.user_id')
//                                     ->select('certificates.course_id')
//                                     ->get();
//         //  dd(DB::getQueryLog());
//         $course_array=array();
//         foreach ($totalnicheareausercountliststate as $value) {
//             $course_array[] = $value->course_id;
//         }
//         $totalnicheareacoursescountstate = DB::table("courses")
//                                         ->whereIn('id',$course_array)
//                                         ->where('published','1')->pluck('sub_cat_id')->toArray();
// //DB::enableQueryLog();
//         $courses=DB::table("sub_categories")->join('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')->select('sub_categories.id as id', 'sub_categories.name as category_name', DB::raw('count(courses.id) as total_courses'))->where('sub_categories.status','1')->where('sub_categories.niche_area','1')->where('courses.published','1')->whereIn('sub_categories.id',$totalnicheareacoursescountstate)->groupBy('sub_categories.id')->get();
//       //  dd(DB::getQueryLog());

//        $totalData = count($courses);
//         $totalFiltered = $totalData; 

//         $data = array();
//         $i="1";
//         if(!empty($courses))
//         {

//             foreach ($courses as $val)
//             {
//                 $chapters = DB::table('courses')->join('certificates', 'certificates.course_id', '=', 'courses.id')->where('courses.published',"1")->where('courses.sub_cat_id',$val->id)->groupBy('courses.sub_cat_id')->count();

//                 $nestedData['sno'] = $i;
//                 $nestedData['category_name'] = $val->category_name;
//                 $nestedData['total_courses'] = $val->total_courses;
//                  $nestedData['id'] = base64_encode($val->id);
//                 $nestedData['participands'] = $chapters;
                
//                 $data[] = $nestedData;
//                 $i++;

//             }
//         }
          
//         $json_data = array(
//                     "draw"            => intval($request->input('draw')),  
//                     "recordsTotal"    => intval($totalData),  
//                     "recordsFiltered" => intval($totalFiltered), 
//                     "data"            => $data   
//                     );
            
//         echo json_encode($json_data);

//     }

    public function getNicheCoursesListState(Request $request)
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
                            1 =>'title',
                            2=> 'participants',
              
                        );

        
        $limit = $request->input('length');
        $start = $request->input('start');
        
        $track_id = base64_decode($request->input('track_id'));
        //$order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir'); 

        $courses= DB::table("courses")
        ->join('sub_categories', 'sub_categories.id', '=', 'courses.sub_cat_id')
        ->select('courses.id as id','courses.title as title','courses.difficulty_id as difficulty_id')
        ->where('sub_categories.status',1)
        ->where('sub_categories.niche_area',1)
        // ->where('courses.track_id',$track_id)
        ->where('published','1')
        ->get();
// dd(DB::getQueryLog());
$totalData = count($courses);

$totalFiltered = $totalData; 

$data = array();
$i="1";
if(!empty($courses))
{

foreach ($courses as $val)
{
   

    $user=DB::table("certificates")
    ->join('users', 'certificates.user_id', '=', 'users.id')
    ->join('user_details', 'user_details.user_id', '=', 'users.id')
    ->join(DB::raw("(SELECT empcode,function_as,div_code,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
    ->join('locations', 'user_details.office_id', '=', 'locations.id')
    ->join('states','states.id', '=', 'locations.state_id')->where('locations.parent_office_id','!=','0')->where('course_id',$val->id);
    
    if(!empty($request->division_id)){
        $user=$user->Where('euft.div_code',base64_decode($request->division_id));
                               
    }if(!empty($request->designation_id)){
        $user=$user->Where('user_details.designation_id',base64_decode($request->designation_id));
                               
    }
  
    if(!empty($request->functionalrole_id)){
        $user=$user->Where('euft.function_as_id',base64_decode($request->functionalrole_id));
                                
    }
    if(!empty($request->state_id)){
        $user=$user->Where('locations.state_id',base64_decode($request->state_id));
                                
    }
    if(!empty($request->startdate)){
        $user=$user->WhereYear('certificates.created_at',$request->startdate);
                                
    }
    
    else{
        $user = $user;
    }
    $user = $user ->count();


    $nestedData['sno'] = $i;
    $nestedData['title'] = $val->title;
    $nestedData['participants'] = $user;
    $nestedData['id'] = base64_encode($val->id);
    if($val->difficulty_id=="1"){
    $nestedData['difficulty'] = "Beginner";
    }elseif($val->difficulty_id=="2"){
    $nestedData['difficulty'] = "Intermediate";
    }else{
    $nestedData['difficulty'] ="Expert";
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

    // public function getNicheUserListState(Request $request)
    // {
    //     $departmentid="";

    //    $course_id = base64_decode($request->input('id'));
    
    //     if(isset(auth()->user()->id)){
    //         $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
    //         if(count($user) > 0){
                
    //             $departmentid = $user[0]->department_id;
                
    //         }
    //     }
    //      $columns = array( 
    //                         0 =>'sno', 
    //                         1 =>'fullname',
    //                         2=> 'designation',
    //                         3=> 'functional_role',
    //                         4=>'division',
    //                         5=>'total_course',
    //                         6=>'office_name',
    //                         7=>'id',
    //                         8=>'attendend',
    //                     );
    //     $totalnicheareausercountliststate = DB::table("certificates")
    //                                 ->join('users', 'users.id', '=', 'certificates.user_id')
    //                                 ->join('user_details', 'user_details.user_id', '=', 'users.id')
    //                                 ->join('locations', 'locations.id', '=', 'user_details.office_id')
    //                                 ->where('locations.parent_office_id','!=','0')
    //                                 ->where('users.active','1')
    //                                 ->groupBy('user_details.user_id')
    //                                 ->select('certificates.course_id')
    //                                 ->get();
    //     $course_array=array();
    //     foreach ($totalnicheareausercountliststate as $value) {
    //         $course_array[] = $value->course_id;
    //     }
    //     $totalnicheareacoursescountstate = DB::table("courses")
    //                                     ->whereIn('id',$course_array)
    //                                     ->where('published','1')->pluck('sub_cat_id')->toArray();

    //     $totalnicheareacatarray = DB::table("sub_categories")
    //                             ->whereIn('id',$totalnicheareacoursescountstate)
    //                             ->where('niche_area',1)->where('status',1)->pluck('id')->toArray();

    //     $totalnicheareacoursearray = DB::table("courses")
    //                             ->whereIn('sub_cat_id',$totalnicheareacatarray)
    //                             ->where('published','1')->pluck('id')->toArray();
       
    //     $totalDatauser = DB::table("users")
    //                         ->join('user_details', 'user_details.user_id', '=', 'users.id')
    //                         ->join('designations', 'user_details.designation_id', '=', 'designations.id')
    //                         ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
    //                         ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
    //                         ->join('locations', 'user_details.office_id', '=', 'locations.id')
    //                         ->join('certificates', 'users.id', '=', 'certificates.user_id')
    //                         ->join('courses', 'courses.id', '=', 'certificates.course_id')
    //                         ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','organization_departments.department_name as division','locations.office_name')
    //                         ->where('users.active','1')
    //                         ->where('user_details.department_id',$departmentid)
    //                         ->whereIn('certificates.course_id',$totalnicheareacoursearray)
    //                         ->groupBy('users.id')->get();
                            


    //     $totalData=count($totalDatauser);
                            
    //     $totalFiltered = $totalData; 
    //     $limit = $request->input('length');
    //     $start = $request->input('start');
    //     //$order = $columns[$request->input('order.0.column')];
    //     $dir = $request->input('order.0.dir'); 

    //     $activeuser=$totalDatauser;

       
    //     $data = array();
    //     $i="1";
    //     if(!empty($activeuser))
    //     {

    //         foreach ($activeuser as $val)
    //         {
    //             $coursecompleted = DB::table("certificates")->whereIn('course_id',$totalnicheareauserlist)->where('user_id',$val->id)->count();
    //             $nestedData['sno'] = $i;
    //             $nestedData['fullname'] = $val->first_name." ".$val->last_name;
    //             $nestedData['designation'] = $val->designation;
    //             $nestedData['functional_role'] = $val->functional_role;
    //             $nestedData['division'] = $val->division;
    //             $nestedData['office_name'] = $val->office_name;
    //             $nestedData['total_courses'] = $coursecompleted;
    //             $nestedData['id'] = base64_encode($val->id);
    //             $data[] = $nestedData;
    //             $i++;
    //   }
    //     }
          
    //     $json_data = array(
    //                 "draw"            => intval($request->input('draw')),  
    //                 "recordsTotal"    => intval($totalData),  
    //                 "recordsFiltered" => intval($totalFiltered), 
    //                 "data"            => $data   
    //                 );
            
    //     echo json_encode($json_data);

    // }



    public function getNicheUserListState(Request $request)
    {
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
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
        $totalnicheareacat = DB::table("sub_categories")->where('niche_area',1)->where('status',1)->pluck('id')->toArray();

        $totalnicheareauserlist = DB::table("courses")->whereIn('sub_cat_id',$totalnicheareacat)->where('published','1')->pluck('id')->toArray();
      //  DB::enableQueryLog();
        $totalnicheareausercountlist = DB::table("certificates")
        ->join('users', 'certificates.user_id', '=', 'users.id')
        ->join('user_details', 'user_details.user_id', '=', 'users.id')
        ->join('locations', 'user_details.office_id', '=', 'locations.id')
        ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
        ->where('locations.parent_office_id', '!=' , 0)
        ->whereIn('certificates.course_id',$totalnicheareauserlist);
        

        if(!empty($request->division_id)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->Where('emp_user_function.div_code',base64_decode($request->division_id));
                                   
        }if(!empty($request->designation_id)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->Where('user_details.designation_id',base64_decode($request->designation_id));
                                   
        }
      
        if(!empty($request->functionalrole_id)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->Where('emp_user_function.function_as_id',base64_decode($request->functionalrole_id));
                                    
        }
        if(!empty($request->state_id)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->Where('locations.state_id',base64_decode($request->state_id));
                                    
        }
        if(!empty($request->startdate)){
            $totalnicheareausercountlist=$totalnicheareausercountlist->whereYear('certificates.created_at',$request->startdate);       
                  
        }
        $totalnicheareausercountlist=$totalnicheareausercountlist->groupBy('certificates.user_id')->pluck('certificates.user_id')->toArray();  
   // dd(DB::getQueryLog());
    //    DB::enableQueryLog();
        $totalDatauser = DB::table("users")
                            ->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            // ->join('department_role', 'user_details.organisationaldept_role', '=', 'department_role.id')
                            // ->join('organization_departments', 'user_details.organisationaldept_id', '=', 'organization_departments.id')
                            ->join(DB::raw("(SELECT empcode,function_as,div_code,div_name,function_as_id FROM emp_user_function group by empcode) as euft"), 'users.emp_code', '=', 'euft.empcode')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->join('certificates', 'users.id', '=', 'certificates.user_id')
                            ->join('courses', 'courses.id', '=', 'certificates.course_id')
                            ->select('users.id as id','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','euft.div_name as division','locations.office_name')
                            ->where('users.active','1')
                            ->where('locations.parent_office_id', '!=' , 0)
                            ->where('user_details.department_id',$departmentid)
                            ->whereIn('users.id',$totalnicheareausercountlist)
                            ->groupBy('users.id')->get();

                            
                           
                            
// dd(DB::getQueryLog());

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
                $coursecompleted = DB::table("certificates")->whereIn('course_id',$totalnicheareauserlist)->where('user_id',$val->id);
                if($request->startdate!='All Year'){
                    $coursecompleted=$coursecompleted->whereYear('certificates.created_at',$request->startdate); 
                                                    
                       }
                       $coursecompleted=$coursecompleted->count();
                $othercoursecompleted = DB::table("certificates")->where('user_id',$val->id);
                if($request->startdate!='All Year'){
                    $othercoursecompleted=$othercoursecompleted->whereYear('certificates.created_at',$request->startdate); 
                                                    
                       }
                       $othercoursecompleted=$othercoursecompleted->count();

                $nestedData['sno'] = $i;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['designation'] = $val->designation;
                // $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
                $nestedData['office_name'] = $val->office_name;
                $nestedData['total_courses'] = $coursecompleted;
                $nestedData['other_courses'] = $othercoursecompleted-$coursecompleted;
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

    public function liveuserpanindia(Request $request)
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
                            1=>'state',
                            2 =>'fullname',
                            3=> 'designation',
                            4=> 'functional_role',
                            5=>'division',
                          
                        );

        $totalDatauser = DB::table("users")->join('user_details', 'user_details.user_id', '=', 'users.id')
                            ->join('designations', 'user_details.designation_id', '=', 'designations.id')
                            ->join('emp_user_function', 'users.emp_code', '=', 'emp_user_function.empcode')
                            ->join('online_user', 'users.id', '=', 'online_user.user_id')
                            ->join('locations', 'user_details.office_id', '=', 'locations.id')
                            ->leftjoin('states', 'locations.state_id', '=', 'states.id')
                            ->select('users.id as id','users.emp_code as emp_code','users.first_name as first_name','users.last_name as last_name', 'designations.designation as designation','emp_user_function.function_as as functional_role','emp_user_function.div_name as division','states.state')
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
                $nestedData['state'] =  $val->state;
                $nestedData['fullname'] = $val->first_name." ".$val->last_name;
                $nestedData['emp_code'] = $val->emp_code;
             $nestedData['designation'] = $val->designation;
                $nestedData['functional_role'] = $val->functional_role;
                $nestedData['division'] = $val->division;
              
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



    public function getTotalnicheTrainingData(Request $request)
    {
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $verti = $request->vertical;
        //$stateid=base64_decode($request->state_id);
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
        $dir = $request->input('order.0.dir');

        // DB::enableQueryLog();
        $nichecategory= DB::table("categories")
        ->join('sub_categories', 'categories.id', '=', 'sub_categories.cat_id')
        ->where('sub_categories.niche_area','1')
        ->pluck('categories.id')
        ->toArray();

        // dd(DB::getQueryLog());


        // DB::enableQueryLog();
        $training = DB::table("crttrainings")
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('states', 'crttrainings.state_id', '=', 'states.id')
        ->join('years', 'crttrainings.year_id', '=', 'years.id')
        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        ->join('locations','user_details.office_id','=','locations.id')
        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
        ->where('crttrainings.training_type','6')
        ->where('crttrainings.training_for','PAN India')
        ->where('crttrainings.department_id',$departmentids)
        ->where('crttrainings.status','1')
        ->whereIN('crttrainings.category_id',$nichecategory);
       


         if($request->startdate!="all"){
             $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->startdate));
            // dd($training->get());
                                                                
        }
        if(!empty($request->vertical)){
            if($request->vertical !="all"){
                $training=$training->Where('crttrainings.category_id',$request->vertical);
                //dd($request->vertical);                                                       
             }
        }
        if(!empty($request->state_id)){
            $training=$training->where('locations.state_id',base64_decode($request->state_id));
                                                                        
        }
        $training = $training->orderBy('crttrainings.start_date','DESC')->groupBy('crttrainings.id')->get();

//dd(DB::getQueryLog());

        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
            //  DB::enableQueryLog();
                $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join('attendances','attendances_history.attendance_id','attendances.id')
                ->join('user_details','attendances_history.user_id','user_details.user_id')
                ->join('locations','locations.id','user_details.office_id')
                ->where('attendances_history.present',1)
                ->where('attendances.training_id',$val->id);

                if(!empty($request->state_id)){
                    $attendance=$attendance->where('locations.state_id',base64_decode($request->state_id)); 
                }
                $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                $attendance=$attendance->count();
         
                $resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");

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
                if($attendance == 0){
                    $nestedData['Total_Nominated'] = "NA";
                }else{
                    $nestedData['Total_Nominated'] = $attendance;
                }
                $nestedData['resstate'] = $resourcecity[0]->resstate;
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

    
    public function getTotalnicheTrainingDatahq(Request $request)
    {
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $stateid=base64_decode($request->state_id);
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
        $dir = $request->input('order.0.dir');

        // DB::enableQueryLog();
        $nichecategory= DB::table("categories")
        ->join('sub_categories', 'categories.id', '=', 'sub_categories.cat_id')
        ->where('sub_categories.niche_area','1')
        ->pluck('categories.id')
        ->toArray();

        // dd(DB::getQueryLog());


        // DB::enableQueryLog();
        $training = DB::table("crttrainings")
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('states', 'crttrainings.state_id', '=', 'states.id')
        ->join('years', 'crttrainings.year_id', '=', 'years.id')
        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        ->join('locations','user_details.office_id','=','locations.id')
        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
        ->where('crttrainings.training_type','6')
        ->where('crttrainings.training_for','head Quarter')
        ->where('crttrainings.department_id',$departmentids)
        ->where('crttrainings.status','1')
        ->whereIN('crttrainings.category_id',$nichecategory);
       
        

        if($request->startdate!="all"){
            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->startdate));
           // dd($training->get());
                                                               
       }
       if(!empty($request->vertical)){
           if($request->vertical !="all"){
               $training=$training->Where('crttrainings.category_id',$request->vertical);
               //dd($request->vertical);                                                       
            }
       }
       if(!empty($request->state_id)){
           $training=$training->where('locations.state_id',base64_decode($request->state_id));
                                                                       
       }
       $training = $training->orderBy('crttrainings.start_date','DESC')->groupBy('crttrainings.id')->get();

//dd(DB::getQueryLog());

        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
            //  DB::enableQueryLog();
                $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join('attendances','attendances_history.attendance_id','attendances.id')
                ->join('user_details','attendances_history.user_id','user_details.user_id')
                ->join('locations','locations.id','user_details.office_id')
                ->where('attendances_history.present',1)
                ->where('attendances.training_id',$val->id);
                if(!empty($stateid)){
                    $attendance=$attendance->where('locations.state_id',$stateid); 
                }
                $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                $attendance=$attendance->count();
         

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
                $nestedData['Total_Nominated'] = $attendance;
                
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


    
    public function getTotalnicheTrainingDatastate(Request $request)
    {
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $stateid=base64_decode($request->state_id);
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
        $dir = $request->input('order.0.dir');

        // DB::enableQueryLog();
        $nichecategory= DB::table("categories")
        ->join('sub_categories', 'categories.id', '=', 'sub_categories.cat_id')
        ->where('sub_categories.niche_area','1')
        ->groupBy('sub_categories.cat_id')
        ->pluck('sub_categories.cat_id')
        ->toArray();
        
        //dd($nichecategory);
        // dd(DB::getQueryLog());


        // DB::enableQueryLog();
        $training = DB::table("crttrainings")
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('states', 'crttrainings.state_id', '=', 'states.id')
        ->join('years', 'crttrainings.year_id', '=', 'years.id')
        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        ->join('locations','user_details.office_id','=','locations.id')
        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw('get_designation_by_training(crt_designations.crt_id) as designation') )
        ->where('crttrainings.training_type','6')
        ->where('crttrainings.training_for','State')
        ->where('crttrainings.department_id',$departmentids)
        ->where('crttrainings.status','1')
        ->whereIN('crttrainings.category_id',$nichecategory);
       
        

        if($request->startdate!="all"){
            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->startdate));
           // dd($training->get());
                                                               
       }
       if(!empty($request->vertical)){
           if($request->vertical !="all"){
               $training=$training->Where('crttrainings.category_id',$request->vertical);
               //dd($request->vertical);                                                       
            }
       }
       if(!empty($request->state_id)){
           $training=$training->where('locations.state_id',base64_decode($request->state_id));
                                                                       
       }
       $training = $training->orderBy('crttrainings.start_date','DESC')->groupBy('crttrainings.id')->get();
//dd(DB::getQueryLog());

        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
            //  DB::enableQueryLog();
                $attendance = DB::table('attendances_history')->select(DB::raw('DISTINCT attendances_history.user_id as total' ))
                ->join('attendances','attendances_history.attendance_id','attendances.id')
                ->join('user_details','attendances_history.user_id','user_details.user_id')
                ->join('locations','locations.id','user_details.office_id')
                ->where('attendances_history.present',1)
                ->where('attendances.training_id',$val->id);
                if(!empty($stateid)){
                    $attendance=$attendance->where('locations.state_id',$stateid); 
                }
                $attendance=$attendance ->groupBy('attendances_history.user_id')->get();
                $attendance=$attendance->count();
         
                $resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");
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
                if($attendance == 0){
                    $nestedData['Total_Nominated'] = "NA";
                }else{
                    $nestedData['Total_Nominated'] = $attendance;
                }
                $nestedData['resstate'] = $resourcecity[0]->resstate;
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

    public function getstateTopCoursesData(Request $request)
    {
      
        $departmentid="";
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
                
        if(!empty($request->input('division_id'))){
            $divisionid=$request->input('division_id');
        }else{
            $divisionid="0";
        }


        if(!empty($request->input('designation_id'))){
            $designationid=$request->input('designation_id');
        }else{
            $designationid="0";
        }

        if(!empty($request->input('functionalrole_id'))){
            $functionalroleid=$request->input('functionalrole_id');
        }else{
            $functionalroleid="0";
        }

        if(!empty($request->input('user_id'))){
            $userid=$request->input('user_id');
        }else{
            $userid="0";
        }
        
        $track_id=base64_decode($request->input('track_id'));
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                
                $departmentid = $user[0]->department_id;
                
            }
        }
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

            $nichquserarray = User::join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
						->join('states','states.id', '=', 'locations.state_id')
                        ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                        ->where('user_details.department_id',$departmentid)
                        ->where('active', '=', 1)
                        ->where('locations.parent_office_id', '!=', 0)
						->where('states.id', '!=', 44)
                        // ->where('designations.parent_designation_id', '!=', 0)
                        
                        ->groupby('user_details.user_id')
                        ->pluck('user_details.user_id')
                        ->toArray();

            // $certificat = DB::table('certificates')->select('course_id')
            //             ->groupBy('course_id')
            //             ->whereIn('user_id',$nichquserarray)
            //             ->where('status','1')->limit(10)->get();

                        $certificat = DB::table('certificates')
                        ->join('courses', 'courses.id', '=', 'certificates.course_id')
                        ->select('certificates.course_id as course_id',DB::raw('COUNT(certificates.course_id) as course_count'))
                        ->groupBy('certificates.course_id')
                        ->orderBy('course_count','DESC')
                        ->where('certificates.status','1')
                        ->whereIn('certificates.user_id',$nichquserarray)
                        ->where('courses.track_id',$track_id)
                        ->whereYear('certificates.created_at',$startdate)
                        ->limit(10);

                        if(!empty($request->month)){
                            $month = $request->month;
                            $certificat = $certificat->whereIn(DB::raw('month(certificates.created_at)') , array($month));
            
                        }
                        
                        $certificat = $certificat->get();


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
                            
                            // ->where('categories.track_id',$track_id)
                            ->get();



       $totalData = count($courses);
        $totalFiltered = $totalData;

        $data = array();
        $i="1";
        if(!empty($courses))
        {

            foreach ($courses as $val)
            {
                $usercomplete=DB::table('certificates')->where('course_id',$val->id)->whereIn('user_id',$nichquserarray) ->whereYear('certificates.created_at',$startdate)
                ->where('certificates.status','1');
                if(!empty($request->month)){
                    $month = $request->month;
                    $usercomplete = $usercomplete->whereIn(DB::raw('month(certificates.created_at)') , array($month));
    
                }
                
                $usercomplete = $usercomplete->count();

                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                if($val->difficulty_id=="1"){
                $nestedData['difficulty'] = "Beginner";
                }elseif($val->difficulty_id=="2"){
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


    public function gettotpanwebinars(Request $request)
    {
		$year=date('Y');
		$departmentid="";
		$course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')
            ->where('user_id',auth()->user()->id)->select('department_id')->get();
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
    
     // DB::enableQueryLog();
      //  $totalDatauser = DB::table("webinar_speakers_tbl")
        //                    ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject','technology_category')
			//				->whereYear('present_date',$year)
             //               ->orderBy('present_date','desc')
            //              ->get(); 
						  
						$totalDatauser = DB::table("webinar_speakers_tbl")
                          ->leftjoin('users', 'users.emp_code', '=', 'webinar_speakers_tbl.emp_code')
                          ->leftjoin('user_details', 'users.id', '=', 'user_details.user_id')
                          ->leftjoin('locations', 'locations.id', '=', 'user_details.office_id')
                          ->leftjoin('states', 'locations.state_id', '=', 'states.id')
                          ->select('present_date','present_by','desg_desc', 'webinar_speakers_tbl.emp_code','email_id','technology_category','Subject','states.state','locations.office_name')
					//->whereYear('present_date',$year)
						  ->whereDate('present_date', '<=', Carbon::now())
                          ->orderBy('present_date','desc')
                          ->get();		  
 // dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $date=date_create($val->present_date);
               $present_date=date_format($date,"d/m/Y");

                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
				$nestedData['technology_category'] = $val->technology_category;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                // $nestedData['functional_role'] = $val->functional_role;
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['Subject'] = $val->Subject;
                $nestedData['present_date'] = $present_date;
				$nestedData['state'] = $val->state;
                $nestedData['office_name'] =$val->office_name;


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



    public function getupcomingpanwebinars(Request $request)
    {
        $currenthour= date_format(Carbon::now(),"H");
		$year=date('Y');
       
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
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
    
    //    DB::enableQueryLog();
    if($currenthour >=14){
        $totalDatauser = DB::table("webinar_speakers_tbl")
        
        ->select('present_date','present_by','desg_desc', 'webinar_speakers_tbl.emp_code','email_id','Subject','technology_category','states.state','locations.office_name')
		   ->leftjoin('users', 'users.emp_code', '=', 'webinar_speakers_tbl.emp_code')
                          ->leftjoin('user_details', 'users.id', '=', 'user_details.user_id')
                          ->leftjoin('locations', 'locations.id', '=', 'user_details.office_id')
                          ->leftjoin('states', 'locations.state_id', '=', 'states.id')
                            ->whereDate('present_date', '>', Carbon::now())
							->whereYear('present_date',$year)
                            ->orderBy('present_date','asc')
                          ->get(); 
						  
						  
						  
						  
						  
    }
    else{
        $totalDatauser = DB::table("webinar_speakers_tbl")
       
        ->select('present_date','present_by','desg_desc', 'webinar_speakers_tbl.emp_code','email_id','Subject','technology_category','states.state','locations.office_name')
		->leftjoin('users', 'users.emp_code', '=', 'webinar_speakers_tbl.emp_code')
                          ->leftjoin('user_details', 'users.id', '=', 'user_details.user_id')
                          ->leftjoin('locations', 'locations.id', '=', 'user_details.office_id')
						   ->leftjoin('states', 'locations.state_id', '=', 'states.id')
                            ->whereDate('present_date', '>=', Carbon::now())
							->whereYear('present_date',$year)
                            ->orderBy('present_date','asc')
                          ->get();
    }
//  dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $date=date_create($val->present_date);
                $present_date=date_format($date,"d/m/Y");
                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
				$nestedData['technology_category'] = $val->technology_category;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                // $nestedData['functional_role'] = $val->functional_role;
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['Subject'] = $val->Subject;
                $nestedData['present_date'] = $present_date;
				  $nestedData['state'] = $val->state;
                $nestedData['office_name'] =$val->office_name;
            
             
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


    
    public function getpresentedpanwebinars(Request $request)
    {
        // dd(Carbon::now()->subDays(1));
       $year=date('Y');
   $currenthour= date_format(Carbon::now(),"H");
   
       
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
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
   
    //    DB::enableQueryLog();
    if($currenthour >= 14){
        $totalDatauser = DB::table("webinar_speakers_tbl")
       
        ->select('present_date','present_by','desg_desc', 'webinar_speakers_tbl.emp_code','email_id','Subject','technology_category','states.state','locations.office_name')
		    ->leftjoin('users', 'users.emp_code', '=', 'webinar_speakers_tbl.emp_code')
                          ->leftjoin('user_details', 'users.id', '=', 'user_details.user_id')
                          ->leftjoin('locations', 'locations.id', '=', 'user_details.office_id')
                          ->leftjoin('states', 'locations.state_id', '=', 'states.id')
                            ->whereDate('present_date', '<', Carbon::now()->addDays(1))
                            ->orderBy('present_date','desc')
							->whereYear('present_date',$year)
                          ->get(); 

    }else{
        $totalDatauser = DB::table("webinar_speakers_tbl")
      
        ->select('present_date','present_by','desg_desc', 'webinar_speakers_tbl.emp_code','email_id','Subject','technology_category','states.state','locations.office_name')
		    ->leftjoin('users', 'users.emp_code', '=', 'webinar_speakers_tbl.emp_code')
                          ->leftjoin('user_details', 'users.id', '=', 'user_details.user_id')
                          ->leftjoin('locations', 'locations.id', '=', 'user_details.office_id')
                          ->leftjoin('states', 'locations.state_id', '=', 'states.id')
                            ->whereDate('present_date', '<', Carbon::now())
							->whereYear('present_date',$year)
                            ->orderBy('present_date','desc')
                          ->get(); 
    }
//  dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $date=date_create($val->present_date);
                $present_date=date_format($date,"d/m/Y");
                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
				$nestedData['technology_category'] = $val->technology_category;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
               
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['Subject'] = $val->Subject;
                $nestedData['present_date'] = $present_date;
                $nestedData['state'] = $val->state;
                $nestedData['office_name'] =$val->office_name;
             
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



    public function gettoptenpresenter(Request $request)
    {
		$year=date('Y');
        // dd(Carbon::now()->subDays(1));
       
   $currenthour= date_format(Carbon::now(),"H");
  
       
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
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
   
     //  DB::enableQueryLog();
    $totalDatauser=DB::select("select present_by,count(emp_code) as total,emp_code,email_id,desg_desc from webinar_speakers_tbl where year(present_date)=$year group by emp_code order by count(emp_code) desc limit 10");
	
 //dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
               
                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
			
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                // $nestedData['functional_role'] = $val->functional_role;
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['total'] = $val->total;
              
             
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
	
	
    public function gettothqwebinars(Request $request)
    {
    
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')
            ->where('user_id',auth()->user()->id)->select('department_id')->get();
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
    
     //   DB::enableQueryLog();
        $totalDatauser = DB::table("webinar_speakers_tbl")
        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
        ->where('place_of_posting', '!=', 'NCT of Delhi')
        ->where('state', '=', 'delhi')
        ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
        ->orderBy('present_date','desc')->get(); 
 // dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $date=date_create($val->present_date);
               $present_date=date_format($date,"d/m/Y");

                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                // $nestedData['functional_role'] = $val->functional_role;
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['Subject'] = $val->Subject;
                $nestedData['present_date'] = $present_date;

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

    public function getpresentedhqwebinars(Request $request)
    {
   $currenthour= date_format(Carbon::now(),"H");
   
       
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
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
   
    //    DB::enableQueryLog();
    if($currenthour >= 14){
        $totalDatauser = DB::table("webinar_speakers_tbl")
        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
        ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
                            ->whereDate('present_date', '<', Carbon::now()->addDays(1))
                            ->where('place_of_posting', '!=', 'NCT of Delhi')
                            ->where('state', '=', 'delhi')
                            ->orderBy('present_date','desc')
                          ->get(); 

    }else{
        $totalDatauser = DB::table("webinar_speakers_tbl")
        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
        ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
                            ->whereDate('present_date', '<', Carbon::now())
                            ->where('place_of_posting', '!=', 'NCT of Delhi')
                            ->where('state', '=', 'delhi')
                            ->orderBy('present_date','desc')
                          ->get(); 
    }
//  dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $date=date_create($val->present_date);
                $present_date=date_format($date,"d/m/Y");
                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                // $nestedData['functional_role'] = $val->functional_role;
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['Subject'] = $val->Subject;
                $nestedData['present_date'] = $present_date;
              
             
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


    public function getupcominghqwebinars(Request $request)
    {
        $currenthour= date_format(Carbon::now(),"H");
       
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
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
    
    //    DB::enableQueryLog();
    if($currenthour >=14){
        $totalDatauser = DB::table("webinar_speakers_tbl")
        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
        ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
                            ->whereDate('present_date', '>', Carbon::now())
                            ->where('place_of_posting', '!=', 'NCT of Delhi')
                            ->where('state', '=', 'delhi')
                            ->orderBy('present_date','asc')
                          ->get(); 
    }
    else{
        $totalDatauser = DB::table("webinar_speakers_tbl")
        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
        ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
                            ->whereDate('present_date', '>=', Carbon::now())
                            ->where('place_of_posting', '!=', 'NCT of Delhi')
                            ->where('state', '=', 'delhi')
                            ->orderBy('present_date','asc')
                          ->get();
    }
//  dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $date=date_create($val->present_date);
                $present_date=date_format($date,"d/m/Y");
                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                // $nestedData['functional_role'] = $val->functional_role;
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['Subject'] = $val->Subject;
                $nestedData['present_date'] = $present_date;
            
             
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
    public function gettoptenpresenterhq(Request $request)
    {
        // dd(Carbon::now()->subDays(1));
       
   $currenthour= date_format(Carbon::now(),"H");
  
       
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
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
   
    //    DB::enableQueryLog();
    $totalDatauser=DB::select("select present_by,count(emp_code) as total,emp_code,email_id,desg_desc from webinar_speakers_tbl join digital_user_details on digital_user_details.empcode=webinar_speakers_tbl.emp_code where place_of_posting!='NCT of Delhi' and state='delhi' group by emp_code order by count(emp_code) desc limit 10;");

//  dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
               
                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                // $nestedData['functional_role'] = $val->functional_role;
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['total'] = $val->total;
              
             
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










    public function gettotstatewebinars(Request $request)
    {
    
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')
            ->where('user_id',auth()->user()->id)->select('department_id')->get();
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
    
     //   DB::enableQueryLog();
        $totalDatauser = DB::table("webinar_speakers_tbl")
        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
       
        ->where('state', '!=', 'delhi')
        ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
        ->orderBy('present_date','desc')->get(); 
 // dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $date=date_create($val->present_date);
               $present_date=date_format($date,"d/m/Y");

                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                // $nestedData['functional_role'] = $val->functional_role;
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['Subject'] = $val->Subject;
                $nestedData['present_date'] = $present_date;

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

    public function getpresentedstatewebinars(Request $request)
    {
   $currenthour= date_format(Carbon::now(),"H");
   
       
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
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
   
    //    DB::enableQueryLog();
    if($currenthour >= 14){
        $totalDatauser = DB::table("webinar_speakers_tbl")
        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
        ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
                            ->whereDate('present_date', '<', Carbon::now()->addDays(1))
                           
                            ->where('state', '!=', 'delhi')
                            ->orderBy('present_date','desc')
                          ->get(); 

    }else{
        $totalDatauser = DB::table("webinar_speakers_tbl")
        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
        ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
                            ->whereDate('present_date', '<', Carbon::now())
                            ->where('state', '!=', 'delhi')
                            ->orderBy('present_date','desc')
                          ->get(); 
    }
//  dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $date=date_create($val->present_date);
                $present_date=date_format($date,"d/m/Y");
                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                // $nestedData['functional_role'] = $val->functional_role;
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['Subject'] = $val->Subject;
                $nestedData['present_date'] = $present_date;
              
             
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


    public function getupcomingstatewebinars(Request $request)
    {
        $currenthour= date_format(Carbon::now(),"H");
       
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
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
    
    //    DB::enableQueryLog();
    if($currenthour >=14){
        $totalDatauser = DB::table("webinar_speakers_tbl")
        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
        ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
                            ->whereDate('present_date', '>', Carbon::now())
                         
                            ->where('state', '!=', 'delhi')
                            ->orderBy('present_date','asc')
                          ->get(); 
    }
    else{
        $totalDatauser = DB::table("webinar_speakers_tbl")
        ->join('digital_user_details', 'webinar_speakers_tbl.emp_code', '=', 'digital_user_details.empcode')
        ->select('present_date','present_by','desg_desc', 'emp_code','email_id','Subject')
                            ->whereDate('present_date', '>=', Carbon::now())
                           
                            ->where('state', '!=', 'delhi')
                            ->orderBy('present_date','asc')
                          ->get();
    }
//  dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
                $date=date_create($val->present_date);
                $present_date=date_format($date,"d/m/Y");
                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                // $nestedData['functional_role'] = $val->functional_role;
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['Subject'] = $val->Subject;
                $nestedData['present_date'] = $present_date;
            
             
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
    public function gettoptenpresenterstate(Request $request)
    {
        // dd(Carbon::now()->subDays(1));
       
   $currenthour= date_format(Carbon::now(),"H");
  
       
    $departmentid="";

       $course_id = base64_decode($request->input('id'));
    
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
   
    //    DB::enableQueryLog();
    $totalDatauser=DB::select("select present_by,count(emp_code) as total,emp_code,email_id,desg_desc from webinar_speakers_tbl join digital_user_details on digital_user_details.empcode=webinar_speakers_tbl.emp_code where state!='delhi' group by emp_code order by count(emp_code) desc limit 10;");

//  dd(DB::getQueryLog());

        $totalData=count($totalDatauser);
                            
        $totalFiltered = $totalData; 
       

        $activeuser=$totalDatauser;

       
        $data = array();
        $i="1";
        if(!empty($activeuser))
        {

            foreach ($activeuser as $val)
            {
               
                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                // $nestedData['functional_role'] = $val->functional_role;
              
                $nestedData['email_id'] = $val->email_id;
                $nestedData['total'] = $val->total;
              
             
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




    public function getstatedesigData(Request $request)
    {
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
                    ->where('user_details.office_id',$userofficeid)->groupBy('user_details.designation_id')->get();
        foreach($nicuseroffice as $office){
            $userofficedesids[]=$office->designation_id;
        }
        
        $parentiddata = DB::table('locations')->where('id',$userofficeid)
                    ->select('id','parent_office_id')->first();
        
        $parentid = $parentiddata->parent_office_id;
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
    
        // $courses=DB::table("sub_categories")->join('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
        //         ->select('sub_categories.id as id', 'sub_categories.name as category_name', DB::raw('count(courses.id) as total_courses'))
        //         ->where('sub_categories.status','1')
        //         ->where('sub_categories.niche_area','1')->where('courses.published','1')->groupBy('sub_categories.id')->get();
       
      
    // DB::enableQueryLog();
             
    // dd(DB::getQueryLog());

    $statedesigdetails=DB::select("select state_name,count(*) as tot,count((case when(mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl) >= 1 then
    user_details_2021.empcode else null end)) as mandatorycompleted2021,count((case when(mdp_mandatory_courses_prog-mdp_mandatory_courses_compl + tdp_mandatory_courses_prog + tdp_mandatory_courses_asperworkarea_progress) >= 1 and(mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl < 1) then
    user_details_2021.empcode else null end)) as mandatoryprogress2021 FROM `user_details_2021` where designation in
    ('Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F','Scientist-G') group by state_name order by state_name");
      
    
       $totalData = count($statedesigdetails);
        $totalFiltered = $totalData; 
    
        $data = array();
        $i="1";
        if(!empty($statedesigdetails))
        {
    
            foreach ($statedesigdetails as $val)
            {
                $totusers=$val->tot;
                $mandatorycompleted=$val->mandatorycompleted2021;
                $mandatoryprogress=$val->mandatoryprogress2021;
                $mandatoryprogress2021= $mandatoryprogress;
                $mandatoryincompleted2021= $totusers-($mandatorycompleted+$mandatoryprogress2021);
                $nestedData['sno'] = $i;
                $nestedData['state'] = $val->state_name;
                $nestedData['tot'] = $val->tot;
                $nestedData['mandatorycompleted2021'] = $val->mandatorycompleted2021;
                $nestedData['mandatoryprogress2021'] = $mandatoryprogress2021;
                $nestedData['mandatoryincompleted2021'] = $mandatoryincompleted2021;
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
    

    public function getstatedesigDatastate(Request $request)
    {
       $url=$request->url_route;
     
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
                    ->where('user_details.office_id',$userofficeid)->groupBy('user_details.designation_id')->get();
        foreach($nicuseroffice as $office){
            $userofficedesids[]=$office->designation_id;
        }
        
        $parentiddata = DB::table('locations')->where('id',$userofficeid)
                    ->select('id','parent_office_id')->first();
        
        $parentid = $parentiddata->parent_office_id;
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
       
        $dir = $request->input('order.0.dir'); 
    if($url=="https://localhost/elearnprod/public/user/hq_desigwise_courses"){
    $statedesigdetails=DB::select("select state_name,count(*) as tot,count((case when(mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl) >= 1 then
    user_details_2021.empcode else null end)) as mandatorycompleted2021,count((case when(mdp_mandatory_courses_prog-mdp_mandatory_courses_compl + tdp_mandatory_courses_prog + tdp_mandatory_courses_asperworkarea_progress) >= 1 and(mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl < 1) then
    user_details_2021.empcode else null end)) as mandatoryprogress2021 FROM `user_details_2021` where state_id=44 and designation in
    ('Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F','Scientist-G') group by state_name order by state_name");
    }else{
        $statedesigdetails=DB::select("select state_name,count(*) as tot,count((case when(mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl) >= 1 then
        user_details_2021.empcode else null end)) as mandatorycompleted2021,count((case when( mdp_mandatory_courses_prog-mdp_mandatory_courses_compl + tdp_mandatory_courses_prog + tdp_mandatory_courses_asperworkarea_progress) >= 1 and(mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl < 1) then
        user_details_2021.empcode else null end)) as mandatoryprogress2021 FROM `user_details_2021` where state_id!=44 and designation in
        ('Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F','Scientist-G') group by state_name order by state_name");
       

    }
    
       $totalData = count($statedesigdetails);
        $totalFiltered = $totalData; 
    
        $data = array();
        $i="1";
        if(!empty($statedesigdetails))
        {
    
            foreach ($statedesigdetails as $val)
            {
                $totusers=$val->tot;
                $mandatorycompleted=$val->mandatorycompleted2021;
                $mandatoryprogress=$val->mandatoryprogress2021;
                $mandatoryprogress2021= $mandatoryprogress;
                $mandatoryincompleted2021= $totusers-($mandatorycompleted+$mandatoryprogress2021);
                $nestedData['sno'] = $i;
                $nestedData['state'] = $val->state_name;
                $nestedData['tot'] = $val->tot;
                $nestedData['mandatorycompleted2021'] = $val->mandatorycompleted2021;
                $nestedData['mandatoryprogress2021'] = $mandatoryprogress2021;
                $nestedData['mandatoryincompleted2021'] = $mandatoryincompleted2021;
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


 public function getstatedesigDatahq(Request $request)
    {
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
                    ->where('user_details.office_id',$userofficeid)->groupBy('user_details.designation_id')->get();
        foreach($nicuseroffice as $office){
            $userofficedesids[]=$office->designation_id;
        }
        
        $parentiddata = DB::table('locations')->where('id',$userofficeid)
                    ->select('id','parent_office_id')->first();
        
        $parentid = $parentiddata->parent_office_id;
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
    
        // $courses=DB::table("sub_categories")->join('courses', 'sub_categories.id', '=', 'courses.sub_cat_id')
        //         ->select('sub_categories.id as id', 'sub_categories.name as category_name', DB::raw('count(courses.id) as total_courses'))
        //         ->where('sub_categories.status','1')
        //         ->where('sub_categories.niche_area','1')->where('courses.published','1')->groupBy('sub_categories.id')->get();
       
      
    // DB::enableQueryLog();
             
    // dd(DB::getQueryLog());

    $statedesigdetails=DB::select("select state_name,count(*) as tot,count((case when(mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl) >= 1 then
    user_details_2021.empcode else null end)) as mandatorycompleted2021,count((case when(mdp_mandatory_courses_prog-mdp_mandatory_courses_compl + tdp_mandatory_courses_prog + tdp_mandatory_courses_asperworkarea_progress) >= 1 and(mdp_mandatory_courses_compl + tdp_mandatory_courses_compl + tdp_mandatory_courses_asperworkarea_compl < 1) then
    user_details_2021.empcode else null end)) as mandatoryprogress2021 FROM `user_details_2021` where state_name='Delhi HQ' and designation in
    ('Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F','Scientist-G') group by state_name order by state_name");
      
    
       $totalData = count($statedesigdetails);
        $totalFiltered = $totalData; 
    
        $data = array();
        $i="1";
        if(!empty($statedesigdetails))
        {
    
            foreach ($statedesigdetails as $val)
            {
                $totusers=$val->tot;
                $mandatorycompleted=$val->mandatorycompleted2021;
                $mandatoryprogress=$val->mandatoryprogress2021;
                $mandatoryprogress2021= $mandatoryprogress;
                $mandatoryincompleted2021= $totusers-($mandatorycompleted+$mandatoryprogress2021);
                $nestedData['sno'] = $i;
                $nestedData['state'] = $val->state_name;
                $nestedData['tot'] = $val->tot;
                $nestedData['mandatorycompleted2021'] = $val->mandatorycompleted2021;
                $nestedData['mandatoryprogress2021'] = $mandatoryprogress2021;
                $nestedData['mandatoryincompleted2021'] = $mandatoryincompleted2021;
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
	
	 public function getOngoingTrainingData(Request $request)
    {
        $departmentids="";
        if(isset(auth()->user()->id)){
            $user = DB::table('user_details')->where('user_id',auth()->user()->id)->select('department_id')->get();
            if(count($user) > 0){
                $departmentids = $user[0]->department_id;
            }
        }
        
        $currentDate = date('Y-m-d');
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $stateid=base64_decode($request->state_id);

        $track_id=base64_decode($request->input('track_id'));
        if($track_id=='2'){
        $track_id=[2,3];
        } else{
            $track_id=explode(" ",$track_id); 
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
        
        $dir = $request->input('order.0.dir'); 
 //DB::enableQuerylog();
        $training = DB::table("crttrainings")
        ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
        ->join('states', 'crttrainings.state_id', '=', 'states.id')
        ->join('years', 'crttrainings.year_id', '=', 'years.id')
        ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
        ->join('designations', 'crt_designations.designation_id', '=', 'designations.id')
        ->join('user_details', 'crt_designations.designation_id', '=', 'user_details.designation_id')
        ->join('locations','user_details.office_id','=','locations.id')
        ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
        ->select('crttrainings.id', 'crttrainings.title', 'crttrainings.state_id', 'crttrainings.venue_id', 'crttrainings.training_for', 'venues.address', 'states.state','crttrainings.start_date','crttrainings.end_date','years.year' , 'categories.name',DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',1) as startdesignation"),DB::raw("SUBSTRING_INDEX(GROUP_CONCAT(DISTINCT crt_designations.designation_id order by crt_designations.designation_id),',',-1) as enddesignation") )
        ->whereIn('crttrainings.training_type',[6,7])
        ->whereDate('crttrainings.start_date', '<=', $currentDate)
        ->whereDate('crttrainings.end_date', '>=', $currentDate)
        ->where('crttrainings.training_for','PAN India')
        ->where('crttrainings.department_id',$departmentids)
        ->where('crttrainings.status','1')
        ->whereIN('crttrainings.track_id',$track_id);
        

        if(base64_decode($request->year)!="all"){
            $training=$training->Whereyear('crttrainings.start_date',base64_decode($request->year));
                                                                        
        }
        if($request->vertical!="all"){
            $training=$training->Where('crttrainings.category_id',$request->vertical);
                                                                        
         }
        if(!empty($stateid)){
            $training=$training->where('locations.state_id',base64_decode($request->state_id));
                                                                        
        }
        else{
            $training = $training;
        }
        $training = $training->orderBy('crttrainings.start_date','DESC')->groupBy('crttrainings.id')->get();
        
     //dd(DB::getQueryLog());
        
        
        $totalData = count($training);
        $totalFiltered = $totalData; 
       
        $data = array();
        $i="1";
        if(!empty($training))
        {

            foreach ($training as $val)
            {   
			$resourcecity=DB::select("select GROUP_CONCAT(distinct city) as resstate from users where emp_code in(SELECT emp_code FROM `resource_person` where crt_training_id=$val->id)");
                $nestedData['sno'] = $i;
                $nestedData['id'] = base64_encode($val->id);
                $nestedData['title'] = $val->title;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['fyear'] = $val->year;
                $nestedData['duration'] = date("d-m-Y", strtotime($val->start_date))." - ".date("d-m-Y", strtotime($val->end_date));
                $nestedData['address'] = $val->address;
                $nestedData['state'] = $val->state;
                $nestedData['categories'] = $val->name;
                $nestedData['Total_Nominated'] = "NA";
                $nestedData['resstate'] = $resourcecity[0]->resstate;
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