<?php

namespace App\Models;
use App\Models\Auth\User;
use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Userdetail extends Model
{
    use SoftDeletes;

    protected $table = 'user_details';
    protected $fillable = [
        'id','user_id','ministry_id', 'department_id','office_id','designation_id','hog_id','hod_id','reportingmanager_id','organisationaldept_id','organisationaldept_role','default_profile',
        'prfile_change_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }

    public function hod($hod_id)
    {

        $value=User::where('emp_code',$hod_id)->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS employee_name"))->where('active','1')->first();
        $emp_name=$value->employee_name;
        return $emp_name;
        
    }

    public function stateAdmin($state_id)
    {

        $stateAdmin=User::join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('states', 'states.id', '=', 'locations.state_id')
                        ->select('users.email')
                        ->where('is_admin','=','1')
                        ->where('parent_office_id','!=','0')
                        ->where('state_id','=',$state_id)
                        ->get();
              
        
        return $stateAdmin;
        
    }

    public function hodlists(){
        $hodlist = DB::select('SELECT u.empcode,CONCAT(u.emp_title," ",u.fullname) as fullname, u.email,u.`hogempcode` , u.hodname,u.`hodempcode` FROM `digital_user_details` as u 
            inner join `users` on `users`.`emp_code` = `u`.`empcode`
            inner join `user_details` on `users`.`id` = `user_details`.`user_id` 
            inner join `locations` on `locations`.`id` = `user_details`.`office_id`
            WHERE u.empcode=u.hodempcode AND u.empcode!=u.hogempcode and locations.parent_office_id=0  and users.active=1 order by u.fullname ASC');

        return $hodlist;
    }

    public function reportinguser($hodempcode){

        $reporting = DB::table('digital_user_details')
                    ->join('users', 'users.emp_code', '=', 'digital_user_details.empcode')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('designations', 'user_details.designation_id','=','designations.id')
                    ->where('digital_user_details.empcode', $hodempcode)
                    ->where('users.active','1')
                    ->whereIn('designations.id',[1,2,3,4,5,6,7,8,9])
                    ->count();

        if($reporting>0){
            $reportinguserlist = DB::select('SELECT u.empcode,CONCAT(u.emp_title," ",u.fullname) as fullname, u.email,u.`reporting_off_name` , u.reporting_off_code,u.`reporting_off_email`,designations.designation,users.id as userid FROM `digital_user_details` as u 
                inner join `users` on `users`.`emp_code` = `u`.`empcode`
                inner join `user_details` on `users`.`id` = `user_details`.`user_id`
                inner join `designations` on `designations`.`id` = `user_details`.`designation_id`
                WHERE u.reporting_off_code='.$hodempcode.' and u.empcode !='.$hodempcode.' and users.active=1 and `designations`.`id` in (1,2,3,4,5,6,7,8) order by designations.designation,u.empcode ASC');
        }else{
            $reportinguserlist = DB::select('SELECT u.empcode,CONCAT(u.emp_title," ",u.fullname) as fullname, u.email,u.`reporting_off_name` , u.reporting_off_code,u.`reporting_off_email`,designations.designation,users.id as userid FROM `digital_user_details` as u 
                inner join `users` on `users`.`emp_code` = `u`.`empcode`
                inner join `user_details` on `users`.`id` = `user_details`.`user_id`
                inner join `designations` on `designations`.`id` = `user_details`.`designation_id`
                WHERE u.reporting_off_code='.$hodempcode.' or u.empcode !='.$hodempcode.'  and users.active=1 and `designations`.`id` in (1,2,3,4,5,6,7,8) order by designations.designation,u.empcode ASC');
        }

        return $reportinguserlist;
    }

    public function hogreportinguser($hogempcode){

        // $reportinguserlist = DB::select('SELECT u.empcode,CONCAT(u.emp_title," ",u.fullname) as fullname, u.email,u.`reporting_off_name` , u.reporting_off_code,u.`reporting_off_email`,designations.designation,users.id as userid FROM `digital_user_details` as u 
        //         inner join `users` on `users`.`emp_code` = `u`.`empcode`
        //         inner join `user_details` on `users`.`id` = `user_details`.`user_id`
        //         inner join `designations` on `designations`.`id` = `user_details`.`designation_id`
        //         WHERE u.reporting_off_code='.$hogempcode.'  and users.active=1 and designations.id in (1,2,3,4,5,6,7,8)  order by designations.designation,u.fullname ASC');
      //  DB::enableQueryLog();
        $reportinguserlist = DB::select("SELECT empcode,name as fullname,email,rep_officer_name as reporting_off_name,reporting_officer as reporting_off_code,rep_officer_email as reporting_off_email,designation,user_id as userid FROM `user_details_2021` where hogcode=$hogempcode and  designation in
        ('Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by designation");
//dd(DB::getQueryLog());
        return $reportinguserlist;
    }

    public function topFive($state_id,$year)
    {
        $studentid = auth()->user()->id;
        $track = DB::table('user_tracks')->where('user_id',$studentid)->first();
        $track_id = $track->track_id;

        $data=DB::table('certificates')
            ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
            ->join('users', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('designations', 'user_details.designation_id','=','designations.id')
            ->join('courses', 'courses.id','=','certificates.course_id')
            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS employee_name"),'users.emp_code as emp_code','users.email as email','certificates.user_id as userid','designations.designation as designation','user_details.hog_id as hog_id',DB::raw('COUNT(certificates.user_id) as course_count'))->groupBy('certificates.user_id')
            ->orderBy('course_count','DESC')
            ->where('certificates.status','1')
            ->where('users.active','1')
            //->where('courses.track_id',$track_id)
            ->where('locations.state_id',$state_id)
            ->whereYear('certificates.created_at',$year)
            ->limit(5)->get();
        
        return $data;
    }

    public function topTenTDP($year,$userid)
    {
        $topTenTDP = DB::table('certificates')
                    ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                    ->join('users', 'users.id', '=', 'user_details.user_id')
                    ->join('courses', 'courses.id','=','certificates.course_id')
                    ->where('certificates.status','1')
                    ->where('users.active','1')
                    ->where('courses.track_id','1')
                    ->whereYear('certificates.created_at',$year)
                    ->where('certificates.user_id',$userid)
                    ->count();

        return $topTenTDP;
    }

    public function topTenMDP($year,$userid)
    {
        $topTenMDP = DB::table('certificates')
                    ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                    ->join('users', 'users.id', '=', 'user_details.user_id')
                    ->join('courses', 'courses.id','=','certificates.course_id')
                    ->where('certificates.status','1')
                    ->where('users.active','1')
                    ->where('courses.track_id','2')
                    ->whereYear('certificates.created_at',$year)
                    ->where('certificates.user_id',$userid)
                    ->count();

        return $topTenMDP;
    }

    public function totalUserStateWise($state_id)
    {
        $totaluser=DB::table('users')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->where('users.active','1')
                    ->where('locations.state_id',$state_id)
                    ->count();
        
        return $totaluser;
    }

    public function stateuserlist($stateid,$stateuserid,$hogempcode)
    {

     
//DB::enableQueryLOg();
  $stateuser= DB::table('digital_user_details')
                    ->leftjoin('users', 'users.emp_code', '=', 'digital_user_details.empcode')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('designations', 'designations.id', '=', 'user_details.designation_id')
					->join('emp_user_function', 'emp_user_function.empcode', '=', 'digital_user_details.empcode')
                    ->select('users.emp_code','users.first_name','users.last_name','users.email','user_details.user_id','designations.designation')
                    ->where('active', '=', 1)
                    ->where('digital_user_details.hogempcode', $hogempcode)
                    ->whereIn('designations.id',[1,2,3,4,5,6,7,8])
					->groupBy('digital_user_details.empcode')
                    ->orderBy('designations.designation', 'ASC')
                    ->orderBy('emp_code', 'ASC')
                    ->get();
					
	//$stateuser= DB::table('user_details_2021')
             //       ->select('empcode','name','email','user_id','designation')
               //     ->get();				
//dd(DB::getQueryLog());
      

       

        
        return $stateuser;
     
    }

    public function totalUserEnrollStateWise($state_id,$year)
    {
        $studentid = auth()->user()->id;
        $track = DB::table('user_tracks')->where('user_id',$studentid)->first();
        $track_id = $track->track_id;
        

        $compcoursedata=DB::table('users')
                        ->join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('certificates', 'certificates.user_id', '=', 'user_details.user_id')
                        ->join('courses', 'courses.id','=','certificates.course_id')
                        ->where('users.active','1')
                        ->where('courses.published','1')
                        ->where('locations.state_id',$state_id)
                        //->where('courses.track_id',$track_id)
                        ->whereYear('certificates.created_at',$year)
                        ->groupBy('certificates.user_id')
                        ->select('certificates.course_id')
                        ->pluck('certificates.course_id');

        $data=DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('chapter_students', 'chapter_students.user_id', '=', 'user_details.user_id')
            //->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('courses', 'courses.id','=','chapter_students.course_id')
            ->where('users.active','1')
            ->where('locations.state_id',$state_id)
            //->where('courses.track_id',$track_id)
            ->where('courses.published','1')
            //->whereNotIn('chapter_students.course_id',$compcoursedata)
            ->whereYear('chapter_students.created_at',$year)
            ->groupBy('chapter_students.user_id')
            ->get();   

        $enrolluser = count($data);
        return $enrolluser;
    }

    public function totalUserCompStateWise($state_id,$years)
    {
        $studentid = auth()->user()->id;
        $track = DB::table('user_tracks')->where('user_id',$studentid)->first();
        $track_id = $track->track_id;


        $data=DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('certificates', 'certificates.user_id', '=', 'user_details.user_id')
            ->join('courses', 'courses.id','=','certificates.course_id')
            ->where('users.active','1')
            ->where('courses.published','1')
            ->where('locations.state_id',$state_id)
            //->where('courses.track_id',$track_id)
            ->whereYear('certificates.created_at',$years)
            ->groupBy('certificates.user_id')
            ->get();
        
           
        $compuser = count($data);
        
        return $compuser;
    }


    public function hogreporting($empcode)
    {
        $totaluserreport = DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->where('users.active','1')
                            ->where('user_details.reportingmanager_id',$empcode)
                            ->count();

        return $totaluserreport;

    }

    public function hogempcourse($empcode,$year)
    {
        $totaluserreport = DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->where('users.active','1')
                            ->where('user_details.reportingmanager_id',$empcode)
                            ->select('users.id')
                            ->pluck('users.id');

        $progresscount = DB::table('chapter_students')
                            ->whereIn('user_id',$totaluserreport)
                            ->whereYear('created_at',$year)
                            ->groupBy('course_id')
                            ->count();
        return $progresscount;

    }

    public function hodlist($empcode)
    {
        $statecount= User::join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->where('active', '=', 1)
                    ->where('locations.parent_office_id', '!=', 0)
                    ->where('users.id',auth()->user()->id)
                    ->get();
        if(count($statecount)>0){
            $stateid = $statecount[0]->state_id;            
            $hod_list = DB::select('SELECT CONCAT(u.first_name," ",u.last_name) AS hod_name,u.emp_code as hodempcode,ud.user_id,ud.hog_id,ud.hod_id,ud.reportingmanager_id FROM `user_details` ud 
                inner join users u on u.id= ud.user_id
                inner join locations l on l.id= ud.office_id  
                where ud.hod_id=u.emp_code and ud.hod_id=u.emp_code and ud.reportingmanager_id='.$empcode.' and l.state_id='.$stateid.' and u.active=1 order by first_name asc');
        }else{
            $hod_list = DB::select('SELECT CONCAT(u.first_name," ",u.last_name) AS hod_name,u.emp_code as hodempcode,ud.user_id,ud.hog_id,ud.hod_id,ud.reportingmanager_id FROM `user_details` ud inner join users u on u.id= ud.user_id where ud.hod_id=u.emp_code and ud.hod_id=u.emp_code and ud.reportingmanager_id='.$empcode.' and u.active=1  order by first_name asc');
        }
        /*dd($hod_list);
        $all_hod = array();
        foreach ($hod_list as $value) {
            $all_hod[] = DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->where('user_details.reportingmanager_id',$value->emp_code)
                            //->where('user_details.hod_id',$empcode)
                            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS hod_name"),'users.emp_code','users.id')
                            ->get();
        }*/
        
        return $hod_list;

    }

    public function hodreplist($empcode)
    {
        $all_hodemp = DB::table('users')
                        ->join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('designations', 'user_details.designation_id','=','designations.id')
                        ->join('locations', 'locations.id', '=', 'user_details.office_id')
                        ->join('states', 'states.id', '=', 'locations.state_id')
                        ->where('user_details.reportingmanager_id',$empcode)
                            //->where('user_details.hod_id',$empcode)
                        ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS emp_name"),'users.emp_code as empcode','users.id as empid','designations.designation as designation','locations.office_name as placeofposting','states.state as state')
                        ->where('users.active','1')
                        ->get();
        return $all_hodemp;
    }

    public function mandatorycourse($empcode)
    {
        $mandatorycourse = DB::table('users')
                        ->join('user_details', 'users.id', '=', 'user_details.user_id')
                        ->join('yearwise_mandatory_course_count', 'user_details.designation_id','=','yearwise_mandatory_course_count.designation')
                        ->where('users.emp_code',$empcode)
                            //->where('user_details.hod_id',$empcode)
                        ->select('yearwise_mandatory_course_count.mandatory_course','yearwise_mandatory_course_count.mandatory_asper_work_area')
                        ->where('track_id','2')
                        ->where('users.active','1')
                        ->first();

                $mandatorycourses = $mandatorycourse->mandatory_course;
                $asperworkcourse = $mandatorycourse->mandatory_asper_work_area;


        return [$mandatorycourses,$asperworkcourse];
    }

    public function desigwiseenroll($empid,$designation)
    {
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwiseenrollcount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('orders', 'orders.user_id','=','user_details.user_id')
                                ->join('order_items', 'order_items.order_id', '=', 'orders.id')
                                ->join('courses', 'order_items.item_id', '=', 'courses.id')
                                ->whereIn('order_items.item_id',[288,287,285,286])
                                ->where('orders.user_id',$empid)
                                ->where('users.active','1')
                                ->count();


        }elseif($designation == "Scientist-F"){
            $desigwiseenrollcount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('orders', 'orders.user_id','=','user_details.user_id')
                                ->join('order_items', 'order_items.order_id', '=', 'orders.id')
                                ->join('courses', 'order_items.item_id', '=', 'courses.id')
                                ->whereIn('order_items.item_id',[283,282,280,281,279,288,287,285,286])
                                ->where('orders.user_id',$empid)
                                ->where('users.active','1')
                                ->count();

        }else{
            $desigwiseenrollcount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('orders', 'orders.user_id','=','user_details.user_id')
                                ->join('order_items', 'order_items.order_id', '=', 'orders.id')
                                ->join('courses', 'order_items.item_id', '=', 'courses.id')
                                ->whereIn('order_items.item_id',[283,279])
                                ->where('orders.user_id',$empid)
                                ->where('users.active','1')
                                ->count();

        }
        
        return $desigwiseenrollcount;
    }

    public function hogdesigwiseenroll($empid,$designation)
    {
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwiseenrollcount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('orders', 'orders.user_id','=','user_details.user_id')
                                ->join('order_items', 'order_items.order_id', '=', 'orders.id')
                                ->join('courses', 'order_items.item_id', '=', 'courses.id')
                                ->whereIn('order_items.item_id',[288,287,285,286])
                                ->where('orders.user_id',$empid)
                                ->where('users.active','1')
                                ->count();


        }elseif($designation == "Scientist-F"){
            $desigwiseenrollcount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('orders', 'orders.user_id','=','user_details.user_id')
                                ->join('order_items', 'order_items.order_id', '=', 'orders.id')
                                ->join('courses', 'order_items.item_id', '=', 'courses.id')
                                ->whereIn('order_items.item_id',[283,282,280,281,279,288,287,285,286])
                                ->where('orders.user_id',$empid)
                                ->where('users.active','1')
                                ->count();

        }else{
            $desigwiseenrollcount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('orders', 'orders.user_id','=','user_details.user_id')
                                ->join('order_items', 'order_items.order_id', '=', 'orders.id')
                                ->join('courses', 'order_items.item_id', '=', 'courses.id')
                                ->whereIn('order_items.item_id',[283,279])
                                ->where('orders.user_id',$empid)
                                ->where('users.active','1')
                                ->count();
        }
        
        return $desigwiseenrollcount;
    }

    public function desigwisecompleted($empid,$designation)
    {

        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwisecompcount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[288,287,285,286])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();


        }elseif($designation == "Scientist-F"){
            $desigwisecompcount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[283,282,280,281,279,288,287,285,286])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();

        }else{
            $desigwisecompcount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[283,279])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();

        }
        
        return $desigwisecompcount;
    }


    public function getUserCourseCompletion(){
        
        $users = DB::select('select u.id as userid,u.emp_code, CONCAT(u.first_name," ",u.last_name) AS employee_name,u.email,ud.hog_id as hogcode,d.designation,s.state,l.office_name
            
            from users as u 
            inner join user_details as ud on u.id=ud.user_id
            inner join designations as d on ud.designation_id = d.id
            inner join locations l on ud.office_id=l.id
            inner join states s on l.state_id=s.id
            where ud.designation_id not in (10)  and u.active=1 
            ORDER BY state asc'); 
            //dd($users);
            return $users;
          
    }

    public function getUserCourseCompletionState($stateid){
        
        $users = DB::select('select u.id as userid,u.emp_code, CONCAT(u.first_name," ",u.last_name) AS employee_name,u.email,ud.hog_id as hogcode,d.designation,s.state,l.office_name
            
            from users as u 
            inner join user_details as ud on u.id=ud.user_id
            inner join designations as d on ud.designation_id = d.id
            inner join locations l on ud.office_id=l.id
            inner join states s on l.state_id=s.id
            where ud.designation_id not in (10)  and u.active=1 and l.state_id = '.$stateid.'
            ORDER BY state asc'); 
            //dd($users);
            return $users;
          
    }

    public function mdpallocated($designation){
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwisecompcount = "4";
        }elseif($designation == "Scientist-F"){
            $desigwisecompcount = "9";

        }else{
            $desigwisecompcount = "2";

        }
        
        return $desigwisecompcount;
    }


    public function mdpinprogress($empid,$designation){
        
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwisecomparray = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[288,287,285,286])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->groupBy('certificates.course_id')
                                ->select('certificates.course_id')
                                ->pluck('certificates.course_id');

            $mdpinprogresscount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                                ->whereIn('chapter_students.course_id',[288,287,285,286])
                                ->whereNotIn('chapter_students.course_id',$desigwisecomparray)
                                ->where('chapter_students.user_id',$empid)
								->where('chapter_students.c_status',1)
                                ->where('users.active','1')
                                ->groupBy('chapter_students.course_id')
                                ->get();
            $mdpinprogresscount= count($mdpinprogresscount);

        }elseif($designation == "Scientist-F"){
            $desigwisecomparray = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[283,282,280,281,279,288,287,285,286])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->select('certificates.course_id')
								->groupBy('certificates.course_id')
                                ->pluck('certificates.course_id');

            $mdpinprogresscount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                                ->whereIn('chapter_students.course_id',[283,282,280,281,279,288,287,285,286])
                                ->whereNotIn('chapter_students.course_id',$desigwisecomparray)
                                ->where('chapter_students.user_id',$empid)
								->where('chapter_students.c_status',1)
                                ->where('users.active','1')
                                ->groupBy('chapter_students.course_id')
                                ->get();
								
            $mdpinprogresscount= count($mdpinprogresscount);
        }else{
            $desigwisecomparray = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[283,279])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->select('certificates.course_id')
								->groupBy('certificates.course_id')
                                ->pluck('certificates.course_id');

            $mdpinprogresscount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                                ->whereIn('chapter_students.course_id',[283,279])
                                ->whereNotIn('chapter_students.course_id',$desigwisecomparray)
                                ->where('chapter_students.user_id',$empid)
								->where('chapter_students.c_status',1)
                                ->where('users.active','1')
                                ->groupBy('chapter_students.course_id')
                                ->get();                    
            $mdpinprogresscount= count($mdpinprogresscount);
        }
        
        return $mdpinprogresscount;
    }


    public function mdptotalUserCompStateWise($state_id)
    {
        $studentid = auth()->user()->id;
        $track = DB::table('user_tracks')->where('user_id',$studentid)->first();
        $track_id = $track->track_id;


        $data=DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('certificates', 'certificates.user_id', '=', 'user_details.user_id')
            ->join('courses', 'courses.id','=','certificates.course_id')
            ->where('users.active','1')
            ->where('courses.published','1')
            ->where('locations.state_id',$state_id)
            ->where('courses.track_id',2)
            ->groupBy('certificates.user_id')
            ->get();
        
           
        $compuser = count($data);
        
        return $compuser;
    }

    public function mdptotalUserEnrollStateWise($state_id)
    {
    	$uptoEcompleted = DB::select('select users.city,certificates.user_id,certificates.course_id,chapter_students.user_id as cuser_id,chapter_students.course_id as cecourseid from `users` 
            INNER join `user_details` on `users`.`id` = `user_details`.`user_id` 
            INNER join `locations` on `locations`.`id` = `user_details`.`office_id` 
            INNER join `chapter_students` on `chapter_students`.`user_id` = `user_details`.`user_id` 
            INNER join `certificates` on `certificates`.`user_id` = `chapter_students`.`user_id`  
            where `locations`.`state_id` = '.$state_id.'  and `chapter_students`.`course_id` in (279,280,281,282,283,285,286,287,288) and `certificates`.`course_id` in (279,280,281,282,283,285,286,287,288) and `users`.`active` = 1 and chapter_students.user_id = certificates.user_id  group by  `certificates`.`user_id`');

        $data=DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->join('locations', 'locations.id', '=', 'user_details.office_id')
                            ->join('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                            ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                            ->where('locations.state_id',$state_id)
                            ->whereIn('chapter_students.course_id',[279,280,281,282,283,285,286,287,288])
                            ->where('users.active','1')
                            ->groupBy('chapter_students.user_id')
                            ->get();



        /*DB::table('users')
            ->join('user_details', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('chapter_students', 'chapter_students.user_id', '=', 'user_details.user_id')
            ->join('courses', 'courses.id','=','chapter_students.course_id')
            ->where('users.active','1')
            ->where('locations.state_id',$state_id)
            ->whereIn('chapter_students.course_id',[279,280,281,282,283,285,286,287,288])
            ->where('courses.published','1')
            ->where('courses.track_id','2')
            //->whereNotIn('chapter_students.course_id',$compcoursedata)
            ->groupBy('chapter_students.user_id')
            ->get();*/   

        $uptoEcompleted = count($uptoEcompleted);
        $enrolluser = count($data);
        $d = $enrolluser; //."-". $uptoEcompleted;
        return $d;
    }


    public function tdpgetUserCourseCompletion($yearID){
		
		$users = DB::select('select u.id as userid,u.emp_code, CONCAT(u.first_name, " ", u.last_name) username,c.id courseid,u.email,d.designation,u.city,l.office_name,ymc.mandatory_course as mandatory_allocated,
			SUM(case when c.work_area =1 then 1 else 0 end) mandatory_course_completed,ymc.mandatory_asper_work_area as work_area_allocated,
			SUM(case when c.work_area =2 then 1 else 0 end) as_per_work_area_course_completed,ymc.year
			from users as u 
			inner join user_details as ud on u.id=ud.user_id
			inner join designations as d on ud.designation_id = d.id
            inner join yearwise_mandatory_course_count as ymc on ymc.designation = d.id
			inner join locations l on ud.office_id=l.id
			left join certificates as cert on u.id=cert.user_id
			left join courses c on c.id=cert.course_id 
			where ud.designation_id not in (9,10) and ymc.track_id=1 and u.active=1 group by u.id  
			ORDER BY city asc');

 			return $users;
		  
    }

    public function mdpscieuptoECourse($pathname)
    {
        if($pathname=="mdp-statewise-courseE-summery"){
            $mdpcourses = DB::table('courses')->whereIn('courses.id',[288,287,285,286])->select('title','id')->where('published',1)->get();
        }elseif($pathname=="mdp-statewise-courseF-summery"){
            $mdpcourses = DB::table('courses')->whereIn('courses.id',[283,282,280,281,279,288,287,285,286])->select('title','id')->where('published',1)->get();
        }else{
            $mdpcourses = DB::table('courses')->whereIn('courses.id',[283,279])->select('title','id')->where('published',1)->get();
        }
        
        return $mdpcourses;
    }

    public function totalUserStateWiseDesig($state_id,$pathname)
    {
        $totaluser=DB::table('users')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->where('users.active','1')
                    ->where('locations.state_id',$state_id);
                    if($pathname=="mdp-statewise-courseE-summery"){
                        $totaluser = $totaluser->whereIn('user_details.designation_id',['1','2','3','4','5','6','7'])->count();
                    }elseif($pathname=="mdp-statewise-courseF-summery"){
                        $totaluser = $totaluser->where('user_details.designation_id','8')->count();
                    }else{
                        $totaluser = $totaluser->where('user_details.designation_id','9')->count();
                    }
                    
        
        return $totaluser;
    }

    public function mdpscieuptoECourseCompleted($course_id,$state_id,$pathname)
    {
        $uptoEcompleted = DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->join('locations', 'locations.id', '=', 'user_details.office_id')
                            ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                            ->join('courses', 'courses.id','=','certificates.course_id')
                            ->where('locations.state_id',$state_id)
                            ->where('courses.published','1')
                            ->where('certificates.course_id',$course_id)
                            ->where('users.active','1')
                            ->groupBy('certificates.course_id');
                            if($pathname=="mdp-statewise-courseE-summery"){
                                $uptoEcompleted = $uptoEcompleted->whereIn('user_details.designation_id',['1','2','3','4','5','6','7'])->count();
                            }elseif($pathname=="mdp-statewise-courseF-summery"){
                                $uptoEcompleted = $uptoEcompleted->where('user_details.designation_id','8')->count();
                            }else{
                                $uptoEcompleted = $uptoEcompleted->where('user_details.designation_id','9')->count();
                            }
                            
                            
                            
        return $uptoEcompleted;
    }

    public function mdpscieuptoECourseInprogress($course_id,$state_id,$pathname)
    {
        $uptoEcompleted = DB::select('select users.city,certificates.user_id,certificates.course_id,chapter_students.user_id as cuser_id,chapter_students.course_id as cecourseid from `users` 
            INNER join `user_details` on `users`.`id` = `user_details`.`user_id` 
            INNER join `locations` on `locations`.`id` = `user_details`.`office_id` 
            INNER join `chapter_students` on `chapter_students`.`user_id` = `user_details`.`user_id` 
            INNER join `certificates` on `certificates`.`user_id` = `chapter_students`.`user_id`  
            where `locations`.`state_id` = '.$state_id.'  and `chapter_students`.`course_id` = '.$course_id.' and `certificates`.`course_id` = '.$course_id.' and `users`.`active` = 1 and chapter_students.user_id = certificates.user_id and user_details.designation_id not in(1,2,3,4,5,6,7) group by  `certificates`.`user_id`');

       
               
        $uptoEcompleted = count($uptoEcompleted);
         
        $uptoEinprogress =  DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->join('locations', 'locations.id', '=', 'user_details.office_id')
                            ->rightjoin('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                            ->rightjoin('certificates', 'certificates.user_id','=','user_details.user_id')
                            ->where('locations.state_id',$state_id)
                            ->where('chapter_students.course_id',$course_id)
                            ->where('users.active','1')
                            ->groupBy('chapter_students.user_id')
                            ->whereIn('user_details.designation_id',['1','2','3','4','5','6','7'])->get();
                            
        $uptoEinprogress =count($uptoEinprogress);
                                   
        $total =  $uptoEinprogress -  $uptoEcompleted;     
        if($total>0){
            $total = $total;
        }else{
            $total = "0";
        }

        return $total;
    }

    public function mdpscieuptoFCourseInprogress($course_id,$state_id,$pathname)
    {
        $uptoFcompleted = DB::select('select users.city,certificates.user_id,certificates.course_id,chapter_students.user_id as cuser_id,chapter_students.course_id as cecourseid from `users` 
            INNER join `user_details` on `users`.`id` = `user_details`.`user_id` 
            INNER join `locations` on `locations`.`id` = `user_details`.`office_id` 
            INNER join `chapter_students` on `chapter_students`.`user_id` = `user_details`.`user_id` 
            INNER join `certificates` on `certificates`.`user_id` = `chapter_students`.`user_id`  
            where `locations`.`state_id` = '.$state_id.'  and `chapter_students`.`course_id` = '.$course_id.' and `certificates`.`course_id` = '.$course_id.' and `users`.`active` = 1 and chapter_students.user_id = certificates.user_id and user_details.designation_id = 8 group by  `certificates`.`user_id`');

       
               
        $uptoFcompleted = count($uptoFcompleted);
         
        $uptoFinprogress =  DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->join('locations', 'locations.id', '=', 'user_details.office_id')
                            ->rightjoin('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                            ->rightjoin('certificates', 'certificates.user_id','=','user_details.user_id')
                            ->where('locations.state_id',$state_id)
                            ->where('chapter_students.course_id',$course_id)
                            ->where('users.active','1')
                            ->groupBy('chapter_students.user_id')
                            ->where('user_details.designation_id','8')->get();
                            
        $uptoFinprogress =count($uptoFinprogress);
                                   
        $total =  $uptoFinprogress -  $uptoFcompleted;
        if($total>0){
            $total = $total;
        }else{
            $total = "0";
        }

        return $total;
    }

    public function mdpscieuptoGCourseInprogress($course_id,$state_id,$pathname)
    {
        $uptoGcompleted = DB::select('select users.city,certificates.user_id,certificates.course_id,chapter_students.user_id as cuser_id,chapter_students.course_id as cecourseid from `users` 
            INNER join `user_details` on `users`.`id` = `user_details`.`user_id` 
            INNER join `locations` on `locations`.`id` = `user_details`.`office_id` 
            INNER join `chapter_students` on `chapter_students`.`user_id` = `user_details`.`user_id` 
            INNER join `certificates` on `certificates`.`user_id` = `chapter_students`.`user_id`  
            where `locations`.`state_id` = '.$state_id.'  and `chapter_students`.`course_id` = '.$course_id.' and `certificates`.`course_id` = '.$course_id.' and `users`.`active` = 1 and chapter_students.user_id = certificates.user_id and user_details.designation_id = 9 group by  `certificates`.`user_id`');

       
               
        $uptoGcompleted = count($uptoGcompleted);
         
        $uptoGinprogress =  DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->join('locations', 'locations.id', '=', 'user_details.office_id')
                            ->rightjoin('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                            ->rightjoin('certificates', 'certificates.user_id','=','user_details.user_id')
                            ->where('locations.state_id',$state_id)
                            ->where('chapter_students.course_id',$course_id)
                            ->where('users.active','1')
                            ->groupBy('chapter_students.user_id')
                            ->where('user_details.designation_id','9')->get();
                            
        $uptoGinprogress =count($uptoGinprogress);
                                   
        $total =  $uptoGinprogress -  $uptoGcompleted; 
        if($total>0){
            $total = $total;
        }else{
            $total = "0";
        }                
        return $total;
    }

    public function mdpCourseStateWiseCountComplete($stateid,$course_id)
    {
        $coursecount = DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->join('locations', 'locations.id', '=', 'user_details.office_id')
                            ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                            ->join('courses', 'courses.id','=','certificates.course_id')
                            ->where('locations.state_id',$stateid)
                            ->where('courses.published','1')
                            ->where('certificates.course_id',$course_id)
                            ->where('users.active','1')
                            ->where('user_details.designation_id','!=','9')
                            ->count();

        return $coursecount;
    }

    public function mdpCourseStateWiseCountInprogress($stateid,$course_id)
    {
        $completecoursecount = DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->join('locations', 'locations.id', '=', 'user_details.office_id')
                            ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                            ->join('courses', 'courses.id','=','certificates.course_id')
                            ->where('locations.state_id',$stateid)
                            ->where('courses.published','1')
                            ->where('certificates.course_id',$course_id)
                            ->where('users.active','1')
                            ->where('user_details.designation_id','!=','9')
                            ->count();

        $inprogresscoursecount =  DB::table('users')
                            ->join('user_details', 'users.id', '=', 'user_details.user_id')
                            ->join('locations', 'locations.id', '=', 'user_details.office_id')
                            ->join('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                            ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                            ->where('locations.state_id',$stateid)
                            ->where('chapter_students.course_id',$course_id)
                            ->where('users.active','1')
                            ->groupBy('chapter_students.user_id')
                            ->where('user_details.designation_id','!=','9')
                            ->get();
                            
        $inprogresscoursecount =count($inprogresscoursecount);                    

        $total =  $inprogresscoursecount -  $completecoursecount;                 
        if($total>0){
            $total = $total;
        }else{
            $total = "0";
        }
        return $inprogresscoursecount;
    }
    

    public function tdpallocated($designation){
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwisecompcount = "4";
            $desigwiseaspercompcount = "4";
        }elseif($designation == "Scientist-F"){
            $desigwisecompcount = "4";
            $desigwiseaspercompcount = "0";

        }else{
            $desigwisecompcount = "0";
            $desigwiseaspercompcount = "0";

        }
        return [$desigwisecompcount,$desigwiseaspercompcount];
       
    }


    public function tdpdesigwisecompleted($empid,$designation)
    {

        $desigwisecompcountmix = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[111,115])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();

        if($desigwisecompcountmix==2){
            $desigwisecompcountmix = "1";
        }else{
            $desigwisecompcountmix = "0";
        }
        
        $desigwisecompcount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[264, 242, 267, 254, 249, 337, 338, 352, 339])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();
        $total = $desigwisecompcountmix + $desigwisecompcount;
        return $total;
    }

    public function tdpinprogress($empid,$designation){
        
            $desigwisecomparray = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[264, 242, 267, 111,115, 254, 249, 337, 338, 352, 339])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->groupBy('certificates.course_id')
                                ->select('certificates.course_id')
                                ->pluck('certificates.course_id');

            $tdpinprogresscount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                                ->whereIn('chapter_students.course_id',[264, 242, 267, 111,115, 254, 249, 337, 338, 352, 339])
                                ->whereNotIn('chapter_students.course_id',$desigwisecomparray)
                                ->where('chapter_students.user_id',$empid)
                                ->where('users.active','1')
                                ->groupBy('chapter_students.course_id')
                                ->get();

            $tdpinprogresscount= count($tdpinprogresscount);
        
        return $tdpinprogresscount;
    }

    public function tdpdesigwiseaspercompleted($empid,$designation)
    {

        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwisecompcount1 = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[291,292,295])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();
            if($desigwisecompcount1=="3"){
                $desigwisecompcount1 = "1";
            }else{
                $desigwisecompcount1 = "0";
            }

            $desigwisecompcount2 = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[343,246,296,297,300])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();
            if($desigwisecompcount2=="5"){
                $desigwisecompcount2 = "1";
            }else{
                $desigwisecompcount2 = "0";
            }

            $desigwisecompcount3 = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[318,321,323,328,332,331])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();
            if($desigwisecompcount3=="6"){
                $desigwisecompcount3 = "1";
            }else{
                $desigwisecompcount3 = "0";
            }

            $desigwisecompcount4 = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[213,187,217])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();
            if($desigwisecompcount4=="3"){
                $desigwisecompcount4 = "1";
            }else{
                $desigwisecompcount4 = "0";
            }

            $desigwisecompcount5 = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[342,191])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();
            if($desigwisecompcount5=="2"){
                $desigwisecompcount5 = "1";
            }else{
                $desigwisecompcount5 = "0";
            }

            $desigwisecompcount6 = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[304 ,307])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();
            if($desigwisecompcount6=="2"){
                $desigwisecompcount6 = "1";
            }else{
                $desigwisecompcount6 = "0";
            }

            $desigwisecompcount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[344, 248, 160,342, 173, 176, 347, 179, 182, 180, 195, 211, 199,340,302,341,160,210,345,348])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->count();

            $desigwisecompcount = $desigwisecompcount + $desigwisecompcount1 + $desigwisecompcount2 + $desigwisecompcount3 + $desigwisecompcount4 + $desigwisecompcount5 + $desigwisecompcount6;
             
        }elseif($designation == "Scientist-F"){
            $desigwisecompcount = "0";

        }else{
            $desigwisecompcount = "0";

        }
        
        return $desigwisecompcount;
    }

    public function tdpasperinprogress($empid,$designation){
        
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwisecomparray = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('certificates', 'certificates.user_id','=','user_details.user_id')
                                ->whereIn('certificates.course_id',[344, 248, 160,342, 173, 176, 347, 179, 182, 180, 195, 211, 199, 213, 187,217,340,302,341,160,210,342,304,307,345,348,191, 291,292,295, 343,246,296,297,300, 318,321,323,328,332,331])
                                ->where('certificates.user_id',$empid)
                                ->where('users.active','1')
                                ->groupBy('certificates.course_id')
                                ->select('certificates.course_id')
                                ->pluck('certificates.course_id');

            $mdpinprogresscount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                                ->whereIn('chapter_students.course_id',[344, 248, 160,342, 173, 176, 347, 179, 182, 180, 195, 211, 199, 213, 187,217,340,302,341,160,210,342,304,307,345,348,191, 291,292,295, 343,246,296,297,300, 318,321,323,328,332,331])
                                ->whereNotIn('chapter_students.course_id',$desigwisecomparray)
                                ->where('chapter_students.user_id',$empid)
                                ->where('users.active','1')
                                ->groupBy('chapter_students.course_id')
                                ->get();
            $mdpinprogresscount= count($mdpinprogresscount);

        }elseif($designation == "Scientist-F"){
            $mdpinprogresscount= "0";
        }else{
                              
            $mdpinprogresscount= "0";
        }
        
        return $mdpinprogresscount;
    }



 public function topTenUsersTDPCourses($year,$userid)
    {
        //  if($year==2021){
        //    $year1=array(2020,2021); 
        //    $year2 = implode(',', $year1);
        // }
        // else{
        //      $year1=array($year); 
        //    $year2 = implode(',', $year1);

        // }
       
        $topTenTDP = DB::table('certificates')
                    ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                    ->join('users', 'users.id', '=', 'user_details.user_id')
                    ->join('courses', 'courses.id','=','certificates.course_id')
                    ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at)= $year)oot" ), function( $join )
                                 {
                                  $join->on( 'oot.user_id', '=', 'users.id' )
                                       ->on("oot.item_id","=","courses.id");
                    })
                    ->where('certificates.status','1')
                    ->where('users.active','1')
                    ->where('courses.track_id','1')
                    ->whereYear('certificates.created_at',$year)
                  //  ->whereIn(DB::raw('year(certificates.created_at)') , $year1)
                    ->where('certificates.user_id',$userid)
                    ->count();
                   

        return $topTenTDP;
    }

 public function topTenUsersMDPCourses($year,$userid)
    {
         
          if($year==2021){
           $year1=array(2020,2021); 
           $year2 = implode(',', $year1);
        }
        else{
             $year1=array($year); 
           $year2 = implode(',', $year1);

        }
      
        $topTenMDP = DB::table('certificates')
                    ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                    ->join('users', 'users.id', '=', 'user_details.user_id')
                    ->join('courses', 'courses.id','=','certificates.course_id')
                    ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at) in ($year2))oot" ), function( $join )
                                 {
                                  $join->on( 'oot.user_id', '=', 'users.id' )
                                       ->on("oot.item_id","=","courses.id");
                    })
                    ->where('certificates.status','1')
                    ->where('users.active','1')
                    ->where('courses.track_id','2')
                  //  ->whereYear('certificates.created_at',$year)

             ->whereIn(DB::raw('year(certificates.created_at)') , $year1)
                    ->where('certificates.user_id',$userid)
                    ->count();

        return $topTenMDP;
    }

    public function topFiveStatewise($state_id,$year)
    {
         if($year==2021){
           $year1=array(2020,2021); 
           $year2 = implode(',', $year1);
        }
        else{
             $year1=array($year); 
           $year2 = implode(',', $year1);

        }
        $studentid = auth()->user()->id;
        $track = DB::table('user_tracks')->where('user_id',$studentid)->first();
        $track_id = $track->track_id;
       
        $data=DB::table('certificates')
            ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
            ->join('users', 'users.id', '=', 'user_details.user_id')
            ->join('locations', 'locations.id', '=', 'user_details.office_id')
            ->join('designations', 'user_details.designation_id','=','designations.id')
            ->join('courses', 'courses.id','=','certificates.course_id')
            ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at) in ($year2))oot" ), function( $join )
                                 {
                                  $join->on( 'oot.user_id', '=', 'users.id' )
                                       ->on("oot.item_id","=","courses.id");
                                 })

            ->select(DB::raw("CONCAT(users.first_name,' ',users.last_name) AS employee_name"),'users.emp_code as emp_code','users.email as email','certificates.user_id as userid','designations.designation as designation','user_details.hog_id as hog_id',DB::raw('COUNT(certificates.user_id) as course_count'))->groupBy('certificates.user_id')
            ->orderBy('course_count','DESC')
            ->where('certificates.status','1')
            ->where('users.active','1')
            //->where('courses.track_id',$track_id)
            ->where('locations.state_id',$state_id)
            ->whereIn(DB::raw('year(certificates.created_at)') , $year1)
            //->whereYear('certificates.created_at',$year)
            ->limit(5)->get();

        
        return $data;
    }

