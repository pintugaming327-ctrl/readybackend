<?php

namespace App\Models;

use DB;
use Illuminate\Database\Eloquent\Model;

class Usercoursedetails extends Model
{
     protected $table = 'user_details_2021';
	 

    protected $fillable = [
        'user_id','name','empcode','email','designation','functional_role','division','state_id','state_name','reporting_officer','rep_officer_name','rep_officer_email','hodcode',
        'hod_name','hod_email','hogcode','hog_name','hog_email','year','mdp_courses_enrol','mdp_courses_compl','mdp_courses_incompl','mdp_courses_progres','mdp_total_mandatory','mdp_mandatory_courses_compl','mdp_mandatory_courses_prog','tdp_courses_enrol','tdp_courses_compl','tdp_courses_incompl','tdp_courses_progres','tdp_total_mandatory','tdp_mandatory_courses_compl','tdp_mandatory_courses_prog','tdp_asperworkarea_mandatory','tdp_mandatory_courses_asperworkarea_compl','tdp_mandatory_courses_asperworkarea_progress','trainingattended','updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }
	
	public function desigwise_mdp_mandatorycompleted($empid,$designation)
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



   public function mdp_mandatoryinprogress($empid,$designation){
        
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            

            $mdpinprogresscount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                                ->whereIn('chapter_students.course_id',[288,287,285,286])
                              	->where('chapter_students.c_status',1)
                                ->where('chapter_students.user_id',$empid)
                                ->where('users.active','1')
                                ->groupBy('chapter_students.course_id')
                                ->get();
            $mdpinprogresscount= count($mdpinprogresscount);

        }elseif($designation == "Scientist-F"){
          

            $mdpinprogresscount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                                ->whereIn('chapter_students.course_id',[283,282,280,281,279,288,287,285,286])
                               	->where('chapter_students.c_status',1)
                                ->where('chapter_students.user_id',$empid)
                                ->where('users.active','1')
                                ->groupBy('chapter_students.course_id')
                                ->get();
            $mdpinprogresscount= count($mdpinprogresscount);
        }else{
           

            $mdpinprogresscount = DB::table('users')
                                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                                ->join('chapter_students', 'chapter_students.user_id','=','user_details.user_id')
                                ->whereIn('chapter_students.course_id',[283,279])
                               	->where('chapter_students.c_status',1)
                                ->where('chapter_students.user_id',$empid)
                                ->where('users.active','1')
                                ->groupBy('chapter_students.course_id')
                                ->get();                    
            $mdpinprogresscount= count($mdpinprogresscount);
        }
        
        return $mdpinprogresscount;
    }


public function mdptotalenroll($empid,$designation)
    {

//DB::enableQueryLog();
        $tottdpcourse = DB::table('orders')
        ->join('order_items', 'orders.id', '=', 'order_items.order_id')
		->join('courses', 'courses.id','=','order_items.item_id')
        ->where('orders.user_id',$empid)
		->where('courses.track_id','2')
		->where('courses.published','1')
		 //->whereYear('orders.created_at',2021)
		 ->whereIn(DB::raw('year(orders.created_at)') ,[2020,2021])
        ->count();
     //   dd(DB::getQueryLog());
        return $tottdpcourse;
    }

    public function mdptotalcompcurrentyrar($empid,$designation)
    {
       // $year = date('Y');
	   $year = '2021';
      //  $prev=$year-1;
      //  $year1=array($year,$prev); 
       // $year2 = implode(',', $year1);
//DB::enableQueryLog();
        $totmdpcourse =DB::table('certificates')
        ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
        ->join('users', 'users.id', '=', 'user_details.user_id')
        ->join('courses', 'courses.id','=','certificates.course_id')
        // ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at) in ($year2))oot" ), function( $join )
        //              {
        //               $join->on( 'oot.user_id', '=', 'users.id' )
        //                    ->on("oot.item_id","=","courses.id");
        // })
        ->where('certificates.status','1')
        ->where('users.active','1')
        ->where('courses.track_id','2')
		->where('courses.published','1')
        ->whereYear('certificates.created_at',$year)
        ->where('certificates.user_id',$empid)
        //  ->whereIn(DB::raw('year(certificates.created_at)') , $year1)
        ->count();
     //   dd(DB::getQueryLog());
        return $totmdpcourse;
    }
 public function mdptotalprogress($empid,$designation)
    {
       // $year = date('Y');
	    $year = '2021';
       // $prev=$year-1;
        //$year1=array($year,$prev); 
      //  $year2 = implode(',', $year1);
//DB::enableQueryLog();
        $totmdpcourse =DB::table('chapter_students')
        ->join('user_details', 'chapter_students.user_id', '=', 'user_details.user_id')
        ->join('users', 'users.id', '=', 'user_details.user_id')
        ->join('courses', 'courses.id','=','chapter_students.course_id')
        // ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at) in ($year2))oot" ), function( $join )
        //              {
        //               $join->on( 'oot.user_id', '=', 'users.id' )
        //                    ->on("oot.item_id","=","courses.id");
        // })
		 ->select('chapter_students.course_id')
        //->where('chapter_students.status','1')
        ->where('users.active','1')
        ->where('courses.track_id','2')
		->where('courses.published','1')
		->where('chapter_students.c_status',1)
        ->where('chapter_students.user_id',$empid)
        ->whereYear('chapter_students.created_at',$year)
        // ->whereIn(DB::raw('year(chapter_students.created_at)') , $year1)
		 ->groupBy('chapter_students.course_id')
        ->get();
		$totmdpcourse= count($totmdpcourse);
    // dd(DB::getQueryLog());
        return $totmdpcourse;
    }


