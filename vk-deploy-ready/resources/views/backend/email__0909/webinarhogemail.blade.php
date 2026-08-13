  <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Webinar</title>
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
                    Dear Sir/Ma'am,
                </p>
                <p>
                   Kindly find below the list of  officers in the level of scientist-D to Scientist-F , who are yet to deliver technical lectures through NIC's in-house Webinar platform from your Group . It is  requested to kindly motivate/guide/encourage those who have not yet participated, to kindly register for Webinar sessions.

                </p>
				<table style="border:1px solid #000">
                <thead>
                    <tr><th rowspan="2" style="border:1px solid #000" >S.No</th><th rowspan="2" style="border:1px solid #000">Emp Name</th><th rowspan="2" style="border:1px solid #000">Emp Code</th>  <th rowspan="2" style="border:1px solid #000">Designation</th><th rowspan="2" style="border:1px solid #000">Email</th><th rowspan="2" style="border:1px solid #000">Place Of Posting</th></tr>
                    </thead>
              
                    <tbody>
                    	<?php
	                    	$i="1";
	                    	$admin_model = new Userdetail(); 
							$cnt=0;
							
	                    	foreach ($webinarnotattended as $d) {
							
	                    ?>
						<tr>
							<td style="border:1px solid #000;text-align: center;">{{$i}}</td>
							<td style="border:1px solid #000">{{$d->name}}</td>
                    		<td style="border:1px solid #000;text-align: center;">{{$d->emp_code}}</td>
                            <td style="border:1px solid #000">{{$d->designation}}</td>
                    		<td style="border:1px solid #000">{{$d->email}}</td>
							<td style="border:1px solid #000">{{$d->place_of_posting}}</td>
							
                    	
                            
                    	</tr>

                    	<?php 
						$cnt++; 
	                    $i++; 
	                	}
	                    ?>
                    </tbody>
            	</table>
	            
	           
	          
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
					
</div>

</div>
</body>
</html>