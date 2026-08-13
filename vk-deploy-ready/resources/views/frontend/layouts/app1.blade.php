<!DOCTYPE html>
@langrtl
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
@else
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    @endlangrtl
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @if(config('favicon_image') != "")
        <link rel="shortcut icon" type="image/x-icon" href="{{asset('storage/logos/'.config('favicon_image'))}}"/>
        @endif
        <title>@yield('title', app_name())</title>
        <meta name="description" content="@yield('meta_description', '')">
        <meta name="keywords" content="@yield('meta_keywords', '')">
        {{-- See https://laravel.com/docs/5.5/blade#stacks for usage --}}
		    <link href="{{asset('assets/newimg/images/apple-touch-icon.png')}}" rel="apple-touch-icon">
        <link href="{{asset('assets/newimg/images/apple-touch-icon-72x72.png')}}" rel="apple-touch-icon" sizes="72x72">
        <link href="{{asset('assets/newimg/images/apple-touch-icon-114x114.png')}}" rel="apple-touch-icon" sizes="114x114">
        <link href="{{asset('assets/newimg/images/apple-touch-icon-144x144.png')}}" rel="apple-touch-icon" sizes="144x144">
        @stack('before-styles')
		    <!-- Stylesheet -->
        <link href="{{asset('assets/dist/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css">
        <link href="{{asset('assets/dist/css/animate.min.css')}}" rel="stylesheet" type="text/css">
        <link href="{{asset('assets/dist/css/javascript-plugins-bundle.css')}}" rel="stylesheet"/>
        <!-- CSS | menuzord megamenu skins -->
        <link href="{{asset('assets/dist/css/menuzord.css')}}" rel="stylesheet"/>
        <!-- CSS | timeline -->
        <link href="{{asset('assets/dist/css/timeline-cp-responsive-vertical.css')}}" rel="stylesheet" type="text/css">
        <!-- CSS | Theme Color -->
              <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
              <link rel="stylesheet" href="{{asset('assets/css/Chart.min.css')}}">
              <link rel="stylesheet" href="{{asset('assets/css/flexslider.css')}}">
              <link rel="stylesheet" href="{{asset('assets/css/font-awesome.css')}}">
              <link rel="stylesheet" href="{{asset('assets/css/line-awesome.css')}}">
	            <link rel="stylesheet" href="{{asset('assets/css/flaticon.css')}}">
              <link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
              <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
              <link rel="stylesheet" href="{{asset('assets/css/style_new.css')}}">
              <link rel="stylesheet" href="{{asset('assets/css/app.css')}}">
              <link rel="stylesheet" href="{{asset('assets/css/util.css')}}">
		 <link rel="stylesheet" href="{{asset('assets/css/tooltipster.bundle.min.css')}}">
<!-- CSS | Main style file -->
<!-- CSS | Responsive media queries -->
<link href="{{asset('assets/dist/css/style-main.css')}}" rel="stylesheet" type="text/css">
<link href="{{asset('assets/dist/css/theme-skin-color-set1.css')}}" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="{{asset('assets/dist/css/rs6.css')}}">
<link href="{{asset('assets/dist/css/responsive.css')}}" rel="stylesheet" type="text/css">
        @yield('css')
        @stack('after-styles')
        @if(config('onesignal_status') == 1)
            {!! config('onesignal_data') !!}
        @endif
    </head>
    <style>
      header#header .header-top .header-top-nav a#openLoginModal1 {
        margin-left: 25px;
      }
      header#header .header-top .header-top-nav #openLoginModal1:before {
        background: rgba(255, 255, 255, 0.7);
        content: "";
        position: absolute;
        top: 0;
        bottom: 1px;
        left: 47px;
        margin: auto;
        height: 15px;
        width: 1px;
    }
    .marq-text {
    color: #000 !important;
    /* background-color: #da2d29; */
    background-color: #ffff006b;
    margin-bottom: -8px;
    font-size: 20px;
    font-weight: 900;
}

.logotextu {
    margin-left: 20px;
    font-size: 20px;
  }

  img.logo-default.logo-1x {
    max-height: 50px;
  }

  header#header .menuzord-brand img {
    max-height: 60px;
    margin-top: -7%;
  }
  .maxx-width{max-width: 98% !important;}
   @media (max-width: 480px) {
    img.logo-default.logo-1x {
        max-height: 0px;
    }

    .dropdown.shift-left.dropdownMinistry.vidyakoshDiv img {
        max-height: 0px;
    }
}
@media (min-width: 667px) {
    img.logo-default.logo-1x {
        max-height: 30px;
    }
  }
    </style>
    <body class="{{config('layout_type')}}">
	<div style="display: none;" >{!! App\Helpers\General\HtmlHelper::createUserLogs(); !!}</div>
	<div style="display: none;" >{!! App\Helpers\General\HtmlHelper::set_session_log(); !!}</div>
    <div id="app">
    {{--<div id="preloader"></div>--}}
    <!--======================================
        START HEADER AREA
    ======================================-->
<!-- ================================
       START CLIENTLOGO AREA