 public function desigwise_tdp_mandatorycompleted($empid,$designation)
    {

       if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){
               
            // $desigwisecompcount = DB::table('users')
            //                     ->join('user_details', 'users.id', '=', 'user_details.user_id')
            //                     ->join('certificates', 'certificates.user_id','=','user_details.user_id')
            //                     ->whereIn('certificates.course_id',[288,287,285,286])
            //                     ->where('certificates.user_id',$empid)
            //                     ->where('users.active','1')
            //                     ->count();


            $desigwisecompcount =  DB::select('SELECT MAX(CASE WHEN tot_count_front > tot_count_backend AND  tot_count_front>tot_count_cloudnetwork AND tot_count_front > tot_count_aiml_deeplearn 
THEN tot_count_front 
           WHEN tot_count_backend > tot_count_front AND   tot_count_backend >tot_count_cloudnetwork AND   tot_count_backend >tot_count_aiml_deeplearn THEN tot_count_backend
          WHEN tot_count_cloudnetwork > tot_count_front AND   tot_count_cloudnetwork >tot_count_backend AND   tot_count_cloudnetwork >tot_count_aiml_deeplearn THEN if(tot_count_cloudnetwork>=7,8,tot_count_cloudnetwork)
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
           (if(sum(case when c.course_id in(291,292,295) then 1 else 0 end)>=3,1,0)
            +if(sum( case when  c.course_id in(343,246,296,297,300) then 1 else 0 end)>=5,1,0)
           +if(sum( case when  c.course_id in(318,321,323,328,332,331) then 1 else 0 end)>=6,1,0)
            +if(sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)>=4,4,sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end))
           ) tot_count_cloudnetwork, (sum(case when c.course_id =344 then 1 else 0 end)
            +sum( case when  c.course_id=248 then 1 else 0 end)
           +sum( case when  c.course_id=160 then 1 else 0 end)
               +if(sum( case when  c.course_id in(342) then 1 else 0 end)>=1,1,0)                       
            +if(sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)>=4,4,sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end))
           ) tot_count_aiml_deeplearn
                   From certificates c  where year(c.created_at)=2021  and c.user_id='.$empid.') TAB');
           
                            
        $desigwisecompcount=$desigwisecompcount[0]->tdptot;

        }elseif($designation == "Scientist-F"){
            $desigwisecompcount = DB::select('SELECT tot_count_aiml_deeplearn AS tdptot FROM
(Select if(sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)>=4,4,sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)
           ) tot_count_aiml_deeplearn
                   From certificates c
				--    join(select orders.user_id,order_items.item_id,orders.created_at from orders join order_items on order_items.order_id=orders.id where year(orders.created_at)=2021 )oot on  oot.user_id=c.user_id and oot.item_id=c.course_id
				   where year(c.created_at)=2021  and  c.user_id='.$empid.') TAB');
