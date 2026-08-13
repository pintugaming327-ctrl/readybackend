   <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Employee Details</title>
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
				<p><b> This mail is being sent with the approval of HoG(Training).</b></p><br>
				<p>
					Dear Sir/Madam,
				</p>
				<p>
					This is in continuation of email sent by HoD(Training Division) on 10<sup>th</sup> November 2022, to all NIC Officers regarding completion of mandatory VidyaKosh courses. As per the data available on VidyaKosh portal, the details of the <b>Vidyakosh TDP/MDP courses</b> completed by NIC S&T Officers posted in <b>your group </b> are given below:
				</p>
				<table style="border:1px solid #000">
                    <thead>
                        <tr>
                            <th rowspan="2" style="border:1px solid #000">S.No</th>
                            <th rowspan="2" style="border:1px solid #000">Emp Code</th>
                            <th rowspan="2" style="border:1px solid #000">Emp Name</th>
                            <th rowspan="2" style="border:1px solid #000">Designation</th>
                            <th rowspan="2" style="border:1px solid #000">Email</th> 
                     
                            <th colspan="3" style="border:1px solid #000">Total no. of Mandatory Courses to be Completed</th>
                            <th colspan="3" style="border:1px solid #000">Total no. of TDP Courses Completed</th>
                            <th colspan="3" style="border:1px solid #000">Total no. of MDP Courses Completed</th>
                            <th rowspan="2" style="border:1px solid #000">Total no. of  Courses Completed</th>
                            
                            <th colspan="3" style="border:1px solid #000">Total no. of Mandatory Courses Inprogress</th>
                        </tr>
                         <tr style="font-weight: bold;">
                            <td style="border:1px solid #000">TDP</td><td style="border:1px solid #000">MDP</td><td style="border:1px solid #000">Total</td>
                            <td style="border:1px solid #000">Mandatory</td><td style="border:1px solid #000">Optional</td><td style="border:1px solid #000">Total</td>
                            <td style="border:1px solid #000">Mandatory</td><td style="border:1px solid #000">Optional</td><td style="border:1px solid #000">Total</td>
                            <td style="border:1px solid #000">TDP</td><td style="border:1px solid #000">MDP</td><td style="border:1px solid #000">Total</td>
                        </tr>
                    </thead>
                    <tbody>
                    	<?php
	                    	$i="1"; 
	                    	$admin_model = new Userdetail();
	                    	foreach ($stateuser as $d) {

//                             $tdptotalcompcurrentyrar= $admin_model->tdptotalcompcurrentyrar($d->userid,$d->designation);
//                             $mdptotalcompcurrentyrar= $admin_model->mdptotalcompcurrentyrar($d->userid,$d->designation);

// 	                    	$allocated = $admin_model->mdpallocated($d->designation);
// 	                        $desigwisecompleted = $admin_model->desigwisecompleted($d->userid,$d->designation);
// 	                        $desigwiseinprogress = $admin_model->mdpinprogress($d->userid,$d->designation);
//                             $tdpallocated = $admin_model->tdp_allocated($d->designation);
//                             $totalallocated=$allocated +$tdpallocated;
//                              $desigwisetdpcompleted = $admin_model->desigwisetdpcompleted($d->userid,$d->designation);
//                             if($desigwisetdpcompleted==" " || $desigwisetdpcompleted==null){
//                                                 $desigwisetdpcompleted=0;
//                                             }
//                              $totalcompleted=$desigwisetdpcompleted +$desigwisecompleted;
//                              $desigwiseinchapterstudenttdp = $admin_model->tdp_inprogress($d->userid,$d->designation);
//                              $desigwiseinprogresstdp = $desigwiseinchapterstudenttdp-$desigwisetdpcompleted;
//                              if($desigwiseinprogresstdp<0){
//                                                 $desigwiseinprogresstdp=0;
//                                              }
//                                $totalprogress=$desigwiseinprogress +$desigwiseinprogresstdp;
//                                $othertdpcourses=$tdptotalcompcurrentyrar-$desigwisetdpcompleted;
//                                $othermdpcourses=$mdptotalcompcurrentyrar-$desigwisecompleted;
//                                $totaltdpandmdp=$tdptotalcompcurrentyrar+$mdptotalcompcurrentyrar;
// ///////////

$usercoursedetails= $admin_model->usercoursedetails($d->user_id,$d->designation);
									
			$allocated = $admin_model->mdpallocated($value->designation);
            $tdpallocated = $admin_model->tdp_allocated($value->designation);
            $totalallocated=$allocated +$tdpallocated;
			$desigwisetdpcompleted=$usercoursedetails[0]->tdp_mandatory_courses_compl + $usercoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl;
			$othertdpcourses=$usercoursedetails[0]->tdp_courses_compl -($usercoursedetails[0]->tdp_mandatory_courses_compl + $usercoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl);
			$tdptotalcompcurrentyrar=$usercoursedetails[0]->tdp_courses_compl;
			$desigwisecompleted=$usercoursedetails[0]->mdp_courses_compl;
			$othermdpcourses= $usercoursedetails[0]->mdp_courses_compl-$usercoursedetails[0]->mdp_mandatory_courses_compl;
			$mdptotalcompcurrentyrar=$usercoursedetails[0]->mdp_courses_compl;

			// $totaltdpandmdp=$usercoursedetails[0]->tdp_mandatory_courses_compl + $usercoursedetails[0]->tdp_mandatory_courses_asperworkarea_compl +$usercoursedetails[0]->mdp_mandatory_courses_compl;
            $totaltdpandmdp=$usercoursedetails[0]->tdp_courses_compl + $usercoursedetails[0]->mdp_courses_compl;

			$desigwiseinprogresstdp=$usercoursedetails[0]->tdp_courses_progres;
			$desigwiseinprogress=$usercoursedetails[0]->mdp_courses_progres;
			$totalprogress=$usercoursedetails[0]->mdp_courses_progres + $usercoursedetails[0]->tdp_courses_progres;




	                    ?>
						<tr>
                            <td style="border:1px solid #000;text-align: center;">{{$i}}</td>
                    		<td style="border:1px solid #000;text-align: center;">{{$d->empcode}}</td>
                            <td style="border:1px solid #000">{{$d->fullname}} </td>
                            <td style="border:1px solid #000">{{$d->designation}}</td>
                            <td style="border:1px solid #000">{{$d->email}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$tdpallocated}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$allocated}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$totalallocated}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$desigwisetdpcompleted}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$othertdpcourses}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$tdptotalcompcurrentyrar}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$desigwisecompleted}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$othermdpcourses}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$mdptotalcompcurrentyrar}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$totaltdpandmdp}}</td>






                         
                            <td style="border:1px solid #000;text-align: center;">{{$desigwiseinprogresstdp}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$desigwiseinprogress}}</td>
                            <td style="border:1px solid #000;text-align: center;">{{$totalprogress}}</td>

                    	</tr>
                    	<?php 
	                    $i++; 
	                	}
	                    ?>
                    </tbody>
            	</table>
	            <br>
	           <p>In view of above, you are requested to review the progress of the officers working with you and motivate them to complete all assigned courses by 31st December 2021. Mandatory courses under MDP have already been assigned to the officers and  officers can self-enroll TDP courses. List of<b> Mandatory Courses</b> under TDP and MDP are already available on VidyaKosh portal under <b>eLearning courses.</b>
                </p>
                <p>The details of the mandatory courses to be completed by NIC Officers are given below:</P>
	            <br>
            	<table  style="border:1px solid #000">
                     <thead >
                        <tr>
                            <th rowspan="3" style="border:1px solid #000">S.No</th>
                            <th rowspan="3" style="border:1px solid #000">Designation</th>
                            <th colspan="4" style="border:1px solid #000 ;text-align: center">Mandatory Courses</th>
                        </tr>
                       <tr><th style="border:1px solid #000" colspan="2">TDP</th><th rowspan="2" style="border:1px solid #000">MDP</th><th rowspan="2" style="border:1px solid #000">Total</th> </tr>
                       <tr><th style="border:1px solid #000">General</th><th style="border:1px solid #000">As per<br/>work area</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="border:1px solid #000;text-align: center;">1</td>
                            <td style="border:1px solid #000">Up to Scientist-E</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">12</td>
                        </tr>
                        <tr>
                            <td style="border:1px solid #000;text-align: center;">2</td>
                            <td style="border:1px solid #000">Scientist-F</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">0</td>
                            <td style="border:1px solid #000;text-align: center;">9</td>
                            <td style="border:1px solid #000;text-align: center;">13</td>
                        </tr>
                       
                    </tbody>
	            </table>
	            <br>
	            <p>
	                The URL for accessing VidyaKosh courses is <a href='https://vidyakosh.nic.in'' target='_blank'>https://vidyakosh.nic.in.</a>
	                In case of any query or support, you may contact 011-24305939 or drop email at vidya.kosh@nic.in
				</p>
				<br>
				<p>Thanks & Regards<br>
					Dr. Rajesh Kumar Pathak<br>
					DDG<br>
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