================================= -->
		<div id="wrapper" class="clearfix">
	<!-- Header -->
	<header id="header" class="header header-layout-type-header-2rows">
		<div class="header-top ">
			<div class="container maxx-width" >
				<div class="row">
					<div class="col-xl-auto header-top-left align-self-center text-center text-xl-left">
						<ul class="element contact-info">
							<li class="contact-phone"><i class="fa fa-phone font-icon sm-display-block"></i> Tel: +011-24305939 </li>
							<li class="contact-email"><i class="fa fa-envelope-o font-icon sm-display-block"></i>  <a>vidya[dot]kosh[at]nic[dot]in</a></li>
						</ul>
					</div>
					<div class="col-xl-auto ml-xl-auto header-top-right align-self-center text-center text-xl-right">
						<div class="element">
							
							<ul class="header-top-nav list-inline">
              @if (Auth::check())
                <li class="menu-item"><a title="Home" class="menu-item-link" href="{{url('user/mycourse')}}"><strong>Home</strong></a></li>
                @else
                <li class="menu-item"><a title="Home" class="menu-item-link" href="{{url('/')}}"><strong>Home</strong></a></li>
                @endif
								@if(count($locales) > 1)
								  @foreach($locales as $lang)
                    @if($lang != app()->getLocale())
								      <li class="menu-item"><a class="menu-item-link d-none" href="{{ url('lang/'.$lang) }}"><strong>@lang('menus.language-picker.langs.'.$lang)</strong></a></li>
								    @endif
                  @endforeach
								@endif         
								<!--<li class="menu-item"><a title="Home" class="menu-item-link" href="#"><strong>LogIn</strong></a></li>-->
								@if (Auth::guest())
                  @if (checkGuestUserIp())
                  <li  class="menu-item"><a id="doubleLoginModal" href="javascript:void(0)"  >Login</a></li>
                   @else
                   <li class="menu-item"><a  href="{{route('parichay-login')}}" >Login</a></li>
                  @endif
                  <!--<li><a id="openLoginModal1" href="{{route('parichay-login')}}" >Login</a></li>-->
                 <!--  <li><a id="openLoginModal"  href="javascript:void(0)">.</a></li> -->
                @endif
         @if (Auth::check())
          <div class="dropdown welcomePanel"> <i class="fa fa-user"></i> <a href="javascript:void(0);" data-toggle="dropdown">Welcome {{ $logged_in_user->name }} </a>
          <ul class="dropdown-content menuPanelDown">
            <li class="adminProfileBox">
            <div class="welcomePanelImgBox">
				<?php 
				    /*if($logged_in_user->avatar_type=="gravatar"){
               $imgpath = asset('default_user_profile/c2c2013d7281a632a75ad15b4cfd5e4b.png'); 
            }else{
                $profile=$logged_in_user->picture; 
                $path2=str_replace("public/","",$profile);
                $imgpath = str_replace("storage","storage/app/public",$path2);
            }*/
            $profile=$logged_in_user->picture; 
            $path2=str_replace("https://vidyakosh.nic.in/public/storage/","",$profile);
				?>
               <img src="{{ $path2 }}">
              <p>Welcome {{ $logged_in_user->name }} </p>
             </div>
             <div class="welcomePanelBtnPanel">
             <div class="row">
              <div class="col-6"> 
				  <?php 
				  $id = Auth::user()->id;
				  $dgcount = DB::table('user_details')->join('designations', 'designations.id', '=', 'user_details.designation_id')->where('user_details.user_id', $id)->where('designations.parent_designation_id', '0')->count(); ?>
				  <?php if($dgcount>0){ ?>
				  	<a href="{{url('user/mycourse')}}" class="btn btn-info">Dashboard</a>
				  <?php }else{ ?>
				 	@if ($logged_in_user->is_admin == 1  ) 
					<a href="{{ url('user/mycourse') }}" class="btn btn-info">Dashboard</a>
				  	@elseif($logged_in_user->isAdmin())
				    <a href="{{url('user/superadmin-dashboard')}}" class="btn btn-info">Dashboard</a>
	   				@else
					<a href="{{url('user/mycourse')}}" class="btn btn-info">Dashboard</a>
	   				@endif
					<?php } ?>
           </div>
           <div class="col-6">
             <a id="" data-target="" class="btn btn-primary"
          href="{{url('logout')}}">Logout</a>
        </div>
            </div>
            </div>
            </li>
           </ul>
        </div>
         @endif      

         <li class="menu-item"><a title="Digital India Internship-Summer 2024" class="menu-item-link" target="_blank" href="https://dii.nic.in"><strong>DII-Summer {{date('Y')}}</strong></a></li>
         <li class="menu-item"><a title="conatct us" class="menu-item-link" href="{{url('training-calendar')}}"><strong>Training Calendar</strong></a></li>
         <li class="menu-item"><a title="conatct us" class="menu-item-link" href="{{url('new-dashboard')}}"><strong>Dashboard</strong></a></li>
						<li class="menu-item"><a title="conatct us" class="menu-item-link" href="{{url('contactus')}}"><strong>Contact Us</strong></a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	
    @if (Cache::get('maintainance_mode') && Cache::get('marquee_message'))
      <div class="header-top " style="background-color:blue!important">
        <marquee style="font-size:20px" >{{Cache::get('marquee_message')}}</marquee>
      </div>
    @endif

  
      {{-- If User is Login  Marquee--}}   

      @php
        $marquee = DB::table('marquees')
                    ->where('status', 1)
                    ->where('showpage', '!=', 1)
                    ->first();
    @endphp

    @if($marquee)
        @if(!$marquee->check_auth || Auth::check())
            <div class="header" style="color: red; background-color: #0000ff0f; font-weight: 900 !important">
                <marquee style="font-size:20px">
                    {{ $marquee->title }}
                </marquee>
            </div>
        @endif
    @endif

		<div class="header-nav">
			<div class="header-nav-wrapper navbar-scrolltofixed green">
				<div class="menuzord-container header-nav-container green ">
        <!-- <marquee class="marq-text">Vidyakosh will be under maintenance on 8th March 2024.</marquee> -->
					<div class="container position-relative maxx-width">
						<div class="row">
							<div class="col">
								<div class="row header-nav-col-row">
									<div class="col-sm-auto align-self-center">
										<a class="menuzord-brand site-brand" href="{{url('/')}}">
											 @if(isset($logo))
											<img class="logo-default logo-1x" src="{{asset('assets/images/govt.png')}}"/> <div class="dropdown shift-left dropdownMinistry vidyakoshDiv"><img src="{{asset('assets/images/vidya_kosh.png')}}"> </div>
 <!-- <img src="{{asset('assets/images/'.$logo)}}" class="logo-default logo-1x"> -->
											 @else
											<img class="logo-default logo-1x" src="{{asset('assets/images/govt.png')}}"/> <img class="logo-default logo-1x" src="{{asset('assets/images/vidya_kosh.png')}}" alt="Logo">
											@endif	
										</a>
									</div>
									<div class="col-sm-auto ml-auto pr-0 align-self-center">
                      <img src="{{asset('assets/img/g20-logo.png')}}" class="logo-default g-20 logo-1x">
                      </div>
                      <div class="col-sm-auto ml-auto pr-0 align-self-center">
										<nav id="top-primary-nav" class="menuzord green" data-effect="fade" data-animation="none" data-align="right">
										
								 <div class="dropdown dropdownMinistry d-none">
            @if(isset($ministry->ministry_name))
            <button class="dropbtn ministri oneministry " id="ministri" value ="{{$ministry->ministry_name}}"><span>{{$ministry->ministry_name}}</span> <i class="fa fa-chevron-down" style="font-size:10px;"></i></button>
            @else
            <!--<button class="dropbtn ministri oneministry " id="ministri" value ="Defence Ministry"><span>Defence Ministry</span> <i class="fa fa-chevron-down" style="font-size:10px;"></i></button>-->
            @endif
            @if(isset($allministry))
            <div class="dropdown-content selectedValue"> 
            @foreach($allministry as $ministries)
            <a href="#" class="ministry " id="ministrybuttontext">{{$ministries->ministry_name}}</a>
            @endforeach</div>
            @else
            <!--<div class="dropdown-content selectedValue">
            <a href="#" class="ministry " id="ministrybuttontext">Defence Ministry</a>
            </div>-->
            @endif
          </div>
											<div class="dropdown shift-left dropdownMinistry d-none">
            @if(isset($departments->department_name))
            <button id="departmentbuttontext" class="dropbtn ministri oneDipartment " value ="{{$departments->department_name}}"><span>{{$departments->department_name}}</span> <i class="fa fa-chevron-down" style="font-size:10px;"></i></button>
            @else
             <!--<button id="departmentbuttontext" class="dropbtn">Press Department<i class="fa fa-chevron-down" style="font-size:10px;"></i></button>-->
             @endif

        
         <!-- <div class="dropdown-content ministri" id="min"></div> -->
             <div class="dropdown-content ministri selectedValue1" id="min">
             @if(isset($alldepartments)) 
                @foreach($alldepartments as $department)
                <a href="#" class="">{{$department->department_name}}</a>
                @endforeach
                @else
                 <!--<a href="#" class="">All Department</a>-->
                @endif
              </div>
          </div>
								<div class="dropdown shift-left dropdownMinistry">
									<button id="howItWorkModal1"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> How it Works</button>
											</div>
											<div class="dropdown shift-left dropdownMinistry">
									      <button class="toggle-search-btn"><i class="fa fa-search" aria-hidden="true"></i></button>
									        <div id="srchToggle" style="display:none;">
												    <form method="get" action="search" id="fsearch">
													    <input class="form-control" type="search" name="q" placeholder="Search for Courses..">
												    </form>
											    </div>
											</div>			
										<div class="dropdown shift-left dropdownMinistry vidyakoshDiv"><img src="{{asset('assets/images/oh7gyuNRQrKuo0KjIuzG.png')}}" class="logo-default g-20 logo-1x">	</div>
										</nav>
										</div>	
									</div>
								</div>
								<div class="row d-block d-xl-none">
									 <div class="col-12">
										<nav id="top-primary-nav-clone" class="menuzord d-block d-xl-none default menuzord-color-default menuzord-border-boxed menuzord-responsive" data-effect="slide" data-animation="none" data-align="right">
										 <ul id="main-nav-clone" class="menuzord-menu menuzord-right menuzord-indented scrollable">
										 </ul>
										</nav>
									 </div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
	
	</header>
	</div>
