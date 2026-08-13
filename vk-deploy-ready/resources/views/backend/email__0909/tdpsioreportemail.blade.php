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
				<p><b> This mail is being sent with the approval of HoG(Training).</b></p><br>
				<p>
					Dear Sir/Madam,
				</p>
				<p>
					This is in continuation of email sent by HoD(Training Division) on 15th January 2021 regarding assigning of VidyaKosh Courses to all NIC Officers. As per the data available with the Training Division, the details of the <b>Vidyakosh MDP Courses</b> completed by NIC S&T Officers posted in <b><span><?php echo $statename; ?></span></b> are given below:
				</p>
				<table style="border:1px solid #000">
                    <thead>
                        <tr>
                            <th style="border:1px solid #000">S.No</th>
                            <th style="border:1px solid #000">Emp Code</th>
                            <th style="border:1px solid #000">Emp Name</th>
                            <th style="border:1px solid #000">Email</th> 
                            <th style="border:1px solid #000">Designation</th>
                            <th style="border:1px solid #000">Total no. of Mandatory Courses Allocated</th>
                            <th style="border:1px solid #000">Total no. of Mandatory Courses Allocated (As Per Work Area)</th>
                            <th style="border:1px solid #000">Total no. of Mandatory Courses Completed</th>
                            <th style="border:1px solid #000">Total no. of Mandatory Courses Inprogress</th>
                            <th style="border:1px solid #000">Total no. of Mandatory Courses Completed (As Per Work Area)</th>
                            <th style="border:1px solid #000">Total no. of Mandatory Courses Inprogress (As Per Work Area)</th>
                        <tr>
                    </thead>
                    <tbody>
                    	<?php
	                    	$i="1";
	                    	$admin_model = new Userdetail(); 
	                    	foreach ($stateuser as $d) {
	                    	$allocated = $admin_model->tdpallocated($d->designation);
	                        $desigwisecompleted = $admin_model->tdpdesigwisecompleted($d->user_id,$d->designation);
	                        $desigwiseinprogress = $admin_model->tdpinprogress($d->user_id,$d->designation);

	                        $desigwiseaspercompleted = $admin_model->tdpdesigwiseaspercompleted($d->user_id,$d->designation);
							$desigwiseasperinprogress = $admin_model->tdpasperinprogress($d->user_id,$d->designation);
	                    ?>
						<tr>
                    		<td style="border:1px solid #000;text-align: center;">{{$i}}</td>
                    		<td style="border:1px solid #000;text-align: center;">{{$d->emp_code}}</td>
                    		<td style="border:1px solid #000">{{$d->first_name}} {{$d->last_name}}</td>
                    		<td style="border:1px solid #000">{{$d->email}}</td>
                    		<td style="border:1px solid #000">{{$d->designation}}</td>
                    		<td style="border:1px solid #000;text-align: center;">{{$allocated[0]}}</td>
                    		<td style="border:1px solid #000;text-align: center;">{{$allocated[1]}}</td>
                    		<td style="border:1px solid #000;text-align: center;">{{$desigwisecompleted}}</td>
                    		<td style="border:1px solid #000;text-align: center;">{{$desigwiseinprogress}}</td>
                    		<td style="border:1px solid #000;text-align: center;">{{$desigwiseaspercompleted}}</td>
                    		<td style="border:1px solid #000;text-align: center;">{{$desigwiseasperinprogress}}</td>

                    	</tr>
                    	<?php 
	                    $i++; 
	                	}
	                    ?>
                    </tbody>
            	</table>
	            <br>
	            <p>In view of above, you are requested to review the progress of the officers working with you and motivate them to complete all assigned courses by 31st December, 2021. Mandatory courses under MDP have already been assigned to the officers. The details of the mandatory courses to be completed by NIC Officers are given below:
	            </p>
	            <br>
            	<table  style="border:1px solid #000">
                    <thead>
                        <tr>
                            <th style="border:1px solid #000">S.No</th>
                            <th style="border:1px solid #000">Designation</th>
                            <th style="border:1px solid #000">TDP Mandatory Courses</th>
                            <th style="border:1px solid #000">TDP Mandatory Courses (As Per Work Area)</th>
                        <tr>
                    </thead>
                    <tbody>
                    	<tr>
                            <td style="border:1px solid #000;text-align: center;">1</td>
                            <td style="border:1px solid #000">Up to Scientist-E</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                        </tr>
                        <tr>
                            <td style="border:1px solid #000;text-align: center;">2</td>
                            <td style="border:1px solid #000">Scientist-F</td>
                            <td style="border:1px solid #000;text-align: center;">4</td>
                            <td style="border:1px solid #000;text-align: center;">0</td>
                        </tr>
                        
                    </tbody>

	            </table>
	            <br>
	            <p>
	                The URL for accessing VidyaKosh courses is <a href='https://vidyakosh.nic.in.'' target='_blank'>https://vidyakosh.nic.in.</a>
	                In case of any query or support, you may contact 011-24305256/24305939 or drop email at vidya.kosh@nic.in
				</p>
				<br>
				<p>Thanks & Regards<br>
					Dr. Rajesh Kumar Pathak<br>
					DDG & HOD<br>
					Training Division and e-Learning Services<br>
					(Vidyakosh and Webcon)<br>
					National Informatics Centre<br>
					New Delhi-110003<br>
					Phone: 011-24305214<br>
					Mob: 9871226271</p>
					<p><b>Disclaimer:</b></p>
					<p>This e-mail and its attachments may contain official Indian Government information. If you are not the intended recipient, please notify the sender immediately and delete this e-mail. Any dissemination or use of this information by a person other than the intended recipient is unauthorized. The responsibility lies with the recipient to check this email and any attachment for the presence of viruses.</p>

</div>
<!-- <table width="100%" class="HeaderLogo" style="margin-top: 0; margin-bottom: 10px;">
  <tr>
    <td>
      <table align="left" width="100%">
        <tr class="socialLogo">
          <td>
            <img src="{{asset('email/facebook.png')}}">
            <img src="{{asset('email/youtube.png')}}">
            <img src="{{asset('email/twitter.png')}}">
            <img src="{{asset('email/instagram.png')}}">
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table> -->
</div>
</body>
</html>