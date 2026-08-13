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
use App\Models\Userdetail;
use App\Models\DigitalUserDetails;
use DB;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class PerformanceApiController extends Controller
{

     function getData(Request $request)
    {
		
        $emp_performance_details = array();
   
        $header = $request->header('Authorization');

    $nicetotaluser=DB::select("SELECT user_id,designation,`name`,`empcode`,`email`,`designation`,`state_name`,`reporting_officer`,`hodcode`,`hogcode`,(mdp_courses_compl+tdp_courses_compl)as totalcourses ,`mdp_courses_enrol`,`mdp_courses_compl`,`mdp_courses_incompl`,`mdp_courses_progres`,`mdp_total_mandatory`,`mdp_mandatory_courses_compl`,`mdp_mandatory_courses_prog`,`tdp_courses_enrol`,	`tdp_courses_compl`,`tdp_courses_incompl`,`tdp_courses_progres`,`tdp_total_mandatory`,`tdp_mandatory_courses_compl`,`tdp_mandatory_courses_prog`,`tdp_asperworkarea_mandatory`,`tdp_mandatory_courses_asperworkarea_compl`,`tdp_mandatory_courses_asperworkarea_progress`,statepeerindex,nationalpeerindex,overallpeerindex
 FROM `user_details_2021`");
  $admin_model = new Userdetail();  
    foreach($nicetotaluser as $value){
		
			 $allocated = $admin_model->mdpallocated($value->designation);
             $tdpallocated = $admin_model->tdp_allocated($value->designation);
             $totalallocated=$allocated +$tdpallocated;
			 $designation=$value->designation;          
			 $name=$value->name;
			 $empcode=$value->empcode;
			 $email=$value->email;
			 $state_name=$value->state_name;
			 $reporting_officer=$value->reporting_officer;
			 $hodcode=$value->hodcode;
			 $hogcode=$value->hogcode;
			 $totalcourses=$value->totalcourses;
			 $statepeerindex=$value->statepeerindex;
			 $nationalpeerindex=$value->nationalpeerindex;
			 $overallpeerindex=$value->overallpeerindex;

			 $tdp_mandatory_courses_compl=$value->tdp_mandatory_courses_compl;
			 $tdp_mandatory_courses_asperworkarea_compl=$value->tdp_mandatory_courses_asperworkarea_compl;
			 $totaltdpmandatorycomp= $tdp_mandatory_courses_asperworkarea_compl + $tdp_mandatory_courses_compl;
			 $mdp_mandatory_courses_compl=$value->mdp_mandatory_courses_compl;
			 
			 $tdp_tot_courses_compl=$value->tdp_courses_compl;
			 $mdp_tot_courses_compl=$value->mdp_courses_compl;
			 
			 $othertdpcourses=$value->tdp_courses_compl-$tdp_mandatory_courses_compl-$tdp_mandatory_courses_asperworkarea_compl;
			 $othermddpcourses=$mdp_tot_courses_compl-$mdp_mandatory_courses_compl;

			 $othercoursescopm=$othertdpcourses+$othermddpcourses;
			 
			 $mdp_total_mandatory=$value->mdp_total_mandatory;
			 $tdp_total_mandatory=$value->tdp_total_mandatory;
			 $tdp_asperworkarea_mandatory=$value->tdp_asperworkarea_mandatory;
			 $totmandatorytobecompleted=$mdp_total_mandatory + $tdp_total_mandatory +$tdp_asperworkarea_mandatory;
		
		
		
   
       
        $emp_performance_details[]=['empcode'=>$empcode,'name'=>$name,'email'=>$email,'hogcode'=>$hogcode,'hodcode'=>$hodcode,'repoffcode'=>$reporting_officer,'designation'=>$designation,'statepeerindex'=>$statepeerindex,'nationalpeerindex'=>$nationalpeerindex,'overallpeerindex'=>$overallpeerindex,'TDP_totalmandatorycompl'=>$totaltdpmandatorycomp,'MDP_totalmandatorycompl'=>$mdp_mandatory_courses_compl,'Other_coursescopml'=>$othercoursescopm,'mdp_total_mandatory-tobeCompleted'=>$mdp_total_mandatory,'tdp_total_mandatory_tobeCompleted'=>$tdp_total_mandatory,'tdp_asperworkarea_mandatory_tobeCompleted'=>$tdp_asperworkarea_mandatory];
    }
   // return  response()->json(["emp_performance_details"=>$emp_performance_details]);
 return $emp_performance_details;

      
    }
	
	function vidyakoshcourseprogressdetails(Request $request)
    {
		
		$userChangeArr = array();
        $vidyakoshcourseprogressdetails =DB::select("SELECT users.emp_code,concat(users.first_name,' ',users.last_name) as empname,users.email,certificates.course_id,case when courses.track_id=1 then 'TDP' when courses.track_id=2 then 'MDP' else 'Other' end as tracktype,courses.track_id,courses.title,DATE_FORMAT(certificates.created_at, '%d-%m-%Y') as compdate FROM `users`
        join certificates on users.id=certificates.user_id 
        join courses on courses.id=certificates.course_id where users.active=1 and courses.published=1 and users.emp_code not in(1,11) order by users.emp_code");
        $admin_model = new Userdetail();  
        foreach ($vidyakoshcourseprogressdetails as $ids => $value) {
        $empcode=$value->emp_code;      
        $name=$value->empname;
        $email=$value->email;
        $tracktype=$value->tracktype;
        $nameofcourse=$value->title;
        $dateofcompletion=$value->compdate;
        $items[] =['empcode'=>$empcode,'name'=>$name,'email'=>$email,'tracktype'=>$tracktype,'nameofcourse'=>$nameofcourse,'yearofcompletion'=>$dateofcompletion];
 
            }
        return $items;
        }
   
   
      function vidyakoshtrainingdetails(Request $request)
    {
        // if($request->header('Authorization')!='Bearer ba87ee2b-c797-4802-ae78-0384528e2c46')
        // {
        //     abort('401');
        // }
		

       $whiteIps = ['10.1.10.143', '10.1.10.124','10.1.10.251','10.247.16.103','10.1.39.111'];

         if (!in_array($request->ip(), $whiteIps)) {
			 abort('401');
       }else{


        $header = $request->header('Authorization');
		$userChangeArr = array();
 //  DB::enableQueryLog();
        $vidyakoshtrainingdetails=DB::table('users')
->join('attendances_history', 'users.id', '=', 'attendances_history.user_id')
->join('attendances','attendances_history.attendance_id','=','attendances.id')
->join('crttrainings', 'attendances.training_id', '=', 'crttrainings.id')
->join('training_types', 'training_types.id', '=', 'crttrainings.training_type')
->select('users.emp_code',DB::raw("concat(users.first_name,' ',users.last_name) as empname"),'users.email','crttrainings.title','training_types.title as training_types',DB::raw("case when mode_of_training=1 then 'online' when mode_of_training=0 then 'Class room training' end as modeoftrng"),DB::raw("DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y') as startdate"),DB::raw("DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y') as enddate"))
->where('attendances_history.present',1)
->GroupBy('users.emp_code')
->GroupBy('crttrainings.title')
->OrderBy('users.emp_code')
->get();
//dd(DB::getQueryLog());

        foreach ($vidyakoshtrainingdetails as $ids => $value) {
        $empcode=$value->emp_code;      
        $name=$value->empname;
        $email=$value->email;
      
        $nameofcourse=$value->title;
		if($trainingtypes=$value->training_types=='CRT Training'){
			$trainingtypes='Classroom Training';
		}else{
			$trainingtypes=$value->training_types;
		}
        
        $modeoftrng=$value->modeoftrng;
        $startdate=$value->startdate;
        $enddate=$value->enddate;
        $items[] =['empcode'=>$empcode,'name'=>$name,'email'=>$email,'nameoftraining'=>$nameofcourse,'modeoftraining'=>$modeoftrng,'trainingtypes'=>$trainingtypes,'startdate'=>$startdate,'enddate'=>$enddate];
 
            }
        return $items;
       }
	}

    function getTrainingDetails(Request $request)
    {

        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $modified_date = $request->modified_date;
        $modified_date = date('Y-m-d', strtotime($request->modified_date));
        if ($modified_date == '1970-01-01') {
           $modified_date = '';
        }
        if ($modified_date != '' && $to_date == '') {
           $to_date  = Carbon::now();
        }
        if ($request->auth == '') {
            return ['msg' => 'auth parameter is missing from the request.', 'type' => 'warning'];
        }

        $emp_codeArr = [];
        if ($request->emp_code == '') {
            $emp_codeArr = DigitalUserDetails::pluck('empcode');
        } else {
            $emp_codeArr[] = $request->emp_code;
        }

        if ($from_date != '' && $to_date == '') {
            $to_date = date('Y-m-d');
        }

        if ($from_date != '') {
            $from_timestamp = strtotime($from_date);
            $to_timestamp = strtotime($to_date);

            // Format the dates to 'Y-m-d'
            $from_date = date('Y-m-d', $from_timestamp);
            $to_date = date('Y-m-d', $to_timestamp);
        }



        if ($request->auth != 'sx9fGUR8lwOnftH53hkxszChqW6QGAHjXNU0wTq3') {
            abort('401');
        } else {
            $crt_details  = [];
            $vidyakoshtrainingdetails_crt = DB::table('crttrainings')
                ->select([
                    'crttrainings.id as crtid',
                    'training_types.title as training_types',
                    'users.emp_code',
                    'users.email',
                    'users.uuid',
                    'categories.name as catename',
                    'sub_categories.name as subname',
                    'crttrainings.title',
                    'crttrainings.updated_at as modified_date',
                    'venues.address',
                    DB::raw("case when crttrainings.mode_of_training = 3 then 'Classroom-Non Residential' when crttrainings.mode_of_training = 0 then 'Classroom Residential' end as modeoftrng"),
                    DB::raw("DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y') as startdate"),
                    DB::raw("DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y') as enddate")
                ])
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
                ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->join('sub_categories', 'sub_categories.id', '=', 'crttrainings.subcategory_id')
                ->join('training_types', 'training_types.id', '=', 'crttrainings.training_type')
                ->whereIn('crttrainings.training_type',[6,7])
                ->when($from_date != '', function ($query) use ($from_date, $to_date) {
                    $query->where(function ($subQuery) use ($from_date, $to_date) {
                        $subQuery->whereBetween('crttrainings.start_date', [$from_date, $to_date])
                            ->orWhereBetween('crttrainings.end_date', [$from_date, $to_date]);
                    });
                })
                ->when(!empty($modified_date), function ($query) use ($modified_date,$to_date) {
                    // $query->where(DB::raw("DATE(crttrainings.updated_at)"),'>=', $modified_date);
                    $query->where(function ($subQuery) use ($modified_date, $to_date) {
                        $subQuery->whereBetween('crttrainings.updated_at', [$modified_date, $to_date]);
                    });
                })


                ->whereIn('users.emp_code', $emp_codeArr)
                // ->groupBy('crttrainings.id')
                ->orderBy('crttrainings.start_date', 'desc')
                ->get()
                ->toArray();



            foreach ($vidyakoshtrainingdetails_crt as $val) {
                if ($trainingtypes = $val->training_types == 'CRT Training') {
                    $trainingtypes = 'Classroom Training';
                }

                $crt_details[] = [
                    'crtid' => $val->crtid,
                    'uid' => $val->uuid,
                    'empcode' => $val->emp_code,
                    'training_types' => $trainingtypes,
                    'categories' => $val->catename,
                    'sub_categories' => $val->subname,
                    'name_of_training' => $val->title,
                    'mode_of_training' => $val->modeoftrng,
                    'venue' => $val->address,
                    'duration' => $val->startdate . ' to ' . $val->enddate,
                    'training_start_date' => $val->startdate,
                    'completion_date' => $val->enddate,
                    'modified_date' => $val->modified_date,
                ];
            }

            return ['type' => 'success', 'data' => $crt_details];
        }
    }


     function getTrainingDetailsOAD(Request $request)
    {
        
        $from_date = $request->from_date;
        $to_date = $request->to_date;

        if ($request->auth == '') {
           return ['msg' => 'auth parameter is missing from the request.', 'type' => 'warning'];
        }
        
        $emp_codeArr = [];
        if ($request->emp_code == '') {
          
            $emp_codeArr = DigitalUserDetails::pluck('empcode');
           
        } else {
            $emp_codeArr[] = $request->emp_code;
        }

        if ($from_date != '' && $to_date == '') {
            $to_date = date('Y-m-d');
        }
       
        if ($from_date != '') {           
            $from_timestamp = strtotime($from_date);
            $to_timestamp = strtotime($to_date);
        
            // Format the dates to 'Y-m-d'
            $from_date = date('Y-m-d', $from_timestamp);
            $to_date = date('Y-m-d', $to_timestamp);
        }
        
       

        if ($request->auth != 'sx9fGUR8lwOnftH53hkxszChqW6QGAHjXNU0wTq3') {
            abort('401');
        } else {
            $crt_details = $elearning_details = [];
            $crt_module_id = DB::table('training_modules')->where('module','Classroom Training')->select('id', 'module')->first();
           
                $vidyakoshtrainingdetails_crt = DB::table('crttrainings')
                    ->select([
                        'crttrainings.id as crtid',
                        'training_types.title as training_types',
                        'tracks.f_name',
                        'tracks.id as track_id',
                        'users.emp_code',
                        'users.email',
                        DB::raw("concat(users.first_name, ' ', users.last_name) as empname"),
                        'categories.name as catename',
                        'sub_categories.name as subname',
                        'crttrainings.title',
                        'venues.address',
                        DB::raw("case when mode_of_training=1 then 'online' when mode_of_training=0 then 'Class room training' end as modeoftrng"),
                        DB::raw("DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y') as startdate"),
                        DB::raw("DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y') as enddate")
                    ])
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
                    ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
                    ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->join('sub_categories', 'sub_categories.id', '=', 'crttrainings.subcategory_id')
                    ->join('training_types', 'training_types.id', '=', 'crttrainings.training_type')
                    ->when($from_date != '', function ($query) use ($from_date, $to_date) {
                        $query->where(function ($subQuery) use ($from_date, $to_date) {
                            $subQuery->whereBetween('crttrainings.start_date', [$from_date, $to_date])
                                    ->orWhereBetween('crttrainings.end_date', [$from_date, $to_date]);
                        });
                    })
                    ->whereIn('users.emp_code', $emp_codeArr)
                    ->get()
                    ->toArray();



                    foreach ($vidyakoshtrainingdetails_crt as $val) {
                        if ($trainingtypes = $val->training_types == 'CRT Training') {
                            $trainingtypes = 'Classroom Training';
                        } 
                          
                        $crt_details[] = [
                            'crtid' =>$val->emp_code.'_'.$crt_module_id->id.'_'.$val->crtid,
                            'empcode' => $val->emp_code, 
                            'name' => $val->empname,
                            'email' => $val->email,
                            'trainingtypes' => $trainingtypes,
                            'track_id' => $val->track_id,
                            'track' => $val->f_name,
                            'categories' => $val->catename,
                            'sub_categories' => $val->subname,
                            'nameoftraining' => $val->title,
                            'modeoftraining' => $val->modeoftrng,
                            'venue' => $val->address,
                            'duration' => $val->startdate .' to '. $val->enddate,
                        ];
                            
                    }

                $el_module_id = DB::table('training_modules')->where('module','E-Learning')->select('id', 'module')->first();

                $vidyakoshlearning_trainingdetails_e_leraning = DB::table('certificates')
                    ->select([
                        'certificates.course_id as elearningid',
                        DB::raw("'E-Learning' as training_types"),
                        'tracks.f_name as track_name',
                        'tracks.id as track_id',
                        'users.emp_code',
                        'users.email',
                        DB::raw("CONCAT(users.first_name, ' ', users.last_name) as empname"),
                        'categories.name as catename',
                        'sub_categories.name as subname',
                        'courses.title',
                        DB::raw("'Vidyakosh Online Courses' as address"),
                        DB::raw("'Online Self Learning' as modeoftrng"),
                        DB::raw("NULL as startdate"),
                        DB::raw("DATE_FORMAT(certificates.created_at, '%d-%m-%Y') as enddate")
                    ])
                    ->join('users', 'users.id', '=', 'certificates.user_id')
                    ->join('courses', 'courses.id', '=', 'certificates.course_id')
                    ->join('categories', 'categories.id', '=', 'courses.category_id')
                    ->join('sub_categories', 'sub_categories.id', '=', 'courses.sub_cat_id')
                    ->join('tracks', 'tracks.id', '=', 'courses.track_id')
                    ->whereIn('users.emp_code', $emp_codeArr)
                    ->where('courses.published',1)
                    ->when($from_date != '', function ($query) use ($from_date, $to_date) {
                        $query->whereBetween('certificates.created_at', [$from_date, $to_date]);
                    })
                    ->orderBy('courses.title', 'asc')
                    ->get()
                    ->toArray();
            
            
                foreach ($vidyakoshlearning_trainingdetails_e_leraning as $val_el) {
                    $elearning_details[] = [
                        'elearningid' => $val_el->emp_code.'_'.$el_module_id->id.'_'.$val_el->elearningid,
                        'empcode' =>$val_el->emp_code, 
                        'name' => $val_el->empname,
                        'email' => $val_el->email,
                        'trainingtypes' => $val_el->training_types,
                        'track_id' => $val_el->track_id,
                        'track' => $val_el->track_name,
                        'categories' => $val_el->catename,
                        'sub_categories' => $val_el->subname,
                        'nameoftraining' => $val_el->title,
                        'complition_date' => $val_el->enddate,
                    ];
                        
                }
            $resp = ['crt_details' => $crt_details, 'elearning_details' => $elearning_details];
            return ['type' => 'success', 'data' => $resp];

        }
    }


     function getCompleteCourse(Request $request)
    {

        if ($request->auth == '') {
            return ['msg' => 'auth parameter is missing from the request.', 'type' => 'warning'];
        }

        if ($request->auth != 'sx9fGUR8lwOnftH53hkxszChqW6QGAHjXNU0wTq3') {
            abort('401');
        } else {


            $data = DB::table("certificates")
                ->join('users', 'certificates.user_id', '=', 'users.id')
                ->join('courses', 'certificates.course_id', '=', 'courses.id')
                ->where('status', 1)
                ->select(

                    'users.emp_code',
                    DB::raw("CONCAT(users.first_name, ' ', users.last_name) as full_name"),
                    'courses.title',
                    DB::raw('DATE(certificates.created_at) as completed')
                )
                ->orderBy('certificates.created_at', 'desc')
                ->get()->toArray();


            foreach ($data as $val) {

                $year = date("Y", strtotime($val->completed));
                $comp[$year][] = $val;
            }

            return ['type' => 'success', 'data' => $comp];
        }
    }

    function getCalendarTraining(Request $request)
    {
        if ($request->auth == '') {
            return ['msg' => 'auth parameter is missing from the request.', 'type' => 'warning'];
        }

        if ($request->auth != 'sx9fGUR8lwOnftH53hkxszChqW6QGAHjXNU0wTq3') {
            abort('401');
        } else {

            $crt = DB::table('crttrainings')
                    ->select([
                        'crttrainings.id as crtid',
                        'training_types.title as training_types',
                        'categories.name as catename',
                        'sub_categories.name as subname',
                        'crttrainings.title',
                        'crttrainings.updated_at as modified_date',
                        'venues.address',
                        DB::raw("CASE WHEN mode_of_training = 1 THEN 'online' WHEN mode_of_training = 0 THEN 'Class room training' END as modeoftrng"),
                        DB::raw("DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y') as startdate"),
                        DB::raw("DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y') as enddate"),
                        // Count distinct user_ids where role_id = 2
                        DB::raw("COUNT(DISTINCT CASE WHEN tab_training_status.role_id = 2 THEN tab_training_status.user_id END) as user_count"),
                        DB::raw("SUM(CASE WHEN tab_training_status.status = 1 AND tab_training_status.role_id = 2 THEN 1 ELSE 0 END) as approved_count"),
                        DB::raw("SUM(CASE WHEN tab_training_status.status = 3 AND tab_training_status.role_id = 2 THEN 1 ELSE 0 END) as nomination_count"),
                        DB::raw("SUM(CASE WHEN tab_training_status.status = 4 AND tab_training_status.role_id = 2 THEN 1 ELSE 0 END) as shortlisted_count"),
                        DB::raw("SUM(CASE WHEN (tab_training_status.status = 5 OR tab_training_status.status = 2) AND tab_training_status.role_id = 2 THEN 1 ELSE 0 END) as withdraw_count"),
                    ])
                    ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
                    ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                    ->join('sub_categories', 'sub_categories.id', '=', 'crttrainings.subcategory_id')
                    ->join('training_types', 'training_types.id', '=', 'crttrainings.training_type')
                    ->join('tab_training_status', 'tab_training_status.crt_id', '=', 'crttrainings.id')
                    ->groupBy(
                        'crttrainings.id',
                        'training_types.title',
                        'categories.name',
                        'sub_categories.name',
                        'crttrainings.title',
                        'crttrainings.updated_at',
                        'venues.address',
                        'crttrainings.mode_of_training',
                        'crttrainings.start_date',
                        'crttrainings.end_date'
                    )
                    ->orderBy('crttrainings.start_date', 'desc')
                    ->get()
                    ->toArray();



            return ['type' => 'success', 'data' => $crt];
        }

        
    }

    function getTrainingDetailsTejas(Request $request)
    {
        
        if ($request->auth == '') {
            return ['msg' => 'auth parameter is missing from the request.', 'type' => 'warning'];
        }

        if ($request->auth != 'sx9fGUR8lwOnftH53hkxszChqW6QGAHjXNU0wTq3') {
            abort('401');
        } else {
            $crt_details  = [];
            $vidyakoshtrainingdetails_crt = DB::table('crttrainings')
                ->select([
                    'users.emp_code',
                     DB::raw("CONCAT(users.first_name, ' ', users.last_name) as name"),
                    'users.email',
                    DB::raw("CASE 
                        WHEN users.gender = 'M' THEN 'Male' 
                        WHEN users.gender = 'F' THEN 'Female' 
                        ELSE 'Other' 
                    END as gender"),
                    'digital_user_details.mobile',
                    'digital_user_details.designation',
                    'digital_user_details.superannuation_date',
                    'digital_user_details.place_of_posting',
                    'digital_user_details.state',
                    'categories.name as domain',
                    'tracks.name as track',
                    'sub_categories.name as sub_domain',
                    'crttrainings.title as training_name',
                    'crttrainings.title as training_name',
                    'crttrainings.id as training_id',
                    'crttrainings.training_for',
                    'states.state as organized_by',
                    DB::raw("CONCAT(
                        DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y'), 
                        ' to ', 
                        DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y')
                    ) as duration"),
                     DB::raw("DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y') as completed_date"),
                    'training_types.title as training_types',
                    'venues.address as venue',
                    DB::raw("CASE 
                                WHEN crttrainings.mode_of_training = 3 THEN 'Classroom-Non Residential' 
                                WHEN crttrainings.mode_of_training = 0 THEN 'Classroom Residential' 
                            END as mode_of_training"),
                    DB::raw("DATE_FORMAT(crttrainings.start_date, '%d-%m-%Y') as startdate"),
                    DB::raw("DATE_FORMAT(crttrainings.end_date, '%d-%m-%Y') as enddate"),
                    DB::raw("CASE 
                                WHEN MONTH(crttrainings.start_date) >= 4 
                                THEN CONCAT(YEAR(crttrainings.start_date), '-', YEAR(crttrainings.start_date) + 1)
                                ELSE CONCAT(YEAR(crttrainings.start_date) - 1, '-', YEAR(crttrainings.start_date))
                            END as financial_year")
                    ])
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
                ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
                ->join('venues', 'venues.id', '=', 'crttrainings.venue_id')
                ->join('categories', 'categories.id', '=', 'crttrainings.category_id')
                ->join('sub_categories', 'sub_categories.id', '=', 'crttrainings.subcategory_id')
                ->join('training_types', 'training_types.id', '=', 'crttrainings.training_type')
                ->join('states', 'states.id', '=', 'crttrainings.state_id')
                ->join('tracks', 'tracks.id', '=', 'crttrainings.track_id')
                // ->whereIn('crttrainings.training_type', [6, 7])
                ->orderBy('crttrainings.start_date', 'desc')
                ->get();
                
            return $vidyakoshtrainingdetails_crt;
        }
    }

    function getCourseCompletionDetailsTejas(Request $request)
    {

        if ($request->auth == '') {
            return ['msg' => 'auth parameter is missing from the request.', 'type' => 'warning'];
        }

        if ($request->auth != 'sx9fGUR8lwOnftH53hkxszChqW6QGAHjXNU0wTq3') {
            abort('401');
        } else {

            $data = DB::table('certificates as c')
                ->join('users as u', 'c.user_id', '=', 'u.id')
                ->join('digital_user_details as dud', 'dud.empcode', '=', 'u.emp_code')
                ->join('courses as co', 'c.course_id', '=', 'co.id')
                ->join('categories as cat', 'cat.id', '=', 'co.category_id')
                ->join('sub_categories as sub', 'sub.id', '=', 'co.sub_cat_id')
                ->where('c.status', 1)
                // ->where('u.active', 1)
                ->select([
                    'u.emp_code',
                    'u.first_name as emp_title',
                    'u.email',
                    'dud.mobile',
                    'dud.designation',
                    'dud.superannuation_date',
                    'dud.place_of_posting',
                    'dud.state as state_name',
                    DB::raw("CONCAT(u.first_name, ' ', u.last_name) as full_name"),
                    'co.title',
                    'co.id as course_id',
                    'cat.name as domain_name',
                    'sub.name as sub_domain_name',
                    DB::raw('DATE(c.created_at) as completed'),
                    DB::raw("
                                CASE 
                                    WHEN MONTH(c.created_at) >= 4 
                                    THEN CONCAT(YEAR(c.created_at), '-', YEAR(c.created_at) + 1)
                                    ELSE CONCAT(YEAR(c.created_at) - 1, '-', YEAR(c.created_at))
                                END as financial_year
                            "),
                ])
                ->orderByDesc('c.created_at')
                ->get();
                // ->paginate(100);

            return  $data;
        }
    }



}