<!--------login and how it work modal start---->

		
<div class="modal fade" id="howItWorkModal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:2px!important;">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                 <div class="modal-header backgroud-style">
 <button type="button" class="close hide-modal" data-dismiss="modal">&times;</button>
                    <div class="gradient-bg"></div>
                    <div class="popup-logo">
                        <img src="{{asset('assets/images/nic1.png')}}" alt="">
                    </div>
                    <div class="popup-text text-center">
                        @if(isset($logo))
                        <p><img src="{{asset('assets/images/'.$logo)}}"></p>
                        @else
                        <p><img src="{{asset('assets/images/nic.png')}}"></p>
                        @endif
                    </div>
                   

                </div>
                 <!-- Modal body -->
                <div class="modal-body" style="padding: 30px;">   
			<div>                
                   	<video id="myVideo" width="300" height="400" controls=""  preload="none" onclick="this.play()">
            			<source src="{{asset('howitworks.mp4')}}" type="video/mp4">
            			<source src="{{asset('howitworks.ogg')}}" type="video/ogg">
            			<source src="{{asset('howitworks.mov')}}" type="video/mov">
            			Your browser does not support HTML5 video.
            		</video>
			</div>                 
                </div>

                            </div>
        </div>
    </div>
		@yield('content')
		
		  @if (!Auth::check())
			@include('frontend.layouts.modals.loginModal')
		  @endif
       
		
       

    </div><!-- #app -->
 @stack('after-script')
    <!-- Scripts -->
    <script src="{{asset('assets/js/jquery.min.js')}}"></script> 
    <script src="{{asset('assets/js/popper.min.js')}}"></script> 
    <script src="{{asset('assets/js/bootstrap.min.js')}}"></script> 
    <script src="{{asset('assets/js/carousel/owl.carousel.js')}}"></script> 
    <script src="{{asset('assets/js/tabs/tabs.js')}}"></script> 
    <script src="{{asset('assets/js/theme.js')}}"></script> 
    <script src="{{asset('assets/js/Chart.min.js')}}"></script>
    <script src="{{asset('assets/js/jquery.flexslider.js')}}"></script>
     <script src="{{asset('assets/js/jquery.counterup.min.js')}}"></script>
   <!-- <script src="{{asset('assets/js/particles.min.js')}}"></script>
	<script src="{{asset('assets/js/particlesRun.js')}}"></script> -->
	<script src="{{asset('assets/js/fancybox.js')}}"></script>
	<script src="{{asset('assets/js/wow.js')}}"></script>
	<script src="{{asset('assets/js/cokie.js')}}"></script>
    <script type="text/javascript" src="{{asset('assets/js/jquery.easing.min.js')}}"></script>
	<script type="text/javascript" src="{{asset('assets/js/jquery.easy-ticker.js')}}"></script>
    <script src="{{asset('assets/js/tooltipster.bundle.min.js')}}"></script>
    
      <!-- jQuery -->
  
