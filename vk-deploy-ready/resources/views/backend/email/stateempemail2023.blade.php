<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

{{-- <title>Training Approval/Rejection</title> --}}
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
.linecss{
	text-decoration-line: overline underline line-through;
}
.Object{
	text-decoration-line: overline underline line-through;
}
</style>
<?php use App\Models\Userdetail; ?>
</head>
<body style="margin: 0;padding: 0;min-width: 100%!important;">

<div style="background:#fff;padding-left: 20px">
				<p style="margin-top: 27px;"><b>This mail is being sent with the approval of HoG(Training).</b></p>
				<p>
                    Dear Sir/Madam,
                </p>
				<!-- <p style="text-align: justify;"><u>Kindly ignore the earlier mail sent on 27th March 2024.</u></p> -->
				<p style="text-align: justify;">
					This is in continuation of email sent on dated 31st March 2024 and based on requests being received by the Training Division for extension of date for completing the Vidyakosh Courses, <b>It has been decided to extend the date for completion of Vidyakosh mandatory Courses till 31st May 2024.</b> 
					
				   </p>
				<!-- <p style="text-align: justify;">
                    This is in continuation of email dated 20th April 2023 and 17th May 2023, sent to all the NIC Officers regarding publishing of new set of courses on Vidyakosh platform under the MDP and TDP (for the Year 2023) under the option  <b>'Mandatory Courses'</b>,<b>'Courses for Selection'</b> and <b>'Mandatory - as per Work Area'</b>. It is encouraging to see that many of the NIC officers are accessing these courses and learning new technologies, but looking at the speed with which IT Industry is growing, it is important for all of us to keep pace with the latest trends and enroll oneself for as much courses as possible.
					
				   </p> -->
			   <p>As per the data available on VidyaKosh portal, active participation of the officers (posted in your Division/State), with respect to other colleagues, is as under:</p>
					
				{{-- <p>	This is in continuation of email dated for MDP 20<sup>th</sup> April 2023 and TDP 17<sup>th</sup> May 2023, regarding completion of mandatory VidyaKosh courses. Performance of the officers (posted in your State/ Group) with respect to other colleagues is as under: </p> --}}


				<table style="border:1px solid #000; width:100%">
                    <thead style="font-size:16px">
                    <tr><th rowspan="3" style="border:1px solid #000;text-align: left;" >S.No</th>
						<th rowspan="3" style="border:1px solid #000;text-align: left;">Emp Code</th> 						
						<th rowspan="3" style="border:1px solid #000;text-align: left;">Emp Name</th> 
						<th rowspan="3" style="border:1px solid #000;text-align: left;">Designation</th>
						<th rowspan="3" style="border:1px solid #000;text-align: left;">Email</th>
						<th colspan="4" style="border:1px solid #000">Mandatory Courses Completed</th>
						<th rowspan="3" style="border:1px solid #000">Other Courses Completed</th>
						<th rowspan="3" style="border:1px solid #000">Total Courses Completed</th>
						<tr>
						<th style="border:1px solid #000" colspan="2">TDP</th>
						<th style="border:1px solid #000" colspan="2">MDP</th>						
					</tr>
					<tr><th style="border:1px solid #000">General</th>
						<th style="border:1px solid #000">As per Work Area</th>
						<th style="border:1px solid #000">Part I. General</th>
						<th style="border:1px solid #000">Part II. Selected by Officer</th>   
					</tr>

                    </thead>              
                    <tbody style="font-size:16px">
                    <?php
	                    	$i="1";
	                    	$admin_model = new Userdetail(); 
							$cnt=0;
							
	                    	foreach ($stateuser->state_user as $d) { ?>
						<tr>
                        <td style="border:1px solid #000;text-align: center;">{{$i}}</td>
                    		<td style="border:1px solid #000;text-align: center;">{{$d->emp_code}}</td>
                    		<td style="border:1px solid #000">{{$d->name}}</td>
                            <td style="border:1px solid #000">{{$d->designation}}</td>
                    		<td style="border:1px solid #000">{{$d->emails}}</td>
							 <td style="border:1px solid #000;text-align: center;">{{$d->tdp_mandatory_courses_compl}}</td>
							  <td style="border:1px solid #000;text-align: center;">{{$d->tdp_mandatory_courses_asperworkarea_compl}}</td>
							 <td style="border:1px solid #000;text-align: center;">{{$d->mdp_mandatory_courses_compl}}</td>
							 
                            <td style="border:1px solid #000;text-align: center;">{{$d->mdp_mandatory_sel_courses_compl}}</td>
								<td style="border:1px solid #000;text-align: center;">{{$d->other_courses_completed}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$d->totalcourses}}</td>
                    	
                            
                    	</tr>

                    	<?php 
						$cnt++; 
	                    $i++; 
	                	}
	                    ?>
                    </tbody>
            	</table>
				<!-- <p style="color:#000; text-align: justify;"><b>In view of the above, you are requested to review the progress of the officers working in your state/Division and motivate them to <span style="text-decoration-line: overline underline line-through;">complete the mandatory courses by 31st December 2023.</span></b></p> -->
				<p style="color:#000; text-align: justify;">Officers can self-enroll themselves for the mandatory courses under MDP and TDP. List of Mandatory Courses under MDP and TDP are already available on VidyaKosh portal under eLearning Courses>>Mandatory Courses.</p>
                <p>Details of the mandatory courses to be completed by NIC Officers are given below:</p>

				<table style="border:1px solid #000; width:100%">
                    <thead style="font-size:16px">
                        <tr>
						<th rowspan="3" style="border:1px solid #000">S.No</th>
						<th rowspan="3" style="border:1px solid #000">Designation</th> 
						<th colspan="4" style="border:1px solid #000; text-align:centre">Mandatory Courses</th>
						<th rowspan="3" style="border:1px solid #000">TOTAL</th>
					</tr>
                    
						<tr><th colspan="2" style="border:1px solid #000">TDP</th>
						<th colspan="2" style="border:1px solid #000">MDP</th>
                        
					</tr>
                    <tr><th style="border:1px solid #000">General</th>
						<th style="border:1px solid #000">As per Work Area</th>
                        <th style="border:1px solid #000">Part I. General</th>
						<th style="border:1px solid #000">Part II. Selected by Officer</th>   
                    </tr>
                  </thead>

                    <!-- id="mailbodydesi" -->
                    <tbody style="font-size:16px">
                    	<tr>
                            <td style="border:1px solid #000;text-align: center;">1</td>
                            <td style="border:1px solid #000">Up to Scientist-E</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">3</td> 
                            <td style="border:1px solid #000;text-align: center;">1</td>                          
                            <td style="border:1px solid #000;text-align: center;">12</td>
                        </tr>
                        <tr>
                            <td style="border:1px solid #000;text-align: center;">2</td>
                            <td style="border:1px solid #000">Scientist-F</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">0</td>
                            <td style="border:1px solid #000;text-align: center;">3</td>
                            <td style="border:1px solid #000;text-align: center;">5</td>
                            <td style="border:1px solid #000;text-align: center;">12</td>
                        </tr>
                        </tr>
                        
                    </tbody>
                </table>
	            
	            <p style="text-align: justify;">
	                The URL for accessing VidyaKosh courses is <a href='https://vidyakosh.nic.in'' target='_blank'>https://vidyakosh.nic.in.</a>
	                In case of any query or support, you may please contact 011-24305939 or drop an email at vidya.kosh@nic.in.
				</p>
				
