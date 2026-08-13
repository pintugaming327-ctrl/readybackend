<?php
namespace App\Http\Controllers\Backend\Admin;
use App\Http\Controllers\Controller;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use PDF;
use Yajra\DataTables\DataTables;
class DgdashboardController extends Controller
{
/* ...............create by muzammil.......................*/


    public function dashboard(request $request)
    {
        $states = DB::table("states")->select('states.id', 'states.state')->get();
    if(($request->from_date)!= null && ($request->to_date) !=null){
        $fromdate = date_create($request->from_date);
        $from_date = date_format($fromdate,"Y-m-d ");
        $todate = date_create($request->to_date);
        $to_date = date_format($todate,"Y-m-d"); 
    }else{

        $from_date = $request->from_date;
        $to_date = $request->from_date; 
    }
        

       


/*============ 1. first chart data query =============*/ 
        if(!empty($from_date) && !empty($to_date)){

            $domain = DB::select("select a.name, count(user_id) as tot from (select id,name from categories ) a inner join (SELECT ct.category_id, a.training_id, ah.user_id user_id , ct.title, ct.track_id FROM attendances_history ah inner join attendances a on a.id=ah.attendance_id inner join crttrainings ct on ct.id=a.training_id and ah.present=1 and date(ct.start_date)>= '$from_date' and date(ct.end_date)<= '$to_date' group by ct.category_id,a.training_id,ah.user_id) b on a.id=b.category_id GROUP by a.name order by b.track_id,a.name;");

        }else{
            $domain=DB::select('select a.name as name, count(user_id) as tot from (select id,name from categories ) a inner join (SELECT ct.category_id, a.training_id, ah. user_id  user_id , ct.title FROM  attendances_history  ah inner join attendances a on a.id=ah.attendance_id inner join crttrainings ct on ct.id=a.training_id and ah.present=1 group by ct.category_id,ah. user_id ) b on a.id=b.category_id GROUP by a.name;');  
        }
      
        if(count($domain)>0){
            $graphdatahighchart="";
            $graphdata="";
            foreach($domain  as $statedata){
                $graphdatahighchart.="{name:'".$statedata->name."', y:".$statedata->tot."},";
            }
            foreach($domain  as $domaindata){
                $graphdata.="['".$domaindata->name."', ".$domaindata->tot."],";
            }
        }
        else{
            $graphdatahighchart="";
            $graphdata="";
            $statedata_name_date = '';
            $statedata_total_date = 0;
            $graphdatahighchart.="{name:'".$statedata_name_date."', y:".$statedata_total_date."},";
            $graphdata.="['".$statedata_name_date."', ".$statedata_total_date."],";

        }
         
        $graphdatahighchart= rtrim($graphdatahighchart,",");
        $arr['graphdatahighchart']=$graphdatahighchart;
        $graphdata= rtrim($graphdata,",");
        $arr['graphdata']=$graphdata;

/*============ 1. end first chart data query  ============*/ 
        



/*============ 2. Secound chart data query ============*/
        if(!empty($from_date) && !empty($to_date)){
            
        $elearning= DB::select("SELECT categories.name,count(distinct user_id) as tot FROM certificates join courses on courses.id=certificates.course_id join categories on categories.id=courses.category_id and categories.track_id!=3 where year(certificates.created_at)>=2021 and date(certificates.created_at)>= '$from_date' and date(certificates.created_at)<='$to_date' group by categories.id;");
        
        }else{
            $elearning=DB::select('SELECT categories.name,count(distinct user_id) as tot  FROM certificates join courses on courses.id=certificates.course_id  join categories on categories.id=courses.category_id and categories.track_id!=3 where year(certificates.created_at)>=2021  group by  categories.id;');
        }
       if(count($elearning)>0){
            $elea_graphdata="";
            $elearninggraphdata="";
            foreach($elearning  as $elearningdata){
                $elea_graphdata.="['".$elearningdata->name."', ".$elearningdata->tot."],";
            }
            foreach($elearning  as $elearningdata){
                $elearninggraphdata.="{name:'".$elearningdata->name."', y:".$elearningdata->tot."},";
            }
       }else{
            $elea_graphdata="";
            $elearninggraphdata="";
            $elearningdata_name_data = '';
            $elearningdata_total_date = 0;
            $elea_graphdata.="['".$elearningdata_name_data."', ".$elearningdata_total_date."],";
            $elearninggraphdata.="{name:'".$elearningdata_name_data."', y:".$elearningdata_total_date."},";
       }

        $elea_graphdata= rtrim($elea_graphdata,",");
        $arr['elea_graphdata']=$elea_graphdata;

        $elearninggraphdata= rtrim($elearninggraphdata,",");
        $arr['elearninggraphdata']=$elearninggraphdata;

/*============ 2. end Secound chart data query  ============*/





/*============ 3. Third chart data query    ============*/

        if(!empty($from_date) && !empty($to_date)){
            $domainwisetrng = DB::select("SELECT categories.name,count(crttrainings.category_id) as tot  FROM  crttrainings  join categories on categories.id=crttrainings.category_id where crttrainings.status=1 and crttrainings.training_type in (6,7) and date(crttrainings.start_date)>='$from_date' and date(crttrainings.end_date)<='$to_date' group by crttrainings.category_id;");
        }else{
            $domainwisetrng=DB::select('SELECT categories.name,count(crttrainings.category_id) as tot  FROM  crttrainings  join categories on categories.id=crttrainings.category_id where crttrainings.status=1 and crttrainings.training_type in (6,7) group by crttrainings.category_id;'); 
        }
        
        if(count($domainwisetrng)>0){
            $domainwisetrngchart="";
            foreach($domainwisetrng  as $domainwisetrngdata){
            $domainwisetrngchart.="{name:'".$domainwisetrngdata->name."', y:".$domainwisetrngdata->tot."},";
        }
        }else{
            $domainwisetrngchart="";
            $domainwisetrng_name_date = "";
            $domainwisetrng_total_date = 0 ;
            $domainwisetrngchart.="{name:'".$domainwisetrng_name_date."', y:".$domainwisetrng_total_date."},";
        }
        
        $domainwisetrngchart= rtrim($domainwisetrngchart,",");
        $arr['graphdatahighchart']=$domainwisetrngchart;

/*============ 3. end Third chart data query    ============*/





/*============ 4. Fourth chart data query  ============*/


        if(!empty($from_date) && !empty($to_date)){
            
         $trng = DB::select("SELECT crttrainings.state_id,states.state,count(*) tot FROM  crttrainings 
                 join categories on categories.id=crttrainings.category_id 
                 join states on states.id=crttrainings.state_id 
                 where crttrainings.training_type in (6,7) and crttrainings.status=1 and date(crttrainings.start_date)>= '$from_date' and date(crttrainings.end_date)<='$to_date' 
                 group by crttrainings.state_id  
                 order by state;");
        }else{
            $trng = DB::select('SELECT crttrainings.state_id,states.state,count(*) tot FROM  crttrainings 
                 join categories on categories.id=crttrainings.category_id 
                 join states on states.id=crttrainings.state_id 
                 where crttrainings.training_type in (6,7) and crttrainings.status=1
                 group by crttrainings.state_id  
                 order by state;');
        }

        if(count($trng)>0){
            $graphtrngdata="";
            foreach($trng  as $trngdata){
                $graphtrngdata.="['".$trngdata->state."', ".$trngdata->tot."],";
            }
            $graphdatahighchart1="";
            foreach($trng  as $statedata){
                $graphdatahighchart1.="{name:'".$statedata->state."', y:".$statedata->tot."},";
            }
        }else{
            $graphtrngdata="";
            $graphdatahighchart1="";
            $state_name_date = '';
            $state_total_date = 0;
            $graphtrngdata.="['".$state_total_date."', ".$state_total_date."],";
            $graphdatahighchart1.="['".$state_name_date."', ".$state_total_date."],";
        }

        $graphtrngdata= rtrim($graphtrngdata,",");
        $arr['graphtrngdata']=$graphtrngdata;
        
        $graphdatahighchart1= rtrim($graphdatahighchart1,",");
        $arr['graphdatahighchart1']=$graphdatahighchart1;

/*============ 4. END Fourth chart data query    ============*/





/*============ 5. chart data query end   ============*/

            if(!empty($from_date) && !empty($to_date)){
            $facultydetails = DB::select("select  a.cat_name as name ,count(distinct a.user_id) as tot from
                (SELECT categories.name cat_name, certificates.user_id ,categories.track_id  FROM certificates  
                join courses on courses.id=certificates.course_id 
                 join user_details_currentyear on  user_details_currentyear.user_id  = certificates.user_id   
                join categories on categories.id=courses.category_id and categories.track_id!=3
                where year(certificates.created_at)>=2021 and date(certificates.created_at)>= '$from_date' and date(certificates.created_at)<='$to_date') a 
                join 
                (select a.name cat_name, user_id from (select id,name from categories ) a 
                inner join 
                 (SELECT ct.category_id, a.training_id, ah.user_id user_id , ct.title, ct.track_id FROM attendances_history ah 
                join attendances a on a.id=ah.attendance_id 
                 join user_details_currentyear on  user_details_currentyear.user_id=ah.user_id   
                                     
                join crttrainings ct on ct.id=a.training_id and ah.present=1 and ct.track_id!=3 and date(ct.start_date)>= '$from_date' and date(ct.end_date)<= '$to_date'
                group by ct.category_id, a.training_id,ah.user_id) b 
                on a.id=b.category_id ) b 
                on a.user_id=b.user_id and a.cat_name=b.cat_name
                group by a.cat_name
                ORDER BY a.track_id, a.cat_name;");
        } else{
            $facultydetails = DB::select("select  a.cat_name as name ,count(distinct a.user_id) as tot from
            (SELECT categories.name cat_name, certificates.user_id ,categories.track_id  FROM certificates  
            join courses on courses.id=certificates.course_id 
             join user_details_currentyear on  user_details_currentyear.user_id  = certificates.user_id 
            join categories on categories.id=courses.category_id and categories.track_id!=3
            where year(certificates.created_at)>=2021) a 
            join 
            (select a.name cat_name, user_id from (select id,name from categories ) a 
            inner join 
             (SELECT ct.category_id, a.training_id, ah.user_id user_id , ct.title, ct.track_id FROM attendances_history ah 
            join attendances a on a.id=ah.attendance_id 
             join user_details_currentyear on  user_details_currentyear.user_id=ah.user_id 
                                 
            join crttrainings ct on ct.id=a.training_id and ah.present=1 and ct.track_id!=3
            group by ct.category_id, a.training_id,ah.user_id) b 
            on a.id=b.category_id ) b 
            on a.user_id=b.user_id and a.cat_name=b.cat_name
            group by a.cat_name
            ORDER BY a.track_id, a.cat_name;");

        }

        if(count($facultydetails)>0){
           $facultydetailschart="";
        foreach($facultydetails  as $facultydetailsdata){
            $facultydetailschart.="{name:'".$facultydetailsdata->name."', y:".$facultydetailsdata->tot."},";
        }
       
        }else{
            $facultydetailschart = "";
            $faculty_name_date = ''; 
            $faculty_total_date = 0; 
            $facultydetailschart.="{name:'".$faculty_name_date."', y:".$faculty_total_date."},";
        }        
         $facultydetailschart= rtrim($facultydetailschart,",");
        $arr['graphdatahighchart']=$facultydetailschart; 

/*============ 5. chart data query end   ============*/


    return view('backend.dgdasboard.dashboard',compact('graphdata','graphtrngdata','graphdatahighchart','graphdatahighchart1','facultydetailschart','domainwisetrngchart','elearninggraphdata','elea_graphdata','request'));
    }

    public function traineduserdetails(Request $request)
    {
        $departmentid="";
        $domain_name=$request->domain;
        $domain_id=DB::table('categories')->where('name',$domain_name)->select('id')->first();
        if(($request->from_date)!= null && ($request->to_date) !=null){
            $fromdate = date_create($request->from_date);
            $from_date = date_format($fromdate,"Y-m-d ");
            $todate = date_create($request->to_date);
            $to_date = date_format($todate,"Y-m-d"); 
        }else{
            $from_date = $request->from_date;
            $to_date = $request->from_date; 
        }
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

        if(!empty($from_date) && !empty($to_date)){

$totalDatauser=DB::select("select concat(users.first_name,' ',users.last_name) as name,concat(digital_user_details.hod_title,' ',digital_user_details.hodname) as hod_name,users.emp_code,users.email,states.state,locations.office_name ,attendances_history.user_id as userid,case
         when designations.designation in ( 'Scientific/Technical Assistant A', 'Scientific/Technical Assistant-A') then 'STA-A' 
         when designations.designation in  ('Scientific/Technical Assistant B' , 'Scientific/Technical Assistant-B' ) then 'STA-B'
         when designations.designation= 'Scientific Officer/Engineer-Sb' then 'SO/SB-SB'  
         else designations.designation end as designation,
         (select count(course_id) from certificates where user_id=userid and date(certificates.created_at)>='$from_date' and  date(certificates.created_at)<= '$to_date' ) course_count,
         (SELECT count(distinct training_id)  FROM attendances 
         join  attendances_history  on attendances.id=attendances_history.attendance_id   
         WHERE user_id=userid and attendances_history.present=1 and date(attendances.created_at)>= '$from_date' and date(attendances.created_at)<= '$to_date')as trngtot 
         from  crttrainings 
          inner join  attendances  on  crttrainings . id  =  attendances . training_id  
          inner join  attendances_history  on  attendances_history . attendance_id  =  attendances . id  
          inner join users on users.id=attendances_history.user_id inner join  user_details on user_details.user_id=users.id
           inner join locations on  locations.id=user_details.office_id 
         left join states on states.id=locations.state_id
          inner join designations on designations.id=user_details.designation_id 
         left join digital_user_details on digital_user_details.empcode = users.emp_code
         where  crttrainings.category_id=$domain_id->id and attendances_history.present=1 and 
         date(crttrainings.start_date)>= '$from_date' and date(crttrainings.end_date)<='$to_date'
         group by crttrainings.category_id , attendances_history.user_id
         order by states.state;");

        }else{
        $totalDatauser=DB::select("select concat(users.first_name,' ',users.last_name) as name,concat(digital_user_details.hod_title,' ',digital_user_details.hodname) as hod_name,users.emp_code,users.email,states.state,locations.office_name ,attendances_history.user_id as userid,case
         when designations.designation in ( 'Scientific/Technical Assistant A', 'Scientific/Technical Assistant-A') then 'STA-A' 
         when designations.designation in  ('Scientific/Technical Assistant B' , 'Scientific/Technical Assistant-B' ) then 'STA-B'
         when designations.designation= 'Scientific Officer/Engineer-Sb' then 'SO/SB-SB'  
         else designations.designation end as designation,
         (select count(course_id) from certificates where user_id=userid) course_count,
         (SELECT count(distinct training_id)  FROM attendances 
         join  attendances_history  on attendances.id=attendances_history.attendance_id   
         WHERE user_id=userid and attendances_history.present=1)as trngtot 
         from  crttrainings 
          inner join  attendances  on  crttrainings . id  =  attendances . training_id  
          inner join  attendances_history  on  attendances_history . attendance_id  =  attendances . id  
          inner join users on users.id=attendances_history.user_id inner join  user_details on user_details.user_id=users.id
           inner join locations on  locations.id=user_details.office_id 
         left join states on states.id=locations.state_id
          inner join designations on designations.id=user_details.designation_id 
         left join digital_user_details on digital_user_details.empcode = users.emp_code
         where  crttrainings.category_id=$domain_id->id and attendances_history.present=1 
         group by crttrainings.category_id , attendances_history.user_id
          order by states.state;");

        }  

        $totalData=count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;
        $data = array();
        $i=0;
        if(!empty($activeuser))
        { 
            foreach ($activeuser as $val)
            {
                $i++;
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->name;
                $nestedData['hod_name'] = $val->hod_name;
                $nestedData['email'] = $val->email;
                $nestedData['userid'] = $val->userid;
                $nestedData['state'] = $val->state;
                $nestedData['designation'] = $val->designation;
                $nestedData['course_count'] = $val->course_count;
                if($nestedData['trngtot'] = $val->trngtot == 0){
                    $nestedData['trngtot'] = '_';
                }
                else{
                    $nestedData['trngtot'] = $val->trngtot;
                    
                }
                $nestedData['office_name'] = $val->office_name;
                $nestedData['total'] = $val->trngtot + $val->course_count;
                $data[] = $nestedData;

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

    public function trainedusersubdetails(Request $request)
    {

        $userid=$request->domain;
        if(($request->from_date)!= null && ($request->to_date) !=null){
            $fromdate = date_create($request->from_date);
            $from_date = date_format($fromdate,"Y-m-d ");
            $todate = date_create($request->to_date);
            $to_date = date_format($todate,"Y-m-d"); 
        }else{
            $from_date = $request->from_date;
            $to_date = $request->from_date; 
        }

        if(!empty($from_date) && !empty($to_date)){
            $courses = DB::select("select courses.id as id, courses.title as title, courses.difficulty_id as difficulty_id, tracks.name as track_name, certificates.created_at, categories.name as domain_name, sub_categories.slug as sub_domain from courses 
                inner join certificates on courses.id = certificates.course_id
                inner join categories on categories.id = courses.category_id 
                inner join tracks on tracks.id = categories.track_id 
                inner join sub_categories on sub_categories.cat_id = categories.id
                where certificates.user_id = $userid and courses.published = '1' and date(certificates.created_at)>='$from_date' and date(certificates.created_at)<='$to_date' group by certificates.course_id;");
        }else{
            $courses = DB::select("select courses.id as id, courses.title as title, courses.difficulty_id as difficulty_id, tracks.name as track_name, certificates.created_at, categories.name as domain_name, sub_categories.slug as sub_domain from courses 
                inner join certificates on courses.id = certificates.course_id
                inner join categories on categories.id = courses.category_id 
                inner join tracks on tracks.id = categories.track_id
                inner join sub_categories on sub_categories.cat_id = categories.id
                where certificates.user_id = $userid and courses.published = '1' group by certificates.course_id;");
        }

        $totalData = count($courses);
        $totalFiltered = $totalData; 
        $data = array();
        $i="1";
        if(!empty($courses)){
            foreach ($courses as $val){
                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['track_name'] = $val->track_name;
                $nestedData['domain_name'] = $val->domain_name;
                $nestedData['sub_domain'] = $val->sub_domain;
                $nestedData['created_at'] = date("d-m-Y", strtotime($val->created_at));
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

        $data1 = array();
        $j="1";
        if(!empty($training)){
            foreach ($training as $val1){
                // dd($val1);
                $nestedDatas['tsno'] = $j;
                $nestedDatas['ttitle'] = $val1->title;
                $nestedDatas['training_for'] = $val1->training_for;
                $nestedDatas['domain'] = $val1->name;
                $nestedDatas['tfyear'] = $val1->year;
                $nestedDatas['tduration'] = date("d-m-Y", strtotime($val1->start_date))." To ".date("d-m-Y", strtotime($val1->end_date));
                $data1[] = $nestedDatas;
                $j++;
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data,   
            "data1"            => $data1   
        );

        echo json_encode($json_data);
    }

    public function trainedusersubdetails_classroom(Request $request)
    {
        $userid=$request->domain;
        if(($request->from_date)!= null && ($request->to_date) !=null){
            $fromdate = date_create($request->from_date);
            $from_date = date_format($fromdate,"Y-m-d ");
            $todate = date_create($request->to_date);
            $to_date = date_format($todate,"Y-m-d"); 
        }else{
            $from_date = $request->from_date;
            $to_date = $request->from_date; 
        }


if(!empty($from_date) && !empty($to_date)){
    $training = DB::select("select *, datediff(crttrainings.end_date,crttrainings.start_date)+1 as tduration from crttrainings inner join attendances on attendances.training_id = crttrainings.id inner join attendances_history on attendances.id = attendances_history.attendance_id inner join venues on crttrainings.venue_id = venues.id inner join states on crttrainings.state_id = states.id inner join years on crttrainings.year_id = years.id inner join crt_designations on crt_designations.crt_id = crttrainings.id inner join user_details on crt_designations.designation_id = user_details.designation_id inner join categories on categories.id = crttrainings.category_id where crttrainings.department_id = '1' and crttrainings.status = '1' and attendances_history.user_id =$userid and attendances_history.present = '1' and date(crttrainings.start_date)>='$from_date' and date(crttrainings.end_date)<= '$to_date' group by crttrainings.id;");
}else{
   $training = DB::select("select *, datediff(crttrainings.end_date,crttrainings.start_date)+1 as tduration from crttrainings inner join attendances on attendances.training_id = crttrainings.id inner join attendances_history on attendances.id = attendances_history.attendance_id inner join venues on crttrainings.venue_id = venues.id inner join states on crttrainings.state_id = states.id inner join years on crttrainings.year_id = years.id inner join crt_designations on crt_designations.crt_id = crttrainings.id inner join user_details on crt_designations.designation_id = user_details.designation_id inner join categories on categories.id = crttrainings.category_id where crttrainings.department_id = '1' and crttrainings.status = '1' and attendances_history.user_id =$userid and attendances_history.present = '1' group by crttrainings.id;");
}
        $totalData = count($training);
        $totalFiltered = $totalData; 
        
        $data = array();
        $j="1";
        if(!empty($training)){
            foreach ($training as $val1){
                $nestedDatas['tsno'] = $j;
                $nestedDatas['ttitle'] = $val1->title;
                $nestedDatas['training_for'] = $val1->training_for;
                $nestedDatas['domain'] = $val1->name;
                $nestedDatas['tfyear'] = $val1->year;
                $nestedDatas['start_date'] = date("d-m-Y", strtotime($val1->start_date));
                $nestedDatas['end_date'] = date("d-m-Y", strtotime($val1->end_date));
                $nestedDatas['tduration'] = $val1->tduration;
                $nestedDatas['state'] = $val1->state;

                $data[] = $nestedDatas;
                $j++;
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






    public function gettraineduserdetails(Request $request)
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

        $totalDatauser = DB::table("webinar_speakers_tbl")
        ->leftjoin('users', 'users.emp_code', '=', 'webinar_speakers_tbl.emp_code')
        ->leftjoin('user_details', 'users.id', '=', 'user_details.user_id')
        ->leftjoin('user_details', 'users.id', '=', 'user_details.user_id')
        ->leftjoin('states', 'locations.state_id', '=', 'states.id')
        ->select('present_date','present_by','desg_desc', 'webinar_speakers_tbl.emp_code','email_id','Subject','states.state','locations.office_name')
        ->orderBy('present_date','desc')
        ->get(); 

        $totalData=count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;

        $data = array();
        $i="1";
        if(!empty($activeuser)){
            foreach ($activeuser as $val){
                $date=date_create($val->present_date);
                $present_date=date_format($date,"d/m/Y");
                $nestedData['sno'] = $i;
                $nestedData['present_by'] = $val->present_by;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['desg_desc'] = $val->desg_desc;
                $nestedData['email_id'] = $val->email_id;
                $nestedData['Subject'] = $val->Subject;
                $nestedData['present_date'] = $present_date;
                $nestedData['state'] = $val->$state;
                $nestedData['office_name'] = $val->$office_name;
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

    public function trainingconducted(Request $request)
    {
        $departmentid="";
        $domain_name=$request->domain;
        $domain_id=DB::table('categories')->where('name',$domain_name)->select('id')->first();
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

        $totalDatauser=DB::select("select concat(users.first_name,'',users.last_name) as name,users.emp_code,users.email,states.state,locations.office_name ,attendances_history.user_id as userid,designations.designation,(select count(course_id) from certificates where user_id=userid) course_count,(SELECT count(distinct training_id)  FROM attendances join  attendances_history  on attendances.id=attendances_history.attendance_id   WHERE user_id=userid and attendances_history.present=1)as trngtot from  crttrainings  inner join  attendances  on  crttrainings . id  =  attendances . training_id  inner join  attendances_history  on  attendances_history . attendance_id  =  attendances . id  inner join users on users.id=attendances_history.user_id inner join  user_details on user_details.user_id=users.id inner join locations on  locations.id=user_details.office_id inner join states on states.id=locations.state_id inner join designations on designations.id=user_details.designation_id where  crttrainings.category_id=$domain_id->id group by attendances_history.user_id order by category_id");

        $totalData=count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;

        $data = array();
        $i="1";
        if(!empty($activeuser)){
            foreach ($activeuser as $val){
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->name;
                $nestedData['emp_code'] = $val->emp_code;
                $nestedData['email'] = $val->email;
                $nestedData['userid'] = $val->userid;
                $nestedData['state'] = $val->state;
                $nestedData['designation'] = $val->designation;
                $nestedData['course_count'] = $val->course_count;
                $nestedData['trngtot'] = $val->trngtot;
                $nestedData['office_name'] = $val->office_name;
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

    public function traineduserdetails_elearning(Request $request)
    {
        $departmentid="";
        $domain_name=$request->domain;
        $domain_id=DB::table('categories')->where('name',$domain_name)->select('id')->first();
        if(($request->from_date)!= null && ($request->to_date) !=null){
            $fromdate = date_create($request->from_date);
            $from_date = date_format($fromdate,"Y-m-d ");
            $todate = date_create($request->to_date);
            $to_date = date_format($todate,"Y-m-d"); 
        }else{
            $from_date = $request->from_date;
            $to_date = $request->from_date; 
        }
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
        if(!empty($from_date) && !empty($to_date)){
            $totalDatauser=DB::select("select certificates.user_id as userid,concat(users.first_name,'',users.last_name) as name,users.emp_code,concat(digital_user_details.hod_title,' ',digital_user_details.hodname) as hod_name,case
             when designations.designation in ( 'Scientific/Technical Assistant A', 'Scientific/Technical Assistant-A') then 'STA-A' 
             when designations.designation in  ('Scientific/Technical Assistant B' , 'Scientific/Technical Assistant-B' ) then 'STA-B'
             when designations.designation= 'Scientific Officer/Engineer-Sb' then 'SO/SB-SB'  
             else designations.designation end as designation  ,users.email,states.state,locations.office_name,
                (select count(course_id) from certificates where user_id=userid and date(certificates.created_at)>='$from_date' and date(certificates.created_at)<= '$to_date') course_count,
                (SELECT count(distinct training_id)  FROM attendances 
                join  attendances_history  on attendances.id=attendances_history.attendance_id   
                WHERE user_id=userid and attendances_history.present=1  and date(attendances.created_at)>='$from_date' and date(attendances.created_at)<= '$to_date')as trngtot
                from  certificates  
                join courses on courses.id=certificates.course_id  
                join categories on categories.id=courses.category_id and categories.track_id!=3
                inner join users on users.id=certificates.user_id
                inner join  user_details on user_details.user_id=users.id 
                inner join locations on  locations.id=user_details.office_id
                inner join designations on designations.id=user_details.designation_id
                left join states on states.id=locations.state_id  
                left join digital_user_details on digital_user_details.empcode = users.emp_code
                where  categories.id=$domain_id->id and year(certificates.created_at)>=2021 and date(certificates.created_at)>= '$from_date' and date(certificates.created_at)<='$to_date'
                group by certificates.user_id
                order by states.state;"); 
        }
        else{   

            $totalDatauser=DB::select("select certificates.user_id as userid,concat(users.first_name,'',users.last_name) as name,users.emp_code,concat(digital_user_details.hod_title,' ',digital_user_details.hodname) as hod_name,case
             when designations.designation in ( 'Scientific/Technical Assistant A', 'Scientific/Technical Assistant-A') then 'STA-A' 
             when designations.designation in  ('Scientific/Technical Assistant B' , 'Scientific/Technical Assistant-B' ) then 'STA-B'
             when designations.designation= 'Scientific Officer/Engineer-Sb' then 'SO/SB-SB'  
             else designations.designation end as designation  ,users.email,states.state,locations.office_name,
                (select count(course_id) from certificates where user_id=userid) course_count,
                (SELECT count(distinct training_id)  FROM attendances 
                join  attendances_history  on attendances.id=attendances_history.attendance_id   
                WHERE user_id=userid and attendances_history.present=1)as trngtot
                from  certificates  
                join courses on courses.id=certificates.course_id  
                join categories on categories.id=courses.category_id and categories.track_id!=3
                inner join users on users.id=certificates.user_id
                inner join  user_details on user_details.user_id=users.id 
                inner join locations on  locations.id=user_details.office_id
                inner join designations on designations.id=user_details.designation_id
                left join states on states.id=locations.state_id  
                left join digital_user_details on digital_user_details.empcode = users.emp_code
                where  categories.id=$domain_id->id and year(certificates.created_at)>=2021 
                group by certificates.user_id
                order by states.state;");        
        }

        $totalData=count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;
        $data = array();
        $i="1";

        if(!empty($activeuser)){
            foreach ($activeuser as $val){
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->name;
                $nestedData['hod_name'] = $val->hod_name;
                $nestedData['email'] = $val->email;
                $nestedData['userid'] = $val->userid;
                $nestedData['state'] = $val->state;
                $nestedData['designation'] = $val->designation;
                $nestedData['course_count'] = $val->course_count;
                if($nestedData['trngtot'] = $val->trngtot == 0){
                    $nestedData['trngtot'] = '_';
                }else{
                    $nestedData['trngtot'] = $val->trngtot;
                }
                $nestedData['office_name'] = $val->office_name;
                $nestedData['total'] = $val->trngtot + $val->course_count;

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

    public function traineduserdetails_total_trainings(Request $request)
    {
        $departmentid="";
        $domain_name=$request->domain;
        $domain_id=DB::table('categories')->where('name',$domain_name)->select('id')->first();
        if(($request->from_date)!= null && ($request->to_date) !=null){
            $fromdate = date_create($request->from_date);
            $from_date = date_format($fromdate,"Y-m-d ");
            $todate = date_create($request->to_date);
            $to_date = date_format($todate,"Y-m-d"); 
        }else{
            $from_date = $request->from_date;
            $to_date = $request->from_date; 
        }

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
        if(!empty($from_date) && !empty($to_date)){

        $totalDatauser=DB::select("SELECT categories.name, crttrainings.title,
         case 
         when crttrainings.mode_of_training = 1 then 'Online' 
         when crttrainings.mode_of_training = 0 then 'Offline'
         else crttrainings.mode_of_training
         end as mode_of_Training ,
         (select title from training_types where training_types.id = 6) as training_type,
         case when crttrainings.nomination_required = 1 THEN 
         (SELECT group_concat(designations.designation SEPARATOR ',')  as design FROM designations
         inner join crt_designations on designations.id = crt_designations.designation_id where crttrainings.id = crt_designations.crt_id 
         group by crt_designations.crt_id)
         else 'Nomination Not Reuired' end as training_for,
         datediff(end_date,start_date)+1 as duration_of_training,
         DATE_FORMAT(start_date, '%W %M %e %Y') as start_date,DATE_FORMAT(end_date, '%W %M %e %Y') as end_date,
         (SELECT count(distinct attendances_history.user_id)  FROM attendances 
         join  attendances_history  on attendances.id = attendances_history.attendance_id   
         WHERE attendances.training_id=crttrainings.id and attendances_history.present=1) as participation_training
         FROM crttrainings 
        join categories on categories.id=crttrainings.category_id where crttrainings.training_type=6 and crttrainings.status=1 and crttrainings.category_id=$domain_id->id and  date(crttrainings.start_date)>= '$from_date' and date(crttrainings.end_date)<='$to_date';");

        }

        else{

         $totalDatauser=DB::select("SELECT categories.name, crttrainings.title,
         case 
         when crttrainings.mode_of_training = 1 then 'Online' 
         when crttrainings.mode_of_training = 0 then 'Offline'
         else crttrainings.mode_of_training
         end as mode_of_Training ,
         (select title from training_types where training_types.id = 6) as training_type,
         case when crttrainings.nomination_required = 1 THEN 
         (SELECT group_concat(designations.designation SEPARATOR ',')  as design FROM designations
         inner join crt_designations on designations.id = crt_designations.designation_id where crttrainings.id = crt_designations.crt_id 
         group by crt_designations.crt_id)
         else 'Nomination Not Reuired' end as training_for,
         datediff(end_date,start_date)+1 as duration_of_training,
         DATE_FORMAT(start_date, '%W %M %e %Y') as start_date,DATE_FORMAT(end_date, '%W %M %e %Y') as end_date,
         (SELECT count(distinct attendances_history.user_id)  FROM attendances 
         join  attendances_history  on attendances.id = attendances_history.attendance_id   
         WHERE attendances.training_id=crttrainings.id and attendances_history.present=1) as participation_training
         FROM crttrainings 
        join categories on categories.id=crttrainings.category_id where crttrainings.training_type=6 and crttrainings.status=1 and crttrainings.category_id=$domain_id->id;");   
        }
        

        $totalData=count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;
        $data = array();
        $i="1";

        if(!empty($activeuser)){
            foreach ($activeuser as $val){
                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['name'] = $val->name;
                $nestedData['mode_of_Training'] = $val->mode_of_Training;
                $nestedData['training_type'] = $val->training_type;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['duration_of_training'] = $val->duration_of_training;
                $nestedData['start_date'] = $val->start_date;
                $nestedData['end_date'] = $val->end_date;
                // dd($nestedData['participation_training'] = $val->participation_training);
                if($nestedData['participation_training'] = $val->participation_training == 0){
                    $nestedData['participation_training'] = '_';
                }else{
                    $nestedData['participation_training'] = $val->participation_training;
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

    public function traineduserdetails_state_trainings(Request $request)
    { 
        $departmentid="";
        $state_name=$request->domain; 
        $state_id=DB::table('states')->where('state',$state_name)->select('id')->first(); 

        if(($request->from_date)!= null && ($request->to_date) !=null){
            $fromdate = date_create($request->from_date);
            $from_date = date_format($fromdate,"Y-m-d ");
            $todate = date_create($request->to_date);
            $to_date = date_format($todate,"Y-m-d"); 
        }else{
            $from_date = $request->from_date;
            $to_date = $request->from_date; 
        }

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
        if(!empty($from_date) && !empty($to_date)){

            $totalDatauser = DB::select("SELECT crttrainings.state_id,categories.name, crttrainings.id, crttrainings.title,
            case 
            when crttrainings.mode_of_training=1 then 'Online' 
            when crttrainings. mode_of_training =0 then 'Offline' 
            else crttrainings.mode_of_training
            end as mode_of_Training ,
             (select title from training_types where training_types.id= 6) as training_type,
             case when crttrainings.nomination_required=1 THEN 
             (SELECT   group_concat(designations.designation SEPARATOR ',')  as design FROM designations
            inner join crt_designations on designations.id=crt_designations.designation_id where crttrainings.id=crt_designations.crt_id 
             group by crt_designations.crt_id)
             else 'Nomination Not Reuired' end as training_for,
             datediff(end_date,start_date)+1 as duration_of_training,
             DATE_FORMAT(start_date, '%W %M %e %Y') as start_date,DATE_FORMAT(end_date, '%W %M %e %Y') as end_date,
             (SELECT count(distinct attendances_history.user_id)  FROM attendances 
             join attendances_history on attendances.id=attendances_history.attendance_id   
             WHERE attendances.training_id=crttrainings.id and attendances_history.present=1) as participation_training
             FROM crttrainings 
            join categories on categories.id=crttrainings.category_id where crttrainings.training_type in (6,7) and crttrainings.status=1 and  crttrainings.state_id=$state_id->id and date(crttrainings.start_date)>='$from_date' and date(crttrainings.end_date)<='$to_date'
            order by crttrainings.track_id, categories.name,  crttrainings.title;");
        }
        else{
               
            $totalDatauser=DB::select("SELECT crttrainings.state_id,categories.name, crttrainings.id, crttrainings.title,
            case 
            when crttrainings.mode_of_training=1 then 'Online' 
            when crttrainings. mode_of_training =0 then 'Offline' 
            else crttrainings.mode_of_training
            end as mode_of_Training ,
             (select title from training_types where training_types.id= 6) as training_type,
             case when crttrainings.nomination_required=1 THEN 
             (SELECT   group_concat(designations.designation SEPARATOR ',')  as design FROM designations
            inner join crt_designations on designations.id=crt_designations.designation_id where crttrainings.id=crt_designations.crt_id 
             group by crt_designations.crt_id)
             else 'Nomination Not Reuired' end as training_for,
             datediff(end_date,start_date)+1 as duration_of_training,
             DATE_FORMAT(start_date, '%W %M %e %Y') as start_date,DATE_FORMAT(end_date, '%W %M %e %Y') as end_date,
             (SELECT count(distinct attendances_history.user_id)  FROM attendances 
             join attendances_history on attendances.id=attendances_history.attendance_id   
             WHERE attendances.training_id=crttrainings.id and attendances_history.present=1) as participation_training
             FROM crttrainings 
            join categories on categories.id=crttrainings.category_id where crttrainings.training_type in (6,7) and crttrainings.status=1 and  crttrainings.state_id=$state_id->id
            order by crttrainings.track_id, categories.name,  crttrainings.title;"); 
        }
         

        $totalData=count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;
        $data = array();
        $i="1";

        if(!empty($activeuser)){
            foreach ($activeuser as $val){
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->name;
                $nestedData['title'] = $val->title;
                $nestedData['mode_of_Training'] = $val->mode_of_Training;
                $nestedData['training_type'] = $val->training_type;
                $nestedData['training_for'] = $val->training_for;
                $nestedData['duration_of_training'] = $val->duration_of_training;
                $nestedData['start_date'] = $val->start_date;
                $nestedData['end_date'] = $val->end_date;
                // dd($nestedData['participation_training'] = $val->participation_training);
                if($nestedData['participation_training'] = $val->participation_training == 0){
                    $nestedData['participation_training'] = '_';
                }else{
                    $nestedData['participation_training'] = $val->participation_training;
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
    public function both_elearning_and_classroom_trainings(Request $request)
    {
       
        $departmentid="";
        $domain_name=$request->domain;
        $domain_id=DB::table('categories')->where('name',$domain_name)->select('id')->first();
        if(($request->from_date)!= null && ($request->to_date) !=null){
            $fromdate = date_create($request->from_date);
            $from_date = date_format($fromdate,"Y-m-d ");
            $todate = date_create($request->to_date);
            $to_date = date_format($todate,"Y-m-d"); 
        }else{
            $from_date = $request->from_date;
            $to_date = $request->from_date; 
        }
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
           if(!empty($from_date) && !empty($to_date)){


            $totalDatauser = DB::select("select a.cat_name as name , a.user_id as userid ,a.name,a.empcode,a.email,a.state_name as state, a.hod_name, a.designation, a.division as office_name  from
                (SELECT cy.user_id uid,cy.name, cy.empcode, cy.email,cy.state_id,cy.state_name, cy.hod_name, cy.designation, cy.division, categories.id cid,  
                 categories.name cat_name, certificates.user_id user_id,categories.track_id  FROM certificates  
            join courses on courses.id=certificates.course_id 
             join user_details_currentyear cy on  cy.user_id  = certificates.user_id 
            join categories on categories.id=courses.category_id and categories.track_id!=3
            where year(certificates.created_at)>=2021 and categories.id=$domain_id->id ) a 
            join 
            (select a.name cat_name, user_id from (select id,name from categories ) a 
            inner join 
             (SELECT ct.category_id, a.training_id, ah.user_id user_id , ct.title, ct.track_id FROM attendances_history ah 
            join attendances a on a.id=ah.attendance_id 
             join user_details_currentyear on  user_details_currentyear.user_id=ah.user_id     
                             
            join crttrainings ct on ct.id=a.training_id and ah.present=1 and ct.track_id!=3 and date(ct.start_date)>='$from_date' and date(ct.end_date)<='$to_date'
            group by ct.category_id, a.training_id,ah.user_id) b 
            on a.id=b.category_id ) b 
            on a.user_id=b.user_id and a.cat_name=b.cat_name
            group by  a.cat_name, a.user_id
            order by  a.cat_name, a.user_id;");
			
			

        }else{

            $totalDatauser = DB::select("select a.cat_name as name , a.user_id as userid ,a.name,a.empcode,a.email,a.state_name as state, a.hod_name, a.designation, a.division as office_name  from
                (SELECT cy.user_id uid,cy.name, cy.empcode, cy.email,cy.state_id,cy.state_name, cy.hod_name, cy.designation, cy.division, categories.id cid,  
                 categories.name cat_name, certificates.user_id user_id,categories.track_id  FROM certificates  
            join courses on courses.id=certificates.course_id 
             join user_details_currentyear cy on  cy.user_id  = certificates.user_id 
            join categories on categories.id=courses.category_id and categories.track_id!=3
            where year(certificates.created_at)>=2021 and categories.id=$domain_id->id ) a 
            join 
            (select a.name cat_name, user_id from (select id,name from categories ) a 
            inner join 
             (SELECT ct.category_id, a.training_id, ah.user_id user_id , ct.title, ct.track_id FROM attendances_history ah 
            join attendances a on a.id=ah.attendance_id 
             join user_details_currentyear on  user_details_currentyear.user_id=ah.user_id     
                             
            join crttrainings ct on ct.id=a.training_id and ah.present=1 and ct.track_id!=3 
            group by ct.category_id, a.training_id,ah.user_id) b 
            on a.id=b.category_id ) b 
            on a.user_id=b.user_id and a.cat_name=b.cat_name
            group by  a.cat_name, a.user_id
            order by  a.cat_name, a.user_id;");
        }

        $totalData=count($totalDatauser);
        $totalFiltered = $totalData; 
        $activeuser=$totalDatauser;
        $data = array();
        $i="1";

        if(!empty($activeuser)){
            foreach ($activeuser as $val){
                $nestedData['sno'] = $i;
                $nestedData['name'] = $val->name;
                $nestedData['hod_name'] = $val->hod_name;
                $nestedData['email'] = $val->email;
                $nestedData['userid'] = $val->userid;
                $nestedData['state'] = $val->state;
                $nestedData['designation'] = $val->designation;
                $nestedData['office_name'] = $val->office_name;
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

    public function trainedusersubdetails_elearning1(Request $request)
    {
        
        $userid=$request->domain;

        if(($request->from_date)!= null && ($request->to_date) !=null){
            $fromdate = date_create($request->from_date);
            $from_date = date_format($fromdate,"Y-m-d ");
            $todate = date_create($request->to_date);
            $to_date = date_format($todate,"Y-m-d"); 
        }else{
            $from_date = $request->from_date;
            $to_date = $request->from_date; 
        }

if(!empty($from_date) && !empty($to_date)){

    $training = DB::select("select *, datediff(crttrainings.end_date,crttrainings.start_date)+1 as tduration from crttrainings inner join attendances on attendances.training_id = crttrainings.id inner join attendances_history on attendances.id = attendances_history.attendance_id inner join venues on crttrainings.venue_id = venues.id inner join states on crttrainings.state_id = states.id inner join years on crttrainings.year_id = years.id inner join crt_designations on crt_designations.crt_id = crttrainings.id inner join user_details on crt_designations.designation_id = user_details.designation_id inner join categories on categories.id = crttrainings.category_id where crttrainings.department_id ='1' and crttrainings.status = '1' and attendances_history.user_id =$userid and attendances_history.present ='1' and date(crttrainings.start_date)>= '$from_date' and date('crttrainings.end_date')<='$to_date' group by crttrainings.id;");
}else{
    
    $training = DB::select("select *, datediff(crttrainings.end_date,crttrainings.start_date)+1 as tduration from crttrainings inner join attendances on attendances.training_id = crttrainings.id inner join attendances_history on attendances.id = attendances_history.attendance_id inner join venues on crttrainings.venue_id = venues.id inner join states on crttrainings.state_id = states.id inner join years on crttrainings.year_id = years.id inner join crt_designations on crt_designations.crt_id = crttrainings.id inner join user_details on crt_designations.designation_id = user_details.designation_id inner join categories on categories.id = crttrainings.category_id where crttrainings.department_id ='1' and crttrainings.status = '1' and attendances_history.user_id =$userid and attendances_history.present ='1' group by crttrainings.id;");
}
        

        $totalData = count($training);
        $totalFiltered = $totalData; 
        $data = array();
        $j="1";
        if(!empty($training)){
            foreach ($training as $val1){
                $nestedDatas['tsno'] = $j;
                $nestedDatas['ttitle'] = $val1->title;
                $nestedDatas['training_for'] = $val1->training_for;
                $nestedDatas['domain'] = $val1->name;
                $nestedDatas['tfyear'] = $val1->year;
                $nestedDatas['start_date'] = date("d-m-Y", strtotime($val1->start_date));
                $nestedDatas['end_date'] = date("d-m-Y", strtotime($val1->end_date));
                $nestedDatas['tduration'] = $val1->tduration;
                $nestedDatas['state'] = $val1->state;
                $data[] = $nestedDatas;
                $j++;
            }
        }
        
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data,   
        );
        // dd($data);
    
        echo json_encode($json_data);

    
    }

    public function trainedusersubdetails_elearning(Request $request)
    {

        $userid=$request->domain;

        if(($request->from_date)!= null && ($request->to_date) !=null){
            $fromdate = date_create($request->from_date);
            $from_date = date_format($fromdate,"Y-m-d ");
            $todate = date_create($request->to_date);
            $to_date = date_format($todate,"Y-m-d"); 
        }else{
            $from_date = $request->from_date;
            $to_date = $request->from_date; 
        } 

        if(!empty($from_date) && !empty($to_date)){

            $courses = DB::select("select courses.id as id, courses.title as title, courses.difficulty_id as difficulty_id, tracks.name as track_name, certificates.created_at, categories.name as domain_name, sub_categories.slug as sub_domain from courses inner join certificates on courses.id = certificates.course_id inner join categories on categories.id = courses.category_id 
                inner join tracks on tracks.id = categories.track_id
                inner join sub_categories on sub_categories.cat_id = categories.id
                where certificates.user_id =$userid and courses.published = '1' and date(certificates.created_at)>= '$from_date' and date(certificates.created_at)<='$to_date' group by certificates.course_id;");
        }else{
            $courses = DB::select("select courses.id as id, courses.title as title, courses.difficulty_id as difficulty_id, tracks.name as track_name, certificates.created_at, categories.name as domain_name, sub_categories.slug as sub_domain from courses inner join certificates on courses.id = certificates.course_id inner join categories on categories.id = courses.category_id
             inner join tracks on tracks.id = categories.track_id 
             inner join sub_categories on sub_categories.cat_id = categories.id
             where certificates.user_id =$userid and courses.published = '1' group by certificates.course_id;");
        }
// dd($courses);
        $totalData = count($courses);
        $totalFiltered = $totalData; 
        $data = array();
        $i="1";
        if(!empty($courses)){
            foreach ($courses as $val){   
                $nestedData['sno'] = $i;
                $nestedData['title'] = $val->title;
                $nestedData['track_name'] = $val->track_name;
                // $nestedData['created_at'] = $val->created_at;
                $nestedData['domain_name'] = $val->domain_name;
                $nestedData['sub_domain'] = $val->sub_domain;
                $nestedData['created_at'] = date("d-m-Y", strtotime($val->created_at));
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
            "data"            => $data,    
        );
    
        echo json_encode($json_data);

    }
}