<!---  barcode --->
<?php

  if(Session::has('sessionId'))
  {
    $sessionId = session()->get('sessionId');
  }
  if(isset($_REQUEST["string"]))
  {
      $string_param = trim($_REQUEST["string"]);
  }
  
  if(Session::has('sessionId'))
  {
 
    
  #echo "1. Parichay Post Authentication Handshaking Successfull, Decrypting String and Starting Client Service Session Variables"."</br>";
  #echo "2. All Client service Session Variable Set"."</br>";
  $tokenId = session()->get('tokenId');
  $browserId = session()->get('browserId');//trim($_SESSION["browserId"]);
  $user_name = session()->get('userName');//trim($_SESSION["user_name"]);
  $P_sessionId = session()->get('sessionId');
  
  
  $token_validation_url = "https://parichay.nic.in:8081/Accounts/openam/login/isTokenValid?localTokenId=".$tokenId."&userName=".$user_name."&service=vidyakosh&browserId=".$browserId."&sessionId=".$P_sessionId;
  
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_URL, $token_validation_url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $validate_response = curl_exec ($ch); // Send the request & save response to $server_output
  curl_close ($ch); // close cURL resource, and free up system resources
  // "handshaking response: ".$validate_response."\n";

  $response = array(json_decode($validate_response));
  
  if(strcmp($response[0]->status,"success")==0)
  {
	 
  }
  elseif(strcmp($response[0]->status,"failure")==0)
  {
        Session::flush();
        return redirect('https://vidyakosh.nic.in/public/logout');
          
  }
  else
  {
    Session::flush();
    return redirect('https://vidyakosh.nic.in/public/logout');
    
  }
}
 
