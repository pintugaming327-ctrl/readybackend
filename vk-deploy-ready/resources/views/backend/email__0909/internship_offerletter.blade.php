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
		    .ps{
          text-align: left;font-size: 15px;
         }
		  .todiv{
          text-align: left;font-size: 15px;font-weight: normal ;width:50%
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
        <div class="name"> Dear {{ $name }},</div>  
       
		<div class="" style="margin-top:10px;margin-bottom:10px;">  <p style="line-height:3">I am directed to state that National Informatics Centre is pleased to Offer you Internship commencing from 01/06/2022 to 31/07/2022 for the duration of 2 months at NIC in the following area:</p></div> 
        <b> {{$projectname}}, {{$projectstate}} NIC.</b>
        
      
<div class="" style="margin-top:10px;margin-bottom:10px;">  <p style="line-height:3">
        You are requested to send confirmation online (only) to this Offer within 3 days from issuing this offer letter. In case, no online confirmation is received from you, this offer will be no longer valid, and your candidature for internship will be cancelled and hence no further correspondence in this regard would be entertained.</p></div> 
		
		<br/>
	
<div class="hoddiv">  <p >Yours Faithfully,</p><p>HOD</p> <p>(Training Division)</p> </div> <br/>
<div class="ps">  <p ><b>P.S </b> Go to dashboard to send confirmation</p> </div> 
		
 <div class="todiv">  <p >To,{{$name}}</p><p style="line-height:3">{{$address}}</p> </div>  
<div class="sysgen"><P>****** This Is System Generated Acknowledgment slip*******</p></div>





       
</body>
</html>