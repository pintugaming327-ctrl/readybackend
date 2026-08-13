  <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Training Approval/Rejection</title>
<style type="text/css">

.header-top .logo img.Stamplogo {width: 40px;}
p {font-size: 15px;}
.content {width: 100%;max-width: 600px;margin: 20px auto;padding-bottom: 70px;border-bottom: 6px solid #dc3226;}
.header img {margin: auto;display: table;width: 120px;position: relative;margin-top: -50px;}
.innerpadding {padding: 30px 30px 0 30px;}
.h1, .h2 {color: #153643;}
.h1 {font-size: 28px;line-height: 36px;font-weight: bold;}
.h2 {padding: 0 30px 15px 30px;line-height: 24px;font-weight: 700;font-size: 24px;text-align: center;margin-bottom: 0;color: #444758;}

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

</style>
<?php use App\Models\Userdetail; ?>
</head>
<body style="margin: 0;padding: 0;min-width: 100%!important;background: linear-gradient(180deg, rgba(220,50,38,1) 0%, rgba(220,50,38,1) 35%, rgba(236,236,236) 35%);">

<table width="100%" class="HeaderLogo">
    <tr>
        <td width="50%">
            <table align="left" width="100%">
                <tr class="mainLogo">
                    <td>
                        <img src="{{asset('email/stampLogo.png')}}" class="stampLogo">
                        <img src="{{asset('email/nicLogo.png')}}" class="nicLogo"></td>
                </tr>
            </table>
        </td>
            <td width="50%">
            <table align="right" width="100%">
                <tr class="mainLogo">
                    <td align="right">
                        <img src="{{asset('email/vidyakoshLogo.png')}}" class="vidyakoshLogo">
                </tr>
            </table>
        </td>
    </tr>
</table>
<div style="background:#fff;padding: 25px">
				<p><b>This mail is being sent with the approval of HoG(Training).</b></p><br>
                <p>
                    Dear Sir/Madam,
                </p>
                <p>
                   As you are aware that VidyaKosh is an eLearning initiative of NIC, for providing anywhere and anytime learning to the learner by providing a rich set of courses and facilitates efficient administration of self- learning for all our officials. It is one more step in the same direction to complement the existing services in enhancing knowledge and skills of our officers.
It is encouraging to see many of NIC officers are accessing these courses and learning new technologies but the speed with, IT Industry is growing, it is important for all to keep in pace.</p>
				<p>As per the data available on VidyaKosh portal,below mentioned officers posted in your division/state, have <b>not completed any course </b> in the year 2021.</p>
				<table style="border:1px solid #000;width:90%">
                <thead>
                    <tr><th rowspan="2" style="border:1px solid #000" >S.No</th><th rowspan="2" style="border:1px solid #000">Emp Code</th> <th rowspan="2" style="border:1px solid #000">Emp Name</th> <th rowspan="2" style="border:1px solid #000">Designation</th><th rowspan="2" style="border:1px solid #000">Email</th></tr>
                    </thead>
              
                    <tbody>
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
                    		<td style="border:1px solid #000">{{$d->emails}}</td>
							
                    	
                            
                    	</tr>

                    	<?php 
						$cnt++; 
	                    $i++; 
	                	}
	                    ?>
                    </tbody>
            	</table>
	            <p>It has been decided to give 15 days grace period for the course completion. In view of above, you are requested to review the progress of the officers working with you and motivate them to complete all mandatory courses by 15th January 2022. Mandatory courses under MDP have already been assigned to the officers and  officers can self-enroll TDP courses. List of<b> Mandatory Courses</b> under TDP and MDP are already available on VidyaKosh portal under <b>eLearning courses.</b>
                </p>
				<p><b>VidyaKosh Awards felicitation event  to be conducted  between 15th of January 2022 to 31st of January 2022 and officials who have completed courses on or before 15th January will be considered for nomination.</b></p>
                <p>The details of the mandatory courses to be completed by NIC Officers are given below:</P>
	            
            	<table  style="border:1px solid #000 ; width:90%">
                    <thead>
                        <tr>
                            <th rowspan="3" style="border:1px solid #000">S.No</th>
                            <th rowspan="3" style="border:1px solid #000">Designation</th>
                            <th colspan="4" style="border:1px solid #000 ;text-align: center">Mandatory Courses To Be Completed</th>
                        </tr>
                       <tr><th style="border:1px solid #000" colspan="2">TDP</th><th rowspan="2" style="border:1px solid #000">MDP</th><th rowspan="2" style="border:1px solid #000">Total</th> </tr>
                       <tr><th style="border:1px solid #000">General</th><th style="border:1px solid #000">As Per<br/>Work Area</th></tr>
                    </thead>
                    <tbody>
                    	<tr>
                            <td style="border:1px solid #000;text-align: center;">1</td>
                            <td style="border:1px solid #000 ;text-align: center;">Up to Scientist-E</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">12</td>
                        </tr>
                        <tr>
                            <td style="border:1px solid #000;text-align: center;">2</td>
                            <td style="border:1px solid #000;text-align: center;">Scientist-F</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">0</td>
                            <td style="border:1px solid #000;text-align: center;">10</td>
                            <td style="border:1px solid #000;text-align: center;">14</td>
                        </tr>
                     
                    </tbody>

	            </table>
	            <br>
				
				
	            <p>
	                The URL for accessing VidyaKosh courses is <a href='https://vidyakosh.nic.in.'' target='_blank'>https://vidyakosh.nic.in.</a>
	                In case of any query or support, you may contact 011-24305939 or drop email at vidya.kosh@nic.in
				</p>
				<br>
				<p>Thanks & Regards<br>
					Dr. Rajesh Kumar Pathak<br>
					DDG <br>
					Training Division and e-Learning Services<br>
					(Vidyakosh and Webcon)<br>
					National Informatics Centre<br>
					New Delhi-110003<br>
					Phone: 011-24305214<br>
					Mob: 9871226271</p>
					<p><b>Disclaimer:</b></p>
					<p>This e-mail and its attachments may contain official Indian Government information. If you are not the intended recipient, please notify the sender immediately and delete this e-mail. Any dissemination or use of this information by a person other than the intended recipient is unauthorized. The responsibility lies with the recipient to check this email and any attachment for the presence of viruses.</p>

</div>

</div>
</body>
</html>