public function topfiveTDPstatewise($year,$userid)
    {
         if($year==2021){
           $year1=array(2020,2021); 
           $year2 = implode(',', $year1);
        }
        else{
             $year1=array($year); 
           $year2 = implode(',', $year1);

        }
       
        $topTenTDP = DB::table('certificates')
                    ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                    ->join('users', 'users.id', '=', 'user_details.user_id')
                    ->join('courses', 'courses.id','=','certificates.course_id')
                    ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at) in($year2))oot" ), function( $join )
                                 {
                                  $join->on( 'oot.user_id', '=', 'users.id' )
                                       ->on("oot.item_id","=","courses.id");
                    })
                    ->where('certificates.status','1')
                    ->where('users.active','1')
                    ->where('courses.track_id','1')
                    //->whereYear('certificates.created_at',$year)
                     ->whereIn(DB::raw('year(certificates.created_at)') , $year1)
                    ->where('certificates.user_id',$userid)
                    ->count();

        return $topTenTDP;
    }

    public function topfiveMDPstatewise($year,$userid)
    {
          if($year==2021){
           $year1=array(2020,2021); 
           $year2 = implode(',', $year1);
        }
        else{
             $year1=array($year); 
           $year2 = implode(',', $year1);

        }
        $topTenMDP = DB::table('certificates')
                    ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                    ->join('users', 'users.id', '=', 'user_details.user_id')
                    ->join('courses', 'courses.id','=','certificates.course_id')
                    ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at) in ($year2))oot" ), function( $join )
                                 {
                                  $join->on( 'oot.user_id', '=', 'users.id' )
                                       ->on("oot.item_id","=","courses.id");
                    })
                    ->where('certificates.status','1')
                    ->where('users.active','1')
                    ->where('courses.track_id','2')
                   // ->whereYear('certificates.created_at',$year)
                    ->where('certificates.user_id',$userid)
                     ->whereIn(DB::raw('year(certificates.created_at)') , $year1)
                    ->count();

        return $topTenMDP;
    }


