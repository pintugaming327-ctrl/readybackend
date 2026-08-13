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
        <div class="ack">Offer of Internship </div>  
<br/>		
        <div class="date"> Date: <?= date("d/m/Y"); ?></div>        
        <div class="name"> Dear {{ auth('internship_users')->user()->fname }},</div>  
       
		<div class="" style="margin-top:10px;margin-bottom:10px;">  <p style="line-height:3">This is an acknowledgement receipt (No. {{ auth('internship_users')->user()->arn_no }}  against your confirmation for this Internship program.</p></div> 
       
      

<div class="hoddiv">  <p >HoD (Training)</p> <p>National Informatics Centre, HQ, New Delhi</p> </div> 
		
  
<div class="sysgen"><P>****** This Is System Generated Acknowledgment slip*******</p></div>





       
</body>
</html>