<p style="color:#000">Thanks.<br>
					सादर/ Regards<br><br>
					
					सज्जाद अख्तर / Sajjad Akhtar<br>
					वैज्ञानिक-एफ / Scientist-F<br>
					प्रभागाध्यक्ष (प्रशिक्षण) / HoD(Training)<br>
					<span style="font-family: calibri, sans-serif;font-size: 10pt;color: rgb(0, 112, 192);font-style: italic;">
                                                     ई-लर्निंग सेवाएं (वेबकॉन और विद्याकोश )-प्रशिक्षण प्रभाग, प्रौद्योगिकी विकास कार्यक्रम-प्रशिक्षण प्रभाग, प्रबंधन विकास कार्यक्रम-प्रशिक्षण प्रभाग, प्रशिक्षण समूह<br>
					eLearning Services (Webcon and Vidyakosh)-Training Division,
					Technology Development Program-Training Division, Management Development Program-Training Division, Training Group<br>
					राष्ट्रीय सूचना-विज्ञान केंद्र मुख्यालय / National Informatics Centre Headquarters,<br>
					इलेक्‍ट्रॉनिकी और सूचना प्रौद्योगिकी मंत्रालय / Ministry of Electronics and Information Technology,<br>
					ए-ब्लॉक, सीजीओ कॉम्प्लेक्स, लोधी रोड, नई दिल्ली-110 003, भारत<br>
					A-Block, CGO Complex, Lodhi Road, New Delhi-110 003, India<br>
					मोबाइल : ९८६८२ ७५५०८ / Mobile: 98682 75508<br>
					दूरभाष : ०११ २४३० ५२५६ / Telephone :</span> <span style="color: #005A95 !important;font-size: 10pt;text-decoration: none;  cursor: pointer;"> 011 2430 5256</span></p>
					
					<img src="{{asset('email/email_logo.png')}}" class="user-img-radious-style" alt="Sajjad Akhtar">
					{{-- <p><b>Disclaimer:</b></p>
					<p>This e-mail and its attachments may contain official Indian Government information. If you are not the intended recipient, please notify the sender immediately and delete this e-mail. Any dissemination or use of this information by a person other than the intended recipient is unauthorized. The responsibility lies with the recipient to check this email and any attachment for the presence of viruses.</p> --}}

</div>

</div>
</body>
</html>