?>		
<script>
$(document).ready(function(){
  $("#loginclick").click(function(){
    $.ajax({
    url  : 'https://parichay.nic.in/Accounts/NIC/index.html?service=vidyakosh',
    type : 'get'
  }).done(function(data, statusText, xhr){
    var status = xhr.status;     
    alert(status);
  });
  });
});
</script>	
		

		<script>
		$(document).ready(function(){
      
    $(".toggle-search-btn").click(function(){
        $("#srchToggle").toggle();
    });
});
		</script>
   
   <script type="text/javascript">
	   
	   $("#drop_select1").change(function(){
    if($(this).val() == 3){
      $("#drop_select2").show();
    }else{
      $("#drop_select2").hide();
    }
    
});
     
  $(document).on("scroll", function(){
    if
      ($(document).scrollTop() > 100){
      $("#header").addClass("shrink");
    }
    else
    {
      $("#header").removeClass("shrink");
    }
  });
	     $("#howItWorkModal1").click(function(){
        $('#howItWorkModal').modal({
                                backdrop: 'static',
                                keyboard: false
                            })
          

      });
	     // Hide modal on button click
    $(".hide-modal").click(function(){
        $("#howItWorkModal").modal('hide');
        $('#myVideo').trigger('pause'); 
    });
   </script>
    
    <script>
  $(document).ready(function(){
    $('.selectedValue a').on('click', function() {
      var getValue = $(this).text();
      $('.oneministry span').text(getValue);
      $('#departmentbuttontext').text('Select Department');
    });   
  });
</script>

    <script type="text/javascript">
$(document).ready(function(){
    $(".ministry").click(function(){
      var baseUrls = "{{URL::to('/')}}";
     $("#min").html('');
      var allministry  = $(this).text();
	  
      $.ajax({
            type: 'get',
            url: baseUrls+'/getdepartment',
            data: {allministry: allministry},
		    
            success: function(result) {
				
                html = '';
                   $.each(JSON.parse(result), function () {
                      var id = (this.id);  
                      var ministryid = (this.ministry_id);
                      var departmentname = (this.department_name);
                    html+= '<a href="" class="">'+departmentname+'</a>';
                });
                 $("#min").append(html);
				 
            }
			//$("#min").html('');
        });
    });
    });
    </script>
    <script>
    $(document).ready(function(){
        $("div#min" ).on( "click", "a", function() {
          var baseUrl = "{{URL::to('/')}}";
        var department = $(this).text();
         $.ajax({
             type: 'get',
             url: baseUrl+'/getdptname',
             data: {department: department},
             success: function(result) {
              //location.reload(baseUrl); 
             window.location.href = baseUrl;
             }
          });
        });
    });  
    </script>
   
    <!--script>
        @if(request()->has('user')  && (request('user') == 'admin'))

        $('#myModal').modal('show');
        $('#loginForm').find('#email').val('admin@lms.com')
        $('#loginForm').find('#password').val('secret')

        @elseif(request()->has('user')  && (request('user') == 'student'))

        $('#myModal').modal('show');
        $('#loginForm').find('#email').val('student@lms.com')
        $('#loginForm').find('#password').val('secret')

        @elseif(request()->has('user')  && (request('user') == 'teacher'))

        $('#myModal').modal('show');
        $('#loginForm').find('#email').val('teacher@lms.com')
        $('#loginForm').find('#password').val('secret')

        @endif
    </script-->
    <script src="{{asset('assets/js/script.js')}}"></script>
    <script>
        @if((session()->has('show_login')) && (session('show_login') == true))
          $('#activeerror').html("{{ session()->get('show_login') }} ");
        	$('#myModal').modal('show');
        @endif
	</script>
	<script>
		$(document).ready(function(){
        var font_color = "{{config('font_color')}}";
        //setActiveStyleSheet(font_color);
		});
    </script>

    @yield('js')

    @stack('after-scripts')

    @include('includes.partials.ga')
    <script>
$(document).ready(function(){
    $('.section-4 .item').hover(function(){
    $('.hover_effect').show()   
    });
    
    $('.section-4 .item').mouseleave(function(){
    $('.hover_effect').hide()   
    });
    
    });
</script> 
<script>
$(document).ready(function(){
    $('.blackBtnBox').click(function(){
        $(this).hide();
        $('.whiteBtnBox').show();
        });
        
            $('.whiteBtnBox').click(function(){
        $(this).hide();
        $('.blackBtnBox').show();
        });
    
    });
    </script> 
