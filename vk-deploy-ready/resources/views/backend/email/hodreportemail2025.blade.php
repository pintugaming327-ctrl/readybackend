<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>

	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

	{{-- <title>Training Approval/Rejection</title> --}}
	<style type="text/css">
		.header-top .logo img.Stamplogo {
			width: 40px;
		}

		p {
			font-size: 16px;
			font-family: Times New Roman;
			color: #000
		}

		.content {
			width: 100%;
			max-width: 600px;
			margin: 20px auto;
			padding-bottom: 70px;
			border-bottom: 6px solid #dc3226;
		}

		.header img {
			margin: auto;
			display: table;
			width: 120px;
			position: relative;
			margin-top: -50px;
		}

		.innerpadding {
			padding: 30px 30px 0 30px;
		}

		.h1,
		.h2 {
			color: #153643;
		}

		.h1 {
			font-size: 20px;
			line-height: 36px;
			font-weight: bold;
		}

		.h2 {
			padding: 0 30px 15px 30px;
			line-height: 24px;
			font-weight: 700;
			font-size: 18px;
			text-align: center;
			margin-bottom: 0;
			color: #444758;
		}

		.Apply_btn:hover {
			background: #dc3226;
		}

		.HeaderLogo {
			width: 100%;
			max-width: 600px;
			margin: 10px auto 0;
		}

		.HeaderLogo .mainLogo img.nicLogo {
			width: 140px;
			vertical-align: middle;
			filter: brightness(0) invert(1);
		}

		.HeaderLogo .mainLogo img.stampLogo {
			width: 28px;
			vertical-align: middle;
			filter: brightness(0) invert(1);
			margin-right: 5px;
		}

		.HeaderLogo .mainLogo img.vidyakoshLogo {
			width: 180px;
			vertical-align: middle;
			filter: brightness(0) invert(1);
		}

		.socialLogo {
			text-align: center;
		}

		.socialLogo img {
			width: 42px;
			margin: 0 2px;
		}

		.table .thead .tbody {
			border: 1px solid #000;

		}

		.user_font_system {
			font-family: "Times New Roman" !important;
		}

		.MsgBody .Object {
			color: #000 !important;

		}

		.MsgBody .FakeAnchor,
		.MsgBody a:link,
		.MsgBody a:visited {
			color: #000 !important;

		}
	</style>
	<?php

	use App\Models\Userdetail; ?>
</head>

