<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;



use App\Models\Usercoursedetails;
use App\Models\Usercoursedetails2022;
use App\Models\Bundle;
use App\Models\States;
use Carbon\Carbon;
use App\Models\Location;
use DB;
use Mail;
use Redirect;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Input;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Route;
use App\Models\Course;

/**
 * Class DashboardController.
 */
class UsercoursedetailsController extends Controller
{

  
    public function coursedetails()
    {
			
      
   $admin_model = new Usercoursedetails(); 
     
        
   
	 $data = DB::select('select user_id as empid,designation from user_details_2021 order by user_id');
	
				     foreach ($data as $ids => $value) {	
					
$desigwisemdpmandatorycompleted = $admin_model->desigwise_mdp_mandatorycompleted($value->empid,$value->designation);
$mdpmandatoryinprogress = $admin_model->mdp_mandatoryinprogress($value->empid,$value->designation);	
$mdptotalenroll = $admin_model->mdptotalenroll($value->empid,$value->designation);				
$mdptotalcompcurrentyrar = $admin_model->mdptotalcompcurrentyrar($value->empid,$value->designation);			
$mdptotalprogress = $admin_model->mdptotalprogress($value->empid,$value->designation);	
$mdptotalprogress=$mdptotalprogress-$mdptotalcompcurrentyrar;	
$tdpasperworkarea_completed = $admin_model->tdpasperworkarea_completed($value->empid,$value->designation);
$tdp_mandatorycompleted = $admin_model->tdp_mandatorycompleted($value->empid,$value->designation);
$tdp_asperworkarea_inprogress = $admin_model->tdp_asperworkarea_inprogress($value->empid,$value->designation);	
$tdp_asperworkarea_inprogress=$tdp_asperworkarea_inprogress-$tdpasperworkarea_completed;
$tdp_mandatorycoursesprog = $admin_model->tdp_mandatorycoursesprog($value->empid,$value->designation);	
$tdp_mandatorycoursesprog=$tdp_mandatorycoursesprog-$tdp_mandatorycompleted	;	
$tdptotalcompcurrentyrar= $admin_model->tdptotalcompcurrentyrar($value->empid,$value->designation);				
$tdptotalinprogress = $admin_model->tdptotalinprogress($value->empid,$value->designation);	
$tdptotalinprogress=$tdptotalinprogress-$tdptotalcompcurrentyrar;
$tdptotalenroll = $admin_model->tdptotalenroll($value->empid,$value->designation);	
$trainingcount = $admin_model->trainingcount($value->empid);
$mdp_total_mandatory =$admin_model->mdp_total_mandatory($value->designation);	
$tdp_total_mandatory =$admin_model->tdp_total_mandatory($value->designation);
$tdp_asperworkarea_mandatory=$admin_model->tdp_asperworkarea_mandatory($value->designation);


	    DB::table('user_details_2021')
    ->where('user_id',$value->empid)
    ->update(['mdp_courses_enrol' => $mdptotalenroll, 'mdp_courses_compl' => $mdptotalcompcurrentyrar, 'mdp_courses_progres' => $mdptotalprogress, 'mdp_courses_incompl' => $mdptotalenroll-($mdptotalcompcurrentyrar+$mdptotalprogress), 'mdp_mandatory_courses_compl' => $desigwisemdpmandatorycompleted, 'mdp_mandatory_courses_prog' => $mdpmandatoryinprogress, 'tdp_courses_enrol' => $tdptotalenroll, 'tdp_courses_compl' => $tdptotalcompcurrentyrar, 'tdp_courses_progres' => $tdptotalinprogress, 'tdp_courses_incompl' => $tdptotalenroll-($tdptotalcompcurrentyrar+$tdptotalinprogress), 'tdp_mandatory_courses_compl' => $tdp_mandatorycompleted, 'tdp_mandatory_courses_asperworkarea_compl' => $tdpasperworkarea_completed,'tdp_mandatory_courses_asperworkarea_progress' => $tdp_asperworkarea_inprogress,'tdp_mandatory_courses_prog'=>$tdp_mandatorycoursesprog ,'trainingattended'=>$trainingcount,'mdp_total_mandatory'=> $mdp_total_mandatory  ,'tdp_total_mandatory'=>$tdp_total_mandatory , 'tdp_asperworkarea_mandatory'=>$tdp_asperworkarea_mandatory,'updated_at'=>date('Y-m-d h:i:sa')]);



 
    }

$statedata = DB::select('select id as stateid,state from states order by id');
	
    foreach ($statedata as $ids => $value) {

    $statequery= DB::select("SELECT  
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
    sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
    sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,

    sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
    sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
    sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
    sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
    sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
    sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
    sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
    FROM `user_details_2021`  where state_id=$value->stateid and (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");




if($statequery[0]->totcoursecountsosb>0 && $statequery[0]->totsosb>0){
    $statepeerindex_sosb=number_format($statequery[0]->totcoursecountsosb/$statequery[0]->totsosb,2);
    
    
    
}else{
$statepeerindex_sosb=0;
}
if($statequery[0]->totcoursecountsta > 0 && $statequery[0]->totsta > 0){

$statepeerindex_sta=number_format($statequery[0]->totcoursecountsta/$statequery[0]->totsta,2);
}else{

$statepeerindex_sta=0;
}
if($statequery[0]->totcoursecountstb>0 && $statequery[0]->totstb>0){
$statepeerindex_stb=number_format($statequery[0]->totcoursecountstb/$statequery[0]->totstb,2);
}else{
$statepeerindex_stb=0;
}
if($statequery[0]->totcoursecountscb>0 && $statequery[0]->totscb>0){
$statepeerindex_scb=number_format($statequery[0]->totcoursecountscb/$statequery[0]->totscb,2);
}else{
$statepeerindex_scb=0;
}
if($statequery[0]->totcoursecountscc>0 && $statequery[0]->totscc>0){
$statepeerindex_scc=number_format($statequery[0]->totcoursecountscc/$statequery[0]->totscc,2);
}else{
$statepeerindex_scc=0;
}
if($statequery[0]->totcoursecountscd>0 && $statequery[0]->totscd>0){
$statepeerindex_scd=number_format($statequery[0]->totcoursecountscd/$statequery[0]->totscd,2);
}else{
$statepeerindex_scd=0;
}



if($statequery[0]->totcoursecountsce>0 && $statequery[0]->totsce>0){
$statepeerindex_sce=number_format($statequery[0]->totcoursecountsce/$statequery[0]->totsce,2);
}else{
$statepeerindex_sce=0;
}


if($statequery[0]->totcoursecountscf>0 && $statequery[0]->totscf>0){
$statepeerindex_scf=number_format($statequery[0]->totcoursecountscf/$statequery[0]->totscf,2);
}else{
$statepeerindex_scf=0;
}





$nationalquery= DB::select("SELECT  
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
      
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_2021`  where (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and  designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");



//dd($statesioemail[0]->totuser);
if($nationalquery[0]->totcoursecountsosb > 0 && $nationalquery[0]->totsosb > 0){
        $nationalpeerindex_sosb=number_format($nationalquery[0]->totcoursecountsosb/$nationalquery[0]->totsosb,2);
        
}else{
    $nationalpeerindex_sosb=0;
}
if($nationalquery[0]->totcoursecountsta>0 && $nationalquery[0]->totsta>0){
    $nationalpeerindex_sta=number_format($nationalquery[0]->totcoursecountsta/$nationalquery[0]->totsta,2);
}else{
$nationalpeerindex_sta=0;
}
if($nationalquery[0]->totcoursecountstb>0 && $nationalquery[0]->totstb>0){
    $nationalpeerindex_stb=number_format($nationalquery[0]->totcoursecountstb/$nationalquery[0]->totstb,2);
}else{
$nationalpeerindex_stb=0;
}
if($nationalquery[0]->totcoursecountscb>0 && $nationalquery[0]->totscb>0){
    $nationalpeerindex_scb=number_format($nationalquery[0]->totcoursecountscb/$nationalquery[0]->totscb,2);
}else{
$nationalpeerindex_scb=0;
}
if($nationalquery[0]->totcoursecountscc>0 && $nationalquery[0]->totscc>0){
    $nationalpeerindex_scc=number_format($nationalquery[0]->totcoursecountscc/$nationalquery[0]->totscc,2);
}else{
    $nationalpeerindex_scc=0;
}
if($nationalquery[0]->totcoursecountscd>0 && $nationalquery[0]->totscd>0){
    $nationalpeerindex_scd=number_format($nationalquery[0]->totcoursecountscd/$nationalquery[0]->totscd,2);
}else{
    $nationalpeerindex_scd=0;
}
if($nationalquery[0]->totcoursecountsce>0 && $nationalquery[0]->totsce>0){
    $nationalpeerindex_sce=number_format($nationalquery[0]->totcoursecountsce/$nationalquery[0]->totsce,2);
}else{
$nationalpeerindex_sce=0;
}
if($nationalquery[0]->totcoursecountscf>0 && $nationalquery[0]->totscf>0){
    $nationalpeerindex_scf=number_format($nationalquery[0]->totcoursecountscf/$nationalquery[0]->totscf,2);
}else{
$nationalpeerindex_scf=0;
}



 $overallpeerindex=number_format($nationalquery[0]->totcoursecount/$nationalquery[0]->totuser,2);

 
 
 	    DB::table('user_details_2021')
        ->where('state_id',$value->stateid)
        ->whereIn('designation',['Scientific Officer/Engineer-sb','Scientific Officer/Engineer-Sb'])
         ->update(['statepeerindex' => $statepeerindex_sosb, 'nationalpeerindex' => $nationalpeerindex_sosb, 'overallpeerindex' => $overallpeerindex]);
         DB::table('user_details_2021')
         ->where('state_id',$value->stateid)
         ->where('designation','Scientific/Technical Assistant A')
          ->update(['statepeerindex' => $statepeerindex_sta, 'nationalpeerindex' => $nationalpeerindex_sta, 'overallpeerindex' => $overallpeerindex]);
          DB::table('user_details_2021')
          ->where('state_id',$value->stateid)
          ->where('designation','Scientific/Technical Assistant-B')
           ->update(['statepeerindex' => $statepeerindex_stb, 'nationalpeerindex' => $nationalpeerindex_stb, 'overallpeerindex' => $overallpeerindex]);
           DB::table('user_details_2021')
          ->where('state_id',$value->stateid)
          ->where('designation','Scientist-B')
           ->update(['statepeerindex' => $statepeerindex_scb, 'nationalpeerindex' => $nationalpeerindex_scb, 'overallpeerindex' => $overallpeerindex]);
           DB::table('user_details_2021')
           ->where('state_id',$value->stateid)
           ->where('designation','Scientist-C')
            ->update(['statepeerindex' => $statepeerindex_scc, 'nationalpeerindex' => $nationalpeerindex_scc, 'overallpeerindex' => $overallpeerindex]);
            DB::table('user_details_2021')
            ->where('state_id',$value->stateid)
            ->where('designation','Scientist-D')
             ->update(['statepeerindex' => $statepeerindex_scd, 'nationalpeerindex' => $nationalpeerindex_scd, 'overallpeerindex' => $overallpeerindex]);
             DB::table('user_details_2021')
             ->where('state_id',$value->stateid)
             ->where('designation','Scientist-E')
              ->update(['statepeerindex' => $statepeerindex_sce, 'nationalpeerindex' => $nationalpeerindex_sce, 'overallpeerindex' => $overallpeerindex]);

              DB::table('user_details_2021')
              ->where('state_id',$value->stateid)
              ->where('designation','Scientist-F')
               ->update(['statepeerindex' => $statepeerindex_scf, 'nationalpeerindex' => $nationalpeerindex_scf, 'overallpeerindex' => $overallpeerindex]);

    }


	dd("Updated Successfully");
//return view('backend.coursedetails',compact('departmentid'));
  

	}
   
   
   
   public function coursedetails2022()
    {
			
     
   $Usercoursedetails2022 = new Usercoursedetails2022(); 
     
    
   
	// $data = DB::select('select user_id as empid,designation from user_details_2022 order by user_id');
	 $data = DB::select('select user_id as empid,designation from user_details_currentyear  order by user_id');
				     foreach ($data as $ids => $value) {				
$desigwisemdpmandatorycompleted = $Usercoursedetails2022->desigwise_mdp_mandatorycompleted($value->empid,$value->designation);
$mdpmandatoryinprogress = $Usercoursedetails2022->mdp_mandatoryinprogress($value->empid,$value->designation);	
$mdptotalenroll = $Usercoursedetails2022->mdptotalenroll($value->empid,$value->designation);				
$mdptotalcompcurrentyrar = $Usercoursedetails2022->mdptotalcompcurrentyrar($value->empid,$value->designation);
$mdptotalprogress = $Usercoursedetails2022->mdptotalprogress($value->empid,$value->designation);	
$mdptotalprogress=$mdptotalprogress-$mdptotalcompcurrentyrar;	
$tdpasperworkarea_completed = $Usercoursedetails2022->tdpasperworkarea_completed($value->empid,$value->designation);
$tdp_mandatorycompleted = $Usercoursedetails2022->tdp_mandatorycompleted($value->empid,$value->designation);
$tdp_asperworkarea_inprogress = $Usercoursedetails2022->tdp_asperworkarea_inprogress($value->empid,$value->designation);	
$tdp_asperworkarea_inprogress=$tdp_asperworkarea_inprogress-$tdpasperworkarea_completed;
$tdp_mandatorycoursesprog = $Usercoursedetails2022->tdp_mandatorycoursesprog($value->empid,$value->designation);	
$tdp_mandatorycoursesprog=$tdp_mandatorycoursesprog-$tdp_mandatorycompleted	;	
$tdptotalcompcurrentyrar= $Usercoursedetails2022->tdptotalcompcurrentyrar($value->empid,$value->designation);				
$tdptotalinprogress = $Usercoursedetails2022->tdptotalinprogress($value->empid,$value->designation);	
$tdptotalinprogress=$tdptotalinprogress-$tdptotalcompcurrentyrar;
$tdptotalenroll = $Usercoursedetails2022->tdptotalenroll($value->empid,$value->designation);	
//$trainingcount = $Usercoursedetails2022->trainingcount($value->empid);
$mdp_total_mandatory =$Usercoursedetails2022->mdp_total_mandatory($value->designation);	
$tdp_total_mandatory =$Usercoursedetails2022->tdp_total_mandatory($value->designation);
$tdp_asperworkarea_mandatory=$Usercoursedetails2022->tdp_asperworkarea_mandatory($value->designation);


	    DB::table('user_details_currentyear')
    ->where('user_id',$value->empid)
    ->update(['mdp_courses_enrol' => $mdptotalenroll, 'mdp_courses_compl' => $mdptotalcompcurrentyrar, 'mdp_courses_progres' => $mdptotalprogress, 'mdp_courses_incompl' => $mdptotalenroll-($mdptotalcompcurrentyrar+$mdptotalprogress), 'mdp_mandatory_courses_compl' => $desigwisemdpmandatorycompleted, 'mdp_mandatory_courses_prog' => $mdpmandatoryinprogress, 'tdp_courses_enrol' => $tdptotalenroll, 'tdp_courses_compl' => $tdptotalcompcurrentyrar, 'tdp_courses_progres' => $tdptotalinprogress, 'tdp_courses_incompl' => $tdptotalenroll-($tdptotalcompcurrentyrar+$tdptotalinprogress), 'tdp_mandatory_courses_compl' => $tdp_mandatorycompleted, 'tdp_mandatory_courses_asperworkarea_compl' => $tdpasperworkarea_completed,'tdp_mandatory_courses_asperworkarea_progress' => $tdp_asperworkarea_inprogress,'tdp_mandatory_courses_prog'=>$tdp_mandatorycoursesprog ,'mdp_total_mandatory'=> $mdp_total_mandatory  ,'tdp_total_mandatory'=>$tdp_total_mandatory , 'tdp_asperworkarea_mandatory'=>$tdp_asperworkarea_mandatory,'updated_at'=>date('Y-m-d h:i:sa')]);



 
    }

$statedata = DB::select('select id as stateid,state from states order by id');
	
    foreach ($statedata as $ids => $value) {

    $statequery= DB::select("SELECT  
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
    sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
    sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,

    sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
    sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
    sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
    sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
    sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
    sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
    sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
    count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
    FROM `user_details_currentyear`  where state_id=$value->stateid and (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");




if($statequery[0]->totcoursecountsosb>0 && $statequery[0]->totsosb>0){
    $statepeerindex_sosb=number_format($statequery[0]->totcoursecountsosb/$statequery[0]->totsosb,2);
    
    
    
}else{
$statepeerindex_sosb=0;
}
if($statequery[0]->totcoursecountsta > 0 && $statequery[0]->totsta > 0){

$statepeerindex_sta=number_format($statequery[0]->totcoursecountsta/$statequery[0]->totsta,2);
}else{

$statepeerindex_sta=0;
}
if($statequery[0]->totcoursecountstb>0 && $statequery[0]->totstb>0){
$statepeerindex_stb=number_format($statequery[0]->totcoursecountstb/$statequery[0]->totstb,2);
}else{
$statepeerindex_stb=0;
}
if($statequery[0]->totcoursecountscb>0 && $statequery[0]->totscb>0){
$statepeerindex_scb=number_format($statequery[0]->totcoursecountscb/$statequery[0]->totscb,2);
}else{
$statepeerindex_scb=0;
}
if($statequery[0]->totcoursecountscc>0 && $statequery[0]->totscc>0){
$statepeerindex_scc=number_format($statequery[0]->totcoursecountscc/$statequery[0]->totscc,2);
}else{
$statepeerindex_scc=0;
}
if($statequery[0]->totcoursecountscd>0 && $statequery[0]->totscd>0){
$statepeerindex_scd=number_format($statequery[0]->totcoursecountscd/$statequery[0]->totscd,2);
}else{
$statepeerindex_scd=0;
}



if($statequery[0]->totcoursecountsce>0 && $statequery[0]->totsce>0){
$statepeerindex_sce=number_format($statequery[0]->totcoursecountsce/$statequery[0]->totsce,2);
}else{
$statepeerindex_sce=0;
}


if($statequery[0]->totcoursecountscf>0 && $statequery[0]->totscf>0){
$statepeerindex_scf=number_format($statequery[0]->totcoursecountscf/$statequery[0]->totscf,2);
}else{
$statepeerindex_scf=0;
}





$nationalquery= DB::select("SELECT  
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 then user_id else null end) as totuser,
        sum(`tdp_courses_compl`+`mdp_courses_compl`) as totcoursecount,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific Officer/Engineer-sb'then user_id else null end) as totsosb,
        sum(if(designation = 'Scientific Officer/Engineer-sb',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsosb,
      
        sum(if(designation = 'Scientific/Technical Assistant A',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsta ,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant A'then user_id else null end) as totsta,
        sum(if(designation = 'Scientific/Technical Assistant-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountstb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientific/Technical Assistant-B'then user_id else null end) as totstb,
        sum(if(designation = 'Scientist-B',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscb,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-B'then user_id else null end) as totscb,
        sum(if(designation = 'Scientist-C',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscc,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-C'then user_id else null end) as totscc,
        sum(if(designation = 'Scientist-D',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscd,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-D' then user_id else null end) as totscd,
        sum(if(designation = 'Scientist-E',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountsce,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-E'then user_id else null end) as totsce,
        sum(if(designation = 'Scientist-F',(`tdp_courses_compl`+`mdp_courses_compl`),0)) as totcoursecountscf,
        count(case when (`mdp_courses_compl`+`tdp_courses_compl`)>=1 and designation = 'Scientist-F'then user_id else null end) as totscf
        FROM `user_details_currentyear`  where (`tdp_courses_compl`+`mdp_courses_compl` )>=1 and  designation in ('Scientific Officer/Engineer-SB','Scientific Officer/Engineer-Sb','Scientific/Technical Assistant A','Scientific/Technical Assistant-B','Scientist-B','Scientist-C','Scientist-D','Scientist-E','Scientist-F') order by (`tdp_courses_compl`+`mdp_courses_compl` ) desc");



//dd($statesioemail[0]->totuser);
if($nationalquery[0]->totcoursecountsosb > 0 && $nationalquery[0]->totsosb > 0){
        $nationalpeerindex_sosb=number_format($nationalquery[0]->totcoursecountsosb/$nationalquery[0]->totsosb,2);
        
}else{
    $nationalpeerindex_sosb=0;
}
if($nationalquery[0]->totcoursecountsta>0 && $nationalquery[0]->totsta>0){
    $nationalpeerindex_sta=number_format($nationalquery[0]->totcoursecountsta/$nationalquery[0]->totsta,2);
}else{
$nationalpeerindex_sta=0;
}
if($nationalquery[0]->totcoursecountstb>0 && $nationalquery[0]->totstb>0){
    $nationalpeerindex_stb=number_format($nationalquery[0]->totcoursecountstb/$nationalquery[0]->totstb,2);
}else{
$nationalpeerindex_stb=0;
}
if($nationalquery[0]->totcoursecountscb>0 && $nationalquery[0]->totscb>0){
    $nationalpeerindex_scb=number_format($nationalquery[0]->totcoursecountscb/$nationalquery[0]->totscb,2);
}else{
$nationalpeerindex_scb=0;
}
if($nationalquery[0]->totcoursecountscc>0 && $nationalquery[0]->totscc>0){
    $nationalpeerindex_scc=number_format($nationalquery[0]->totcoursecountscc/$nationalquery[0]->totscc,2);
}else{
    $nationalpeerindex_scc=0;
}
if($nationalquery[0]->totcoursecountscd>0 && $nationalquery[0]->totscd>0){
    $nationalpeerindex_scd=number_format($nationalquery[0]->totcoursecountscd/$nationalquery[0]->totscd,2);
}else{
    $nationalpeerindex_scd=0;
}
if($nationalquery[0]->totcoursecountsce>0 && $nationalquery[0]->totsce>0){
    $nationalpeerindex_sce=number_format($nationalquery[0]->totcoursecountsce/$nationalquery[0]->totsce,2);
}else{
$nationalpeerindex_sce=0;
}
if($nationalquery[0]->totcoursecountscf>0 && $nationalquery[0]->totscf>0){
    $nationalpeerindex_scf=number_format($nationalquery[0]->totcoursecountscf/$nationalquery[0]->totscf,2);
}else{
$nationalpeerindex_scf=0;
}



 $overallpeerindex=number_format($nationalquery[0]->totcoursecount/$nationalquery[0]->totuser,2);

 
 
 	    DB::table('user_details_currentyear')
        ->where('state_id',$value->stateid)
        ->whereIn('designation',['Scientific Officer/Engineer-sb','Scientific Officer/Engineer-Sb'])
         ->update(['statepeerindex' => $statepeerindex_sosb, 'nationalpeerindex' => $nationalpeerindex_sosb, 'overallpeerindex' => $overallpeerindex]);
         DB::table('user_details_currentyear')
         ->where('state_id',$value->stateid)
         ->where('designation','Scientific/Technical Assistant A')
          ->update(['statepeerindex' => $statepeerindex_sta, 'nationalpeerindex' => $nationalpeerindex_sta, 'overallpeerindex' => $overallpeerindex]);
          DB::table('user_details_currentyear')
          ->where('state_id',$value->stateid)
          ->where('designation','Scientific/Technical Assistant-B')
           ->update(['statepeerindex' => $statepeerindex_stb, 'nationalpeerindex' => $nationalpeerindex_stb, 'overallpeerindex' => $overallpeerindex]);
           DB::table('user_details_currentyear')
          ->where('state_id',$value->stateid)
          ->where('designation','Scientist-B')
           ->update(['statepeerindex' => $statepeerindex_scb, 'nationalpeerindex' => $nationalpeerindex_scb, 'overallpeerindex' => $overallpeerindex]);
           DB::table('user_details_currentyear')
           ->where('state_id',$value->stateid)
           ->where('designation','Scientist-C')
            ->update(['statepeerindex' => $statepeerindex_scc, 'nationalpeerindex' => $nationalpeerindex_scc, 'overallpeerindex' => $overallpeerindex]);
            DB::table('user_details_currentyear')
            ->where('state_id',$value->stateid)
            ->where('designation','Scientist-D')
             ->update(['statepeerindex' => $statepeerindex_scd, 'nationalpeerindex' => $nationalpeerindex_scd, 'overallpeerindex' => $overallpeerindex]);
             DB::table('user_details_currentyear')
             ->where('state_id',$value->stateid)
             ->where('designation','Scientist-E')
              ->update(['statepeerindex' => $statepeerindex_sce, 'nationalpeerindex' => $nationalpeerindex_sce, 'overallpeerindex' => $overallpeerindex]);

              DB::table('user_details_currentyear')
              ->where('state_id',$value->stateid)
              ->where('designation','Scientist-F')
               ->update(['statepeerindex' => $statepeerindex_scf, 'nationalpeerindex' => $nationalpeerindex_scf, 'overallpeerindex' => $overallpeerindex]);

    }


	dd("Updated Successfully");
//return view('backend.coursedetails',compact('departmentid'));
  

	}
   


}