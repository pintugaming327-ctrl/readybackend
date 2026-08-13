<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Application Acknowledgement Letter</title>
<style type="text/css">
      .textgoi{
          text-align: center;font-size: 22px;font-weight: normal;margin-top:10px;margin-bottom:10px;
         }
         .meit{
          text-align: center;font-size: 28px;font-weight: normal;margin-top:10px;margin-bottom:10px;
         }
         .nic{
          text-align: center;font-size: 23px;font-weight: normal;margin-top:10px;margin-bottom:10px;
         }
         .td{
          text-align: center;font-size: 23px;font-weight: normal;margin-top:10px;margin-bottom:10px;
         }
         .adressnic{
          text-align: center;font-size: 23px;font-weight: normal;font-weight:normal;margin-top:10px;margin-bottom:10px
         }
         .date {
             float:right;margin-top:10px;margin-bottom:10px;
         }
         .date {
             float:right;
         }
         .name{
          text-align: left;font-size: 15px;font-weight: normal;margin-top:20px;margin-bottom:10px;
         }
         .adress{
          text-align: left;font-size: 15px;font-weight: normal;margin-top:10px;margin-bottom:10px;
         }
		 .ack{
          text-align: center;font-size: 23px;font-weight: normal;font-weight:bold;margin-top:10px;margin-bottom:10px;
         }
         .body1{
          text-align: center;font-size: 15px;font-weight: normal;font-weight:bold;margin-top:10px;margin-bottom:10px
         }
         .body2{
          text-align: left;font-size: 15px;font-weight: normal;font-weight:normal;margin-top:10px;margin-bottom:10px
         }
         .sysgen{
          text-align: center;font-size: 15px;font-weight: normal;font-weight:bold;margin-top:10px;margin-bottom:10px
         }
		   .hoddiv{
          text-align: right;font-size: 15px;font-weight: normal;font-weight:bold;
         }

</style>

</head>
<body>

       
        <div class="meit">Ministry of Electronics and Information Technology </div>        
        <div class="nic">National Informatics Centre</div>        
        <div class="td">Training Division</div>        
        <div class="adressnic">A-Block, CGO Complex, Lodhi Road, New Delhi - 110003</div>        
        <div class="ack">Appplication Acknowledgement </div>  
<br/>		
        <div class="date"> Date: <?= date("d/m/Y"); ?></div>        
        <div class="name"> Dear {{ auth('internship_users')->user()->fname }}</div>  
        <div class="adress">  {{ auth('internship_users')->user()->adress1 }},{{ auth('internship_users')->user()->adress2 }}</div>
		<div class="" style="margin-top:10px;margin-bottom:10px;">  <p style="line-height:3"> Your Application for Digital India Internship NIC has been successfully submitted on <?= date("d/m/Y"); ?> in the following Functional Area:</p></div> 
		
		<?php

			$prefences=DB::table('internship_prferences')
    ->join('internship_pref_details', 'internship_prferences.preference_head_id', '=', 'internship_pref_details.pref_id')
    ->select('pref_name','pref_state_id')->where('internship_u_id',auth('internship_users')->user()->id
)->get();
		$k=0;
			foreach($prefences as $prefencesval){
				$statename=DB::table('internship_pref_state')
        ->select('state_name')->where('state_id',$prefencesval->pref_state_id)
			->get();
	$prefencesname=$prefencesval->pref_name;
	$prefencestate=$statename[0]->state_name;
				$k++;		
?>

			<div stytle="margin-top:15px;margin-bottom:15px;font-weight:bold"><b>{{$k}}.  {{$prefencesname}} &nbsp({{$prefencestate}}) </b> </div>
			<br/>
			
		<?php	}  ?>
		
        <div class="">  <p style="line-height:3"> Your Application Reference Number is <b> <?= $arnno?></b>. You will receive seperate offer Letter in case you are selected for the internship. </p></div>  
        <div class="body2">  <p style="line-height:3"> This Acknowledgement does not confirm your internship at NIC </p></div>     
<br/>
<div class="hoddiv">  <p >HoD (Training)</p> <p>National Informatics Centre, HQ, New Delhi</p> </div> 
		
         <div class="" style="margin-top:10px;margin-bottom:10px">  <pre style="line-height:3;font-family:Times-Roman">
	<b>Note: Tentative Time Schedule of various activities</b>
	a. Application Submission Date from Interns - 01/04/2022 to 30/04/2022
	b. Applicant will  receive offer Letter(If selected) by 15/05/2022
	c. Confirmation by Applicant(Online only) by 18/05/2022 from  issuance of
	    offer letter
	d. Commencement of Internship - 01/06/2022
	e. Completion of Internship - 31/07/2022  tentatively or as per actual 
	    completion  of Internship 
	   
</pre></div> 
<div class="sysgen"><P>****** This Is System Generated Acknowledgment slip*******</p></div>





       
</body>
</html>