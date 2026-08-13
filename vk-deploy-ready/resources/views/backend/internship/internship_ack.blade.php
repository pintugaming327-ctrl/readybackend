<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Application Acknowledgement Letter</title>
<style type="text/css">
      .textgoi{
          text-align: center;font-size: 22px;font-weight: normal;margin-top:2px;margin-bottom:2px;
         }
         .meit{
          text-align: center;font-size: 28px;font-weight: normal;margin-top:2px;margin-bottom:2px;
         }
         .nic{
          text-align: center;font-size: 23px;font-weight: normal;margin-top:2px;margin-bottom:2px;
         }
         .td{
          text-align: center;font-size: 28px;font-weight: normal;margin-top:2px;margin-bottom:2px;
         }
         .adress{
          text-align: center;font-size: 15px;font-weight: normal;margin-top:2px;margin-bottom:2px;
         }
         .date {
             float:right;
         }

</style>

</head>
<body style="">

<div class="textgoi"> Government of India </div>        
        <div class="meit">Ministry of Electronics and Information Technology </div>        
        <div class="nic">National Informatics Centre</div>        
        <div class="td">Training Division</div>        
        <div class="adress">A-Block, CGO Complex, Lodhi Road, New Delhi - 110003</div>        
        <div class="adress">Appplication Acknowledgement </div>        
        <div class="date"> Date: <?= date("d/m/y"); ?></div>        
        <div class="dear"> Dear: {{ auth('internship_users')->user()->fname }}</div>  
        <div class="dear">  {{ auth('internship_users')->user()->adress1 }},{{ auth('internship_users')->user()->adress2 }}</div>   
        <div class="dear">  <p> Your Application Reference Number is <b></b>. You will receive seperate offer Letter in case you are selected for the internship </p></div>  
        <div class="dear">  <p> This Acknowledgement does not confirm your internship at NIC </p></div>          
         

       
    

</body>
</html>