//Manish 05072021
        public function tdp_allocated($designation){
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwisecompcount = "8";
        }elseif($designation == "Scientist-F"){
            $desigwisecompcount = "4";

        }else{
            $desigwisecompcount = "0";

        }
        
        return $desigwisecompcount;
    }
    


    public function desigwisetdpcompleted($empid,$designation)
    {

        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){
               
            // $desigwisecompcount = DB::table('users')
            //                     ->join('user_details', 'users.id', '=', 'user_details.user_id')
            //                     ->join('certificates', 'certificates.user_id','=','user_details.user_id')
            //                     ->whereIn('certificates.course_id',[288,287,285,286])
            //                     ->where('certificates.user_id',$empid)
            //                     ->where('users.active','1')
            //                     ->count();


            $desigwisecompcount =  DB::select('SELECT MAX(CASE WHEN tot_count_front >= tot_count_backend AND  tot_count_front >= tot_count_cloudnetwork AND tot_count_front >= tot_count_aiml_deeplearn 
THEN tot_count_front 
           WHEN tot_count_backend >= tot_count_front AND   tot_count_backend >= tot_count_cloudnetwork AND   tot_count_backend >= tot_count_aiml_deeplearn THEN tot_count_backend
          WHEN tot_count_cloudnetwork >= tot_count_front AND   tot_count_cloudnetwork >= tot_count_backend AND   tot_count_cloudnetwork >= tot_count_aiml_deeplearn THEN if(tot_count_cloudnetwork>=7,8,tot_count_cloudnetwork)
           ELSE tot_count_aiml_deeplearn           
           END)AS tdptot FROM
(Select 
            (if(sum(case when c.course_id in(348,340,302,341,160,210) then 1 else 0 end)>=1,1,0)
           +if(sum( case when  c.course_id in(342,191) then 1 else 0 end)>=1 ,1,0)
           +if(sum( case when  c.course_id in(304 ,307) then 1 else 0 end)>=1,1,0)
           +sum( case when  c.course_id=345 then 1 else 0 end)
            +if(sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)>=4,4,sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end))
           ) tot_count_front,
           (if(sum(case when c.course_id in(173,176,347,179,182,180,195) then 1 else 0 end)>=1,1,0)
           +sum( case when  c.course_id =211 then 1 else 0 end)
           +sum( case when  c.course_id=199 then 1 else 0 end)
           +if(sum( case when  c.course_id in(213,187,217) then 1 else 0 end)>=1,1,0)
            +if(sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)>=4,4,sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end))
           ) tot_count_backend,
           (if(sum(case when c.course_id in(291,292,295) then 1 else 0 end)>=1,1,0)
            +if(sum( case when  c.course_id in(343,246,296,297,300) then 1 else 0 end)>=1,1,0)
           +if(sum( case when  c.course_id in(318,321,323,328,332,331) then 1 else 0 end)>=1,1,0)
            +if(sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)>=4,4,sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end))
           ) tot_count_cloudnetwork, (sum(case when c.course_id =344 then 1 else 0 end)
            +sum( case when  c.course_id=248 then 1 else 0 end)
           +sum( case when  c.course_id=160 then 1 else 0 end)
               +if(sum( case when  c.course_id in(342,191) then 1 else 0 end)>=1,1,0)                       
            +if(sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)>=4,4,sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end))
           ) tot_count_aiml_deeplearn
                   From certificates c join(select orders.user_id,order_items.item_id,orders.created_at from orders join order_items on order_items.order_id=orders.id where year(orders.created_at)=2021 )oot on  oot.user_id=c.user_id and oot.item_id=c.course_id where year(c.created_at)=2021  and c.user_id='.$empid.') TAB');
           
                            
        $desigwisecompcount=$desigwisecompcount[0]->tdptot;

        }elseif($designation == "Scientist-F"){
            $desigwisecompcount = DB::select('SELECT tot_count_aiml_deeplearn AS tdptot FROM
(Select if(sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)>=4,4,sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)
           ) tot_count_aiml_deeplearn
                   From certificates c
				   join(select orders.user_id,order_items.item_id,orders.created_at from orders join order_items on order_items.order_id=orders.id where year(orders.created_at)=2021 )oot on  oot.user_id=c.user_id and oot.item_id=c.course_id
				   where year(c.created_at)=2021  and  c.user_id='.$empid.') TAB');