$desigwisecompcount=$desigwisecompcount[0]->tdptot;
        }else{
            $desigwisecompcount =0; 

        }
        
        return $desigwisecompcount;
    }


    
 public function tdpasperworkarea_completed($empid,$designation)
 {
         $desigwisecompcount =  DB::select('SELECT MAX(CASE WHEN tot_count_front >= tot_count_backend AND  tot_count_front>=tot_count_cloudnetwork AND tot_count_front >= tot_count_aiml_deeplearn 
         THEN tot_count_front 
                 WHEN tot_count_backend >= tot_count_front AND   tot_count_backend >=tot_count_cloudnetwork AND   tot_count_backend >=tot_count_aiml_deeplearn THEN tot_count_backend
                WHEN tot_count_cloudnetwork >= tot_count_front AND   tot_count_cloudnetwork >=tot_count_backend AND   tot_count_cloudnetwork >=tot_count_aiml_deeplearn THEN if(tot_count_cloudnetwork>=3,4,tot_count_cloudnetwork)
                 ELSE tot_count_aiml_deeplearn           
                 END)AS tdptot FROM
         (Select 
                   (if(count(distinct( case when c.course_id in(348,340,302,341,160,210) then c.course_id else null end))>=1,1,0)
                                 +if(count(distinct( case when c.course_id in(342,191) then c.course_id else null end))>=1 ,1,0)
                                 +if(count(distinct( case when c.course_id in(304 ,307) then c.course_id else null end))>=1,1,0)
                                 +sum(DISTINCT case when  c.course_id=345 then 1 else 0 end)
                                   ) tot_count_front,
                         
                          (if(count(distinct( case when c.course_id in(173,176,347,179,182,180,195) then c.course_id else null end))>=1,1,0)
                                   +sum(DISTINCT case when  c.course_id =211 then 1 else 0 end)
                                   +sum(DISTINCT case when  c.course_id=199 then 1 else 0 end)
                                   +if(count(distinct( case when c.course_id in(213,187,217) then c.course_id else null end))>=1,1,0)
                                  
                                   ) tot_count_backend,
                         
                         
                             (if(count(distinct( case when c.course_id in(291,292,295) then c.course_id else null end))>=3,1,0)
                                    +if(count(distinct( case when c.course_id in(343,246,296,297,300)then c.course_id else null end))>=5,1,0)
                                   +if(count(distinct( case when c.course_id in(318,321,323,328,332,331) then c.course_id else null end))>=6,1,0)
                                
                                   ) tot_count_cloudnetwork,
                        (sum(DISTINCT case when c.course_id =344 then 1 else 0 end)
                                    +sum(DISTINCT case when  c.course_id=248 then 1 else 0 end)
                                   +sum(DISTINCT case when  c.course_id=160 then 1 else 0 end)
                                       +if(count(distinct( case when c.course_id in(342) then c.course_id else null end))>=1,1,0)                       
                                  
                                   ) tot_count_aiml_deeplearn
                         From certificates c  where year(c.created_at)=2021  and c.user_id='.$empid.') TAB;');
        
                         
     $desigwisecompcount=$desigwisecompcount[0]->tdptot;
     return $desigwisecompcount;
 }



 public function tdp_mandatorycompleted($empid,$designation)
 {

    if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){
            
         $desigwisecompcount =  DB::select('SELECT if(count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))>=4,4,count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))) as tdptot
         From certificates c where year(c.created_at)=2021  and c.user_id='.$empid.'');
        
                         
     $desigwisecompcount=$desigwisecompcount[0]->tdptot;

     }elseif($designation == "Scientist-F"){
         $desigwisecompcount = DB::select('SELECT if(count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))>=4,4,count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))) as tdptot
         From certificates c
         where year(c.created_at)=2021  and  c.user_id='.$empid.'');
$desigwisecompcount=$desigwisecompcount[0]->tdptot;
     }else{
         $desigwisecompcount =0; 

     }
     
     return $desigwisecompcount;
 }



 
 public function trainingcount($empid)
 {

         $desigwisecompcount =  DB::select('SELECT count(*) as total  from (SELECT user_id FROM `attendances_history` ah join attendances a on a.id=ah.attendance_id where user_id= '.$empid.' and present=1 and year(a.attendence_date)=2021 group by a.training_id)aah;');
        
                         
     $desigwisecompcount=$desigwisecompcount[0]->total;

    
     
     return $desigwisecompcount;
 }



     public function tdpmandatory_inprogress($empid,$designation){
        
       if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

              $desigwiseprogress =  DB::select('SELECT MAX(CASE WHEN tot_count_front > tot_count_backend AND  tot_count_front>tot_count_cloudnetwork AND tot_count_front > tot_count_aiml_deeplearn 
THEN tot_count_front 
           WHEN tot_count_backend > tot_count_front AND   tot_count_backend >tot_count_cloudnetwork AND   tot_count_backend >tot_count_aiml_deeplearn THEN tot_count_backend
          WHEN tot_count_cloudnetwork > tot_count_front AND   tot_count_cloudnetwork >tot_count_backend AND   tot_count_cloudnetwork >tot_count_aiml_deeplearn THEN if(tot_count_cloudnetwork>=7,8,tot_count_cloudnetwork)
           ELSE tot_count_aiml_deeplearn           
           END)AS tdpprog FROM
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
                   From chapter_students c  where year(c.created_at)=2021 c.c_status=1  and  c.user_id='.$empid.') TAB');
                               

                                // select * from users u join user_details ud  on u.id=ud.user_id join certificates on c.user_id=ud.user_id  where c.course_id in(288,287,285,286) and c.user_id=2504 and u.active=1
                            
        $desigwiseprogress=$desigwiseprogress[0]->tdpprog;

        }elseif($designation == "Scientist-F"){
            $desigwiseprogress = DB::select('SELECT tot_count_aiml_deeplearn AS tdpprog FROM
(Select if(sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)>=4,4,sum( case when  c.course_id in(264,242,267,354,254,249,337,338,352,339) then 1 else 0 end)
           ) tot_count_aiml_deeplearn
                  From chapter_students c  where year(c.created_at)=2021 and c.c_status=1 and  c.user_id='.$empid.') TAB');
$desigwiseprogress=$desigwiseprogress[0]->tdpprog;
        }else{
            $desigwiseprogress=0;
            
        }
        
        return $desigwiseprogress;
    }



    public function tdp_asperworkarea_inprogress($empid,$designation){
        
    
               $desigwiseprogress =  DB::select('SELECT MAX(CASE WHEN tot_count_front >= tot_count_backend AND  tot_count_front>=tot_count_cloudnetwork AND tot_count_front >= tot_count_aiml_deeplearn 
               THEN tot_count_front 
                          WHEN tot_count_backend >= tot_count_front AND   tot_count_backend >=tot_count_cloudnetwork AND   tot_count_backend >=tot_count_aiml_deeplearn THEN tot_count_backend
                         WHEN tot_count_cloudnetwork >= tot_count_front AND   tot_count_cloudnetwork >=tot_count_backend AND   tot_count_cloudnetwork >=tot_count_aiml_deeplearn THEN if(tot_count_cloudnetwork>=7,8,tot_count_cloudnetwork)
                          ELSE tot_count_aiml_deeplearn           
                          END)AS tdpprog FROM
               (Select 
                  (if(count(distinct( case when c.course_id in(348,340,302,341,160,210) then c.course_id else null end))>=1,1,0)
                        +if(count(distinct( case when c.course_id in(342,191) then c.course_id else null end))>=1 ,1,0)
                        +if(count(distinct( case when c.course_id in(304 ,307) then c.course_id else null end))>=1,1,0)
                        +sum(DISTINCT case when  c.course_id=345 then 1 else 0 end)
                          ) tot_count_front,
                
                 (if(count(distinct( case when c.course_id in(173,176,347,179,182,180,195) then c.course_id else null end))>=1,1,0)
                          +sum(DISTINCT case when  c.course_id =211 then 1 else 0 end)
                          +sum(DISTINCT case when  c.course_id=199 then 1 else 0 end)
                          +if(count(distinct( case when c.course_id in(213,187,217) then c.course_id else null end))>=1,1,0)
                         
                          ) tot_count_backend,
                
                
                    (if(count(distinct( case when c.course_id in(291,292,295) then c.course_id else null end))>=3,1,0)
                           +if(count(distinct( case when c.course_id in(343,246,296,297,300)then c.course_id else null end))>=5,1,0)
                          +if(count(distinct( case when c.course_id in(318,321,323,328,332,331) then c.course_id else null end))>=6,1,0)
                       
                          ) tot_count_cloudnetwork,
               (sum(DISTINCT case when c.course_id =344 then 1 else 0 end)
                           +sum(DISTINCT case when  c.course_id=248 then 1 else 0 end)
                          +sum(DISTINCT case when  c.course_id=160 then 1 else 0 end)
                              +if(count(distinct( case when c.course_id in(342) then c.course_id else null end))>=1,1,0)                       
                         
                          ) tot_count_aiml_deeplearn
                
                                   From chapter_students c  where year(c.created_at)=2021 and c.c_status=1  and  c.user_id='.$empid.') TAB');
                                
 
                                 // select * from users u join user_details ud  on u.id=ud.user_id join certificates on c.user_id=ud.user_id  where c.course_id in(288,287,285,286) and c.user_id=2504 and u.active=1
                             
         $desigwiseprogress=$desigwiseprogress[0]->tdpprog;
         return $desigwiseprogress;
     }


     
    public function tdp_mandatorycoursesprog($empid,$designation){
        
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){
 
               $desigwiseprogress =  DB::select('SELECT if(count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))>=4,4,count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end)))  AS tdpprog
               From chapter_students c where year(c.created_at)=2021 and c.c_status=1 and  c.user_id='.$empid.'');
                                
 
                                 // select * from users u join user_details ud  on u.id=ud.user_id join certificates on c.user_id=ud.user_id  where c.course_id in(288,287,285,286) and c.user_id=2504 and u.active=1
                             
         $desigwiseprogress=$desigwiseprogress[0]->tdpprog;
 
         }elseif($designation == "Scientist-F"){
             $desigwiseprogress = DB::select('SELECT tot_count_aiml_deeplearn AS tdpprog FROM
 (Select if(count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))>=4,4,count(distinct( case when c.course_id in(264,242,267,354,254,249,337,338,352,339) then c.course_id else null end))
            ) tot_count_aiml_deeplearn
                   From chapter_students c  where year(c.created_at)=2021 and c.c_status=1  and  c.user_id='.$empid.') TAB');
 $desigwiseprogress=$desigwiseprogress[0]->tdpprog;
         }else{
             $desigwiseprogress=0;
             
         }
         
         return $desigwiseprogress;
     }



 public function tdptotalcompcurrentyrar($empid,$designation)
    {

//DB::enableQueryLog();
        $tottdpcourse = DB::table('certificates')
        ->join('user_details', 'certificates.user_id', '=', 'user_details.user_id')
        ->join('users', 'users.id', '=', 'user_details.user_id')
        ->join('courses', 'courses.id','=','certificates.course_id')
        // ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at)=2021)oot" ), function( $join )
        //              {
        //               $join->on( 'oot.user_id', '=', 'users.id' )
        //                    ->on("oot.item_id","=","courses.id");
        // })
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
	
	
	public function tdptotalinprogress($empid,$designation)
    {

//DB::enableQueryLog();
        $tottdpcourse = DB::table('chapter_students')
        ->join('user_details', 'chapter_students.user_id', '=', 'user_details.user_id')
        ->join('users', 'users.id', '=', 'user_details.user_id')
        ->join('courses', 'courses.id','=','chapter_students.course_id')
        // ->Join( DB::raw( "(select orders.user_id,order_items.item_id from orders join order_items on order_items.order_id=orders.id where year(order_items.created_at)=2021)oot" ), function( $join )
        //              {
        //               $join->on( 'oot.user_id', '=', 'users.id' )
        //                    ->on("oot.item_id","=","courses.id");
        // })
        //->where('chapter_students.status','1')
        ->where('users.active','1')
        ->where('courses.track_id','1')
       ->whereYear('chapter_students.created_at',2021)
       ->where('chapter_students.c_status','1')
        //->whereIn(DB::raw('year(chapter_students.created_at)') ,2021)
        ->where('chapter_students.user_id',$empid)
		 ->groupBy('chapter_students.course_id')
        ->get();
		$tottdpcourse= count($tottdpcourse);
        //dd(DB::getQueryLog());
		
		
		
		
        return $tottdpcourse;
    }
	
	
	public function tdptotalenroll($empid,$designation)
    {

//DB::enableQueryLog();
        $tottdpcourse = DB::table('orders')
        ->join('order_items', 'orders.id', '=', 'order_items.order_id')
		->join('courses', 'courses.id','=','order_items.item_id')
        ->where('orders.user_id',$empid)
		->where('courses.track_id','1')
		 ->whereYear('orders.updated_at',2021)
        ->count();
   // dd(DB::getQueryLog());
        return $tottdpcourse;
    }
	

    public function mdp_total_mandatory($designation){
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwisecompcount = "4";
        }elseif($designation == "Scientist-F"){
            $desigwisecompcount = "9";
        }elseif($designation == "Scientist-G"){
            $desigwisecompcount = "2";

        }else{
            $desigwisecompcount = "0";

        }
        
        return $desigwisecompcount;
    }
    
    public function tdp_total_mandatory($designation){
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwisecompcount = "4";
        }elseif($designation == "Scientist-F"){
            $desigwisecompcount = "4";

        }else{
            $desigwisecompcount = "0";

        }
        
        return $desigwisecompcount;
    }

    public function tdp_asperworkarea_mandatory($designation){
        if($designation == "Scientific Officer/Engineer-SB" || $designation == "Scientific Officer/Engineer-Sb" || $designation == "Scientific/Technical Assistant A" ||  $designation == "Scientific/Technical Assistant-B" || $designation == "Scientist-B" || $designation == "Scientist-C" || $designation == "Scientist-D" || $designation == "Scientist-E"){

            $desigwisecompcount = "4";
        }else{
            $desigwisecompcount = "0";

        }
        
        return $desigwisecompcount;
    }
	

}