<body style="margin: 0;padding: 0;min-width: 100%!important;">

	{{-- <p style="margin-top: 27px;"><b>This mail is being sent with the approval of HoG(Training).</b></p> --}}
	<p>
		Dear Sir/Madam,
	</p>
	<p class="text-justify" style="text-align:text-justify;">The Training Division had sent an email to all employees of NIC wherein the details of the mandatory and selective courses and also minimum hours of learning required at each level was provided.</p>

	<p class="text-justify" style="text-align:text-justify;">The same is reproduced below:</p>
	<table class="table table-hover table-bordered table-striped no-footers" style="border:1px solid #000; width:95%">
		<thead>
			<tr>
				<th rowspan="2" style="border:1px solid #000;text-align: left;">S.No.</th>
				<th rowspan="2" style="border:1px solid #000;text-align: left;">Level of Officers/ Officials</th>
				<th rowspan="2" style="border:1px solid #000;text-align: left;">Online Learning</th>
				<th rowspan="2" style="border:1px solid #000;text-align: left;">iGOT</th>
				<th colspan="4" style="border:1px solid #000;text-align: left;">Vidyakosh</th>
				<th rowspan="2" style="border:1px solid #000;text-align: left;">Webinars/ Executive Briefings</th>
			</tr>
			<tr>
				<th colspan="2" style="border:1px solid #000;text-align: left;">Mandatory courses</th>
				<th colspan="2" style="border:1px solid #000;text-align: left;">Selective courses</th>
			</tr>
			<tr>
				<th style="border:1px solid #000;text-align: left;"></th>
				<th style="border:1px solid #000;text-align: left;"></th>
				<th style="border:1px solid #000;text-align: left;"></th>
				<th style="border:1px solid #000;text-align: left;"></th>
				<th style="border:1px solid #000;text-align: left;">TDP</th>
				<th style="border:1px solid #000;text-align: left;">MDP</th>
				<th style="border:1px solid #000;text-align: left;">TDP</th>
				<th style="border:1px solid #000;text-align: left;">MDP</th>
				<th style="border:1px solid #000;text-align: left;"></th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td style="border:1px solid #000;text-align: center;">1</td>
				<td style="border:1px solid #000;text-align: center;">STA-A to Scientist C</td>
				<td style="border:1px solid #000;text-align: center;">200 hrs</td>
				<td style="border:1px solid #000;text-align: center;">50 hrs</td>
				<td style="border:1px solid #000;text-align: center;">40 hrs</td>
				<td style="border:1px solid #000;text-align: center;">10 hrs</td>
				<td style="border:1px solid #000;text-align: center;">40 hrs</td>
				<td style="border:1px solid #000;text-align: center;">10 hrs</td>
				<td style="border:1px solid #000;text-align: center;">50 hrs</td>
			</tr>
			<tr>
				<td style="border:1px solid #000;text-align: center;">2</td>
				<td style="border:1px solid #000;text-align: center;">Scientist D & Scientist E</td>
				<td style="border:1px solid #000;text-align: center;">200 hrs</td>
				<td style="border:1px solid #000;text-align: center;">50 hrs</td>
				<td style="border:1px solid #000;text-align: center;">30 hrs</td>
				<td style="border:1px solid #000;text-align: center;">20 hrs</td>
				<td style="border:1px solid #000;text-align: center;">30 hrs</td>
				<td style="border:1px solid #000;text-align: center;">20 hrs</td>
				<td style="border:1px solid #000;text-align: center;">50 hrs</td>
			</tr>
			<tr>
				<td style="border:1px solid #000;text-align: center;">3</td>
				<td style="border:1px solid #000;text-align: center;">Scientist F</td>
				<td style="border:1px solid #000;text-align: center;">100 hrs</td>
				<td style="border:1px solid #000;text-align: center;">25 hrs</td>
				<td style="border:1px solid #000;text-align: center;">30 hrs</td>
				<td style="border:1px solid #000;text-align: center;">20 hrs</td>
				<td style="border:1px solid #000;text-align: center;">15 hrs</td>
				<td style="border:1px solid #000;text-align: center;">15 hrs</td>
				<td style="border:1px solid #000;text-align: center;">10 hrs</td>
			</tr>
			<tr>
				<td style="border:1px solid #000;text-align: center;">4</td>
				<td style="border:1px solid #000;text-align: center;">Scientist G</td>
				<td style="border:1px solid #000;text-align: center;">20 hrs</td>
				<td style="border:1px solid #000;text-align: center;">20 hrs</td>
				<td style="border:1px solid #000;text-align: center;" colspan="4">as per choice</td>
				<td style="border:1px solid #000;text-align: center;"></td>
			</tr>
		</tbody>
	</table>
	<br>
	<br>
	<div class="container mt-5">
		<table class="table table-bordered table-hover table-striped no-footer" style="border:1px solid #000; width:95%">
			<thead>
				<tr>
					<th colspan="5">eLearning for NIC Non Technical Officers/ Officials</th>
				</tr>
				<tr>
					<th style="border:1px solid #000;text-align: left;">S.No.</th>
					<th style="border:1px solid #000;text-align: left;">Level of Officers/Officials</th>
					<th style="border:1px solid #000;text-align: left;">Online Learning</th>
					<th style="border:1px solid #000;text-align: left;">iGOT</th>
					<th style="border:1px solid #000;text-align: left;">Vidyakosh</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td style="border:1px solid #000;text-align: center;">1</td>
					<td style="border:1px solid #000;text-align: center;">Up to Assistant Section Officer</td>
					<td style="border:1px solid #000;text-align: center;">100 hrs</td>
					<td style="border:1px solid #000;text-align: center;">80 hrs</td>
					<td style="border:1px solid #000;text-align: center;">20 hrs</td>
				</tr>
				<tr>
					<td style="border:1px solid #000;text-align: center;">2</td>
					<td style="border:1px solid #000;text-align: center;">Section Officer and above</td>
					<td style="border:1px solid #000;text-align: center;">100 hrs</td>
					<td style="border:1px solid #000;text-align: center;">70 hrs</td>
					<td style="border:1px solid #000;text-align: center;">30 hrs</td>
				</tr>
			</tbody>
		</table>
	</div>
	<br>
	<br>
	<p>The timely completion of these courses, both on Vidyakosh and iGOT platforms, is very important.</p>
	<p>The progress of completion of these courses in respect of individual employees is being linked with their profile on DigitalNIC.</p>
	<p>The latest status of completion of courses in your state / division is given in the following table: </p>
	<table style="border:1px solid #000; width:95%">
		<thead style="font-size:16px">
			<tr>
				<th rowspan="3" style="border:1px solid #000;text-align: left;">S.No</th>
				<th rowspan="3" style="border:1px solid #000;text-align: left;">Emp Code</th>
				<th rowspan="3" style="border:1px solid #000;text-align: left;">Emp Name</th>
				<th rowspan="3" style="border:1px solid #000;text-align: left;">Designation</th>
				<th rowspan="3" style="border:1px solid #000;text-align: left;">Email</th>
				<th colspan="8" style="border:1px solid #000">VidyaKosh Course</th>
				{{--<th rowspan="3" style="border:1px solid #000" >Total Mandatory Courses Completed</th>
                            <th rowspan="3" style="border:1px solid #000">Other Courses Completed</th>
                            <th rowspan="3" style="border:1px solid #000">Total Courses Completed</th>  --}}

			</tr>
			<tr>
				<th style="border:1px solid #000" colspan="2">TDP</th>
				<th style="border:1px solid #000" colspan="2">MDP</th>
				<th colspan="1" rowspan="2" style="border:1px solid #000">Mandatory Courses Duration (in Minutes)</th>
			</tr>
			<tr>
				<th style="border:1px solid #000">Part I <br>Mandatory Courses</th>
				<th style="border:1px solid #000">Part II <br>Courses for Selection</th>
				<th style="border:1px solid #000">Part I<br>Mandatory Courses</th>
				<th style="border:1px solid #000">Part II<br> Courses for Selection</th>
			</tr>
		</thead>

		<tbody style="font-size:16px">
			<?php
			$i = "1";
			$admin_model = new Userdetail();
			$cnt = 0;

			foreach ($stateuser->state_user as $d) {  ?>
				<tr>
					<td style="border:1px solid #000;text-align: center;">{{$i}}</td>
					<td style="border:1px solid #000;text-align: center;">{{$d->emp_code}}</td>
					<td style="border:1px solid #000">{{$d->name}}</td>
					<td style="border:1px solid #000">{{$d->designation}}</td>
					<td style="border:1px solid #000;color:#000">{{$d->emails}}</td>
					<td style="border:1px solid #000;text-align: center;">{{$d->tdp_mandatory_duration}}</td>
					<td style="border:1px solid #000;text-align: center;">{{$d->tdp_mandatory_selection_duration}}</td>
					<td style="border:1px solid #000;text-align: center;">{{$d->mdp_mandatory_duration}}</td>
					<td style="border:1px solid #000;text-align: center;">{{$d->mdp_mandatory_selection_duration}}</td>
					{{-- <td style="border:1px solid #000;text-align: center;">{{$d->total_mandatory_courses}}</td> --}}
					<td style="border:1px solid #000;text-align: center;">{{$d->videominutes}}</td>
					{{-- <td style="border:1px solid #000;text-align: center;">{{$d->other_courses_completed}}</td>
					<td style="border:1px solid #000;text-align: center;">{{$d->totalcourses}}</td> --}}
				</tr>

			<?php
				$cnt++;
				$i++;
			}
			?>
		</tbody>
	</table>

	{{-- <p class="text-justify">In view of the numerous requests received by the Training Division for an extension of the deadline to complete the Vidyakosh Courses, it has been decided to extend the deadline for completion of the mandatory Vidyakosh Courses to <strong>31st May 2025.</strong>
                You are requested to review the progress of the officers working in your State/Division and encourage them to complete the mandatory courses within the extended timeline.</p>
               
               
                <p class="text-justify"><strong>Officers can self-enroll themselves for the mandatory courses under MDP and TDP. List of Mandatory Courses under MDP and TDP are already available on VidyaKosh portal under eLearning Courses>>Mandatory Courses.</strong></p>
            <p>Details of the mandatory courses to be completed by NIC Officers are given below:</p> 
			

				<p>The URL for accessing VidyaKosh courses is <a href="https://vidyakosh.nic.in">https://vidyakosh.nic.in</a>. In case of any query or support, you may please contact 011-24305939 or drop an email at <a href="mailto:vidya.kosh@nic.in">vidya.kosh@nic.in</a>.</p> --}}

	<p>It is requested that all NIC employees working in your state / division may be sensitised about timely completion of elearning courses on Vidyakosh and iGOT platforms.</p>
	</div>
	<p>In case of any difficulty, you may please send an email to vidya.kosh@nic.in</p>
	<p style="color:#000"><strong><br>
			सादर/ Regards<br><br>

			सज्जाद अख़्तर / / Sajjad Akhtar<br>
			वरिष्ठ निदेशक (आईटी) || Senior Director (IT)<br>
			वैज्ञानिक-एफ / Scientist-F<br>
			प्रभागाध्यक्ष: प्रशिक्षण प्रभाग / HoD, Training Division<br>
			<span style="font-family: calibri, sans-serif;font-size: 10pt;color: rgb(0, 112, 192);font-style: italic;">
				राष्ट्रीय सूचना-विज्ञान केंद्र मुख्यालय / National Informatics Centre Headquarters,<br>
				इलेक्‍ट्रॉनिकी और सूचना प्रौद्योगिकी मंत्रालय / Ministry of Electronics and Information Technology,<br>
				ए-ब्लॉक, सीजीओ कॉम्प्लेक्स, लोधी रोड, नई दिल्ली-110 003, भारत<br>
				A-Block, CGO Complex, Lodhi Road, New Delhi-110 003, India<br>
				Direct: +91 - 11 - 24305256 || IP: 5256<br>
				मोबाइल / Mobile: 9868275508 <br>
				"There is nothing more rewarding than Speaking Convincingly. There is nothing more convincing than Truth"</strong></p>

	</div>

	</div>
</body>

</html>