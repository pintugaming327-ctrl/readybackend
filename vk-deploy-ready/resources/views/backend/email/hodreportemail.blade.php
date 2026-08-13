  <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Training Approval/Rejection</title>
<style type="text/css">

.header-top .logo img.Stamplogo {width: 40px;}
p {font-size: 16px;font-family:Times New Roman;color:#000}
.content {width: 100%;max-width: 600px;margin: 20px auto;padding-bottom: 70px;border-bottom: 6px solid #dc3226;}
.header img {margin: auto;display: table;width: 120px;position: relative;margin-top: -50px;}
.innerpadding {padding: 30px 30px 0 30px;}
.h1, .h2 {color: #153643;}
.h1 {font-size: 20px;line-height: 36px;font-weight: bold;}
.h2 {padding: 0 30px 15px 30px;line-height: 24px;font-weight: 700;font-size: 18px;text-align: center;margin-bottom: 0;color: #444758;}

.Apply_btn:hover {background: #dc3226;}
.HeaderLogo{ width: 100%;max-width: 600px; margin: 10px auto 0;}
.HeaderLogo .mainLogo img.nicLogo{width: 140px;vertical-align: middle;filter: brightness(0) invert(1);}
.HeaderLogo .mainLogo img.stampLogo{width: 28px;vertical-align: middle;filter: brightness(0) invert(1);margin-right: 5px;}
.HeaderLogo .mainLogo img.vidyakoshLogo{width: 180px;vertical-align: middle;filter: brightness(0) invert(1);}
.socialLogo {text-align: center;}
.socialLogo img {width: 42px;margin: 0 2px;}
.table .thead .tbody{
	border:1px solid #000;
    
}

.user_font_system {
  font-family: "Times New Roman" !important;
}

.MsgBody .Object {
    color: #000 !important;
   
}
.MsgBody .FakeAnchor, .MsgBody a:link, .MsgBody a:visited {
    color: #000 !important;
    
}

</style>
<?php use App\Models\Userdetail; ?>
</head>
<body style="margin: 0;padding: 0;min-width: 100%!important;">

<div style="background:#fff;padding-left: 20px">
				<p style="margin-top: 27px;"><b>This mail is being sent with the approval of HoG(Training).</b></p>
				<br>
                <p>
                    Dear Sir/Madam,
                </p>
              
					
				<p>	This is in continuation of email dated  10<sup>th</sup> November 2022, regarding completion of mandatory VidyaKosh courses. Performance of the officers (posted in your Division) with respect to other colleagues is as under: </p>


				<table style="border:1px solid #000; width:95%">
                    <thead style="font-size:16px">
                    <tr><th rowspan="2" style="border:1px solid #000" >S.No</th><th rowspan="2" style="border:1px solid #000">Emp Code</th> <th rowspan="2" style="border:1px solid #000">Emp Name</th> <th rowspan="2" style="border:1px solid #000">Designation</th><th rowspan="2" style="border:1px solid #000">Email</th><th colspan="2" style="border:1px solid #000">Mandatory Courses Completed</th><th rowspan="2" style="border:1px solid #000">Other Courses Completed</th><th rowspan="2" style="border:1px solid #000">Total Courses Completed</th><th colspan="2" style="border:1px solid #000">Average No. of Courses Completed <br><span style="font-size:12px;">(By Active NIC Officers)</span></th></tr>
                        <tr><th style="border:1px solid #000">TDP</th><th style="border:1px solid #000">MDP</th>
						<th style="border:1px solid #000"><span style="color:red">*</span>State Peer Index</th><th style="border:1px solid #000"><span style="color:red">**</span>National Peer Index</th></tr>
                    </thead>
              
                    <tbody style="font-size:16px">
                    	<?php
	                    	$i="1";
	                    	$admin_model = new Userdetail(); 
							$cnt=0;
							
	                    	foreach ($stateuser->state_user as $d) {
								$totmandatorytdpcourse=$d->tdp_mandatory_courses_compl + $d->tdp_mandatory_courses_asperworkarea_compl;
								$totalmandatory=$d->tdp_mandatory_courses_compl + $d->tdp_mandatory_courses_asperworkarea_compl + $d->mdp_mandatory_courses_compl;
								$othercourses=$d->totalcourses-$totalmandatory;
	                    ?>
						<tr>
                        <td style="border:1px solid #000;text-align: center;">{{$i}}</td>
                    		<td style="border:1px solid #000;text-align: center;">{{$d->emp_code}}</td>
                    		<td style="border:1px solid #000">{{$d->name}}</td>
                            <td style="border:1px solid #000">{{$d->designation}}</td>
                    		<td style="border:1px solid #000;color:#000">{{$d->emails}}</td>
							 <td style="border:1px solid #000;text-align: center;">{{$totmandatorytdpcourse}}</td>
							 <td style="border:1px solid #000;text-align: center;">{{$d->mdp_mandatory_courses_compl}}</td>
							
							
							 <td style="border:1px solid #000;text-align: center;">{{$othercourses}}</td>
							 
                            <td style="border:1px solid #000;text-align: center;">{{$d->totalcourses}}</td>
								<td style="border:1px solid #000;text-align: center;">{{$d->statepeerindexvalue}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$d->nationalpeerindexvalue}}</td>
                    	
                            
                    	</tr>

                    	<?php 
						$cnt++; 
	                    $i++; 
	                	}
	                    ?>
                    </tbody>
            	</table>
				
           
	            
	            <p>
	                The URL for accessing VidyaKosh courses is <a href='https://vidyakosh.nic.in'' target='_blank'>https://vidyakosh.nic.in.</a>
	                In case of any query or support, you may please contact 011-24305939 or drop an email at vidya.kosh@nic.in
				</p>
				
<p style="color:#000">Thanks.<br>
					सादर/ Regards<br><br>
					
					सज्जाद अख्तर / Sajjad Akhtar<br>
					वैज्ञानिक-एफ / Scientist-F<br>
					प्रभागाध्यक्ष (प्रशिक्षण) / HoD(Training)<br>
					<span style="font-family: calibri, sans-serif;font-size: 10pt;color: rgb(0, 0, 255);font-style: italic;">
                                                     ई-लर्निंग सेवाएं (वेबकॉन और विद्याकोश )-प्रशिक्षण प्रभाग, प्रौद्योगिकी विकास कार्यक्रम-प्रशिक्षण प्रभाग, प्रबंधन विकास कार्यक्रम-प्रशिक्षण प्रभाग, प्रशिक्षण समूह<br>
					eLearning Services (Webcon and Vidyakosh)-Training Division,
					Technology Development Program-Training Division, Management Development Program-Training Division, Training Group<br>
					राष्ट्रीय सूचना-विज्ञान केंद्र मुख्यालय / National Informatics Centre Headquarters,<br>
					इलेक्‍ट्रॉनिकी और सूचना प्रौद्योगिकी मंत्रालय / Ministry of Electronics and Information Technology,<br>
					ए-ब्लॉक, सीजीओ कॉम्प्लेक्स, लोधी रोड, नई दिल्ली-110 003, भारत<br>
					A-Block, CGO Complex, Lodhi Road, New Delhi-110 003, India<br>
					मोबाइल : ९८६८२ ७५५०८ / Mobile: 98682 75508<br>
					दूरभाष : ०११ २४३० ५२५६ / Telephone :</span> <span style="color: #005A95 !important;font-size: 10pt;text-decoration: none;  cursor: pointer;"> 011 2430 5256</span></p>
					
					<p><b>Disclaimer:</b></p>
					<p>This e-mail and its attachments may contain official Indian Government information. If you are not the intended recipient, please notify the sender immediately and delete this e-mail. Any dissemination or use of this information by a person other than the intended recipient is unauthorized. The responsibility lies with the recipient to check this email and any attachment for the presence of viruses.</p>

</div>

</div>
</body>
</html>