<script>
$(document).ready(function(){
    $('.finBoxBtn-1').click(function(){
        
        $('.finBox-1').show();
         $('.finBox-2,.finBox-3,.finBox-4,.finBox-5,.finBox-6,.finBox-7,.finBox-8,.finBox-9,.finBox-10,.finBox-11,.finbox-12,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        
        $('.finBoxBtn-2').click(function(){
        
        $('.finBox-2').show();
         $('.finBox-1,.finBox-3,.finBox-4,.finBox-5,.finBox-6,.finBox-7,.finBox-8,.finBox-9,.finBox-10,.finBox-11,.finbox-12,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        
        $('.finBoxBtn-3').click(function(){
        
        $('.finBox-3').show();
         $('.finBox-1,.finBox-2,.finBox-4,.finBox-5,.finBox-6,.finBox-7,.finBox-8,.finBox-9,.finBox-10,.finBox-11,.finbox-12,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        
        $('.finBoxBtn-4').click(function(){
        
        $('.finBox-4').show();
         $('.finBox-1,.finBox-2,.finBox-3,.finBox-5,.finBox-6,.finBox-7,.finBox-8,.finBox-9,.finBox-10,.finBox-11,.finbox-12,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        
        $('.finBoxBtn-5').click(function(){
        
        $('.finBox-5').show();
         $('.finBox-1,.finBox-2,.finBox-3,.finBox-4,.finBox-6,.finBox-7,.finBox-8,.finBox-9,.finBox-10,.finBox-11,.finbox-12,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        
        $('.finBoxBtn-6').click(function(){
        
        $('.finBox-6').show();
         $('.finBox-1,.finBox-2,.finBox-3,.finBox-4,.finBox-5,.finBox-7,.finBox-8,.finBox-9,.finBox-10,.finBox-11,.finbox-12,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
     
        $('.finBoxBtn-7').click(function(){
        
        $('.finBox-7').show();
         $('.finBox-1,.finBox-2,.finBox-3,.finBox-4,.finBox-5,.finBox-6,.finBox-8,.finBox-9,.finBox-10,.finBox-11,.finbox-12,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        
        $('.finBoxBtn-8').click(function(){
        
        $('.finBox-8').show();
         $('.finBox-1,.finBox-2,.finBox-3,.finBox-4,.finBox-5,.finBox-6,.finBox-7,.finBox-9,.finBox-10,.finBox-11,.finbox-12,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        
        $('.finBoxBtn-9').click(function(){
        
        $('.finBox-9').show();
         $('.finBox-1,.finBox-2,.finBox-3,.finBox-4,.finBox-5,.finBox-6,.finBox-7,.finBox-8,.finBox-10,.finBox-11,.finbox-12,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        
        $('.finBoxBtn-10').click(function(){
        
        $('.finBox-10').show();
         $('.finBox-1,.finBox-2,.finBox-3,.finBox-4,.finBox-5,.finBox-6,.finBox-7,.finBox-8,.finBox-9,.finBox-11,.finbox-12,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        
        $('.finBoxBtn-11').click(function(){
        
        $('.finBox-11').show();
         $('.finBox-1,.finBox-2,.finBox-3,.finBox-4,.finBox-5,.finBox-6,.finBox-7,.finBox-8,.finBox-9,.finBox-10,.finbox-12,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        
        $('.finBoxBtn-12').click(function(){
        
        $('.finBox-12').show();
         $('.finBox-1,.finBox-2,.finBox-3,.finBox-4,.finBox-5,.finBox-6,.finBox-7,.finBox-8,.finBox-9,.finBox-10,.finBox-11,.finbox-13,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        

        $('.finBoxBtn-13').click(function(){
        
        $('.finBox-13').show();
         $('.finBox-1,.finBox-2,.finBox-3,.finBox-4,.finBox-5,.finBox-6,.finBox-7,.finBox-8,.finBox-9,.finBox-10,.finBox-11,.finbox-12,.finbox-14,.finbox-15,.finbox-16,.finbox-17,.finbox-18,.finbox-19,.finbox-20,.finbox-21,.finbox-22, .finbox-23,.finbox-24,.finbox-25,.finbox-26,.finbox-27,.finbox-28,.finbox-29,.finbox-30,.finbox-31,.finbox-32,.finbox-33,.finbox-34,.finbox-35,.finbox-36,.finbox-37,.finbox-38,.finbox-39,.finbox-40,.finbox-41,.finbox-42,.finbox-43,.finbox-44,.finbox-45').hide();
        });
        
       

    })

</script> 

<script>
        jQuery.fn.liScroll = function(settings) {
    settings = jQuery.extend({
        travelocity: 0.03
        }, settings);       
        return this.each(function(){
                var $strip = jQuery(this);
                $strip.addClass("newsticker")
                var stripHeight = 1;
                $strip.find("li").each(function(i){
                    stripHeight += jQuery(this, i).outerHeight(true); // thanks to Michael Haszprunar and Fabien Volpi
                });
                var $mask = $strip.wrap("<div class='mask'></div>");
                var $tickercontainer = $strip.parent().wrap("<div class='tickercontainer'></div>");                             
                var containerHeight = $strip.parent().parent().height();    //a.k.a. 'mask' width   
                $strip.height(stripHeight);         
                var totalTravel = stripHeight;
                var defTiming = totalTravel/settings.travelocity;   // thanks to Scott Waye     
                function scrollnews(spazio, tempo){
                $strip.animate({top: '-='+ spazio}, tempo, "linear", function(){$strip.css("top", containerHeight); scrollnews(totalTravel, defTiming);});
                }
                scrollnews(totalTravel, defTiming);             
                $strip.hover(function(){
                  jQuery(this).stop();
                },
                function(){
                  var offset = jQuery(this).offset();
                  var residualSpace = offset.top + stripHeight;
                  var residualTime = residualSpace/settings.travelocity;
                  scrollnews(residualSpace, residualTime);
                });         
        }); 
};
$(document).ready(function(){
$(function(){
    //$("ul#ticker01").liScroll();
});
});
        </script>


 <script>
        $('ul.product-tab').find('li:first').addClass('active');
    </script>
<script>

   $(function(){
                $(".tab-content-1").hide();
                $(".tab-content-1:first").show();

                $("ul.product-tab").on("click", "li", function () {

                    $(".tab-content-1").hide();
                    var activeTab = $(this).attr("rel");
                    $("#" + activeTab).fadeIn();

                    $("ul.product-tab li").removeClass("active");
                    $(this).addClass("active");

                    $(".tab_drawer_heading").removeClass("d_active");
                    $(".tab_drawer_heading[rel^='" + activeTab + "']").addClass("d_active");

                });

});



                
            //     $(".tab_drawer_heading").on("click", function () {

            //         $(".tab-content-1").hide();
            //         var d_activeTab = $(this).attr("rel");
            //         $("#" + d_activeTab).fadeIn();

            //         $(".tab_drawer_heading").removeClass("d_active");
            //         $(this).addClass("d_active");

            //         $("ul.product-tab li").removeClass("active");
            //         $("ul.product-tab li[rel^='" + d_activeTab + "']").addClass("active");
            //     });


            //     /* Extra class "tab_last"
            //        to add border to right side
            //        of last tab */
            //     $('ul.product-tab li').last().addClass("tab_last");
            // },



</script>
<script>

$(document).ready(function(){
  // Add scrollspy to <body>
  //$('body').scrollspy({target: ".header-menu-area", offset: 100});   


});
	
	
	function scrollNav() {
  $('#myNavbar a').click(function(){  
    //Toggle Class
    $(".active").removeClass("active");      
    $(this).closest('li').addClass("active");
    var theClass = $(this).attr("class");
    $('.'+theClass).parent('li').addClass('active');
    //Animate
    $('html, body').stop().animate({
        scrollTop: $( $(this).attr('href') ).offset().top - 135
    }, 400);
    return false;
  });
  $('.scrollTop a').scrollTop();
}
scrollNav();
</script>

<script>
/*	
$(function() {  
    var APP_URL = {!! json_encode(url('/')) !!};
    $.ajax({
        url: APP_URL+'/beneficiaries/beneficiaries-ajax/',
        type: "GET",
        dataType: "json",
        success:function(data1) {
            //var ctx = document.getElementById("beneficiariesChart").getContext('2d');
            var canvas = document.getElementById("beneficiariesChart");  
				if(canvas.getContext) {  
					var context = canvas.getContext("2d");  
			}
			var myChart = new Chart(context, {
                type: 'bar',
                data: {
                    labels: data1.label,
                    datasets: data1.data,
//                        [{
//                            label: 'Classroom Training',
//                            backgroundColor: "#1a2b4a",
//                            data: [12, 59, 5, 56, 58,12, 59, 87, 45],
//                        }, {
//                            label: 'e-Learning Courses',
//                            backgroundColor: "#dfc32a",
//                            data: [12, 59, 5, 56, 58,12, 59, 85, 23],
//                        }, {
//                            label: 'Webinar',
//                            backgroundColor: "#ec5252",
//                            data: [12, 59, 5, 56, 58,12, 59, 65, 51],
//                        }, {
//                            label: 'Seminar and Workshops',
//                            backgroundColor: "#75de41",
//                            data: [12, 59, 5, 56, 58, 12, 59, 12, 74],
//                        }],
                },
                options: {
                    tooltips: {
                        displayColors: true,
                        callbacks:{
                            mode: 'x',
                        },
                    },
                    scales: {
                        xAxes: [{
                                stacked: true,
                                
                                gridLines: {
                                    display: false,
                                }
                            }],
                        yAxes: [{
                                stacked: true,
                                ticks: {
                                    beginAtZero: true,
									  userCallback: function(label, index, labels) {
                     // when the floored value is the same as the value we have a whole number
                     if (Math.floor(label) === label) {
                         return label;
                     }

                 },
                                },	
		
                                type: 'linear',
                            }]
                    },
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: { position: 'bottom' },
                }
            });
        }
    });
 });    
 */
</script>
<!--
<script>
$(document).ready(function(){
	
var config = {
  type: 'line',
  data: {
     labels: ["Kotputli", "Viratnagar", "Shahpura ", "Phulera", "Jhotwara", "Amer", "Ramgarh", "Bansur", "Baran", "Barmer", "Bikaner", "Churu"],
    datasets: [{
      label: "Population",
       data: [10, 13, 17, 12, 30, 47, 60, 120, 230, 300, 310, 400],
	   
      fill: true,
      borderColor: "rgba(49,172,170,0.9)",
       backgroundColor:[ "#36a2eb","#ff6384","#ff9f40","#ffcd56","#4bc0c0","#aedb7c","#9666ba","#fd9677","#0ec599","#10adf4","#faae1c","#0ec599"],
//	   borderCapStyle: 'square',
//    pointBorderColor: "white",
//    pointBackgroundColor: "green",
//    pointBorderWidth: 1,
//    pointHoverRadius: 8,
//    pointHoverBackgroundColor: "yellow",
//    pointHoverBorderColor: "green",
//    pointHoverBorderWidth: 2,
 fill: false,
    pointRadius: 4,
   pointHitRadius: 10,
    },]
  },
  
  options: {
    responsive: true,
	legend: {
		 display: false,
           // position: 'bottom',
        },
		
	  scales: {
   yAxes: [{
     ticks: {
      beginAtZero: false
     },
	  scaleLabel: {
          labelString: 'Attendees',
          display: true,
        },
    }]
  },
  title: {
    fontSize: 12,
    display: true,
    text: 'Webinars Categories',
    position: 'bottom'
  }
  },
  
};

var myChart;
 change('bar');
$("#schoolCollagePanel #barChartBtn").click(function() {
  change('bar');
});

$("#schoolCollagePanel #pieChartBtn").click(function() {
  change('polarArea');
  //backgroundColor:[ "#ff4243","#ffd13e","#45c27e","#42c4f5","#ff4342","#aedb7c","#9666ba","#fd9677","#0ec599","#10adf4","#faae1c","#0ec599"],
  
});

$("#schoolCollagePanel #lineChartBtn").click(function() {
  /**change('line');/
	  change('bar');
});

function change(newType) {
  var ctx = document.getElementById("WebinarChartStBox").getContext("2d");

  // Remove the old chart and all its event handles
  if (myChart) {
    myChart.destroy();
  }

  // Chart.js modifies the object you pass in. Pass a copy of the object so we can use the original object later
  var temp = jQuery.extend(true, {}, config);
  temp.type = newType;
   //temp.type = newType;
  myChart = new Chart(ctx, temp);
};

});
	
</script>

<script>

//Constituency Details
$(document).ready(function(){
var config = {
  type: 'bar',
  data: {
    labels: ["2005", "2006", "2007", "2008", "2009", "2010", "2011", "2012", "2013", "2014", "2015", "2016"],
    datasets: [{
      label: "Population",
       data: [10, 13, 17, 12, 30, 47, 60, 120, 230, 300, 310, 400],
	   
      fill: true,
      borderColor: "rgba(49,172,170,0.9)",
       backgroundColor:[ "#36a2eb","#ff6384","#ff9f40","#ffcd56","#4bc0c0","#aedb7c","#9666ba","#fd9677","#0ec599","#10adf4","#faae1c","#0ec599"],
//	   borderCapStyle: 'square',
//    pointBorderColor: "white",
//    pointBackgroundColor: "green",
//    pointBorderWidth: 1,
//    pointHoverRadius: 8,
//    pointHoverBackgroundColor: "yellow",
//    pointHoverBorderColor: "green",
//    pointHoverBorderWidth: 2,
 fill: false,
    pointRadius: 4,
   pointHitRadius: 10,
    },]
  },
  
  options: {
    responsive: true,
	legend: {
		 display: false,
           // position: 'bottom',
        },
		
		  scales: {
  yAxes: [{
             ticks: {
                 beginAtZero: true,
                 userCallback: function(label, index, labels) {
                     // when the floored value is the same as the value we have a whole number
                     if (Math.floor(label) === label) {
                         return label;
                     }

                 },
             }
         }]
  },
  title: {
    fontSize: 12,
    display: true,
    text: 'Month',
    position: 'bottom'
  }
  },
  
};

var myChart;
 change('bar');
$("#constituencyPanel #barChartBtn").click(function() {
  change('bar');
});

$("#constituencyPanel #pieChartBtn").click(function() {
  change('polarArea');
  //backgroundColor:[ "#ff4243","#ffd13e","#45c27e","#42c4f5","#ff4342","#aedb7c","#9666ba","#fd9677","#0ec599","#10adf4","#faae1c","#0ec599"],
  
});

$("#constituencyPanel #lineChartBtn").click(function() {
 /** change('line'); *
	  change('bar');
});
});
	
</script>
-->
		<script>
        $(document).ready(function() {
            $('.customtooltip').tooltipster();
		
		
        })
    </script>
	<!--
<script>
	
$(document).ready(function() {	
function change(newType) {
  var ctx = document.getElementById("SeminarWorkshopsChart").getContext("2d");

  // Remove the old chart and all its event handles
  if (myChart) {
    myChart.destroy();
  }

  // Chart.js modifies the object you pass in. Pass a copy of the object so we can use the original object later
  var temp = jQuery.extend(true, {}, config);
  temp.type = newType;
   //temp.type = newType;
  myChart = new Chart(ctx, temp);
};	
});	

</script>	
-->
<script>
      $(document).ready(function() {
         function disablePrev() { window.history.forward() }
         window.onload = disablePrev();
         window.onpageshow = function(evt) { if (evt.persisted) disableBack() }
      });
   </script>
   <script>
    $(document).ready(function() {
      var APP_URL = {!! json_encode(url('/')) !!};
        $.ajax({
            url: APP_URL+'/visitorcount',
            type: "GET",
            dataType: "json",
            success:function(data) {
            }
        });
    });
    </script>
   @if(auth()->check())
   <script>
     $.post("{{route('admin.websocket.presence.auth')}}",{_token:"{{csrf_token()}}"}).done(function(response){
       let token = response.token;
       let websocket = new WebSocket(`wss://{{config('session.domain')}}/vidyakosh-presence/${token}`);
     });
   </script>
   @endif
    </body>
    </html>
