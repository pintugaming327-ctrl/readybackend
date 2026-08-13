<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <title>NIC LMS : Certificate of Completion</title>

  
    <link rel="stylesheet" href="{{asset('certificate/bootstrap.min.css')}}">
 <!--  
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tinos&display=swap" rel="stylesheet">
-->
    <style>
      
       

        body {
            margin: 0px;
            color: #37231a;

        }

        .main-border {
            border: 20px solid darkred;
        }

        .row {
            position: relative;
        }

        /*.main-border .row{*/
        /*height: 800px;*/
        /*}*/
        .main-border .row h1 {
            font-size: 80px;
        }

        .banner {
            position: absolute;
            left: 0;
            right: 0;
            margin: auto;
        }

        .badge-img {
            right: 0;
            top: 0;
        }

        .logo {
            left: 40%;
            position: absolute;
            bottom: 22%;
            right: 0;
            display: inline-block;
            margin: auto;
        }

        /*.container-fluid {*/
        /*width: 1200px;*/
        /*height: 855px;*/
        /*}*/

       
       

        .font-weight-bold {
            font-weight: bolder;
        }
    </style>
    <!-- jQuery library --
    <script src="{{asset('certificate/jquery.min.js')}}"></script>

    <!-- Popper JS 
    <script src="{{asset('certificate/jquery.min.js')}}"></script>

    <!-- Latest compiled JavaScript -->
    <script src="{{asset('certificate/jquery.min.js')}}"></script>
</head>
<body>
<div class="container-fluid px-0" style="height: 500px">
    <div style="position: relative;text-align: center"
         class="row h-100 justify-content-center text-center position-relative m-0">
        <!--img class="logo" src="{{public_path('storage/logos/'.config('logo_b_image'))}}"-->

        <div class="col-12 text-block align-self-center" >
            
            <p style="font-size:20px;font-weight:500;margin-top:420px;font-family: 'Tinos', serif;">{{$data['name']}}, {{$data['designation']}}</p>
			<p style="font-size:14px;margin-top:55px;font-family: 'Tinos', serif;"><strong>{{$data['course_name']}}</strong></p>
			
			<p style="font-size:13px;margin-top:0px;font-family: 'Tinos', serif;">{{$data['date']}}</p>
		</div>
		<img src="{{$data['profile_image']}}" style="position:absolute; left:140px;top:380px;width:70px;height:70px;border:3px solid #fff;border-radius:180%;">
        <img width="100%" src="{{public_path('images/certificate.jpg')}}">
		
    </div>
</div>
</body>
</html>