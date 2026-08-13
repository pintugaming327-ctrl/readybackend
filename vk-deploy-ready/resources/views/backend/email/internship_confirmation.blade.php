<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Confirmation of  Internship</title>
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
		 		   .todiv{
          text-align: left;font-size: 15px;font-weight: normal ;width:50%
         }
			.arn{
			text-align: center;font-size:20px;font-weight: normal;margin-top:15px;margin-bottom:10px;
         }
</style>

</head>
<body>

       
        <div class="meit">Ministry of Electronics and Information Technology </div>        
        <div class="nic">National Informatics Centre</div>        
        <div class="td">Training Division</div>        
        <div class="adressnic">A-Block, CGO Complex, Lodhi Road, New Delhi - 110003</div>        
        <div class="ack">Confirmation of Internship </div>  
	
		
<br/>		
        <div class="date"> Date: <?= date("d/m/Y"); ?></div>  
<br/>		
	 <div class="arn">Application Reference No. {{$arn_no}} </div>  		
        <div class="name"> Dear {{ $name }},</div>  
       
		<div class="" style="margin-top:10px;margin-bottom:2px;">  <p style="line-height:3">I am directed to state that National Informatics Centre is pleased to confirm your Internship commencing from 01/06/2022 to 31/07/2022 for the duration of 2 months at NIC in the following area:
</p></div> 
        <b> {{$projectname}}, {{$projectstate}} NIC</b>
        
      
<div class="" style="margin-top:5px;margin-bottom:1px;">  <p style="line-height:3">
      You have to report to {{$emp_title}} {{$fullname}}, {{$designation}} at NIC {{$projectstate}} on 01/06/2022, failing which your candidature for the said Internship would be treated as withdrawn/cancelled. It would not be possible for extension of your reporting time. Contact Details of {{$emp_title}} {{$fullname}} is as given below.</p><p style="line-height:3">
	   E-mail id: {{$email}} <br/>
	   Mobile No.: {{$mobile}}</p>
           
           <p style="line-height:3">
    Your selection is subject to your producing a Recommendation Letter by your Institute on their Letter Head, signed with seal.</p>
     <p style="line-height:2">
   You are also required to upload filledup and duly signed PFMS form attached here through DII portal .</p>	
		 <p style="line-height:3">
     The student is cautioned that in case any information provided by him/her is found to be false/incorrect and is not as per University/Institution records at any stage, his/her candidature for Internship will be cancelled and no further correspondence in this regard would be entertained. </p> </div>
		<br/>
	
<div class="hoddiv">  <p >Yours Faithfully,</p><p>HOD</p> <p>(Training Division)</p> </div> 


<div class="todiv">  <p >To,</p><p>{{$name}}</p><p style="line-height:3">{{$address}}</p> </div> 
		
  
<div class="sysgen"><P>****** This Is System Generated Acknowledgment slip*******</p></div>


  
</body>
</html>