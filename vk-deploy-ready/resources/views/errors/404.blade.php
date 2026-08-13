
<!DOCTYPE html>
    <html lang="en">
        <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
                <link rel="shortcut icon" type="image/x-icon" href="{{asset('storage/logos/'.config('favicon_image'))}}"/>
                <title>NIC LMS</title>
        <meta name="description" content="">
        <meta name="keywords" content="">
        
        <link href="{{asset('assets/newimg/images/apple-touch-icon.png')}}" rel="apple-touch-icon">
        <link href="{{asset('assets/newimg/images/apple-touch-icon-72x72.png')}}" rel="apple-touch-icon" sizes="72x72">
        <link href="{{asset('assets/newimg/images/apple-touch-icon-114x114.png')}}" rel="apple-touch-icon" sizes="114x114">
        <link href="{{asset('assets/newimg/images/apple-touch-icon-144x144.png')}}" rel="apple-touch-icon" sizes="144x144">
        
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

                    <style>
        .b-not_found {
            padding-bottom: 100px;
            padding-top: 50px;
        }

        .b-not_found .b-page_header {
            border-bottom: 0;
            padding-bottom: 0;
            margin: 0;
            margin-bottom: 10px;
            position: relative;
            overflow: hidden;
        }

        .b-not_found .b-page_header::before {
            content: "404";
            top: 0;
            width: 100%;
            text-align: center;
            left: 0;
            position: absolute;
            color: rgba(142, 142, 142, 0.15);
            font-size: 400px;
            line-height: 320px;
            font-weight: 700;
        }

        .b-not_found .b-page_header h1 {
            margin: auto;
            padding: 115px 0;
            text-align: center;
            text-transform: uppercase;
            color: #17d0cf;
            opacity: .8;
            letter-spacing: 3px;
            font-size: 75px;
            font-weight: 700;
        }

        .b-not_found h2 {
            font-size: 36px;
            letter-spacing: 1px;
            line-height: 1.5;
            color: #1B1919;
            font-weight: bold;
        }

        .b-not_found p {
            line-height: 1.7;
            color: #8E8E8E;
            margin-bottom: 20px;
        }

        .b-not_found .b-searchform {
            max-width: 350px;
            margin: auto;
            position: relative;
        }

        .b-not_found .b-searchform input {
            width: 100%;
            height: 40px;
            position: relative;
            padding-right: 105px;
            border: 1px solid rgba(129, 129, 129, 0.25);
            font-size: 14px;
            line-height: 18px;
            padding: 0 10px;
            transition: border-color .5s;
            box-shadow: none;
            border-radius: 0;
        }

        .b-not_found .b-searchform .btn {
            cursor: pointer;
            background-color: #1daaa3;
            color: #fff;
            position: absolute;
            right: 0;
            top: 0;
        }

        .b-not_found .b-searchform .btn:hover {
            opacity: 0.75;
        }
        .backgroud-style{
            display: none;
        }
        .modal-body{
            display: none;
        }
        @media (max-width: 990px) {
            .b-not_found .b-page_header::before {
                font-size: 300px;
            }

            .b-not_found h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 767px) {
            .b-not_found .b-page_header h1 {
                font-size: 35px;
                padding: 55px 0;
            }

            .b-not_found .b-page_header::before {
                font-size: 150px;
                line-height: 150px;
            }

            .b-not_found h2 {
                font-size: 22px;
            }

            .b-not_found .b-searchform {
                max-width: 300px;
            }
        }
    </style>

        
      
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
    </style>
    <body class="wide-layout">
	
	<div style="display: none;" ></div>
	<div style="display: none;" ></div>
    <div id="app">
    
   
   
		<div id="wrapper" class="clearfix">
	<!-- Header -->
	<header id="header" class="header header-layout-type-header-2rows">
		<div class="header-top ">
			<div class="container">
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
									<li class="menu-item"><a class="menu-item-link" href="{{url('/')}}/lang/hi"><strong>Hindi</strong></a></li>
								                      								                                        
                                    @if (Auth::guest())
								<li  class="menu-item"><a id="doubleLoginModal" href="/"  >Login</a></li>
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
                 
                
               
                           
						<li class="menu-item"><a title="conatct us" class="menu-item-link" href="{{url('contactus')}}"><strong>Contact Us</strong></a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	

	  

		<div class="header-nav">
			<div class="header-nav-wrapper navbar-scrolltofixed green">
				<div class="menuzord-container header-nav-container green ">
					<div class="container position-relative">
						<div class="row">
							<div class="col">
								<div class="row header-nav-col-row">
									<div class="col-sm-auto align-self-center">
										<a class="menuzord-brand site-brand" href="{{url('/')}}">
								<img class="logo-default logo-1x" src="{{asset('assets/images/govt.png')}}"/> 
                                <img class="logo-default logo-1x" src="{{asset('assets/images/nic.png')}}" alt="Logo">
																					
											
										</a>
									</div>
									<div class="col-sm-auto ml-auto pr-0 align-self-center">
  
									
										
										
										<nav id="top-primary-nav" class="menuzord green" data-effect="fade" data-animation="none" data-align="right">
										
								 <div class="dropdown dropdownMinistry">
                      
                      </div>
											<div class="dropdown shift-left dropdownMinistry">
                        
             <div class="dropdown-content ministri selectedValue1" id="min">
                             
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
											
											  
											
											
										<div class="dropdown shift-left dropdownMinistry vidyakoshDiv"><img src="{{asset('assets/images/vidya_kosh.png')}}">	</div>
											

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
                                                <p><img src="{{asset('assets/images/nic.png')}}"></p>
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
		    <!-- Start of breadcrumb section
    
        ============================================= -->
    <section id="breadcrumb" class="breadcrumb-section relative-position backgroud-style">
        <div class="blakish-overlay"></div>
        <div class="container">
            <div class="page-breadcrumb-content text-center">
                <div class="page-breadcrumb-title"><h2 class="breadcrumb-head black bold"><span>404</span></h2></div>

            </div>
        </div>
    </section>    <!-- End of breadcrumb section
    
        ============================================= -->
    <section id="about-page" class="about-page-section pb-0">
        <div class="container">
            <div class="row">
                <div class="b-not_found w-100">
                    <div class="text-center">
                        <div class="b-page_header">
                            <h1 class="page-title">Page Not Found</h1>
                        </div>
                        <h2><b>THIS IS SOMEWHAT EMBARRASSING, ISN’T IT?</b></h2>
                        <p>
                             It looks like nothing was found at this location.                        </p>
                        <div class="nws-button genius-btn text-center  d-inline-block gradient-bg text-uppercase">
                            <a href="{{url('/')}}" class="btn btn-primary btn-feedback" >Back To HomePage</a>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>    
   
                   
<!-- @php
echo "hello";
exit();
@endphp -->
             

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
   
     <script src="{{asset('assets/js/fancybox.js')}}"></script>
	<script src="{{asset('assets/js/wow.js')}}"></script>
	<script src="{{asset('assets/js/cokie.js')}}"></script>
    <script type="text/javascript" src="{{asset('assets/js/jquery.easing.min.js')}}"></script>
	<script type="text/javascript" src="{{asset('assets/js/jquery.easy-ticker.js')}}"></script>
    <script src="{{asset('assets/js/tooltipster.bundle.min.js')}}"></script>
	
    <script src="{{asset('assets/js/script.js')}}"></script>
    
    </body>
    </html>