$desigwisecompcount=$desigwisecompcount[0]->tdptot;
        }else{
            $desigwisecompcount =0; 

        }
        
        return $desigwisecompcount;
    }


     public function tdp_inprogress($empid,$designation){
        
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){
      

 $desigwiseprogress =  DB::select('
SELECT MAX(CASE WHEN tot_count_front >= tot_count_backend AND  tot_count_front >= tot_count_cloudnetwork AND tot_count_front >= tot_count_aiml_deeplearn 
THEN tot_count_front 
         WHEN tot_count_backend >= tot_count_front AND   tot_count_backend >= tot_count_cloudnetwork AND   tot_count_backend >= tot_count_aiml_deeplearn THEN tot_count_backend
        WHEN tot_count_cloudnetwork >= tot_count_front AND   tot_count_cloudnetwork >=tot_count_backend AND   tot_count_cloudnetwork >=tot_count_aiml_deeplearn THEN if(tot_count_cloudnetwork>=7,8,tot_count_cloudnetwork)
         ELSE tot_count_aiml_deeplearn           
         END)AS tdpprog FROM
(Select 
          (if(sum(DISTINCT case when c.course_id in(348,340,302,341,160,210) then 1 else 0 end)>=1,1,0)
         +if(sum(DISTINCT case when  c.course_id in(342,191) then 1 else 0 end)>=1 ,1,0)
         +if(sum(DISTINCT case when  c.course_id in(304 ,307) then 1 else 0 end)>=1,1,0)
         +sum(DISTINCT case when  c.course_id=345 then 1 else 0 end)
          +if(count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))>=4,4,count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end)))
         ) tot_count_front,
         (if(sum(DISTINCT case when c.course_id in(173,176,347,179,182,180,195) then 1 else 0 end)>=1,1,0)
         +sum(DISTINCT case when  c.course_id =211 then 1 else 0 end)
         +sum(DISTINCT case when  c.course_id=199 then 1 else 0 end)
         +if(sum(DISTINCT case when  c.course_id in(213,187,217) then 1 else 0 end)>=1,1,0)
          +if(count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))>=4,4,count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end)))
         ) tot_count_backend,
         (if(sum(DISTINCT case when c.course_id in(291,292,295) then 1 else 0 end)>=1,1,0)
          +if(sum(DISTINCT case when  c.course_id in(343,246,296,297,300) then 1 else 0 end)>=1,1,0)
         +if(sum(DISTINCT case when  c.course_id in(318,321,323,328,332,331) then 1 else 0 end)>=1,1,0)
          +if(count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))>=4,4,count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end)))
         ) tot_count_cloudnetwork, (sum(DISTINCT case when c.course_id =344 then 1 else 0 end)
          +sum(DISTINCT case when  c.course_id=248 then 1 else 0 end)
         +sum(DISTINCT case when  c.course_id=160 then 1 else 0 end)
             +if(sum(DISTINCT case when  c.course_id in(342,191) then 1 else 0 end)>=1,1,0)                       
          +if(count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))>=4,4,count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end)))
         ) tot_count_aiml_deeplearn
                 From chapter_students c join(select orders.user_id,order_items.item_id,orders.created_at from orders join order_items on order_items.order_id=orders.id where year(orders.created_at)=2021 )oot on  oot.user_id=c.user_id and oot.item_id=c.course_id where year(c.created_at)=2021 and c.c_status=1 and  c.user_id='.$empid.' ) TAB');




                              // select * from users u join user_details ud  on u.id=ud.user_id join certificates on c.user_id=ud.user_id  where c.course_id in(288,287,285,286) and c.user_id=2504 and u.active=1
                          
      $desigwiseprogress=$desigwiseprogress[0]->tdpprog;

      }elseif($designation == "Scientist-F"){
          $desigwiseprogress = DB::select('SELECT tot_count_aiml_deeplearn AS tdpprog FROM
          (Select if(count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))>=4,4,count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))
                     ) tot_count_aiml_deeplearn
                             From chapter_students c
                             join(select orders.user_id,order_items.item_id,orders.created_at from orders join order_items on order_items.order_id=orders.id where year(orders.created_at)=2021 )oot on  oot.user_id=c.user_id and oot.item_id=c.course_id
                             where year(c.created_at)=2021 and c.c_status=1  and  c.user_id='.$empid.') TAB');
