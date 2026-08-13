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
      
        @font-face {
            font-family: 'Roboto';
            src: url("{{asset('fonts/Roboto/Roboto-Light.ttf')}}") format('truetype');
            font-weight: normal;
            font-style: normal;
            
        }
        @page {
            padding: 0px 0px 0px 0px !important;
            margin: 0px 0px 0px 0px !important;
            display: flex;
            justify-content: center;
            height: min-content;
            overflow: hidden;
        }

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

        
       .addedText
       {
           font-family: 'Roboto' , sans-serif !important;
       }
       .addedText .color
       {
           color: #EF5A3E;
       }

    </style>
    <!-- jQuery library -->
    {{-- <script src="{{asset('certificate/jquery.min.js')}}"></script>

    <!-- Popper JS -->
    <script src="{{asset('certificate/jquery.min.js')}}"></script>

    <!-- Latest compiled JavaScript -->
    <script src="{{asset('certificate/jquery.min.js')}}"></script> --}}
</head>
{{-- <body>
    <!-- 2021 Code -->
     <div class="container-fluid px-0" style="height: 500px">
    <div style="position: relative;text-align: center"
         class="row h-100 justify-content-center text-center position-relative m-0">
        <!--img class="logo" src="{{public_path('storage/logos/'.config('logo_b_image'))}}"-->

        <div class="col-12 text-block align-self-center" style="position: relative;">
        	<img width="100%" src="{{public_path('images/certificate.jpg')}}">
            <!-- <img src="{{base64_decode($data['profile_image'])}}"  style="position: absolute;top: 380px; left:140px;width:70px;height:70px;border:3px solid #fff;border-radius:180%;"> -->
            <p style="font-size:20px;font-weight:500;font-family: 'Tinos', serif;margin-top:-285px;">{{$data['name']}}, {{$data['designation']}} </p>
			<p style="font-size:14px;font-family: 'Tinos', serif;position: absolute;top:470px;left: 0;right: 0;margin: auto;"><strong>{{$data['course_name']}}</strong></p>
			
			<p style="font-size:13px;margin-top:0px;font-family: 'Tinos', serif;position: absolute;top:490px;left: 0;right: 0;margin: auto;">{{$data['date']}}</p>
		</div>
		
        
		
    </div>
</div> 
</body> --}}

<body class="w-100">
    <!-- 2022 Code -->
    <div class="container-fluid d-flex justify-content-center align-items-center px-0" style="height: 500px">
        <img  src="{{public_path('images/certificatevidyablank-1.jpg')}}" style="height: 750px">
    </div>
    <div class="text-center addedText" style="position: fixed;text-align: center;">
    <p class="color" style="margin-top:-5%; position: fixed;top:25px;left: 5%;right: 0;"><span style="font-size:22px;font-weight:600;">{{$data['name']}},</span> {{$data['designation']}} </p>
        <p style="font-size:20px;font-weight:800;position: fixed;top:30;left: 5%;right: 0;">{{$data['course_name']}}</p>
        <p style="font-size:18px;margin-top:0px;position: fixed;top:85px;left: 4%;right: 0;margin: auto;">On {{$data['date']}}</p>
    </div>
</body>
</html>