$desigwiseprogress=$desigwiseprogress[0]->tdpprog;
      }else{
          $desigwiseprogress=0;
          
      }
      
      return $desigwiseprogress;
  }








    public function statevidyakoshAdmin($state_id)
    {

      //  $stateAdmin=User::join('user_details', 'users.id', '=', 'user_details.user_id')
      //                  ->join('locations', 'locations.id', '=', 'user_details.office_id')
      //                  ->join('states', 'states.id', '=', 'locations.state_id')
      //                  ->select('users.email')
      //                  ->where('is_admin','=','1')
      //                  ->where('parent_office_id','!=','0')
      //                  ->where('state_id','=',$state_id)
      //                  ->first();
			 $stateAdmin=User::join('user_tracks', 'users.id', '=', 'user_tracks.user_id')
			->select('users.email')
			->where('user_tracks.state_id','=',$state_id)
			->first();
  
        return $stateAdmin;
        
    }



    public function tdptotalcompcurrentyrar($empid,$designation)
    {

//DB::enableQueryLog();
        $tottdpcourse = DB::table('certificates')
        ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
        ->join('users', 'users.id', '=', 'user_details.user_id')
        ->join('courses', 'courses.id','=','certificates.course_id')
        ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at)=2021)oot" ), function( $join )
                     {
                      $join->on( 'oot.user_id', '=', 'users.id' )
                           ->on("oot.item_id","=","courses.id");
        })
        ->where('certificates.status','1')
        ->where('users.active','1')
        ->where('courses.track_id','1')
       ->whereYear('certificates.created_at',2021)
        //->whereIn(DB::raw('year(certificates.created_at)') ,2021)
        ->where('certificates.user_id',$empid)
        ->count();
        //dd(DB::getQueryLog());
        return $tottdpcourse;
    }



    public function mdptotalcompcurrentyrar($empid,$designation)
    {
        $year = date('Y');
        $prev=$year-1;
        $year1=array($year,$prev); 
        $year2 = implode(',', $year1);
//DB::enableQueryLog();
        $totmdpcourse =DB::table('certificates')
        ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
        ->join('users', 'users.id', '=', 'user_details.user_id')
        ->join('courses', 'courses.id','=','certificates.course_id')
        ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at) in ($year2))oot" ), function( $join )
                     {
                      $join->on( 'oot.user_id', '=', 'users.id' )
                           ->on("oot.item_id","=","courses.id");
        })
        ->where('certificates.status','1')
        ->where('users.active','1')
        ->where('courses.track_id','2')
       // ->whereYear('certificates.created_at',$year)
        ->where('certificates.user_id',$empid)
         ->whereIn(DB::raw('year(certificates.created_at)') , $year1)
        ->count();
       // dd(DB::getQueryLog());
        return $totmdpcourse;
    }




    public function mdptotaldesigwise($designationid)
    {
      
        $year = date('Y');
     
        $totmdpcourse =DB::select('
        select a.desig, a.designation,count(a.id), count(case when b.user_id is not null then 1 else null end) course_completed from 
    (SELECT ud.designation_id desig,u.id id, d.designation designation FROM `users` u 
    join user_details ud on u.id=ud.user_id 
    inner join designations d on d.id=ud.designation_id 
    where u.active=1)a 
    left join (select user_id,count(course_id) from certificates where course_id in (283,282,280,281,279,288,287,285,286)  group by user_id )b 
     on b.user_id=a.id where a.desig='.$designationid.'');
      
        return $totmdpcourse;
    }
   

    public function tdptotaldesigwise($designationid)
    {
      
        $year = date('Y');
     
        $totmdpcourse =DB::select('
        select  count(case when b.user_id is not null then 1 else null end) course_completed from (SELECT ud.designation_id desig,u.id id, d.designation designation FROM `users` u join user_details ud on u.id=ud.user_id inner join designations d on d.id=ud.designation_id where u.active=1)a left join (select user_id,count(course_id) from certificates where course_id in(264,242,267,354,254,249,337,338,352,339) group by user_id )b on b.user_id=a.id where a.desig='.$designationid.'');
      
        return $totmdpcourse;
    }

    public function nicheareaacompusers($designationid)
    {
      
        $year = date('Y');
     
        $totmdpcourse =DB::select('
        SELECT course_id,count(user_id) as users FROM `certificates` where course_id='.$designationid.'');
      
        return $totmdpcourse;
    }
    public function nicheareaapursuingusers($designationid)
    {
      
        $year = date('Y');
     
        $totmdpcourse =DB::select('
        SELECT count(distinct (`user_id`)) as users FROM `chapter_students` where `course_id` ='.$designationid.'');
      
        return $totmdpcourse;
    }

public function monthwisetdp($designationid)
    {
      
        $year = date('Y');
     
        $totmdpcourse =DB::select('SELECT 
count(distinct(case when month(`created_at`)=1 then user_id else null end)) as month_01, 
count(distinct(case when month(`created_at`)=2 then user_id else null end)) as month_02, 
count(distinct(case when month(`created_at`)=3 then user_id else null end)) as month_03, 
count(distinct(case when month(`created_at`)=4 then user_id else null end)) as month_04, 
count(distinct(case when month(`created_at`)=5 then user_id else null end)) as month_05, 
count(distinct(case when month(`created_at`)=6 then user_id else null end)) as month_06 
FROM certificates where course_id in (264,242,267,354,254,249,337,338,352,339) and year(created_at)=2021
');
      
        return $totmdpcourse;
    }

    public function monthwisemdp($month)
    {
     // dd($month);
        $year = date('Y');
    
        $totmdpcourse =DB::select('select count( distinct user_id) count from certificates  where  course_id in (283,282,280,281,279,288,287,285,286)  and year(created_at)=2021 and month(created_at)='.$month.'
');
      
        return $totmdpcourse;
    }



public function usercoursedetails($empid,$designation)
    {
        $year = date('Y');
        $prev=$year-1;
        $year1=array($year,$prev); 
        $year2 = implode(',', $year1);
			$totmdpcourse =DB::select("SELECT `mdp_courses_enrol`,`mdp_courses_compl`,`mdp_courses_incompl`,`mdp_courses_progres`,`mdp_total_mandatory`,`mdp_mandatory_courses_compl`,`mdp_mandatory_courses_prog`,`tdp_courses_enrol`,	`tdp_courses_compl`,`tdp_courses_incompl`,`tdp_courses_progres`,`tdp_total_mandatory`,`tdp_mandatory_courses_compl`,`tdp_mandatory_courses_prog`,`tdp_asperworkarea_mandatory`,`tdp_mandatory_courses_asperworkarea_compl`,`tdp_mandatory_courses_asperworkarea_progress`
			FROM `user_details_2021` where user_id='".$empid."'
			");
        return $totmdpcourse;
    }

    public function stateemployee($stateid,$hogcode)
    {
      

//DB::enableQueryLog();
    $stateuser= DB::table('user_details_currentyear')    
        ->select('empcode','name','email','user_id','designation','hog_email','hogcode')
        ->whereIn('designation',['Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F'])
        ->where('hogcode',$hogcode)
        ->orderBy('designation', 'desc')
        ->orderBy('empcode', 'ASC')
        ->get();
       
//dd(DB::getQueryLog());
       

        return $stateuser;
     
    }
	
	
	
	
	
	
	

  public function employeeecoursedetails($empid,$designation)
    {
        $year = date('Y');
        $prev=$year-1;
        $year1=array($year,$prev); 
        $year2 = implode(',', $year1);
			$totmdpcourse =DB::select("SELECT (mdp_courses_compl+tdp_courses_compl)as totalcourses ,`mdp_courses_enrol`,`mdp_courses_compl`,`mdp_courses_incompl`,`mdp_courses_progres`,`mdp_total_mandatory`,`mdp_mandatory_courses_compl`,`mdp_mandatory_courses_prog`,`tdp_courses_enrol`,	`tdp_courses_compl`,`tdp_courses_incompl`,`tdp_courses_progres`,`tdp_total_mandatory`,`tdp_mandatory_courses_compl`,`tdp_mandatory_courses_prog`,`tdp_asperworkarea_mandatory`,`tdp_mandatory_courses_asperworkarea_compl`,`tdp_mandatory_courses_asperworkarea_progress`
			FROM `user_details_currentyear` where user_id='".$empid."'
			");
        return $totmdpcourse;
    }




public function hodemployee($hodempcode)
    {
      

//DB::enableQueryLog();
    $stateuser= DB::table('user_details_currentyear')    
        ->select('empcode','name','email','user_id','designation','hod_email','hodcode','hog_email','hogcode')
        ->whereIn('designation',['Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F'])
        ->where('hodcode',$hodempcode)
        ->orderBy('designation', 'desc')
        ->orderBy('empcode', 'ASC')
        ->get();
       
//dd(DB::getQueryLog());
       

        return $stateuser;
     
    }

   public function stateempdetailslist($stateid)
    {

      

  $stateuser= DB::table('digital_user_details')
                    ->leftjoin('users', 'users.emp_code', '=', 'digital_user_details.empcode')
                    ->join('user_details', 'users.id', '=', 'user_details.user_id')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->join('designations', 'designations.id', '=', 'user_details.designation_id')
                    ->select('users.emp_code','users.first_name','users.last_name','users.email','user_details.user_id','designations.designation')
                    ->where('active', '=', 1)
                    ->where('locations.state_id', $stateid)
                    ->whereIn('designations.id',[1,2,3,4,5,6,7,8])
                    ->orderBy('designations.designation', 'ASC')
                    ->orderBy('first_name', 'ASC')
                    ->get();

      

       

        
        return $stateuser;
     
    }
	
	
	 public function employeedetails($empid)
    {
      

//DB::enableQueryLog();
    $stateuser= DB::table('user_details_currentyear')    
        ->select('empcode','name','email','user_id','designation','hod_email','hodcode','hog_email','hogcode','state_id')
        ->whereIn('designation',['Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F'])
        ->where('user_id',$empid)
        ->get();
       
//dd(DB::getQueryLog());
       

        return $stateuser;
     
    }
	
	
    public function stateinactiveemployee($stateid,$hogcode)
    {
      

    $stateuser= DB::table('user_details_currentyear')    
        ->select('empcode','name','email','user_id','designation','hog_email','hogcode')
        ->whereIn('designation',['Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F'])
        ->where('hogcode',$hogcode)

        ->whereRaw("mdp_courses_compl+tdp_courses_compl < 1")
     
        
        ->orderBy('designation', 'desc')
        ->orderBy('empcode', 'ASC')
        ->get();
 
       

        return $stateuser;
     
    }
	
	  public function hodinactiveemployee($hodempcode)
    {
      

//DB::enableQueryLog();
    $stateuser= DB::table('user_details_2021')    
        ->select('empcode','name','email','user_id','designation','hod_email','hodcode','hog_email','hogcode')
        ->whereIn('designation',['Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F'])
        ->where('hodcode',$hodempcode)
        ->whereRaw("mdp_courses_compl+tdp_courses_compl < 1")
        ->orderBy('designation', 'desc')
        ->orderBy('empcode', 'ASC')
        ->get();
       
//dd(DB::getQueryLog());
       

        return $stateuser;
     
    }
	
	
	
	public function topTenperformerTDPCourses($year,$userid)
    {
        //  if($year==2021){
        //    $year1=array(2020,2021); 
        //    $year2 = implode(',', $year1);
        // }
        // else{
        //      $year1=array($year); 
        //    $year2 = implode(',', $year1);

        // }
       
        $topTenTDP = DB::table('certificates')
                    ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                    ->join('users', 'users.id', '=', 'user_details.user_id')
                    ->join('courses', 'courses.id','=','certificates.course_id')
                 
                    ->where('certificates.status','1')
                    ->where('users.active','1')
                    ->where('courses.track_id','1')
                    ->whereYear('certificates.created_at',$year)
               
                    ->where('certificates.user_id',$userid)
                    ->count();
                   

        return $topTenTDP;
    }

 public function topTenperformerMDPCourses($year,$userid)
    {
         
          if($year==2021){
           $year1=array(2020,2021); 
           $year2 = implode(',', $year1);
        }
        else{
             $year1=array($year); 
           $year2 = implode(',', $year1);

        }
      
        $topTenMDP = DB::table('certificates')
                    ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
                    ->join('users', 'users.id', '=', 'user_details.user_id')
                    ->join('courses', 'courses.id','=','certificates.course_id')
                   
                    ->where('certificates.status','1')
                    ->where('users.active','1')
                    ->where('courses.track_id','2')
                  //  ->whereYear('certificates.created_at',$year)

             ->whereIn(DB::raw('year(certificates.created_at)') , $year1)
                    ->where('certificates.user_id',$userid)
                    ->count();

        return $topTenMDP;
    }



public function notconductanywebinar($hogempcode)
    {
	$stateuser= DB::table('users') 
		->join('user_details', 'users.id', '=', 'user_details.user_id')
			->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
		->join('designations', 'user_details.designation_id', '=', 'designations.id')
        ->select('emp_code',DB::raw('CONCAT(users.first_name," ",users.last_name) as name'),'users.email','user_id','designations.designation','place_of_posting')
		->whereNotIn('users.emp_code',function($query) {
			$query->select('emp_code')->from('webinar_speakers_tbl');
			})
        ->whereIn('user_details.designation_id',[6,7,8])
		->where('user_details.hog_id',$hogempcode)
        ->where('users.active',1)
		->orderBy('place_of_posting', 'ASC')
		->orderBy(DB::raw('ABS(emp_code)'), 'ASC')
        ->get();	
        return $stateuser;
     
    }
	
	
public function notconductanywebinarstate($stateid)
    {
		$stateuser= DB::table('users') 
		->join('user_details', 'users.id', '=', 'user_details.user_id')
		->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
		->join('locations', 'locations.id', '=', 'user_details.office_id')
		->join('designations', 'user_details.designation_id', '=', 'designations.id')
        ->select('emp_code',DB::raw('CONCAT(users.first_name," ",users.last_name) as name'),'users.email','user_id','designations.designation','place_of_posting')
		->whereNotIn('users.emp_code',function($query) {
		$query->select('emp_code')->from('webinar_speakers_tbl');
			})
        ->whereIn('user_details.designation_id',[6,7,8])
		->where('locations.state_id',$stateid)
        ->where('users.active',1)
		->orderBy('place_of_posting', 'ASC')
		->orderBy(DB::raw('ABS(emp_code)'), 'ASC')
        ->get();	
	
        return $stateuser;
     
    }

    static function UserDetails($emp_code){
        return DB::table('users')
                 ->where(['active' => 1, 'emp_code' => $emp_code])
                 ->first();
         
     }

}
